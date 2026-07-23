<x-app-layout title="Contacts">
    <x-slot name="headerActions">
        <a href="{{ route('contacts.create') }}" class="btn btn-primary btn-sm">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Contact
        </a>
        <button onclick="document.getElementById('importModal').style.display='flex'" class="btn btn-secondary btn-sm">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/></svg>
            Import
        </button>
    </x-slot>

    {{-- Flash messages --}}
    @if(session('status'))
        <div class="alert alert-success">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('status') }}
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 3a9 9 0 110 18A9 9 0 0112 3z"/></svg>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3>All Contacts <span style="color:#94a3b8;font-weight:400;font-size:.85rem;">({{ $contacts->total() }})</span></h3>
            {{-- Search & Filter --}}
            <form method="GET" action="{{ route('contacts.index') }}" style="display:flex;gap:10px;align-items:center;">
                <div class="search-bar">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or phone…" class="form-control" style="width:220px;padding-left:36px;">
                </div>
                <select name="status" class="form-control" style="width:140px;">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="opted_out" {{ request('status') === 'opted_out' ? 'selected' : '' }}>Opted Out</option>
                </select>
                <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('contacts.index') }}" class="btn btn-secondary btn-sm">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Status</th>
                        <th>Added</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                    <tr>
                        <td style="color:#94a3b8;font-size:.78rem;">{{ $contact->id }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#25d366,#128c7e);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.78rem;font-weight:700;flex-shrink:0;">
                                    {{ strtoupper(substr($contact->first_name ?? $contact->phone_number, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;color:#0f172a;">{{ trim($contact->first_name . ' ' . $contact->last_name) ?: '—' }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-family:monospace;font-size:.82rem;">+{{ $contact->phone_number }}</td>
                        <td>
                            @if($contact->status === 'active')
                                <span class="badge badge-green">Active</span>
                            @else
                                <span class="badge badge-red">Opted Out</span>
                            @endif
                        </td>
                        <td style="color:#94a3b8;font-size:.78rem;">{{ $contact->created_at->format('M d, Y') }}</td>
                        <td style="text-align:right;">
                            <div style="display:flex;gap:8px;justify-content:flex-end;">
                                <a href="{{ route('contacts.message.create', $contact) }}" class="btn btn-primary btn-sm" title="Send Message">
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                    Send
                                </a>
                                <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form action="{{ route('contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Delete this contact?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#94a3b8;padding:40px;">
                            @if(request('search') || request('status'))
                                No contacts matched your filters. <a href="{{ route('contacts.index') }}" style="color:#25d366;">Clear filters</a>
                            @else
                                No contacts yet. <a href="{{ route('contacts.create') }}" style="color:#25d366;">Add one manually</a> or import a list.
                            @endif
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

    {{-- Import Modal --}}
    <div id="importModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:100;align-items:center;justify-content:center;">
        <div style="background:#fff;border-radius:14px;padding:32px;width:460px;max-width:90vw;">
            <h3 style="margin:0 0 6px;font-size:1.1rem;color:#0f172a;">Import Contacts</h3>
            <p style="color:#64748b;font-size:.84rem;margin:0 0 22px;">Upload a CSV or Excel (.xlsx/.xls) file. Required column: <strong>Phone</strong> or <strong>Phone Number</strong>. Optional: <strong>First Name</strong>, <strong>Last Name</strong>.</p>

            <form action="{{ route('contacts.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Select File</label>
                    <input type="file" name="csv_file" accept=".csv,.xlsx,.xls" required class="form-control">
                    <div class="form-hint">Supports .csv, .xlsx, .xls files</div>
                </div>
                <div style="display:flex;gap:10px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Import Now</button>
                    <button type="button" onclick="document.getElementById('importModal').style.display='none'" class="btn btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
