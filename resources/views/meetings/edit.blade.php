<x-app-layout title="Edit Meeting - {{ $meeting->topic }}">
    <div style="background:#fff;border-radius:12px;padding:20px 24px;border:1px solid #e2e8f0;margin-bottom:20px;">
        <a href="{{ route('meetings.show', $meeting->id) }}" style="font-size:.82rem;color:#64748b;text-decoration:none;font-weight:500;" onmouseover="this.style.color='#25d366'" onmouseout="this.style.color='#64748b'">
            &larr; Back to Details
        </a>
        <h2 style="font-size:1.35rem;font-weight:700;color:#0f172a;margin-top:6px;">Edit Meeting</h2>
    </div>

    <div class="card" style="max-width:800px;margin:0 auto;">
        <div class="card-body" style="padding:24px;">
            <form method="POST" action="{{ route('meetings.update', $meeting->id) }}">
                @csrf
                @method('PUT')

                <div style="margin-bottom:16px;">
                    <label class="form-label" for="topic">Meeting Topic</label>
                    <input type="text" name="topic" id="topic" class="form-control" value="{{ old('topic', $meeting->topic) }}" required>
                </div>

                <div style="margin-bottom:16px;">
                    <label class="form-label" for="agenda">Agenda</label>
                    <textarea name="agenda" id="agenda" class="form-control" rows="3">{{ old('agenda', $meeting->agenda) }}</textarea>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
                    <div>
                        <label class="form-label" for="start_time">Start Time</label>
                        <input type="datetime-local" name="start_time" id="start_time" class="form-control" value="{{ $meeting->start_time ? $meeting->start_time->format('Y-m-d\TH:i') : '' }}">
                    </div>

                    <div>
                        <label class="form-label" for="duration">Duration (minutes)</label>
                        <input type="number" name="duration" id="duration" class="form-control" value="{{ old('duration', $meeting->duration) }}">
                    </div>
                </div>

                <div style="display:flex;align-items:center;justify-content:flex-end;gap:12px;border-top:1px solid #e2e8f0;padding-top:16px;">
                    <a href="{{ route('meetings.show', $meeting->id) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary" style="background:#25d366;color:#0f172a;border:none;font-weight:700;padding:8px 24px;">
                        Update Meeting
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
