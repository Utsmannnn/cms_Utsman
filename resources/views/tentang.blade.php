@extends('layouts.main')

@section('title', 'Tentang Fakultas - EventFTI')

@section('custom_css')
<style>
    :root {
        --primary: #2563EB;
        --primary-light: #EFF6FF;
        --border: #E2E8F0;
        --radius-card: 24px;
        --text-1: #0F172A;
        --text-2: #475569;
        --shadow-premium: 0 10px 30px rgba(15, 23, 42, 0.03);
    }

    /* Layout Ramping & Elegan */
    .faculty-container {
        max-width: 1140px; /* Ukuran pas, besar tapi tidak melebar ke ujung layar */
        margin: 0 auto;
        padding-left: 24px;
        padding-right: 24px;
    }

    /* Typografi & Aksen */
    .section-subtitle {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 1.5px;
        color: var(--primary);
        text-transform: uppercase;
        display: block;
        margin-bottom: 8px;
    }
    .section-title {
        font-size: 36px;
        font-weight: 900;
        color: var(--text-1);
        line-height: 1.2;
        letter-spacing: -0.5px;
    }

    /* Card Styling */
    .info-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-card);
        padding: 40px;
        box-shadow: var(--shadow-premium);
        height: 100%;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(37, 99, 235, 0.08);
    }
    
    .icon-box {
        width: 64px;
        height: 64px;
        background-color: var(--primary-light);
        color: var(--primary);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-bottom: 24px;
    }

    /* List Styling */
    .custom-list {
        list-style: none;
        padding-left: 0;
    }
    .custom-list li {
        position: relative;
        padding-left: 32px;
        margin-bottom: 16px;
        color: var(--text-2);
        line-height: 1.7;
    }
    .custom-list li::before {
        content: "\F26A"; /* Bootstrap icon check-circle-fill */
        font-family: "bootstrap-icons";
        position: absolute;
        left: 0;
        top: 2px;
        color: var(--primary);
        font-size: 18px;
    }
</style>
@endsection

