<?php

namespace App\Modules\Contacts\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Contacts\Models\BroadcastList;
use App\Modules\Contacts\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BroadcastListController extends Controller
{
    public function index(Request $request): View
    {
        $query = BroadcastList::withCount('contacts')->latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->query('search') . '%');
        }

        $broadcastLists = $query->paginate(10)->withQueryString();

        $stats = [
            'total_lists' => BroadcastList::count(),
            'total_contacts' => Contact::where('is_active', true)->count(),
        ];

        return view('broadcast_lists.index', compact('broadcastLists', 'stats'));
    }

    public function create(): View
    {
        $contacts = Contact::where('is_active', true)->get();

        return view('broadcast_lists.create', compact('contacts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'contact_ids' => 'nullable|array',
            'contact_ids.*' => 'integer|exists:contacts,id',
        ]);

        $broadcastList = BroadcastList::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'created_by' => $request->user()?->id ?? 1,
        ]);

        if (!empty($validated['contact_ids'])) {
            $broadcastList->contacts()->sync($validated['contact_ids']);
        }

        return redirect()->route('broadcast_lists.index')
            ->with('success', 'Broadcast List created successfully!');
    }

    public function show(BroadcastList $broadcastList): View
    {
        $broadcastList->loadCount('contacts');
        $contacts = $broadcastList->contacts()->paginate(15);

        return view('broadcast_lists.show', compact('broadcastList', 'contacts'));
    }

    public function edit(BroadcastList $broadcastList): View
    {
        $contacts = Contact::where('is_active', true)->get();
        $assignedContactIds = $broadcastList->contacts()->pluck('contacts.id')->toArray();

        return view('broadcast_lists.edit', compact('broadcastList', 'contacts', 'assignedContactIds'));
    }

    public function update(Request $request, BroadcastList $broadcastList): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'contact_ids' => 'nullable|array',
            'contact_ids.*' => 'integer|exists:contacts,id',
        ]);

        $broadcastList->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        $broadcastList->contacts()->sync($validated['contact_ids'] ?? []);

        return redirect()->route('broadcast_lists.show', $broadcastList->id)
            ->with('success', 'Broadcast List updated successfully!');
    }

    public function destroy(BroadcastList $broadcastList): RedirectResponse
    {
        $broadcastList->delete();

        return redirect()->route('broadcast_lists.index')
            ->with('success', 'Broadcast List deleted successfully.');
    }
}
