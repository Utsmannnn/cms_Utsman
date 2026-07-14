<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - EventFTI</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom Style Yang Dipakai Bersama -->
    <style>
        :root {
            --primary: #2563EB;
            --primary-dark: #1D4ED8;
            --primary-light: #EFF6FF;
            --accent: #2563EB;
            --accent-dark: #1D4ED8;
            --dark-bg: #0F172A;
            --text-muted: #64748B;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
            color: #1E293B;
        }
        
        .navbar {
            background-color: rgba(15, 23, 42, 0.95) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 16px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }
        
        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        
        .nav-link {
            transition: color 0.2s ease;
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 16px;
            height: 2px;
            background-color: var(--primary);
            transition: transform 0.2s ease;
        }
        .nav-link.active::after {
            transform: translateX(-50%) scaleX(1);
        }
        
        .btn-nav-primary {
            background: linear-gradient(135deg, var(--primary), #6366F1);
            color: #fff;
            font-weight: 700;
            border-radius: 12px;
            font-size: 13px;
            padding: 10px 22px !important;
            transition: all 0.2s ease;
            border: none;
        }
        .btn-nav-primary:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(99,102,241,.35);
            filter: brightness(1.08);
        }

        /* === Avatar Akun === */
        .avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #6366F1);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid rgba(255,255,255,0.2);
            transition: all 0.25s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .avatar-circle.guest {
            background: rgba(255,255,255,0.1);
            font-size: 18px;
            border: 2px solid rgba(255,255,255,0.3);
        }
        .account-avatar-btn:hover .avatar-circle,
        .account-avatar-btn:focus .avatar-circle {
            transform: scale(1.06);
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.4);
            border-color: rgba(255,255,255,0.5);
        }

        /* Avatar besar di dalam dropdown */
        .avatar-circle-lg {
            width: 46px;
            height: 46px;
            min-width: 46px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #6366F1);
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
        }

        /* === Dropdown Akun === */
        .account-dropdown {
            border-radius: 16px !important;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.06) !important;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.1) !important;
            animation: dropdownFadeIn 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes dropdownFadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .account-dropdown .dropdown-item {
            transition: all 0.15s ease;
            border-radius: 10px;
            margin: 2px 8px;
            width: calc(100% - 16px);
            padding: 9px 16px !important;
        }
        .account-dropdown .dropdown-item:hover {
            background-color: var(--primary-light);
            color: var(--primary) !important;
        }
        .account-dropdown .dropdown-item:hover i {
            color: var(--primary) !important;
        }
        .account-dropdown .dropdown-item.text-danger:hover {
            background-color: #FEE2E2;
            color: #DC2626 !important;
        }
    </style>
    <!-- Slot untuk CSS Tambahan Khusus Tiap Halaman -->
    @yield('custom_css')
