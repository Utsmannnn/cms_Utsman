@extends('layouts.main')

@section('title', 'Pengaturan Akun')

@section('custom_css')
<style>
    :root {
        --primary: #2563EB;
        --primary-light: #EFF6FF;
        --primary-dark: #1D4ED8;
        --accent: #2563EB;
        --text-1: #0F172A;
        --text-2: #475569;
        --text-3: #94A3B8;
        --border: #E2E8F0;
        --bg: #F1F5F9;
        --surface: #FFFFFF;
        --success: #10B981;
        --danger: #EF4444;
        --radius-card: 16px;
        --radius-input: 12px;
        --shadow-card: 0 4px 24px rgba(15,23,42,.08);
    }

    .profile-header {
        background: #ffffff;
        padding: 32px 0;
        border-bottom: 1px solid var(--border);
        margin-bottom: 40px;
    }

    .profile-sidebar-card {
        background: var(--surface);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card);
        border: 1px solid var(--border);
        overflow: hidden;
    }
    .avatar-wrapper { position: relative; display: inline-block; }
    .avatar-img {
        width: 96px; height: 96px;
        border-radius: 50%; object-fit: cover;
        border: 4px solid var(--surface);
        box-shadow: 0 4px 16px rgba(0,0,0,.12);
    }
    .avatar-initials {
        width: 96px; height: 96px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), #6366f1);
        color: #fff;
        font-size: 38px; font-weight: 800;
        display: flex; align-items: center; justify-content: center;
        border: 4px solid var(--surface);
        box-shadow: 0 4px 16px rgba(0,0,0,.12);
    }
    .avatar-cam-btn {
        position: absolute; bottom: 2px; right: 2px;
        width: 28px; height: 28px;
        border-radius: 50%;
        background: var(--primary);
        border: 2px solid var(--surface);
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        color: #fff; font-size: 12px;
        transition: all .2s;
    }
    .avatar-cam-btn:hover { background: var(--primary-dark); transform: scale(1.1); }

    /* Sidebar Nav Pills */
    .profile-nav-link {
        display: flex; align-items: center; gap: 10px;
        padding: 11px 16px;
        border-radius: 10px;
        margin: 2px 8px;
        font-size: 14px; font-weight: 600;
        color: var(--text-2);
        text-decoration: none;
        transition: all .2s;
        border: none; background: none; width: calc(100% - 16px); cursor: pointer;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .profile-nav-link:hover { background: var(--bg); color: var(--primary); }
    .profile-nav-link.active {
        background: var(--primary);
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(37,99,235,.25);
    }
    .profile-nav-link.active i { color: #fff !important; }
    .profile-nav-link i { font-size: 16px; width: 18px; text-align: center; }
    .profile-nav-link.danger-link { color: var(--danger); }
    .profile-nav-link.danger-link:hover { background: #FEF2F2; }

    /* Content Cards */
    .section-card {
        background: var(--surface);
        border-radius: var(--radius-card);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-card);
        padding: 28px;
        margin-bottom: 20px;
    }
    .section-card-title {
        font-size: 11px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 1px;
        color: var(--text-3);
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border);
    }
    .field-label {
        font-size: 12px; font-weight: 700;
        color: var(--text-2); margin-bottom: 6px;
        display: block;
    }
    .field-input {
        width: 100%;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-input);
        padding: 11px 16px;
        font-size: 14px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--text-1);
        background: #FAFBFC;
        transition: all .2s;
    }
    .field-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        background: var(--surface);
        outline: none;
    }
    .btn-save {
        background: var(--primary);
        color: #fff; border: none;
        border-radius: 30px; padding: 11px 28px;
        font-size: 14px; font-weight: 700;
        font-family: 'Plus Jakarta Sans', sans-serif;
        cursor: pointer; transition: all .2s;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-save:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(37,99,235,.2);
    }

    /* Alerts */
    .alert-profile {
        border-radius: var(--radius-card);
        padding: 14px 18px; font-size: 14px;
        border: none; margin-bottom: 20px;
        display: flex; align-items: flex-start; gap: 10px;
    }
    .alert-success-p { background: #ECFDF5; color: #059669; }
    .alert-danger-p  { background: #FEF2F2; color: #DC2626; }

    /* Password show toggle */
    .pass-wrap {
        display: flex;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-input);
        overflow: hidden;
        transition: border-color .2s, box-shadow .2s;
        background: #FAFBFC;
    }
    .pass-wrap:focus-within {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        background: #fff;
    }
    .pass-input {
        flex: 1; border: none; outline: none;
        padding: 11px 16px;
        font-size: 14px; font-family: 'Plus Jakarta Sans', sans-serif;
        background: transparent; color: var(--text-1);
    }
    .pass-toggle {
        padding: 0 14px; border: none;
        background: transparent; color: var(--text-3);
        cursor: pointer; font-size: 16px; transition: color .2s;
    }
    .pass-toggle:hover { color: var(--primary); }

    .danger-zone {
        background: #FFF5F5;
        border: 1.5px solid #FECACA;
        border-radius: var(--radius-card);
        padding: 24px 28px;
    }
    .char-counter { font-size: 11px; color: var(--text-3); }
</style>
@endsection

@section('content')

    {{-- Page Header --}}
    <div class="profile-header">
        <div class="container" style="max-width: 1080px;">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--text-3); font-size: 13px;">Beranda</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page" style="color: var(--text-1); font-size: 13px; font-weight: 600;">Pengaturan Akun</li>
                </ol>
            </nav>
            <h1 style="font-size: 28px; font-weight: 800; color: var(--text-1); letter-spacing: -0.5px; margin: 0 0 6px 0;">Pengaturan Akun</h1>
            <p class="text-muted mb-0" style="font-size: 14px;">Kelola informasi profil, detail akademik, dan keamanan akun Anda.</p>
        </div>
    </div>

    {{-- Profile Body --}}
    <div class="container pb-5" style="max-width: 1080px;">
        <div class="row g-4">

            {{-- SIDEBAR KIRI --}}
            <div class="col-lg-3">
                <div class="profile-sidebar-card">

                    {{-- Avatar + Upload --}}
                    <div class="text-center p-4 pb-3">
                        <div class="d-inline-block position-relative mb-3">
                            <div class="avatar-wrapper">
                                @if($user->avatar && file_exists(public_path('uploads/avatars/' . $user->avatar)))
                                    <img src="{{ asset('uploads/avatars/' . $user->avatar) }}" class="avatar-img" alt="Foto Profil">
                                @else
                                    <div class="avatar-initials">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                @endif
                                <label for="avatarInput" class="avatar-cam-btn" title="Ganti Foto">
                                    <i class="bi bi-camera-fill"></i>
                                </label>
                            </div>
                        </div>
                        <form action="{{ route('profile.avatar') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="file" id="avatarInput" name="avatar" class="d-none"
                                   accept="image/png,image/jpg,image/jpeg,image/webp"
                                   onchange="this.form.submit()">
                        </form>
                        <div class="fw-bold text-dark" style="font-size:15px;">{{ $user->name }}</div>
                        <div class="text-muted" style="font-size:12px; margin:2px 0 6px;">{{ $user->email }}</div>
                        <span style="background:var(--primary-light);color:var(--primary);border-radius:20px;padding:4px 14px;font-size:11px;font-weight:700;">
                            👤 Peserta
                        </span>
                        @if($user->institution)
                        <div class="text-muted mt-2" style="font-size:12px;">
                            <i class="bi bi-building me-1"></i>{{ $user->institution }}
                        </div>
                        @endif
                    </div>

                    <hr class="mx-0 my-0" style="border-color:var(--border);">

                    {{-- Nav --}}
                    <div class="py-2">
                        <button class="profile-nav-link active" data-bs-toggle="pill" data-bs-target="#tab-info" type="button">
                            <i class="bi bi-person-fill"></i> Informasi Profil
                        </button>
                        <button class="profile-nav-link" data-bs-toggle="pill" data-bs-target="#tab-password" type="button">
                            <i class="bi bi-shield-lock-fill" style="color:var(--accent);"></i> Keamanan & Sandi
                        </button>
                        <button class="profile-nav-link danger-link" data-bs-toggle="pill" data-bs-target="#tab-danger" type="button">
                            <i class="bi bi-trash3-fill"></i> Hapus Akun
                        </button>
                    </div>
                </div>
            </div>

            {{-- MAIN CONTENT --}}
            <div class="col-lg-9">

                {{-- Alerts --}}
                @if(session('success'))
                <div class="alert-profile alert-success-p">
                    <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif
                @if($errors->any())
                <div class="alert-profile alert-danger-p">
                    <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0 mt-1"></i>
                    <ul class="mb-0 ps-2">
                        @foreach($errors->all() as $e)<li style="font-size:13px;">{{ $e }}</li>@endforeach
                    </ul>
                </div>
                @endif

                <div class="tab-content">

                    {{-- ══ TAB 1: INFORMASI PROFIL ══ --}}
                    <div class="tab-pane fade show active" id="tab-info">

                        {{-- Data Akun --}}
                        <div class="section-card">
                            <div class="section-card-title">
                                <i class="bi bi-person-circle me-2"></i>Data Akun
                            </div>
                            <form action="{{ route('profile.update') }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="institution" value="{{ $user->institution }}">
                                <input type="hidden" name="nim_nip" value="{{ $user->nim_nip }}">
                                <input type="hidden" name="bio" value="{{ $user->bio }}">

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="field-label">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="field-input"
                                               value="{{ old('name', $user->name) }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="field-label">Alamat Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="field-input"
                                               value="{{ old('email', $user->email) }}" required>
                                        @if(!$user->email_verified_at)
                                        <div class="mt-1" style="font-size:11px;color:var(--accent);">
                                            <i class="bi bi-exclamation-circle me-1"></i>Belum diverifikasi
                                        </div>
                                        @else
                                        <div class="mt-1" style="font-size:11px;color:var(--success);">
                                            <i class="bi bi-check-circle me-1"></i>Terverifikasi
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="field-label">Nomor WhatsApp / HP</label>
                                    <input type="text" name="phone" class="field-input"
                                           value="{{ old('phone', $user->phone) }}"
                                           placeholder="0812-xxxx-xxxx">
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn-save">
                                        <i class="bi bi-check-lg"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Identitas Akademik --}}
                        <div class="section-card">
                            <div class="section-card-title">
                                <i class="bi bi-mortarboard me-2"></i>Identitas Akademik
                            </div>
                            <form action="{{ route('profile.update') }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="name" value="{{ $user->name }}">
                                <input type="hidden" name="email" value="{{ $user->email }}">
                                <input type="hidden" name="phone" value="{{ $user->phone }}">

                                <div class="row g-3 mb-3">
                                    <div class="col-md-8">
                                        <label class="field-label">Nama Universitas / Institusi</label>
                                        <input type="text" name="institution" class="field-input"
                                               value="{{ old('institution', $user->institution) }}"
                                               placeholder="Universitas Mercu Buana Yogyakarta">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="field-label">NIM / NIP</label>
                                        <input type="text" name="nim_nip" class="field-input"
                                               value="{{ old('nim_nip', $user->nim_nip) }}"
                                               placeholder="Nomor Induk">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="field-label d-flex justify-content-between">
                                        <span>Bio Singkat</span>
                                        <span class="char-counter" id="bioCounter">{{ strlen($user->bio ?? '') }}/500</span>
                                    </label>
                                    <textarea name="bio" class="field-input" rows="3" maxlength="500"
                                              placeholder="Ceritakan sedikit tentang diri Anda..."
                                              oninput="document.getElementById('bioCounter').textContent=this.value.length+'/500'">{{ old('bio', $user->bio) }}</textarea>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn-save">
                                        <i class="bi bi-check-lg"></i> Simpan Identitas
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>

                    {{-- ══ TAB 2: KEAMANAN ══ --}}
                    <div class="tab-pane fade" id="tab-password">
                        <div class="section-card">
                            <div class="section-card-title">
                                <i class="bi bi-shield-lock me-2"></i>Ubah Kata Sandi
                            </div>
                            <form action="{{ route('profile.password') }}" method="POST">
                                @csrf @method('PATCH')

                                <div class="mb-3">
                                    <label class="field-label">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
                                    <div class="pass-wrap">
                                        <input type="password" name="current_password" id="p1" class="pass-input" placeholder="Kata sandi lama" required>
                                        <button type="button" class="pass-toggle" onclick="togglePass('p1',this)"><i class="bi bi-eye"></i></button>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="field-label">Kata Sandi Baru <span class="text-danger">*</span></label>
                                    <div class="pass-wrap">
                                        <input type="password" name="password" id="p2" class="pass-input" placeholder="Min. 8 karakter" required>
                                        <button type="button" class="pass-toggle" onclick="togglePass('p2',this)"><i class="bi bi-eye"></i></button>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="field-label">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                                    <input type="password" name="password_confirmation" class="field-input" placeholder="Ketik ulang" required>
                                </div>

                                <div class="mb-4 p-3" style="background:var(--bg);border-radius:12px;">
                                    <div class="fw-semibold text-dark mb-2" style="font-size:13px;">
                                        <i class="bi bi-info-circle me-1" style="color:var(--primary);"></i>Tips Kata Sandi Aman
                                    </div>
                                    <ul class="mb-0 ps-3 text-muted" style="font-size:12px;">
                                        <li>Minimal 8 karakter</li>
                                        <li>Kombinasikan huruf besar, kecil, angka, dan simbol</li>
                                        <li>Hindari nama atau tanggal lahir Anda</li>
                                    </ul>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn-save">
                                        <i class="bi bi-shield-check"></i> Perbarui Kata Sandi
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- ══ TAB 3: HAPUS AKUN ══ --}}
                    <div class="tab-pane fade" id="tab-danger">
                        <div class="danger-zone">
                            <div class="d-flex align-items-start gap-3 mb-4">
                                <div style="width:44px;height:44px;border-radius:12px;background:#FEE2E2;display:flex;align-items:center;justify-content:center;font-size:20px;color:var(--danger);flex-shrink:0;">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-danger mb-1">Zona Berbahaya</div>
                                    <p class="text-muted mb-0" style="font-size:13px; line-height:1.6;">
                                        Menghapus akun bersifat <strong>permanen</strong> dan tidak bisa dibatalkan. Semua data profil, riwayat pendaftaran, dan informasi terkait akan dihapus sepenuhnya.
                                    </p>
                                </div>
                            </div>

                            <button class="btn btn-outline-danger fw-semibold" style="border-radius:10px; font-size:14px;"
                                    data-bs-toggle="collapse" data-bs-target="#deleteZone">
                                <i class="bi bi-trash3 me-1"></i> Saya Ingin Menghapus Akun Ini
                            </button>

                            <div class="collapse mt-4" id="deleteZone">
                                <div class="pt-4" style="border-top:1px solid #FECACA;">
                                    <p class="text-muted mb-3" style="font-size:13px;">
                                        Untuk konfirmasi, masukkan kata sandi Anda saat ini:
                                    </p>
                                    <form action="{{ route('profile.destroy') }}" method="POST">
                                        @csrf @method('DELETE')
                                        <div class="mb-3" style="max-width:320px;">
                                            <label class="field-label">Kata Sandi <span class="text-danger">*</span></label>
                                            <input type="password" name="password" class="field-input" placeholder="Kata sandi Anda" required>
                                        </div>
                                        <button type="submit" class="btn btn-danger fw-bold px-4"
                                                style="border-radius:10px; font-size:14px;"
                                                onclick="return confirm('Apakah Anda yakin? Tindakan ini tidak bisa dibatalkan!')">
                                            <i class="bi bi-trash3-fill me-1"></i> Ya, Hapus Akun Saya
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>{{-- end tab-content --}}
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    function togglePass(id, btn) {
        const inp = document.getElementById(id);
        const ico = btn.querySelector('i');
        inp.type = inp.type === 'password' ? 'text' : 'password';
        ico.classList.toggle('bi-eye');
        ico.classList.toggle('bi-eye-slash');
    }
    // Aktifkan tab berdasarkan anchor hash jika ada
    const hash = window.location.hash;
    if (hash) {
        const tabEl = document.querySelector('[data-bs-target="' + hash + '"]');
        if (tabEl) {
            document.querySelectorAll('.profile-nav-link').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tab-pane').forEach(el => { el.classList.remove('show','active'); });
            tabEl.classList.add('active');
            const target = document.querySelector(hash);
            if (target) { target.classList.add('show','active'); }
        }
    }
    // Klik nav = simpan status active & ganti tab pane secara manual
    document.querySelectorAll('.profile-nav-link').forEach(btn => {
        btn.addEventListener('click', () => {
            // Hapus kelas aktif dari semua tombol navigasi
            document.querySelectorAll('.profile-nav-link').forEach(b => b.classList.remove('active'));
            // Tambahkan kelas aktif ke tombol yang diklik
            btn.classList.add('active');

            // Ambil target selektor id tab pane (misal: #tab-info)
            const targetId = btn.getAttribute('data-bs-target');
            
            // Sembunyikan semua tab pane
            document.querySelectorAll('.tab-pane').forEach(el => {
                el.classList.remove('show', 'active');
            });
            
            // Tampilkan tab pane target
            const targetPane = document.querySelector(targetId);
            if (targetPane) {
                targetPane.classList.add('show', 'active');
            }
        });
    });
</script>
@endsection
