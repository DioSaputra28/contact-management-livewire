<div>
    <div class="p-8">
        <!-- Header with Create Button -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Contacts</h1>
            <a href="{{ route('contact.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200">
                + Create Contact
            </a>
        </div>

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
                placeholder="Search by name, email, or phone..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b border-gray-300">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">First Name</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Last Name</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Phone</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->contacts as $contact)
                        <tr wire:key='{{ $contact->contact_id }}' class="border-b border-gray-200 hover:bg-gray-50 transition">
                            <td class="px-6 py-3 text-sm text-gray-800">{{ $contact->first_name }}</td>
                            <td class="px-6 py-3 text-sm text-gray-800">{{ $contact->last_name }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $contact->email }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $contact->phone }}</td>
                            <td class="px-6 py-3 text-sm">
                                <a href="{{ route('contact.edit', $contact->contact_id) }}" class="text-blue-600 hover:text-blue-800 font-semibold mr-4">
                                    Edit
                                </a>
                                <button
                                    wire:click="$dispatch('show-delete-modal', { id: {{ $contact->contact_id }}, type: 'contact', name: '{{ $contact->first_name }} {{ $contact->last_name }}' })"
                                    class="text-red-600 hover:text-red-800 font-semibold"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                No contacts found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Result Count -->
        <div class="mt-4 text-sm text-gray-600">
            Showing {{ count($this->contacts) }} contact(s)
        </div>
    </div>
</div>
