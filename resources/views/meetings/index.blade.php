<x-app-layout title="Meetings Dashboard">
    <x-slot name="headerActions">
        <form method="POST" action="{{ route('meetings.sync') }}" style="display:inline-block; margin-right:8px;">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm"
                style="background:#f1f5f9;color:#0f172a;border:1px solid #cbd5e1;font-weight:600;">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Sync Meetings
            </button>
        </form>

        <a href="{{ route('meetings.create') }}" class="btn btn-primary btn-sm"
            style="background:#25d366;color:#0f172a;border:none;font-weight:600;">
            Schedule Meeting
        </a>
    </x-slot>

    @if(session('status'))
    <div class="alert alert-success" style="margin-bottom:20px;">{{ session('status') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-error" style="margin-bottom:20px;">{{ session('error') }}</div>
    @endif

    @push('styles')
    <style>
        @keyframes pulse-green-dot {
            0% {
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
                transform: scale(0.95);
            }
            70% {
                box-shadow: 0 0 0 6px rgba(34, 197, 94, 0);
                transform: scale(1);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0);
                transform: scale(0.95);
            }
        }
    </style>
    @endpush

    {{-- Connected Accounts Bar --}}
    <div class="card" style="margin-bottom:20px;padding:16px 20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div style="display:flex;align-items:center;gap:12px;">
                <span style="font-weight:700;font-size:.9rem;color:#0f172a;">Connected Provider Accounts:</span>
                @if($accounts->count() > 0)
                @foreach($accounts as $acc)
                <span
                    style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:4px 12px;border-radius:20px;font-size:.78rem;font-weight:600;display:inline-flex;align-items:center;gap:8px;">
                    <span style="width:8px;height:8px;border-radius:50%;background:#22c55e;display:inline-block;animation:pulse-green-dot 1.8s infinite;"></span>
                    {{ ucfirst($acc->provider) }} ({{ $acc->email }})
                </span>
                @endforeach
                @else
                <span style="color:#94a3b8;font-size:.82rem;font-style:italic;">No active meeting accounts
                    connected.</span>
                @endif
            </div>

            <button id="btnConnectZoom" class="btn btn-secondary btn-sm"
                style="font-weight:600;border:1px solid #cbd5e1;">
                + Connect Zoom OAuth Account
            </button>
        </div>
    </div>

    {{-- Meetings List Data Table --}}
    <div class="card">
        <div class="card-header" style="background:#f8fafc;padding:14px 20px;">
            <h3 style="font-size:1rem;font-weight:700;color:#0f172a;margin:0;">Scheduled & Recent Meetings</h3>
        </div>
        <div class="table-wrap" style="padding:0;">
            <table class="table" style="width:100%;margin:0;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th>Topic</th>
                        <th>Provider</th>
                        <th>Meeting ID</th>
                        <th>Start Time</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($meetings as $meeting)
                    <tr>
                        <td>
                            <a href="{{ route('meetings.show', $meeting->id) }}"
                                style="font-weight:700;color:#2563eb;text-decoration:none;">
                                {{ $meeting->topic }}
                            </a>
                        </td>
                        <td>
                            <span class="badge"
                                style="background:#e0e7ff;color:#3730a3;font-weight:700;text-transform:uppercase;font-size:.74rem;">
                                {{ $meeting->provider }}
                            </span>
                        </td>
                        <td style="font-family:monospace;font-size:.85rem;color:#475569;">
                            {{ $meeting->provider_meeting_id }}
                        </td>
                        <td style="font-size:.84rem;color:#334155;">
                            {{ $meeting->start_time ? $meeting->start_time->format('d M Y, h:i A') : 'N/A' }}
                        </td>
                        <td style="font-size:.84rem;color:#334155;">
                            {{ $meeting->duration }} mins
                        </td>
                        <td>
                            @if($meeting->status === 'scheduled')
                            <span class="badge badge-green">Scheduled</span>
                            @elseif($meeting->status === 'cancelled')
                            <span class="badge badge-red">Cancelled</span>
                            @else
                            <span class="badge badge-yellow">{{ ucfirst($meeting->status) }}</span>
                            @endif
                        </td>
                        <td style="text-align:right;white-space:nowrap;">
                            <a href="{{ $meeting->join_url }}" target="_blank" class="btn btn-primary btn-sm"
                                style="background:#25d366;color:#0f172a;border:none;font-weight:600;padding:4px 10px;font-size:.78rem;">
                                Join URL ↗
                            </a>
                            <a href="{{ route('meetings.show', $meeting->id) }}" class="btn btn-secondary btn-sm"
                                style="padding:4px 10px;font-size:.78rem;">
                                Details
                            </a>
                            <form method="POST" action="{{ route('meetings.destroy', $meeting->id) }}"
                                style="display:inline-block;"
                                onsubmit="return confirm('Are you sure you want to delete this meeting?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm"
                                    style="background:#ef4444;color:#ffffff;border:none;font-weight:600;padding:4px 10px;font-size:.78rem;border-radius:4px;cursor:pointer;">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:32px;color:#64748b;">
                            No meetings found. Click <strong>Schedule Meeting</strong> to create your first meeting.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($meetings->hasPages())
        <div style="padding:14px 20px;border-top:1px solid #e2e8f0;">
            {{ $meetings->links() }}
        </div>
        @endif
    </div>

    @push('scripts')
    <script>
    document.getElementById('btnConnectZoom')?.addEventListener('click', function() {
        fetch("{{ route('zoom.connect') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else if (data.url) {
                    window.location.href = data.url;
                } else if (data.message) {
                    alert(data.message);
                    window.location.reload();
                }
            })
            .catch(err => {
                alert('Connection error: ' + err);
            });
    });
    </script>
    @endpush
</x-app-layout>