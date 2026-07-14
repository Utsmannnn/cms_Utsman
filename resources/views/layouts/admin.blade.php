<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — EventFTI Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">

    <style>
        /* ========================================
           DESIGN SYSTEM — EVENTFTI ADMIN
        ======================================== */
        :root {
            --primary:       #2563EB;
            --primary-dark:  #1D4ED8;
            --primary-light: #EFF6FF;
            --accent:        #2563EB;
            --surface:       #FFFFFF;
            --bg:            #F1F5F9;
            --sidebar-bg:    #0F172A;
            --sidebar-hover: #1E293B;
            --sidebar-active:#2563EB;
            --text-1:        #0F172A;
            --text-2:        #475569;
            --text-3:        #94A3B8;
            --border:        #E2E8F0;
            --success:       #10B981;
            --warning:       #2563EB;
            --danger:        #EF4444;
            --info:          #3B82F6;
            --radius-card:   16px;
            --radius-input:  12px;
            --radius-pill:   30px;
            --shadow-card:   0 4px 24px rgba(15,23,42,.08);
            --shadow-md:     0 8px 32px rgba(15,23,42,.12);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            color: var(--text-1);
            overflow-x: hidden;
        }

        /* ── LAYOUT ── */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ════════════════════════════════
           SIDEBAR
        ════════════════════════════════ */
        .sidebar {
            width: 268px;
            min-width: 268px;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 200;
            transition: transform .3s ease;
            scrollbar-width: none;
        }
        .sidebar::-webkit-scrollbar { display: none; }

        /* Brand */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,.07);
            text-decoration: none;
        }
        .sidebar-brand-icon {
            width: 40px; height: 40px;
            background: var(--primary);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: #fff;
            flex-shrink: 0;
        }
        .sidebar-brand-text {
            font-size: 20px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.4px;
            line-height: 1;
        }
        .sidebar-brand-text span { color: var(--accent); }

        /* Nav sections */
        .sidebar-section {
            padding: 20px 0 4px;
        }
        .sidebar-section-label {
            padding: 0 20px 8px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: rgba(255,255,255,.3);
        }

        /* Nav items */
        .nav-item-admin {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 20px;
            margin: 2px 12px;
            border-radius: 10px;
            text-decoration: none;
            color: rgba(255,255,255,.6);
            font-size: 14px;
            font-weight: 600;
            transition: all .2s ease;
            position: relative;
        }
        .nav-item-admin:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }
        .nav-item-admin.active {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 4px 12px rgba(37,99,235,.4);
        }
        .nav-item-admin i {
            font-size: 18px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }
        .nav-item-admin.text-danger-nav {
            color: rgba(239,68,68,.7);
        }
        .nav-item-admin.text-danger-nav:hover {
            background: rgba(239,68,68,.12);
            color: #EF4444;
        }

        /* Sidebar footer */
        .sidebar-footer {
            margin-top: auto;
            padding: 16px 12px;
            border-top: 1px solid rgba(255,255,255,.07);
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 10px;
            background: rgba(255,255,255,.05);
        }
        .sidebar-user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            border: 2px solid rgba(255,255,255,.2);
        }
        .sidebar-user-name {
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }
        .sidebar-user-role {
            font-size: 11px;
            color: rgba(255,255,255,.4);
        }

        /* ════════════════════════════════
           MAIN CONTENT
        ════════════════════════════════ */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Topbar */
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .topbar-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-1);
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .topbar-badge-btn {
            position: relative;
            width: 38px; height: 38px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--surface);
            display: flex; align-items: center; justify-content: center;
            color: var(--text-2);
            font-size: 16px;
            cursor: pointer;
            transition: all .2s;
        }
        .topbar-badge-btn:hover { background: var(--bg); color: var(--primary); }
        .topbar-avatar {
            width: 38px; height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--border);
        }
        .topbar-user-meta { text-align: right; }
        .topbar-user-name { font-size: 13px; font-weight: 700; color: var(--text-1); line-height: 1.2; }
        .topbar-user-role { font-size: 11px; color: var(--text-3); }

        /* Content area */
        .content-area {
            padding: 28px 32px 48px;
            flex: 1;
        }

        /* ════════════════════════════════
           CARDS & COMPONENTS
        ════════════════════════════════ */
        .card-admin {
            background: var(--surface);
            border-radius: var(--radius-card);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-card);
        }
        .stat-card {
            background: var(--surface);
            border-radius: var(--radius-card);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-card);
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .stat-icon {
            width: 56px; height: 56px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }
        .stat-value { font-size: 28px; font-weight: 800; color: var(--text-1); line-height: 1; }
        .stat-label { font-size: 11px; font-weight: 700; letter-spacing: .8px; text-transform: uppercase; color: var(--text-3); margin-top: 4px; }

        /* Page header */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .page-title { font-size: 22px; font-weight: 800; color: var(--text-1); margin: 0; }
        .page-subtitle { font-size: 14px; color: var(--text-2); margin: 4px 0 0; }

        /* Breadcrumb */
        .breadcrumb-admin { font-size: 13px; }
        .breadcrumb-admin .breadcrumb-item + .breadcrumb-item::before { color: var(--text-3); }
        .breadcrumb-admin .breadcrumb-item a { color: var(--text-3); text-decoration: none; }
        .breadcrumb-admin .breadcrumb-item a:hover { color: var(--primary); }
        .breadcrumb-admin .breadcrumb-item.active { color: var(--primary); font-weight: 600; }

        /* Table */
        .table-admin thead th {
            background: var(--bg);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
            color: var(--text-3);
            border: none;
            padding: 14px 16px;
        }
        .table-admin tbody tr { transition: background .15s; }
        .table-admin tbody tr:hover { background: #F8FAFC; }
        .table-admin tbody td { border-color: var(--border); vertical-align: middle; padding: 14px 16px; }

        /* Badge */
        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
        }
        .badge-pending  { background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE; }
        .badge-valid    { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
        .badge-invalid  { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }

        /* Buttons */
        .btn-primary-admin {
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: var(--radius-pill);
            padding: 10px 24px;
            font-weight: 700;
            font-size: 14px;
            transition: all .2s;
        }
        .btn-primary-admin:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,.3); color: #fff; }

        /* Form */
        .form-label-admin { font-size: 13px; font-weight: 600; color: var(--text-2); margin-bottom: 6px; }
        .form-control-admin, .form-select-admin {
            border: 1.5px solid var(--border);
            border-radius: var(--radius-input);
            padding: 11px 16px;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--surface);
            color: var(--text-1);
            transition: all .2s;
        }
        .form-control-admin:focus, .form-select-admin:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
            outline: none;
        }

        /* Alert */
        .alert-admin {
            border-radius: var(--radius-card);
            border: none;
            padding: 14px 18px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success-admin { background: #ECFDF5; color: #059669; }
        .alert-danger-admin  { background: #FEF2F2; color: #DC2626; }
    </style>
    @yield('custom_css')
</head>
<body>
<div class="admin-wrapper">

    {{-- ═══════════════ SIDEBAR ═══════════════ --}}
    <aside class="sidebar">

        {{-- Brand --}}
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <div class="sidebar-brand-icon"><i class="bi bi-hexagon-fill"></i></div>
            <div class="sidebar-brand-text">Event<span>FTI</span></div>
        </a>

        {{-- Navigasi Utama --}}
        <div class="sidebar-section">
            <div class="sidebar-section-label">Pusat Kontrol</div>
            <a href="{{ route('admin.dashboard') }}"
               class="nav-item-admin {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-squares-fill"></i> Dashboard Utama
            </a>
            <a href="{{ route('admin.profile.edit') }}"
               class="nav-item-admin {{ Request::routeIs('admin.profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-fill-gear"></i> Pengaturan Akun
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">Manajemen</div>
            <a href="{{ route('admin.events.index') }}"
               class="nav-item-admin {{ Request::routeIs('admin.events.*') ? 'active' : '' }}">
                <i class="bi bi-trophy-fill"></i> Data Kejuaraan
            </a>
            <a href="{{ route('admin.participants.index') }}"
               class="nav-item-admin {{ Request::routeIs('admin.participants.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Verifikasi Peserta
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">Sistem</div>
            <a href="{{ url('/') }}" class="nav-item-admin" target="_blank">
                <i class="bi bi-box-arrow-up-right"></i> Lihat Situs Publik
            </a>
            <form method="POST" action="{{ route('logout') }}" id="sidebarLogout" class="d-none">@csrf</form>
            <a href="#" class="nav-item-admin text-danger-nav"
               onclick="event.preventDefault(); document.getElementById('sidebarLogout').submit();">
                <i class="bi bi-box-arrow-left"></i> Keluar Aplikasi
            </a>
        </div>

        {{-- User Info (footer sidebar) --}}
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <img src="{{ Auth::user()->avatar && file_exists(public_path('uploads/avatars/' . Auth::user()->avatar)) ? asset('uploads/avatars/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=2563EB&color=fff&bold=true' }}"
                     alt="Admin" class="sidebar-user-avatar">
                <div class="overflow-hidden">
                    <div class="sidebar-user-name text-truncate">{{ Auth::user()->name }}</div>
                    <div class="sidebar-user-role">Super Administrator</div>
                </div>
            </div>
        </div>
    </aside>

    {{-- ═══════════════ MAIN CONTENT ═══════════════ --}}
    <main class="main-content">

        {{-- Topbar --}}
        <header class="topbar">
            <div class="topbar-left">
                <div>
                    <div class="topbar-title">@yield('page_title', 'Dashboard')</div>
                </div>
            </div>
            <div class="topbar-right">
                <div class="topbar-badge-btn" title="Notifikasi">
                    <i class="bi bi-bell"></i>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ Auth::user()->avatar && file_exists(public_path('uploads/avatars/' . Auth::user()->avatar)) ? asset('uploads/avatars/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=2563EB&color=fff&bold=true' }}"
                         alt="Admin" class="topbar-avatar">
                    <div class="topbar-user-meta d-none d-md-block">
                        <div class="topbar-user-name">{{ Auth::user()->name }}</div>
                        <div class="topbar-user-role">Administrator</div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <div class="content-area">

            {{-- Flash Messages --}}
            @if(session('success'))
            <div class="alert-admin alert-success-admin mb-4">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif
            @if(session('error'))
            <div class="alert-admin alert-danger-admin mb-4">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('custom_js')
</body>
</html>
