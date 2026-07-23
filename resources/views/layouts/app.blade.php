<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' | ' : '' }}{{ config('app.name', 'WhatsApp CRM') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- jQuery & DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <style>
        * { font-family: 'Inter', sans-serif; }

        /* ── Sidebar ── */
        .sidebar { width: 260px; min-height: 100vh; background: #0f172a; display: flex; flex-direction: column; position: fixed; top: 0; left: 0; z-index: 50; transition: transform .3s; }
        .sidebar-logo { padding: 24px 20px 20px; border-bottom: 1px solid rgba(255,255,255,.07); }
        .sidebar-logo h1 { color: #fff; font-size: 1.2rem; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        .sidebar-logo h1 span { background: linear-gradient(135deg,#25d366,#128c7e); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .sidebar-logo .sub { color: #64748b; font-size: .72rem; margin-top: 2px; }

        .sidebar-nav { flex: 1; padding: 14px 12px; overflow-y: auto; }
        .nav-section-title { color: #475569; font-size: .65rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; padding: 12px 8px 6px; }
        .nav-item { display: flex; align-items: center; gap: 11px; padding: 9px 12px; border-radius: 8px; color: #94a3b8; font-size: .85rem; font-weight: 500; text-decoration: none; transition: all .15s; margin-bottom: 2px; }
        .nav-item:hover { background: rgba(255,255,255,.07); color: #e2e8f0; }
        .nav-item.active { background: linear-gradient(135deg,rgba(37,211,102,.15),rgba(18,140,126,.1)); color: #25d366; border: 1px solid rgba(37,211,102,.2); }
        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }
        .nav-badge { margin-left: auto; background: #25d366; color: #0f172a; font-size: .65rem; font-weight: 700; padding: 1px 7px; border-radius: 10px; }

        .sidebar-footer { padding: 16px 12px; border-top: 1px solid rgba(255,255,255,.07); }
        .user-card { display: flex; align-items: center; gap: 10px; padding: 8px; border-radius: 8px; }
        .user-avatar { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg,#25d366,#128c7e); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: .9rem; flex-shrink: 0; }
        .user-info .name { color: #e2e8f0; font-size: .82rem; font-weight: 600; }
        .user-info .email { color: #64748b; font-size: .72rem; }
        .logout-btn { display: block; text-align: center; background: rgba(239,68,68,.12); color: #f87171; font-size: .78rem; font-weight: 500; padding: 7px; border-radius: 7px; text-decoration: none; margin-top: 8px; transition: background .15s; border: 1px solid rgba(239,68,68,.2); }
        .logout-btn:hover { background: rgba(239,68,68,.22); }

        /* ── Main content ── */
        .main-wrapper { margin-left: 260px; min-height: 100vh; background: #f1f5f9; display: flex; flex-direction: column; }
        .top-bar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: 0 28px; height: 64px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 40; }
        .top-bar-title { font-size: 1.1rem; font-weight: 600; color: #0f172a; }
        .top-bar-right { display: flex; align-items: center; gap: 12px; }
        .page-content { padding: 28px; flex: 1; }

        /* ── Cards ── */
        .card { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; }
        .card-header { padding: 18px 22px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; }
        .card-header h3 { font-size: .95rem; font-weight: 600; color: #0f172a; }
        .card-body { padding: 20px 22px; }

        /* ── Stat Cards ── */
        .stat-card { background: #fff; border-radius: 14px; padding: 22px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; gap: 6px; }
        .stat-card .label { font-size: .78rem; font-weight: 500; color: #64748b; text-transform: uppercase; letter-spacing: .04em; }
        .stat-card .value { font-size: 2rem; font-weight: 700; color: #0f172a; }
        .stat-card .icon-wrap { width: 44px; height: 44px; border-radius: 11px; display: flex; align-items: center; justify-content: center; margin-bottom: 6px; }
        .stat-card .trend { font-size: .75rem; color: #64748b; }

        /* ── Buttons ── */
        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 9px 18px; border-radius: 8px; font-size: .84rem; font-weight: 600; cursor: pointer; text-decoration: none; border: none; transition: all .15s; }
        .btn-primary { background: #25d366; color: #0f172a; }
        .btn-primary:hover { background: #20bb58; }
        .btn-secondary { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .btn-secondary:hover { background: #f9fafb; }
        .btn-danger { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }
        .btn-danger:hover { background: #fecaca; }
        .btn-indigo { background: #6366f1; color: #fff; }
        .btn-indigo:hover { background: #4f46e5; }
        .btn-sm { padding: 6px 13px; font-size: .78rem; }

        /* ── Table ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th { background: #f8fafc; padding: 11px 16px; text-align: left; font-size: .72rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: #64748b; border-bottom: 1px solid #e2e8f0; }
        tbody td { padding: 13px 16px; font-size: .84rem; color: #374151; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #f8fafc; }

        /* ── Badges ── */
        .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
        .badge-green { background: #dcfce7; color: #15803d; }
        .badge-red { background: #fee2e2; color: #dc2626; }
        .badge-yellow { background: #fef9c3; color: #92400e; }
        .badge-blue { background: #dbeafe; color: #1d4ed8; }
        .badge-purple { background: #f3e8ff; color: #7e22ce; }
        .badge-gray { background: #f1f5f9; color: #475569; }

        /* ── Forms ── */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: .82rem; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .form-control { width: 100%; padding: 9px 13px; border: 1px solid #d1d5db; border-radius: 8px; font-size: .84rem; color: #0f172a; background: #fff; transition: border-color .15s; box-sizing: border-box; }
        .form-control:focus { outline: none; border-color: #25d366; box-shadow: 0 0 0 3px rgba(37,211,102,.12); }
        .form-hint { font-size: .75rem; color: #94a3b8; margin-top: 4px; }
        .form-error { font-size: .76rem; color: #dc2626; margin-top: 4px; }

        /* ── Alert / Flash ── */
        .alert { padding: 13px 18px; border-radius: 9px; font-size: .84rem; margin-bottom: 20px; display: flex; align-items: flex-start; gap: 10px; }
        .alert-success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; }
        .alert-info { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }

        /* ── Search Bar ── */
        .search-bar { position: relative; }
        .search-bar input { padding-left: 38px; }
        .search-bar svg { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; width: 16px; height: 16px; }

        /* ── Progress bar ── */
        .progress { background: #e2e8f0; border-radius: 10px; height: 8px; overflow: hidden; }
        .progress-bar { height: 100%; background: linear-gradient(90deg,#25d366,#128c7e); border-radius: 10px; transition: width .3s; }

        /* ── Responsive ── */
        .mobile-toggle { display: none; background: none; border: none; cursor: pointer; color: #0f172a; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .mobile-toggle { display: flex; }
            .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 49; }
            .sidebar-overlay.visible { display: block; }
        }
    </style>
</head>
<body>

{{-- Mobile sidebar overlay --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">
    <!-- <div class="sidebar-logo">
        <h1>
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" style="color:#25d366">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.127.558 4.126 1.533 5.858L0 24l6.335-1.513A11.944 11.944 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.822 9.822 0 01-5.006-1.366l-.356-.212-3.762.899.933-3.65-.233-.375A9.778 9.778 0 012.182 12C2.182 6.57 6.57 2.182 12 2.182S21.818 6.57 21.818 12 17.43 21.818 12 21.818z"/>
            </svg>
            <span>WhatsApp</span> CRM
        </h1>
        <div class="sub">Admin Panel</div>
    </div> -->

    <nav class="sidebar-nav">
        <div class="nav-section-title">Overview</div>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h7v7H3zM13 3h8v5h-8zM13 12h8v9h-8zM3 18h7v3H3z"/></svg>
            Dashboard
        </a>

        <div class="nav-section-title">Manage</div>
        <a href="{{ route('contacts.index') }}" class="nav-item {{ request()->routeIs('contacts.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Contacts
        </a>
        <a href="{{ route('templates.index') }}" class="nav-item {{ request()->routeIs('templates.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Templates
        </a>
        <a href="{{ route('broadcast_lists.index') }}" class="nav-item {{ request()->routeIs('broadcast_lists.*') || request()->routeIs('broadcasts.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
            Broadcast Lists
        </a>
        <a href="{{ route('campaigns.index') }}" class="nav-item {{ request()->routeIs('campaigns.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            Campaigns
        </a>

        <div class="nav-section-title">Meetings</div>
        <a href="{{ route('meetings.index') }}" class="nav-item {{ request()->routeIs('meetings.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.867v6.266a1 1 0 01-1.447.902L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            Meetings
        </a>
        <a href="{{ route('meetings.create') }}" class="nav-item">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Meeting
        </a>

        <div class="nav-section-title">Actions</div>
        <a href="{{ route('contacts.create') }}" class="nav-item">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Contact
        </a>
        <a href="{{ route('broadcast_lists.create') }}" class="nav-item">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            New Broadcast List
        </a>
        <a href="{{ route('templates.sync') }}" class="nav-item">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            Sync Templates
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div class="user-info">
                <div class="name">{{ Auth::user()->name }}</div>
                <div class="email">{{ Auth::user()->email }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn" style="width:100%;cursor:pointer;">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display:inline-block;vertical-align:middle;margin-right:4px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Sign Out
            </button>
        </form>
    </div>
</aside>

{{-- MAIN CONTENT --}}
<div class="main-wrapper">
    <header class="top-bar">
        <div class="flex items-center gap-3">
            <button class="mobile-toggle" onclick="toggleSidebar()" id="mobileToggle">
                <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <span class="top-bar-title">{{ $title ?? 'Dashboard' }}</span>
        </div>
        <div class="top-bar-right">
            @isset($headerActions)
                {{ $headerActions }}
            @endisset
            <span style="font-size:.8rem;color:#64748b;">{{ now()->format('D, M d Y') }}</span>
        </div>
    </header>

    <main class="page-content">
        {{ $slot }}
    </main>
</div>

<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('visible');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('visible');
}
</script>
@stack('scripts')
</body>
</html>
