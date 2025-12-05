<?php

namespace App\Livewire;

use App\Models\Decree;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Decrees extends Component
{
    public $title;
    public $body;
    protected $rules = [
        'title' => 'required|min:5',
        'body' => 'required|min:10',
    ];

    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $this->validate();

        Decree::create([
            'title' => $this->title,
            'body' => $this->body
        ]);

        $this->reset(['title', 'body']);

        session()->flash('message', 'Le décret royal a été proclamé !');
    }

    public function delete($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        Decree::find($id)->delete();
    }

    public function render()
    {
        return view('livewire.decrees', [
            'decrees' => Decree::latest()->get()
        ]);
    }
}
