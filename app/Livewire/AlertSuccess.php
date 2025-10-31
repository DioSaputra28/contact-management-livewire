<?php

namespace App\Livewire;

use Livewire\Component;

class AlertSuccess extends Component
{
    public $message;

    public function mount($message = null)
    {
        $this->message = $message ?? session('success');
    }

    public function render()
    {
        return view('livewire.alert-success');
    }
}
