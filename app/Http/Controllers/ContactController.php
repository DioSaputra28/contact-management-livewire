<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('contact.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email',
            'phone' => 'required|string|max:20',
        ], [
            'first_name.required' => 'First name is required',
            'first_name.max' => 'First name maximum 255 characters',
            'last_name.required' => 'Last name is required',
            'last_name.max' => 'Last name maximum 255 characters',
            'email.required' => 'Email is required',
            'email.email' => 'Email format is invalid',
            'email.unique' => 'Email already exists',
            'phone.required' => 'Phone is required',
            'phone.max' => 'Phone maximum 20 characters',
        ]);

        try {
            Contact::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('contact.index')->with('success', 'Contact created successfully');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to create contact']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $contact = Contact::findOrFail($id);
        return view('contact.edit', compact('contact'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $contact = Contact::findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email,' . $contact->contact_id . ',contact_id',
            'phone' => 'required|string|max:20',
        ], [
            'first_name.required' => 'First name is required',
            'first_name.max' => 'First name maximum 255 characters',
            'last_name.required' => 'Last name is required',
            'last_name.max' => 'Last name maximum 255 characters',
            'email.required' => 'Email is required',
            'email.email' => 'Email format is invalid',
            'email.unique' => 'Email already exists',
            'phone.required' => 'Phone is required',
            'phone.max' => 'Phone maximum 20 characters',
        ]);

        try {
            $contact->update([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
            ]);

            return redirect()->route('contact.index')->with('success', 'Contact updated successfully');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to update contact']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $contact = Contact::findOrFail($id);
            $contact->delete();

            return redirect()->route('contact.index')->with('success', 'Contact deleted successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete contact']);
        }
    }
}
