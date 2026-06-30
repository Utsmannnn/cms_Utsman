@php
    // 1. DATABASE DUMMY UTUH
    $allEvents = [
        [
            'id' => 1,
            'title' => 'INTERNATIONAL COMPUTING COMPETITION FTI SERIES 1 : YOGYAKARTA',
            'location' => 'LAB ICT KAMPUS 3 UMBY',
            'city' => 'YOGYAKARTA',
            'start_date' => '2026-07-03', 
            'end_date' => '2026-07-05',
            'status_time' => 'Akan Datang',
            'grade' => 'GRADE A',
            'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=400&auto=format&fit=crop',
            'description' => 'Kompetisi komputasi internasional yang mempertemukan mahasiswa berbakat di bidang Software Engineering, Incremental Development Model, dan penyelesaian algoritma kompleks menggunakan Extreme Programming (XP).',
            'category' => 'Sains & Teknologi',
            'organizer' => 'Badan Eksekutif Mahasiswa FTI UMBY',
            'contact' => '0812-3456-7890 (Admin FTI)'
        ],
        [
            'id' => 2,
            'title' => 'NATIONAL UI/UX DESIGN CHAMPIONSHIP SIMPBTI SERIES 2 : SLEMAN',
            'location' => 'AULA UTAMA MERCU BUANA',
            'city' => 'SLEMAN',
            'start_date' => '2026-06-28', 
            'end_date' => '2026-06-30',
            'status_time' => 'Akan Datang',
            'grade' => 'GRADE B',
            'image' => 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?q=80&w=400&auto=format&fit=crop',
            'description' => 'Perlombaan perancangan antarmuka digital berskala nasional. Peserta dituntut membuat solusi visual yang intuitif untuk sistem informasi pendidikan dengan pendekatan User-Centered Design.',
            'category' => 'Desain Digital',
            'organizer' => 'Himpunan Mahasiswa Sistem Informasi',
            'contact' => '0812-9876-5432 (Admin HMSI)'
        ],
        [
            'id' => 3,
            'title' => 'HACKATHON DEEP LEARNING & AI INNOVATION SERIES 3 : BANDUNG',
            'location' => 'TELECOMMUNICATION CONVENTION HALL',
            'city' => 'BANDUNG',
            'start_date' => '2026-07-18', 
            'end_date' => '2026-07-20',
            'status_time' => 'Akan Datang',
            'grade' => 'GRADE A',
            'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?q=80&w=400&auto=format&fit=crop',
            'description' => 'Kompetisi intensif 48 jam untuk merancang model kecerdasan buatan terapan. Sangat cocok untuk implementasi Convolutional Neural Networks (CNN) dalam klasifikasi citra agrikultur.',
            'category' => 'Artificial Intelligence',
            'organizer' => 'Pusat Riset AI FTI',
            'contact' => '0857-4433-2211 (Riset AI)'
        ],
        [
            'id' => 4,
            'title' => 'DATABASE ADMINISTRATION COMPETITION FTI SERIES 4 : JAKARTA',
            'location' => 'GREGORIOUS HALL KAMPUS UTAMA',
            'city' => 'JAKARTA',
            'start_date' => '2026-07-25', 
            'end_date' => '2026-07-27',
            'status_time' => 'Akan Datang',
            'grade' => 'GRADE B',
            'image' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=400&auto=format&fit=crop',
            'description' => 'Kompetisi administrasi basis data berskala regional yang menantang akurasi perancangan, arsitektur, optimasi query, dan skalabilitas data untuk sistem enterprise.',
            'category' => 'Basis Data',
            'organizer' => 'Laboratorium Terpadu UMBY',
            'contact' => '0821-5566-7788 (Lab FTI)'
        ],
        [
            'id' => 5,
            'title' => 'EXTREME PROGRAMMING SPEED CODING CHALLENGE SERIES 5 : SURABAYA',
            'location' => 'DOCK DIGITAL ARENA',
            'city' => 'SURABAYA',
            'start_date' => '2026-06-25', 
            'end_date' => '2026-06-30',
            'status_time' => 'Akan Datang',
            'grade' => 'GRADE A',
            'image' => 'https://images.unsplash.com/photo-1605810230434-7631ac76ec81?q=80&w=400&auto=format&fit=crop',
            'description' => 'Lomba pemrograman cepat berbasis tim dengan adopsi penuh nilai-nilai Extreme Programming (XP) seperti kolaborasi intensif, kesederhanaan, dan umpan balik kilat.',
            'category' => 'Sains & Teknologi',
            'organizer' => 'Komunitas Open Source FTI',
            'contact' => '0899-8877-6655 (KOS FTI)'
        ],
        [
            'id' => 6,
            'title' => 'CYBER SECURITY CAPTURE THE FLAG CHAMPIONSHIP SERIES 6 : SEMARANG',
            'location' => 'GRAND BALAI KOTA CONVENTION',
            'city' => 'SEMARANG',
            'start_date' => '2026-08-12', 
            'end_date' => '2026-08-14',
            'status_time' => 'Akan Datang',
            'grade' => 'GRADE B',
            'image' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=400&auto=format&fit=crop',
            'description' => 'Kompetisi keamanan siber berformat Capture The Flag (CTF) Jeopardy, menguji kemampuan enumerasi, kriptografi, reverse engineering, dan web exploitation.',
            'category' => 'Cyber Security',
            'organizer' => 'Divisi Siber Mahasiswa UMBY',
            'contact' => '0877-1122-3344 (CTF Admin)'
        ],
        [
            'id' => 7,
            'title' => 'IT BUSINESS PLAN & DIGITAL ENTREPRENEURSHIP SERIES 7 : MALANG',
            'location' => 'AUDITORIUM KAMPUS INNOVATIVE',
            'city' => 'MALANG',
            'start_date' => '2026-06-24', 
            'end_date' => '2026-06-26',
            'status_time' => 'Akan Datang',
            'grade' => 'GRADE B',
            'image' => 'https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?q=80&w=400&auto=format&fit=crop',
            'description' => 'Kompetisi ide bisnis kreatif berbasis teknologi digital untuk memicu lahirnya startup muda yang inovatif dan solutif bagi pasar industri kreatif Indonesia.',
            'category' => 'Bisnis & Startup',
            'organizer' => 'Inkubator Bisnis UMBY',
            'contact' => '0813-5544-3322 (Inkubator)'
        ],
        [
            'id' => 8,
            'title' => 'EMBEDDED SYSTEM & IOT SMART AGRICULTURE CHALLENGE SERIES 8 : SOLO',
            'location' => 'LAB AGRO-TEKNOLOGI PUSAT',
            'city' => 'SOLO',
            'start_date' => '2026-08-30', 
            'end_date' => '2026-09-02',
            'status_time' => 'Akan Datang',
            'grade' => 'GRADE A',
            'image' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=400&auto=format&fit=crop',
            'description' => 'Kompetisi IoT yang berfokus pada inovasi pertanian pintar. Merancang sistem otomasi sensor tanah, cuaca, dan irigasi terintegrasi dengan dasbor sistem informasi.',
            'category' => 'Internet of Things',
            'organizer' => 'Lab Mikrokontroler FTI',
            'contact' => '0852-9900-1122 (Lab IOT)'
        ]
    ];

    // 2. KONTROL WAKTU UTAMA SISTEM (Mengikuti hari ini)
    $currentDateSystem = strtotime(date('Y-m-d'));

    // 3. PENGHITUNG BADGE OTOMATIS (Berapa yang buka, berapa yang akan datang)
    $countBuka = 0;
    $countSegera = 0;
    foreach ($allEvents as $evt) {
        $tBuka = strtotime($evt['start_date']);
        $tBukaMinus7 = strtotime('-7 days', $tBuka);
        
        if ($currentDateSystem > $tBuka) {
            // Sudah ditutup, tidak dihitung di badge "buka" atau "segera"
        } elseif ($currentDateSystem >= $tBukaMinus7) {
            $countBuka++; // Sedang Buka
        } else {
            $countSegera++; // Segera Datang
        }
    }

    // 4. ROUTING & FILTER
    $eventId = request('id');
    $selectedEvent = null;
    if (!empty($eventId)) {
        foreach ($allEvents as $ev) {
            if ($ev['id'] == $eventId) { $selectedEvent = $ev; break; }
        }
    }

    $searchKeyword = request('search', '');
    $selectedGrade = request('grade', 'Semua grade');
    $selectedStatus = request('status', 'Semua status');
    $selectedTime = request('time', 'Semua waktu');

    $events = array_filter($allEvents, function($event) use ($searchKeyword, $selectedGrade, $selectedStatus, $selectedTime, $currentDateSystem) {
        $matchKeyword = true; $matchGrade = true; $matchStatus = true; $matchTime = true;

        $tglBuka = strtotime($event['start_date']);
        $tglBukaMinus7 = strtotime('-7 days', $tglBuka);
        
        // Penentuan Status Aktual untuk Filter
        if ($currentDateSystem > $tglBuka) {
            $actualStatus = 'Ditutup';
        } elseif ($currentDateSystem >= $tglBukaMinus7) {
            $actualStatus = 'Dibuka';
        } else {
            $actualStatus = 'Segera';
        }

        if (!empty($searchKeyword)) {
            $matchKeyword = (strpos(strtolower($event['title']), strtolower($searchKeyword)) !== false) || 
                           (strpos(strtolower($event['city']), strtolower($searchKeyword)) !== false);
        }
        if ($selectedGrade !== 'Semua grade') { $matchGrade = ($event['grade'] === $selectedGrade); }
        if ($selectedStatus !== 'Semua status') { $matchStatus = ($actualStatus === $selectedStatus); }
        if ($selectedTime !== 'Semua waktu') { $matchTime = (strtolower($event['status_time']) === strtolower($selectedTime)); }

        return $matchKeyword && $matchGrade && $matchStatus && $matchTime;
    });
