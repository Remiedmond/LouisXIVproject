<?php

namespace App\Livewire;

use App\Models\Personnage;
use Livewire\Component;

class HomePersonnages extends Component
{
    public $limit = 9;
    public $total = 0;   

    public function mount()
    {
        $this->total = Personnage::count();
    }


    public function loadMore()
    {
        $this->limit += 6;
    }

    public function render()
    {
        $personnages = Personnage::with('pere', 'mere')
                        ->latest()
                        ->take($this->limit)
                        ->get();

        return view('livewire.home-personnages', [
            'personnages' => $personnages
        ]);
    }
}
