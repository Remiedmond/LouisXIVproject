<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Cookie;

class CookieConsent extends Component
{
    public $isOpen = false;

    public function mount()
    {
        if (!Cookie::get('cookies_accepted')) {
            $this->isOpen = true;
        }
    }

    public function accept()
    {
        Cookie::queue('cookies_accepted', 'true', 60 * 24 * 365);
        $this->isOpen = false;
    }

    public function refuse()
    {
        Cookie::queue('cookies_accepted', 'false', 60 * 24 * 365);
        $this->isOpen = false;
    }



    public function render()
    {
        return view('livewire.cookie-consent');
    }
}
