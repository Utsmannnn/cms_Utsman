@php
    // ========================================================
    // 1. DATA BERITA (Untuk section Berita di bawah)
    // ========================================================
    $newsData = [
        1 => [
            'title' => 'Jadwal Pendaftaran dan Pelaksanaan Kompetisi Internal FTI Periode I',
            'date' => '26 Juni 2026',
            'desc' => 'Pendaftaran kompetisi akademik internal mahasiswa lingkungan kampus UMBY telah resmi dibuka.',
            'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=600'
        ],
        2 => [
            'title' => 'Jadwal Ujian Sertifikasi Internasional (Oracle & Cisco) Tahun 2026',
            'date' => '25 Juni 2026',
            'desc' => 'Informasi pelaksanaan sertifikasi profesional tingkat internasional zona Jawa Tengah.',
            'image' => 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?q=80&w=600'
        ],
        3 => [
            'title' => 'Jadwal Penyesuaian/Susulan Praktikum Tambahan Mahasiswa FTI',
            'date' => '24 Juni 2026',
            'desc' => 'Bagi kelompok kelas yang mengalami kendala teknis pada minggu lalu, jadwal susulan telah diterbitkan.',
            'image' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=600'
        ]
    ];

    // ========================================================
    // 2. DATA KEJUARAAN (Sinkron dengan halaman Kejuaraan)
    // ========================================================
    $allEvents = [
        [
            'id' => 1,
            'title' => 'INTERNATIONAL COMPUTING COMPETITION FTI SERIES 1 : YOGYAKARTA',
            'location' => 'LAB ICT KAMPUS 3 UMBY',
            'city' => 'YOGYAKARTA',
            'start_date' => '2026-07-03', 
            'status_time' => 'Akan Datang',
            'grade' => 'GRADE A',
            'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=400&auto=format&fit=crop'
        ],
        [
            'id' => 2,
            'title' => 'NATIONAL UI/UX DESIGN CHAMPIONSHIP SIMPBTI SERIES 2 : SLEMAN',
            'location' => 'AULA UTAMA MERCU BUANA',
            'city' => 'SLEMAN',
            'start_date' => '2026-06-28', 
            'status_time' => 'Akan Datang',
            'grade' => 'GRADE B',
            'image' => 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?q=80&w=400&auto=format&fit=crop'
        ],
        [
            'id' => 3,
            'title' => 'HACKATHON DEEP LEARNING & AI INNOVATION SERIES 3 : BANDUNG',
            'location' => 'TELECOMMUNICATION CONVENTION HALL',
            'city' => 'BANDUNG',
            'start_date' => '2026-07-18', 
            'status_time' => 'Akan Datang',
            'grade' => 'GRADE A',
            'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?q=80&w=400&auto=format&fit=crop'
        ],
        [
            'id' => 4,
            'title' => 'DATABASE ADMINISTRATION COMPETITION FTI SERIES 4 : JAKARTA',
            'location' => 'GREGORIOUS HALL KAMPUS UTAMA',
            'city' => 'JAKARTA',
            'start_date' => '2026-07-25', 
            'status_time' => 'Akan Datang',
            'grade' => 'GRADE B',
            'image' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=400&auto=format&fit=crop'
        ],
        [
            'id' => 5,
            'title' => 'EXTREME PROGRAMMING SPEED CODING CHALLENGE SERIES 5 : SURABAYA',
            'location' => 'DOCK DIGITAL ARENA',
            'city' => 'SURABAYA',
            'start_date' => '2026-06-25', 
            'status_time' => 'Akan Datang',
            'grade' => 'GRADE A',
            'image' => 'https://images.unsplash.com/photo-1605810230434-7631ac76ec81?q=80&w=400&auto=format&fit=crop'
        ]
    ];

    // ========================================================
    // 3. LOGIKA WAKTU OTOMATIS & PENGAMBILAN DATA BERANDA
    // ========================================================
    $currentDateSystem = strtotime(date('Y-m-d')); // Mengambil hari ini
    
    // Ambil 3 event pertama saja untuk ditampilkan di Beranda
    $featuredEvents = array_slice($allEvents, 0, 3);
