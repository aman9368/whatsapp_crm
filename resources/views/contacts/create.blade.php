<x-app-layout title="Add Contact">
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
                <h3>New Contact</h3>
                <a href="{{ route('contacts.index') }}" class="btn btn-secondary btn-sm">← Back</a>
            </div>
            <div class="card-body">
                <form action="{{ route('contacts.store') }}" method="POST">
                    @csrf

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                        <div class="form-group">
                            <label class="form-label" for="phone_number">Phone Number <span style="color:#dc2626">*</span></label>
                            <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}"
                                placeholder="919876543210" class="form-control" required autofocus>
                            <div class="form-hint">Include country code, no + or spaces. E.g. 919876543210</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="status">Status <span style="color:#dc2626">*</span></label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="active" {{ old('status','active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="opted_out" {{ old('status') === 'opted_out' ? 'selected' : '' }}>Opted Out</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}"
                                placeholder="John" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}"
                                placeholder="Doe" class="form-control">
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;margin-top:8px;">
                        <button type="submit" class="btn btn-primary">Save Contact</button>
                        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
