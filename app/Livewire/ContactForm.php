<?php

namespace App\Livewire;

use Livewire\Component;

class ContactForm extends Component
{
    public $contact = null;
    public $first_name = '';
    public $last_name = '';
    public $email = '';
    public $phone = '';

    public function mount($contact = null)
    {
        if ($contact) {
            $this->contact = $contact;
            $this->first_name = $contact->first_name;
            $this->last_name = $contact->last_name;
            $this->email = $contact->email;
            $this->phone = $contact->phone;
        }
    }

    public function render()
    {
        return view('livewire.contact-form', [
            'isEdit' => $this->contact ? true : false,
        ]);
    }
}
