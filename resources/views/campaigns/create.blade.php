<x-app-layout title="Create Campaign">
    <x-slot name="headerActions">
        <a href="{{ route('campaigns.index') }}" class="btn btn-secondary btn-sm">
            &larr; Back to Campaigns
        </a>
    </x-slot>

    <div class="card" style="max-width:860px;margin:0 auto;">
        <div class="card-header">
            <h3>Create New WhatsApp Campaign</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('campaigns.store') }}" id="campaign-form">
                @csrf

                <!-- Campaign Name -->
                <div class="form-group">
                    <label class="form-label" for="name">Campaign Name <span style="color:#dc2626;">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           placeholder="e.g. July Summer Mega Sale" class="form-control">
                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label class="form-label" for="description">Description (Optional)</label>
                    <textarea name="description" id="description" rows="2"
                              placeholder="Add campaign objectives or internal notes..."
                              class="form-control">{{ old('description') }}</textarea>
                </div>

                <!-- ── WhatsApp Template Selector ─────────────────────────────── -->
                <div class="form-group">
                    <label class="form-label">
                        Approved WhatsApp Template <span style="color:#dc2626;">*</span>
                    </label>

                    <!-- Hidden input carries the actual selected template_id -->
                    <input type="hidden" name="template_id" id="template_id" value="{{ old('template_id') }}" required>

                    @if($templates->isEmpty())
                        <div style="background:#fef9c3;border:1px solid #fde047;border-radius:8px;padding:16px;font-size:.85rem;color:#713f12;">
                            ⚠️ No approved WhatsApp templates found.
                            <a href="{{ route('templates.sync') }}" style="color:#16a34a;font-weight:600;">
                                Sync templates from Meta →
                            </a>
                        </div>
                    @else
                        <!-- Search bar -->
                        <div style="position:relative;margin-bottom:10px;">
                            <input type="text" id="tpl-search" placeholder="🔍  Search templates..."
                                   class="form-control" autocomplete="off"
                                   style="padding-left:12px;font-size:.85rem;">
                        </div>

                        <!-- Template cards grid -->
                        <div id="template-cards"
                             style="display:grid;grid-template-columns:1fr 1fr;gap:12px;max-height:420px;overflow-y:auto;padding:2px;">
                            @foreach($templates as $tpl)
                                @php
                                    $bodyComp = $tpl->components->firstWhere('type', 'BODY')
                                                ?? $tpl->components->first();
                                    $headerComp = $tpl->components->firstWhere('type', 'HEADER');
                                    $headerText = $headerComp?->text ?? null;
                                    $bodyText = $bodyComp?->text ?? '(No body text)';
                                    $btnCount = $tpl->buttons->count();
                                    $catColor = match(strtoupper($tpl->category)) {
                                        'MARKETING'      => '#8b5cf6',
                                        'UTILITY'        => '#0891b2',
                                        'AUTHENTICATION' => '#059669',
                                        default          => '#6b7280',
                                    };
                                    $isSelected = old('template_id') == $tpl->id;
                                @endphp
                                <div class="tpl-card"
                                     data-id="{{ $tpl->id }}"
                                     data-name="{{ strtolower($tpl->name) }}"
                                     onclick="selectTemplate({{ $tpl->id }}, this)"
                                     style="border:2px solid {{ $isSelected ? '#25d366' : '#e2e8f0' }};
                                            border-radius:10px;padding:14px;cursor:pointer;
                                            background:{{ $isSelected ? '#f0fdf4' : '#fff' }};
                                            transition:all .2s;">

                                    <!-- Header row -->
                                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px;gap:8px;">
                                        <div>
                                            <div style="font-weight:700;font-size:.88rem;color:#0f172a;word-break:break-all;">
                                                {{ $tpl->name }}
                                            </div>
                                            <div style="font-size:.74rem;color:#64748b;margin-top:2px;">
                                                {{ strtoupper($tpl->language) }}
                                            </div>
                                        </div>
                                        <div style="flex-shrink:0;display:flex;flex-direction:column;align-items:flex-end;gap:4px;">
                                            <span style="background:{{ $catColor }};color:#fff;padding:2px 7px;border-radius:20px;font-size:.7rem;font-weight:600;white-space:nowrap;">
                                                {{ $tpl->category }}
                                            </span>
                                            @if($isSelected)
                                                <span style="color:#16a34a;font-size:.8rem;font-weight:700;">✓ Selected</span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Header text if exists -->
                                    @if($headerText)
                                        <div style="font-size:.78rem;font-weight:600;color:#374151;margin-bottom:4px;
                                                    text-transform:uppercase;letter-spacing:.05em;">
                                            {{ Str::limit($headerText, 60) }}
                                        </div>
                                    @endif

                                    <!-- Body preview -->
                                    <div style="font-size:.80rem;color:#475569;line-height:1.5;
                                                background:#f8fafc;border-radius:6px;padding:8px;
                                                border-left:3px solid #25d366;margin-bottom:8px;
                                                font-family:'WhatsApp','Segoe UI',sans-serif;">
                                        {{ Str::limit($bodyText, 120) }}
                                    </div>

                                    <!-- Buttons & meta -->
                                    <div style="display:flex;justify-content:space-between;align-items:center;">
                                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                            @foreach($tpl->buttons->take(3) as $btn)
                                                <span style="border:1px solid #cbd5e1;border-radius:4px;
                                                             padding:2px 7px;font-size:.72rem;color:#1e40af;
                                                             background:#eff6ff;white-space:nowrap;">
                                                    {{ Str::limit($btn->text, 20) }}
                                                </span>
                                            @endforeach
                                            @if($tpl->buttons->count() > 3)
                                                <span style="font-size:.72rem;color:#94a3b8;">+{{ $tpl->buttons->count() - 3 }} more</span>
                                            @endif
                                        </div>
                                        <div class="tpl-check-icon" style="font-size:1.1rem;display:{{ $isSelected ? 'block' : 'none' }};">✅</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- No results message for search -->
                        <div id="tpl-no-results"
                             style="display:none;text-align:center;padding:30px;color:#94a3b8;font-size:.85rem;">
                            No templates match your search.
                        </div>

                        <!-- Selected template indicator -->
                        <div id="tpl-selected-badge" style="margin-top:10px;display:{{ old('template_id') ? 'flex' : 'none' }};
                             align-items:center;gap:8px;background:#f0fdf4;border:1px solid #86efac;
                             border-radius:8px;padding:8px 12px;font-size:.83rem;color:#15803d;">
                            <span>✅</span>
                            <span id="tpl-selected-name">
                                @if(old('template_id'))
                                    {{ $templates->find(old('template_id'))?->name ?? '' }}
                                @endif
                            </span>
                            <button type="button" onclick="clearTemplate()"
                                    style="margin-left:auto;background:none;border:none;color:#dc2626;cursor:pointer;font-size:.8rem;">
                                ✕ Clear
                            </button>
                        </div>
                    @endif

                    @error('template_id')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- ── Broadcast List Selection ────────────────────────────────── -->
                <div class="form-group">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <label class="form-label" style="margin:0;">
                            Target Broadcast Lists <span style="color:#dc2626;">*</span>
                        </label>
                        <div style="display:flex;gap:8px;align-items:center;">
                            <input type="text" id="list-search-input" placeholder="Search lists..."
                                   class="form-control" style="width:180px;padding:4px 8px;font-size:.78rem;">
                            <button type="button" id="select-all-lists-btn" class="btn btn-secondary btn-sm">Select All</button>
                        </div>
                    </div>

                    <div style="border:1px solid #d1d5db;border-radius:8px;max-height:260px;overflow-y:auto;background:#fff;">
                        @forelse ($broadcastLists as $bList)
                            @php
                                $isListChecked = is_array(old('broadcast_list_ids'))
                                    && in_array($bList->id, old('broadcast_list_ids'));
                            @endphp
                            <label class="list-item-row" data-name="{{ strtolower($bList->name) }}"
                                style="display:flex;align-items:center;justify-content:space-between;
                                       padding:12px 14px;border-bottom:1px solid #f1f5f9;cursor:pointer;
                                       background:{{ $isListChecked ? '#f0fdf4' : '#fff' }};
                                       transition:background .15s;">
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <input type="checkbox" name="broadcast_list_ids[]"
                                           value="{{ $bList->id }}" class="list-checkbox"
                                           {{ $isListChecked ? 'checked' : '' }}>
                                    <div>
                                        <div style="font-weight:600;font-size:.88rem;color:#0f172a;">{{ $bList->name }}</div>
                                        @if($bList->description)
                                            <div style="font-size:.76rem;color:#64748b;">{{ $bList->description }}</div>
                                        @endif
                                    </div>
                                </div>
                                <span class="badge badge-purple" style="font-size:.78rem;white-space:nowrap;">
                                    {{ $bList->contacts_count }} contact{{ $bList->contacts_count !== 1 ? 's' : '' }}
                                </span>
                            </label>
                        @empty
                            <div style="color:#94a3b8;font-size:.82rem;padding:30px;text-align:center;">
                                No Broadcast Lists yet.
                                <a href="{{ route('broadcast_lists.create') }}" style="color:#25d366;font-weight:600;" target="_blank">
                                    Create one →
                                </a>
                            </div>
                        @endforelse
                    </div>

                    <div class="form-hint" style="margin-top:6px;">
                        Contacts shared across multiple lists are automatically deduplicated — each person receives the message only once.
                    </div>

                    @error('broadcast_list_ids')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Optional Schedule Date -->
                <div class="form-group">
                    <label class="form-label" for="scheduled_at">Schedule Date &amp; Time (Optional)</label>
                    <input type="datetime-local" name="scheduled_at" id="scheduled_at"
                           value="{{ old('scheduled_at') }}" class="form-control" style="width:280px;">
                    <div class="form-hint">Leave empty to save as Draft or run immediately.</div>
                    @error('scheduled_at')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:28px;padding-top:18px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" name="run_immediately" value="0" class="btn btn-secondary">Save as Draft</button>
                    <button type="submit" name="run_immediately" value="1" class="btn btn-primary">🚀 Run Campaign Now</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ── Template selection ──────────────────────────────────────────────
        function selectTemplate(id, card) {
            // Clear all cards
            document.querySelectorAll('.tpl-card').forEach(c => {
                c.style.borderColor = '#e2e8f0';
                c.style.background  = '#fff';
                const icon = c.querySelector('.tpl-check-icon');
                if (icon) icon.style.display = 'none';
            });

            // Activate clicked card
            card.style.borderColor = '#25d366';
            card.style.background  = '#f0fdf4';
            const icon = card.querySelector('.tpl-check-icon');
            if (icon) icon.style.display = 'block';

            // Set hidden input
            document.getElementById('template_id').value = id;

            // Update badge
            const name = card.querySelector('[style*="font-weight:700"]').textContent.trim();
            document.getElementById('tpl-selected-name').textContent = name;
            document.getElementById('tpl-selected-badge').style.display = 'flex';

            // Smooth scroll badge into view
            document.getElementById('tpl-selected-badge').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function clearTemplate() {
            document.getElementById('template_id').value = '';
            document.getElementById('tpl-selected-badge').style.display = 'none';
            document.querySelectorAll('.tpl-card').forEach(c => {
                c.style.borderColor = '#e2e8f0';
                c.style.background  = '#fff';
                const icon = c.querySelector('.tpl-check-icon');
                if (icon) icon.style.display = 'none';
            });
        }

        // ── Template search ──────────────────────────────────────────────
        document.getElementById('tpl-search')?.addEventListener('input', function () {
            const term = this.value.toLowerCase();
            let visible = 0;
            document.querySelectorAll('.tpl-card').forEach(card => {
                const name = card.dataset.name || '';
                const show = name.includes(term);
                card.style.display = show ? 'block' : 'none';
                if (show) visible++;
            });
            document.getElementById('tpl-no-results').style.display = visible === 0 ? 'block' : 'none';
        });

        // ── Hover effects on template cards ─────────────────────────────
        document.querySelectorAll('.tpl-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                if (document.getElementById('template_id').value != card.dataset.id) {
                    card.style.borderColor = '#94a3b8';
                    card.style.background  = '#f8fafc';
                }
            });
            card.addEventListener('mouseleave', () => {
                if (document.getElementById('template_id').value != card.dataset.id) {
                    card.style.borderColor = '#e2e8f0';
                    card.style.background  = '#fff';
                }
            });
        });

        // ── Broadcast list helpers ───────────────────────────────────────
        document.getElementById('select-all-lists-btn')?.addEventListener('click', function () {
            const visible = [...document.querySelectorAll('.list-item-row')].filter(r => r.style.display !== 'none');
            const cbs = visible.map(r => r.querySelector('.list-checkbox'));
            const allChecked = cbs.every(cb => cb.checked);
            cbs.forEach(cb => {
                cb.checked = !allChecked;
                cb.closest('.list-item-row').style.background = !allChecked ? '#f0fdf4' : '#fff';
            });
            this.textContent = allChecked ? 'Select All' : 'Deselect All';
        });

        document.getElementById('list-search-input')?.addEventListener('input', function () {
            const term = this.value.toLowerCase();
            document.querySelectorAll('.list-item-row').forEach(row => {
                row.style.display = row.dataset.name.includes(term) ? 'flex' : 'none';
            });
        });

        document.querySelectorAll('.list-checkbox').forEach(cb => {
            cb.addEventListener('change', function () {
                this.closest('.list-item-row').style.background = this.checked ? '#f0fdf4' : '#fff';
            });
        });

        // ── Form validation ──────────────────────────────────────────────
        document.getElementById('campaign-form')?.addEventListener('submit', function (e) {
            if (!document.getElementById('template_id').value) {
                e.preventDefault();
                alert('Please select a WhatsApp template before submitting.');
                document.getElementById('template-cards')?.scrollIntoView({ behavior: 'smooth' });
            }
        });
    </script>
</x-app-layout>
