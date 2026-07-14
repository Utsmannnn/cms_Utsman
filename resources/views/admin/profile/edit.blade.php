@extends('layouts.admin')

@section('title', 'Pengaturan Akun Admin')
@section('page_title', 'Pengaturan Akun Admin')

@section('custom_css')
<style>
    .admin-profile-card {
        background: var(--surface);
        border-radius: var(--radius-card);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-card);
        padding: 30px;
        text-align: center;
    }
    .admin-avatar-wrapper {
        position: relative;
        display: inline-block;
        margin-bottom: 20px;
    }
    .admin-avatar-img {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid var(--primary-light);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .admin-avatar-initials {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), #4F46E5);
        color: #fff;
        font-size: 42px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 4px solid var(--primary-light);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .admin-avatar-btn {
        position: absolute;
        bottom: 4px;
        right: 4px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--primary);
        border: 2px solid var(--surface);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    .admin-avatar-btn:hover {
        background: var(--primary-dark);
        transform: scale(1.1);
    }
    
    .admin-section-card {
        background: var(--surface);
        border-radius: var(--radius-card);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-card);
        padding: 28px;
        margin-bottom: 24px;
    }
    .admin-section-title {
        font-size: 14px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--text-2);
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pass-input-group {
        position: relative;
    }
    .pass-toggle-btn {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--text-3);
        cursor: pointer;
        font-size: 16px;
        z-index: 10;
        padding: 0;
    }
</style>
@endsection

@section('content')
<div class="breadcrumb-admin mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pengaturan Akun Admin</li>
        </ol>
    </nav>
</div>

<div class="row g-4">
    {{-- KOLOM KIRI: AVATAR CARD --}}
    <div class="col-lg-4 col-xl-3">
        <div class="admin-profile-card">
            <div class="admin-avatar-wrapper">
                @if($user->avatar && file_exists(public_path('uploads/avatars/' . $user->avatar)))
                    <img src="{{ asset('uploads/avatars/' . $user->avatar) }}" class="admin-avatar-img" alt="Foto Profil Admin">
                @else
                    <div class="admin-avatar-initials">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                @endif
                <label for="adminAvatarInput" class="admin-avatar-btn" title="Unggah Foto Baru">
                    <i class="bi bi-camera-fill"></i>
                </label>
            </div>

            <form action="{{ route('admin.profile.avatar') }}" method="POST" enctype="multipart/form-data" id="adminAvatarForm">
                @csrf
                <input type="file" id="adminAvatarInput" name="avatar" class="d-none" 
                       accept="image/png,image/jpg,image/jpeg,image/webp"
                       onchange="document.getElementById('adminAvatarForm').submit();">
            </form>

            <h4 class="fw-bold text-dark mb-1" style="font-size: 18px;">{{ $user->name }}</h4>
            <p class="text-muted small mb-3">{{ $user->email }}</p>

            <span class="badge px-3 py-2 rounded-pill fw-bold" style="background:var(--primary-light); color:var(--primary); font-size: 11px;">
                ⚙️ ADMINISTRATOR
            </span>

            @if($user->phone)
                <div class="text-muted small mt-3">
                    <i class="bi bi-whatsapp me-1 text-success"></i>{{ $user->phone }}
                </div>
            @endif
        </div>
    </div>

    {{-- KOLOM KANAN: FORM DATA & PASSWORD --}}
    <div class="col-lg-8 col-xl-9">
        {{-- ALERTS / VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="alert-admin alert-danger-admin mb-4">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- CARD 1: INFORMASI PROFIL --}}
        <div class="admin-section-card">
            <div class="admin-section-title">
                <i class="bi bi-person-fill-gear text-primary"></i> Detail Akun Administrator
            </div>
            
            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                @method('PATCH')
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-admin">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control-admin w-100" 
                               value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-admin">Alamat Email</label>
                        <input type="email" name="email" class="form-control-admin w-100" 
                               value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-admin">Nomor HP / WhatsApp</label>
                        <input type="text" name="phone" class="form-control-admin w-100" 
                               placeholder="Contoh: 081234567890" value="{{ old('phone', $user->phone) }}">
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" class="btn-primary-admin w-100 justify-content-center d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill"></i> Simpan Perubahan Profil
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- CARD 2: KEAMANAN & SANDI --}}
        <div class="admin-section-card">
            <div class="admin-section-title" style="border-bottom-color: var(--border);">
                <i class="bi bi-shield-lock-fill text-warning"></i> Ganti Kata Sandi Keamanan
            </div>

            <form action="{{ route('admin.profile.password') }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label-admin">Kata Sandi Saat Ini</label>
                        <div class="pass-input-group">
                            <input type="password" name="current_password" id="current_password" class="form-control-admin w-100" required autocomplete="current-password">
                            <button type="button" class="pass-toggle-btn" onclick="togglePassVisibility('current_password')">
                                <i class="bi bi-eye-slash-fill" id="current_password_icon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label-admin">Kata Sandi Baru</label>
                        <div class="pass-input-group">
                            <input type="password" name="password" id="password" class="form-control-admin w-100" required autocomplete="new-password">
                            <button type="button" class="pass-toggle-btn" onclick="togglePassVisibility('password')">
                                <i class="bi bi-eye-slash-fill" id="password_icon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label-admin">Konfirmasi Sandi Baru</label>
                        <div class="pass-input-group">
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control-admin w-100" required autocomplete="new-password">
                            <button type="button" class="pass-toggle-btn" onclick="togglePassVisibility('password_confirmation')">
                                <i class="bi bi-eye-slash-fill" id="password_confirmation_icon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn-primary-admin d-inline-flex align-items-center gap-2">
                            <i class="bi bi-key-fill"></i> Perbarui Kata Sandi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('custom_js')
<script>
    function togglePassVisibility(inputId) {
        var input = document.getElementById(inputId);
        var icon = document.getElementById(inputId + '_icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye-slash-fill');
            icon.classList.add('bi-eye-fill');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-fill');
            icon.classList.add('bi-eye-slash-fill');
        }
    }
</script>
@endsection
