<div>
    <h1>Counter: {{ $count }}</h1>
    <p>{{ $message }}</p>
    <livewire:name :name="$message" />
    <button wire:click="increment">Increment</button>
    <button wire:click="decrement">Decrement</button>
    <input type="text" id="message" wire:model.live="message" placeholder="Update message">
</div>
