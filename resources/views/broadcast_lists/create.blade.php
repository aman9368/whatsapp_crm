<x-app-layout title="Create Broadcast List">
    <x-slot name="headerActions">
        <a href="{{ route('broadcast_lists.index') }}" class="btn btn-secondary btn-sm">
            &larr; Back to Broadcast Lists
        </a>
    </x-slot>

    <div class="card" style="max-width:760px;margin:0 auto;">
        <div class="card-header">
            <h3>Create New Broadcast List</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('broadcast_lists.store') }}">
                @csrf

                <!-- List Name -->
                <div class="form-group">
                    <label class="form-label" for="name">Broadcast List Name <span style="color:#dc2626;">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g. VIP Customers, July Leads" class="form-control">
                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label class="form-label" for="description">Description (Optional)</label>
                    <textarea name="description" id="description" rows="3" placeholder="Brief notes about target audience in this broadcast list..." class="form-control">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Select Contacts -->
                <div class="form-group">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <label class="form-label" style="margin-bottom:0;">Select Contacts for List</label>
                        <div style="display:flex;gap:8px;align-items:center;">
                            <input type="text" id="contact-search" placeholder="Search contacts..." class="form-control" style="width:200px;padding:4px 10px;font-size:.78rem;">
                            <button type="button" id="select-all-btn" class="btn btn-secondary btn-sm">Select All</button>
                        </div>
                    </div>

                    <div style="border:1px solid #d1d5db;border-radius:8px;max-height:280px;overflow-y:auto;padding:8px;background:#f8fafc;" id="contacts-container">
                        @forelse ($contacts as $contact)
                            <label class="contact-item" style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;border-bottom:1px solid #f1f5f9;cursor:pointer;">
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <input type="checkbox" name="contact_ids[]" value="{{ $contact->id }}" class="contact-checkbox" {{ is_array(old('contact_ids')) && in_array($contact->id, old('contact_ids')) ? 'checked' : '' }}>
                                    <div>
                                        <div style="font-weight:600;font-size:.85rem;color:#0f172a;" class="contact-name">{{ $contact->first_name }} {{ $contact->last_name }}</div>
                                        <div style="font-size:.76rem;color:#94a3b8;font-family:monospace;" class="contact-phone">+{{ $contact->phone_number }}</div>
                                    </div>
                                </div>
                                <span class="badge badge-green">Active</span>
                            </label>
                        @empty
                            <div style="color:#94a3b8;font-size:.82rem;padding:20px;text-align:center;">No active contacts found. Please add contacts first.</div>
                        @endforelse
                    </div>
                    @error('contact_ids')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:28px;padding-top:18px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('broadcast_lists.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Broadcast List</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('select-all-btn')?.addEventListener('click', function() {
            const checkboxes = document.querySelectorAll('.contact-checkbox');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            checkboxes.forEach(cb => cb.checked = !allChecked);
            this.textContent = allChecked ? 'Select All' : 'Deselect All';
        });

        document.getElementById('contact-search')?.addEventListener('input', function() {
            const term = this.value.toLowerCase();
            document.querySelectorAll('.contact-item').forEach(item => {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(term) ? 'flex' : 'none';
            });
        });
    </script>
</x-app-layout>
