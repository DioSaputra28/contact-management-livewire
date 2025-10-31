<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('address.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'contact_id' => 'required|exists:contacts,contact_id',
        ], [
            'street.required' => 'Street is required',
            'street.max' => 'Street maximum 255 characters',
            'city.required' => 'City is required',
            'city.max' => 'City maximum 255 characters',
            'province.required' => 'Province is required',
            'province.max' => 'Province maximum 255 characters',
            'country.required' => 'Country is required',
            'country.max' => 'Country maximum 255 characters',
            'postal_code.required' => 'Postal code is required',
            'postal_code.max' => 'Postal code maximum 20 characters',
            'contact_id.required' => 'Contact ID is required',
            'contact_id.exists' => 'Contact ID does not exist',
        ]);

        try {
            Address::create([
                'street' => $validated['street'],
                'city' => $validated['city'],
                'province' => $validated['province'],
                'country' => $validated['country'],
                'postal_code' => $validated['postal_code'],
                'contact_id' => $validated['contact_id'],
            ]);

            return redirect()->route('address.index')->with('success', 'Address created successfully');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to create address']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $address = Address::findOrFail($id);
        return view('address.edit', compact('address'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $address = Address::findOrFail($id);

        $validated = $request->validate([
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'contact_id' => 'required|exists:contacts,contact_id',
        ], [
            'street.required' => 'Street is required',
            'street.max' => 'Street maximum 255 characters',
            'city.required' => 'City is required',
            'city.max' => 'City maximum 255 characters',
            'province.required' => 'Province is required',
            'province.max' => 'Province maximum 255 characters',
            'country.required' => 'Country is required',
            'country.max' => 'Country maximum 255 characters',
            'postal_code.required' => 'Postal code is required',
            'postal_code.max' => 'Postal code maximum 20 characters',
            'contact_id.required' => 'Contact ID is required',
            'contact_id.exists' => 'Contact ID does not exist',
        ]);

        try {
            $address->update([
                'street' => $validated['street'],
                'city' => $validated['city'],
                'province' => $validated['province'],
                'country' => $validated['country'],
                'postal_code' => $validated['postal_code'],
                'contact_id' => $validated['contact_id'],
            ]);

            return redirect()->route('address.index')->with('success', 'Address updated successfully');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to update address']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $address = Address::findOrFail($id);
            $address->delete();

            return redirect()->route('address.index')->with('success', 'Address deleted successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete address']);
        }
    }
}
