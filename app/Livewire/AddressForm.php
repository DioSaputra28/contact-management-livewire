<?php

namespace App\Livewire;

use App\Models\Contact;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\Attributes\On;

class AddressForm extends Component
{
    public $address = null;
    public $street = '';
    public $city = '';
    public $province = '';
    public $country = '';
    public $postal_code = '';
    public $contact_id = '';

    public function mount($address = null)
    {
        if ($address) {
            $this->address = $address;
            $this->street = $address->street;
            $this->city = $address->city;
            $this->province = $address->province;
            $this->country = $address->country;
            $this->postal_code = $address->postal_code;
            $this->contact_id = $address->contact_id;
        }
    }

    #[Computed]
    public function contacts()
    {
        return Contact::get()->all();
    }

    public function render()
    {
        return view('livewire.address-form', [
            'isEdit' => $this->address ? true : false,
        ]);
    }
}
