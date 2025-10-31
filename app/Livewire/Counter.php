<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

use function Livewire\Volt\layout;

class Counter extends Component
{

    public int $count = 0;

    public string $message = '';

    public function increment()
    {
        $this->count++;
    }

    public function decrement()
    {
        $this->count--;
    }


    #[Layout('components.layouts.app')]
    public function render()
    {
        return view('livewire.counter');
    }
}
