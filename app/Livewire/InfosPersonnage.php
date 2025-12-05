<?php

namespace App\Livewire;

use App\Models\Personnage;
use Livewire\Component;

class InfosPersonnage extends Component
{
    public $personnage;

    public function mount($id)
    {
        $this->personnage = Personnage::with([
            'pere',
            'mere',
            'tags',
            'enfantsDuPere',
            'enfantsDeLaMere'
        ])->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.infos-personnage');
    }
}
