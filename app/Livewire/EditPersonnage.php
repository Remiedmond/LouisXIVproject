<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Personnage;
use App\Models\Tag;
use Illuminate\Support\Facades\Storage;

class EditPersonnage extends Component
{
    use WithFileUploads;

    public $isOpen = false;
    public $personnageId;
    public $nom;
    public $role;
    public $biographie;
    public $dates;
    public $pere_id;
    public $mere_id;
    public $oldImage;
    public $photo;
    public $selectedTags = []; 

    protected $listeners = ['edit-personnage' => 'loadPersonnage'];

    public function loadPersonnage($id)
    {
        $p = Personnage::findOrFail($id);

        $this->personnageId = $p->id;
        $this->nom = $p->nom;
        $this->role = $p->role;
        $this->biographie = $p->biographie;
        $this->dates = $p->dates;
        $this->pere_id = $p->pere_id;
        $this->mere_id = $p->mere_id;
        $this->oldImage = $p->image_path;

        // On récupère juste les IDs (ex: [1, 5, 8]) pour pré-cocher la liste
        $this->selectedTags = $p->tags->pluck('id')->toArray();

        $this->photo = null;
        $this->isOpen = true;
    }

    public function update()
    {
        $this->validate([
            'nom' => 'required|min:2',
            'role' => 'nullable|string',
            'biographie'=>'required|min:15',
            'dates' => 'nullable|string',
            'photo' => 'nullable|image|max:9045',
            'pere_id' => 'nullable|exists:personnages,id',
            'mere_id' => 'nullable|exists:personnages,id',
            'selectedTags' => 'array',
        ]);

        $personnage = Personnage::findOrFail($this->personnageId);
        $imagePath = $personnage->image_path;

        if ($this->photo) {
            if ($personnage->image_path && Storage::disk('public')->exists($personnage->image_path)) {
                Storage::disk('public')->delete($personnage->image_path);
            }
            $imagePath = $this->photo->store('personnages', 'public');
        }

        $personnage->update([
            'nom' => $this->nom,
            'role' => $this->role,
            'biographie' =>$this->biographie,
            'dates' => $this->dates,
            'pere_id' => $this->pere_id ?: null,
            'mere_id' => $this->mere_id ?: null,
            'image_path' => $imagePath,
        ]);

        // La méthode sync() : elle ajoute les nouveaux tags et supprime ceux qu'on a décochés
        $personnage->tags()->sync($this->selectedTags);

        $this->isOpen = false;
        $this->dispatch('personnageUpdated');


    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->photo = null;
        $this->selectedTags = [];
    }

    public function render()
    {
        return view('livewire.edit-personnage', [
            'personnages' => Personnage::all(),
            'allTags' => Tag::all()
        ]);
    }
}
