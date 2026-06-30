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
    <!-- Custom Style Yang Dipakai Bersama -->
    <style>
        :root {
            --primary-blue: #0d6efd;
            --btn-orange: #f39c12;
        }
        .navbar {
            background-color: #1a1a1a !important;
            padding: 15px 0;
        }
        .btn-orange {
            background-color: var(--btn-orange);
            color: white;
            font-weight: 600;
            border-radius: 8px;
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
                <div class="d-flex align-items-center gap-2">
                    <a href="#" class="text-white text-decoration-none me-2 btn btn-link small">Masuk</a>
                    <a href="{{ url('/pendaftaran') }}" class="btn btn-orange px-3 py-1.5 text-uppercase small">Daftar</a>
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
                        <li><a href="#" class="text-decoration-none text-primary fw-bold">Masuk Admin</a></li>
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
</body>
</html>