<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — {{ config('app.name', 'GymPulse') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --sage: #4a6741;
            --sage-light: #5a7a5a;
            --sage-bg: #f0f3ef;
            --cream: #fafaf7;
            --border: #e5e5e0;
            --text-primary: #1a1a18;
            --text-secondary: #6b6b67;
            --text-muted: #9b9b97;
        }
        body { background: #f4f4f0; font-family: 'Inter', sans-serif; color: var(--text-primary); }
        .sidebar { width: 240px; background: #fff; border-right: 1px solid var(--border); min-height: 100vh; }
        .sidebar-logo { padding: 20px 24px; border-bottom: 1px solid var(--border); }
        .logo-mark { width: 32px; height: 32px; background: var(--sage); border-radius: 7px; display:inline-flex; align-items:center; justify-content:center; color:#fff; font-size:12px; font-weight:700; }
        .logo-name { font-size:15px; font-weight:600; color: var(--text-primary); }
        .nav-section-label { font-size: 10px; font-weight: 600; letter-spacing: 0.1em; color: var(--text-muted); text-transform: uppercase; padding: 20px 24px 6px; }
        .nav-item { display:flex; align-items:center; gap:10px; padding:9px 20px; font-size:13.5px; font-weight:500; color:var(--text-secondary); border-radius:8px; margin:2px 8px; text-decoration:none; transition: all 0.15s; }
        .nav-item:hover { background:#f5f5f1; color:var(--text-primary); }
        .nav-item.active { background: var(--sage-bg); color: var(--sage); }
        .nav-item svg, .nav-item i { width:16px; text-align:center; font-size:14px; }
        .topbar { background:#fff; border-bottom:1px solid var(--border); height:56px; display:flex; align-items:center; padding:0 28px; gap:16px; }
        .breadcrumb { font-size:13px; color:var(--text-muted); display:flex; align-items:center; gap:8px; }
        .breadcrumb span { color:var(--text-primary); font-weight:500; }
        .search-box { background:#f5f5f1; border:1px solid transparent; border-radius:8px; padding:7px 14px; font-size:13px; color:var(--text-primary); width:220px; outline:none; }
        .search-box:focus { border-color: var(--border); background:#fff; }
        .btn-primary { background:var(--sage); color:#fff; border:none; border-radius:8px; padding:8px 16px; font-size:13px; font-weight:500; cursor:pointer; display:inline-flex; align-items:center; gap:6px; text-decoration:none; transition:background 0.15s; }
        .btn-primary:hover { background:var(--sage-light); }
        .btn-ghost { background:transparent; color:var(--text-secondary); border:1px solid var(--border); border-radius:8px; padding:7px 14px; font-size:13px; font-weight:500; cursor:pointer; display:inline-flex; align-items:center; gap:6px; text-decoration:none; transition:all 0.15s; }
        .btn-ghost:hover { background:#f5f5f1; color:var(--text-primary); }
        .card { background:#fff; border:1px solid var(--border); border-radius:12px; }
        .badge-category { display:inline-flex; align-items:center; padding:3px 10px; border-radius:6px; font-size:11.5px; font-weight:500; background:#f0f3ef; color:var(--sage); }
        .badge-status-published { display:inline-flex; align-items:center; gap:5px; font-size:12px; font-weight:500; color:#3d7a4a; }
        .badge-status-draft { display:inline-flex; align-items:center; gap:5px; font-size:12px; font-weight:500; color:var(--text-muted); }
        .badge-status-review { display:inline-flex; align-items:center; gap:5px; font-size:12px; font-weight:500; color:#b08a2a; }
        .user-avatar { width:32px; height:32px; background:var(--sage); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; color:#fff; font-size:12px; font-weight:600; }
        .notification-btn { width:34px; height:34px; border-radius:8px; border:1px solid var(--border); display:inline-flex; align-items:center; justify-content:center; color:var(--text-secondary); background:#fff; position:relative; cursor:pointer; }
        .notification-dot { width:7px; height:7px; background:#e05252; border-radius:50%; position:absolute; top:6px; right:6px; }
        .site-link { display:inline-flex; align-items:center; gap:6px; font-size:13px; color:var(--text-secondary); text-decoration:none; }
        .site-link:hover { color:var(--text-primary); }
    </style>
</head>
<body>
<div style="display:flex; min-height:100vh;">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo" style="display:flex; align-items:center; gap:10px;">
            <div class="logo-mark">GP</div>
            <span class="logo-name">GymPulse</span>
        </div>

        <div class="nav-section-label">Platform</div>
        <nav style="padding:0 0 8px;">
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                Overview
            </a>
            <a href="{{ route('admin.articles.index') }}" class="nav-item {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Articles
            </a>
            <a href="{{ route('admin.categories.index') }}" class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                Categories
            </a>
        </nav>

        <div class="nav-section-label">Account</div>
        <nav>
            <a href="#" class="nav-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Profile
            </a>
            <a href="#" class="nav-item">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93L17.66 6.34A8 8 0 0 1 20 12a8 8 0 0 1-2.34 5.66l1.41 1.41A10 10 0 0 0 22 12a10 10 0 0 0-2.93-7.07z"/><path d="M4.93 4.93A10 10 0 0 0 2 12a10 10 0 0 0 2.93 7.07l1.41-1.41A8 8 0 0 1 4 12a8 8 0 0 1 2.34-5.66L4.93 4.93z"/></svg>
                Settings
            </a>
        </nav>

        <!-- User bottom -->
        <div style="position:absolute; bottom:0; width:240px; border-top:1px solid var(--border); padding:16px 24px; background:#fff;">
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
                <div class="user-avatar">{{ substr(Auth::user()->name, 0, 2) }}</div>
                <div>
                    <div style="font-size:13px; font-weight:600; color:var(--text-primary);">{{ Auth::user()->name }}</div>
                    <div style="font-size:11px; color:var(--text-muted);">Editor in Chief</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="display:flex; align-items:center; gap:8px; font-size:12.5px; color:var(--text-muted); background:none; border:none; cursor:pointer; padding:0;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Sign out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <div style="flex:1; display:flex; flex-direction:column; min-height:100vh;">
        <!-- Topbar -->
        <header class="topbar">
            <div class="breadcrumb" style="flex:1;">
                <a href="{{ route('admin.dashboard') }}" style="color:var(--text-muted); text-decoration:none;">Admin</a>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                <span>@yield('title', 'Overview')</span>
            </div>
            <input type="text" class="search-box" placeholder="Search...">
            <a href="{{ route('home') }}" class="site-link">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                Site
            </a>
            <div class="notification-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span class="notification-dot"></span>
            </div>
            @yield('topbar-action')
        </header>

        <!-- Content -->
        <main style="flex:1; padding:28px 28px; overflow:auto;">
            @if (session('success'))
                <div style="margin-bottom:16px; padding:12px 16px; background:#f0f7f2; border:1px solid #b8dfc4; color:#2d6a3f; border-radius:8px; font-size:13px;">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div style="margin-bottom:16px; padding:12px 16px; background:#fdf2f2; border:1px solid #f5c0c0; color:#8b2c2c; border-radius:8px; font-size:13px;">
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
