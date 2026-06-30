@php
    // 1. DATABASE DUMMY (Harus sama persis 100% dengan kejuaraan.blade.php)
    $allEvents = [
        [
            'id' => 1,
            'title' => 'INTERNATIONAL COMPUTING COMPETITION FTI SERIES 1 : YOGYAKARTA',
            'start_date' => '2026-07-03'
        ],
        [
            'id' => 2,
            'title' => 'NATIONAL UI/UX DESIGN CHAMPIONSHIP SIMPBTI SERIES 2 : SLEMAN',
            'start_date' => '2026-06-28'
        ],
        [
            'id' => 3,
            'title' => 'HACKATHON DEEP LEARNING & AI INNOVATION SERIES 3 : BANDUNG',
            'start_date' => '2026-07-18'
        ],
        [
            'id' => 4,
            'title' => 'DATABASE ADMINISTRATION COMPETITION FTI SERIES 4 : JAKARTA',
            'start_date' => '2026-07-25'
        ],
        [
            'id' => 5,
            'title' => 'EXTREME PROGRAMMING SPEED CODING CHALLENGE SERIES 5 : SURABAYA',
            'start_date' => '2026-06-25'
        ],
        [
            'id' => 6,
            'title' => 'CYBER SECURITY CAPTURE THE FLAG CHAMPIONSHIP SERIES 6 : SEMARANG',
            'start_date' => '2026-08-12'
        ],
        [
            'id' => 7,
            'title' => 'IT BUSINESS PLAN & DIGITAL ENTREPRENEURSHIP SERIES 7 : MALANG',
            'start_date' => '2026-06-24'
        ],
        [
            'id' => 8,
            'title' => 'EMBEDDED SYSTEM & IOT SMART AGRICULTURE CHALLENGE SERIES 8 : SOLO',
            'start_date' => '2026-08-30'
        ]
    ];

    // 2. KONTROL WAKTU (Membaca hari ini secara real-time)
    $currentDateSystem = strtotime(date('Y-m-d'));

    $currentDate = strtotime(date('Y-m-d'));
    
    // Filter: Hanya event yang belum lewat tanggal pelaksanaannya 
    // DAN sudah masuk masa pendaftaran (H-7)
    $openEvents = array_filter($allEvents, function($event) use ($currentDate) {
        $startDate = strtotime($event['start_date']);
        $openDate = strtotime('-7 days', $startDate);
        return ($currentDate >= $openDate && $currentDate <= $startDate);
    });

    // 4. MENANGKAP ID JIKA DIKLIK DARI HALAMAN KEJUARAAN
    $selectedEventId = request('id');
@endphp

@extends('layouts.main')

@section('title', 'Pendaftaran Kompetisi')