@section('content')
<div class="bg-light py-5">
    <div class="faculty-container py-4">
        
        <!-- HEADER UTAMA -->
        <div class="row align-items-center mb-5 pb-4 border-bottom">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <h1 class="fw-bold text-dark mb-3" style="font-size: 48px; letter-spacing: -1px;">Profil Lengkap Fakultas</h1>
                <p class="text-muted fs-5" style="line-height: 1.8;">
                    Fakultas Teknologi Informasi Universitas Mercu Buana Yogyakarta (FTI UMBY) didirikan dengan tujuan menghasilkan sarjana yang profesional, berintegritas, dan inovatif. Kami menyelaraskan kurikulum pendidikan tinggi dengan kompetensi esensial yang dibutuhkan oleh industri digital modern.
                </p>
                <a href="https://fti.mercubuana-yogya.ac.id/" target="_blank" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold mt-2">
                    <i class="bi bi-box-arrow-up-right me-2"></i> Kunjungi Website Resmi FTI UMBY
                </a>
            </div>
            <div class="col-lg-5 text-center">
                <div class="p-5 bg-white rounded-4 shadow-sm border border-light">
                    <i class="bi bi-mortarboard-fill text-primary" style="font-size: 80px;"></i>
                    <h3 class="fw-bold text-dark mt-3">FTI UMBY</h3>
                    <p class="text-muted small mb-0">Terakreditasi & Tersertifikasi Nasional</p>
                </div>
            </div>
        </div>

        <!-- VISI & MISI -->
        <div class="row g-4 mb-5">
            <div class="col-md-5">
                <div class="info-card bg-primary text-white border-0" style="background: linear-gradient(135deg, #0d6efd, #0a58ca);">
                    <div class="icon-box bg-white text-primary shadow-sm">
                        <i class="bi bi-eye-fill"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Visi</h3>
                    <p class="fs-6 mb-0" style="line-height: 1.8; opacity: 0.9;">
                        Menjadi Fakultas Teknologi Informasi yang unggul, berdaya saing nasional, dan berwawasan global dalam pengembangan ilmu pengetahuan dan teknologi berlandaskan nilai-nilai kewirausahaan pada tahun 2030.
                    </p>
                </div>
            </div>
            <div class="col-md-7">
                <div class="info-card">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="icon-box mb-0"><i class="bi bi-bullseye"></i></div>
                        <h3 class="fw-bold text-dark mb-0">Misi</h3>
                    </div>
                    <ul class="custom-list mb-0">
                        <li>Menyelenggarakan pendidikan dan pengajaran yang berkualitas di bidang teknologi informasi untuk menghasilkan lulusan yang kompeten dan berjiwa *technopreneur*.</li>
                        <li>Melaksanakan penelitian dan pengkajian ilmiah inovatif yang berkontribusi nyata pada perkembangan teknologi industri global.</li>
                        <li>Menyelenggarakan pengabdian masyarakat berbasis pemanfaatan teknologi informasi guna meningkatkan kesejahteraan dan produktivitas masyarakat.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- PROGRAM STUDI -->
        <div class="mb-5 pt-4">
            <span class="section-subtitle">Pilihan Akademik</span>
            <h2 class="section-title mb-4">Program Studi Pilihan</h2>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="info-card border-top border-4 border-info">
                        <h4 class="fw-bold text-dark mb-3">S1 - Informatika</h4>
                        <p class="text-muted mb-0" style="line-height: 1.7;">
                            Fokus pada pengembangan rekayasa perangkat lunak dengan metode mutakhir seperti *Extreme Programming* (XP), keamanan siber (*cyber security*), arsitektur jaringan komputer, serta optimalisasi algoritma pemrograman.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-card border-top border-4 border-primary">
                        <h4 class="fw-bold text-dark mb-3">S1 - Sistem Informasi</h4>
                        <p class="text-muted mb-0" style="line-height: 1.7;">
                            Menitikberatkan pada tata kelola data bisnis, perancangan basis data, arsitektur informasi korporat, hingga pemanfaatan model *Deep Learning* dan Kecerdasan Buatan Terapan untuk inovasi digitalisasi bisnis.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- FOKUS RISET & INOVASI -->
        <div class="mb-5 pt-4">
            <div class="row align-items-center mb-4">
                <div class="col-lg-8">
                    <span class="section-subtitle">Pengembangan Keilmuan</span>
                    <h2 class="section-title">Fokus Riset & Inovasi</h2>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="p-4 bg-white rounded-4 border">
                        <div class="text-primary mb-3 fs-3"><i class="bi bi-cpu-fill"></i></div>
                        <h6 class="fw-bold text-dark mb-2">Artificial Intelligence (AI)</h6>
                        <p class="text-muted small mb-0">Penelitian mendalam terkait *Convolutional Neural Network* (CNN) untuk klasifikasi citra digital dan otomatisasi industri.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="p-4 bg-white rounded-4 border">
                        <div class="text-primary mb-3 fs-3"><i class="bi bi-lightbulb-fill"></i></div>
                        <h6 class="fw-bold text-dark mb-2">Inovasi Teknologi Pendidikan</h6>
                        <p class="text-muted small mb-0">Pengembangan platform pembelajaran digital dan infrastruktur inovasi pendidikan yang adaptif terhadap era Society 5.0.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="p-4 bg-white rounded-4 border">
                        <div class="text-primary mb-3 fs-3"><i class="bi bi-shop"></i></div>
                        <h6 class="fw-bold text-dark mb-2">Digital Entrepreneurship</h6>
                        <p class="text-muted small mb-0">Integrasi teknologi informasi dengan strategi pengembangan identitas visual dan *branding* digital untuk produk lokal/kriya.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- FASILITAS LABORATORIUM -->
        <div class="pt-4 pb-5">
            <div class="info-card bg-dark text-white border-0 text-center p-5" style="background-image: url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1920&auto=format&fit=crop'); background-size: cover; background-position: center; position: relative; z-index: 1;">
                <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(15, 23, 42, 0.85); border-radius: 24px; z-index: -1;"></div>
                
                <span class="text-uppercase text-info small fw-bold mb-2 d-block" style="letter-spacing: 2px;">Infrastruktur Penunjang</span>
                <h2 class="fw-bold mb-5">Fasilitas Laboratorium Modern</h2>
                
                <div class="row justify-content-center g-4 text-start">
                    <div class="col-md-4">
                        <div class="d-flex gap-3">
                            <i class="bi bi-display text-info fs-3"></i>
                            <div>
                                <h6 class="fw-bold text-white mb-1">Lab Komputasi Dasar</h6>
                                <p class="text-white-50 small mb-0">Fasilitas utama untuk praktikum algoritma, pemrograman dasar, dan basis data terpusat.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex gap-3">
                            <i class="bi bi-robot text-info fs-3"></i>
                            <div>
                                <h6 class="fw-bold text-white mb-1">Lab Kecerdasan Buatan</h6>
                                <p class="text-white-50 small mb-0">Dilengkapi komputasi tinggi untuk pemrosesan citra digital, *machine learning*, dan riset AI.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex gap-3">
                            <i class="bi bi-hdd-network text-info fs-3"></i>
                            <div>
                                <h6 class="fw-bold text-white mb-1">Lab Jaringan & Keamanan</h6>
                                <p class="text-white-50 small mb-0">Infrastruktur server mikrotik dan *cisco* untuk praktikum topologi dan keamanan siber.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection