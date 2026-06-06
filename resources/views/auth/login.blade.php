<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Veloura Suit</title>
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
            --card:      #181818;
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
            position: absolute;
            inset: 0;
            background-image: url('https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=900&q=80');
            background-size: cover;
            background-position: center top;
            filter: brightness(.45) saturate(.8);
            transform: scale(1.04);
            transition: transform 8s ease;
        }

        .left-bg.loaded { transform: scale(1); }

        .left-panel::after {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 2px; height: 100%;
            background: linear-gradient(to bottom, transparent, var(--gold), transparent);
            opacity: .5;
        }

        .left-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(10,10,10,.7) 0%, rgba(10,10,10,.2) 60%, transparent 100%);
        }

        .left-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 36px 40px;
        }

        .brand { display: flex; align-items: center; gap: 12px; }

        .brand-icon {
            width: 42px; height: 42px;
            background: var(--gold);
            border-radius: 10px;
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
            background: rgba(201,168,76,.12);
            border: 1px solid rgba(201,168,76,.25);
            padding: 6px 14px; border-radius: 20px;
            font-size: 11px; font-weight: 500; color: var(--gold);
            margin-bottom: 24px;
        }

        .hero-headline {
            font-family: 'Playfair Display', serif;
            font-size: clamp(36px, 4.5vw, 52px); font-weight: 800;
            line-height: 1.12; color: var(--white); margin-bottom: 10px;
        }

        .hero-headline span { color: var(--gold); }

        .hero-sub {
            font-size: 14px; color: rgba(224,221,216,.6);
            line-height: 1.6; max-width: 340px;
        }

        .left-footer { font-size: 11px; color: rgba(107,107,107,.7); }

        /* ── RIGHT PANEL ── */
        .right-panel {
            width: 500px; flex-shrink: 0;
            background: var(--dark);
            display: flex; align-items: center; justify-content: center;
            padding: 48px;
            position: relative;
        }

        .right-panel::before {
            content: '';
            position: absolute; top: -120px; right: -120px;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(201,168,76,.06) 0%, transparent 70%);
            border-radius: 50%; pointer-events: none;
        }

        .login-box { width: 100%; max-width: 400px; }

        .login-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px; font-weight: 800;
            color: var(--white); margin-bottom: 6px;
        }

        .login-sub { font-size: 13px; color: var(--muted); margin-bottom: 28px; }

        /* ── Role Tabs — 3 tab ── */
        .role-tabs {
            display: flex;
            background: rgba(255,255,255,.04);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 24px;
            gap: 3px;
        }

        .role-tab {
            flex: 1;
            padding: 8px 4px;
            border-radius: 7px;
            border: none;
            background: transparent;
            color: var(--muted);
            font-family: 'Inter', sans-serif;
            font-size: 11px; font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all .2s;
            white-space: nowrap;
        }

        .role-tab.active {
            background: var(--gold);
            color: var(--black);
        }

        /* Super admin tab — sedikit berbeda */
        .role-tab.active.super {
            background: linear-gradient(135deg, #C9A84C, #E8C97A);
            color: var(--black);
        }

        /* Role badge kecil di bawah tab */
        .role-badge-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-bottom: 20px;
        }

        .role-badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 500;
        }

        .role-badge.super-admin {
            background: linear-gradient(135deg, rgba(201,168,76,.15), rgba(232,201,122,.1));
            border: 1px solid rgba(201,168,76,.3);
            color: var(--gold);
        }

        .role-badge.admin {
            background: rgba(59,130,246,.1);
            border: 1px solid rgba(59,130,246,.2);
            color: #60A5FA;
        }

        .role-badge.cs {
            background: rgba(34,197,94,.1);
            border: 1px solid rgba(34,197,94,.2);
            color: #4ADE80;
        }

        /* Alert */
        .alert-error {
            background: rgba(239,68,68,.08);
            border: 1px solid rgba(239,68,68,.2);
            border-radius: 8px;
            padding: 10px 14px; font-size: 12px; color: #F87171;
            margin-bottom: 18px;
            display: flex; align-items: center; gap: 8px;
        }

        .alert-success {
            background: rgba(34,197,94,.08);
            border: 1px solid rgba(34,197,94,.2);
            border-radius: 8px;
            padding: 10px 14px; font-size: 12px; color: #4ADE80;
            margin-bottom: 18px;
            display: flex; align-items: center; gap: 8px;
        }

        /* Form */
        .form-group { margin-bottom: 16px; }

        .form-label {
            display: block; font-size: 12px; font-weight: 600;
            color: rgba(224,221,216,.7);
            margin-bottom: 8px; letter-spacing: .04em;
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
            padding: 13px 14px 13px 42px;
            font-size: 14px; color: var(--white);
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color .2s, background .2s;
        }

        .form-input:focus {
            border-color: rgba(201,168,76,.5);
            background: rgba(201,168,76,.03);
        }

        .form-input::placeholder { color: rgba(107,107,107,.6); }

        /* Remember + Forgot */
        .form-meta {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px; font-size: 12px;
        }

        .remember-label {
            display: flex; align-items: center; gap: 7px;
            color: var(--muted); cursor: pointer;
        }

        .remember-label input[type="checkbox"] {
            width: 15px; height: 15px;
            accent-color: var(--gold); cursor: pointer;
        }

        .forgot-link {
            color: var(--gold); text-decoration: none;
            font-weight: 500; transition: color .15s;
        }

        .forgot-link:hover { color: var(--gold-light); }

        /* Submit */
        .btn-submit {
            width: 100%; padding: 14px;
            background: var(--gold); border: none; border-radius: 10px;
            color: var(--black);
            font-family: 'Inter', sans-serif;
            font-size: 14px; font-weight: 700; letter-spacing: .05em;
            cursor: pointer; transition: all .2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }

        .btn-submit:hover {
            background: var(--gold-light);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(201,168,76,.25);
        }

        .btn-submit:active { transform: translateY(0); }

        /* Demo hint */
        .demo-hint {
            text-align: center; margin-top: 18px;
            font-size: 12px; color: var(--muted);
        }

        .demo-hint a {
            color: var(--gold); text-decoration: none; font-weight: 600;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 960px) {
            .left-panel { display: none; }
            .right-panel {
                width: 100%; min-height: 100vh;
                padding: 40px 24px;
                background: var(--black);
            }
        }

        @media (max-width: 480px) {
            .right-panel { padding: 32px 20px; }
            .login-title  { font-size: 26px; }
            .role-tab     { font-size: 10px; padding: 8px 2px; }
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
                Kelola penyewaan jas<br>
                <span>tanpa repot.</span>
            </div>
            <p class="hero-sub">
                Scan QR, konfirmasi pengambilan, kelola laundry — semua dalam satu dashboard yang elegan &amp; cepat.
            </p>
        </div>

        <div class="left-footer">© {{ date('Y') }} Veloura Suit. Crafted with elegance.</div>
    </div>
</div>

{{-- ── RIGHT PANEL ── --}}
<div class="right-panel">
    <div class="login-box">
        <div class="login-title">Masuk ke Dashboard</div>
        <p class="login-sub">Akses sistem manajemen penyewaan jas premium</p>

        {{-- Role Tabs --}}
        <div class="role-tabs">
            <button type="button" class="role-tab active super" id="tabSuperAdmin"
                    onclick="fillCredential('super_admin')">
                <i class="ti ti-crown" style="font-size:12px"></i> Owner
            </button>
            <button type="button" class="role-tab" id="tabAdmin"
                    onclick="fillCredential('admin')">
                <i class="ti ti-shield" style="font-size:12px"></i> Admin
            </button>
            <button type="button" class="role-tab" id="tabCs"
                    onclick="fillCredential('cs')">
                <i class="ti ti-headset" style="font-size:12px"></i> CS
            </button>
        </div>

        {{-- Role info badge --}}
        <div class="role-badge-wrap" id="roleBadgeWrap">
            <span class="role-badge super-admin" id="roleBadge">
                <i class="ti ti-crown" style="font-size:11px"></i>
                <span id="roleBadgeText">Super Admin — Akses penuh ke semua fitur</span>
            </span>
        </div>

        {{-- Error --}}
        @if($errors->any())
        <div class="alert-error">
            <i class="ti ti-alert-circle"></i>
            {{ $errors->first() }}
        </div>
        @endif

        @if(session('status'))
        <div class="alert-success">
            <i class="ti ti-circle-check"></i> {{ session('status') }}
        </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <div class="input-wrap">
                    <i class="ti ti-mail input-icon"></i>
                    <input type="email" id="email" name="email"
                           class="form-input"
                           placeholder="email@veloura.id"
                           value="{{ old('email') }}"
                           autocomplete="email" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrap">
                    <i class="ti ti-lock input-icon"></i>
                    <input type="password" id="password" name="password"
                           class="form-input"
                           placeholder="••••••••"
                           autocomplete="current-password" required>
                </div>
            </div>

            <div class="form-meta">
                <label class="remember-label">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Ingat saya
                </label>
                @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                @endif
            </div>

            <button type="submit" class="btn-submit">
                Masuk Sekarang <i class="ti ti-arrow-right"></i>
            </button>
        </form>

        <p class="demo-hint">
            Demo credentials sudah terisi. Tinggal klik
            <a href="#" onclick="document.querySelector('form').submit();return false">Masuk</a>.
        </p>
    </div>
</div>

<script>
    // Animasi background
    setTimeout(() => document.getElementById('leftBg').classList.add('loaded'), 100);

    // Demo credentials — sesuaikan email dengan data di database Anda
    const creds = {
        super_admin: {
            email: 'superadmin@gmail.com',
            pass:  'password',
            badge: 'super-admin',
            icon:  'ti-crown',
            text:  'Super Admin — Akses penuh ke semua fitur',
            tabId: 'tabSuperAdmin',
        },
        admin: {
            email: 'admin@gmail.com',
            pass:  'password',
            badge: 'admin',
            icon:  'ti-shield',
            text:  'Admin — Kelola transaksi & data',
            tabId: 'tabAdmin',
        },
        cs: {
            email: 'puja@gmail.com',
            pass:  'password',
            badge: 'cs',
            icon:  'ti-headset',
            text:  'CS — Operasional harian & scan QR',
            tabId: 'tabCs',
        },
    };

    function fillCredential(role) {
        const c = creds[role];

        // Isi form
        document.getElementById('email').value    = c.email;
        document.getElementById('password').value = c.pass;

        // Update tab aktif
        document.querySelectorAll('.role-tab').forEach(t => {
            t.classList.remove('active', 'super');
        });
        const activeTab = document.getElementById(c.tabId);
        activeTab.classList.add('active');
        if (role === 'super_admin') activeTab.classList.add('super');

        // Update badge
        const badge = document.getElementById('roleBadge');
        badge.className = 'role-badge ' + c.badge;
        badge.innerHTML = `<i class="ti ${c.icon}" style="font-size:11px"></i> <span>${c.text}</span>`;
    }

    // Default load
    fillCredential('super_admin');
</script>
</body>
</html>