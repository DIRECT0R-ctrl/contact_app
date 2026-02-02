<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Group;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $groups = Group::orderBy('name')->get();

        $query = Contact::with('group')->orderBy('name');

        if ($request->filled('group_id')) {
            $query->where('group_id', $request->input('group_id'));
        }

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where('name', 'ILIKE', "%{$q}%"); // Postgres case-insensitive
        }

        $contacts = $query->get();

        return view('contacts.index', compact('contacts', 'groups'));
    }

    public function create()
    {
        $groups = Group::orderBy('name')->get();
        return view('contacts.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'name' => 'required|string|max:200',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        Contact::create($validated);

        return redirect('/contacts')->with('success', 'Contact created successfully.');
    }

    public function edit(Contact $contact)
    {
        $groups = Group::orderBy('name')->get();
        return view('contacts.edit', compact('contact', 'groups'));
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'name' => 'required|string|max:200',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        $contact->update($validated);

        return redirect('/contacts')->with('success', 'Contact updated successfully.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect('/contacts')->with('success', 'Contact deleted successfully.');
    }
}

