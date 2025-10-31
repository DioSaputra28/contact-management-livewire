<div>
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            {{ $isEdit ? 'Edit Address' : 'Add New Address' }}
        </h2>

        <form action="{{ $isEdit ? route('address.update', $address->address_id) : route('address.store') }}" method="POST">
            @csrf
            @if($isEdit)
                @method('POST')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <!-- Street -->
                <div class="md:col-span-2">
                    <label for="street" class="block text-sm font-semibold text-gray-700 mb-2">Street</label>
                    <input
                        type="text"
                        id="street"
                        name="street"
                        value="{{ old('street', $street) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('street') border-red-500 @enderror"
                        placeholder="Enter street address"
                    >
                    @error('street')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- City -->
                <div>
                    <label for="city" class="block text-sm font-semibold text-gray-700 mb-2">City</label>
                    <input
                        type="text"
                        id="city"
                        name="city"
                        value="{{ old('city', $city) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('city') border-red-500 @enderror"
                        placeholder="Enter city"
                    >
                    @error('city')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Province -->
                <div>
                    <label for="province" class="block text-sm font-semibold text-gray-700 mb-2">Province</label>
                    <input
                        type="text"
                        id="province"
                        name="province"
                        value="{{ old('province', $province) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('province') border-red-500 @enderror"
                        placeholder="Enter province"
                    >
                    @error('province')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Country -->
                <div>
                    <label for="country" class="block text-sm font-semibold text-gray-700 mb-2">Country</label>
                    <input
                        type="text"
                        id="country"
                        name="country"
                        value="{{ old('country', $country) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('country') border-red-500 @enderror"
                        placeholder="Enter country"
                    >
                    @error('country')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Postal Code -->
                <div>
                    <label for="postal_code" class="block text-sm font-semibold text-gray-700 mb-2">Postal Code</label>
                    <input
                        type="text"
                        id="postal_code"
                        name="postal_code"
                        value="{{ old('postal_code', $postal_code) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('postal_code') border-red-500 @enderror"
                        placeholder="Enter postal code"
                    >
                    @error('postal_code')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contact ID -->
                <div class="md:col-span-2">
                    <label for="contact_id" class="block text-sm font-semibold text-gray-700 mb-2">Contact ID</label>
                    {{-- <input
                        type="number"
                        id="contact_id"
                        name="contact_id"
                        value="{{ old('contact_id', $contact_id) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('contact_id') border-red-500 @enderror"
                        placeholder="Enter contact ID"
                    > --}}
                    <select name="contact_id" id="contact_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('contact_id') border-red-500 @enderror" required>
                        <option value="">Select Contact</option>
                        @foreach($this->contacts as $contact)
                            <option value="{{ $contact->contact_id }}" {{ $contact->contact_id == $contact_id ? 'selected' : '' }}>
                                {{ $contact->first_name }} {{ $contact->last_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('contact_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-3">
                @if($isEdit)
                    <a href="{{ route('address.index') }}" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-lg transition duration-200">
                        Cancel
                    </a>
                @endif
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition duration-200">
                    {{ $isEdit ? 'Update Address' : 'Add Address' }}
                </button>
            </div>
        </form>
    </div>
</div>
