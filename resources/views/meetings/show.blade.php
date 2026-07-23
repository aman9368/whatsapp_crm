<x-app-layout title="{{ $meeting->topic }} - Meeting Details">
    <div style="background:#fff;border-radius:12px;padding:20px 24px;border:1px solid #e2e8f0;margin-bottom:20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
            <div>
                <a href="{{ route('meetings.index') }}" style="font-size:.82rem;color:#64748b;text-decoration:none;font-weight:500;" onmouseover="this.style.color='#25d366'" onmouseout="this.style.color='#64748b'">
                    &larr; Back to Meetings
                </a>
                <h2 style="font-size:1.35rem;font-weight:700;color:#0f172a;margin-top:6px;">{{ $meeting->topic }}</h2>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                <a href="{{ $meeting->join_url }}" target="_blank" class="btn btn-primary" style="background:#25d366;color:#0f172a;border:none;font-weight:700;padding:8px 20px;">
                    Start / Join Meeting ↗
                </a>
                <form method="POST" action="{{ route('meetings.cancel', $meeting->id) }}" onsubmit="return confirm('Are you sure you want to cancel this meeting?')">
                    @csrf
                    <button type="submit" class="btn btn-secondary" style="color:#dc2626;border-color:#fca5a5;">Cancel Meeting</button>
                </form>
                <form method="POST" action="{{ route('meetings.destroy', $meeting->id) }}" onsubmit="return confirm('Are you sure you want to delete this meeting?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn" style="background:#ef4444;color:#ffffff;border:none;font-weight:600;padding:8px 16px;border-radius:6px;cursor:pointer;">Delete Meeting</button>
                </form>
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
        {{-- Meeting Details Card --}}
        <div class="card" style="margin:0;">
            <div class="card-header" style="background:#f8fafc;padding:14px 20px;">
                <h3 style="font-size:1rem;font-weight:700;color:#0f172a;margin:0;">Meeting Details</h3>
            </div>
            <div class="card-body" style="padding:20px;">
                <div style="margin-bottom:16px;">
                    <div style="font-size:.8rem;font-weight:600;color:#64748b;">Join URL</div>
                    <div style="font-size:.85rem;background:#f8fafc;padding:8px 12px;border-radius:6px;border:1px solid #e2e8f0;font-family:monospace;word-break:break-all;margin-top:4px;">
                        {{ $meeting->join_url }}
                    </div>
                </div>

                @if($meeting->agenda)
                    <div style="margin-bottom:16px;">
                        <div style="font-size:.8rem;font-weight:600;color:#64748b;">Agenda</div>
                        <div style="font-size:.88rem;color:#1e293b;margin-top:4px;white-space:pre-wrap;">{{ $meeting->agenda }}</div>
                    </div>
                @endif

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div>
                        <div style="font-size:.8rem;font-weight:600;color:#64748b;">Start Time</div>
                        <div style="font-size:.88rem;color:#0f172a;margin-top:4px;">{{ $meeting->start_time ? $meeting->start_time->format('l, d M Y - h:i A') : 'N/A' }}</div>
                    </div>
                    <div>
                        <div style="font-size:.8rem;font-weight:600;color:#64748b;">Duration</div>
                        <div style="font-size:.88rem;color:#0f172a;margin-top:4px;">{{ $meeting->duration }} minutes</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Overview Card --}}
        <div class="card" style="margin:0;">
            <div class="card-header" style="background:#f8fafc;padding:14px 20px;">
                <h3 style="font-size:1rem;font-weight:700;color:#0f172a;margin:0;">Overview</h3>
            </div>
            <div class="card-body" style="padding:0;">
                <table style="width:100%;border-collapse:collapse;">
                    <tbody>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:12px 16px;font-size:.8rem;font-weight:600;color:#64748b;">Provider</td>
                            <td style="padding:12px 16px;font-size:.85rem;font-weight:700;text-transform:uppercase;">{{ $meeting->provider }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:12px 16px;font-size:.8rem;font-weight:600;color:#64748b;">Meeting ID</td>
                            <td style="padding:12px 16px;font-size:.85rem;font-family:monospace;">{{ $meeting->provider_meeting_id }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:12px 16px;font-size:.8rem;font-weight:600;color:#64748b;">Passcode</td>
                            <td style="padding:12px 16px;font-size:.85rem;font-family:monospace;">{{ $meeting->password ?? 'None' }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:12px 16px;font-size:.8rem;font-weight:600;color:#64748b;">Status</td>
                            <td style="padding:12px 16px;font-size:.85rem;">
                                <span class="badge badge-green">{{ ucfirst($meeting->status) }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
