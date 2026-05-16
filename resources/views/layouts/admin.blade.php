<!DOCTYPE html>
<html lang="vi" class="h-full">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Lycoria</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ══════════════════════════════════════════
           Lycoria Admin — Design System
           Aesthetic: Industrial Monochrome
           Refined dark, no chrome, pure function
        ══════════════════════════════════════════ */

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-w:     240px;
            --topbar-h:      56px;

            /* Surface */
            --bg:            #080809;
            --surface-1:     #0f0f11;
            --surface-2:     #141416;
            --surface-3:     #1a1a1d;

            /* Border */
            --line:          rgba(255,255,255,.07);
            --line-strong:   rgba(255,255,255,.13);

            /* Text */
            --text-1:        rgba(255,255,255,.92);
            --text-2:        rgba(255,255,255,.50);
            --text-3:        rgba(255,255,255,.28);

            /* Accent — steel blue, not gold */
            --accent:        #c8d4e8;
            --accent-dim:    rgba(200,212,232,.10);
            --accent-glow:   rgba(200,212,232,.18);

            /* Status */
            --green:         #4ade80;
            --amber:         #fbbf24;
            --red:           #f87171;
            --blue:          #60a5fa;

            /* Radius */
            --r-sm:          8px;
            --r-md:          12px;
            --r-lg:          16px;
        }

        html, body { height: 100%; }

        body {
            background: var(--bg);
            color: var(--text-1);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            display: flex;
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 3px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--line-strong); border-radius: 2px; }

        /* ══════════════════════════════════════════
           SIDEBAR
        ══════════════════════════════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--surface-1);
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            overflow: hidden;
        }

        /* Logo area */
        .sidebar-logo {
            height: var(--topbar-h);
            display: flex;
            align-items: center;
            padding: 0 20px;
            border-bottom: 1px solid var(--line);
            flex-shrink: 0;
            gap: 10px;
            text-decoration: none;
        }
        .sidebar-logo-mark {
            width: 28px; height: 28px;
            background: var(--text-1);
            border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-logo-mark svg { color: var(--bg); }
        .sidebar-logo-text {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-1);
            letter-spacing: .01em;
        }
        .sidebar-logo-badge {
            margin-left: auto;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--text-3);
            font-family: 'DM Mono', monospace;
        }

        /* Nav body */
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 12px 10px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        /* Section label */
        .nav-section-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .10em;
            text-transform: uppercase;
            color: var(--text-3);
            padding: 12px 10px 6px;
            font-family: 'DM Mono', monospace;
        }
        .nav-section-label:first-child { padding-top: 4px; }

        /* Nav item */
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: var(--r-sm);
            text-decoration: none;
            color: var(--text-2);
            font-size: 13.5px;
            font-weight: 450;
            transition: color .15s, background .15s;
            position: relative;
            cursor: pointer;
            white-space: nowrap;
            overflow: hidden;
        }
        .nav-item:hover {
            color: var(--text-1);
            background: var(--surface-3);
        }
        .nav-item.active {
            color: var(--text-1);
            background: var(--surface-3);
            font-weight: 500;
        }
        /* Active indicator — vertical bar kẻ bên trái */
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 6px; bottom: 6px;
            width: 2px;
            background: var(--accent);
            border-radius: 0 2px 2px 0;
        }
        .nav-item-icon {
            width: 16px; height: 16px;
            flex-shrink: 0;
            opacity: .55;
            transition: opacity .15s;
        }
        .nav-item:hover .nav-item-icon,
        .nav-item.active .nav-item-icon { opacity: 1; }

        /* Badge số lượng */
        .nav-badge {
            margin-left: auto;
            font-size: 10px;
            font-weight: 600;
            font-family: 'DM Mono', monospace;
            color: var(--text-3);
            background: var(--surface-3);
            border: 1px solid var(--line);
            padding: 1px 6px;
            border-radius: 4px;
            line-height: 1.5;
        }

        /* Divider */
        .nav-divider {
            height: 1px;
            background: var(--line);
            margin: 8px 10px;
        }

        /* ── Sidebar footer: user info ── */
        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid var(--line);
            flex-shrink: 0;
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: var(--r-sm);
            transition: background .15s;
            cursor: default;
        }
        .sidebar-user:hover { background: var(--surface-3); }
        .sidebar-avatar {
            width: 30px; height: 30px;
            border-radius: 8px;
            background: var(--surface-3);
            border: 1px solid var(--line-strong);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700;
            color: var(--text-1);
            flex-shrink: 0;
            font-family: 'DM Mono', monospace;
        }
        .sidebar-user-info { min-width: 0; flex: 1; }
        .sidebar-user-name {
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-1);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-user-role {
            font-size: 10.5px;
            color: var(--text-3);
            font-family: 'DM Mono', monospace;
            text-transform: uppercase;
            letter-spacing: .06em;
        }
        .sidebar-logout {
            width: 28px; height: 28px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 7px;
            color: var(--text-3);
            text-decoration: none;
            transition: color .15s, background .15s;
            flex-shrink: 0;
        }
        .sidebar-logout:hover { color: var(--red); background: rgba(248,113,113,.08); }

        /* ══════════════════════════════════════════
           MAIN CONTENT
        ══════════════════════════════════════════ */
        .admin-main {
            margin-left: var(--sidebar-w);
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Topbar */
        .topbar {
            height: var(--topbar-h);
            background: var(--surface-1);
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            padding: 0 28px;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .topbar-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--text-3);
        }
        .topbar-breadcrumb-sep {
            width: 3px; height: 3px;
            border-radius: 50%;
            background: var(--line-strong);
        }
        .topbar-breadcrumb-current {
            color: var(--text-1);
            font-weight: 500;
        }
        .topbar-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .topbar-btn {
            height: 30px;
            padding: 0 12px;
            border-radius: var(--r-sm);
            background: transparent;
            border: 1px solid var(--line);
            color: var(--text-2);
            font-size: 12px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            cursor: pointer;
            display: flex; align-items: center; gap: 6px;
            text-decoration: none;
            transition: all .15s;
            white-space: nowrap;
        }
        .topbar-btn:hover {
            border-color: var(--line-strong);
            color: var(--text-1);
            background: var(--surface-3);
        }
        .topbar-btn-primary {
            background: var(--text-1);
            border-color: var(--text-1);
            color: var(--bg);
        }
        .topbar-btn-primary:hover {
            background: var(--accent);
            border-color: var(--accent);
            color: var(--bg);
        }

        /* Page content */
        .page-content {
            flex: 1;
            padding: 28px;
            background: var(--bg);
        }

        /* ══════════════════════════════════════════
           COMPONENTS — dùng chung trong trang admin
        ══════════════════════════════════════════ */

        /* Stat card */
        .stat-card {
            background: var(--surface-1);
            border: 1px solid var(--line);
            border-radius: var(--r-lg);
            padding: 22px 24px;
            transition: border-color .2s;
        }
        .stat-card:hover { border-color: var(--line-strong); }
        .stat-label {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--text-3);
            font-family: 'DM Mono', monospace;
            margin-bottom: 10px;
        }
        .stat-value {
            font-size: 26px;
            font-weight: 300;
            color: var(--text-1);
            letter-spacing: -.02em;
            line-height: 1;
            font-family: 'DM Sans', sans-serif;
        }
        .stat-sub {
            font-size: 11.5px;
            color: var(--text-3);
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .stat-trend-up   { color: var(--green); }
        .stat-trend-down { color: var(--red); }

        /* Data table */
        .data-table-wrap {
            background: var(--surface-1);
            border: 1px solid var(--line);
            border-radius: var(--r-lg);
            overflow: hidden;
        }
        .data-table-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .data-table-title {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-1);
        }
        .data-table-count {
            font-size: 11px;
            font-family: 'DM Mono', monospace;
            color: var(--text-3);
            background: var(--surface-3);
            border: 1px solid var(--line);
            padding: 2px 7px;
            border-radius: 4px;
        }
        table.admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        .admin-table th {
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--text-3);
            font-family: 'DM Mono', monospace;
            padding: 10px 20px;
            text-align: left;
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }
        .admin-table td {
            padding: 13px 20px;
            font-size: 13.5px;
            color: var(--text-2);
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
        }
        .admin-table tr:last-child td { border-bottom: none; }
        .admin-table tr:hover td { background: var(--surface-2); color: var(--text-1); }

        /* Status badge */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 2px 8px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 600;
            font-family: 'DM Mono', monospace;
            letter-spacing: .03em;
        }
        .badge::before {
            content: '';
            width: 5px; height: 5px;
            border-radius: 50%;
            background: currentColor;
            opacity: .8;
        }
        .badge-success {
            background: rgba(74,222,128,.10);
            border: 1px solid rgba(74,222,128,.20);
            color: var(--green);
        }
        .badge-warning {
            background: rgba(251,191,36,.10);
            border: 1px solid rgba(251,191,36,.20);
            color: var(--amber);
        }
        .badge-error {
            background: rgba(248,113,113,.10);
            border: 1px solid rgba(248,113,113,.20);
            color: var(--red);
        }
        .badge-info {
            background: rgba(96,165,250,.10);
            border: 1px solid rgba(96,165,250,.20);
            color: var(--blue);
        }
        .badge-neutral {
            background: var(--surface-3);
            border: 1px solid var(--line);
            color: var(--text-3);
        }

        /* Card section header */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .section-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-1);
        }
        .section-sub {
            font-size: 12px;
            color: var(--text-3);
            margin-top: 2px;
        }

        /* ══════════════════════════════════════════
           FORM ELEMENTS
        ══════════════════════════════════════════ */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="date"],
        input[type="time"],
        input[type="url"],
        textarea,
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--line);
            border-radius: var(--r-sm);
            background: var(--surface-2);
            color: var(--text-1);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            line-height: 1.5;
            transition: all .15s;
        }

        input[type="text"]::placeholder,
        input[type="email"]::placeholder,
        input[type="password"]::placeholder,
        input[type="number"]::placeholder,
        input[type="date"]::placeholder,
        input[type="time"]::placeholder,
        input[type="url"]::placeholder,
        textarea::placeholder {
            color: var(--text-3);
        }

        input[type="text"]:hover,
        input[type="email"]:hover,
        input[type="password"]:hover,
        input[type="number"]:hover,
        input[type="date"]:hover,
        input[type="time"]:hover,
        input[type="url"]:hover,
        textarea:hover,
        select:hover {
            border-color: var(--line-strong);
            background: var(--surface-3);
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        input[type="time"]:focus,
        input[type="url"]:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--accent);
            background: var(--surface-2);
            box-shadow: 0 0 0 3px rgba(200,212,232,.1);
        }

        input[type="text"]:disabled,
        input[type="email"]:disabled,
        input[type="password"]:disabled,
        input[type="number"]:disabled,
        input[type="date"]:disabled,
        input[type="time"]:disabled,
        input[type="url"]:disabled,
        textarea:disabled,
        select:disabled {
            background: var(--surface-3);
            color: var(--text-3);
            border-color: var(--line);
            cursor: not-allowed;
            opacity: .6;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        select {
            appearance: none;
            cursor: pointer;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='rgba(255,255,255,.5)' stroke-width='2'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 20px;
            padding-right: 32px;
        }

        /* Grid utility */
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .mb-6    { margin-bottom: 24px; }
        .mb-4    { margin-bottom: 16px; }

        [x-cloak] { display: none !important; }
    </style>

    @stack('styles')
</head>
<body>

    @php
        $user     = Auth::user();
        $roleId   = $user->role_id;
        $isOwner  = $user->isOwner();
        $isManager= $user->isManager();
        $isStaff  = $user->isStaff();
        $roleName = match($roleId) {
            1 => 'Owner', 2 => 'Manager', 3 => 'Staff', default => 'Staff',
        };

        // Route hiện tại để đánh dấu active
        $currentRoute = request()->route()?->getName() ?? '';

        // Helper: trả về 'active' nếu route name khớp prefix
        $isActive = fn(string $prefix) =>
            str_starts_with($currentRoute, $prefix) ? 'active' : '';
    @endphp

    @include('partials.admin.sidebar')

    {{-- ══════════════════════════════════════════
         MAIN
    ══════════════════════════════════════════ --}}
    <div class="admin-main">

        {{-- Topbar --}}
        <header class="topbar">
            {{-- Breadcrumb dynamic --}}
            <nav class="topbar-breadcrumb">
                <span>{{ $roleName }}</span>
                <span class="topbar-breadcrumb-sep"></span>
                <span class="topbar-breadcrumb-current">
                    @yield('breadcrumb', 'Dashboard')
                </span>
            </nav>

            <div class="topbar-right">
                @yield('topbar-actions')

                {{-- Back to site --}}
                <a href="{{ route('home') }}" class="topbar-btn">
                    <svg width="12" height="12" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    </svg>
                    Về trang chủ
                </a>
            </div>
        </header>

        {{-- Page content --}}
        <main class="page-content">
            @yield('content')
        </main>

    </div>

    @stack('scripts')
</body>
</html>