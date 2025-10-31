<?php

namespace App\Livewire;

use Livewire\Component;

class NavigationAddress extends Component
{
    public function goToAddress()
    {
        return redirect()->route('address.index');
    }

    public function render()
    {
        return view('livewire.navigation-address');
    }
}
