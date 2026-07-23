<x-app-layout title="Message Templates">
    <x-slot name="headerActions">
        <a href="{{ route('templates.sync') }}" class="btn btn-primary btn-sm" style="background: #25d366; color: #0f172a; border: none; font-weight: 600;">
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

    {{-- Main DataTable Card Container --}}
    <div class="card">
        {{-- Filter Bar Layout --}}
        <div style="padding:16px 20px;border-bottom:1px solid #e2e8f0;background:#fff;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;flex:1;">
                {{-- Search Box --}}
                <div class="search-bar" style="width:200px;">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" id="customSearchInput" class="form-control" placeholder="Search" style="padding-top:7px;padding-bottom:7px;font-size:.82rem;">
                </div>

                {{-- Category Filter (MARKETING & UTILITY) --}}
                <select id="categoryFilter" class="form-control filter-select" style="width:140px;padding-top:7px;padding-bottom:7px;font-size:.82rem;">
                    <option value="" selected>Category</option>
                    <option value="MARKETING">Marketing</option>
                    <option value="UTILITY">Utility</option>
                </select>

                {{-- Language Filter (en & en_US) --}}
                <select id="languageFilter" class="form-control filter-select" style="width:140px;padding-top:7px;padding-bottom:7px;font-size:.82rem;">
                    <option value="" selected>Language</option>
                    <option value="en">English</option>
                    <option value="en_US">English (US)</option>
                </select>

                {{-- Status Filter --}}
                <select id="statusFilter" class="form-control filter-select" style="width:130px;padding-top:7px;padding-bottom:7px;font-size:.82rem;">
                    <option value="">Status</option>
                    <option value="approved">Approved</option>
                    <option value="pending">Pending</option>
                    <option value="rejected">Rejected</option>
                </select>

                {{-- Date Range Filter --}}
                <select id="dateFilter" class="form-control filter-select" style="width:140px;padding-top:7px;padding-bottom:7px;font-size:.82rem;">
                    <option value="7" selected>Last 7 days</option>
                    <option value="30">Last 30 days</option>
                    <option value="60">Last 60 days</option>
                    <option value="90">Last 90 days</option>
                    <option value="all">All Time</option>
                </select>
            </div>
        </div>

        {{-- DataTables Table --}}
        <div class="table-wrap" style="padding:0;">
            <table id="templatesTable" class="table" style="width:100%;margin:0;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th style="width:36px;text-align:center;">
                            <input type="checkbox" id="selectAllCheckboxes" style="border-radius:4px;border:1px solid #cbd5e1;">
                        </th>
                        <th>Template name</th>
                        <th>Category</th>
                        <th>Language</th>
                        <th>Status</th>
                        <th>Last edited</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($templates as $template)
                    @php
                        $components = $template->components;
                        $body = $components ? $components->firstWhere('type','BODY') : null;
                        $snippet = $body ? \Illuminate\Support\Str::limit($body->text, 60) : '';
                        $langLabel = match($template->language) {
                            'en' => 'English',
                            'en_US' => 'English (US)',
                            default => $template->language,
                        };
                        $dateObj = $template->updated_at ?? $template->created_at;
                        $timestamp = $dateObj ? $dateObj->timestamp : now()->timestamp;
                        $dateFormatted = $dateObj ? $dateObj->format('d M Y') : '-';
                    @endphp
                    <tr data-timestamp="{{ $timestamp }}">
                        <td style="text-align:center;">
                            <input type="checkbox" class="row-checkbox" style="border-radius:4px;border:1px solid #cbd5e1;">
                        </td>
                        <td>
                            <a href="{{ route('templates.show', $template) }}" style="font-weight:700;color:#0f172a;font-size:.86rem;text-decoration:none;" onmouseover="this.style.color='#25d366'" onmouseout="this.style.color='#0f172a'">
                                {{ $template->name }}
                            </a>
                            @if($snippet)
                                <div style="font-size:.76rem;color:#64748b;margin-top:2px;">{{ $snippet }}</div>
                            @endif
                        </td>
                        <td data-search="{{ $template->category }}">
                            <span style="font-size:.82rem;color:#334155;font-weight:500;">{{ ucfirst(strtolower($template->category)) }}</span>
                        </td>
                        <td data-search="{{ $template->language }}">
                            <span style="font-size:.82rem;color:#475569;">{{ $langLabel }}</span>
                        </td>
                        <td data-search="{{ $template->status }}">
                            @if($template->status === 'approved')
                                <span class="badge badge-green" style="font-weight:600;">Active - Quality</span>
                            @elseif($template->status === 'rejected')
                                <span class="badge badge-red" style="font-weight:600;">Rejected</span>
                            @else
                                <span class="badge badge-yellow" style="font-weight:600;">{{ ucfirst($template->status) }}</span>
                            @endif
                        </td>
                        <td>
                            <span style="font-size:.82rem;color:#64748b;">{{ $dateFormatted }}</span>
                        </td>
                        <td style="text-align:right;white-space:nowrap;">
                            <a href="{{ route('templates.show', $template) }}" class="btn btn-secondary btn-sm" style="margin-right:6px;font-size:.78rem;padding:5px 10px;font-weight:500;">
                                View Insights
                            </a>
                            @if($template->status === 'approved')
                                <a href="{{ route('campaigns.create') }}?template_id={{ $template->id }}" class="btn btn-primary btn-sm" style="background:#25d366;color:#0f172a;border:none;font-weight:600;padding:5px 12px;">
                                    Use in Campaign
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('styles')
    <style>
        /* Filter Select Dim Placeholder Styling */
        .filter-select {
            color: #64748b !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 6px !important;
            background-color: #fff !important;
            font-size: .82rem !important;
            font-weight: 500 !important;
        }
        .filter-select option {
            color: #0f172a !important;
        }
        .filter-select option[value=""],
        .filter-select option[value="7"] {
            color: #64748b !important;
        }

        /* DataTables Custom Theme Styling */
        table.dataTable { border-collapse: collapse !important; border-bottom: 1px solid #e2e8f0 !important; }
        table.dataTable<thead> th { background: #f8fafc !important; color: #475569 !important; font-size: .78rem !important; font-weight: 700 !important; border-bottom: 1px solid #e2e8f0 !important; padding: 12px 16px !important; }
        table.dataTable tbody td { padding: 12px 16px !important; border-bottom: 1px solid #f1f5f9 !important; vertical-align: middle !important; }
        table.dataTable tbody tr:hover td { background-color: #f8fafc !important; }
        
        .dataTables_wrapper .dataTables_info { font-size: .8rem; color: #64748b; padding-top: 14px; padding-left: 20px; padding-bottom: 14px; }
        .dataTables_wrapper .dataTables_paginate { font-size: .8rem; padding-top: 10px; padding-right: 20px; padding-bottom: 14px; }
        .dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: 6px !important; border: 1px solid #cbd5e1 !important; padding: 4px 10px !important; margin-left: 4px !important; background: #fff !important; color: #334155 !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover { background: #25d366 !important; color: #0f172a !important; border-color: #25d366 !important; font-weight: 700 !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover { background: #f1f5f9 !important; color: #0f172a !important; }
    </style>
    @endpush

    @push('scripts')
    <script>
    $(document).ready(function() {
        // Dynamic color switching for filter selects (Dim placeholder style)
        $('.filter-select').on('change', function() {
            var val = $(this).val();
            if (val === '' || val === '7') {
                $(this).css('color', '#64748b');
            } else {
                $(this).css('color', '#0f172a');
            }
        }).trigger('change');

        // DataTables Date Range Custom Filter Push
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            var filterValue = $('#dateFilter').val();
            if (!filterValue || filterValue === 'all' || filterValue === '7') {
                return true;
            }
            
            var days = parseInt(filterValue, 10);
            if (isNaN(days)) {
                return true;
            }

            var node = table.row(dataIndex).node();
            if (!node) return true;

            var rowTimestamp = parseFloat($(node).attr('data-timestamp')) || 0;
            var currentTimestamp = Math.floor(Date.now() / 1000);
            var cutoffTimestamp = currentTimestamp - (days * 86400);

            return rowTimestamp >= cutoffTimestamp;
        });

        // Initialize DataTables (Client-side serverSide: false)
        var table = $('#templatesTable').DataTable({
            serverSide: false,
            paging: true,
            pageLength: 10,
            lengthChange: false,
            searching: true,
            ordering: true,
            info: true,
            autoWidth: false,
            dom: 'rtip', // hide default search box
            columnDefs: [
                { orderable: false, targets: [0, 6] }
            ]
        });

        // Custom Search Input
        $('#customSearchInput').on('keyup change clear', function() {
            table.search(this.value).draw();
        });

        // Category Filter (Exact Match)
        $('#categoryFilter').on('change', function() {
            var val = $(this).val();
            if (val) {
                var regex = '^' + $.fn.dataTable.util.escapeRegex(val) + '$';
                table.column(2).search(regex, true, false).draw();
            } else {
                table.column(2).search('').draw();
            }
        });

        // Language Filter (Exact Match: 'English' will not match 'English (US)')
        $('#languageFilter').on('change', function() {
            var val = $(this).val();
            if (val) {
                var regex = '^' + $.fn.dataTable.util.escapeRegex(val) + '$';
                table.column(3).search(regex, true, false).draw();
            } else {
                table.column(3).search('').draw();
            }
        });

        // Status Filter (Exact Match)
        $('#statusFilter').on('change', function() {
            var val = $(this).val();
            if (val) {
                var regex = '^' + $.fn.dataTable.util.escapeRegex(val) + '$';
                table.column(4).search(regex, true, false).draw();
            } else {
                table.column(4).search('').draw();
            }
        });

        // Date Filter Trigger
        $('#dateFilter').on('change', function() {
            table.draw();
        });

        // Select all checkboxes handler
        $('#selectAllCheckboxes').on('change', function() {
            $('.row-checkbox').prop('checked', this.checked);
        });
    });
    </script>
    @endpush
</x-app-layout>
