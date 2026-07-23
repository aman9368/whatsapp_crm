<x-app-layout title="Message Templates">
    <x-slot name="headerActions">
        <a href="{{ route('templates.create') }}" class="btn btn-secondary btn-sm" style="margin-right: 8px;">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Template
        </a>
        <a href="{{ route('templates.sync') }}" class="btn btn-primary btn-sm">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            Sync from Meta
        </a>
    </x-slot>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    {{-- Stat Cards --}}
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:24px;">
        {{-- Stat: Total Templates --}}
        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#dbeafe;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#1d4ed8"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01-2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="label">Total Templates</div>
            </div>
            <div class="value">{{ number_format($stats['total'] ?? 0) }}</div>
            <div class="trend">across all categories</div>
        </div>

        {{-- Stat: Approved Templates --}}
        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#dcfce7;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#16a34a"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="label">Approved Templates</div>
            </div>
            <div class="value">{{ number_format($stats['approved'] ?? 0) }}</div>
            <div class="trend">ready for broadcasts</div>
        </div>

        {{-- Stat: Pending Templates --}}
        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#fef9c3;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#a16207"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="label">Pending Templates</div>
            </div>
            <div class="value">{{ number_format($stats['pending'] ?? 0) }}</div>
            <div class="trend">under Meta review</div>
        </div>

        {{-- Stat: Rejected Templates --}}
        <div class="stat-card">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div class="icon-wrap" style="background:#fee2e2;margin-bottom:0;">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#dc2626"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="label">Rejected Templates</div>
            </div>
            <div class="value">{{ number_format($stats['rejected'] ?? 0) }}</div>
            <div class="trend">requires revision</div>
        </div>
    </div>

    @if($templates->isEmpty())
        <div class="card">
            <div class="card-body" style="text-align:center;padding:60px 20px;">
                <svg width="56" height="56" fill="none" viewBox="0 0 24 24" stroke="#94a3b8" style="margin:0 auto 16px;display:block;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <h3 style="color:#374151;margin-bottom:8px;">No Templates Yet</h3>
                <p style="color:#64748b;font-size:.84rem;margin-bottom:20px;">Click "Sync from Meta" to fetch your approved WhatsApp Business templates.</p>
                <a href="{{ route('templates.sync') }}" class="btn btn-primary">Sync Now</a>
            </div>
        </div>
    @else
        {{-- Template cards grid --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:18px;">
            @foreach($templates as $template)
            @php
                $components = $template->components;
                $header  = $components ? $components->firstWhere('type','HEADER') : null;
                $body    = $components ? $components->firstWhere('type','BODY') : null;
                $footer  = $components ? $components->firstWhere('type','FOOTER') : null;
                $buttons = $template->buttons;
            @endphp
            <div class="card" style="display:flex;flex-direction:column;">
                <div class="card-header" style="gap:10px;">
                    <div>
                        <div style="font-weight:700;color:#0f172a;font-size:.9rem;">{{ $template->name }}</div>
                        <div style="font-size:.72rem;color:#64748b;margin-top:2px;text-transform:uppercase;letter-spacing:.04em;">{{ $template->language }} &bull; {{ $template->category }}</div>
                    </div>
                    @if($template->status === 'approved')
                        <span class="badge badge-green">Approved</span>
                    @elseif($template->status === 'rejected')
                        <span class="badge badge-red">Rejected</span>
                    @else
                        <span class="badge badge-yellow">{{ ucfirst($template->status) }}</span>
                    @endif
                </div>

                {{-- WhatsApp-style message bubble --}}
                <div class="card-body" style="flex:1;background:#f0f9f0;border:none;">
                    <div style="background:#fff;border-radius:10px;padding:12px;box-shadow:0 1px 3px rgba(0,0,0,.08);font-size:.83rem;line-height:1.55;">
                        @if($header)
                            <div style="font-weight:700;color:#0f172a;padding-bottom:8px;margin-bottom:8px;border-bottom:1px solid #f1f5f9;">
                                @if(($header->format ?? '') === 'TEXT' || empty($header->format))
                                    {{ $header->text ?? '' }}
                                @else
                                    <span style="color:#6366f1;">[{{ $header->format ?? 'MEDIA' }} Header]</span>
                                @endif
                            </div>
                        @endif

                        @if($body)
                            <div style="color:#374151;white-space:pre-wrap;">{{ $body->text ?? '' }}</div>
                        @endif

                        @if($footer)
                            <div style="margin-top:8px;padding-top:8px;border-top:1px dashed #e2e8f0;font-size:.75rem;color:#94a3b8;">{{ $footer->text ?? '' }}</div>
                        @endif

                        @if($buttons && $buttons->count() > 0)
                            <div style="margin-top:10px;padding-top:10px;border-top:1px solid #f1f5f9;display:flex;flex-wrap:wrap;gap:6px;">
                                @foreach($buttons as $btn)
                                    <span style="display:inline-block;padding:5px 12px;border:1px solid #25d366;border-radius:6px;color:#128c7e;font-size:.75rem;font-weight:600;">{{ $btn->text }}</span>
                                @endforeach
                            </div>
                        @endif

                        @if(!$header && !$body && !$footer && (!$buttons || $buttons->count() === 0))
                            <span style="color:#94a3b8;font-style:italic;">No content preview available.</span>
                        @endif
                    </div>
                </div>

                @if($template->status === 'approved')
                <div style="padding:12px 16px;border-top:1px solid #f1f5f9;">
                    <a href="{{ route('broadcasts.create') }}?template={{ $template->id }}" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;">
                        Use in Broadcast
                    </a>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <div style="margin-top:20px;">{{ $templates->links() }}</div>
    @endif
</x-app-layout>
