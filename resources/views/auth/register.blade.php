<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Veloura Suit</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        :root {
            --gold:      #C9A84C;
            --gold-light:#E8C97A;
            --gold-dim:  rgba(201,168,76,.12);
            --black:     #0A0A0A;
            --dark:      #111111;
            --border:    rgba(255,255,255,.08);
            --muted:     #6B6B6B;
            --white:     #F5F3EE;
            --text:      #E0DDD8;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--black);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            flex: 1;
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }

        .left-bg {
            position: absolute; inset: 0;
            background-image: url('https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=900&q=80');
            background-size: cover;
            background-position: center top;
            filter: brightness(.4) saturate(.7);
            transform: scale(1.04);
            transition: transform 8s ease;
        }

        .left-bg.loaded { transform: scale(1); }

        .left-panel::after {
            content: '';
            position: absolute; top: 0; right: 0;
            width: 2px; height: 100%;
            background: linear-gradient(to bottom, transparent, var(--gold), transparent);
            opacity: .5;
        }

        .left-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(10,10,10,.75) 0%, rgba(10,10,10,.25) 60%, transparent 100%);
        }

        .left-content {
            position: relative; z-index: 2;
            height: 100%;
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 36px 40px;
        }

        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-icon {
            width: 42px; height: 42px;
            background: var(--gold); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--black); font-size: 20px;
        }
        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 20px; font-weight: 700;
            color: var(--white); letter-spacing: .02em;
        }
        .brand-sub {
            font-size: 10px; font-weight: 500;
            color: var(--gold); letter-spacing: .18em; text-transform: uppercase;
        }

        .premium-tag {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(201,168,76,.12); border: 1px solid rgba(201,168,76,.25);
            padding: 6px 14px; border-radius: 20px;
            font-size: 11px; font-weight: 500; color: var(--gold);
            margin-bottom: 24px;
        }

        .hero-headline {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4vw, 46px); font-weight: 800;
            line-height: 1.12; color: var(--white); margin-bottom: 10px;
        }
        .hero-headline span { color: var(--gold); }

        .hero-sub {
            font-size: 14px; color: rgba(224,221,216,.6);
            line-height: 1.6; max-width: 340px;
        }

        /* Features list */
        .features {
            list-style: none;
            margin-top: 28px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .features li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: rgba(224,221,216,.7);
        }

        .feat-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--gold);
            flex-shrink: 0;
        }

        .left-footer { font-size: 11px; color: rgba(107,107,107,.7); }

        /* ── RIGHT PANEL ── */
        .right-panel {
            width: 500px; flex-shrink: 0;
            background: var(--dark);
            display: flex; align-items: center; justify-content: center;
            padding: 40px 48px;
            position: relative;
            overflow-y: auto;
        }

        .right-panel::before {
            content: '';
            position: absolute; top: -120px; right: -120px;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(201,168,76,.05) 0%, transparent 70%);
            border-radius: 50%; pointer-events: none;
        }

        .register-box { width: 100%; max-width: 400px; }

        .register-title {
            font-family: 'Playfair Display', serif;
            font-size: 30px; font-weight: 800;
            color: var(--white); margin-bottom: 6px;
        }

        .register-sub {
            font-size: 13px; color: var(--muted);
            margin-bottom: 28px;
        }

        /* Form */
        .form-row    { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .form-full   { grid-column: 1/-1; }
        .form-group  { margin-bottom: 14px; }

        .form-label {
            display: block;
            font-size: 12px; font-weight: 600;
            color: rgba(224,221,216,.7);
            margin-bottom: 7px; letter-spacing: .04em;
        }

        .input-wrap { position: relative; }

        .input-icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            color: var(--muted); font-size: 16px; pointer-events: none;
        }

        .form-input {
            width: 100%;
            background: rgba(255,255,255,.04);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 14px 12px 42px;
            font-size: 13px; color: var(--white);
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color .2s, background .2s;
        }

        .form-input:focus {
            border-color: rgba(201,168,76,.5);
            background: rgba(201,168,76,.03);
        }

        .form-input::placeholder { color: rgba(107,107,107,.5); }

        .form-input.is-error { border-color: rgba(239,68,68,.4); }
        .error-msg { font-size: 11px; color: #F87171; margin-top: 4px; }

        /* Select */
        select.form-input { padding-left: 42px; cursor: pointer; }
        select.form-input option { background: #1a1a1a; }

        /* Divider */
        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 4px 0 16px;
        }
        .divider-line { flex: 1; height: 1px; background: var(--border); }
        .divider-text { font-size: 11px; color: var(--muted); white-space: nowrap; }

        /* Submit */
        .btn-submit {
            width: 100%; padding: 13px;
            background: var(--gold); border: none; border-radius: 10px;
            color: var(--black);
            font-family: 'Inter', sans-serif;
            font-size: 14px; font-weight: 700; letter-spacing: .05em;
            cursor: pointer; transition: all .2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 4px;
        }

        .btn-submit:hover {
            background: var(--gold-light);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(201,168,76,.2);
        }

        .login-link {
            text-align: center; margin-top: 18px;
            font-size: 12px; color: var(--muted);
        }

        .login-link a {
            color: var(--gold); text-decoration: none;
            font-weight: 600; transition: color .15s;
        }

        .login-link a:hover { color: var(--gold-light); }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .left-panel { display: none; }
            .right-panel {
                width: 100%; min-height: 100vh;
                padding: 40px 24px;
                background: var(--black);
            }
        }

        @media (max-width: 600px) {
            .form-row { grid-template-columns: 1fr; }
            .right-panel { padding: 32px 20px; }
            .register-title { font-size: 24px; }
        }
    </style>
