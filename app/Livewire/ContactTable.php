<?php

namespace App\Livewire;

use App\Models\Contact;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;

class ContactTable extends Component
{
    public $search = '';

    #[Computed]
    public function contacts()
    {
        return Contact::query()
            ->when($this->search, function ($query) {
                $query->where('first_name', 'like', "%{$this->search}%")
                    ->orWhere('last_name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%")
                    ->orWhere('phone', 'like', "%{$this->search}%");
            })
            ->get();
    }

    #[On('confirm-delete-contact')]
    public function deleteContact($id)
    {
        try {
            $contact = Contact::findOrFail($id);
            $contact->delete();

            session()->flash('success', 'Contact deleted successfully');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete contact');
        }
    }

    public function render()
    {
        return view('livewire.contact-table');
    }
}
