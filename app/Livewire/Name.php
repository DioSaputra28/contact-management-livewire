<?php

namespace App\Livewire;

use Livewire\Attributes\Reactive;
use Livewire\Component;

class Name extends Component
{
    public $name = '';

    public function render()
    {
        return view('livewire.name');
    }
}
