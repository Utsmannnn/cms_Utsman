<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — EventFTI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:       #2563EB;
            --primary-dark:  #1D4ED8;
            --primary-light: #EFF6FF;
            --navy:          #0F172A;
            --navy-mid:      #1E293B;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #F1F5F9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        /* ── Auth Card Wrapper ── */
        .auth-card {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(15,23,42,.15);
            max-width: 960px;
            width: 100%;
            display: flex;
            min-height: 580px;
        }

        /* ════════════════════════
           LEFT BRAND PANEL
           Navy dark + blue accents
        ════════════════════════ */
        .auth-brand {
            width: 420px;
            min-width: 420px;
            background: linear-gradient(145deg, #0F172A 0%, #1E293B 60%, #162444 100%);
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        /* Decorative glowing blobs */
        .auth-brand::before {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 280px; height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37,99,235,.25) 0%, transparent 70%);
        }
        .auth-brand::after {
            content: '';
            position: absolute;
            bottom: -60px; left: -40px;
            width: 220px; height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37,99,235,.15) 0%, transparent 70%);
        }

        /* Brand logo */
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }
        .brand-logo-icon {
            width: 44px; height: 44px;
            background: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
            box-shadow: 0 4px 16px rgba(37,99,235,.5);
            flex-shrink: 0;
        }
        .brand-logo-text {
            font-size: 24px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.5px;
        }
        /* "FTI" uses light-blue — visible on dark navy background */
        .brand-logo-text span { color: #93C5FD; }

        /* Tagline section */
        .brand-tagline {
            position: relative;
            z-index: 1;
        }
        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(37,99,235,.2);
            border: 1px solid rgba(147,197,253,.25);
            color: #93C5FD;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 5px 12px;
            border-radius: 30px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .brand-tagline h2 {
            font-size: 28px;
            font-weight: 800;
            color: #fff;
            line-height: 1.3;
            margin-bottom: 14px;
        }
        .brand-tagline p {
            color: rgba(255,255,255,.5);
            font-size: 14px;
            line-height: 1.75;
        }

        /* Footer */
        .brand-footer {
            color: rgba(255,255,255,.28);
            font-size: 12px;
            position: relative;
            z-index: 1;
        }

        /* ════════════════════════
           RIGHT FORM PANEL
        ════════════════════════ */
        .auth-form {
            flex: 1;
            padding: 48px 52px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
        }
        .auth-form h3 {
            font-size: 26px;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 4px;
        }
        .auth-form .subtitle {
            font-size: 14px;
            color: #64748B;
            margin-bottom: 32px;
        }
        .field-label {
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 6px;
            display: block;
            letter-spacing: .5px;
            text-transform: uppercase;
        }
        .input-wrap {
            display: flex;
            align-items: center;
            border: 1.5px solid #E2E8F0;
            border-radius: 12px;
            overflow: hidden;
            transition: border-color .2s, box-shadow .2s;
            background: #F8FAFC;
        }
        .input-wrap:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
            background: #fff;
        }
        .input-icon {
            padding: 0 14px;
            color: #94A3B8;
            font-size: 16px;
            flex-shrink: 0;
        }
        .input-wrap:focus-within .input-icon { color: var(--primary); }
        .input-field {
            flex: 1;
            border: none;
            outline: none;
            padding: 13px 16px 13px 0;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: transparent;
            color: #0F172A;
        }
        .btn-auth {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #fff;
            border: none;
            border-radius: 30px;
            padding: 14px;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            width: 100%;
            cursor: pointer;
            transition: all .2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-auth:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, #1e3a8a 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(37,99,235,.3);
        }
        .alert-auth {
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            margin-bottom: 20px;
            border: none;
        }
        .alert-success-auth { background: #ECFDF5; color: #059669; }
        .alert-danger-auth  { background: #FEF2F2; color: #DC2626; }

        @media (max-width: 768px) {
            .auth-brand { display: none !important; }
            .auth-form  { padding: 36px 28px; }
        }
    </style>
</head>
<body>
    <div class="auth-card">

        {{-- ── PANEL KIRI: Navy + Blue accents ── --}}
        <div class="auth-brand d-none d-lg-flex flex-column">
            <div class="brand-logo">
                <div class="brand-logo-icon"><i class="bi bi-hexagon-fill"></i></div>
                <div class="brand-logo-text">Event<span>FTI</span></div>
            </div>
            <div class="brand-tagline">
                <div class="brand-badge">
                    <i class="bi bi-shield-check-fill"></i> Portal Resmi FTI UMBY
                </div>
                <h2>Kelola Kompetisi Digital dengan Mudah</h2>
                <p>Akses pusat kontrol terpadu untuk administrasi kegiatan kemahasiswaan, verifikasi berkas peserta, dan penerbitan sertifikat kejuaraan.</p>
            </div>
            <div class="brand-footer">&copy; 2026 Fakultas Teknologi Informasi UMBY</div>
        </div>

        {{-- ── PANEL KANAN: Clean white form ── --}}
        <div class="auth-form">
            <h3>Selamat Datang Kembali</h3>
            <p class="subtitle">Masuk menggunakan akun yang terdaftar di sistem EventFTI.</p>

            @if(session('status'))
            <div class="alert-auth alert-success-auth">
                <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
            </div>
            @endif

            @if($errors->any())
            <div class="alert-auth alert-danger-auth">
                <i class="bi bi-exclamation-triangle me-2"></i>
                @foreach($errors->all() as $error){{ $error }}@if(!$loop->last), @endif @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label class="field-label">Alamat Email</label>
                    <div class="input-wrap">
                        <span class="input-icon"><i class="bi bi-envelope-fill"></i></span>
                        <input type="email" name="email" class="input-field"
                               placeholder="nama@email.com"
                               value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="field-label mb-0">Kata Sandi</label>
                        @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           style="font-size:12px; color:var(--primary); font-weight:600; text-decoration:none;">
                            Lupa Password?
                        </a>
                        @endif
                    </div>
                    <div class="input-wrap">
                        <span class="input-icon"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password" class="input-field"
                               placeholder="Masukkan kata sandi" required>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 mb-4">
                    <input type="checkbox" name="remember" id="remember_me"
                           style="width:16px;height:16px;accent-color:var(--primary);">
                    <label for="remember_me" style="font-size:13px; color:#64748B; cursor:pointer;">Ingat Saya</label>
                </div>

                <button type="submit" class="btn-auth mb-4">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk ke Aplikasi
                </button>

                <div class="text-center" style="font-size:14px; color:#64748B;">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                       style="color:var(--primary); font-weight:700; text-decoration:none;">
                        Daftar Sekarang
                    </a>
                </div>
            </form>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
