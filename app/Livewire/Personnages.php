<?php

namespace App\Livewire;

use App\Models\Personnage;
use App\Models\Tag;
use Livewire\Component;
use Livewire\WithFileUploads;

class Personnages extends Component
{
    use WithFileUploads;

    public $nom;
    public $dates;
    public $role;
    public $biographie;
    public $photo;
    public $pere_id;
    public $mere_id;

    public $selectedTags = [];
    public $filterTag = '';

    public function save()
    {
        $this->validate([
            'nom' => 'required|min:2',
            'photo' => 'nullable|image|max:1024',
            'pere_id' => 'nullable|exists:personnages,id',
            'mere_id' => 'nullable|exists:personnages,id',
            'selectedTags' => 'array',
        ]);


        $imagePath = null;
        if ($this->photo) {
            $imagePath = $this->photo->store('photos', 'public');
        }

        $personnage = Personnage::create([
            'nom' => $this->nom,
            'dates' => $this->dates,
            'role' => $this->role,
            'biographie' => $this->biographie,
            'image_path' => $imagePath,
            'pere_id' => $this->pere_id ?: null,
            'mere_id' => $this->mere_id ?: null,
        ]);

        $personnage->tags()->sync($this->selectedTags);

        $this->reset(['nom', 'dates', 'role', 'biographie', 'photo', 'pere_id', 'mere_id', 'selectedTags']);

    }

    public function render()
    {
        $query = Personnage::latest();

        if ($this->filterTag) {
            $query->whereHas('tags', function ($q) {
                $q->where('tags.id', $this->filterTag);
            });
        }

        return view('livewire.personnages', [
            'personnages' => $query->get(),
            'allTags' => Tag::all() // à ajouter dans a vue personnage.blade.php à  @foreach($allTags as $tag)
        ]);
    }

    public function supprime($id)
{
    $personnage = Personnage::findOrFail($id);
    if ($personnage->image_path) {
        \Storage::disk('public')->delete($personnage->image_path);
    }
    $personnage->delete();
}

}
