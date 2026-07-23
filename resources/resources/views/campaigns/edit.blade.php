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
                    <label class="form-label" for="template_id">Approved WhatsApp Template <span style="color:#dc2626;">*</span></label>
                    <select name="template_id" id="template_id" required class="form-control">
                        @foreach ($templates as $template)
                            <option value="{{ $template->id }}" {{ old('template_id', $campaign->template_id) == $template->id ? 'selected' : '' }}>
                                {{ $template->name }} ({{ $template->language ?? 'en_US' }}) - {{ $template->category ?? 'UTILITY' }}
                            </option>
                        @endforeach
                    </select>
                    @error('template_id')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Target Recipient Type Selection -->
                @php
                    $reqType = old('recipient_type', 'multiple');
                @endphp
                <div class="form-group">
                    <label class="form-label">Send Campaign To <span style="color:#dc2626;">*</span></label>
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:12px;">
                        <label style="border:1px solid #cbd5e1;border-radius:8px;padding:12px;display:flex;align-items:center;gap:8px;cursor:pointer;background:#fff;" id="label-single">
                            <input type="radio" name="recipient_type" value="single" class="recipient-type-radio" {{ $reqType === 'single' ? 'checked' : '' }}>
                            <div>
                                <div style="font-weight:600;font-size:.85rem;color:#0f172a;">Single Contact</div>
                                <div style="font-size:.75rem;color:#64748b;">Send to 1 contact</div>
                            </div>
                        </label>

                        <label style="border:1px solid #cbd5e1;border-radius:8px;padding:12px;display:flex;align-items:center;gap:8px;cursor:pointer;background:#fff;" id="label-multiple">
                            <input type="radio" name="recipient_type" value="multiple" class="recipient-type-radio" {{ $reqType === 'multiple' ? 'checked' : '' }}>
                            <div>
                                <div style="font-weight:600;font-size:.85rem;color:#0f172a;">Multiple Contacts</div>
                                <div style="font-size:.75rem;color:#64748b;">Pick specific contacts</div>
                            </div>
                        </label>

                        <label style="border:1px solid #cbd5e1;border-radius:8px;padding:12px;display:flex;align-items:center;gap:8px;cursor:pointer;background:#fff;" id="label-broadcast_list">
                            <input type="radio" name="recipient_type" value="broadcast_list" class="recipient-type-radio" {{ $reqType === 'broadcast_list' ? 'checked' : '' }}>
                            <div>
                                <div style="font-weight:600;font-size:.85rem;color:#0f172a;">Broadcast List</div>
                                <div style="font-size:.75rem;color:#64748b;">Select saved lists</div>
                            </div>
                        </label>
                    </div>

                    <!-- Single Contact Dropdown -->
                    <div id="section-single" style="display:none;background:#f8fafc;padding:14px;border:1px solid #e2e8f0;border-radius:8px;">
                        <label class="form-label" for="single_contact_id">Select Contact</label>
                        <select name="single_contact_id" id="single_contact_id" class="form-control">
                            <option value="">-- Choose Contact --</option>
                            @foreach ($contacts as $contact)
                                <option value="{{ $contact->id }}" {{ (count($assignedContactIds) === 1 && $assignedContactIds[0] == $contact->id) ? 'selected' : '' }}>
                                    {{ $contact->first_name }} {{ $contact->last_name }} (+{{ $contact->phone_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Multiple Contacts Selection -->
                    <div id="section-multiple" style="display:none;background:#f8fafc;padding:14px;border:1px solid #e2e8f0;border-radius:8px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                            <span style="font-size:.82rem;font-weight:600;color:#374151;">Select Individual Contacts</span>
                            <div style="display:flex;gap:8px;align-items:center;">
                                <input type="text" id="contact-search-input" placeholder="Search..." class="form-control" style="width:180px;padding:3px 8px;font-size:.75rem;">
                                <button type="button" id="select-all-contacts-btn" class="btn btn-secondary btn-sm">Select All</button>
                            </div>
                        </div>
                        <div style="border:1px solid #d1d5db;border-radius:8px;max-height:220px;overflow-y:auto;padding:8px;background:#fff;">
                            @forelse ($contacts as $contact)
                                @php $isAssigned = in_array($contact->id, old('contact_ids', $assignedContactIds)); @endphp
                                <label class="multi-contact-item" style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;border-bottom:1px solid #f1f5f9;cursor:pointer;">
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <input type="checkbox" name="contact_ids[]" value="{{ $contact->id }}" class="contact-checkbox" {{ $isAssigned ? 'checked' : '' }}>
                                        <div>
                                            <div style="font-weight:600;font-size:.85rem;color:#0f172a;">{{ $contact->first_name }} {{ $contact->last_name }}</div>
                                            <div style="font-size:.76rem;color:#94a3b8;font-family:monospace;">+{{ $contact->phone_number }}</div>
                                        </div>
                                    </div>
                                    <span class="badge badge-green">Active</span>
                                </label>
                            @empty
                                <div style="color:#94a3b8;font-size:.82rem;padding:20px;text-align:center;">No active contacts available.</div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Broadcast List Selection -->
                    <div id="section-broadcast_list" style="display:none;background:#f8fafc;padding:14px;border:1px solid #e2e8f0;border-radius:8px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                            <span style="font-size:.82rem;font-weight:600;color:#374151;">Select Broadcast Lists</span>
                            <button type="button" id="select-all-lists-btn" class="btn btn-secondary btn-sm">Select All Lists</button>
                        </div>
                        <div style="border:1px solid #d1d5db;border-radius:8px;max-height:220px;overflow-y:auto;padding:8px;background:#fff;">
                            @forelse ($broadcastLists as $bList)
                                <label style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;border-bottom:1px solid #f1f5f9;cursor:pointer;">
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <input type="checkbox" name="broadcast_list_ids[]" value="{{ $bList->id }}" class="list-checkbox" {{ is_array(old('broadcast_list_ids')) && in_array($bList->id, old('broadcast_list_ids')) ? 'checked' : '' }}>
                                        <div>
                                            <div style="font-weight:600;font-size:.88rem;color:#0f172a;">{{ $bList->name }}</div>
                                            <div style="font-size:.76rem;color:#64748b;">{{ $bList->description ?: 'No description' }}</div>
                                        </div>
                                    </div>
                                    <span class="badge badge-purple" style="font-size:.78rem;">{{ $bList->contacts_count }} contacts</span>
                                </label>
                            @empty
                                <div style="color:#94a3b8;font-size:.82rem;padding:20px;text-align:center;">
                                    No Broadcast Lists created yet.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    @error('contact_ids')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Schedule Date -->
                <div class="form-group">
                    <label class="form-label" for="scheduled_at">Scheduled Date & Time</label>
                    <input type="datetime-local" name="scheduled_at" id="scheduled_at" value="{{ old('scheduled_at', $campaign->scheduled_at?->format('Y-m-d\TH:i')) }}" class="form-control" style="width:280px;">
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:28px;padding-top:18px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('campaigns.show', $campaign->id) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Campaign</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function updateRecipientTypeVisibility() {
            const selected = document.querySelector('.recipient-type-radio:checked')?.value || 'multiple';
            ['single', 'multiple', 'broadcast_list'].forEach(type => {
                const section = document.getElementById('section-' + type);
                const label = document.getElementById('label-' + type);
                if (section) section.style.display = (type === selected) ? 'block' : 'none';
                if (label) {
                    if (type === selected) {
                        label.style.borderColor = '#25d366';
                        label.style.background = '#f0fdf4';
                    } else {
                        label.style.borderColor = '#cbd5e1';
                        label.style.background = '#fff';
                    }
                }
            });
        }

        document.querySelectorAll('.recipient-type-radio').forEach(radio => {
            radio.addEventListener('change', updateRecipientTypeVisibility);
        });

        updateRecipientTypeVisibility();

        // Contact multi select toggle
        document.getElementById('select-all-contacts-btn')?.addEventListener('click', function() {
            const checkboxes = document.querySelectorAll('.contact-checkbox');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            checkboxes.forEach(cb => cb.checked = !allChecked);
            this.textContent = allChecked ? 'Select All' : 'Deselect All';
        });

        // Contact search
        document.getElementById('contact-search-input')?.addEventListener('input', function() {
            const term = this.value.toLowerCase();
            document.querySelectorAll('.multi-contact-item').forEach(item => {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(term) ? 'flex' : 'none';
            });
        });

        // Broadcast list multi select toggle
        document.getElementById('select-all-lists-btn')?.addEventListener('click', function() {
            const checkboxes = document.querySelectorAll('.list-checkbox');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            checkboxes.forEach(cb => cb.checked = !allChecked);
            this.textContent = allChecked ? 'Select All Lists' : 'Deselect All';
        });
    </script>
</x-app-layout>
