@extends('layouts.main')

@section('title', 'Pendaftaran Kompetisi')

@section('custom_css')
<style>
    :root {
        --primary: #2563EB;
        --primary-light: #EFF6FF;
        --primary-dark: #1D4ED8;
        --accent: #2563EB;
        --text-1: #0F172A;
        --text-2: #334155;
        --text-3: #64748B;
        --border: #E2E8F0;
        --radius-card: 24px;
        --radius-input: 12px;
        --shadow-premium: 0 10px 30px rgba(15, 23, 42, 0.04);
    }
    
    .register-layout-container {
        max-width: 1140px;
        margin: 0 auto;
        padding-left: 20px;
        padding-right: 20px;
    }
    
    .form-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-card);
        padding: 40px;
        box-shadow: var(--shadow-premium);
    }
    
    .info-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-card);
        padding: 32px;
        box-shadow: var(--shadow-premium);
    }
    
    .form-control, .form-select {
        padding: 12px 18px;
        font-size: 14px;
        border-radius: var(--radius-input) !important;
        border: 1.5px solid var(--border) !important;
        background-color: #FAFBFC;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.2s;
        color: var(--text-1);
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary) !important;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.1) !important;
        background-color: #fff;
        outline: none;
    }
    .form-label {
        font-weight: 700 !important;
        color: var(--text-2);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }
    
    .step-item {
        display: flex;
        gap: 16px;
        margin-bottom: 24px;
    }
    .step-number {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: var(--primary-light);
        color: var(--primary);
        font-weight: 700;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .step-text h6 {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-1);
        margin-bottom: 2px;
    }
    .step-text p {
        font-size: 13px;
        color: var(--text-3);
        line-height: 1.5;
        margin-bottom: 0;
    }
    
    .benefit-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        color: var(--text-2);
        margin-bottom: 12px;
    }
    .benefit-item i {
        color: var(--primary);
        font-size: 16px;
    }
    
    .register-header {
        background: #ffffff;
        padding: 32px 0;
        border-bottom: 1px solid var(--border);
        margin-bottom: 40px;
    }
</style>
@endsection

