<?php

namespace App\Livewire;

use App\Models\Address;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;

class AddressTable extends Component
{
    public $search = '';

    #[Computed]
    public function addresses()
    {
        return Address::query()
            ->when($this->search, function ($query) {
                $query->where('street', 'like', "%{$this->search}%")
                    ->orWhere('city', 'like', "%{$this->search}%")
                    ->orWhere('province', 'like', "%{$this->search}%")
                    ->orWhere('country', 'like', "%{$this->search}%")
                    ->orWhere('postal_code', 'like', "%{$this->search}%");
            })
            ->get();
    }

    #[On('confirm-delete-address')]
    public function deleteAddress($id)
    {
        try {
            $address = Address::findOrFail($id);
            $address->delete();

            session()->flash('success', 'Address deleted successfully');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete address');
        }
    }

    public function render()
    {
        return view('livewire.address-table');
    }
}
