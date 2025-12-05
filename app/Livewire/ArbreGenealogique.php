<?php

namespace App\Livewire;

use App\Livewire\Attributes\On;
use App\Models\Personnage;
use Livewire\Component;

class ArbreGenealogique extends Component
{
    public $personnageId;

    // Cette méthode permet d'initialiser le composant avec un ID spécifique
    public function mount($personnageId = null)
    {
        // Si aucun ID n'est passé, on prend le premier de la base (ou le Roi)
        $this->personnageId = $personnageId ?? Personnage::first()->id;
    }

    // Permet de changer de "focus" quand on clique sur quelqu'un
    public function selectNewCenter($id)
    {
        $this->personnageId = $id;
    }

    public function render()
    {
        $personnage = Personnage::with(['pere', 'mere', 'enfantsDuPere','enfantsDeLaMere'])
                        ->findOrFail($this->personnageId);

        return view('livewire.arbre-genealogique', [
            'p' => $personnage
        ]);
    }
}
