<x-app-layout title="Create Message Template">
    <x-slot name="headerActions">
        <a href="{{ route('templates.index') }}" class="btn btn-secondary btn-sm">← Back to Templates</a>
    </x-slot>

    @if(session('error'))
        <div class="alert alert-error" style="margin-bottom:20px;">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 style="font-weight:700;color:#0f172a;font-size:1.1rem;margin:0;">New WhatsApp Template</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('templates.store') }}" method="POST">
                @csrf
                
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                    <div>
                        <label for="name" style="display:block;margin-bottom:6px;font-weight:600;color:#374151;font-size:.9rem;">Template Name <span style="color:#ef4444;">*</span></label>
                        <input type="text" name="name" id="name" required placeholder="e.g. course_invitation_01" pattern="[a-z0-9_]+" style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;font-size:.9rem;" value="{{ old('name') }}">
                        <p style="font-size:.75rem;color:#64748b;margin-top:4px;">Only lowercase letters, numbers, and underscores.</p>
                        @error('name')<span style="color:#ef4444;font-size:.8rem;">{{ $message }}</span>@enderror
                    </div>
                    
                    <div>
                        <label for="category" style="display:block;margin-bottom:6px;font-weight:600;color:#374151;font-size:.9rem;">Category <span style="color:#ef4444;">*</span></label>
                        <select name="category" id="category" required style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;font-size:.9rem;background:#fff;">
                            <option value="MARKETING" {{ old('category') == 'MARKETING' ? 'selected' : '' }}>Marketing</option>
                            <option value="UTILITY" {{ old('category') == 'UTILITY' ? 'selected' : '' }}>Utility</option>
                            <option value="AUTHENTICATION" {{ old('category') == 'AUTHENTICATION' ? 'selected' : '' }}>Authentication</option>
                        </select>
                        @error('category')<span style="color:#ef4444;font-size:.8rem;">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div style="margin-bottom:20px;">
                    <label for="language" style="display:block;margin-bottom:6px;font-weight:600;color:#374151;font-size:.9rem;">Language <span style="color:#ef4444;">*</span></label>
                    <select name="language" id="language" required style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;font-size:.9rem;background:#fff;max-width:300px;">
                        <option value="en" {{ old('language') == 'en' ? 'selected' : '' }}>English (en)</option>
                        <option value="en_US" {{ old('language') == 'en_US' ? 'selected' : '' }}>English (en_US)</option>
                        <option value="pa" {{ old('language') == 'pa' ? 'selected' : '' }}>Punjabi (pa)</option>
                        <option value="hi" {{ old('language') == 'hi' ? 'selected' : '' }}>Hindi (hi)</option>
                    </select>
                </div>

                <hr style="border:0;border-top:1px solid #e2e8f0;margin:24px 0;">

                <h3 style="font-weight:600;color:#0f172a;font-size:1rem;margin:0 0 16px;">Template Content</h3>

                <div style="margin-bottom:20px;">
                    <label for="header_text" style="display:block;margin-bottom:6px;font-weight:600;color:#374151;font-size:.9rem;">Header Text (Optional)</label>
                    <input type="text" name="header_text" id="header_text" placeholder="e.g. Special Invitation!" maxlength="60" style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;font-size:.9rem;" value="{{ old('header_text') }}">
                    <p style="font-size:.75rem;color:#64748b;margin-top:4px;">Max 60 characters.</p>
                </div>

                <div style="margin-bottom:20px;">
                    <label for="body_text" style="display:block;margin-bottom:6px;font-weight:600;color:#374151;font-size:.9rem;">Body Text <span style="color:#ef4444;">*</span></label>
                    <textarea name="body_text" id="body_text" required rows="5" placeholder="e.g. Hi there! We are hosting a masterclass..." style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;font-size:.9rem;font-family:inherit;">{{ old('body_text') }}</textarea>
                    <p style="font-size:.75rem;color:#64748b;margin-top:4px;">Use variables like {% raw %}{{1}}{% endraw %} to insert dynamic content later.</p>
                    @error('body_text')<span style="color:#ef4444;font-size:.8rem;">{{ $message }}</span>@enderror
                </div>

                <div style="margin-bottom:20px;">
                    <label for="footer_text" style="display:block;margin-bottom:6px;font-weight:600;color:#374151;font-size:.9rem;">Footer Text (Optional)</label>
                    <input type="text" name="footer_text" id="footer_text" placeholder="e.g. Reply STOP to opt out" maxlength="60" style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;font-size:.9rem;" value="{{ old('footer_text') }}">
                </div>

                <hr style="border:0;border-top:1px solid #e2e8f0;margin:24px 0;">

                <h3 style="font-weight:600;color:#0f172a;font-size:1rem;margin:0 0 16px;">Interactive Buttons</h3>
                
                <div style="margin-bottom:20px;padding:16px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                        <input type="checkbox" name="include_buttons" id="include_buttons" value="1" {{ old('include_buttons') ? 'checked' : '' }} style="width:18px;height:18px;accent-color:#2563eb;">
                        <span style="font-weight:600;color:#374151;font-size:.9rem;">Include Accept/Reject Quick Reply Buttons</span>
                    </label>

                    <div id="buttons_container" style="display:none;margin-top:16px;grid-template-columns:1fr 1fr;gap:16px;">
                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:#64748b;font-size:.85rem;">Button 1 (Accept) Text</label>
                            <input type="text" name="button_accept_text" value="{{ old('button_accept_text', '✅ Accept') }}" style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;font-size:.9rem;">
                        </div>
                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:#64748b;font-size:.85rem;">Button 2 (Reject) Text</label>
                            <input type="text" name="button_reject_text" value="{{ old('button_reject_text', '❌ Reject') }}" style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;font-size:.9rem;">
                        </div>
                    </div>
                </div>

                <div style="margin-top:30px;display:flex;justify-content:flex-end;">
                    <button type="submit" class="btn btn-primary" style="padding:10px 24px;font-size:1rem;">Submit to Meta</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkbox = document.getElementById('include_buttons');
            const container = document.getElementById('buttons_container');
            
            function toggleButtons() {
                container.style.display = checkbox.checked ? 'grid' : 'none';
            }
            
            checkbox.addEventListener('change', toggleButtons);
            toggleButtons(); // init
        });
    </script>
</x-app-layout>
