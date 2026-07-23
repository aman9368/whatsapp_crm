<x-app-layout title="Edit Contact">
    <div style="max-width:680px;">
        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin:0;padding-left:16px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <div>
                    <h3>Edit Contact</h3>
                    <div style="font-size:.78rem;color:#64748b;margin-top:2px;">+{{ $contact->phone_number }}</div>
                </div>
                <a href="{{ route('contacts.index') }}" class="btn btn-secondary btn-sm">← Back</a>
            </div>
            <div class="card-body">
                <form action="{{ route('contacts.update', $contact) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                        <div class="form-group">
                            <label class="form-label" for="phone_number">Phone Number <span style="color:#dc2626">*</span></label>
                            <input type="text" id="phone_number" name="phone_number"
                                value="{{ old('phone_number', $contact->phone_number) }}"
                                class="form-control" required>
                            <div class="form-hint">Include country code, no + or spaces</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="status">Status <span style="color:#dc2626">*</span></label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="active" {{ old('status', $contact->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="opted_out" {{ old('status', $contact->status) === 'opted_out' ? 'selected' : '' }}>Opted Out</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name"
                                value="{{ old('first_name', $contact->first_name) }}"
                                placeholder="John" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name"
                                value="{{ old('last_name', $contact->last_name) }}"
                                placeholder="Doe" class="form-control">
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;margin-top:8px;">
                        <button type="submit" class="btn btn-primary">Update Contact</button>
                        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Danger Zone --}}
        <div class="card" style="margin-top:20px;border-color:#fecaca;">
            <div class="card-header" style="background:#fff1f2;">
                <h3 style="color:#dc2626;">Danger Zone</h3>
            </div>
            <div class="card-body">
                <p style="color:#64748b;font-size:.84rem;margin:0 0 14px;">Permanently delete this contact. This action cannot be undone.</p>
                <form action="{{ route('contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Permanently delete {{ addslashes(trim($contact->first_name . ' ' . $contact->last_name) ?: $contact->phone_number) }}? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Contact</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
