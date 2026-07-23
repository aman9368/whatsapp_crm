<x-app-layout title="Schedule New Meeting">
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

    <x-slot name="headerActions">
        <a href="{{ route('meetings.index') }}" class="btn btn-secondary btn-sm" style="font-weight:600;">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Meetings
        </a>
    </x-slot>

    {{-- Main 2-Column Left-Aligned Grid --}}
    <div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start;">
        
        {{-- Left Form Card --}}
        <div class="card" style="border:none;box-shadow:0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.01);border-radius:16px;overflow:hidden;background:#ffffff;">
            
            {{-- Card Header Banner --}}
            <div style="background:linear-gradient(135deg, #0f172a 0%, #1e293b 100%);padding:24px 28px;position:relative;color:#ffffff;">
                <div style="position:absolute;right:-20px;top:-20px;width:120px;height:120px;background:radial-gradient(circle, rgba(37,211,102,0.15) 0%, transparent 70%);border-radius:50%;pointer-events:none;"></div>
                
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="width:40px;height:40px;border-radius:12px;background:rgba(37,211,102,0.15);border:1px solid rgba(37,211,102,0.3);display:flex;align-items:center;justify-content:center;color:#25d366;">
                        <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div>
                        <h2 style="font-size:1.25rem;font-weight:700;margin:0;color:#ffffff;letter-spacing:-0.01em;">Schedule a New Meeting</h2>
                        <p style="font-size:.82rem;color:#94a3b8;margin:2px 0 0 0;">Create an instant or scheduled Zoom meeting and generate join credentials.</p>
                    </div>
                </div>
            </div>

            {{-- Form Content --}}
            <div class="card-body" style="padding:28px;">
                <form method="POST" action="{{ route('meetings.store') }}">
                    @csrf

                    {{-- Section 1: Provider & Account --}}
                    <div style="margin-bottom:28px;">
                        <div style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#25d366;margin-bottom:14px;display:flex;align-items:center;gap:6px;">
                            <span style="width:18px;height:18px;border-radius:50%;background:#dcfce7;color:#15803d;display:inline-flex;align-items:center;justify-content:center;font-size:.7rem;">1</span>
                            Provider & Account Configuration
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
                            <div>
                                <label class="form-label" for="provider" style="font-weight:600;color:#1e293b;font-size:.84rem;">
                                    Meeting Provider <span style="color:#ef4444">*</span>
                                </label>
                                <div style="position:relative;">
                                    <select name="provider" id="provider" class="form-control" style="height:44px;padding:0 14px;border-radius:10px;border:1px solid #cbd5e1;font-weight:500;" required>
                                        <option value="zoom" selected>🎥 Zoom Meetings</option>
                                        <option value="google_meet">🟢 Google Meet (Coming Soon)</option>
                                        <option value="teams">🔷 Microsoft Teams (Coming Soon)</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="form-label" for="meeting_account_id" style="font-weight:600;color:#1e293b;font-size:.84rem;">
                                    Connected Account <span style="color:#ef4444">*</span>
                                </label>
                                <select name="meeting_account_id" id="meeting_account_id" class="form-control" style="height:44px;padding:0 14px;border-radius:10px;border:1px solid #cbd5e1;font-weight:500;" required>
                                    @foreach($accounts as $acc)
                                        <option value="{{ $acc->id }}">{{ $acc->email }} ({{ ucfirst($acc->provider) }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div style="height:1px;background:#f1f5f9;margin-bottom:28px;"></div>

                    {{-- Section 2: Meeting Information --}}
                    <div style="margin-bottom:28px;">
                        <div style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#25d366;margin-bottom:14px;display:flex;align-items:center;gap:6px;">
                            <span style="width:18px;height:18px;border-radius:50%;background:#dcfce7;color:#15803d;display:inline-flex;align-items:center;justify-content:center;font-size:.7rem;">2</span>
                            Meeting Details
                        </div>

                        {{-- Topic --}}
                        <div style="margin-bottom:18px;">
                            <label class="form-label" for="topic" style="font-weight:600;color:#1e293b;font-size:.84rem;">
                                Meeting Topic / Title <span style="color:#ef4444">*</span>
                            </label>
                            <input type="text" name="topic" id="topic" class="form-control" style="height:44px;padding:0 14px;border-radius:10px;border:1px solid #cbd5e1;font-size:.88rem;" placeholder="e.g. Product Demo & Technical Strategy Session" required>
                        </div>

                        {{-- Agenda --}}
                        <div>
                            <label class="form-label" for="agenda" style="font-weight:600;color:#1e293b;font-size:.84rem;">
                                Agenda & Description
                            </label>
                            <textarea name="agenda" id="agenda" class="form-control" rows="3" style="padding:12px 14px;border-radius:10px;border:1px solid #cbd5e1;font-size:.86rem;resize:vertical;" placeholder="Write a brief summary or bullet points of discussion topics..."></textarea>
                        </div>
                    </div>

                    <div style="height:1px;background:#f1f5f9;margin-bottom:28px;"></div>

                    {{-- Section 3: Schedule & Settings --}}
                    <div style="margin-bottom:28px;">
                        <div style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#25d366;margin-bottom:14px;display:flex;align-items:center;gap:6px;">
                            <span style="width:18px;height:18px;border-radius:50%;background:#dcfce7;color:#15803d;display:inline-flex;align-items:center;justify-content:center;font-size:.7rem;">3</span>
                            Schedule & Security
                        </div>

                        <div style="display:grid;grid-template-columns:1.2fr 0.8fr 1fr;gap:16px;margin-bottom:18px;">
                            <div>
                                <label class="form-label" for="start_time" style="font-weight:600;color:#1e293b;font-size:.84rem;">
                                    Start Time <span style="color:#ef4444">*</span>
                                </label>
                                <input type="datetime-local" name="start_time" id="start_time" class="form-control" style="height:44px;padding:0 14px;border-radius:10px;border:1px solid #cbd5e1;font-size:.84rem;" required value="{{ now()->addMinutes(30)->format('Y-m-d\TH:i') }}">
                            </div>

                            <div>
                                <label class="form-label" for="duration" style="font-weight:600;color:#1e293b;font-size:.84rem;">
                                    Duration (mins)
                                </label>
                                <input type="number" name="duration" id="duration" class="form-control" style="height:44px;padding:0 14px;border-radius:10px;border:1px solid #cbd5e1;font-size:.86rem;" value="30" min="5" max="1440">
                            </div>

                            <div>
                                <label class="form-label" for="timezone" style="font-weight:600;color:#1e293b;font-size:.84rem;">
                                    Timezone
                                </label>
                                <input type="text" name="timezone" id="timezone" class="form-control" style="height:44px;padding:0 14px;border-radius:10px;border:1px solid #cbd5e1;font-size:.84rem;" value="Asia/Kolkata">
                            </div>
                        </div>

                        <div>
                            <label class="form-label" for="password" style="font-weight:600;color:#1e293b;font-size:.84rem;">
                                Passcode / Password <span style="color:#94a3b8;font-weight:400;">(Optional)</span>
                            </label>
                            <input type="text" name="password" id="password" class="form-control" style="height:44px;padding:0 14px;border-radius:10px;border:1px solid #cbd5e1;font-size:.86rem;" placeholder="Leave empty for auto-generated password">
                        </div>
                    </div>

                    {{-- Submit & Actions Footer --}}
                    <div style="display:flex;align-items:center;justify-content:flex-end;gap:12px;padding-top:20px;border-top:1px solid #f1f5f9;">
                        <a href="{{ route('meetings.index') }}" class="btn btn-secondary" style="border-radius:10px;padding:10px 20px;font-weight:600;color:#64748b;border:1px solid #e2e8f0;">
                            Cancel
                        </a>
                        <button type="submit" class="btn" style="background:linear-gradient(135deg, #25d366 0%, #128c7e 100%);color:#ffffff;border:none;font-weight:700;padding:10px 28px;border-radius:10px;box-shadow:0 4px 12px rgba(37,211,102,0.3);cursor:pointer;transition:transform .15s, box-shadow .15s;" onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='none'">
                            Schedule Meeting
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Right Side Info & Quick Helper Panel --}}
        <div>
            {{-- Quick Summary Card --}}
            <div class="card" style="border:none;box-shadow:0 10px 25px -5px rgba(0,0,0,0.05);border-radius:16px;background:#ffffff;margin-bottom:20px;padding:22px;">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
                    <div style="width:36px;height:36px;border-radius:10px;background:#eff6ff;color:#2563eb;display:flex;align-items:center;justify-content:center;">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h4 style="font-size:.95rem;font-weight:700;color:#0f172a;margin:0;">Meeting Integration Info</h4>
                </div>

                <ul style="padding:0;margin:0;list-style:none;font-size:.82rem;color:#475569;">
                    <li style="display:flex;align-items:flex-start;gap:8px;margin-bottom:12px;">
                        <span style="color:#25d366;font-size:1rem;line-height:1;">✓</span>
                        <span><strong>Instant Sync:</strong> Scheduled meetings automatically generate Zoom join URLs and host start URLs.</span>
                    </li>
                    <li style="display:flex;align-items:flex-start;gap:8px;margin-bottom:12px;">
                        <span style="color:#25d366;font-size:1rem;line-height:1;">✓</span>
                        <span><strong>Server-to-Server OAuth:</strong> Uses active account credentials configured in your system.</span>
                    </li>
                    <li style="display:flex;align-items:flex-start;gap:8px;">
                        <span style="color:#25d366;font-size:1rem;line-height:1;">✓</span>
                        <span><strong>Passcode Security:</strong> Optional custom passcodes will be assigned to secure the Zoom room.</span>
                    </li>
                </ul>
            </div>

            {{-- Connected Account Card --}}
            <div class="card" style="border:none;box-shadow:0 10px 25px -5px rgba(0,0,0,0.05);border-radius:16px;background:linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);padding:22px;">
                <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#64748b;margin-bottom:10px;">
                    Active Zoom Account
                </div>
                @if($accounts->count() > 0)
                    @php $firstAcc = $accounts->first(); @endphp
                    <div style="display:flex;align-items:center;gap:10px;background:#ffffff;padding:12px 14px;border-radius:12px;border:1px solid #e2e8f0;">
                        <div style="width:34px;height:34px;border-radius:50%;background:#e0e7ff;color:#3730a3;font-weight:700;display:flex;align-items:center;justify-content:center;font-size:.85rem;">
                            Z
                        </div>
                        <div style="overflow:hidden;">
                            <div style="font-size:.84rem;font-weight:700;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $firstAcc->email }}</div>
                            <div style="font-size:.72rem;color:#166534;font-weight:600;display:flex;align-items:center;gap:6px;">
                                <span style="width:7px;height:7px;border-radius:50%;background:#22c55e;display:inline-block;animation:pulse-green-dot 1.8s infinite;"></span>
                                Active (Server-to-Server)
                            </div>
                        </div>
                    </div>
                @else
                    <div style="font-size:.82rem;color:#ef4444;font-style:italic;">No active Zoom accounts found.</div>
                @endif
            </div>

        </div>

    </div>
</x-app-layout>
