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
    // 2. LOGIKA WAKTU OTOMATIS & PENGAMBILAN DATA BERANDA
    // ========================================================
    $currentDateSystem = strtotime(date('Y-m-d')); // Mengambil hari ini
@endphp

@extends('layouts.main')

@section('title', 'Beranda')

@section('custom_css')
<style>
    /* CSS Variables & Core Theme Sync */
    :root {
        --primary: #2563EB;
        --primary-dark: #1D4ED8;
        --primary-light: #EFF6FF;
        --accent: #2563EB;
        --text-1: #0F172A;
        --text-2: #334155;
        --text-3: #64748B;
        --bg-soft: #F8FAFC;
        --border: #E2E8F0;
        --radius-card: 24px;
        --radius-pill: 30px;
        --shadow-premium: 0 10px 30px rgba(15, 23, 42, 0.03), 0 1px 3px rgba(15, 23, 42, 0.01);
        --shadow-hover: 0 20px 40px rgba(37, 99, 235, 0.07), 0 1px 8px rgba(15, 23, 42, 0.02);
    }

    /* CONTAINER ULTRA-WIDE */
    .custom-layout-container {
        max-width: 1280px; 
        margin: 0 auto;
        padding-left: 24px;
        padding-right: 24px;
    }

    /* HERO BANNER - Sleek Deep Navy Gradient Mesh */
    .hero-banner {
        background: radial-gradient(circle at 80% 20%, rgba(30, 58, 138, 0.3) 0%, transparent 50%),
                    radial-gradient(circle at 10% 80%, rgba(37, 99, 235, 0.15) 0%, transparent 50%),
                    linear-gradient(to bottom, rgba(15, 23, 42, 0.98), rgba(15, 23, 42, 0.94)), 
                    url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1920&auto=format&fit=crop') no-repeat center center;
        background-size: cover;
        background-attachment: fixed;
        color: white;
        min-height: 85vh; 
        display: flex;
        align-items: center; 
        justify-content: center;
        width: 100%;
        margin: 0;
        position: relative;
        overflow: hidden;
        padding: 100px 0;
    }
    
    .hero-banner::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 100px;
        background: linear-gradient(to top, var(--bg-soft), transparent);
        pointer-events: none;
    }

    .hero-banner h1 {
        font-size: 4rem;
        font-weight: 850 !important;
        letter-spacing: -1.5px;
        line-height: 1.15;
    }
    
    .hero-badge {
        background: rgba(37, 99, 235, 0.15);
        color: #93C5FD;
        border: 1px solid rgba(147, 197, 253, 0.2);
        padding: 8px 18px;
        border-radius: var(--radius-pill);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        display: inline-block;
        margin-bottom: 24px;
    }

    /* CARDS SECTION */
    .section-title {
        font-weight: 800;
        font-size: 32px;
        letter-spacing: -0.8px;
        color: var(--text-1);
    }

    .event-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-card);
        overflow: hidden;
        box-shadow: var(--shadow-premium);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .event-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-hover);
        border-color: rgba(37, 99, 235, 0.15);
    }
    
    .event-img-wrapper {
        position: relative;
        width: 100%;
        height: 220px;
        overflow: hidden;
    }
    .event-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .event-card:hover .event-img-wrapper img {
        transform: scale(1.05);
    }

    .card-badge-container {
        position: absolute;
        top: 16px;
        left: 16px;
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .badge-soft-grade {
        background: rgba(255, 255, 255, 0.95);
        color: var(--text-1);
        font-weight: 800;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 11px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.06);
    }
    .badge-soft-status {
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 11px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.06);
    }
    
    .status-buka { background: #ECFDF5; color: #059669; }
    .status-segera { background: #EFF6FF; color: #2563EB; }
    .status-tutup { background: #F1F5F9; color: #64748B; }

    .event-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-1);
        line-height: 1.4;
        min-height: 50px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 12px;
    }

    .info-pill {
        background-color: var(--bg-soft);
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 18px;
        font-size: 13px;
        color: var(--text-2);
    }

    /* STATISTIK SECTION */
    .stat-section {
        background-color: #F8FAFC;
        padding: 100px 0;
        border-top: 1px solid var(--border);
        border-bottom: 1px solid var(--border);
    }
    
    .stat-card {
        background: #ffffff;
        border-radius: var(--radius-card); 
        padding: 36px 28px;
        box-shadow: var(--shadow-premium);
        border: 1px solid var(--border);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.05);
    }
    
    .stat-icon {
        font-size: 24px;
        color: var(--primary);
        background: var(--primary-light);
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }
    
    .stat-num {
        font-size: 36px;
        font-weight: 800;
        color: var(--text-1);
        margin-bottom: 4px;
        letter-spacing: -1px;
    }

    /* NEWS SECTION */
    .news-card {
        border: 1px solid var(--border);
        background: #ffffff;
        border-radius: var(--radius-card);
        overflow: hidden;
        box-shadow: var(--shadow-premium);
        transition: all 0.3s ease;
    }
    .news-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    /* PARTNERS — Scrolling Marquee */
    .partner-marquee-wrapper {
        overflow: hidden;
        position: relative;
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-premium);
        padding: 0;
    }
    .partner-marquee-wrapper::before,
    .partner-marquee-wrapper::after {
        content: '';
        position: absolute;
        top: 0; bottom: 0;
        width: 100px;
        z-index: 2;
    }
    .partner-marquee-wrapper::before {
        left: 0;
        background: linear-gradient(to right, #ffffff 0%, transparent 100%);
    }
    .partner-marquee-wrapper::after {
        right: 0;
        background: linear-gradient(to left, #ffffff 0%, transparent 100%);
    }
    .partner-marquee-track {
        display: flex;
        width: max-content;
        animation: marqueeScroll 28s linear infinite;
    }
    .partner-marquee-track:hover {
        animation-play-state: paused;
    }
    @keyframes marqueeScroll {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .partner-logo-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 28px 40px;
        white-space: nowrap;
        font-weight: 700;
        font-size: 18px;
        color: var(--text-3);
        transition: color 0.25s;
        cursor: default;
        border-right: 1px solid var(--border);
    }
    .partner-logo-item:hover {
        color: var(--primary);
    }
    .partner-logo-item i {
        font-size: 24px;
        opacity: 0.7;
    }
    .partner-logo-item:hover i {
        opacity: 1;
    }
</style>
@endsection

@section('content')
    {{-- Hero Section --}}
    <header class="hero-banner text-center w-100 position-relative">
        <div class="custom-layout-container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                    <span class="hero-badge">
                        🏫 FAKULTAS TEKNOLOGI INFORMASI UMBY
                    </span>
                    <h1 class="text-white mb-4">
                        Sistem Informasi Manajemen<br><span style="background: linear-gradient(120deg, #60A5FA, #3B82F6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Seminar & Event Akademik</span>
                    </h1>
                    <p class="text-white-50 mb-5 mx-auto" style="font-size: 18px; max-width: 800px; line-height: 1.7;">
                        Manajemen kompetensi, sertifikasi workshop, dan seminar nasional dalam satu platform terpadu untuk ekosistem Fakultas Teknologi Informasi UMBY yang lebih informatif dan berwawasan global.
                    </p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center">
                        <a href="{{ url('/kejuaraan') }}" class="btn btn-primary rounded-pill px-4 py-3 fw-bold shadow" style="background-color: var(--primary); border: none; font-size: 15px;">
                            <i class="bi bi-compass me-2"></i> Jelajahi Event Aktif
                        </a>
                        <a href="{{ url('/informasi') }}" class="btn btn-outline-light rounded-pill px-4 py-3 fw-bold" style="font-size: 15px;">
                            <i class="bi bi-info-circle me-2"></i> Informasi Fakultas Terkini
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Main Events Exploration Section --}}
    <section class="py-5" style="background-color: #ffffff;">
        <div class="custom-layout-container py-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-5 pb-3 border-bottom">
                <div class="mb-3 mb-sm-0">
                    <h2 class="section-title mb-1">Eksplorasi Kejuaraan</h2>
                    <p class="text-muted mb-0">Temukan dan ikuti berbagai kompetisi akademik yang tersedia.</p>
                </div>
                <a href="{{ url('/kejuaraan') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold text-decoration-none" style="font-size:14px;">
                    Lihat Semua Event <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse($featuredEvents as $row)
                    @php
                        // Logika Otomatis Status
                        $tglBuka = strtotime($row['start_date']);
                        $tglBukaMinus7 = strtotime('-7 days', $tglBuka);
                        
                        $isDitutup = false;
                        $isOpened = false;
                        
                        if ($currentDateSystem > $tglBuka) {
                            $isDitutup = true;
                            $statusName = 'Pendaftaran Ditutup';
                            $badgeClass = 'status-tutup';
                        } elseif ($currentDateSystem >= $tglBukaMinus7) {
                            $isOpened = true;
                            $statusName = 'Pendaftaran Dibuka';
                            $badgeClass = 'status-buka';
                        } else {
                            $statusName = 'Pendaftaran Segera';
                            $badgeClass = 'status-segera';
                        }
                    @endphp
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="event-card">
                            <div class="event-img-wrapper">
                                <div class="card-badge-container">
                                    <span class="badge-soft-grade">{{ $row['grade'] }}</span>
                                    <span class="badge-soft-status {{ $badgeClass }}">{{ $statusName }}</span>
                                </div>
                                <img src="{{ $row['image'] }}" alt="{{ $row['title'] }}">
                            </div>
                            
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-3 small fw-semibold text-muted">
                                    <span><i class="bi bi-tag-fill text-primary me-1"></i> {{ $row['category'] ?? 'Kompetisi' }}</span>
                                    <span><i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $row['city'] }}</span>
                                </div>
                                
                                <h5 class="event-title">
                                    {{ $row['title'] }}
                                </h5>
                                
                                <div class="info-pill">
                                    <div class="mb-2"><i class="bi bi-calendar2-event me-2"></i><strong>Pelaksanaan:</strong> {{ date('d M Y', strtotime($row['start_date'])) }}</div>
                                    <div><i class="bi bi-building me-2"></i><strong>Lokasi:</strong> {{ $row['location'] }}</div>
                                </div>
                                
                                <div class="mt-auto d-flex flex-column gap-2 pt-3">
                                    <a href="{{ url('/kejuaraan?id='.$row['id']) }}" class="btn btn-light rounded-pill fw-bold w-100 py-2.5 border" style="font-size:13px; color:var(--text-2);">
                                        <i class="bi bi-eye me-1"></i> Lihat Detail Kejuaraan
                                    </a>
                                    
                                    @if($isDitutup)
                                        <button type="button" class="btn btn-secondary rounded-pill fw-bold w-100 py-2.5" style="font-size:13px; cursor:not-allowed;" disabled>
                                            <i class="bi bi-lock-fill me-1"></i> Pendaftaran Ditutup
                                        </button>
                                    @elseif($isOpened)
                                        <a href="{{ url('/pendaftaran?id=' . $row['id']) }}" class="btn btn-primary rounded-pill fw-bold w-100 py-2.5 shadow-sm" style="background-color: var(--primary); border: none; font-size:13px;">
                                            <i class="bi bi-pencil-square me-1"></i> Daftar Sekarang Juga
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-primary rounded-pill fw-bold w-100 py-2.5 shadow-sm border-0" data-bs-toggle="modal" data-bs-target="#notOpenModalBeranda" style="background-color: var(--primary); font-size:13px;">
                                            <i class="bi bi-pencil-square me-1"></i> Daftar Sekarang Juga
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="text-muted fs-5"><i class="bi bi-calendar-x fs-3 me-2"></i>Belum ada event terdekat saat ini.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Statistik Section --}}
    <section class="stat-section">
        <div class="custom-layout-container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5 pe-lg-4">
                    <span class="badge bg-white text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-bold mb-3" style="font-size: 11px;">SKALA EKOSISTEM</span>
                    <h2 class="section-title mb-4" style="font-size: 36px; line-height: 1.2;">
                        Data Nyata Dari Platform Yang Terus Berkembang
                    </h2>
                    <p class="text-secondary fs-6 mb-4" style="line-height: 1.8;">
                        Setiap angka membantu menggambarkan pertumbuhan komunitas akademik, intensitas event, dan aktivitas pembinaan teknologi informasi yang sedang berjalan di Fakultas Teknologi Informasi UMBY.
                    </p>
                    
                    <div class="bg-white p-4 rounded-4 border border-light shadow-sm">
                        <span class="text-uppercase text-primary fw-bold small d-block mb-1">Misi Kami</span>
                        <h6 class="fw-bold text-dark mb-2">Mendorong Prestasi Mahasiswa Melalui Teknologi</h6>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">Platform menyatukan kejuaraan, pengumuman, ranking, dan jejak partisipasi dalam satu pengalaman publik yang lebih mudah dijelajahi.</p>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4">
                            <div class="stat-card">
                                <div class="stat-icon"><i class="bi bi-building"></i></div>
                                <div class="stat-num">{{ $totalMembers ?? 12 }}</div>
                                <p class="fw-bold text-dark mb-1 small">Total Entitas</p>
                                <p class="text-muted mb-0" style="font-size:11px;">Fakultas, himpunan, dan mitra institusi.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="stat-card">
                                <div class="stat-icon" style="background:#ECFDF5; color:#059669;"><i class="bi bi-people-fill"></i></div>
                                <div class="stat-num">{{ $totalMembers ?? 34 }}</div>
                                <p class="fw-bold text-dark mb-1 small">Total Anggota</p>
                                <p class="text-muted mb-0" style="font-size:11px;">Pengguna terdaftar di ekosistem.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="stat-card">
                                <div class="stat-icon" style="background:#EFF6FF; color:#2563EB;"><i class="bi bi-person-badge-fill"></i></div>
                                <div class="stat-num">{{ $totalParticipants ?? 8 }}</div>
                                <p class="fw-bold text-dark mb-1 small">Total Pendaftar</p>
                                <p class="text-muted mb-0" style="font-size:11px;">Mahasiswa yang mendaftar kejuaraan.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="stat-card">
                                <div class="stat-icon" style="background:#EFF6FF; color:#2563EB;"><i class="bi bi-trophy-fill"></i></div>
                                <div class="stat-num">{{ $totalEvents ?? 8 }}</div>
                                <p class="fw-bold text-dark mb-1 small">Total Kejuaraan</p>
                                <p class="text-muted mb-0" style="font-size:11px;">Event akademik dan sertifikasi.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="stat-card">
                                <div class="stat-icon" style="background:#EEF2F6; color:#475569;"><i class="bi bi-calendar2-check-fill"></i></div>
                                <div class="stat-num">{{ $openRegistrations ?? 2 }}</div>
                                <p class="fw-bold text-dark mb-1 small">Open Registrasi</p>
                                <p class="text-muted mb-0" style="font-size:11px;">Lomba yang membuka pendaftaran.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="stat-card">
                                <div class="stat-icon" style="background:#FEE2E2; color:#EF4444;"><i class="bi bi-camera-video-fill"></i></div>
                                <div class="stat-num">{{ $ongoingEvents ?? 0 }}</div>
                                <p class="fw-bold text-dark mb-1 small">Sedang Berlangsung</p>
                                <p class="text-muted mb-0" style="font-size:11px;">Event aktif hari ini.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- News and Information Section --}}
    <section class="py-5 bg-white">
        <div class="custom-layout-container py-4">
            <div class="d-flex justify-content-between align-items-center mb-5 pb-3">
                <div>
                    <h2 class="section-title mb-1">Berita & Informasi</h2>
                    <p class="text-muted mb-0">Informasi dan agenda terhangat seputar Fakultas.</p>
                </div>
                <a href="{{ url('/informasi') }}" class="btn btn-dark rounded-pill px-4 py-2.5 fw-bold" style="font-size:13px; background:#0F172A; border:none;">
                    Lihat Semua Info
                </a>
            </div>
            <div class="row g-4">
                @foreach($newsData as $id => $item)
                <div class="col-md-4">
                    <div class="news-card h-100 d-flex flex-column">
                        <img src="{{ $item['image'] }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <span class="text-primary small fw-bold d-block mb-2"><i class="bi bi-calendar-event me-2"></i>{{ $item['date'] }}</span>
                            <h5 class="fw-bold text-dark mb-3" style="font-size:16px; line-height:1.4;">{{ $item['title'] }}</h5>
                            <p class="text-muted small mb-4" style="line-height: 1.6;">{{ $item['desc'] }}</p>
                            <a href="{{ url('/informasi?news_id='.$id) }}" class="btn btn-outline-primary rounded-pill mt-auto fw-bold text-decoration-none py-2" style="font-size:12px;">
                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Partners & Sponsors — Infinite Scroll Marquee --}}
    <section class="py-5" style="background-color: #F8FAFC;">
        <div class="custom-layout-container pt-4 pb-0">
            <div class="row align-items-end mb-5">
                <div class="col-lg-7">
                    <span class="badge bg-white text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-bold mb-3" style="font-size: 11px; letter-spacing: 0.5px;">MITRA & KOLABORASI</span>
                    <h2 class="section-title">Didukung oleh Institusi Terbaik</h2>
                    <p class="text-muted mb-0" style="font-size: 14px; line-height: 1.7;">
                        Kemitraan strategis ini membantu ekosistem pembinaan, sertifikasi keahlian teknologi, dan daya saing global berjalan profesional.
                    </p>
                </div>
                <div class="col-lg-5 text-end d-none d-lg-block">
                    <span class="text-muted" style="font-size: 13px;">{{ count([1,2,3,4,5,6]) }}+ institusi bergabung bersama kami</span>
                </div>
            </div>
        </div>

        {{-- Full-width Marquee --}}
        <div class="custom-layout-container pb-4">
            <div class="partner-marquee-wrapper">
            <div class="partner-marquee-track">
                {{-- Set 1 —————————————————————————————————————— --}}
                <div class="partner-logo-item"><i class="bi bi-google text-danger"></i> Google</div>
                <div class="partner-logo-item"><i class="bi bi-microsoft text-primary"></i> Microsoft</div>
                <div class="partner-logo-item"><i class="bi bi-lightning-charge-fill text-success"></i> Telkomsel</div>
                <div class="partner-logo-item"><i class="bi bi-amazon text-warning"></i> Amazon AWS</div>
                <div class="partner-logo-item"><i class="bi bi-building text-info"></i> UMBY</div>
                <div class="partner-logo-item"><i class="bi bi-ubuntu text-danger"></i> Canonical Ubuntu</div>
                <div class="partner-logo-item"><i class="bi bi-github"></i> GitHub</div>
                <div class="partner-logo-item"><i class="bi bi-stripe text-primary"></i> Kominfo RI</div>
                <div class="partner-logo-item"><i class="bi bi-cpu-fill text-purple" style="color:#7C3AED;"></i> Intel</div>
                <div class="partner-logo-item"><i class="bi bi-broadcast-pin text-danger"></i> Dicoding</div>
                {{-- Set 2 (duplikat untuk seamless loop) --}}
                <div class="partner-logo-item"><i class="bi bi-google text-danger"></i> Google</div>
                <div class="partner-logo-item"><i class="bi bi-microsoft text-primary"></i> Microsoft</div>
                <div class="partner-logo-item"><i class="bi bi-lightning-charge-fill text-success"></i> Telkomsel</div>
                <div class="partner-logo-item"><i class="bi bi-amazon text-warning"></i> Amazon AWS</div>
                <div class="partner-logo-item"><i class="bi bi-building text-info"></i> UMBY</div>
                <div class="partner-logo-item"><i class="bi bi-ubuntu text-danger"></i> Canonical Ubuntu</div>
                <div class="partner-logo-item"><i class="bi bi-github"></i> GitHub</div>
                <div class="partner-logo-item"><i class="bi bi-stripe text-primary"></i> Kominfo RI</div>
                <div class="partner-logo-item"><i class="bi bi-cpu-fill" style="color:#7C3AED;"></i> Intel</div>
                <div class="partner-logo-item"><i class="bi bi-broadcast-pin text-danger"></i> Dicoding</div>
            </div>{{-- end marquee-track --}}
            </div>{{-- end partner-marquee-wrapper --}}
        </div>{{-- end custom-layout-container --}}
    </section>

    {{-- Not Open Registration Modal --}}
    <div class="modal fade" id="notOpenModalBeranda" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content rounded-4 border-0 shadow text-center p-2">
                <div class="modal-body p-4">
                    <div class="text-warning mb-3" style="font-size: 3rem; line-height: 1;"><i class="bi bi-exclamation-circle-fill"></i></div>
                    <h5 class="fw-bold text-dark mb-2">Pendaftaran Belum Dibuka</h5>
                    <p class="text-muted small mb-4">Event ini masih dalam persiapan. Pendaftaran akan segera dibuka H-7 sebelum pelaksanaan.</p>
                    <button type="button" class="btn btn-light border w-100 rounded-pill fw-bold text-secondary" data-bs-dismiss="modal">Saya Mengerti</button>
                </div>
            </div>
        </div>
    </div>
@endsection