@section('content')
<div class="container py-5" style="max-width: 900px;">
    
    <div class="mb-4">
        <h2 class="fw-bold text-dark mb-1">Form Registrasi Kompetisi</h2>
        <p class="text-muted">Lengkapi data diri Anda dengan benar untuk mendaftar pada event kejuaraan FTI.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5">
        
        <div class="alert alert-warning border-warning-subtle bg-warning-subtle text-dark d-flex align-items-center mb-5 rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill text-warning fs-4 me-3"></i>
            <div>
                <strong>Pemberitahuan Penting:</strong> Pastikan seluruh data identitas (NIM, Nama, dan Email) diisi dengan benar untuk keperluan sinkronisasi otomatis ke pangkalan data piagam kejuaraan fakultas.
            </div>
        </div>

        <!-- FORM PENDAFTARAN MENGGUNAKAN JAVASCRIPT UNTUK TRIGGER MODAL -->
        <form id="registrationForm" onsubmit="handleRegistration(event)">
            
            <h5 class="fw-bold text-primary mb-3"><i class="bi bi-trophy-fill me-2"></i>Kategori Kejuaraan</h5>
            <div class="mb-5">
                <label class="form-label text-secondary small fw-bold">Pilih Kompetisi Kejuaraan</label>
                <select class="form-select form-select-lg rounded-3" required>
                    <option value="">-- Pilih Event Lomba Aktif --</option>
                    <!-- Looping Data Event yang Pendaftarannya Terbuka -->
                    @foreach($openEvents as $event)
                        <option value="{{ $event['id'] }}" {{ $selectedEventId == $event['id'] ? 'selected' : '' }}>
                            {{ $event['title'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <h5 class="fw-bold text-primary mb-3"><i class="bi bi-person-badge-fill me-2"></i>Data Profil Pendaftar</h5>
            <div class="row g-4 mb-5">
                <div class="col-md-6">
                    <label class="form-label text-secondary small fw-bold">Nama Lengkap Sesuai KTM</label>
                    <input type="text" class="form-control form-control-lg rounded-3" placeholder="Masukkan nama lengkap Anda" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-secondary small fw-bold">NIM (Nomor Induk Mahasiswa)</label>
                    <input type="number" class="form-control form-control-lg rounded-3" placeholder="Contoh: 241210053" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-secondary small fw-bold">Alamat Email Aktif</label>
                    <input type="email" class="form-control form-control-lg rounded-3" placeholder="contoh@student.mercubuana-yogya.ac.id" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-secondary small fw-bold">Nomor WhatsApp Aktif</label>
                    <input type="number" class="form-control form-control-lg rounded-3" placeholder="Contoh: 081234567xxx" required>
                </div>
            </div>

            <h5 class="fw-bold text-primary mb-3"><i class="bi bi-file-earmark-arrow-up-fill me-2"></i>Berkas Kelengkapan</h5>
            <div class="mb-5">
                <label class="form-label text-secondary small fw-bold">Unduh & Unggah Bukti Kartu Tanda Mahasiswa / Identitas Resmi (Format: PDF/JPG, Maksimal 2MB)</label>
                <input class="form-control form-control-lg rounded-3" type="file" accept=".pdf, .jpg, .jpeg, .png" required>
            </div>

            <!-- TOMBOL SUBMIT -->
            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-pill shadow-sm mb-3">
                <i class="bi bi-check-circle me-2"></i> Kirim Data dan Proses Registrasi
            </button>
            <button type="button" class="btn btn-light btn-lg w-100 fw-bold text-secondary rounded-pill border" onclick="window.history.back();">
                Batal
            </button>
        </form>

    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL POP-UP KEBERHASILAN & PEMBAYARAN WHATSAPP -->
<!-- ========================================================================= -->
<div class="modal fade" id="successRegistrationModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="successRegistrationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg text-center">
            <div class="modal-body p-5">
                
                <!-- Ikon Sukses -->
                <div class="text-success mb-4" style="font-size: 5.5rem; line-height: 1;">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                
                <h3 class="fw-bold text-dark mb-3">Pendaftaran Berhasil!</h3>
                <p class="text-secondary mb-4 fs-6" style="line-height: 1.6;">
                    Data registrasi Anda telah tersimpan dengan aman di sistem kami. Untuk mengamankan kursi peserta, silakan lanjutkan <strong>proses pembayaran atau konfirmasi</strong> melalui WhatsApp Admin Resmi.
                </p>

                <!-- Tombol WhatsApp Mengarah ke Nomor Spesifik -->
                <a href="https://api.whatsapp.com/send?phone=6282137739897&text=Halo%20Admin%20EventFTI,%20saya%20sudah%20mengisi%20form%20pendaftaran%20di%20website%20dan%20ingin%20melanjutkan%20proses%20konfirmasi%20pembayaran." 
                   target="_blank" 
                   class="btn btn-success rounded-pill fw-bold px-4 py-3 w-100 shadow-sm d-flex justify-content-center align-items-center gap-2 mb-3" 
                   style="background-color: #25D366; border-color: #25D366; font-size: 16px;">
                    <i class="bi bi-whatsapp fs-4"></i> Konfirmasi via WA Admin
                </a>

                <button type="button" class="btn btn-light rounded-pill w-100 fw-bold text-secondary border py-3" onclick="window.location.href='{{ url('/') }}'">
                    Kembali ke Beranda
                </button>
                
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT PENGENDALI FORM -->
<script>
    function handleRegistration(event) {
        // Mencegah halaman reload ketika tombol submit form ditekan
        event.preventDefault();
        
        // Memanggil dan menampilkan modal Bootstrap
        var successModal = new bootstrap.Modal(document.getElementById('successRegistrationModal'));
        successModal.show();
    }
</script>
@endsection