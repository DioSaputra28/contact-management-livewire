<?php

namespace App\Livewire;

use Livewire\Component;

class NavigationDashboard extends Component
{
    public function goToDashboard()
    {
        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.navigation-dashboard');
    }
}
