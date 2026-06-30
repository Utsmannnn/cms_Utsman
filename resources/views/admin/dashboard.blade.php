<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - EventFTI</title>
    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f6f9;
            overflow-x: hidden;
        }
        
        /* =======================================================================
           1. LAYOUT WRAPPER UTAMA
           ======================================================================= */
        .admin-wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            min-height: 100vh;
        }

        /* =======================================================================
           2. SIDEBAR KIRI (Berdasarkan Referensi Gambar)
           ======================================================================= */
        .sidebar {
            min-width: 280px;
            max-width: 280px;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }
        .sidebar-brand {
            padding: 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar-brand i { font-size: 28px; color: #0d6efd; }
        .sidebar-brand span { font-weight: 800; font-size: 22px; color: #0f172a; letter-spacing: -0.5px; }
        
        .sidebar-menu-container {
            padding: 16px 0;
            flex-grow: 1;
            overflow-y: auto;
        }
        
        /* Kategori Menu (Meniru gaya blok kuning di referensi, tapi dibuat lebih modern/soft) */
        .menu-category {
            background-color: #f8fafc;
            color: #64748b;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 12px 24px;
            margin-top: 12px;
            margin-bottom: 8px;
            border-left: 4px solid #cbd5e1;
        }

        .menu-item {
            padding: 12px 24px 12px 28px;
            color: #475569;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 16px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.2s ease;
        }
        .menu-item:hover {
            color: #0d6efd;
            background-color: #f8fafc;
        }
        .menu-item i { font-size: 20px; }
        
        /* Item Aktif */
        .menu-item.active {
            color: #0d6efd;
            background-color: #eff6ff;
            border-right: 4px solid #0d6efd;
        }

        /* =======================================================================
           3. KONTEN UTAMA & NAVBAR ATAS
           ======================================================================= */
        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            width: calc(100% - 280px);
        }
        
        .top-navbar {
            background: #ffffff;
            padding: 16px 32px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .search-bar {
            background: #f1f5f9;
            border-radius: 8px;
            padding: 8px 16px;
            display: flex;
            align-items: center;
            width: 400px;
        }
        .search-bar input {
            border: none;
            background: transparent;
            outline: none;
            margin-left: 10px;
            width: 100%;
            font-size: 14px;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }
        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        /* =======================================================================
           4. AREA KONTEN DASHBOARD
           ======================================================================= */
        .content-area {
            padding: 32px;
            flex-grow: 1;
        }
        .stat-card-admin {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }
    </style>
</head>
<body>

    <div class="admin-wrapper">
        
        <!-- ========================================== -->
        <!-- SIDEBAR KIRI -->
        <!-- ========================================== -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <i class="bi bi-hexagon-fill"></i>
                <span>EventFTI.</span>
            </div>
            
            <div class="sidebar-menu-container">
                
                <div class="menu-category" style="border-left-color: #0d6efd;">Pusat Kontrol</div>
                <a href="#" class="menu-item active">
                    <i class="bi bi-grid-1x2"></i> Dashboard Utama
                </a>
                
                <div class="menu-category">Manajemen Event</div>
                <a href="#" class="menu-item">
                    <i class="bi bi-trophy"></i> Data Kejuaraan
                </a>
                <a href="#" class="menu-item">
                    <i class="bi bi-tags"></i> Kategori Lomba
                </a>

                <div class="menu-category">Data Registrasi</div>
                <a href="#" class="menu-item">
                    <i class="bi bi-people"></i> Verifikasi Peserta
                    <span class="badge bg-danger rounded-pill ms-auto">12</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="bi bi-diagram-3"></i> Manajemen Tim
                </a>
                <a href="#" class="menu-item">
                    <i class="bi bi-wallet2"></i> Validasi Pembayaran
                </a>

                <div class="menu-category">Berkas & Laporan</div>
                <a href="#" class="menu-item">
                    <i class="bi bi-patch-check"></i> E-Sertifikat
                </a>
                <a href="#" class="menu-item">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan Kegiatan
                </a>

                <div class="menu-category">Sistem</div>
                <a href="#" class="menu-item">
                    <i class="bi bi-person-gear"></i> Profil Admin
                </a>
                <a href="#" class="menu-item text-danger">
                    <i class="bi bi-box-arrow-left"></i> Keluar Aplikasi
                </a>
            </div>
        </aside>


        <!-- ========================================== -->
        <!-- KONTEN UTAMA KANAN -->
        <!-- ========================================== -->
        <main class="main-content">
            
            <!-- Navbar Atas -->
            <header class="top-navbar">
                <div class="search-bar">
                    <i class="bi bi-search text-muted"></i>
                    <input type="text" placeholder="Cari data peserta, nama event, atau NIM...">
                </div>
                
                <div class="d-flex align-items-center gap-4">
                    <a href="#" class="text-secondary fs-5"><i class="bi bi-bell"></i></a>
                    <a href="#" class="text-secondary fs-5"><i class="bi bi-moon-stars"></i></a>
                    
                    <div class="user-profile border-start ps-4">
                        <div class="text-end d-none d-md-block">
                            <h6 class="mb-0 fw-bold text-dark fs-6">Admin FTI UMBY</h6>
                            <span class="text-muted small d-block">Super Administrator</span>
                        </div>
                        <img src="https://ui-avatars.com/api/?name=Admin+FTI&background=0d6efd&color=fff" alt="Admin">
                    </div>
                </div>
            </header>

            <!-- Area Konten Dashboard -->
            <div class="content-area">
                
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <h3 class="fw-bold text-dark mb-1">Ringkasan Sistem</h3>
                        <p class="text-muted mb-0">Pantau aktivitas pendaftaran dan status event hari ini.</p>
                    </div>
                    <!-- Breadcrumb ala referensi -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item text-muted">Admin</li>
                            <li class="breadcrumb-item fw-bold text-primary active" aria-current="page">Dashboard</li>
                        </ol>
                    </nav>
                </div>

                <!-- Kartu Statistik -->
                <div class="row g-4 mb-5">
                    <div class="col-md-3">
                        <div class="stat-card-admin">
                            <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-trophy"></i></div>
                            <div>
                                <h3 class="fw-bold text-dark mb-1">8</h3>
                                <span class="text-muted small fw-bold text-uppercase">Total Event</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card-admin">
                            <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-hourglass-split"></i></div>
                            <div>
                                <h3 class="fw-bold text-dark mb-1">12</h3>
                                <span class="text-muted small fw-bold text-uppercase">Perlu Verifikasi</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card-admin">
                            <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-people"></i></div>
                            <div>
                                <h3 class="fw-bold text-dark mb-1">1,240</h3>
                                <span class="text-muted small fw-bold text-uppercase">Peserta Aktif</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card-admin">
                            <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-wallet2"></i></div>
                            <div>
                                <h3 class="fw-bold text-dark mb-1">Rp 12.5M</h3>
                                <span class="text-muted small fw-bold text-uppercase">Total Pemasukan</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Data Terbaru -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Pendaftar Terbaru Membutuhkan Verifikasi</h5>
                        <button class="btn btn-sm btn-outline-primary fw-bold">Lihat Semua</button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4 text-muted small fw-bold py-3">ID PENDAFTARAN</th>
                                        <th class="text-muted small fw-bold py-3">NAMA PESERTA / TIM</th>
                                        <th class="text-muted small fw-bold py-3">EVENT KEJUARAAN</th>
                                        <th class="text-muted small fw-bold py-3">TANGGAL DAFTAR</th>
                                        <th class="text-muted small fw-bold py-3">STATUS BERKAS</th>
                                        <th class="text-end pe-4 text-muted small fw-bold py-3">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="ps-4 fw-bold">#REG-00124</td>
                                        <td>
                                            <div class="fw-bold text-dark">Budi Santoso</div>
                                            <div class="small text-muted">241210001 (UMBY)</div>
                                        </td>
                                        <td class="text-primary fw-bold small">UI/UX DESIGN SIMPBTI</td>
                                        <td class="small text-muted">30 Jun 2026, 10:45</td>
                                        <td><span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu Verifikasi</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-primary rounded-pill px-3">Review Berkas</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4 fw-bold">#REG-00123</td>
                                        <td>
                                            <div class="fw-bold text-dark">Tim Alpha Code</div>
                                            <div class="small text-muted">Universitas Telkom</div>
                                        </td>
                                        <td class="text-primary fw-bold small">HACKATHON DEEP LEARNING</td>
                                        <td class="small text-muted">29 Jun 2026, 21:20</td>
                                        <td><span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu Verifikasi</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-primary rounded-pill px-3">Review Berkas</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4 fw-bold">#REG-00122</td>
                                        <td>
                                            <div class="fw-bold text-dark">Siti Aminah</div>
                                            <div class="small text-muted">241210045 (UMBY)</div>
                                        </td>
                                        <td class="text-primary fw-bold small">DATABASE ADMINISTRATION</td>
                                        <td class="small text-muted">29 Jun 2026, 15:10</td>
                                        <td><span class="badge bg-success px-3 py-2 rounded-pill">Berkas Valid</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-light border rounded-pill px-3 text-muted">Detail</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>