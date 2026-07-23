<x-app-layout title="Broadcast Lists">
    <x-slot name="headerActions">
        <a href="{{ route('broadcast_lists.create') }}" class="btn btn-primary btn-sm">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Broadcast List
        </a>
    </x-slot>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 3a9 9 0 110 18A9 9 0 0112 3z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Stat Cards Grid --}}
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:18px;margin-bottom:28px;">
        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#dbeafe;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#1d4ed8"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div class="label">Total Broadcast Lists</div>
            </div>
            <div class="value" style="color:#1d4ed8;">{{ number_format($stats['total_lists']) }}</div>
            <div class="trend">Created contact audience groups</div>
        </div>

        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#dcfce7;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#15803d"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div class="label">Total Active Contacts</div>
            </div>
            <div class="value" style="color:#15803d;">{{ number_format($stats['total_contacts']) }}</div>
            <div class="trend">Available for broadcast campaigns</div>
        </div>
    </div>

    {{-- Main Card --}}
    <div class="card">
        <div class="card-header">
            <h3>All Broadcast Lists <span style="color:#94a3b8;font-weight:400;font-size:.85rem;">({{ $broadcastLists->total() }})</span></h3>
            
            <form method="GET" action="{{ route('broadcast_lists.index') }}" style="display:flex;gap:10px;align-items:center;">
                <div class="search-bar">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search list name..." class="form-control" style="width:240px;padding-left:36px;">
                </div>
                <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
                @if(request('search'))
                    <a href="{{ route('broadcast_lists.index') }}" class="btn btn-secondary btn-sm">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>List Name</th>
                        <th>Description</th>
                        <th>Recipients Count</th>
                        <th>Created At</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($broadcastLists as $list)
                        <tr>
                            <td>
                                <a href="{{ route('broadcast_lists.show', $list) }}" style="font-weight:600;color:#0f172a;text-decoration:none;">
                                    {{ $list->name }}
                                </a>
                            </td>
                            <td style="color:#64748b;max-width:280px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $list->description ?: 'No description provided' }}
                            </td>
                            <td>
                                <span class="badge badge-purple" style="font-size:.8rem;padding:4px 10px;">
                                    {{ number_format($list->contacts_count) }} contacts
                                </span>
                            </td>
                            <td style="font-size:.8rem;color:#64748b;">
                                {{ $list->created_at->format('M d, Y H:i') }}
                            </td>
                            <td style="text-align:right;">
                                <div style="display:inline-flex;gap:6px;">
                                    <a href="{{ route('broadcast_lists.show', $list) }}" class="btn btn-secondary btn-sm">View</a>
                                    <a href="{{ route('broadcast_lists.edit', $list) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('broadcast_lists.destroy', $list) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this broadcast list?');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:#94a3b8;padding:40px;">
                                No Broadcast Lists created yet. 
                                <a href="{{ route('broadcast_lists.create') }}" style="color:#25d366;font-weight:600;">Create your first Broadcast List →</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($broadcastLists->hasPages())
            <div style="padding:16px 22px;border-top:1px solid #f1f5f9;">
                {{ $broadcastLists->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
