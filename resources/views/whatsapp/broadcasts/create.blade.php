<x-app-layout title="Create Broadcast">
    <div style="max-width:720px;">
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin:0;padding-left:16px;">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3>New Broadcast Campaign</h3>
                <a href="{{ route('broadcasts.index') }}" class="btn btn-secondary btn-sm">← Back</a>
            </div>
            <div class="card-body">
                {{-- Active contacts info --}}
                <div class="alert alert-info" style="margin-bottom:24px;">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 110 20A10 10 0 0112 2z"/></svg>
                    <div>This broadcast will be sent to <strong>{{ $contactCount }}</strong> active contacts.
                    @if($contactCount === 0)
                        <a href="{{ route('contacts.create') }}" style="color:#1d4ed8;font-weight:600;">Add contacts first →</a>
                    @endif
                    </div>
                </div>

                <form action="{{ route('broadcasts.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label class="form-label" for="name">Campaign Name <span style="color:#dc2626">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            placeholder="e.g. Diwali Offer 2026" class="form-control" required autofocus>
                        <div class="form-hint">Give it a descriptive name so you can identify it later.</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="message_template_id">Message Template <span style="color:#dc2626">*</span></label>
                        @if($templates->isEmpty())
                            <div class="alert alert-info" style="margin:6px 0 0;">
                                No approved templates. <a href="{{ route('templates.sync') }}" style="color:#1d4ed8;">Sync from Meta first →</a>
                            </div>
                        @else
                        <select id="message_template_id" name="message_template_id" class="form-control" required onchange="showPreview(this)">
                            <option value="" disabled selected>Select an approved template…</option>
                            @foreach($templates as $template)
                                <option value="{{ $template->id }}"
                                    data-body="{{ collect($template->components)->firstWhere('type','BODY')['text'] ?? '' }}"
                                    data-header="{{ collect($template->components)->firstWhere('type','HEADER')['text'] ?? '' }}"
                                    data-footer="{{ collect($template->components)->firstWhere('type','FOOTER')['text'] ?? '' }}"
                                    {{ old('message_template_id') == $template->id ? 'selected' : '' }}>
                                    {{ $template->name }} ({{ strtoupper($template->language) }})
                                </option>
                            @endforeach
                        </select>
                        @endif
                    </div>

                    {{-- Template Preview --}}
                    <div id="templatePreview" style="display:none;margin-bottom:20px;">
                        <label class="form-label">Message Preview</label>
                        <div style="background:#f0f9f0;border-radius:10px;padding:14px;">
                            <div style="background:#fff;border-radius:8px;padding:12px;font-size:.83rem;box-shadow:0 1px 3px rgba(0,0,0,.07);">
                                <div id="previewHeader" style="font-weight:700;margin-bottom:6px;padding-bottom:6px;border-bottom:1px solid #f1f5f9;display:none;"></div>
                                <div id="previewBody" style="color:#374151;white-space:pre-wrap;"></div>
                                <div id="previewFooter" style="font-size:.75rem;color:#94a3b8;margin-top:6px;padding-top:6px;border-top:1px dashed #e2e8f0;display:none;"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Send Immediately or Schedule Toggle --}}
                    <div class="form-group">
                        <label class="form-label">When to Send?</label>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;">
                            <label id="tab-now" onclick="setSendMode('now')" style="border:2px solid #25d366;border-radius:10px;padding:14px;cursor:pointer;background:#f0fdf4;">
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#25d366"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                    <div>
                                        <div style="font-weight:600;color:#0f172a;font-size:.88rem;">Send Immediately</div>
                                        <div style="font-size:.75rem;color:#64748b;">Messages go out right away</div>
                                    </div>
                                </div>
                            </label>
                            <label id="tab-scheduled" onclick="setSendMode('scheduled')" style="border:2px solid #e2e8f0;border-radius:10px;padding:14px;cursor:pointer;">
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#6366f1"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <div>
                                        <div style="font-weight:600;color:#0f172a;font-size:.88rem;">Schedule for Later</div>
                                        <div style="font-size:.75rem;color:#64748b;">Pick a date and time</div>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <div id="scheduledField" style="display:none;">
                            <label class="form-label" for="scheduled_at">Schedule Date & Time</label>
                            <input type="datetime-local" id="scheduled_at" name="scheduled_at"
                                value="{{ old('scheduled_at') }}" class="form-control"
                                min="{{ now()->addMinutes(5)->format('Y-m-d\TH:i') }}">
                            <div class="form-hint">Must be at least 5 minutes in the future. Make sure your queue worker is running!</div>
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;margin-top:8px;">
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Send Now
                        </button>
                        <a href="{{ route('broadcasts.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function showPreview(select) {
        const opt = select.options[select.selectedIndex];
        const header = opt.dataset.header;
        const body = opt.dataset.body;
        const footer = opt.dataset.footer;

        const wrap = document.getElementById('templatePreview');
        if (!body && !header) { wrap.style.display = 'none'; return; }

        const hEl = document.getElementById('previewHeader');
        const bEl = document.getElementById('previewBody');
        const fEl = document.getElementById('previewFooter');

        if (header) { hEl.textContent = header; hEl.style.display = 'block'; } else { hEl.style.display = 'none'; }
        bEl.textContent = body;
        if (footer) { fEl.textContent = footer; fEl.style.display = 'block'; } else { fEl.style.display = 'none'; }
        wrap.style.display = 'block';
    }

    function setSendMode(mode) {
        const scheduledField = document.getElementById('scheduledField');
        const scheduledInput = document.getElementById('scheduled_at');
        const submitBtn = document.getElementById('submitBtn');
        const tabNow = document.getElementById('tab-now');
        const tabSched = document.getElementById('tab-scheduled');

        if (mode === 'now') {
            scheduledField.style.display = 'none';
            scheduledInput.removeAttribute('required');
            scheduledInput.value = '';
            submitBtn.innerHTML = '<svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg> Send Now';
            tabNow.style.borderColor = '#25d366';
            tabNow.style.background = '#f0fdf4';
            tabSched.style.borderColor = '#e2e8f0';
            tabSched.style.background = '';
        } else {
            scheduledField.style.display = 'block';
            scheduledInput.setAttribute('required', 'required');
            submitBtn.innerHTML = '<svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Schedule Broadcast';
            tabNow.style.borderColor = '#e2e8f0';
            tabNow.style.background = '';
            tabSched.style.borderColor = '#6366f1';
            tabSched.style.background = '#f5f3ff';
        }
    }
    </script>
</x-app-layout>
