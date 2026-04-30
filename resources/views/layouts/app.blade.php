<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LetterFlow') — Letter Permission System</title>
    <style>
        /* ── Reset & Base ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 14px; background: #F5F5F3; color: #1A1A17; min-height: 100vh; }
        a { color: inherit; text-decoration: none; }

        /* ── Layout ── */
        .app-shell  { display: flex; min-height: 100vh; }
        .sidebar    { width: 220px; background: #fff; border-right: 1px solid #E8E8E5; display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; z-index: 100; }
        .main       { margin-left: 220px; flex: 1; display: flex; flex-direction: column; }
        .topbar     { background: #fff; border-bottom: 1px solid #E8E8E5; padding: 0 28px; height: 56px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; }
        .page-body  { padding: 28px; flex: 1; }

        /* ── Sidebar ── */
        .sidebar-header { padding: 20px 18px 16px; border-bottom: 1px solid #E8E8E5; }
        .sidebar-logo   { font-weight: 600; font-size: 15px; color: #1A1A17; }
        .sidebar-sub    { font-size: 11px; color: #888780; margin-top: 2px; }
        .sidebar-nav    { padding: 10px 10px; flex: 1; overflow-y: auto; }
        .nav-section    { font-size: 10px; color: #AEADA8; padding: 12px 8px 4px; letter-spacing: .06em; font-weight: 500; }
        .nav-link       { display: flex; align-items: center; gap: 8px; padding: 8px 10px; border-radius: 8px; font-size: 13px; color: #5A5955; margin-bottom: 1px; }
        .nav-link:hover { background: #F5F5F3; color: #1A1A17; }
        .nav-link.active{ background: #EEF4FF; color: #1D4ED8; font-weight: 500; }
        .sidebar-foot   { padding: 12px; border-top: 1px solid #E8E8E5; }
        .user-chip      { display: flex; align-items: center; gap: 8px; padding: 8px; border-radius: 8px; }
        .avatar         { width: 32px; height: 32px; border-radius: 50%; background: #EEF4FF; color: #1D4ED8; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600; flex-shrink: 0; }
        .user-name      { font-size: 13px; font-weight: 500; line-height: 1.2; }
        .user-role      { font-size: 11px; color: #888780; }

        /* ── Topbar ── */
        .page-title     { font-size: 16px; font-weight: 600; }
        .topbar-right   { display: flex; align-items: center; gap: 12px; }
        .notif-btn      { position: relative; padding: 6px; border-radius: 8px; cursor: pointer; color: #5A5955; }
        .notif-btn:hover{ background: #F5F5F3; }
        .notif-badge    { position: absolute; top: 2px; right: 2px; width: 8px; height: 8px; background: #E24B4A; border-radius: 50%; border: 1.5px solid #fff; }
        .logout-btn     { font-size: 13px; color: #888780; padding: 6px 12px; border-radius: 8px; border: 1px solid #E8E8E5; background: #fff; cursor: pointer; }
        .logout-btn:hover{ background: #F5F5F3; }

        /* ── Cards ── */
        .card           { background: #fff; border: 1px solid #E8E8E5; border-radius: 12px; padding: 20px; margin-bottom: 16px; }
        .card-title     { font-size: 14px; font-weight: 600; margin-bottom: 14px; }

        /* ── Stat grid ── */
        .stat-grid      { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; margin-bottom: 24px; }
        .stat-card      { background: #fff; border: 1px solid #E8E8E5; border-radius: 12px; padding: 16px; }
        .stat-label     { font-size: 11px; color: #888780; margin-bottom: 6px; font-weight: 500; }
        .stat-val       { font-size: 28px; font-weight: 600; line-height: 1; }
        .c-warn         { color: #D97706; }
        .c-succ         { color: #059669; }
        .c-info         { color: #2563EB; }
        .c-danger       { color: #DC2626; }
        .c-muted        { color: #888780; }

        /* ── Table ── */
        .tbl-wrap       { background: #fff; border: 1px solid #E8E8E5; border-radius: 12px; overflow: hidden; margin-bottom: 16px; }
        table           { width: 100%; border-collapse: collapse; }
        th              { padding: 10px 14px; font-size: 11px; color: #888780; text-align: left; border-bottom: 1px solid #E8E8E5; background: #FAFAF8; font-weight: 500; white-space: nowrap; }
        td              { padding: 11px 14px; font-size: 13px; border-bottom: 1px solid #F0F0EE; }
        tr:last-child td{ border-bottom: none; }
        tr.hover-row:hover td { background: #FAFAF8; cursor: pointer; }

        /* ── Badges ── */
        .badge          { display: inline-flex; align-items: center; padding: 2px 9px; border-radius: 20px; font-size: 11px; font-weight: 500; white-space: nowrap; }
        .b-pending      { background: #FEF3C7; color: #92400E; }
        .b-under_review { background: #DBEAFE; color: #1E40AF; }
        .b-approved     { background: #D1FAE5; color: #065F46; }
        .b-declined     { background: #FEE2E2; color: #991B1B; }
        .b-completed    { background: #F3F4F6; color: #374151; }
        .b-high         { background: #FEE2E2; color: #991B1B; }
        .b-normal       { background: #DBEAFE; color: #1E40AF; }
        .b-low          { background: #F3F4F6; color: #374151; }
        .b-admin        { background: #EDE9FE; color: #5B21B6; }
        .b-secretary    { background: #F3F4F6; color: #374151; }
        .b-active       { background: #D1FAE5; color: #065F46; }
        .b-inactive     { background: #FEE2E2; color: #991B1B; }

        /* ── Buttons ── */
        .btn            { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; cursor: pointer; border: 1px solid #E8E8E5; background: #fff; color: #1A1A17; transition: background .15s; }
        .btn:hover      { background: #F5F5F3; }
        .btn-primary    { background: #1D4ED8; border-color: #1D4ED8; color: #fff; }
        .btn-primary:hover { background: #1E40AF; }
        .btn-success    { background: #059669; border-color: #059669; color: #fff; }
        .btn-success:hover { background: #047857; }
        .btn-danger     { background: #DC2626; border-color: #DC2626; color: #fff; }
        .btn-danger:hover { background: #B91C1C; }
        .btn-sm         { padding: 5px 12px; font-size: 12px; }
        .btn-xs         { padding: 3px 8px; font-size: 11px; }

        /* ── Forms ── */
        .form-group     { margin-bottom: 16px; }
        .form-label     { display: block; font-size: 12px; font-weight: 500; color: #5A5955; margin-bottom: 5px; }
        .form-control   { width: 100%; padding: 9px 12px; border: 1px solid #D1D0CC; border-radius: 8px; font-size: 13px; background: #fff; color: #1A1A17; transition: border-color .15s; }
        .form-control:focus { outline: none; border-color: #1D4ED8; box-shadow: 0 0 0 3px rgba(29,78,216,.1); }
        textarea.form-control { resize: vertical; min-height: 80px; }
        .form-row       { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        /* ── Upload ── */
        .upload-zone    { border: 1.5px dashed #D1D0CC; border-radius: 10px; padding: 30px; text-align: center; cursor: pointer; color: #888780; transition: border-color .15s, background .15s; position: relative; }
        .upload-zone:hover, .upload-zone.drag { border-color: #1D4ED8; background: #F0F4FF; }
        .upload-zone input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
        .upload-icon    { font-size: 28px; margin-bottom: 8px; }
        .upload-hint    { font-size: 12px; margin-top: 6px; color: #AEADA8; }
        .pdf-preview    { display: flex; align-items: center; gap: 12px; padding: 12px; background: #FAFAF8; border: 1px solid #E8E8E5; border-radius: 10px; }
        .pdf-thumb      { width: 36px; height: 44px; background: #FEE2E2; border-radius: 5px; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #DC2626; font-weight: 700; flex-shrink: 0; }

        /* ── Timeline ── */
        .timeline       { padding: 4px 0; }
        .tl-item        { display: flex; gap: 12px; margin-bottom: 14px; }
        .tl-track       { display: flex; flex-direction: column; align-items: center; }
        .tl-dot         { width: 12px; height: 12px; border-radius: 50%; flex-shrink: 0; }
        .tl-line        { width: 2px; flex: 1; background: #E8E8E5; min-height: 16px; margin-top: 4px; }
        .tl-body        { flex: 1; padding-bottom: 4px; }
        .tl-heading     { font-size: 13px; font-weight: 600; }
        .tl-note        { font-size: 12px; color: #5A5955; margin-top: 3px; background: #FAFAF8; padding: 6px 10px; border-radius: 6px; border-left: 3px solid #E8E8E5; }
        .tl-time        { font-size: 11px; color: #AEADA8; margin-top: 4px; }
        .dot-pending    { background: #D97706; }
        .dot-under_review { background: #2563EB; }
        .dot-approved   { background: #059669; }
        .dot-declined   { background: #DC2626; }
        .dot-completed  { background: #6B7280; }

        /* ── Alerts ── */
        .alert          { padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .alert-success  { background: #D1FAE5; color: #065F46; border: 1px solid #A7F3D0; }
        .alert-error    { background: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; }
        .alert-info     { background: #DBEAFE; color: #1E40AF; border: 1px solid #BFDBFE; }

        /* ── Filters bar ── */
        .filter-bar     { display: flex; gap: 10px; margin-bottom: 16px; align-items: center; flex-wrap: wrap; }
        .filter-bar .form-control { width: auto; flex: 1; min-width: 160px; }

        /* ── Detail rows ── */
        .detail-grid    { display: grid; grid-template-columns: 130px 1fr; gap: 8px 12px; font-size: 13px; }
        .detail-key     { color: #888780; font-weight: 500; padding-top: 1px; }
        .detail-val     { color: #1A1A17; font-weight: 500; }

        /* ── Notifications ── */
        .notif-row      { display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid #F0F0EE; align-items: flex-start; }
        .notif-row:last-child { border-bottom: none; }
        .notif-indicator{ width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; margin-top: 5px; }
        .ni-unread      { background: #2563EB; }
        .ni-read        { background: #D1D0CC; }
        .empty-state    { padding: 48px; text-align: center; color: #AEADA8; }

        /* ── Progress update box ── */
        .progress-box   { background: #FAFAF8; border: 1px solid #E8E8E5; border-radius: 10px; padding: 16px; margin-bottom: 16px; }
        .progress-box .card-title { margin-bottom: 12px; }
    </style>
</head>
<body>
<div class="app-shell">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">LetterFlow</div>
            <div class="sidebar-sub">{{ auth()->user()->role === 'admin' ? 'Admin panel' : 'Secretary portal' }}</div>
        </div>
        <nav class="sidebar-nav">
            @if(auth()->user()->isAdmin())
                <div class="nav-section">MAIN</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.letters.index') }}" class="nav-link {{ request()->routeIs('admin.letters.*') ? 'active' : '' }}">
                    View Permissions
                </a>
                <div class="nav-section">ADMIN</div>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    Manage Users
                </a>
            @else
                <div class="nav-section">MAIN</div>
                <a href="{{ route('secretary.dashboard') }}" class="nav-link {{ request()->routeIs('secretary.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('secretary.letters.create') }}" class="nav-link {{ request()->routeIs('secretary.letters.create') ? 'active' : '' }}">
                    Request Permission
                </a>
                <div class="nav-section">ACCOUNT</div>
                <a href="{{ route('secretary.notifications') }}" class="nav-link {{ request()->routeIs('secretary.notifications') ? 'active' : '' }}">
                    Notifications
                    @if(auth()->user()->unreadNotifications->count())
                        <span class="badge b-declined" style="margin-left:auto;padding:1px 6px;">{{ auth()->user()->unreadNotifications->count() }}</span>
                    @endif
                </a>
            @endif
        </nav>
        <div class="sidebar-foot">
            <div class="user-chip">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <div>
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <div class="main">
        <header class="topbar">
            <div class="page-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-right">
                <form method="POST" action="{{ route('logout') }}" style="margin:0">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </header>
        <div class="page-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