@section('content')
    {{-- Page Header --}}
    <div class="register-header">
        <div class="container" style="max-width: 1140px;">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--text-3); font-size: 13px;">Beranda</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page" style="color: var(--text-1); font-size: 13px; font-weight: 600;">Pendaftaran</li>
                </ol>
            </nav>
            <h1 style="font-size: 28px; font-weight: 800; color: var(--text-1); letter-spacing: -0.5px; margin: 0 0 6px 0;">Registrasi Kejuaraan</h1>
            <p class="text-muted mb-0" style="font-size: 14px;">Daftarkan diri Anda untuk mengikuti berbagai event seminar dan kompetisi teknologi FTI.</p>
        </div>
    </div>

    {{-- Content Body --}}
    <div class="register-layout-container pb-5">
        <div class="row g-4">
            
            {{-- KOLOM KIRI: INSTRUKSIONAL & INFO --}}
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-4">
                    
                    {{-- Alur Pendaftaran Card --}}
                    <div class="info-card">
                        <h5 class="fw-bold text-dark mb-4 pb-2 border-bottom" style="font-size: 16px;"><i class="bi bi-arrow-repeat text-primary me-2"></i>Alur Registrasi</h5>
                        
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-text">
                                <h6>Pilih Kompetisi</h6>
                                <p>Pilih salah satu event kejuaraan aktif yang sedang membuka pendaftaran.</p>
                            </div>
                        </div>
                        
                        <div class="step-item">
                            <div class="step-number">2</div>
                            <div class="step-text">
                                <h6>Isi Biodata Lengkap</h6>
                                <p>Pastikan Nama, NIM, Email, dan Telepon Anda diisi secara valid.</p>
                            </div>
                        </div>
                        
                        <div class="step-item">
                            <div class="step-number">3</div>
                            <div class="step-text">
                                <h6>Unggah Identitas KTM</h6>
                                <p>Unggah file scan Kartu Tanda Mahasiswa (KTM) format PDF/JPG.</p>
                            </div>
                        </div>
                        
                        <div class="step-item mb-0">
                            <div class="step-number">4</div>
                            <div class="step-text">
                                <h6>Verifikasi & Konfirmasi</h6>
                                <p>Admin akan memvalidasi berkas Anda. Selesaikan konfirmasi lewat WhatsApp.</p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Manfaat Card --}}
                    <div class="info-card">
                        <h5 class="fw-bold text-dark mb-4 pb-2 border-bottom" style="font-size: 16px;"><i class="bi bi-gift-fill text-primary me-2"></i>Benefit Peserta</h5>
                        <div class="benefit-item">
                            <i class="bi bi-patch-check-fill"></i>
                            <span>E-Sertifikat Kejuaraan Resmi</span>
                        </div>
                        <div class="benefit-item">
                            <i class="bi bi-patch-check-fill"></i>
                            <span>Poin Keaktifan Mahasiswa (SKPI)</span>
                        </div>
                        <div class="benefit-item">
                            <i class="bi bi-patch-check-fill"></i>
                            <span>Relasi Luas & Komunitas IT Nasional</span>
                        </div>
                        <div class="benefit-item mb-0">
                            <i class="bi bi-patch-check-fill"></i>
                            <span>Kesempatan Hadiah & Pembinaan Bakat</span>
                        </div>
                    </div>
                    
                    {{-- Hubungi Admin Widget --}}
                    <div class="p-4 rounded-4 text-center text-white" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%);">
                        <i class="bi bi-whatsapp fs-1 mb-2 d-inline-block"></i>
                        <h6 class="fw-bold mb-1">Butuh Bantuan Pendaftaran?</h6>
                        <p class="small mb-3" style="opacity: 0.9;">Hubungi Hotline Admin Resmi kami jika Anda mengalami kesulitan.</p>
                        <a href="https://api.whatsapp.com/send?phone=6282137739897&text=Halo%20Admin%20EventFTI,%20saya%20butuh%20bantuan%20pendaftaran." 
                           target="_blank" 
                           class="btn btn-light text-success fw-bold rounded-pill w-100 py-2 btn-sm">
                            Hubungi via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
            
            {{-- KOLOM KANAN: FORMULIR PENDAFTARAN --}}
            <div class="col-lg-8">
                <div class="form-card">
                    
                    {{-- Info Box Terkait Sinkronisasi Data --}}
                    <div class="alert border-0 d-flex align-items-start mb-4 rounded-4" style="background:#FFFBEB; color:#B45309; font-size: 13.5px;" role="alert">
                        <i class="bi bi-info-circle-fill fs-5 me-3 flex-shrink-0 mt-0.5" style="color:var(--accent);"></i>
                        <div>
                            <strong>Pemberitahuan Penting:</strong> Pastikan seluruh data identitas (NIM, Nama Lengkap, dan Email) diisi dengan benar untuk keperluan sinkronisasi otomatis ke pangkalan data piagam kejuaraan fakultas.
                        </div>
                    </div>
                    
                    {{-- Detail Event yang Dipilih dari Query Parameter --}}
                    @if($selectedEventId)
                        @php
                            $selectedEventObj = $openEvents->firstWhere('id', $selectedEventId);
                        @endphp
                        @if($selectedEventObj)
                            <div class="p-3 mb-4 d-flex align-items-center gap-3" style="background:var(--primary-light); border: 1px solid rgba(37,99,235,0.15); border-radius: 14px;">
                                <img src="{{ $selectedEventObj->image }}" style="width: 54px; height: 54px; object-fit: cover; border-radius: 10px;" alt="Poster">
                                <div>
                                    <span class="badge bg-primary mb-1" style="font-size: 9px; padding: 3px 8px; border-radius: 4px;">Kategori Lomba Terpilih</span>
                                    <div class="fw-bold text-dark" style="font-size:14px; letter-spacing: -0.2px;">{{ $selectedEventObj->title }}</div>
                                    <div class="text-muted" style="font-size:11.5px;"><i class="bi bi-geo-alt-fill me-1 text-danger"></i>{{ $selectedEventObj->city }} | <i class="bi bi-calendar-event me-1 text-primary"></i>Pelaksanaan: {{ date('d M Y', strtotime($selectedEventObj->start_date)) }}</div>
                                </div>
                            </div>
                        @endif
                    @endif

                    {{-- Tampilkan Error Validasi jika ada --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4 mb-4 p-3" style="font-size: 13px;">
                            <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill me-2"></i>Pendaftaran gagal. Silakan periksa kembali data Anda:</h6>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- FORM PENDAFTARAN -->
                    <form id="registrationForm" action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <h5 class="fw-bold text-dark mb-3" style="font-size: 15px;"><i class="bi bi-trophy-fill text-primary me-2"></i>Kategori Kejuaraan</h5>
                        <div class="mb-4">
                            <label class="form-label">Pilih Kompetisi Kejuaraan <span class="text-danger">*</span></label>
                            <select name="event_id" class="form-select" required>
                                <option value="">-- Pilih Event Lomba Aktif --</option>
                                <!-- Looping Data Event yang Pendaftarannya Terbuka -->
                                @foreach($openEvents as $event)
                                    <option value="{{ $event->id }}" {{ $selectedEventId == $event->id ? 'selected' : '' }}>
                                        {{ $event->title }} ({{ $event->grade }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <h5 class="fw-bold text-dark mb-3 pt-3" style="font-size: 15px;"><i class="bi bi-person-badge-fill text-primary me-2"></i>Data Profil Pendaftar</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap Sesuai KTM <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="Nama lengkap Anda" value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIM (Nomor Induk Mahasiswa) <span class="text-danger">*</span></label>
                                <input type="text" name="nim" class="form-control" placeholder="Contoh: 241210053" value="{{ old('nim') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Alamat Email Aktif <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="contoh@student.mercubuana-yogya.ac.id" value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" placeholder="Contoh: 081234567xxx" value="{{ old('phone', Auth::check() ? Auth::user()->phone : '') }}" required>
                            </div>
                        </div>

                        <h5 class="fw-bold text-dark mb-3 pt-3" style="font-size: 15px;"><i class="bi bi-file-earmark-arrow-up-fill text-primary me-2"></i>Berkas Kelengkapan</h5>
                        <div class="mb-5">
                            <label class="form-label">Unggah Kartu Tanda Mahasiswa / Identitas Resmi <span class="text-danger">*</span></label>
                            <input class="form-control" type="file" name="ktm_file" accept=".pdf, .jpg, .jpeg, .png" required>
                            <div class="form-text small text-muted mt-1"><i class="bi bi-info-circle me-1"></i>Format yang didukung: PDF, JPG, JPEG, PNG. Ukuran file maksimal 2MB.</div>
                        </div>

                        <!-- TOMBOL SUBMIT -->
                        <div class="d-flex flex-column gap-2">
                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-pill shadow-sm" style="background-color: var(--primary); border: none; font-size: 15px; padding: 12px;">
                                <i class="bi bi-check-circle-fill me-2"></i> Kirim Data dan Proses Registrasi
                            </button>
                            <button type="button" class="btn btn-light btn-lg w-100 fw-bold text-secondary rounded-pill border" style="font-size: 15px; padding: 12px;" onclick="window.history.back();">
                                Batal
                            </button>
                        </div>
                    </form>

                </div>
            </div>
            
        </div>
    </div>

    <!-- =========================================================================
         MODAL POP-UP KEBERHASILAN & PEMBAYARAN WHATSAPP (DINAMIS)
         ========================================================================= -->
    <div class="modal fade" id="successRegistrationModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden text-center">

                {{-- Header hijau --}}
                <div style="background: linear-gradient(135deg, #059669 0%, #10B981 100%); padding: 36px 28px 24px;">
                    <div style="font-size: 4.5rem; line-height: 1; margin-bottom: 12px;">
                        <i class="bi bi-check-circle-fill text-white"></i>
                    </div>
                    <h3 class="fw-bold text-white mb-1" style="font-size: 22px;">Pendaftaran Berhasil!</h3>
                    <p class="mb-0" style="color:rgba(255,255,255,.8); font-size:13px;">
                        {{ session('reg_name') }} — NIM: {{ session('reg_nim') }}
                    </p>
                </div>

                <div class="modal-body p-4">

                    {{-- Info Event --}}
                    <div class="mb-4 p-3 rounded-3 text-start" style="background:#F8FAFC; border:1px solid #E2E8F0;">
                        <div class="text-muted fw-bold mb-1" style="font-size:11px; text-transform:uppercase; letter-spacing:.5px;">Event Terdaftar</div>
                        <div class="fw-bold text-dark" style="font-size:14px;">{{ session('reg_event_title') }}</div>
                    </div>

                    {{-- Info Biaya --}}
                    @php
                        $regFee = session('reg_fee', 0);
                        $waAdmin = session('reg_wa_admin');
                        $regName = session('reg_name', '');
                        $regNim  = session('reg_nim', '');
                        $eventTitle = session('reg_event_title', '');
                        $waMsg = urlencode("Halo Admin EventFTI, saya *{$regName}* (NIM: {$regNim}) telah mendaftar kejuaraan *{$eventTitle}*. Saya ingin melanjutkan pembayaran biaya pendaftaran sebesar *Rp " . number_format($regFee, 0, ',', '.') . "*. Mohon panduan selanjutnya.");
                    @endphp

                    @if($regFee > 0)
                        <div class="mb-4 p-3 rounded-3 text-center" style="background:#FFFBEB; border:1px solid #FDE68A;">
                            <div class="text-muted fw-bold mb-1" style="font-size:11px; text-transform:uppercase; letter-spacing:.5px;">Nominal Biaya Pendaftaran</div>
                            <div class="fw-bold" style="font-size:28px; color:#2563EB; letter-spacing:-0.5px;">
                                Rp {{ number_format($regFee, 0, ',', '.') }}
                            </div>
                            <p class="mb-0 small text-muted mt-1">Lakukan pembayaran melalui konfirmasi WhatsApp ke admin resmi.</p>
                        </div>

                        @if($waAdmin)
                            <a href="https://api.whatsapp.com/send?phone={{ $waAdmin }}&text={{ $waMsg }}"
                               target="_blank"
                               class="btn fw-bold rounded-pill w-100 mb-2 d-flex justify-content-center align-items-center gap-2"
                               style="background:#25D366; border-color:#25D366; color:#fff; font-size:15px; padding:13px;">
                                <i class="bi bi-whatsapp fs-5"></i> Konfirmasi & Bayar via WA Admin
                            </a>
                        @else
                            {{-- Fallback: gunakan nomor admin utama --}}
                            <a href="https://api.whatsapp.com/send?phone=6282137739897&text={{ $waMsg }}"
                               target="_blank"
                               class="btn fw-bold rounded-pill w-100 mb-2 d-flex justify-content-center align-items-center gap-2"
                               style="background:#25D366; border-color:#25D366; color:#fff; font-size:15px; padding:13px;">
                                <i class="bi bi-whatsapp fs-5"></i> Konfirmasi & Bayar via WA Admin
                            </a>
                        @endif
                    @else
                        <div class="mb-4 p-3 rounded-3" style="background:#F0FDF4; border:1px solid #BBF7D0;">
                            <div class="fw-bold text-success" style="font-size:22px; margin-bottom:4px;">🎁 Gratis!</div>
                            <p class="mb-0 small text-muted">Event ini tidak dikenakan biaya pendaftaran. Selamat bergabung!</p>
                        </div>
                    @endif

                    <button type="button" class="btn btn-light rounded-pill w-100 fw-bold text-secondary border py-2" onclick="window.location.href='{{ url('/kejuaraan') }}'">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Halaman Kejuaraan
                    </button>

                </div>
            </div>
        </div>
    </div>

    @if (session('success_registration'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var successModal = new bootstrap.Modal(document.getElementById('successRegistrationModal'));
                successModal.show();
            });
        </script>
    @endif
@endsection