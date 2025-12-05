<?php

namespace App\Livewire;

use App\Models\Personnage;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LikeButton extends Component
{
    public $personnage;
    public $isLiked = false;
    public $count = 0;

    public function mount(Personnage $personnage)
    {
        $this->personnage = $personnage;
        $this->count = $personnage->likes()->count();

        if (Auth::check()) {
            $this->isLiked = $personnage->isLikedBy(Auth::user());
        }
    }

    public function toggleLike()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userId = Auth::id();

        if ($this->isLiked) {
            $this->personnage->likes()->where('user_id', $userId)->delete();
            $this->isLiked = false;
            $this->count--;
        } else {
            $this->personnage->likes()->create(['user_id' => $userId]);
            $this->isLiked = true;
            $this->count++;
        }
    }

    public function render()
    {
        return view('livewire.like-button');
    }
}
