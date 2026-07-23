<x-app-layout title="Campaigns Management">
    <x-slot name="headerActions">
        <a href="{{ route('campaigns.create') }}" class="btn btn-primary btn-sm">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Campaign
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
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:28px;">
        {{-- Total Campaigns --}}
        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#e0e7ff;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#4338ca"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div class="label">Total Campaigns</div>
            </div>
            <div class="value">{{ number_format($stats['total']) }}</div>
            <div class="trend">All time created</div>
        </div>

        {{-- Active / Running --}}
        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#fef3c7;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#d97706"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div class="label">Active Running</div>
            </div>
            <div class="value" style="color:#d97706;">{{ number_format($stats['running']) }}</div>
            <div class="trend">Currently processing</div>
        </div>

        {{-- Completed --}}
        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#dcfce7;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#16a34a"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="label">Completed</div>
            </div>
            <div class="value" style="color:#16a34a;">{{ number_format($stats['completed']) }}</div>
            <div class="trend">Finished broadcasts</div>
        </div>

        {{-- Messages Sent --}}
        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#f3e8ff;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#7e22ce"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <div class="label">Messages Reached</div>
            </div>
            <div class="value" style="color:#7e22ce;">{{ number_format($stats['total_contacts_reached']) }}</div>
            <div class="trend">Contacts delivered</div>
        </div>
    </div>

    {{-- Main Card --}}
    <div class="card">
        <div class="card-header">
            <h3>All Campaigns <span style="color:#94a3b8;font-weight:400;font-size:.85rem;">({{ $campaigns->total() }})</span></h3>
            
            {{-- Search & Filter Form --}}
            <form method="GET" action="{{ route('campaigns.index') }}" style="display:flex;gap:10px;align-items:center;">
                <div class="search-bar">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search campaign name..." class="form-control" style="width:220px;padding-left:36px;">
                </div>
                <select name="status" onchange="this.form.submit()" class="form-control" style="width:150px;">
                    <option value="">All Statuses</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    <option value="running" {{ request('status') === 'running' ? 'selected' : '' }}>Running</option>
                    <option value="paused" {{ request('status') === 'paused' ? 'selected' : '' }}>Paused</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('campaigns.index') }}" class="btn btn-secondary btn-sm">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Campaign Name</th>
                        <th>Template</th>
                        <th>Status</th>
                        <th>Progress</th>
                        <th>Contacts</th>
                        <th>Created At</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($campaigns as $campaign)
                    <tr>
                        <td>
                            <a href="{{ route('campaigns.show', $campaign->id) }}" style="font-weight:600;color:#0f172a;text-decoration:none;">
                                {{ $campaign->name }}
                            </a>
                            @if($campaign->description)
                                <div style="font-size:.75rem;color:#94a3b8;margin-top:2px;">{{ $campaign->description }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-gray">{{ $campaign->template?->name ?? 'N/A' }}</span>
                        </td>
                        <td>
                            @php
                                $badgeClass = [
                                    'draft' => 'badge-gray',
                                    'scheduled' => 'badge-blue',
                                    'running' => 'badge-yellow',
                                    'paused' => 'badge-yellow',
                                    'completed' => 'badge-green',
                                    'cancelled' => 'badge-red',
                                    'failed' => 'badge-red',
                                ][$campaign->status->value] ?? 'badge-gray';
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ strtoupper($campaign->status->value) }}</span>
                        </td>
                        <td style="width:160px;">
                            <div style="display:flex;justify-content:space-between;font-size:.75rem;color:#64748b;margin-bottom:4px;">
                                <span>{{ $campaign->progress_percentage }}%</span>
                                <span>{{ $campaign->processed_contacts }}/{{ $campaign->total_contacts }}</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: {{ $campaign->progress_percentage }}%;"></div>
                            </div>
                        </td>
                        <td style="font-weight:600;color:#0f172a;">
                            {{ number_format($campaign->total_contacts) }}
                        </td>
                        <td style="color:#94a3b8;font-size:.78rem;">
                            {{ $campaign->created_at->format('M d, Y H:i') }}
                        </td>
                        <td style="text-align:right;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="{{ route('campaigns.show', $campaign->id) }}" class="btn btn-secondary btn-sm" title="View Progress">
                                    View
                                </a>

                                @if(in_array($campaign->status->value, ['draft', 'scheduled']))
                                    <form method="POST" action="{{ route('campaigns.run', $campaign->id) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm" title="Run Broadcast">Run</button>
                                    </form>
                                    <a href="{{ route('campaigns.edit', $campaign->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                @endif

                                <form method="POST" action="{{ route('campaigns.duplicate', $campaign->id) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-sm" title="Duplicate">Copy</button>
                                </form>

                                <form method="POST" action="{{ route('campaigns.destroy', $campaign->id) }}" method="POST" onsubmit="return confirm('Delete this campaign?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:#94a3b8;padding:40px;">
                            No campaigns found. <a href="{{ route('campaigns.create') }}" style="color:#25d366;">Create one now</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($campaigns->hasPages())
        <div style="padding:16px 22px;border-top:1px solid #f1f5f9;">
            {{ $campaigns->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
