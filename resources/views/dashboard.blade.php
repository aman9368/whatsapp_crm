<x-app-layout title="Dashboard">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:28px;">
        {{-- Stat: Total Contacts --}}
        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#dcfce7;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#16a34a"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div class="label">Total Contacts</div>
            </div>
            <div class="value">{{ number_format($stats['total_contacts']) }}</div>
            <div class="trend">{{ $stats['active_contacts'] }} active &bull; {{ $stats['opted_out'] }} opted out</div>
        </div>

        {{-- Stat: Templates --}}
        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#dbeafe;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#1d4ed8"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01-2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="label">Templates</div>
            </div>
            <div class="value">{{ $stats['templates'] }}</div>
            <div class="trend">{{ $stats['approved_templates'] }} approved</div>
        </div>

        {{-- Stat: Broadcast Lists --}}
        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#f3e8ff;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#7e22ce"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </div>
                <div class="label">Broadcast Lists</div>
            </div>
            <div class="value">{{ $stats['broadcast_lists'] }}</div>
            <div class="trend">Target recipient groups</div>
        </div>

        {{-- Stat: Messages Sent --}}
        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#fef9c3;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#a16207"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                </div>
                <div class="label">Campaign Messages Sent</div>
            </div>
            <div class="value">{{ number_format($stats['messages_sent']) }}</div>
            <div class="trend">across {{ $stats['total_campaigns'] }} campaigns</div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h3>Quick Actions</h3>
        </div>
        <div class="card-body" style="display:flex;gap:12px;flex-wrap:wrap;">
            <a href="{{ route('campaigns.create') }}" class="btn btn-primary">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create Campaign
            </a>
            <a href="{{ route('broadcast_lists.create') }}" class="btn btn-indigo">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                New Broadcast List
            </a>
            <a href="{{ route('contacts.create') }}" class="btn btn-secondary">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Contact
            </a>
            <a href="{{ route('templates.sync') }}" class="btn btn-secondary">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Sync Templates
            </a>
        </div>
    </div>

    {{-- Recent Broadcast Lists --}}
    <div class="card">
        <div class="card-header">
            <h3>Recent Broadcast Lists</h3>
            <a href="{{ route('broadcast_lists.index') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>List Name</th>
                        <th>Description</th>
                        <th>Recipients</th>
                        <th>Created</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBroadcastLists as $list)
                    <tr>
                        <td><strong>{{ $list->name }}</strong></td>
                        <td style="color:#64748b;font-size:.84rem;">{{ $list->description ?: 'No description' }}</td>
                        <td>
                            <span class="badge badge-purple">{{ number_format($list->contacts_count) }} contacts</span>
                        </td>
                        <td style="color:#94a3b8;font-size:.78rem;">{{ $list->created_at->diffForHumans() }}</td>
                        <td><a href="{{ route('broadcast_lists.show', $list) }}" class="btn btn-secondary btn-sm">View</a></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:#94a3b8;padding:32px;">No Broadcast Lists created yet. <a href="{{ route('broadcast_lists.create') }}" style="color:#25d366;">Create one now →</a></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
