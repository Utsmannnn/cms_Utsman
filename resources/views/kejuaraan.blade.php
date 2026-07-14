@php
    $currentDateSystem = strtotime(date('Y-m-d'));
    $selectedTime = request('time', 'Semua waktu');
@endphp

@extends('layouts.main')

@section('title', $selectedEvent ? $selectedEvent['title'] : 'Eksplorasi Kejuaraan')

@section('custom_css')
<style>
    /* Global Page Styling Sync */
    :root {
        --primary: #2563EB;
        --primary-dark: #1D4ED8;
        --primary-light: #EFF6FF;
        --accent: #2563EB;
        --text-1: #0F172A;
        --text-2: #334155;
        --text-3: #64748B;
        --border: #E2E8F0;
        --radius-card: 24px;
        --radius-pill: 30px;
        --radius-input: 12px;
        --shadow-premium: 0 8px 24px rgba(15, 23, 42, 0.03);
    }
    
    .custom-layout-container { max-width: 1220px; margin: 0 auto; padding-left: 20px; padding-right: 20px; }
    
    .filter-card { 
        border-radius: var(--radius-card) !important; 
        border: 1px solid var(--border) !important; 
        background-color: #ffffff !important; 
        padding: 32px !important; 
        box-shadow: var(--shadow-premium) !important; 
    }
    .filter-badge { 
        background-color: var(--primary-light); 
        color: var(--primary); 
        font-size: 11px; 
        font-weight: 800; 
        letter-spacing: 0.8px; 
        padding: 6px 16px; 
        border-radius: var(--radius-pill); 
        display: inline-block; 
    }
    .filter-card h4 { font-weight: 800 !important; color: var(--text-1); font-size: 22px; letter-spacing: -0.5px; }
    
    .form-control, .form-select { 
        padding: 11px 16px; 
        font-size: 14px; 
        border-radius: var(--radius-input); 
        border: 1.5px solid var(--border); 
        background-color: #FAFBFC;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        background-color: #fff;
    }
    
    .grid-event-card { 
        border: 1px solid var(--border); 
        border-radius: var(--radius-card); 
        overflow: hidden; 
        box-shadow: var(--shadow-premium); 
        background: #ffffff; 
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); 
    }
    .grid-event-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.06); 
        border-color: rgba(37,99,235,0.15);
    }
    
    .poster-wrapper { position: relative; width: 100%; height: 100%; min-height: 380px; overflow: hidden; }
    .poster-wrapper img { width: 100%; height: 100%; object-fit: cover; position: absolute; transition: transform 0.5s ease; }
    .grid-event-card:hover .poster-wrapper img { transform: scale(1.04); }
    
    .status-badge-container { position: absolute; top: 16px; left: 16px; z-index: 10; display: flex; flex-direction: column; gap: 6px; }
    .badge-soft-grade {
        background: rgba(255, 255, 255, 0.95);
        color: var(--text-1);
        font-weight: 800;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 11px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.06);
        display: inline-block;
    }
    .badge-soft-status {
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 11px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.06);
        display: inline-block;
    }
    
    .status-buka { background: #ECFDF5; color: #059669; }
    .status-segera { background: #EFF6FF; color: #2563EB; }
    .status-tutup { background: #F1F5F9; color: #64748B; }

    .event-title-text { 
        font-size: 20px; 
        line-height: 1.4; 
        height: 56px; 
        overflow: hidden; 
        display: -webkit-box; 
        -webkit-line-clamp: 2; 
        -webkit-box-orient: vertical; 
        letter-spacing: -0.4px; 
        font-weight: 700;
        color: var(--text-1);
    }
    
    .event-info-box { background-color: #FAFBFC; border-radius: 16px; border: 1px solid var(--border); padding: 16px; }
    .event-info-box .label { font-size: 10px; font-weight: 700; color: var(--text-3); letter-spacing: 0.5px; }
    .event-info-box .value { font-size: 13px; font-weight: 700; color: var(--text-1); margin-top: 4px; }
    
    /* BUTTONS */
    .btn-action-outline { 
        border: 1.5px solid var(--border); 
        color: var(--text-2); 
        font-weight: 700; 
        border-radius: var(--radius-pill); 
        padding: 9px 24px; 
        font-size: 13px; 
        background: #ffffff; 
        text-decoration: none; 
        transition: all 0.2s;
    }
    .btn-action-outline:hover { background: var(--bg-soft); color: var(--text-1); border-color: var(--text-3); }
    
    .btn-action-primary { 
        background-color: var(--primary); 
        color: #ffffff; 
        font-weight: 700; 
        border-radius: var(--radius-pill); 
        padding: 9px 28px; 
        font-size: 13px; 
        border: none; 
        text-decoration: none; 
        transition: all 0.2s;
        box-shadow: 0 4px 12px rgba(37,99,235,0.15);
    }
    .btn-action-primary:hover { background-color: var(--primary-dark); color: #ffffff; transform: translateY(-1px); }
    
    .detail-poster-wrapper { border-radius: var(--radius-card); overflow: hidden; box-shadow: 0 12px 32px rgba(0,0,0,0.06); border: 1px solid var(--border); }
    .info-list-row { border-bottom: 1px solid var(--border); padding: 14px 0; font-size: 14px; }
</style>
@endsection

@section('content')
    <div class="custom-layout-container py-5 text-start">
        
        <!-- ========================================================================= -->
        <!-- ======================= KONDISI A: HALAMAN DETAIL EVENT ======================= -->
        <!-- ========================================================================= -->
        @if($selectedEvent)
            @php
                $detailTglBuka = strtotime($selectedEvent['start_date']);
                $detailTglBukaMinus7 = strtotime('-7 days', $detailTglBuka);
                
                $detailIsDitutup = false;
                $detailIsOpened = false;
                
                if ($currentDateSystem > $detailTglBuka) {
                    $detailIsDitutup = true;
                    $detailBadgeText = "Pendaftaran Ditutup";
                    $detailBadgeClass = "status-tutup";
                } elseif ($currentDateSystem >= $detailTglBukaMinus7) {
                    $detailIsOpened = true;
                    $detailBadgeText = "Pendaftaran Dibuka";
                    $detailBadgeClass = "status-buka";
                } else {
                    $detailBadgeText = "Pendaftaran Segera";
                    $detailBadgeClass = "status-segera";
                }
            @endphp

            <div class="pt-4 mb-5">
                <a href="{{ url()->current() }}" class="text-primary fw-bold text-decoration-none" style="font-size: 16px;">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Eksplorasi Kejuaraan
                </a>
            </div>

            <!-- Grid Detail Diperbesar -->
            <div class="row g-5 mb-5 align-items-start">
                <div class="col-lg-5">
                    <div class="detail-poster-wrapper position-relative">
                        <img src="{{ $selectedEvent['image'] }}" class="w-100 img-fluid" alt="Poster Detail" style="max-height: 600px; object-fit: cover;">
                        <span class="badge-soft-grade position-absolute top-0 start-0 m-4 fw-bold px-3 py-2 rounded shadow-sm" style="font-size: 12px; z-index:10;">{{ $selectedEvent['grade'] }}</span>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="badge-soft-status {{ $detailBadgeClass }} px-3 py-1.5 rounded fw-bold fs-6">{{ $detailBadgeText }}</span>
                        <span class="text-muted fw-bold fs-6"><i class="bi bi-tags me-1 text-primary"></i> {{ $selectedEvent['category'] }}</span>
                    </div>
                    
                    <h1 class="fw-bold text-dark lh-sm text-uppercase mb-4" style="font-weight: 900 !important; font-size: 40px; letter-spacing: -1px;">
                        {{ $selectedEvent['title'] }}
                    </h1>

                    <div class="card border border-warning-subtle bg-warning-subtle p-4 rounded-4 mb-5">
                        <div class="d-flex align-items-start gap-3">
                            <span class="text-warning" style="font-size: 40px; line-height: 1;"><i class="bi bi-file-earmark-pdf-fill"></i></span>
                            <div>
                                <h5 class="fw-bold text-dark mb-2">Dokumen Ketentuan & Persyaratan Kebijakan</h5>
                                <p class="text-secondary mb-3 fs-6">Harap unduh pedoman resmi sebelum melakukan pendaftaran.</p>
                                <button type="button" class="btn btn-warning text-dark rounded-pill fw-bold px-4 py-2" data-bs-toggle="modal" data-bs-target="#pdfPreviewModal">
                                    <i class="bi bi-eye me-1"></i> Lihat & Unduh Panduan.pdf
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mb-0">
                        <h4 class="fw-bold text-dark mb-3">Deskripsi Kompetisi</h4>
                        <p class="text-secondary fs-5" style="line-height: 1.8;">{{ $selectedEvent['description'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Informasi Pelaksanaan -->
            <div class="card p-5 rounded-4 border bg-white shadow-sm mb-5">
                <h4 class="fw-bold text-dark mb-4"><i class="bi bi-info-circle text-primary me-2"></i>Informasi Pelaksanaan</h4>
                <div class="info-list-row d-flex justify-content-between">
                    <span class="text-muted">Penyelenggara</span>
                    <span class="fw-bold text-dark">{{ $selectedEvent['organizer'] }}</span>
                </div>
                <div class="info-list-row d-flex justify-content-between">
                    <span class="text-muted">Lokasi Utama</span>
                    <span class="fw-bold text-dark text-end">{{ $selectedEvent['location'] }}, {{ $selectedEvent['city'] }}</span>
                </div>
                <div class="info-list-row d-flex justify-content-between">
                    <span class="text-muted">Periode Tanggal Event</span>
                    <span class="fw-bold text-dark">{{ date('d M Y', strtotime($selectedEvent['start_date'])) }} s/d {{ date('d M Y', strtotime($selectedEvent['end_date'])) }}</span>
                </div>
                <div class="info-list-row d-flex justify-content-between">
                    <span class="text-muted">Waktu Pendaftaran Dibuka</span>
                    <span class="fw-bold {{ $detailIsOpened ? 'text-success' : 'text-secondary' }}">
                        {{ date('d M Y', $detailTglBukaMinus7) }} 
                        <span class="badge {{ $detailBadgeClass }} ms-2 rounded-pill">
                            {{ $detailBadgeText }}
                        </span>
                    </span>
                </div>
                <div class="info-list-row d-flex justify-content-between">
                    <span class="text-muted">Kontak Person</span>
                    <span class="fw-bold text-dark"><i class="bi bi-whatsapp text-success me-2"></i>{{ $selectedEvent['contact'] }}</span>
                </div>
            </div>

            <!-- Peta Lokasi -->
            <div class="card p-5 rounded-4 border bg-white shadow-sm mb-5">
                <h4 class="fw-bold text-dark mb-4"><i class="bi bi-map text-primary me-2"></i>Peta Lokasi: {{ $selectedEvent['location'] }}</h4>
                <div class="rounded-4 overflow-hidden border" style="height: 450px; position: relative;">
                    <iframe width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q={{ urlencode($selectedEvent['location'] . ' ' . $selectedEvent['city']) }}&t=&z=15&ie=UTF8&iwloc=&output=embed"></iframe>
                </div>
            </div>

            <!-- Tombol Aksi Bawah -->
            <div class="d-flex gap-4 align-items-center border-top pt-5 mb-5">
                <button type="button" class="btn btn-outline-secondary px-5 py-3 rounded-pill fw-bold fs-5" data-bs-toggle="modal" data-bs-target="#shareModal"><i class="bi bi-share me-2"></i> Bagikan</button>
                
                @if($detailIsDitutup)
                    <button type="button" class="btn btn-secondary px-5 py-3 rounded-pill fw-bold fs-5 flex-grow-1 shadow text-center text-white border-0" data-bs-toggle="modal" data-bs-target="#closedEventModal">Pendaftaran Telah Ditutup</button>
                @elseif($detailIsOpened)
                    <a href="{{ url('/pendaftaran?id=' . $selectedEvent['id']) }}" class="btn btn-primary px-5 py-3 rounded-pill fw-bold fs-5 flex-grow-1 shadow text-center text-white">Daftar Sekarang Juga <i class="bi bi-arrow-right ms-2"></i></a>
                @else
                    <button type="button" class="btn btn-primary px-5 py-3 rounded-pill fw-bold fs-5 flex-grow-1 shadow text-center text-white border-0" data-bs-toggle="modal" data-bs-target="#closedRegModal">Daftar Sekarang Juga <i class="bi bi-arrow-right ms-2"></i></button>
                @endif
            </div>

            <!-- 1. Modal Preview PDF -->
            <div class="modal fade" id="pdfPreviewModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content rounded-4 border-0 shadow-lg">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold text-dark"><i class="bi bi-file-earmark-pdf text-danger me-2"></i>Panduan_Kompetisi.pdf</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-3">
                            <div class="rounded-3 overflow-hidden border" style="height: 500px;">
                                <iframe src="{{ asset('document/panduan.pdf') }}" width="100%" height="100%" style="border: none;"></iframe>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light border fw-bold text-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                            <a href="{{ asset('document/panduan.pdf') }}" download="Panduan_Kompetisi.pdf" class="btn btn-primary fw-bold px-4 rounded-pill">Unduh Langsung</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Modal Belum Dibuka -->
            <div class="modal fade" id="closedRegModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 380px;">
                    <div class="modal-content rounded-4 border-0 shadow text-center p-2">
                        <div class="modal-body p-4">
                            <div class="text-warning mb-3" style="font-size: 3.5rem; line-height: 1;"><i class="bi bi-exclamation-circle-fill"></i></div>
                            <h5 class="fw-bold text-dark mb-2">Pendaftaran Belum Dibuka</h5>
                            <p class="text-muted small mb-4">Pendaftaran kejuaraan ini baru akan dibuka pada <strong>{{ date('d M Y', $detailTglBukaMinus7) }}</strong>.</p>
                            <button type="button" class="btn btn-light border w-100 rounded-pill fw-bold text-secondary" data-bs-dismiss="modal">Saya Mengerti</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 2B. Modal Sudah Ditutup -->
            <div class="modal fade" id="closedEventModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 380px;">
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

            <!-- 3. Modal Bagikan -->
            <div class="modal fade" id="shareModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 400px;">
                    <div class="modal-content rounded-4 border-0 shadow">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold text-dark fs-5">Bagikan Event</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <label class="form-label small fw-bold text-secondary mb-1">Salin Tautan</label>
                            <div class="input-group">
                                <input type="text" id="shareLinkInput" class="form-control bg-light border-end-0 small text-muted text-truncate" value="{{ url()->current() . '?id=' . $selectedEvent['id'] }}" readonly>
                                <button class="btn btn-primary border-start-0 px-3" type="button" onclick="copyEventUrl()"><i class="bi bi-copy" id="copyIcon"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                function copyEventUrl() {
                    var copyText = document.getElementById("shareLinkInput");
                    copyText.select();
                    navigator.clipboard.writeText(copyText.value).then(function() {
                        var copyIcon = document.getElementById("copyIcon");
                        copyIcon.className = "bi bi-check-lg";
                        setTimeout(function() { copyIcon.className = "bi bi-copy"; }, 2000);
                    });
                }
            </script>
        @endif


        <!-- ========================================================================= -->
        <!-- ======================= KONDISI B: HALAMAN UTAMA DAFTAR EKSPLORASI ======================= -->
        <!-- ========================================================================= -->
        @if(!$selectedEvent)
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center pt-2 mb-5 gap-3">
                <div>
                    <div class="text-secondary mb-3" style="font-size: 18px;">Menampilkan <strong class="text-dark">{{ count($events) }}</strong> kejuaraan publik yang bisa dijelajahi saat ini.</div>
                    <div class="d-flex gap-3">
                        <span class="badge bg-success px-4 py-2.5 rounded-pill fs-6 text-white shadow-sm">{{ $countBuka }} pendaftaran buka</span>
                        <span class="badge bg-info px-4 py-2.5 rounded-pill fs-6 text-white shadow-sm">{{ $countSegera }} akan datang</span>
                    </div>
                </div>
            </div>

            <div class="card filter-card mb-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="filter-badge text-uppercase">Filter Publik</span>
                    <a href="{{ url()->current() }}" class="btn btn-light rounded-pill text-muted border px-4 py-2 fw-bold text-decoration-none">Reset filter</a>
                </div>
                <h4 class="mb-4">Atur pencarian kejuaraan</h4>
                <form action="{{ url()->current() }}" method="GET">
                    <div class="row g-4">
                        <div class="col-lg-5">
                            <label class="form-label small fw-bold text-secondary mb-2">Cari kejuaraan atau kota</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-white text-muted border-end-0" style="border-radius: 12px 0 0 12px;"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Nama kejuaraan, kota, atau lokasi..." value="{{ $searchKeyword }}" style="border-radius: 0 12px 12px 0;">
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-2">
                            <label class="form-label small fw-bold text-secondary mb-2">Grade</label>
                            <select name="grade" class="form-select form-select-lg" onchange="this.form.submit()">
                                <option {{ $selectedGrade == 'Semua grade' ? 'selected' : '' }}>Semua grade</option>
                                <option {{ $selectedGrade == 'GRADE A' ? 'selected' : '' }}>GRADE A</option>
                                <option {{ $selectedGrade == 'GRADE B' ? 'selected' : '' }}>GRADE B</option>
                            </select>
                        </div>
                        <div class="col-md-4 col-lg-2">
                            <label class="form-label small fw-bold text-secondary mb-2">Pendaftaran</label>
                            <select name="status" class="form-select form-select-lg" onchange="this.form.submit()">
                                <option {{ $selectedStatus == 'Semua status' ? 'selected' : '' }}>Semua status</option>
                                <option {{ $selectedStatus == 'Dibuka' ? 'selected' : '' }}>Dibuka</option>
                                <option {{ $selectedStatus == 'Segera' ? 'selected' : '' }}>Segera</option>
                                <option {{ $selectedStatus == 'Ditutup' ? 'selected' : '' }}>Ditutup</option>
                            </select>
                        </div>
                        <div class="col-md-4 col-lg-3">
                            <label class="form-label small fw-bold text-secondary mb-2">Status waktu</label>
                            <select name="time" class="form-select form-select-lg" onchange="this.form.submit()">
                                <option {{ $selectedTime == 'Semua waktu' ? 'selected' : '' }}>Semua waktu</option>
                                <option {{ $selectedTime == 'Akan Datang' ? 'selected' : '' }}>Akan Datang</option>
                            </select>
                        </div>
                        <input type="submit" style="display: none;">
                    </div>
                </form>
            </div>

            @if(count($events) > 0)
                <div class="row g-5">
                    @foreach($events as $row)
                        @php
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
                        
                        <div class="col-lg-6">
                            <div class="grid-event-card h-100">
                                <div class="row g-0 h-100">
                                    
                                    <div class="col-md-5 position-relative">
                                        <div class="poster-wrapper">
                                            <img src="{{ $row['image'] }}" alt="Poster">
                                            <div class="status-badge-container">
                                                <span class="badge-soft-grade">{{ $row['grade'] }}</span>
                                                <span class="badge-soft-status {{ $badgeClass }}">{{ $statusName }}</span>
                                            </div>
                                        </div>
                                    </div>
 
                                    <div class="col-md-7 p-4 p-xl-5 d-flex flex-column justify-content-between bg-white">
                                        <div>
                                            <div class="d-flex align-items-center gap-3 mb-3 text-muted fw-bold" style="font-size: 14px;">
                                                <span class="text-primary"><i class="bi bi-clock-history me-1"></i> {{ $row['status_time'] }}</span>
                                                <span><i class="bi bi-geo-alt-fill me-1"></i> {{ $row['city'] }}</span>
                                            </div>
                                            
                                            <h3 class="fw-bold text-dark text-uppercase event-title-text mb-3">
                                                {{ $row['title'] }}
                                            </h3>
                                            
                                            <p class="text-muted fs-6 mb-0 text-truncate"><i class="bi bi-building me-2"></i>{{ $row['location'] }}</p>
                                        </div>
 
                                        <div class="row g-3 my-4">
                                            <div class="col-6">
                                                <div class="event-info-box h-100">
                                                    <span class="d-block text-uppercase text-muted fw-bold label">Pelaksanaan</span>
                                                    <span class="fw-bold text-dark d-block value">
                                                        {{ date('d M Y', strtotime($row['start_date'])) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="event-info-box h-100">
                                                    <span class="d-block text-uppercase text-muted fw-bold label">Status</span>
                                                    <span class="fw-bold {{ $isOpened ? 'text-success' : ($isDitutup ? 'text-secondary' : 'text-dark') }} d-block value">
                                                        {{ $isOpened ? 'Telah Dibuka' : ($isDitutup ? 'Telah Ditutup' : date('d M Y', $tglBukaMinus7)) }}
                                                    </span>
                                                </div>
                                            </div>
                                            {{-- Biaya Pendaftaran --}}
                                            <div class="col-12">
                                                <div class="event-info-box h-100 d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <span class="d-block text-uppercase text-muted fw-bold label">Biaya Pendaftaran</span>
                                                        @if(($row['registration_fee'] ?? 0) > 0)
                                                            <span class="fw-bold d-block value" style="color:var(--primary); font-size:15px;">
                                                                Rp {{ number_format($row['registration_fee'], 0, ',', '.') }}
                                                            </span>
                                                        @else
                                                            <span class="fw-bold d-block value text-success">🎁 Gratis</span>
                                                        @endif
                                                    </div>
                                                    @if(($row['registration_fee'] ?? 0) > 0)
                                                        <span class="badge" style="background:#FFFBEB; color:#B45309; font-size:10px; font-weight:700; padding:5px 10px; border-radius:8px;">
                                                            <i class="bi bi-whatsapp me-1"></i>Bayar via WA
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
 
                                        <div class="d-flex gap-2 justify-content-start border-top pt-4">
                                            @if($isDitutup)
                                                <button type="button" class="btn btn-action-outline text-secondary" style="cursor:not-allowed;" disabled>Ditutup</button>
                                            @elseif($isOpened)
                                                <a href="{{ url('/pendaftaran?id=' . $row['id']) }}" class="btn btn-action-outline text-primary border-primary-subtle" style="background:var(--primary-light);">Daftar</a>
                                            @else
                                                <button type="button" class="btn btn-action-outline text-warning border-warning-subtle" data-bs-toggle="modal" data-bs-target="#notOpenModalBeranda">Segera</button>
                                            @endif
                                            <a href="{{ url()->current().'?id='.$row['id'] }}" class="btn btn-action-primary shadow-sm text-decoration-none">Detail Event</a>
                                        </div>
 
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Modal Ditutup untuk Grid -->
                <div class="modal fade" id="closedGridModal" tabindex="-1" aria-hidden="true">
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

            @else
                <div class="text-center p-5 border border-dashed rounded-4 bg-white my-4">
                    <h3 class="fw-bold text-dark text-uppercase">Event Tidak Ditemukan</h3>
                </div>
            @endif
        @endif

    </div>
@endsection