</head>
<body>

{{-- ── LEFT PANEL ── --}}
<div class="left-panel">
    <div class="left-bg" id="leftBg"></div>
    <div class="left-overlay"></div>
    <div class="left-content">
        <div class="brand">
            <div class="brand-icon"><i class="ti ti-hanger"></i></div>
            <div>
                <div class="brand-name">Veloura</div>
                <div class="brand-sub">Suit Management</div>
            </div>
        </div>

        <div>
            <div class="premium-tag">
                <i class="ti ti-sparkles" style="font-size:13px"></i>
                Premium Management Platform
            </div>
            <div class="hero-headline">
                Bergabung dengan<br>
                <span>tim Veloura.</span>
            </div>
            <p class="hero-sub">
                Buat akun baru untuk mulai mengelola penyewaan jas secara profesional dan efisien.
            </p>
            <ul class="features">
                <li><span class="feat-dot"></span> Dashboard real-time & analitik lengkap</li>
                <li><span class="feat-dot"></span> Scan QR untuk konfirmasi transaksi</li>
                <li><span class="feat-dot"></span> Manajemen laundry terintegrasi</li>
                <li><span class="feat-dot"></span> Laporan & export PDF otomatis</li>
            </ul>
        </div>

        <div class="left-footer">© {{ date('Y') }} Veloura Suit. Crafted with elegance.</div>
    </div>
</div>

{{-- ── RIGHT PANEL ── --}}
<div class="right-panel">
    <div class="register-box">
        <div class="register-title">Buat Akun Baru</div>
        <p class="register-sub">Isi data di bawah untuk mendaftarkan akun pengguna</p>

        {{-- Validation errors --}}
        @if($errors->any())
        <div style="background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.2);border-radius:8px;padding:10px 14px;font-size:12px;color:#F87171;margin-bottom:20px">
            <div style="display:flex;align-items:center;gap:7px;margin-bottom:6px;font-weight:600">
                <i class="ti ti-alert-circle"></i> Terdapat kesalahan:
            </div>
            <ul style="padding-left:16px;display:flex;flex-direction:column;gap:3px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-row">
                {{-- Nama --}}
                <div class="form-group form-full">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <div class="input-wrap">
                        <i class="ti ti-user input-icon"></i>
                        <input type="text" id="name" name="name"
                               class="form-input {{ $errors->has('name') ? 'is-error' : '' }}"
                               placeholder="Nama lengkap Anda"
                               value="{{ old('name') }}"
                               autocomplete="name" required>
                    </div>
                    @error('name')<div class="error-msg">{{ $message }}</div>@enderror
                </div>

                {{-- Email --}}
                <div class="form-group form-full">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-wrap">
                        <i class="ti ti-mail input-icon"></i>
                        <input type="email" id="email" name="email"
                               class="form-input {{ $errors->has('email') ? 'is-error' : '' }}"
                               placeholder="email@veloura.id"
                               value="{{ old('email') }}"
                               autocomplete="email" required>
                    </div>
                    @error('email')<div class="error-msg">{{ $message }}</div>@enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <i class="ti ti-lock input-icon"></i>
                        <input type="password" id="password" name="password"
                               class="form-input {{ $errors->has('password') ? 'is-error' : '' }}"
                               placeholder="Min. 8 karakter"
                               autocomplete="new-password" required>
                    </div>
                    @error('password')<div class="error-msg">{{ $message }}</div>@enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                    <div class="input-wrap">
                        <i class="ti ti-lock-check input-icon"></i>
                        <input type="password" id="password_confirmation"
                               name="password_confirmation"
                               class="form-input"
                               placeholder="Ulangi password"
                               autocomplete="new-password" required>
                    </div>
                </div>

                {{-- Role --}}
                <div class="form-group form-full">
                    <label class="form-label" for="role">Role Pengguna</label>
                    <div class="input-wrap">
                        <i class="ti ti-shield input-icon"></i>
                        <select id="role" name="role"
                                class="form-input {{ $errors->has('role') ? 'is-error' : '' }}" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="cs"    {{ old('role') == 'cs'    ? 'selected' : '' }}>CS (Customer Service)</option>
                        </select>
                    </div>
                    @error('role')<div class="error-msg">{{ $message }}</div>@enderror
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Buat Akun <i class="ti ti-arrow-right"></i>
            </button>
        </form>

        <p class="login-link">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk di sini</a>
        </p>
    </div>
</div>

<script>
    setTimeout(() => document.getElementById('leftBg').classList.add('loaded'), 100);
</script>
</body>
</html>