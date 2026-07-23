<x-app-layout title="{{ $template->name }} Insights">
    @php
        $components = $template->components;
        $header  = $components ? $components->firstWhere('type','HEADER') : null;
        $body    = $components ? $components->firstWhere('type','BODY') : null;
        $footer  = $components ? $components->firstWhere('type','FOOTER') : null;
        $buttons = $template->buttons;
        $langLabel = match($template->language) {
            'en' => 'English',
            'en_US' => 'English (US)',
            default => $template->language,
        };
        $lastSync = $template->synced_at ? $template->synced_at->diffForHumans() : 'Just now';
        $createdDate = $template->created_at ? $template->created_at->format('d M Y') : 'N/A';
        $updatedDate = $template->updated_at ? $template->updated_at->diffForHumans() : 'Today';

        // Extract variables from body text (e.g. {{1}}, {{2}})
        preg_match_all('/\{\{(\d+)\}\}/', $body->text ?? '', $matches);
        $variables = array_unique($matches[1] ?? []);
    @endphp

    {{-- 1. Header Bar --}}
    <div style="background:#fff;border-radius:12px;padding:20px 24px;border:1px solid #e2e8f0;margin-bottom:20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
            <div>
                <a href="{{ route('templates.index') }}" style="font-size:.82rem;color:#64748b;text-decoration:none;font-weight:500;display:inline-flex;align-items:center;gap:4px;margin-bottom:8px;" onmouseover="this.style.color='#25d366'" onmouseout="this.style.color='#64748b'">
                    &larr; Back to Templates
                </a>
                <h2 style="font-size:1.35rem;font-weight:700;color:#0f172a;margin:0;">
                    {{ $template->name }}
                </h2>
                <div style="font-size:.82rem;color:#64748b;margin-top:4px;">
                    {{ ucfirst(strtolower($template->category)) }} &bull; {{ $langLabel }} &bull; {{ $template->parameter_format ?? 'POSITIONAL' }} &bull; Last Sync: {{ $lastSync }}
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                @if($template->status === 'approved')
                    <span class="badge badge-green" style="font-weight:700;font-size:.82rem;padding:6px 12px;">🟢 APPROVED</span>
                @elseif($template->status === 'rejected')
                    <span class="badge badge-red" style="font-weight:700;font-size:.82rem;padding:6px 12px;">🔴 REJECTED</span>
                @else
                    <span class="badge badge-yellow" style="font-weight:700;font-size:.82rem;padding:6px 12px;">🟡 PENDING</span>
                @endif

                <span style="font-size:.8rem;color:#64748b;background:#f1f5f9;padding:6px 12px;border-radius:6px;font-family:monospace;">
                    Template ID: {{ $template->meta_template_id }}
                </span>

                @if($template->status === 'approved')
                    <a href="{{ route('campaigns.create') }}?template_id={{ $template->id }}" class="btn btn-primary btn-sm" style="background:#25d366;color:#0f172a;border:none;font-weight:700;padding:8px 16px;">
                        Use in Campaign
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- 2. 5 Stat Cards Bar --}}
    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-bottom:24px;">
        <div class="stat-card" style="padding:18px;">
            <div style="font-size:.78rem;font-weight:600;color:#64748b;margin-bottom:4px;">📤 Sent</div>
            <div style="font-size:1.6rem;font-weight:700;color:#0f172a;">{{ number_format($stats['sent']) }}</div>
        </div>

        <div class="stat-card" style="padding:18px;">
            <div style="font-size:.78rem;font-weight:600;color:#64748b;margin-bottom:4px;">✅ Delivered</div>
            <div style="font-size:1.6rem;font-weight:700;color:#0f172a;">{{ number_format($stats['delivered']) }}</div>
        </div>

        <div class="stat-card" style="padding:18px;">
            <div style="font-size:.78rem;font-weight:600;color:#64748b;margin-bottom:4px;">👁 Read</div>
            <div style="font-size:1.6rem;font-weight:700;color:#0f172a;">{{ number_format($stats['read']) }}</div>
        </div>

        <div class="stat-card" style="padding:18px;">
            <div style="font-size:.78rem;font-weight:600;color:#64748b;margin-bottom:4px;">💬 Replies</div>
            <div style="font-size:1.6rem;font-weight:700;color:#0f172a;">{{ number_format($stats['replies']) }}</div>
        </div>

        <div class="stat-card" style="padding:18px;">
            <div style="font-size:.78rem;font-weight:600;color:#64748b;margin-bottom:4px;">📈 Read Rate</div>
            <div style="font-size:1.6rem;font-weight:700;color:#16a34a;">{{ $stats['read_rate'] }}</div>
        </div>
    </div>

    {{-- 3. Two Column Layout: WhatsApp Preview & Template Info --}}
    <div style="display:grid;grid-template-columns:360px 1fr;gap:24px;margin-bottom:24px;align-items:start;">

        {{-- Left Column: Your template preview --}}
        <div>
            <h4 style="font-size:.95rem;font-weight:700;color:#0f172a;margin-bottom:14px;">Your template</h4>
            <div style="background:#efeae2;border-radius:14px;padding:16px;border:1px solid #cbd5e1;box-shadow:0 2px 8px rgba(0,0,0,.06);background-image:radial-gradient(#d5cdbf 1px, transparent 1px);background-size:16px 16px;">

                {{-- WhatsApp Phone Card Bubble --}}
                <div style="background:#fff;border-radius:10px;box-shadow:0 1px 3px rgba(11,20,26,.14);overflow:hidden;">

                    {{-- Inner Message Body Padding --}}
                    <div style="padding:14px 14px 8px;position:relative;">

                        {{-- Header --}}
                        @if($header)
                            @if(($header->format ?? '') === 'IMAGE' || ($header->format ?? '') === 'MEDIA')
                                <div style="margin:-14px -14px 12px -14px;overflow:hidden;">
                                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=600&q=80" alt="Header Preview" style="width:100%;height:160px;object-fit:cover;display:block;">
                                </div>
                            @elseif(($header->format ?? '') === 'TEXT' || empty($header->format))
                                @if($header->text)
                                    <div style="font-weight:700;color:#111b21;font-size:.9rem;margin-bottom:8px;">
                                        🚀 {{ $header->text }}
                                    </div>
                                @endif
                            @else
                                <div style="background:#f1f5f9;border-radius:8px;padding:24px 12px;text-align:center;color:#6366f1;font-weight:600;margin-bottom:8px;">
                                    🖼 [{{ $header->format ?? 'MEDIA' }} Header]
                                </div>
                            @endif
                        @endif

                        {{-- Body --}}
                        @if($body)
                            @php
                                $previewText = $body->text ?? '';
                                $previewText = preg_replace('/\{\{1\}\}/', 'Amandeep Singh', $previewText);
                                $previewText = preg_replace('/\{\{2\}\}/', '25 July 2026', $previewText);
                                $previewText = preg_replace('/\{\{3\}\}/', '7:00 PM IST', $previewText);
                            @endphp
                            <div style="color:#111b21;font-size:.84rem;line-height:1.55;white-space:pre-wrap;word-break:break-word;">{{ $previewText }}</div>
                        @else
                            <div style="color:#94a3b8;font-style:italic;">No body content preview.</div>
                        @endif

                        {{-- Footer --}}
                        @if($footer)
                            <div style="font-size:.75rem;color:#667781;margin-top:10px;">
                                {{ $footer->text }}
                            </div>
                        @endif

                        <div style="text-align:right;font-size:.68rem;color:#667781;margin-top:6px;">07:36</div>
                    </div>

                    {{-- WhatsApp Action Buttons Stack --}}
                    @if($buttons && $buttons->count() > 0)
                        <div style="border-top:1px solid #e9edef;">
                            @foreach($buttons as $btn)
                                <div style="padding:12px 14px;border-bottom:1px solid #e9edef;background:#ffffff;text-align:center;color:#00a884;font-size:.86rem;font-weight:600;display:flex;align-items:center;justify-content:center;gap:8px;cursor:pointer;transition:background .15s;" onmouseover="this.style.background='#f7f8f9'" onmouseout="this.style.background='#ffffff'">
                                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#00a884"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    {{ $btn->text }}
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Column: Template Information --}}
        <div class="card" style="margin:0;">
            <div class="card-header" style="background:#f8fafc;padding:12px 20px;">
                <h3 style="font-size:.9rem;font-weight:700;color:#0f172a;margin:0;">Template Information</h3>
            </div>
            <div class="card-body" style="padding:0;">
                <table style="width:100%;border-collapse:collapse;">
                    <tbody>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:14px 20px;font-size:.83rem;font-weight:600;color:#64748b;width:180px;">Template Name</td>
                            <td style="padding:14px 20px;font-size:.85rem;font-weight:700;color:#0f172a;">{{ $template->name }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:14px 20px;font-size:.83rem;font-weight:600;color:#64748b;">Category</td>
                            <td style="padding:14px 20px;font-size:.85rem;color:#334155;">{{ ucfirst(strtolower($template->category)) }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:14px 20px;font-size:.83rem;font-weight:600;color:#64748b;">Language</td>
                            <td style="padding:14px 20px;font-size:.85rem;color:#334155;">{{ $langLabel }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:14px 20px;font-size:.83rem;font-weight:600;color:#64748b;">Status</td>
                            <td style="padding:14px 20px;font-size:.85rem;">
                                @if($template->status === 'approved')
                                    <span class="badge badge-green" style="font-weight:600;">Approved</span>
                                @elseif($template->status === 'rejected')
                                    <span class="badge badge-red" style="font-weight:600;">Rejected</span>
                                @else
                                    <span class="badge badge-yellow" style="font-weight:600;">{{ ucfirst($template->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:14px 20px;font-size:.83rem;font-weight:600;color:#64748b;">Parameter Format</td>
                            <td style="padding:14px 20px;font-size:.85rem;color:#334155;font-family:monospace;">{{ $template->parameter_format ?? 'POSITIONAL' }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:14px 20px;font-size:.83rem;font-weight:600;color:#64748b;">Meta Template ID</td>
                            <td style="padding:14px 20px;font-size:.85rem;color:#334155;font-family:monospace;">{{ $template->meta_template_id }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:14px 20px;font-size:.83rem;font-weight:600;color:#64748b;">WABA ID</td>
                            <td style="padding:14px 20px;font-size:.85rem;color:#334155;font-family:monospace;">{{ $template->meta_business_id }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:14px 20px;font-size:.83rem;font-weight:600;color:#64748b;">Created</td>
                            <td style="padding:14px 20px;font-size:.85rem;color:#334155;">{{ $createdDate }}</td>
                        </tr>
                        <tr>
                            <td style="padding:14px 20px;font-size:.83rem;font-weight:600;color:#64748b;">Updated</td>
                            <td style="padding:14px 20px;font-size:.85rem;color:#334155;">{{ $updatedDate }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 4. Components Breakout Section --}}
    <div class="card" style="margin:0;">
        <div class="card-header" style="background:#f8fafc;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;">
            <h3 style="font-size:1rem;font-weight:700;color:#0f172a;margin:0;">Components</h3>
        </div>
        <div class="card-body" style="padding:20px;">
            @if($components && $components->count() > 0)
                @foreach($components as $comp)
                    <div style="margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid #f1f5f9;">
                        <div style="font-size:.85rem;font-weight:700;color:#0f172a;margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                            <span style="color:#64748b;">▼</span> {{ $comp->type }}
                            @if($comp->format)
                                <span style="font-size:.74rem;background:#e0e7ff;color:#3730a3;padding:2px 8px;border-radius:4px;font-weight:600;">{{ $comp->format }}</span>
                            @endif
                        </div>

                        @if($comp->text)
                            <div style="background:#f8fafc;border-radius:8px;padding:14px;border:1px solid #e2e8f0;font-size:.85rem;color:#1e293b;white-space:pre-wrap;line-height:1.6;margin-top:8px;">
                                {{ $comp->text }}
                            </div>
                        @endif

                        {{-- Variables breakdown for BODY component --}}
                        @if($comp->type === 'BODY' && !empty($variables))
                            <div style="margin-top:12px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px 16px;">
                                <div style="font-size:.78rem;font-weight:700;color:#166534;margin-bottom:6px;">Variables</div>
                                <div style="display:flex;flex-direction:column;gap:4px;">
                                    @foreach($variables as $varNum)
                                        <div style="font-size:.78rem;color:#15803d;font-family:monospace;">
                                            &#123;&#123;{{ $varNum }}&#125;&#125; Parameter {{ $varNum }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div style="color:#94a3b8;font-style:italic;">No component breakdown recorded.</div>
            @endif

            {{-- Buttons Component Section --}}
            @if($buttons && $buttons->count() > 0)
                <div>
                    <div style="font-size:.85rem;font-weight:700;color:#0f172a;margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                        <span style="color:#64748b;">▼</span> BUTTONS
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:10px;">
                        @foreach($buttons as $btn)
                            <div style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;padding:8px 16px;font-size:.82rem;font-weight:600;color:#0f172a;display:inline-flex;align-items:center;gap:6px;">
                                <span style="color:#25d366;">🟢</span> {{ $btn->text }}
                                @if($btn->button_type)
                                    <span style="font-size:.7rem;color:#64748b;font-weight:400;">({{ $btn->button_type }})</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
