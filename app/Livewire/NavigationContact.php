<?php

namespace App\Livewire;

use Livewire\Component;

class NavigationContact extends Component
{
    public function goToContact()
    {
        return redirect()->route('contact.index');
    }

    public function render()
    {
        return view('livewire.navigation-contact');
    }
}
