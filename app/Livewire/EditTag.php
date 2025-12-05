<?php

namespace App\Livewire;

use App\Models\Tag;
use Livewire\Component;

class EditTag extends Component
{
    public $isOpen = false;
    public $tagId;
    public $name;
    public $color;

    protected $listeners = ['edit-tag' => 'loadTag'];

    public function loadTag($data)
    {
        $tag = Tag::find($data['id']);
        $this->tagId = $tag->id;
        $this->name = $tag->name;
        $this->color = $tag->color;
        $this->isOpen = true; 
    }

    public function update()
    {
        $this->validate(['name' => 'required']);

        $tag = Tag::find($this->tagId);
        $tag->update([
            'name' => $this->name,
            'color' => $this->color
        ]);

        $this->isOpen = false;
        $this->dispatch('tagUpdated');
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    public function render()
    {
        return view('livewire.edit-tag');
    }
}
