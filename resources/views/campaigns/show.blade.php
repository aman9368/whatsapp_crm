<x-app-layout title="Campaign Analytics">
    <x-slot name="headerActions">
        <div style="display:flex;gap:8px;align-items:center;">
            @if(in_array($campaign->status->value, ['draft', 'scheduled']))
                <form method="POST" action="{{ route('campaigns.run', $campaign->id) }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">Run Broadcast</button>
                </form>
                <a href="{{ route('campaigns.edit', $campaign->id) }}" class="btn btn-secondary btn-sm">Edit</a>
            @elseif($campaign->status->value === 'running')
                <form method="POST" action="{{ route('campaigns.pause', $campaign->id) }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">Pause</button>
                </form>
                <form method="POST" action="{{ route('campaigns.cancel', $campaign->id) }}" onsubmit="return confirm('Cancel this broadcast?');" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                </form>
            @elseif($campaign->status->value === 'paused')
                <form method="POST" action="{{ route('campaigns.resume', $campaign->id) }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">Resume</button>
                </form>
            @endif

            <form method="POST" action="{{ route('campaigns.duplicate', $campaign->id) }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">Copy</button>
            </form>
            <a href="{{ route('campaigns.index') }}" class="btn btn-secondary btn-sm">&larr; Back</a>
        </div>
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
        <div class="card-body" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;">
            <div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <h2 style="font-size:1.4rem;font-weight:700;color:#0f172a;margin:0;">{{ $campaign->name }}</h2>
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
                </div>
                <div style="font-size:.82rem;color:#64748b;margin-top:4px;">
                    Created {{ $campaign->created_at->format('M d, Y H:i') }} &bull; Template: <strong>{{ $campaign->template?->name ?? 'N/A' }}</strong>
                </div>
            </div>

            <div style="width:280px;">
                <div style="display:flex;justify-content:space-between;font-size:.8rem;font-weight:600;color:#0f172a;margin-bottom:4px;">
                    <span>Broadcast Progress</span>
                    <span>{{ $statistics['progress_percentage'] }}%</span>
                </div>
                <div class="progress" style="height:10px;">
                    <div class="progress-bar" style="width: {{ $statistics['progress_percentage'] }}%;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- 6 Stat Cards --}}
    <div style="display:grid;grid-template-columns:repeat(6,1fr);gap:14px;margin-bottom:28px;">
        <div class="stat-card" style="padding:16px;text-align:center;">
            <div class="label" style="font-size:.72rem;">Total</div>
            <div class="value" style="font-size:1.5rem;">{{ number_format($statistics['total_contacts']) }}</div>
        </div>
        <div class="stat-card" style="padding:16px;text-align:center;">
            <div class="label" style="font-size:.72rem;">Processed</div>
            <div class="value" style="font-size:1.5rem;color:#6366f1;">{{ number_format($statistics['processed_contacts']) }}</div>
        </div>
        <div class="stat-card" style="padding:16px;text-align:center;">
            <div class="label" style="font-size:.72rem;">Sent</div>
            <div class="value" style="font-size:1.5rem;color:#16a34a;">{{ number_format($statistics['successful_contacts']) }}</div>
        </div>
        <div class="stat-card" style="padding:16px;text-align:center;">
            <div class="label" style="font-size:.72rem;">Failed</div>
            <div class="value" style="font-size:1.5rem;color:#dc2626;">{{ number_format($statistics['failed_contacts']) }}</div>
        </div>
        <div class="stat-card" style="padding:16px;text-align:center;">
            <div class="label" style="font-size:.72rem;">Success Rate</div>
            <div class="value" style="font-size:1.5rem;color:#0d9488;">{{ $statistics['success_rate'] }}%</div>
        </div>
        <div class="stat-card" style="padding:16px;text-align:center;">
            <div class="label" style="font-size:.72rem;">Delivery Rate</div>
            <div class="value" style="font-size:1.5rem;color:#7e22ce;">{{ $statistics['delivery_rate'] }}%</div>
        </div>
    </div>

    {{-- Contact Logs Table --}}
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h3>Contact Delivery Status</h3>
            <form method="GET" action="{{ route('campaigns.show', $campaign->id) }}">
                <select name="queue_status" onchange="this.form.submit()" class="form-control" style="width:160px;font-size:.78rem;padding:5px 10px;">
                    <option value="">All Contact Statuses</option>
                    <option value="pending" {{ request('queue_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="queued" {{ request('queue_status') === 'queued' ? 'selected' : '' }}>Queued</option>
                    <option value="processing" {{ request('queue_status') === 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="sent" {{ request('queue_status') === 'sent' ? 'selected' : '' }}>Sent</option>
                    <option value="delivered" {{ request('queue_status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="read" {{ request('queue_status') === 'read' ? 'selected' : '' }}>Read</option>
                    <option value="failed" {{ request('queue_status') === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Contact</th>
                        <th>Phone</th>
                        <th>Queue Status</th>
                        <th>Message ID</th>
                        <th>Timestamps</th>
                        <th>Error Logs</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($campaignContacts as $cc)
                    <tr>
                        <td style="font-weight:600;color:#0f172a;">
                            {{ $cc->contact?->first_name }} {{ $cc->contact?->last_name }}
                        </td>
                        <td style="font-family:monospace;font-size:.82rem;">
                            +{{ $cc->contact?->phone_number ?? $cc->contact?->phone }}
                        </td>
                        <td>
                            @php
                                $cBadge = [
                                    'pending' => 'badge-gray',
                                    'queued' => 'badge-blue',
                                    'processing' => 'badge-yellow',
                                    'sent' => 'badge-green',
                                    'delivered' => 'badge-green',
                                    'read' => 'badge-purple',
                                    'failed' => 'badge-red',
                                ][$cc->queue_status->value] ?? 'badge-gray';
                            @endphp
                            <span class="badge {{ $cBadge }}">{{ strtoupper($cc->queue_status->value) }}</span>
                        </td>
                        <td style="font-family:monospace;font-size:.76rem;color:#64748b;">
                            {{ $cc->provider_message_id ?? '-' }}
                        </td>
                        <td style="color:#94a3b8;font-size:.78rem;">
                            @if($cc->sent_at)
                                Sent: {{ $cc->sent_at->format('H:i:s') }}
                            @elseif($cc->failed_at)
                                Failed: {{ $cc->failed_at->format('H:i:s') }}
                            @else
                                -
                            @endif
                        </td>
                        <td style="color:#dc2626;font-size:.78rem;">
                            {{ $cc->error_message ?? '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#94a3b8;padding:30px;">
                            No contact records found for this status filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($campaignContacts->hasPages())
        <div style="padding:16px 22px;border-top:1px solid #f1f5f9;">
            {{ $campaignContacts->links() }}
        </div>
        @endif
    </div>

    {{-- Audit Log Card --}}
    <div class="card">
        <div class="card-header">
            <h3>Audit Log History</h3>
        </div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:12px;">
                @forelse ($campaign->logs as $log)
                    <div style="font-size:.82rem;padding-bottom:10px;border-bottom:1px solid #f1f5f9;">
                        <span style="font-weight:700;color:#0f172a;">{{ $log->action }}</span>
                        <span style="color:#94a3b8;font-size:.75rem;">&bull; {{ $log->created_at->format('M d, H:i:s') }}</span>
                        <div style="color:#475569;margin-top:2px;">{{ $log->message }}</div>
                    </div>
                @empty
                    <div style="color:#94a3b8;font-size:.82rem;">No audit logs recorded yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
