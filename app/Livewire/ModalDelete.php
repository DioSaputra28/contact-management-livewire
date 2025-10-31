<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class ModalDelete extends Component
{
    public $isOpen = false;
    public $itemId = null;
    public $itemType = ''; 
    public $itemName = '';

    #[On('show-delete-modal')]
    public function showModal($id, $type, $name = '')
    {
        $this->isOpen = true;
        $this->itemId = $id;
        $this->itemType = $type;
        $this->itemName = $name;
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->itemId = null;
        $this->itemType = '';
        $this->itemName = '';
    }

    public function confirmDelete()
    {
        if (!$this->itemId || !$this->itemType) {
            return;
        }

        $this->dispatch('confirm-delete-' . $this->itemType, id: $this->itemId);

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.modal-delete');
    }
}
