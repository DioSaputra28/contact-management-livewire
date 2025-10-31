<?php

namespace App\Livewire;

use App\Models\Address;
use App\Models\Contact;
use Illuminate\Support\Carbon;
use Livewire\Component;

class StatDashboard extends Component
{

    public $stats = [];

    public function render()
    {
        $today = Carbon::today();

        $this->stats = [
            [
                'title' => 'Total Contact',
                'value' => Contact::count(),
                'icon' => 'users',
                'color' => 'blue',
            ],
            [
                'title' => 'Contact Added Today',
                'value' => Contact::whereDate('created_at', $today)->count(),
                'icon' => 'phone',
                'color' => 'green',
            ],
            [
                'title' => 'Total Address',
                'value' => Address::count(),
                'icon' => 'map-pin',
                'color' => 'purple',
            ],
            [
                'title' => 'Address Added Today',
                'value' => Address::whereDate('created_at', $today)->count(),
                'icon' => 'map',
                'color' => 'orange',
            ],
        ];

        return view('livewire.stat-dashboard');
    }
}
