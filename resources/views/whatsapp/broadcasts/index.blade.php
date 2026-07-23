<x-app-layout title="Broadcasts">
    <x-slot name="headerActions">
        <form action="{{ route('broadcasts.process_queue') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm" onclick="return confirm('Process all pending messages now?');">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Run Queue
            </button>
        </form>
        <a href="{{ route('broadcasts.create') }}" class="btn btn-primary btn-sm">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Broadcast
        </a>
    </x-slot>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3>All Campaigns <span style="color:#94a3b8;font-weight:400;font-size:.85rem;">({{ $broadcasts->total() }})</span></h3>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Campaign</th>
                        <th>Template</th>
                        <th>Contacts</th>
                        <th>Progress</th>
                        <th>Status</th>
                        <th>Schedule</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($broadcasts as $broadcast)
                    <tr>
                        <td>
                            <div style="font-weight:600;color:#0f172a;">{{ $broadcast->name }}</div>
                            <div style="font-size:.75rem;color:#94a3b8;">{{ $broadcast->created_at->format('M d, Y H:i') }}</div>
                        </td>
                        <td>{{ $broadcast->template->name ?? 'N/A' }}</td>
                        <td style="font-size:.82rem;">{{ number_format($broadcast->total_messages) }}</td>
                        <td style="min-width:130px;">
                            @php $pct = $broadcast->total_messages > 0 ? round(($broadcast->successfully_sent / $broadcast->total_messages) * 100) : 0; @endphp
                            <div style="font-size:.72rem;color:#64748b;margin-bottom:4px;">{{ $broadcast->successfully_sent }} sent &bull; {{ $broadcast->failed_messages }} failed</div>
                            <div class="progress"><div class="progress-bar" style="width:{{ $pct }}%"></div></div>
                        </td>
                        <td>
                            @if($broadcast->status === 'completed')
                                <span class="badge badge-green">Completed</span>
                            @elseif($broadcast->status === 'processing')
                                <span class="badge badge-blue">Processing</span>
                            @elseif($broadcast->scheduled_at && $broadcast->scheduled_at->isFuture())
                                <span class="badge badge-purple">Scheduled</span>
                            @elseif($broadcast->status === 'pending')
                                <span class="badge badge-yellow">Pending</span>
                            @else
                                <span class="badge badge-gray">{{ ucfirst($broadcast->status) }}</span>
                            @endif
                        </td>
                        <td style="font-size:.78rem;color:#64748b;">
                            @if($broadcast->scheduled_at)
                                {{ $broadcast->scheduled_at->format('M d, Y H:i') }}
                            @else
                                <span style="color:#94a3b8;">Immediate</span>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <div style="display:flex;gap:8px;justify-content:flex-end;">
                                <a href="{{ route('broadcasts.show', $broadcast) }}" class="btn btn-secondary btn-sm">Stats</a>
                                <form action="{{ route('broadcasts.destroy', $broadcast) }}" method="POST" onsubmit="return confirm('Delete this broadcast?');">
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
                            No broadcasts yet. <a href="{{ route('broadcasts.create') }}" style="color:#25d366;">Create your first campaign →</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($broadcasts->hasPages())
        <div style="padding:16px 22px;border-top:1px solid #f1f5f9;">
            {{ $broadcasts->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
