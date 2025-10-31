<?php

namespace App\Livewire;

use Livewire\Component;

class AlertError extends Component
{
    public $message;

    public function mount($message = null)
    {
        $this->message = $message ?? session('error');
    }

    public function render()
    {
        return view('livewire.alert-error');
    }
}
