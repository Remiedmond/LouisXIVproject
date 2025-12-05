<?php

namespace App\Livewire;

use App\Models\Evenement;
use Livewire\Component;

class TimelineTable extends Component
{
    public $search = '';
    public $sortDirection = 'asc'; 
    public $limit = 10;


    public function updatedSearch()
    {
        $this->limit = 10;
    }

    public function loadMore()
    {
        $this->limit += 10;
    }

    public function toggleSort()
    {
        $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    }

    public function render()
    {
        $query = Evenement::query();

        if ($this->search) {
            $query->where('titre', 'like', '%' . $this->search . '%')
                  ->orWhere('date_evenement', 'like', '%' . $this->search . '%');
        }

        $evenements = $query->orderBy('date_evenement', $this->sortDirection)
                            ->take($this->limit)
                            ->get();


        $total = Evenement::count();

        return view('livewire.timeline-table', [
            'evenements' => $evenements,
            'total' => $total
        ]);
    }
}
