<x-app-layout title="Edit Campaign">
    <x-slot name="headerActions">
        <a href="{{ route('campaigns.show', $campaign->id) }}" class="btn btn-secondary btn-sm">
            &larr; Back to Details
        </a>
    </x-slot>

    <div class="card" style="max-width:800px;margin:0 auto;">
        <div class="card-header">
            <h3>Edit Campaign: {{ $campaign->name }}</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('campaigns.update', $campaign->id) }}">
                @csrf
                @method('PUT')

                <!-- Campaign Name -->
                <div class="form-group">
                    <label class="form-label" for="name">Campaign Name <span style="color:#dc2626;">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $campaign->name) }}" required class="form-control">
                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <textarea name="description" id="description" rows="2" class="form-control">{{ old('description', $campaign->description) }}</textarea>
                    @error('description')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>


                <!-- WhatsApp Template Selection -->
                <div class="form-group">
                    <label class="form-label">Approved WhatsApp Template <span style="color:#dc2626;">*</span></label>
                    <input type="hidden" name="template_id" id="template_id"
                           value="{{ old('template_id', $campaign->template_id) }}">

                    @if($templates->isEmpty())
                        <div style="background:#fef9c3;border:1px solid #fde047;border-radius:8px;padding:16px;font-size:.85rem;color:#713f12;">
                            ⚠️ No approved templates found.
                            <a href="{{ route('templates.sync') }}" style="color:#16a34a;font-weight:600;">Sync from Meta →</a>
                        </div>
                    @else
                        <div style="position:relative;margin-bottom:10px;">
                            <input type="text" id="tpl-search" placeholder="🔍  Search templates..."
                                   class="form-control" autocomplete="off" style="padding-left:12px;font-size:.85rem;">
                        </div>

                        <div id="template-cards"
                             style="display:grid;grid-template-columns:1fr 1fr;gap:12px;max-height:400px;overflow-y:auto;padding:2px;">
                            @php $currentTplId = old('template_id', $campaign->template_id); @endphp
                            @foreach($templates as $tpl)
                                @php
                                    $bodyComp  = $tpl->components->firstWhere('type', 'BODY') ?? $tpl->components->first();
                                    $headerComp = $tpl->components->firstWhere('type', 'HEADER');
                                    $headerText = $headerComp?->text ?? null;
                                    $bodyText   = $bodyComp?->text ?? '(No body text)';
                                    $catColor   = match(strtoupper($tpl->category)) {
                                        'MARKETING'      => '#8b5cf6',
                                        'UTILITY'        => '#0891b2',
                                        'AUTHENTICATION' => '#059669',
                                        default          => '#6b7280',
                                    };
                                    $isSelected = $currentTplId == $tpl->id;
                                @endphp
                                <div class="tpl-card"
                                     data-id="{{ $tpl->id }}"
                                     data-name="{{ strtolower($tpl->name) }}"
                                     onclick="selectTemplate({{ $tpl->id }}, this)"
                                     style="border:2px solid {{ $isSelected ? '#25d366' : '#e2e8f0' }};
                                            border-radius:10px;padding:14px;cursor:pointer;
                                            background:{{ $isSelected ? '#f0fdf4' : '#fff' }};
                                            transition:all .2s;">
                                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px;gap:8px;">
                                        <div>
                                            <div style="font-weight:700;font-size:.88rem;color:#0f172a;word-break:break-all;">{{ $tpl->name }}</div>
                                            <div style="font-size:.74rem;color:#64748b;margin-top:2px;">{{ strtoupper($tpl->language) }}</div>
                                        </div>
                                        <div style="flex-shrink:0;">
                                            <span style="background:{{ $catColor }};color:#fff;padding:2px 7px;border-radius:20px;font-size:.7rem;font-weight:600;">
                                                {{ $tpl->category }}
                                            </span>
                                        </div>
                                    </div>
                                    @if($headerText)
                                        <div style="font-size:.78rem;font-weight:600;color:#374151;margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em;">
                                            {{ Str::limit($headerText, 60) }}
                                        </div>
                                    @endif
                                    <div style="font-size:.80rem;color:#475569;line-height:1.5;
                                                background:#f8fafc;border-radius:6px;padding:8px;
                                                border-left:3px solid #25d366;margin-bottom:8px;">
                                        {{ Str::limit($bodyText, 120) }}
                                    </div>
                                    <div style="display:flex;justify-content:space-between;align-items:center;">
                                        <div style="display:flex;gap:5px;flex-wrap:wrap;">
                                            @foreach($tpl->buttons->take(3) as $btn)
                                                <span style="border:1px solid #cbd5e1;border-radius:4px;padding:2px 6px;font-size:.7rem;color:#1e40af;background:#eff6ff;">
                                                    {{ Str::limit($btn->text, 18) }}
                                                </span>
                                            @endforeach
                                        </div>
                                        <div class="tpl-check-icon" style="display:{{ $isSelected ? 'block' : 'none' }};">✅</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div id="tpl-no-results" style="display:none;text-align:center;padding:24px;color:#94a3b8;font-size:.85rem;">No templates match your search.</div>

                        <div id="tpl-selected-badge"
                             style="margin-top:10px;display:{{ $currentTplId ? 'flex' : 'none' }};
                             align-items:center;gap:8px;background:#f0fdf4;border:1px solid #86efac;
                             border-radius:8px;padding:8px 12px;font-size:.83rem;color:#15803d;">
                            <span>✅ Selected:</span>
                            <span id="tpl-selected-name">{{ $templates->firstWhere('id', $currentTplId)?->name ?? '' }}</span>
                            <button type="button" onclick="clearTemplate()" style="margin-left:auto;background:none;border:none;color:#dc2626;cursor:pointer;font-size:.8rem;">✕ Clear</button>
                        </div>
                    @endif

                    @error('template_id')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>


                <!-- Broadcast List Selection (pre-selected with current assignments) -->
                <div class="form-group">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <label class="form-label" style="margin:0;">
                            Target Broadcast Lists <span style="color:#dc2626;">*</span>
                        </label>
                        <div style="display:flex;gap:8px;align-items:center;">
                            <input type="text" id="list-search-input" placeholder="Search lists..." class="form-control" style="width:180px;padding:4px 8px;font-size:.78rem;">
                            <button type="button" id="select-all-lists-btn" class="btn btn-secondary btn-sm">Select All</button>
                        </div>
                    </div>

                    <div style="border:1px solid #d1d5db;border-radius:8px;max-height:260px;overflow-y:auto;background:#fff;">
                        @forelse ($broadcastLists as $bList)
                            @php
                                $oldListIds = old('broadcast_list_ids');
                                $isChecked = $oldListIds !== null
                                    ? in_array($bList->id, (array) $oldListIds)
                                    : in_array($bList->id, $assignedBroadcastListIds);
                            @endphp
                            <label class="list-item-row" data-name="{{ strtolower($bList->name) }}"
                                style="display:flex;align-items:center;justify-content:space-between;
                                       padding:12px 14px;border-bottom:1px solid #f1f5f9;cursor:pointer;
                                       transition:background .15s;
                                       {{ $isChecked ? 'background:#f0fdf4;' : '' }}">
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <input type="checkbox" name="broadcast_list_ids[]" value="{{ $bList->id }}"
                                           class="list-checkbox" {{ $isChecked ? 'checked' : '' }}>
                                    <div>
                                        <div style="font-weight:600;font-size:.88rem;color:#0f172a;">
                                            {{ $bList->name }}
                                        </div>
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
                                No Broadcast Lists created yet.
                                <a href="{{ route('broadcast_lists.create') }}" style="color:#25d366;font-weight:600;" target="_blank">
                                    Create a Broadcast List →
                                </a>
                            </div>
                        @endforelse
                    </div>

                    <div class="form-hint" style="margin-top:6px;">
                        Changing broadcast lists will reset the audience snapshot. It will be rebuilt when you run the campaign.
                    </div>

                    @error('broadcast_list_ids')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Schedule Date -->
                <div class="form-group">
                    <label class="form-label" for="scheduled_at">Scheduled Date &amp; Time</label>
                    <input type="datetime-local" name="scheduled_at" id="scheduled_at"
                           value="{{ old('scheduled_at', $campaign->scheduled_at?->format('Y-m-d\TH:i')) }}"
                           class="form-control" style="width:280px;">
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:28px;padding-top:18px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('campaigns.show', $campaign->id) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Campaign</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ── Template card selection ──────────────────────────────────────
        function selectTemplate(id, card) {
            document.querySelectorAll('.tpl-card').forEach(c => {
                c.style.borderColor = '#e2e8f0';
                c.style.background  = '#fff';
                const icon = c.querySelector('.tpl-check-icon');
                if (icon) icon.style.display = 'none';
            });
            card.style.borderColor = '#25d366';
            card.style.background  = '#f0fdf4';
            const icon = card.querySelector('.tpl-check-icon');
            if (icon) icon.style.display = 'block';
            document.getElementById('template_id').value = id;
            const name = card.querySelector('[style*="font-weight:700"]').textContent.trim();
            document.getElementById('tpl-selected-name').textContent = name;
            document.getElementById('tpl-selected-badge').style.display = 'flex';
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

        document.getElementById('tpl-search')?.addEventListener('input', function () {
            const term = this.value.toLowerCase();
            let visible = 0;
            document.querySelectorAll('.tpl-card').forEach(card => {
                const show = card.dataset.name.includes(term);
                card.style.display = show ? 'block' : 'none';
                if (show) visible++;
            });
            document.getElementById('tpl-no-results').style.display = visible === 0 ? 'block' : 'none';
        });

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
            const visible = [...document.querySelectorAll('.list-item-row')].filter(row => row.style.display !== 'none');
            const checkboxes = visible.map(row => row.querySelector('.list-checkbox'));
            const allChecked = checkboxes.every(cb => cb.checked);
            checkboxes.forEach(cb => {
                cb.checked = !allChecked;
                cb.closest('.list-item-row').style.background = !allChecked ? '#f0fdf4' : '';
            });
            this.textContent = allChecked ? 'Select All' : 'Deselect All';
        });

        document.getElementById('list-search-input')?.addEventListener('input', function () {
            const term = this.value.toLowerCase();
            document.querySelectorAll('.list-item-row').forEach(row => {
                const name = row.dataset.name || '';
                row.style.display = name.includes(term) ? 'flex' : 'none';
            });
        });

        document.querySelectorAll('.list-checkbox').forEach(cb => {
            cb.addEventListener('change', function () {
                this.closest('.list-item-row').style.background = this.checked ? '#f0fdf4' : '';
            });
        });
    </script>
</x-app-layout>

