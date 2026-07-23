<x-app-layout title="Send Message">
    <div style="max-width:700px;">
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
            <div class="card">
                <div class="card-body" style="display:flex;align-items:center;gap:14px;">
                    <div style="width:50px;height:50px;border-radius:50%;background:linear-gradient(135deg,#25d366,#128c7e);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.2rem;font-weight:700;">
                        {{ strtoupper(substr($contact->first_name ?? $contact->phone_number, 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-weight:700;color:#0f172a;font-size:.95rem;">{{ trim($contact->first_name . ' ' . $contact->last_name) ?: 'Unknown' }}</div>
                        <div style="font-size:.82rem;color:#64748b;font-family:monospace;">+{{ $contact->phone_number }}</div>
                        <span class="badge {{ $contact->status === 'active' ? 'badge-green' : 'badge-red' }}" style="margin-top:4px;">{{ ucfirst(str_replace('_',' ',$contact->status)) }}</span>
                    </div>
                </div>
            </div>
            <div class="card" id="templatePreview" style="display:none;">
                <div class="card-body" style="padding:14px;">
                    <div style="font-size:.72rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:.05em;margin-bottom:8px;">Template Preview</div>
                    <div id="previewContent" style="font-size:.82rem;color:#374151;"></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Send WhatsApp Message</h3>
                <a href="{{ route('contacts.index') }}" class="btn btn-secondary btn-sm">← Back</a>
            </div>
            <div class="card-body">
                @if($templates->isEmpty())
                    <div class="alert alert-info">
                        No approved templates available. <a href="{{ route('templates.sync') }}" style="color:#1d4ed8;">Sync from Meta</a> first.
                    </div>
                @else
                <form action="{{ route('contacts.message.store', $contact) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="message_template_id">Select Approved Template <span style="color:#dc2626">*</span></label>
                        <select id="message_template_id" name="message_template_id" class="form-control" required onchange="previewTemplate(this)">
                            <option value="" disabled selected>Choose a template…</option>
                            @foreach($templates as $template)
                                <option value="{{ $template->id }}"
                                    data-body="{{ collect($template->components)->firstWhere('type','BODY')['text'] ?? '' }}"
                                    data-header="{{ collect($template->components)->firstWhere('type','HEADER')['text'] ?? '' }}"
                                    data-footer="{{ collect($template->components)->firstWhere('type','FOOTER')['text'] ?? '' }}"
                                    {{ old('message_template_id') == $template->id ? 'selected' : '' }}>
                                    {{ $template->name }} — {{ strtoupper($template->language) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-hint">Only approved templates can be sent via WhatsApp.</div>
                    </div>

                    <div style="display:flex;gap:12px;margin-top:6px;">
                        <button type="submit" class="btn btn-primary">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Send Now
                        </button>
                        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>

    <script>
    function previewTemplate(select) {
        const option = select.options[select.selectedIndex];
        const body = option.dataset.body;
        const header = option.dataset.header;
        const footer = option.dataset.footer;

        if (!body && !header) {
            document.getElementById('templatePreview').style.display = 'none';
            return;
        }

        let html = '';
        if (header) html += `<div style="font-weight:600;margin-bottom:6px;padding-bottom:6px;border-bottom:1px solid #f1f5f9;">${header}</div>`;
        if (body) html += `<div style="white-space:pre-wrap;">${body}</div>`;
        if (footer) html += `<div style="font-size:.75rem;color:#94a3b8;margin-top:6px;padding-top:6px;border-top:1px dashed #e2e8f0;">${footer}</div>`;

        document.getElementById('previewContent').innerHTML = html;
        document.getElementById('templatePreview').style.display = 'block';
    }
    </script>
</x-app-layout>
