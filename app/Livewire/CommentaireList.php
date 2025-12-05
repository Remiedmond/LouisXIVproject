<?php

namespace App\Livewire;

use App\Models\Commentaire;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\On;

class CommentaireList extends Component
{
    public $personnageId;

    #[On('commentPosted')]
    public function refreshList()
    {

    }

    public function delete($id)
    {
        $comment = Commentaire::findOrFail($id);
        if (Auth::user()->role === 'admin' || Auth::id() === $comment->user_id) {
            $comment->delete();
        }
    }

    public function render()
    {
        $commentaires = Commentaire::with('user')
            ->where('personnage_id', $this->personnageId)
            ->latest()
            ->get();

        return view('livewire.commentaire-list', [
            'commentaires' => $commentaires
        ]);
    }
}