@endphp

@extends('layouts.main')

@section('title', $selectedEvent ? $selectedEvent['title'] : 'Eksplorasi Kejuaraan')

@section('custom_css')
<style>
    /* STYLING KESELURUHAN */
    .custom-layout-container { max-width: 1440px; margin: 0 auto; padding-left: 32px; padding-right: 32px; }
    .filter-card { border-radius: 32px !important; border: 1px solid #e2e8f0 !important; background-color: #f8fafc !important; padding: 48px !important; box-shadow: 0 10px 25px rgba(0,0,0,0.01) !important; }
    .filter-badge { background-color: #fff7ed; color: #f59e0b; font-size: 14px; font-weight: 800; letter-spacing: 0.5px; padding: 8px 24px; border-radius: 30px; display: inline-block; }
    .filter-card h4 { font-weight: 800 !important; color: #0f172a; font-size: 28px; }
    .form-control, .form-select { padding: 14px 20px; font-size: 15px; border-radius: 12px; }
    .grid-event-card { border: 1px solid #f1f5f9; border-radius: 32px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.04); background: #ffffff; transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .grid-event-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08); }
    .poster-wrapper { position: relative; width: 100%; height: 100%; min-height: 380px; }
    .poster-wrapper img { width: 100%; height: 100%; object-fit: cover; position: absolute; }
    .status-badge-container { position: absolute; top: 20px; left: 20px; z-index: 10; display: flex; flex-direction: column; gap: 8px; }
    .event-title-text { font-size: 22px; line-height: 1.4; height: 62px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; letter-spacing: -0.3px; }
    .event-info-box { background-color: #f8fafc; border-radius: 16px; padding: 20px; }
    .event-info-box .label { font-size: 11px; letter-spacing: 0.5px; }
    .event-info-box .value { font-size: 15px; margin-top: 8px; }
    
    /* BUTTONS */
    .btn-action-outline { border: 2px solid #e2e8f0; color: #475569; font-weight: 700; border-radius: 30px; padding: 10px 28px; font-size: 15px; background: transparent; text-decoration: none; }
    .btn-action-outline:hover { background: #f8fafc; color: #0f172a; }
    .btn-action-primary { background-color: #0d6efd; color: #ffffff; font-weight: 800; border-radius: 30px; padding: 10px 36px; font-size: 15px; border: none; text-decoration: none; }
    .btn-action-primary:hover { background-color: #0b5ed7; color: #ffffff; }
    
    .detail-poster-wrapper { border-radius: 32px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
    .info-list-row { border-bottom: 1px solid #f1f5f9; padding: 18px 0; font-size: 16px; }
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
                    $detailBadgeClass = "bg-secondary text-white";
                } elseif ($currentDateSystem >= $detailTglBukaMinus7) {
                    $detailIsOpened = true;
                    $detailBadgeText = "Pendaftaran dibuka";
                    $detailBadgeClass = "bg-success text-white";
                } else {
                    $detailBadgeText = "Pendaftaran segera";
                    $detailBadgeClass = "bg-warning text-dark";
                }
            @endphp

            <div class="pt-4 mb-5">
                <a href="{{ url()->current() }}" class="text-primary fw-bold text-decoration-none" style="font-size: 18px;">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Eksplorasi Kejuaraan
                </a>
            </div>

            <!-- Grid Detail Diperbesar -->
            <div class="row g-5 mb-5 align-items-start">
                <div class="col-lg-5">
                    <div class="detail-poster-wrapper position-relative">
                        <img src="{{ $selectedEvent['image'] }}" class="w-100 img-fluid" alt="Poster Detail" style="max-height: 600px; object-fit: cover;">
                        <span class="badge bg-danger text-white position-absolute top-0 start-0 m-4 fw-bold px-4 py-2 rounded-pill fs-6">{{ $selectedEvent['grade'] }}</span>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="badge {{ $detailBadgeClass }} px-4 py-2 rounded-pill fw-bold fs-6">{{ $detailBadgeText }}</span>
                        <span class="text-muted fw-bold fs-6"><i class="bi bi-tags me-1"></i> {{ $selectedEvent['category'] }}</span>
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
                        
                        <div class="col-lg-6">
                            <div class="grid-event-card h-100">
                                <div class="row g-0 h-100">
                                    
                                    <div class="col-md-5 position-relative">
                                        <div class="poster-wrapper">
                                            <img src="{{ $row['image'] }}" alt="Poster">
                                            <div class="status-badge-container">
                                                <span class="badge bg-danger text-white fw-bold px-3 py-2 rounded-pill shadow-sm" style="font-size: 12px;">{{ $row['grade'] }}</span>
                                                <span class="badge {{ $badgeClass }} fw-bold px-3 py-2 rounded-pill shadow-sm" style="font-size: 12px;">{{ $statusName }}</span>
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
                                        </div>

                                        <div class="d-flex gap-3 justify-content-start border-top pt-4">
                                            @if($isDitutup)
                                                <button type="button" class="btn btn-secondary rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#closedGridModal">Ditutup</button>
                                            @else
                                                <a href="#" class="btn btn-action-outline">Antrian</a>
                                            @endif
                                            <a href="{{ url()->current().'?id='.$row['id'] }}" class="btn btn-action-primary shadow-sm text-decoration-none">Detail</a>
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