<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Admin Panel') | Ryze Marketing</title>
    <link rel="icon" type="image/png" href="/uploads/ryze-logo.png?v=ryze" />
    <link rel="shortcut icon" type="image/png" href="/uploads/ryze-logo.png?v=ryze" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        :root {
            --ryze-yellow: #ffc400;
            --ryze-yellow-dark: #e6b000;
            --ryze-dark: #0f172a;
            --ryze-slate: #1e293b;
            --ryze-bg: #f8fafc;
            --ryze-border: #e2e8f0;
            --ryze-text: #0f172a;
            --ryze-muted: #64748b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--ryze-bg);
            color: var(--ryze-text);
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            background: var(--ryze-dark);
            color: #fff;
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 40;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
            text-decoration: none;
            color: #fff;
        }
        .sidebar-brand img {
            height: 44px;
            width: auto;
            object-fit: contain;
            background: #fff;
            border-radius: 10px;
            padding: 4px 8px;
        }
        .sidebar-brand span {
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.02em;
        }
        .sidebar-brand small {
            display: block;
            font-size: 11px;
            color: var(--ryze-yellow);
            font-weight: 600;
        }
        .nav-menu { display: flex; flex-direction: column; gap: 6px; flex: 1; }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 10px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .nav-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .nav-link.active {
            background: var(--ryze-yellow);
            color: var(--ryze-dark);
            font-weight: 700;
        }
        .sidebar-footer {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 16px;
        }
        .btn-logout {
            width: 100%;
            background: rgba(239,68,68,0.14);
            color: #fca5a5;
            border: 1px solid rgba(239,68,68,0.28);
            padding: 10px 14px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-logout:hover { background: #ef4444; color: #fff; }
        .main-wrap {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid var(--ryze-border);
            padding: 18px 34px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 20;
        }
        .topbar h1 { font-size: 20px; font-weight: 800; letter-spacing: -0.01em; }
        .topbar-user {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #f8fafc;
            border: 1px solid var(--ryze-border);
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 13px;
            color: var(--ryze-slate);
            font-weight: 600;
        }
        .topbar-dot { width: 8px; height: 8px; border-radius: 50%; background: #22c55e; }
        .content { padding: 28px 34px 40px; width: 100%; }
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-primary { background: var(--ryze-yellow); color: var(--ryze-dark); }
        .btn-primary:hover { background: var(--ryze-yellow-dark); }
        .btn-dark { background: var(--ryze-dark); color: #fff; }
        .btn-dark:hover { background: var(--ryze-slate); }
        .btn-outline { background: #fff; color: var(--ryze-text); border: 1px solid var(--ryze-border); }
        .btn-outline:hover { background: #f1f5f9; }
        .btn-danger { background: #fee2e2; color: #b91c1c; }
        .btn-danger:hover { background: #ef4444; color: #fff; }
        .btn-sm { padding: 7px 12px; font-size: 12.5px; border-radius: 8px; }
        .card {
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.035);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(255, 196, 0, 0.16);
            color: #b45309;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }
        .stat-label { font-size: 13px; color: var(--ryze-muted); font-weight: 600; }
        .stat-value { font-size: 32px; font-weight: 800; margin-top: 4px; color: var(--ryze-dark); line-height: 1.1; }
        .badge {
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 13px 14px; border-bottom: 1px solid var(--ryze-border); vertical-align: middle; }
        th { font-size: 12px; text-transform: uppercase; letter-spacing: 0.04em; color: var(--ryze-muted); font-weight: 700; background: #f8fafc; }
        .thumb { width: 68px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid var(--ryze-border); }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-gray { background: #f1f5f9; color: #475569; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
        .form-group.full { grid-column: 1 / -1; }
        label { font-size: 13.5px; font-weight: 600; color: var(--ryze-slate); }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], input[type="file"], select, textarea {
            width: 100%;
            padding: 10px 13px;
            border: 1.5px solid var(--ryze-border);
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            background: #fff;
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--ryze-yellow); }
        .checkbox-row { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; }
        .checkbox-row input { width: 17px; height: 17px; accent-color: var(--ryze-dark); }
        .actions-row { display: flex; gap: 8px; align-items: center; }
        .page-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; flex-wrap: wrap; gap: 12px; }
        @media (max-width: 1100px) {
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 900px) {
            .sidebar { position: static; width: 100%; height: auto; }
            body { flex-direction: column; }
            .main-wrap { margin-left: 0; }
            .form-grid { grid-template-columns: 1fr; }
            .content { padding: 20px 16px; }
        }
        @media (max-width: 560px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <img src="/uploads/ryze-logo.png?v=ryze" alt="Ryze Marketing" />
            <div>
                <span>Ryze Admin</span>
                <small>Content Manager</small>
            </div>
        </a>
        <nav class="nav-menu">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.portfolios.index') }}" class="nav-link {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                Portfolio Images
            </a>
            <a href="{{ route('admin.solutions.index') }}" class="nav-link {{ request()->routeIs('admin.solutions.*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                Our Solutions
            </a>
            <a href="{{ route('admin.blogs.index') }}" class="nav-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
                Blog Posts
            </a>
            <a href="{{ route('blog.index') }}" target="_blank" class="nav-link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/></svg>
                View Blog Page
            </a>
        </nav>
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </aside>

    <div class="main-wrap">
        <header class="topbar">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <div class="topbar-user"><span class="topbar-dot"></span> {{ auth()->user()->name ?? 'Admin' }}</div>
        </header>

        <main class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="padding-left: 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
