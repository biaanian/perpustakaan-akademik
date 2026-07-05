<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan Akademik')</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fonts/fonts.css') }}">
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">

    <script>
        (function () {
            const saved = localStorage.getItem('perpus-theme');
            if (saved === 'dark') document.documentElement.classList.add('dark');
        })();
    </script>

    <style>
        :root {
            --navy-950: #081536;
            --navy-900: #0b1f4d;
            --navy-800: #163a72;
            --blue-700: #163a72;
            --blue-600: #1e4f9a;
            --blue-500: #254e91;
            --blue-100: #edf4ff;
            --blue-50:  #f5f8fd;
            --gold-600: #a97f2a;
            --gold-500: #c6983a;
            --gold-400: #dab55c;
            --gold-100: #f6ecd6;
            --slate-800:#1e293b;
            --slate-500:#64748b;
            --slate-400:#94a3b8;
            --slate-200:#d8e4f3;
            --green-500:#10b981; --green-100:#d1fae5;
            --amber-500:#d97706; --amber-100:#fef3c7;
            --red-500:#ef4444;   --red-100:#fee2e2;
            --purple-500:#8b5cf6; --purple-100:#ede9fe;
            --sidebar-w: 252px;
            --gap: 18px;

            --page-bg: #eef1f7;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #eef1f6;
            --skeleton-base: #eef1f6;
            --skeleton-shine: #f8fafc;
        }

        html.dark {
            --page-bg: #0d1424;
            --card-bg: #16213a;
            --text-main: #e6ebf5;
            --text-muted: #93a0bd;
            --border-color: #263352;
            --blue-50: #16213a;
            --blue-100: #1c2a4a;
            --skeleton-base: #1c2a4a;
            --skeleton-shine: #223257;
        }

        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        h1, h2, h3, h4, h5, h6, .brand-font { font-family: 'Poppins', sans-serif; }
        html, body { background-color: var(--page-bg); color: var(--text-main); transition: background-color .2s ease, color .2s ease; }

        /* Scrollbar */
        * { scrollbar-width: thin; scrollbar-color: var(--slate-200) transparent; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--slate-200); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--slate-400); }
        html.dark ::-webkit-scrollbar-thumb { background: #33415c; }
        html.dark * { scrollbar-color: #33415c transparent; }

        /* ===== Sidebar ===== */
        .sidebar {
            position: fixed; top: var(--gap); left: var(--gap); bottom: var(--gap);
            width: var(--sidebar-w);
            background: linear-gradient(165deg, var(--navy-900), var(--navy-950));
            border-radius: 24px;
            overflow: hidden;
            z-index: 100;
            box-shadow: 0 20px 40px -15px rgba(11,18,32,.4);
            display: flex; flex-direction: column;
        }
        .sidebar-brand { display: flex; align-items: center; gap: 12px; padding: 22px 20px 16px; }
        .sidebar-brand .logo-badge { width: 42px; height: 42px; flex-shrink: 0; }
        .sidebar-brand .logo-badge img { width: 100%; height: 100%; object-fit: contain; }
        .sidebar-brand strong { font-family:'Poppins',sans-serif; font-weight:600; font-size:14.5px; color:#fff; display:block; line-height:1.3; }
        .sidebar-brand small { color: var(--gold-400); font-size: 10.5px; font-weight: 600; letter-spacing: .8px; }

        .sidebar-divider { height: 1px; margin: 2px 20px 10px; background: rgba(255,255,255,.08); }

        .sidebar-nav { padding: 4px 12px; flex: 1; overflow-y: auto; }
        .sidebar-nav::-webkit-scrollbar { width: 5px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 10px; }
        .sidebar-nav::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,.28); }
        .sidebar-nav { scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.15) transparent; }
        .sidebar-nav .nav-label { font-size: 10px; font-weight: 600; letter-spacing: .9px; color: #5c6a8a; text-transform: uppercase; padding: 10px 12px 8px; }
        .sidebar-nav a {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            padding: 9px 12px; margin-bottom: 4px; border-radius: 13px;
            color: #9aa5c0; font-weight: 500; font-size: 14px; text-decoration: none;
            transition: background .15s ease, color .15s ease, transform .15s ease;
        }
        .sidebar-nav a:hover { transform: translateX(2px); }
        .sidebar-nav a .nav-left { display: flex; align-items: center; gap: 12px; }
        .sidebar-nav a .icon-wrap {
            width: 36px; height: 36px; border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(255,255,255,.06); font-size: 16px; color: #9aa5c0;
            transition: background .15s ease, color .15s ease;
        }
        .sidebar-nav a:hover { color: #fff; background: var(--blue-500); }
        .sidebar-nav a:hover .icon-wrap { background: rgba(255,255,255,.18); color: #fff; }
        .sidebar-nav a.active {
            color: #1a1206;
            background: linear-gradient(135deg, var(--gold-400), var(--gold-600));
            box-shadow: 0 4px 10px rgba(0,0,0,.18);
            font-weight: 600;
        }
        .sidebar-nav a.active .icon-wrap { background: rgba(255,255,255,.35); color: #1a1206; }

        .sidebar-promo { margin: 10px 14px 14px; padding: 14px; border-radius: 16px; background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.08); text-align: center; }
        .sidebar-promo-icon { font-size: 24px; margin-bottom: 6px; }
        .sidebar-promo strong { display: block; color: #fff; font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 600; }
        .sidebar-promo span { display: block; color: #8592ac; font-size: 11px; margin-top: 4px; line-height: 1.4; }
        .sidebar-promo-line { width: 28px; height: 3px; border-radius: 3px; background: var(--gold-400); margin: 8px auto 0; }

        /* ===== Main ===== */
        .main-area { margin-left: calc(var(--sidebar-w) + (var(--gap) * 2)); margin-right: var(--gap); min-height: 100vh; display: flex; flex-direction: column; padding-top: var(--gap); padding-bottom: var(--gap); }

        .topbar {
            background: var(--card-bg); border: 1px solid var(--border-color);
            border-radius: 20px; padding: 14px 22px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
            margin-bottom: var(--gap);
        }
        .topbar-title { display: flex; align-items: center; gap: 12px; }
        .topbar-title .dot-accent { width: 7px; height: 32px; border-radius: 5px; background: linear-gradient(180deg, var(--gold-400), var(--blue-600)); }
        .topbar-title h4 { margin: 0; font-weight: 600; font-size: 18px; color: var(--text-main); }
        .breadcrumb-mini { margin: 0; padding: 0; list-style: none; display: flex; align-items: center; gap: 6px; font-size: 11.5px; color: var(--text-muted); }
        .breadcrumb-mini li:not(:last-child)::after { content: "/"; margin-left: 6px; color: var(--slate-400); }
        .breadcrumb-mini a { color: var(--text-muted); text-decoration: none; }
        .breadcrumb-mini a:hover { color: var(--blue-600); }
        .breadcrumb-mini .current { color: var(--blue-600); font-weight: 500; }

        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .search-box { position: relative; }
        .search-box input { border: 1px solid var(--border-color); background: var(--blue-100); border-radius: 12px; padding: 9px 14px 9px 36px; font-size: 13.5px; width: 210px; color: var(--text-main); }
        .search-box i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--slate-400); font-size: 13px; }

        .theme-toggle {
            width: 38px; height: 38px; border-radius: 12px; background: var(--blue-100);
            display: flex; align-items: center; justify-content: center; color: var(--text-muted);
            border: none; cursor: pointer; transition: transform .15s ease;
        }
        .theme-toggle:hover { transform: scale(1.08); }

        .dropdown-wrap { position: relative; }
        .icon-btn { width: 38px; height: 38px; border-radius: 12px; background: var(--blue-100); display: flex; align-items: center; justify-content: center; color: var(--text-muted); position: relative; text-decoration: none; border: none; cursor: pointer; }
        .icon-btn .dot { position:absolute; top:6px; right:6px; width:8px; height:8px; border-radius:50%; background: var(--red-500); border: 2px solid var(--card-bg); }

        .dropdown-menu-custom {
            display: none; position: absolute; top: calc(100% + 10px); right: 0;
            background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 16px;
            box-shadow: 0 16px 40px rgba(15,27,48,.15); min-width: 250px; z-index: 200;
            overflow: hidden; animation: dropIn .15s ease;
        }
        .dropdown-menu-custom.show { display: block; }
        @keyframes dropIn { from { opacity:0; transform: translateY(-6px); } to { opacity:1; transform: translateY(0); } }
        .dropdown-menu-custom .dd-head { padding: 12px 16px; font-weight: 600; font-size: 13px; border-bottom: 1px solid var(--border-color); color: var(--text-main); }
        .dropdown-menu-custom a.dd-item { display: flex; align-items: center; gap: 10px; padding: 11px 16px; color: var(--text-main); text-decoration: none; font-size: 13.5px; transition: background .12s ease; }
        .dropdown-menu-custom a.dd-item:hover { background: var(--blue-50); }
        .dropdown-menu-custom a.dd-item i { width: 16px; color: var(--text-muted); }
        .notif-item { padding: 11px 16px; border-bottom: 1px solid var(--border-color); font-size: 12.5px; color: var(--text-main); }
        .notif-item:last-child { border-bottom: none; }
        .notif-empty { padding: 20px 16px; text-align: center; color: var(--text-muted); font-size: 12.5px; }

        .admin-chip { display: flex; align-items: center; gap: 10px; padding-left: 12px; border-left: 1px solid var(--border-color); cursor: pointer; user-select: none; }
        .admin-chip .avatar { width: 38px; height: 38px; border-radius: 12px; background: linear-gradient(135deg, var(--navy-900), var(--navy-950)); color: var(--gold-400); display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; border: 2px solid var(--gold-400); }
        .admin-chip .txt strong { display:block; font-size: 13px; line-height:1.2; color: var(--text-main); }
        .admin-chip .txt span { font-size: 11.5px; color: var(--text-muted); }

        .content-wrapper { flex: 1; }

        /* ===== Cards ===== */
        .card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 20px; box-shadow: 0 1px 2px rgba(15,27,48,.04), 0 8px 24px -12px rgba(15,27,48,.08); transition: box-shadow .2s ease, transform .2s ease; }
        .card:hover { box-shadow: 0 4px 10px rgba(15,27,48,.06), 0 14px 32px -14px rgba(15,27,48,.14); }

        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: var(--gap); margin-bottom: var(--gap); }
        @media (max-width: 900px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px) { .stats-grid { grid-template-columns: 1fr; } }

        .stat-card {
            border-radius: 20px; padding: 20px; background: var(--card-bg); border: 1px solid var(--border-color);
            box-shadow: 0 1px 2px rgba(15,27,48,.04), 0 8px 24px -12px rgba(15,27,48,.08);
            display: flex; flex-direction: column; gap: 12px;
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 6px 14px rgba(15,27,48,.08), 0 18px 36px -14px rgba(15,27,48,.16); }
        .stat-card-top { display: flex; align-items: center; gap: 14px; }
        .stat-icon { width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0; }
        .stat-card h2 { font-family: 'Poppins', sans-serif; font-size: 25px; margin: 0; line-height: 1.2; color: var(--text-main); }
        .stat-card p { margin: 0; color: var(--text-muted); font-size: 12.5px; font-weight: 500; }
        .stat-card small { display: block; font-size: 11px; color: var(--slate-400); }
        .stat-progress { height: 6px; border-radius: 4px; background: var(--blue-50); overflow: hidden; }
        .stat-progress-bar { height: 100%; border-radius: 4px; transition: width .6s ease; }

        /* ===== Buttons ===== */
        .btn { border-radius: 14px; font-weight: 500; padding: 8px 18px; transition: transform .12s ease, box-shadow .12s ease; }
        .btn:hover { transform: translateY(-1px); }
        .btn-sm { border-radius: 11px; padding: 5px 12px; }
        .btn-primary { background: var(--blue-600); border-color: var(--blue-600); }
        .btn-primary:hover { background: #1a4483; border-color: #1a4483; }
        .btn-success { background: var(--green-500); border-color: var(--green-500); }
        .btn-warning { background: var(--amber-500); border-color: var(--amber-500); color: #fff; }
        .btn-danger  { background: var(--red-500); border-color: var(--red-500); }
        .btn-secondary { background: var(--card-bg); border-color: var(--border-color); color: var(--text-muted); }
        .btn-secondary:hover { background: var(--blue-50); }

        /* ===== Forms ===== */
        .form-control, .form-control:focus { border-radius: 13px; border: 1px solid var(--border-color); padding: 10px 14px; background: var(--card-bg); color: var(--text-main); }
        .form-control:focus { border-color: var(--blue-500); box-shadow: 0 0 0 3px rgba(37,78,145,.15); }
        label { font-weight: 500; color: var(--text-main); font-size: 14px; margin-bottom: 6px; }

        /* ===== Table ===== */
        .table-modern-wrap {
            overflow-x: auto; border-radius: 14px;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 8px rgba(15,27,48,.06);
        }
        .table { margin-bottom: 0; }
        .table thead th, .table thead.thead-light th { background: var(--blue-100) !important; color: var(--navy-900) !important; font-weight: 700; font-size: 11.5px; border: none !important; border-bottom: 2px solid var(--blue-600) !important; padding: 13px 14px; text-transform: uppercase; letter-spacing: .4px; position: sticky; top: 0; }
        html.dark .table thead th, html.dark .table thead.thead-light th { color: #fff !important; background: #1f2f52 !important; border-bottom: 2px solid var(--gold-400) !important; }
        .table td, .table td a:not(.btn), .table tbody tr td { padding: 13px 14px; vertical-align: middle; border-color: var(--border-color); font-size: 13.5px; color: var(--text-main) !important; }
        html.dark .table td { color: #e6ebf5 !important; }
        html.dark .table tbody tr { background: var(--card-bg); }
        .table tbody tr { transition: background .12s ease, transform .12s ease; }
        .table-hover tbody tr:hover { background: var(--blue-100) !important; }
        .table-striped tbody tr:nth-of-type(odd) { background: rgba(37,78,145,.05); }
        html.dark .table-striped tbody tr:nth-of-type(odd) { background: rgba(255,255,255,.035); }
        .table td, .table th { border-color: var(--border-color) !important; }

        .badge { border-radius: 999px; font-weight: 500; padding: 5px 12px; font-size: 12px; }
        .badge-success { background: var(--green-100); color: #067a55; }
        .badge-warning { background: var(--amber-100); color: #92600a; }
        .badge-danger  { background: var(--red-100);   color: #b91c1c; }
        .badge-info    { background: var(--blue-100);  color: var(--blue-600); }
        .badge-gold    { background: var(--gold-100);  color: var(--gold-600); }

        .alert { border-radius: 14px; border: none; }
        .alert-success { background: var(--green-100); color: #067a55; }
        .alert-danger { background: var(--red-100); color: #b91c1c; }

        .pagination { margin-top: 14px; margin-bottom: 0; flex-wrap: wrap; }
        .page-link { color: var(--blue-600); border-radius: 10px !important; margin: 0 3px; border: none; background: var(--blue-50); }
        .page-item.active .page-link { background: var(--blue-600); color: #fff; }
        .page-item.disabled .page-link { background: transparent; color: var(--slate-400); }
        .pagination + p, p + .pagination { margin-top: 8px; }

        /* ===== Quick actions ===== */
        .quick-actions { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: var(--gap); }
        @media (max-width: 900px) { .quick-actions { grid-template-columns: repeat(2, 1fr); } }
        .quick-action-btn {
            display: flex; align-items: center; gap: 12px; padding: 16px; border-radius: 16px;
            background: var(--card-bg); border: 1px solid var(--border-color); text-decoration: none;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .quick-action-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 24px -10px rgba(15,27,48,.18); text-decoration: none; }
        .quick-action-btn .qa-icon { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
        .quick-action-btn strong { display: block; font-size: 13.5px; color: var(--text-main); }
        .quick-action-btn span { font-size: 11.5px; color: var(--text-muted); }

        /* ===== Timeline aktivitas ===== */
        .timeline { position: relative; padding-left: 26px; }
        .timeline::before { content:""; position: absolute; left: 11px; top: 4px; bottom: 4px; width: 2px; background: var(--border-color); }
        .timeline-item { position: relative; padding-bottom: 20px; }
        .timeline-item:last-child { padding-bottom: 0; }
        .timeline-dot { position: absolute; left: -26px; top: 2px; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10.5px; border: 3px solid var(--card-bg); }
        .timeline-text { font-size: 13px; color: var(--text-main); }
        .timeline-time { font-size: 11px; color: var(--text-muted); margin-top: 2px; }

        /* ===== Kalender mini ===== */
        .mini-calendar { width: 100%; }
        .mini-calendar-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
        .mini-calendar-head strong { font-size: 13.5px; color: var(--text-main); }
        .mini-calendar-nav { border: none; background: var(--blue-50); width: 26px; height: 26px; border-radius: 8px; color: var(--text-muted); cursor: pointer; }
        .mini-calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; text-align: center; }
        .mini-calendar-grid .dow { font-size: 10px; color: var(--text-muted); font-weight: 600; padding-bottom: 4px; }
        .mini-calendar-grid .day { font-size: 12px; padding: 6px 0; border-radius: 8px; color: var(--text-main); cursor: default; }
        .mini-calendar-grid .day.muted { color: var(--slate-400); }
        .mini-calendar-grid .day.today { background: var(--blue-600); color: #fff; font-weight: 600; }

        /* ===== Skeleton loading ===== */
        .skeleton { background: linear-gradient(90deg, var(--skeleton-base) 25%, var(--skeleton-shine) 50%, var(--skeleton-base) 75%); background-size: 200% 100%; animation: shimmer 1.4s infinite; border-radius: 10px; }
        @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
        #skeletonOverlay { position: fixed; inset: 0; z-index: 500; background: var(--page-bg); display: flex; }

        @media (max-width: 768px) {
            :root { --gap: 10px; }
            .sidebar { transform: translateX(-120%); transition: transform .2s ease; }
            .sidebar.open { transform: translateX(0); }
            .main-area { margin-left: var(--gap); }
            .search-box { display: none; }
        }
    </style>
</head>
<body>

<div id="skeletonOverlay">
    <div style="width:100%;padding:20px;display:flex;gap:20px;">
        <div class="skeleton" style="width:252px;height:100%;border-radius:24px;"></div>
        <div style="flex:1;display:flex;flex-direction:column;gap:18px;">
            <div class="skeleton" style="height:64px;border-radius:20px;"></div>
            <div style="display:flex;gap:18px;">
                <div class="skeleton" style="flex:1;height:110px;border-radius:20px;"></div>
                <div class="skeleton" style="flex:1;height:110px;border-radius:20px;"></div>
                <div class="skeleton" style="flex:1;height:110px;border-radius:20px;"></div>
                <div class="skeleton" style="flex:1;height:110px;border-radius:20px;"></div>
            </div>
            <div class="skeleton" style="height:280px;border-radius:20px;"></div>
        </div>
    </div>
</div>

<nav class="sidebar">
    <div class="sidebar-brand">
        <div class="logo-badge"><img src="{{ asset('images/logo.png') }}" alt="Logo Perpustakaan Akademik"></div>
        <div><strong>Perpustakaan</strong><small>AKADEMIK</small></div>
    </div>
    <div class="sidebar-divider"></div>
    <div class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-left"><span class="icon-wrap"><i class="fa-solid fa-house"></i></span> Dashboard</span>
        </a>
        <a href="{{ route('buku.index') }}" class="{{ request()->routeIs('buku.*') ? 'active' : '' }}">
            <span class="nav-left"><span class="icon-wrap"><i class="fa-solid fa-book-open"></i></span> Data Buku</span>
            @php($stokHabisNav = \App\Models\Buku::where('stok', 0)->count())
            @if ($stokHabisNav > 0)<span class="badge badge-danger">{{ $stokHabisNav }}</span>@endif
        </a>
        <a href="{{ route('anggota.index') }}" class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">
            <span class="nav-left"><span class="icon-wrap"><i class="fa-solid fa-users"></i></span> Data Anggota</span>
        </a>
        <a href="{{ route('peminjaman.index') }}" class="{{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
            <span class="nav-left"><span class="icon-wrap"><i class="fa-solid fa-right-left"></i></span> Peminjaman</span>
        </a>
        <a href="{{ route('pengembalian.index') }}" class="{{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
            <span class="nav-left"><span class="icon-wrap"><i class="fa-solid fa-rotate-left"></i></span> Pengembalian</span>
        </a>
        <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <span class="nav-left"><span class="icon-wrap"><i class="fa-solid fa-chart-simple"></i></span> Laporan</span>
        </a>

        <div class="nav-label" style="margin-top:10px;">Pengaturan</div>
        <a href="#" onclick="return false;" style="opacity:.7;">
            <span class="nav-left"><span class="icon-wrap"><i class="fa-solid fa-gear"></i></span> Pengaturan Akun</span>
        </a>
        <a href="#" onclick="return false;" style="opacity:.7;">
            <span class="nav-left"><span class="icon-wrap"><i class="fa-solid fa-right-from-bracket"></i></span> Logout</span>
        </a>
    </div>

    <div class="sidebar-promo">
        <img src="{{ asset('images/sidebar-illustration.png') }}" alt="Ilustrasi buku" style="width:100%; max-width:170px; margin-bottom:6px;">
        <strong>Perpustakaan Akademik</strong>
        <span>Pusat Literasi, Sumber Inspirasi.</span>
        <div class="sidebar-promo-line"></div>
    </div>
</nav>

<div class="main-area">
    <div class="topbar">
        <div>
            <div class="topbar-title">
                <div class="dot-accent"></div>
                <div>
                    <h4>@yield('title', 'Dashboard')</h4>
                    <ul class="breadcrumb-mini">
                        <li><a href="{{ route('dashboard') }}">Beranda</a></li>
                        @yield('breadcrumb')
                    </ul>
                </div>
            </div>
        </div>
        <div class="topbar-right">
            <div class="search-box">
                <i class="fa-solid fa-search"></i>
                <input type="text" placeholder="Cari cepat...">
            </div>

            <button class="theme-toggle" id="themeToggleBtn" title="Ganti tema terang/gelap">
                <i class="fa-solid fa-moon" id="themeIcon"></i>
            </button>

            <div class="dropdown-wrap">
                <button class="icon-btn" id="notifBtn" title="Notifikasi">
                    <i class="fa-solid fa-bell"></i>
                    @if (($stokHabisNav ?? 0) > 0)<span class="dot"></span>@endif
                </button>
                <div class="dropdown-menu-custom" id="notifMenu" style="width:280px;">
                    <div class="dd-head">Notifikasi</div>
                    @php($bukuHabisNotif = \App\Models\Buku::where('stok', 0)->limit(5)->get())
                    @forelse ($bukuHabisNotif as $bh)
                        <div class="notif-item">
                            <i class="fa-solid fa-triangle-exclamation text-danger mr-1"></i>
                            Stok <strong>{{ $bh->judul }}</strong> habis
                        </div>
                    @empty
                        <div class="notif-empty">Tidak ada notifikasi baru 🎉</div>
                    @endforelse
                </div>
            </div>

            <div class="dropdown-wrap">
                <div class="admin-chip" id="profileBtn">
                    <div class="avatar">A</div>
                    <div class="txt">
                        <strong>Admin Perpus</strong>
                        <span>Pustakawan</span>
                    </div>
                    <i class="fa-solid fa-chevron-down" style="font-size:11px;color:var(--slate-400);margin-left:2px;"></i>
                </div>
                <div class="dropdown-menu-custom" id="profileMenu">
                    <div class="dd-head">Admin Perpus</div>
                    <a href="#" class="dd-item" onclick="return false;"><i class="fa-solid fa-user"></i> Profil Saya</a>
                    <a href="#" class="dd-item" onclick="return false;"><i class="fa-solid fa-gear"></i> Pengaturan Akun</a>
                    <a href="#" class="dd-item" onclick="return false;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
                </div>
            </div>
        </div>
    </div>

    <div class="content-wrapper">
        @if (session('success'))
            <div class="alert alert-success"><i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script>
    // Skeleton loading
    window.addEventListener('load', function () {
        setTimeout(function () {
            const el = document.getElementById('skeletonOverlay');
            if (el) { el.style.transition = 'opacity .25s ease'; el.style.opacity = '0'; setTimeout(() => el.remove(), 250); }
        }, 350);
    });

    const htmlEl = document.documentElement;
    const themeIcon = document.getElementById('themeIcon');
    function updateThemeIcon() {
        themeIcon.className = htmlEl.classList.contains('dark') ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }
    updateThemeIcon();
    document.getElementById('themeToggleBtn').addEventListener('click', function () {
        htmlEl.classList.toggle('dark');
        localStorage.setItem('perpus-theme', htmlEl.classList.contains('dark') ? 'dark' : 'light');
        updateThemeIcon();
    });

    // Dropdown profile & notifikasi
    function setupDropdown(btnId, menuId) {
        const btn = document.getElementById(btnId);
        const menu = document.getElementById(menuId);
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            document.querySelectorAll('.dropdown-menu-custom').forEach(m => { if (m !== menu) m.classList.remove('show'); });
            menu.classList.toggle('show');
        });
    }
    setupDropdown('notifBtn', 'notifMenu');
    setupDropdown('profileBtn', 'profileMenu');
    document.addEventListener('click', function () {
        document.querySelectorAll('.dropdown-menu-custom').forEach(m => m.classList.remove('show'));
    });
</script>
@stack('scripts')
</body>
</html>
