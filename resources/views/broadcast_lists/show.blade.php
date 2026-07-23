<x-app-layout title="Broadcast List Details">
    <x-slot name="headerActions">
        <a href="{{ route('broadcast_lists.index') }}" class="btn btn-secondary btn-sm">
            &larr; Back to Broadcast Lists
        </a>
        <a href="{{ route('broadcast_lists.edit', $broadcastList) }}" class="btn btn-primary btn-sm">
            Edit List
        </a>
        <a href="{{ route('campaigns.create', ['broadcast_list_ids' => [$broadcastList->id]]) }}" class="btn btn-indigo btn-sm">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            Send Campaign to List
        </a>
    </x-slot>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Header Banner Card --}}
    <div class="card" style="margin-bottom:24px;">
        <div class="card-body" style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <h2 style="font-size:1.3rem;font-weight:700;color:#0f172a;margin:0 0 6px;">{{ $broadcastList->name }}</h2>
                <div style="font-size:.85rem;color:#64748b;">
                    {{ $broadcastList->description ?: 'No description provided.' }}
                </div>
            </div>
            <div style="text-align:right;">
                <span class="badge badge-purple" style="font-size:1rem;padding:6px 16px;">
                    {{ number_format($broadcastList->contacts_count) }} Contacts
                </span>
                <div style="font-size:.76rem;color:#94a3b8;margin-top:6px;">
                    Created {{ $broadcastList->created_at->format('M d, Y H:i') }}
                </div>
            </div>
        </div>
    </div>

    {{-- Contacts Table Card --}}
    <div class="card">
        <div class="card-header">
            <h3>List Members <span style="color:#94a3b8;font-weight:400;font-size:.85rem;">({{ $contacts->total() }})</span></h3>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Contact Name</th>
                        <th>Phone Number</th>
                        <th>Status</th>
                        <th>Joined List</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $index => $contact)
                        <tr>
                            <td style="color:#94a3b8;font-size:.8rem;">{{ $contacts->firstItem() + $index }}</td>
                            <td style="font-weight:600;color:#0f172a;">
                                {{ $contact->first_name }} {{ $contact->last_name }}
                            </td>
                            <td style="font-family:monospace;color:#475569;">
                                +{{ $contact->phone_number }}
                            </td>
                            <td>
                                @if($contact->is_active && !$contact->is_opted_out)
                                    <span class="badge badge-green">Active</span>
                                @else
                                    <span class="badge badge-red">Opted Out</span>
                                @endif
                            </td>
                            <td style="font-size:.8rem;color:#64748b;">
                                {{ $contact->pivot->created_at ? $contact->pivot->created_at->format('M d, Y') : 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:#94a3b8;padding:36px;">
                                No contacts assigned to this broadcast list yet. 
                                <a href="{{ route('broadcast_lists.edit', $broadcastList) }}" style="color:#25d366;font-weight:600;">Edit list to add contacts →</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($contacts->hasPages())
            <div style="padding:16px 22px;border-top:1px solid #f1f5f9;">
                {{ $contacts->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
