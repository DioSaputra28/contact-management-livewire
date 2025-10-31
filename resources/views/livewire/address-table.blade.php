<div>
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Address List</h2>

        <!-- Alerts -->
        <livewire:alert-success />
        <livewire:alert-error />

        <!-- Delete Modal -->
        <livewire:modal-delete />

        <!-- Search Input -->
        <div class="mb-6">
            <input
                type="text"
                wire:model.live="search"
                placeholder="Search by street, city, province, country, or postal code..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100 border-b border-gray-300">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Street</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">City</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Province</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Country</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Postal Code</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->addresses as $address)
                        <tr wire:key='{{ $address->address_id }}' class="border-b border-gray-200 hover:bg-gray-50 transition">
                            <td class="px-6 py-3 text-sm text-gray-800">{{ $address->street }}</td>
                            <td class="px-6 py-3 text-sm text-gray-800">{{ $address->city }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $address->province }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $address->country }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $address->postal_code }}</td>
                            <td class="px-6 py-3 text-sm">
                                <a href="{{ route('address.edit', $address->address_id) }}" class="text-blue-600 hover:text-blue-800 font-semibold mr-4">
                                    Edit
                                </a>
                                <button
                                    wire:click="$dispatch('show-delete-modal', { id: {{ $address->address_id }}, type: 'address', name: '{{ $address->street }}' })"
                                    class="text-red-600 hover:text-red-800 font-semibold"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                No addresses found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Result Count -->
        <div class="mt-4 text-sm text-gray-600">
            Showing {{ count($this->addresses) }} address(es)
        </div>
    </div>
</div>
