<?php

namespace App\Livewire;

use App\Models\Tag;
use Livewire\Component;

class TagTable extends Component
{
    public $newName;
    public $newColor = 'is-primary';
   
    protected $listeners = ['tagUpdated' => '$refresh'];

    public function create()
    {
        $this->validate(['newName' => 'required|min:2']);

        Tag::create([
            'name' => $this->newName,
            'color' => $this->newColor
        ]);

        $this->reset(['newName', 'newColor']);
        session()->flash('message', 'Tag créé !');
    }

    public function delete($id)
    {
        Tag::find($id)->delete();
    }

    public function render()
    {
        return view('livewire.tag-table', [
            'tags' => Tag::all()
        ]);
    }
}
