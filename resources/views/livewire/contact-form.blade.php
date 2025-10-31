<div class="p-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">
                {{ $isEdit ? 'Edit Contact' : 'Create Contact' }}
            </h1>
        </div>

        <!-- Alerts -->
        <livewire:alert-success />
        <livewire:alert-error />

        <!-- Form -->
        <form action="{{ $isEdit ? route('contact.update', $contact->contact_id) : route('contact.store') }}" method="POST" class="bg-white rounded-lg shadow-md p-8">
            @csrf

            <!-- First Name -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    First Name
                </label>
                <input 
                    type="text"
                    name="first_name"
                    value="{{ old('first_name', $first_name) }}"
                    placeholder="Enter first name"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                @error('first_name') 
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> 
                @enderror
            </div>

            <!-- Last Name -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Last Name
                </label>
                <input 
                    type="text"
                    name="last_name"
                    value="{{ old('last_name', $last_name) }}"
                    placeholder="Enter last name"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                @error('last_name') 
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> 
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Email
                </label>
                <input 
                    type="email"
                    name="email"
                    value="{{ old('email', $email) }}"
                    placeholder="Enter email address"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                @error('email') 
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> 
                @enderror
            </div>

            <!-- Phone -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Phone
                </label>
                <input 
                    type="text"
                    name="phone"
                    value="{{ old('phone', $phone) }}"
                    placeholder="Enter phone number"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                @error('phone') 
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> 
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button 
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200"
                >
                    {{ $isEdit ? 'Update Contact' : 'Create Contact' }}
                </button>
                <a 
                    href="{{ route('contact.index') }}"
                    class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-3 px-6 rounded-lg transition duration-200 inline-block"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
