<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun — EventFTI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563EB;
            --primary-dark: #1D4ED8;
            --accent: #2563EB;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #F1F5F9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .auth-card {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(15,23,42,.12);
            max-width: 960px;
            width: 100%;
            display: flex;
        }
        .auth-brand {
            width: 380px;
            min-width: 380px;
            background: linear-gradient(135deg, #2563EB 0%, #1e40af 100%);
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .auth-brand::before {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 280px; height: 280px;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
        }
        .auth-brand::after {
            content: '';
            position: absolute;
            bottom: -60px; left: -40px;
            width: 220px; height: 220px;
            border-radius: 50%;
            background: rgba(255,255,255,.05);
        }
        .brand-logo {
            display: flex; align-items: center; gap: 12px;
            position: relative; z-index: 1;
        }
        .brand-logo-icon {
            width: 44px; height: 44px;
            background: rgba(255,255,255,.15);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: var(--accent);
        }
        .brand-logo-text { font-size: 24px; font-weight: 800; color: #fff; }
        .brand-logo-text span { color: var(--accent); }
        .brand-tagline { position: relative; z-index: 1; }
        .brand-tagline h2 { font-size: 26px; font-weight: 800; color: #fff; line-height: 1.3; margin-bottom: 12px; }
        .brand-tagline p { color: rgba(255,255,255,.65); font-size: 13px; line-height: 1.7; }
        .brand-footer { color: rgba(255,255,255,.35); font-size: 12px; position: relative; z-index: 1; }

        .auth-form {
            flex: 1;
            padding: 40px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .auth-form h3 { font-size: 22px; font-weight: 800; color: #0F172A; margin-bottom: 4px; }
        .auth-form .subtitle { font-size: 13px; color: #64748B; margin-bottom: 28px; }

        .field-label {
            font-size: 12px; font-weight: 700; color: #475569;
            margin-bottom: 6px; display: block; letter-spacing: .3px;
        }
        .input-wrap {
            display: flex; align-items: center;
            border: 1.5px solid #E2E8F0;
            border-radius: 12px; overflow: hidden;
            transition: border-color .2s, box-shadow .2s;
            background: #FAFBFC;
        }
        .input-wrap:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
            background: #fff;
        }
        .input-icon { padding: 0 14px; color: #94A3B8; font-size: 16px; flex-shrink: 0; }
        .input-wrap:focus-within .input-icon { color: var(--primary); }
        .input-field {
            flex: 1; border: none; outline: none;
            padding: 11px 16px 11px 0;
            font-size: 14px; font-family: 'Plus Jakarta Sans', sans-serif;
            background: transparent; color: #0F172A;
        }
        .select-field {
            flex: 1; border: none; outline: none;
            padding: 11px 16px 11px 4px;
            font-size: 14px; font-family: 'Plus Jakarta Sans', sans-serif;
            background: transparent; color: #0F172A;
            -webkit-appearance: none;
        }
        .btn-auth {
            background: var(--primary); color: #fff;
            border: none; border-radius: 30px;
            padding: 13px; font-size: 15px; font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            width: 100%; cursor: pointer; transition: all .2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-auth:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37,99,235,.25);
        }
        .alert-auth {
            border-radius: 12px; padding: 12px 16px;
            font-size: 13px; margin-bottom: 18px; border: none;
        }
        .alert-danger-auth { background: #FEF2F2; color: #DC2626; }
    </style>
</head>
<body>
    <div class="auth-card">

        {{-- PANEL KIRI --}}
        <div class="auth-brand d-none d-lg-flex flex-column">
            <div class="brand-logo">
                <div class="brand-logo-icon"><i class="bi bi-hexagon-fill"></i></div>
                <div class="brand-logo-text">Event<span>FTI</span></div>
            </div>
            <div class="brand-tagline">
                <h2>Bergabung dengan Komunitas Kompetisi FTI</h2>
                <p>Daftarkan akun Anda untuk mengikuti event kejuaraan, mengunggah berkas identitas, dan memantau status pendaftaran secara digital.</p>
            </div>
            <div class="brand-footer">&copy; 2026 Fakultas Teknologi Informasi UMBY</div>
        </div>

        {{-- PANEL KANAN --}}
        <div class="auth-form">
            <h3>Buat Akun Baru</h3>
            <p class="subtitle">Lengkapi formulir di bawah untuk mendaftar ke sistem EventFTI.</p>

            @if($errors->any())
            <div class="alert-auth alert-danger-auth">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <ul class="mb-0 ps-2" style="list-style:none; padding-left:0 !important;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="row g-3 mb-0">
                    <div class="col-12">
                        <label class="field-label">Nama Lengkap</label>
                        <div class="input-wrap">
                            <span class="input-icon"><i class="bi bi-person-fill"></i></span>
                            <input type="text" name="name" class="input-field"
                                   placeholder="Nama Lengkap Anda"
                                   value="{{ old('name') }}" required autofocus>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="field-label">Alamat Email</label>
                        <div class="input-wrap">
                            <span class="input-icon"><i class="bi bi-envelope-fill"></i></span>
                            <input type="email" name="email" class="input-field"
                                   placeholder="nama@email.com"
                                   value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="field-label">Daftar Sebagai</label>
                        <div class="input-wrap">
                            <span class="input-icon"><i class="bi bi-person-badge-fill"></i></span>
                            <select name="role" class="select-field">
                                <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>👤 Peserta / Umum</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>⚡ Administrator (Dashboard)</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <label class="field-label">Kata Sandi</label>
                        <div class="input-wrap">
                            <span class="input-icon"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password" class="input-field"
                                   placeholder="Min. 8 karakter" required>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <label class="field-label">Konfirmasi Kata Sandi</label>
                        <div class="input-wrap">
                            <span class="input-icon"><i class="bi bi-shield-check"></i></span>
                            <input type="password" name="password_confirmation" class="input-field"
                                   placeholder="Ulangi kata sandi" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-auth mt-4 mb-3">
                    <i class="bi bi-person-plus-fill"></i> Buat Akun Sekarang
                </button>

                <div class="text-center" style="font-size:13px; color:#64748B;">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"
                       style="color:var(--primary); font-weight:700; text-decoration:none;">
                        Masuk di Sini
                    </a>
                </div>
            </form>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
