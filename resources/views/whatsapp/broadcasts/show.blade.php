<x-app-layout title="Broadcast Stats">
    <x-slot name="headerActions">
        <a href="{{ route('broadcasts.index') }}" class="btn btn-secondary btn-sm">← All Broadcasts</a>
    </x-slot>

    {{-- Campaign title card --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
            <div>
                <h2 style="font-size:1.2rem;font-weight:700;color:#0f172a;margin:0 0 4px;">{{ $broadcast->name }}</h2>
                <div style="font-size:.82rem;color:#64748b;">
                    Template: <strong>{{ $broadcast->template->name ?? 'N/A' }}</strong>
                    &bull; Created {{ $broadcast->created_at->format('M d, Y H:i') }}
                    @if($broadcast->scheduled_at)
                        &bull; Scheduled for {{ $broadcast->scheduled_at->format('M d, Y H:i') }}
                    @endif
                </div>
            </div>
            <div>
                @if($broadcast->status === 'completed')
                    <span class="badge badge-green" style="font-size:.85rem;padding:6px 14px;">Completed</span>
                @elseif($broadcast->status === 'processing')
                    <span class="badge badge-blue" style="font-size:.85rem;padding:6px 14px;">Processing</span>
                @elseif($broadcast->scheduled_at && $broadcast->scheduled_at->isFuture())
                    <span class="badge badge-purple" style="font-size:.85rem;padding:6px 14px;">Scheduled</span>
                @else
                    <span class="badge badge-yellow" style="font-size:.85rem;padding:6px 14px;">{{ ucfirst($broadcast->status) }}</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Stat cards --}}
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">
        <div class="stat-card">
            <div class="icon-wrap" style="background:#dbeafe;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#1d4ed8"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div class="label">Total Targeted</div>
            <div class="value">{{ number_format($stats['total']) }}</div>
        </div>
        <div class="stat-card">
            <div class="icon-wrap" style="background:#dcfce7;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#16a34a"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div class="label">Successfully Sent</div>
            <div class="value" style="color:#15803d;">{{ number_format($stats['sent']) }}</div>
        </div>
        <div class="stat-card">
            <div class="icon-wrap" style="background:#fee2e2;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#dc2626"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <div class="label">Failed</div>
            <div class="value" style="color:#dc2626;">{{ number_format($stats['failed']) }}</div>
        </div>
        <div class="stat-card">
            <div class="icon-wrap" style="background:#fef9c3;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#a16207"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <div class="label">Delivery Rate</div>
            @php $rate = $stats['total'] > 0 ? round(($stats['sent'] / $stats['total']) * 100, 1) : 0; @endphp
            <div class="value">{{ $rate }}%</div>
        </div>
    </div>

    {{-- Progress bar --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h3>Delivery Progress</h3></div>
        <div class="card-body">
            <div style="display:flex;justify-content:space-between;font-size:.82rem;color:#64748b;margin-bottom:8px;">
                <span>{{ $stats['sent'] }} sent out of {{ $stats['total'] }}</span>
                <span>{{ $rate }}%</span>
            </div>
            <div class="progress" style="height:14px;">
                <div class="progress-bar" style="width:{{ $rate }}%;"></div>
            </div>
            @if($stats['failed'] > 0)
            <div style="margin-top:10px;font-size:.78rem;color:#dc2626;">⚠ {{ $stats['failed'] }} messages failed to deliver.</div>
            @endif
        </div>
    </div>

    {{-- Template Details --}}
    @if($broadcast->template)
    <div class="card">
        <div class="card-header"><h3>Template Used</h3></div>
        <div class="card-body">
            <div style="display:flex;gap:20px;flex-wrap:wrap;">
                <div><span style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;">Name</span><div style="margin-top:3px;font-weight:600;">{{ $broadcast->template->name }}</div></div>
                <div><span style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;">Language</span><div style="margin-top:3px;">{{ strtoupper($broadcast->template->language) }}</div></div>
                <div><span style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;">Category</span><div style="margin-top:3px;">{{ $broadcast->template->category }}</div></div>
            </div>
        </div>
    </div>
    @endif
</x-app-layout>