@endphp

@extends('layouts.main')

@section('title', 'Beranda')

@section('custom_css')
<style>
    /* CONTAINER ULTRA-WIDE */
    .custom-layout-container {
        max-width: 1440px; 
        margin: 0 auto;
        padding-left: 32px;
        padding-right: 32px;
    }

    /* HERO BANNER */
    .hero-banner {
        background: linear-gradient(rgba(10, 37, 64, 0.85), rgba(10, 37, 64, 0.9)), 
                    url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1920&auto=format&fit=crop') no-repeat center center;
        background-size: cover;
        color: white;
        min-height: 100vh; 
        display: flex;
        align-items: center; 
        justify-content: center;
        width: 100%;
        margin: 0;
        position: relative;
    }
    
    .hero-banner h1 {
        font-size: 5.5rem;
        font-weight: 900 !important;
        letter-spacing: -1.5px;
        line-height: 1.1;
    }

    /* EVENT CARD GRID */
    .grid-event-card {
        border: 1px solid #f1f5f9;
        border-radius: 32px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        background: #ffffff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .grid-event-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(13, 110, 253, 0.08); 
    }
    .poster-wrapper {
        position: relative;
        width: 100%;
        height: 100%;
        min-height: 420px; 
    }
    .poster-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
    }
    .status-badge-container {
        position: absolute;
        top: 24px;
        left: 24px;
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .event-title-text {
        font-size: 24px; 
        line-height: 1.3;
        height: 62px; 
        overflow: hidden; 
        display: -webkit-box; 
        -webkit-line-clamp: 2; 
        -webkit-box-orient: vertical; 
        letter-spacing: -0.5px;
    }
    .event-info-box {
        background-color: #f8fafc;
        border-radius: 16px;
        padding: 20px;
    }
    
    /* Tombol Aksi */
    .btn-action-outline {
        border: 2px solid #e2e8f0;
        color: #475569;
        font-weight: 700;
        border-radius: 30px;
        padding: 12px 28px;
        font-size: 16px;
        background: transparent;
    }
    .btn-action-outline:hover {
        background: #f8fafc;
        color: #0f172a;
    }
    .btn-action-primary {
        background-color: #0d6efd; 
        color: #ffffff;
        font-weight: 800;
        border-radius: 30px;
        padding: 12px 36px;
        font-size: 16px;
        border: none;
    }
    .btn-action-primary:hover {
        background-color: #0b5ed7;
        color: #ffffff;
    }

    /* STATISTIK SECTION */
    .stat-section {
        background-color: #f8fafc;
        padding: 120px 0;
    }
    .stat-title-large {
        font-size: 64px;
        font-weight: 900 !important;
        line-height: 1.1;
        letter-spacing: -2px;
        color: #0f172a;
    }
    .stat-title-large span {
        color: #0d6efd; 
    }
    .stat-box-modern {
        background: #ffffff;
        border-radius: 32px; 
        padding: 40px 32px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        height: 100%;
        border: 1px solid #f1f5f9;
        transition: transform 0.3s ease;
    }
    .stat-box-modern:hover {
        transform: translateY(-5px);
    }
    .stat-box-modern i {
        font-size: 26px;
        color: #0d6efd;
        background: #eff6ff;
        padding: 14px;
        border-radius: 16px;
        display: inline-block;
        margin-bottom: 24px;
    }
    .stat-box-modern h2 {
        font-size: 42px;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 12px;
        letter-spacing: -1px;
    }

    /* PARTNER SECTION */
    .partner-pill-container {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 40px;
        padding: 50px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    }
</style>
@endsection

@section('content')
    <header class="hero-banner text-center w-100 position-relative">
        <div class="custom-layout-container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                    <span class="text-uppercase text-info small tracking-wider d-block mb-3" style="font-weight: 800; font-size: 16px; letter-spacing: 2px;">
                        Pusat Pengembangan Sains & Teknologi FTI
                    </span>
                    <h1 class="text-white mb-4">
                        Sistem Informasi Manajemen<br>Seminar & Event Akademik
                    </h1>
                    <p class="text-white-50 mb-5 mx-auto" style="font-size: 20px; max-width: 900px;">
                        Manajemen kompetensi, sertifikasi workshop, dan seminar nasional dalam satu platform terpadu untuk ekosistem Fakultas Teknologi Informasi UMBY yang lebih informatif dan berwawasan global.
                    </p>
                    <div class="d-flex gap-3 justify-content-center">
                        <a href="{{ url('/kejuaraan') }}" class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow-sm fs-5 text-white">
                            Jelajahi Event Aktif
                        </a>
                        <a href="{{ url('/informasi') }}" class="btn btn-outline-light rounded-pill px-5 py-3 fw-bold fs-5">
                            Informasi Fakultas Terkini
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="py-5" style="background-color: #ffffff; padding-top: 100px !important;">
        <div class="container py-5 mt-4">
            <div class="d-flex justify-content-between align-items-end mb-4 pb-2 border-bottom">
                <div>
                    <h2 class="fw-bold text-dark mb-1" style="font-size: 32px; letter-spacing: -1px;">Eksplorasi Kejuaraan</h2>
                    <p class="text-muted mb-0">Temukan dan ikuti berbagai kompetisi akademik yang tersedia.</p>
                </div>
                <a href="{{ url('/kejuaraan') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold d-none d-md-inline-block">
                    Lihat Semua Event <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

            <div class="row g-4">
                @foreach($featuredEvents as $row)
                    @php
                        // Logika Otomatis Status
                        $tglBuka = strtotime($row['start_date']);
                        $tglBukaMinus7 = strtotime('-7 days', $tglBuka);
                        
                        $isDitutup = false;
                        $isOpened = false;
                        
                        if ($currentDateSystem > $tglBuka) {
                            $isDitutup = true;
                            $statusName = 'Pendaftaran Ditutup';
                            $badgeClass = 'bg-secondary text-white';
                        } elseif ($currentDateSystem >= $tglBukaMinus7) {
                            $isOpened = true;
                            $statusName = 'Pendaftaran Dibuka';
                            $badgeClass = 'bg-success text-white';
                        } else {
                            $statusName = 'Pendaftaran Segera';
                            $badgeClass = 'bg-warning text-dark';
                        }
                    @endphp
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative" style="transition: transform 0.3s ease;">
                            
                            <div class="position-absolute top-0 start-0 m-3 z-2 d-flex flex-column gap-2">
                                <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-bold shadow-sm" style="font-size: 11px;">{{ $row['grade'] }}</span>
                                <span class="badge {{ $badgeClass }} px-3 py-2 rounded-pill fw-bold shadow-sm" style="font-size: 11px;">{{ $statusName }}</span>
                            </div>

                            <img src="{{ $row['image'] }}" class="card-img-top" style="height: 240px; object-fit: cover;">
                            
                            <div class="card-body p-4 d-flex flex-column bg-white">
                                <div class="d-flex justify-content-between align-items-center mb-3 small fw-bold">
                                    <span class="text-primary"><i class="bi bi-clock-history me-1"></i> {{ $row['status_time'] }}</span>
                                    <span class="text-muted"><i class="bi bi-geo-alt-fill me-1"></i> {{ $row['city'] }}</span>
                                </div>
                                
                                <h5 class="fw-bold text-dark mb-3" style="min-height: 52px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.4;">
                                    {{ $row['title'] }}
                                </h5>
                                
                                <p class="text-muted small mb-4 text-truncate"><i class="bi bi-building me-2"></i>{{ $row['location'] }}</p>
                                
                                <div class="mt-auto d-flex flex-column gap-2">
                                    <a href="{{ url('/kejuaraan?id='.$row['id']) }}" class="btn btn-outline-secondary rounded-pill fw-bold w-100 py-2">
                                        Cek Detail Kejuaraan
                                    </a>
                                    
                                    @if($isDitutup)
                                        <button type="button" class="btn btn-secondary rounded-pill fw-bold w-100 py-2" data-bs-toggle="modal" data-bs-target="#closedModalBeranda">
                                            Pendaftaran Ditutup
                                        </button>
                                    @elseif($isOpened)
                                        <a href="{{ url('/pendaftaran?id=' . $row['id']) }}" class="btn btn-primary rounded-pill fw-bold w-100 py-2 shadow-sm" style="background-color: #0d6efd;">
                                            Daftar Sekarang Juga
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-primary rounded-pill fw-bold w-100 py-2 shadow-sm border-0" data-bs-toggle="modal" data-bs-target="#notOpenModalBeranda" style="background-color: #0d6efd;">
                                            Daftar Sekarang Juga
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="text-center mt-4 d-block d-md-none">
                <a href="{{ url('/kejuaraan') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold w-100">Lihat Semua Event</a>
            </div>
        </div>

        <div class="modal fade" id="closedModalBeranda" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content rounded-4 border-0 shadow text-center p-2">
                    <div class="modal-body p-4">
                        <div class="text-danger mb-3" style="font-size: 3.5rem; line-height: 1;"><i class="bi bi-x-circle-fill"></i></div>
                        <h5 class="fw-bold text-dark mb-2">Pendaftaran Ditutup</h5>
                        <p class="text-muted small mb-4">Maaf, event ini sudah terlaksana atau masa pendaftarannya telah berakhir.</p>
                        <button type="button" class="btn btn-light border w-100 rounded-pill fw-bold text-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="notOpenModalBeranda" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content rounded-4 border-0 shadow text-center p-2">
                    <div class="modal-body p-4">
                        <div class="text-warning mb-3" style="font-size: 3.5rem; line-height: 1;"><i class="bi bi-exclamation-circle-fill"></i></div>
                        <h5 class="fw-bold text-dark mb-2">Pendaftaran Belum Dibuka</h5>
                        <p class="text-muted small mb-4">Event ini masih dalam tahap persiapan. Pendaftaran akan segera dibuka H-7 sebelum pelaksanaan.</p>
                        <button type="button" class="btn btn-light border w-100 rounded-pill fw-bold text-secondary" data-bs-dismiss="modal">Saya Mengerti</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="stat-section border-top border-bottom">
        <div class="custom-layout-container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5 pe-lg-5">
                    <span class="badge bg-white text-primary border border-primary px-3 py-2 rounded-pill fw-bold mb-4" style="letter-spacing: 1px;">SKALA EKOSISTEM</span>
                    <h1 class="stat-title-large mb-4">
                        Data nyata dari <span class="text-primary">platform yang terus berkembang</span>
                    </h1>
                    <p class="text-muted fs-5 mb-5" style="line-height: 1.8;">
                        Setiap angka membantu menggambarkan pertumbuhan komunitas akademik, intensitas event, dan aktivitas pembinaan teknologi informasi yang sedang berjalan.
                    </p>
                    
                    <div class="bg-white p-5 rounded-4 shadow-sm border border-light">
                        <span class="text-uppercase text-primary fw-bold small d-block mb-2" style="letter-spacing: 1px;">RINGKASAN PLATFORM</span>
                        <h4 class="fw-bold text-dark mb-3">Ekosistem yang bergerak dari mahasiswa hingga tingkat nasional.</h4>
                        <p class="text-muted fs-6 mb-0" style="line-height: 1.6;">Platform menyatukan kejuaraan, pengumuman, ranking, dan jejak partisipasi dalam satu pengalaman publik yang lebih mudah dijelajahi.</p>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4">
                            <div class="stat-box-modern">
                                <i class="bi bi-building"></i>
                                <h2>1.736</h2>
                                <p class="fw-bold text-dark mb-2 fs-5">Total Entitas</p>
                                <p class="text-muted small mb-0">Komunitas akademik yang tercatat di sistem.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="stat-box-modern">
                                <i class="bi bi-people-fill"></i>
                                <h2>35.891</h2>
                                <p class="fw-bold text-dark mb-2 fs-5">Total Anggota</p>
                                <p class="text-muted small mb-0">Pengguna aktif dalam ekosistem pembinaan.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="stat-box-modern">
                                <i class="bi bi-person-badge-fill"></i>
                                <h2>29.763</h2>
                                <p class="fw-bold text-dark mb-2 fs-5">Total Peserta</p>
                                <p class="text-muted small mb-0">Peserta yang ikut tumbuh bersama platform.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="stat-box-modern">
                                <i class="bi bi-trophy-fill"></i>
                                <h2>29</h2>
                                <p class="fw-bold text-dark mb-2 fs-5">Total Kejuaraan</p>
                                <p class="text-muted small mb-0">Event yang terdokumentasi dan bisa dijelajahi.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="stat-box-modern">
                                <i class="bi bi-calendar2-check-fill"></i>
                                <h2>14</h2>
                                <p class="fw-bold text-dark mb-2 fs-5">Open Registrasi</p>
                                <p class="text-muted small mb-0">Kejuaraan yang sedang membuka pendaftaran.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="stat-box-modern">
                                <i class="bi bi-camera-video-fill"></i>
                                <h2>0</h2>
                                <p class="fw-bold text-dark mb-2 fs-5">Sedang Berlangsung</p>
                                <p class="text-muted small mb-0">Event aktif yang dapat dipantau saat ini.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white" style="padding-top: 100px !important; padding-bottom: 100px !important;">
        <div class="custom-layout-container">
            <div class="d-flex justify-content-between align-items-center mb-5 pb-3">
                <h2 class="fw-bold text-dark mb-0">Berita & Informasi</h2>
                <a href="{{ url('/informasi') }}" class="btn btn-dark text-white rounded-pill px-5 py-3 fw-bold shadow-sm fs-5">
                    Lihat semua info Fakultas
                </a>
            </div>
            <div class="row g-4">
                @foreach($newsData as $id => $item)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="{{ $item['image'] }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4">
                            <span class="text-primary small fw-bold d-block mb-2">{{ $item['date'] }}</span>
                            <h5 class="fw-bold text-dark mb-3" style="min-height: 48px;">{{ $item['title'] }}</h5>
                            <p class="text-muted small mb-4">{{ $item['desc'] }}</p>
                            <a href="{{ url('/informasi?news_id='.$id) }}" class="btn btn-outline-primary rounded-pill btn-sm fw-bold">Baca Selengkapnya →</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-5" style="background-color: #f8fafc; padding-top: 120px !important; padding-bottom: 120px !important;">
        <div class="custom-layout-container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-7">
                    <span class="badge bg-white text-primary border border-primary px-3 py-2 rounded-pill fw-bold mb-4" style="letter-spacing: 1px;">MITRA & KOLABORASI</span>
                    <h1 class="stat-title-large">
                        Didukung oleh <span class="text-primary">institusi dan partner</span> yang bertumbuh bersama
                    </h1>
                </div>
                <div class="col-lg-5 mt-4 mt-lg-0">
                    <p class="text-muted fs-5 mb-0" style="line-height: 1.8;">
                        Kolaborasi yang sehat membantu event, pembinaan, dan distribusi informasi berjalan lebih profesional di seluruh lapisan ekosistem. Partner ditampilkan dalam rotasi agar pengunjung dapat mengenali institusi yang ikut mendukung perjalanan platform.
                    </p>
                </div>
            </div>

            <div class="partner-pill-container mt-5">
                <div class="row row-cols-2 row-cols-md-5 g-4 align-items-center text-center">
                    <div class="col"><h3 class="fw-bold text-muted mb-0"><i class="bi bi-google me-2"></i>Google</h3></div>
                    <div class="col"><h3 class="fw-bold text-muted mb-0"><i class="bi bi-microsoft me-2"></i>Microsoft</h3></div>
                    <div class="col"><h3 class="fw-bold text-dark mb-0 fs-1"><i class="bi bi-lightning-charge-fill text-primary me-2"></i>Telkomsel</h3></div>
                    <div class="col"><h3 class="fw-bold text-muted mb-0"><i class="bi bi-amazon me-2"></i>AWS</h3></div>
                    <div class="col"><h3 class="fw-bold text-muted mb-0"><i class="bi bi-building me-2"></i>Pertamina</h3></div>
                </div>
            </div>
        </div>
    </section>
@endsection