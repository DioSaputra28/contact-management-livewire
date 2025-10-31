<div>
    @if($isOpen)
    <!-- Modal Backdrop -->
    <div class="fixed inset-0 bg-black bg-opacity-50 z-40 flex items-center justify-center" wire:click="closeModal">
        <!-- Modal Content -->
        <div class="bg-white rounded-lg shadow-xl p-6 max-w-md w-full mx-4" wire:click.stop>
            <!-- Modal Header -->
            <div class="flex items-center mb-4">
                <svg class="w-6 h-6 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <h3 class="text-xl font-bold text-gray-800">Confirm Delete</h3>
            </div>

            <!-- Modal Body -->
            <div class="mb-6">
                <p class="text-gray-600">
                    Are you sure you want to delete this {{ $itemType }}
                    @if($itemName)
                        <span class="font-semibold">"{{ $itemName }}"</span>
                    @endif
                    ?
                </p>
                <p class="text-sm text-red-600 mt-2">This action cannot be undone.</p>
            </div>

            <!-- Modal Footer -->
            <div class="flex justify-end space-x-3">
                <button
                    wire:click="closeModal"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-lg transition duration-200"
                >
                    Cancel
                </button>
                <button
                    wire:click="confirmDelete"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition duration-200"
                >
                    Delete
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