</head>
<body class="bg-light">

    <!-- NAVBAR UTAMA (Berlaku untuk semua halaman) -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
        <div class="container-fluid px-md-5">
            <a class="navbar-brand fw-bold fs-4 text-white" href="{{ url('/') }}">Event<span class="text-primary">FTI</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto text-uppercase fw-semibold" style="font-size: 0.85rem;">
                    <li class="nav-item"><a class="nav-link {{ Request::is('/') ? 'active text-white' : 'text-white-50' }}" href="{{ url('/') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('kejuaraan') ? 'active text-white' : 'text-white-50' }}" href="{{ url('/kejuaraan') }}">Kejuaraan</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('pendaftaran') ? 'active text-white' : 'text-white-50' }}" href="{{ url('/pendaftaran') }}">Pendaftaran</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('tentang') ? 'active text-white' : 'text-white-50' }}" href="{{ url('/tentang') }}">Tentang Fakultas</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('informasi') ? 'active text-white' : 'text-white-50' }}" href="{{ url('/informasi') }}">Informasi</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('kontak') ? 'active text-white' : 'text-white-50' }}" href="{{ url('/kontak') }}">Kontak</a></li>
                </ul>
                {{-- Tombol Pendaftaran Event --}}
                <a href="{{ url('/pendaftaran') }}" class="btn btn-nav-primary px-3 py-2 text-uppercase small fw-bold me-2">
                    <i class="bi bi-pencil-square me-1"></i>Daftar Event
                </a>

                {{-- Dropdown Avatar Akun --}}
                <div class="dropdown">
                    <button class="btn d-flex align-items-center justify-content-center p-0 border-0 bg-transparent account-avatar-btn"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false"
                            title="Akun Saya" style="width:40px; height:40px;">
                        @auth
                            {{-- Avatar berisi foto profil jika ada, jika tidak, tampilkan inisial nama --}}
                            @if(Auth::user()->avatar && file_exists(public_path('uploads/avatars/' . Auth::user()->avatar)))
                                <img src="{{ asset('uploads/avatars/' . Auth::user()->avatar) }}" class="avatar-circle" alt="Avatar" style="object-fit: cover;">
                            @else
                                <div class="avatar-circle" title="{{ Auth::user()->name }}">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            @endif
                        @else
                            {{-- Ikon person saat belum login --}}
                            <div class="avatar-circle guest">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        @endauth
                    </button>
 
                    <ul class="dropdown-menu dropdown-menu-end account-dropdown shadow-lg border-0 mt-2 py-2" style="min-width: 240px; border-radius: 16px;">
                        @auth
                            {{-- Info Akun --}}
                            <li class="px-4 py-3 border-bottom">
                                <div class="d-flex align-items-center gap-3">
                                    @if(Auth::user()->avatar && file_exists(public_path('uploads/avatars/' . Auth::user()->avatar)))
                                        <img src="{{ asset('uploads/avatars/' . Auth::user()->avatar) }}" class="avatar-circle-lg" alt="Avatar" style="object-fit: cover;">
                                    @else
                                        <div class="avatar-circle-lg">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                                    @endif
                                    <div class="overflow-hidden">
                                        <div class="fw-bold text-dark small text-truncate">{{ Auth::user()->name }}</div>
                                        <div class="text-muted" style="font-size: 11px;">{{ Auth::user()->email }}</div>
                                        <span class="badge mt-1 {{ Auth::user()->role === 'admin' ? 'bg-warning text-dark' : 'bg-primary' }}" style="font-size: 10px;">
                                            {{ Auth::user()->role === 'admin' ? '⚡ Admin' : '👤 Peserta' }}
                                        </span>
                                    </div>
                                </div>
                            </li>
                            {{-- Menu Navigasi --}}
                            @if(Auth::user()->role === 'admin')
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-4 text-dark" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 text-primary"></i>
                                    <span class="small fw-semibold">Dashboard Admin</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-4 text-dark" href="{{ route('admin.events.index') }}">
                                    <i class="bi bi-calendar-event text-success"></i>
                                    <span class="small fw-semibold">Kelola Event</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-4 text-dark" href="{{ route('admin.participants.index') }}">
                                    <i class="bi bi-people text-info"></i>
                                    <span class="small fw-semibold">Kelola Peserta</span>
                                </a>
                            </li>
                            @else
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-4 text-dark" href="{{ url('/pendaftaran') }}">
                                    <i class="bi bi-clipboard-plus text-primary"></i>
                                    <span class="small fw-semibold">Daftar Event</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-4 text-dark" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-gear text-secondary"></i>
                                    <span class="small fw-semibold">Pengaturan Akun</span>
                                </a>
                            </li>
                            @endif
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-4 text-dark" href="{{ url('/kejuaraan') }}">
                                    <i class="bi bi-trophy text-warning"></i>
                                    <span class="small fw-semibold">Lihat Kejuaraan</span>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-2"></li>
                            {{-- Logout --}}
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item d-flex align-items-center gap-2 py-2 px-4 text-danger">
                                        <i class="bi bi-box-arrow-right"></i>
                                        <span class="small fw-semibold">Keluar</span>
                                    </button>
                                </form>
                            </li>
                        @else
                            {{-- Guest - Belum Login --}}
                            <li class="px-4 py-3 border-bottom">
                                <div class="text-muted small">Anda belum masuk.</div>
                                <div class="fw-semibold small text-dark mt-1">Silakan masuk atau daftar akun.</div>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-4 text-dark" href="{{ route('login') }}">
                                    <i class="bi bi-box-arrow-in-right text-primary"></i>
                                    <span class="small fw-semibold">Masuk</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-4 text-dark" href="{{ route('register') }}">
                                    <i class="bi bi-person-plus text-success"></i>
                                    <span class="small fw-semibold">Buat Akun Baru</span>
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN DINAMIS YANG AKAN BERUBAH-UBAH -->
    @yield('content')

    <!-- FOOTER UTAMA (Berlaku untuk semua halaman) -->
    <footer class="bg-white border-top pt-5 pb-4 mt-5">
        <div class="container" style="max-width: 1220px; margin: 0 auto; padding-left: 20px; padding-right: 20px;">
            <div class="row g-4 justify-content-between mb-5">
                
                <div class="col-lg-5 pe-lg-5">
                    <h3 class="fw-bold text-dark mb-1">EVENT<span class="text-primary">FTI</span></h3>
                    <span class="text-uppercase text-secondary small fw-bold d-block mb-3" style="letter-spacing: 1px; font-size: 11px;">EKOSISTEM KOMPETISI DIGITAL</span>
                    
                    <p class="text-muted small mb-4" style="line-height: 1.8;">
                        Platform operasional untuk kejuaraan dan pembinaan teknologi Fakultas Teknologi Informasi dalam satu ekosistem digital yang lebih rapi.
                    </p>
                    
                    <h6 class="fw-bold text-dark text-uppercase small mb-1">Fakultas Teknologi Informasi UMBY</h6>
                    <p class="text-muted small mb-3">KAMPUS 3 UNIVERSITAS MERCU BUANA YOGYAKARTA, KABUPATEN SLEMAN, DI YOGYAKARTA</p>
                    
                    <p class="text-muted small mb-0"><i class="bi bi-envelope text-primary me-2"></i> support@eventfti.id</p>
                    <p class="text-muted small mb-0"><i class="bi bi-whatsapp text-primary me-2"></i> 0822-2703-9899</p>
                </div>
                
                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="fw-bold text-dark mb-4 text-uppercase">Navigasi</h6>
                    <ul class="list-unstyled d-flex flex-column gap-3 text-muted small fw-medium">
                        <li><a href="{{ url('/') }}" class="text-decoration-none text-muted text-hover-primary">Beranda</a></li>
                        <li><a href="{{ url('/kejuaraan') }}" class="text-decoration-none text-muted text-hover-primary">Kejuaraan</a></li>
                        <li><a href="{{ url('/pendaftaran') }}" class="text-decoration-none text-muted text-hover-primary">Pendaftaran</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="fw-bold text-dark mb-4 text-uppercase">Direktori Publik</h6>
                    <ul class="list-unstyled d-flex flex-column gap-3 text-muted small fw-medium">
                        <li><a href="#" class="text-decoration-none text-muted text-hover-primary">Peringkat Nasional</a></li>
                        <li><a href="{{ url('/informasi') }}" class="text-decoration-none text-muted text-hover-primary">Tentang Fakultas</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="fw-bold text-dark mb-4 text-uppercase">Bantuan</h6>
                    <ul class="list-unstyled d-flex flex-column gap-3 text-muted small fw-medium">
                        <li><a href="#" class="text-decoration-none text-muted text-hover-primary">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('login') }}" class="text-decoration-none text-primary fw-bold">Masuk Admin</a></li>
                    </ul>
                </div>

            </div>

            <div class="border-top pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center">
                <p class="text-muted small mb-0 fw-medium">&copy; 2026 @ EventFTI. Support by Fakultas Teknologi Informasi UMBY</p>
                
                <div class="d-flex gap-3 mt-3 mt-md-0 text-muted fs-5">
                    <i class="bi bi-instagram"></i>
                    <i class="bi bi-youtube"></i>
                    <i class="bi bi-globe"></i>
                </div>
            </div>
        </div>
    </footer>

    <!-- TOMBOL MELAYANG -->
    <div class="position-fixed bottom-0 end-0 m-4 d-flex align-items-center gap-2" style="z-index: 1050;">
        <a href="https://wa.me/6282227039899" target="_blank" class="btn btn-success rounded-circle d-flex align-items-center justify-content-center shadow-lg" style="width: 56px; height: 56px; background-color: #2ecc71; border: none;"><i class="bi bi-whatsapp fs-3 text-white"></i></a>
        <a href="#" class="btn btn-danger rounded-3 d-flex align-items-center justify-content-center shadow-lg" style="width: 42px; height: 42px; background-color: #e74c3c; border: none;"><i class="bi bi-arrow-up text-white fs-5"></i></a>
    </div>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>