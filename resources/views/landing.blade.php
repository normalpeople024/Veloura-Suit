<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veloura — Premium Suit Rental</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=Outfit:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold:   #C9A84C;
            --gold2:  #E8C96A;
            --dark:   #080808;
            --dark2:  #0F0F0F;
            --dark3:  #161616;
            --dark4:  #1E1E1E;
            --white:  #F5F0E8;
            --muted:  #6B6560;
            --red:    #8B1A1A;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            background: var(--dark);
            color: var(--white);
            font-family: 'Outfit', sans-serif;
            font-weight: 300;
            overflow-x: hidden;
            cursor: none;
        }

        /* Custom cursor */
        .cursor {
            position: fixed;
            width: 8px; height: 8px;
            background: var(--gold);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            transform: translate(-50%,-50%);
            transition: transform .1s;
        }
        .cursor-ring {
            position: fixed;
            width: 36px; height: 36px;
            border: 1px solid rgba(201,168,76,.4);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9998;
            transform: translate(-50%,-50%);
            transition: all .15s ease;
        }

        /* ── NAV ── */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 500;
            padding: 0 48px;
            height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(8,8,8,.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(201,168,76,.08);
        }
        .nav-logo {
            font-family: 'Playfair Display', serif;
            font-size: 22px; font-weight: 700;
            color: var(--gold);
            letter-spacing: 4px;
            text-transform: uppercase;
            text-decoration: none;
        }
        .nav-menu { display: flex; align-items: center; gap: 32px; list-style: none; }
        .nav-menu a {
            font-size: 11px; letter-spacing: 2px; text-transform: uppercase;
            color: var(--muted); text-decoration: none; transition: color .2s;
        }
        .nav-menu a:hover { color: var(--white); }
        .nav-login {
            background: var(--gold) !important;
            color: #000 !important;
            padding: 8px 20px;
            font-weight: 500 !important;
            transition: opacity .2s !important;
        }
        .nav-login:hover { opacity: .8; }

        /* ── TICKER ── */
        .ticker {
            background: var(--gold);
            color: #000;
            padding: 6px 0;
            overflow: hidden;
            white-space: nowrap;
            margin-top: 64px;
        }
        .ticker-inner {
            display: inline-flex; gap: 0;
            animation: ticker 25s linear infinite;
        }
        .ticker-item {
            font-size: 11px; font-weight: 500; letter-spacing: 3px;
            text-transform: uppercase; padding: 0 32px;
            display: inline-flex; align-items: center; gap: 16px;
        }
        .ticker-dot { width: 4px; height: 4px; background: rgba(0,0,0,.3); border-radius: 50%; }
        @keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        /* ── HERO ── */
        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: calc(100vh - 88px);
            position: relative;
        }

        .hero-left {
            background: var(--dark2);
            padding: 60px 48px 60px 48px;
            display: flex; flex-direction: column; justify-content: center;
            position: relative; overflow: hidden;
            border-right: 1px solid rgba(201,168,76,.08);
        }

        .hero-left::before {
            content: 'V';
            position: absolute;
            bottom: -40px; left: -20px;
            font-family: 'Playfair Display', serif;
            font-size: 280px; font-weight: 900; font-style: italic;
            color: rgba(201,168,76,.04);
            line-height: 1; pointer-events: none;
            user-select: none;
        }

        .hero-tag {
            display: inline-flex; align-items: center; gap: 10px;
            font-size: 10px; letter-spacing: 3px; text-transform: uppercase;
            color: var(--gold); margin-bottom: 20px;
        }
        .hero-tag::before {
            content: ''; width: 32px; height: 1px; background: var(--gold);
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(48px, 5.5vw, 76px);
            font-weight: 900; line-height: 1.0;
            color: var(--white); margin-bottom: 8px;
        }
        .hero-title-italic {
            font-family: 'Playfair Display', serif;
            font-size: clamp(48px, 5.5vw, 76px);
            font-weight: 400; font-style: italic;
            color: var(--gold); display: block;
        }

        .hero-divider {
            width: 60px; height: 1px;
            background: linear-gradient(to right, var(--gold), transparent);
            margin: 20px 0;
        }

        .hero-desc {
            font-size: 14px; line-height: 1.9; color: var(--muted);
            max-width: 380px; margin-bottom: 32px;
        }

        .hero-btns { display: flex; gap: 12px; flex-wrap: wrap; }

        .btn-solid {
            padding: 13px 30px;
            background: var(--gold);
            color: #000;
            font-size: 11px; font-weight: 500; letter-spacing: 2px;
            text-transform: uppercase; text-decoration: none;
            transition: background .2s, transform .2s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-solid:hover { background: var(--gold2); transform: translateY(-2px); }

        .btn-outline {
            padding: 13px 30px;
            border: 1px solid rgba(201,168,76,.3);
            color: var(--gold);
            font-size: 11px; letter-spacing: 2px;
            text-transform: uppercase; text-decoration: none;
            transition: border-color .2s, background .2s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-outline:hover { border-color: var(--gold); background: rgba(201,168,76,.05); }

        .hero-stats {
            display: flex; gap: 0;
            margin-top: 44px;
            border-top: 1px solid rgba(255,255,255,.06);
            padding-top: 28px;
        }
        .hero-stat {
            flex: 1;
            padding-right: 24px;
            border-right: 1px solid rgba(255,255,255,.06);
            margin-right: 24px;
        }
        .hero-stat:last-child { border-right: none; margin-right: 0; padding-right: 0; }
        .hero-stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 32px; font-weight: 700;
            color: var(--gold); line-height: 1;
        }
        .hero-stat-lbl {
            font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase;
            color: var(--muted); margin-top: 5px;
        }

        /* ══════════════════════════════════════════
           HERO RIGHT — MOSAIC GRID (DIPERBAIKI)
        ══════════════════════════════════════════ */
        .hero-right {
            display: grid;
            grid-template-rows: 1fr 1fr;
            grid-template-columns: 1fr 1fr;
            gap: 2px;
            background: #000;
        }

        /* Panel besar kiri (span 2 baris) */
        .hero-mosaic {
            background: var(--dark3);
            overflow: hidden;
            position: relative;
        }
        .hero-mosaic:first-child {
            grid-row: 1 / 3;
        }

        /* ── Panel 1: Suit Illustration ── */
        .mosaic-suit {
            width: 100%; height: 100%;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            position: relative;
            background: linear-gradient(160deg, #161616 0%, #0d0d0d 100%);
            overflow: hidden;
        }
        /* Grid lines dekoratif */
        .mosaic-suit::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(201,168,76,.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(201,168,76,.06) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        /* Lingkaran cahaya */
        .mosaic-suit::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(201,168,76,.12) 0%, transparent 70%);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
        }
        .suit-svg {
            position: relative; z-index: 2;
            filter: drop-shadow(0 8px 32px rgba(201,168,76,.25));
            animation: float 4s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-10px); }
        }
        .mosaic-brand-text {
            position: relative; z-index: 2;
            font-family: 'Playfair Display', serif;
            font-size: 11px; font-style: italic;
            letter-spacing: 4px; text-transform: uppercase;
            color: rgba(201,168,76,.6);
            margin-top: 20px;
        }
        /* Corner accents */
        .corner-tl, .corner-br {
            position: absolute; z-index: 3;
            width: 20px; height: 20px;
        }
        .corner-tl { top: 16px; left: 16px; border-top: 1px solid var(--gold); border-left: 1px solid var(--gold); }
        .corner-br { bottom: 16px; right: 16px; border-bottom: 1px solid var(--gold); border-right: 1px solid var(--gold); }

        /* ── Panel 2: QR Tracking ── */
        .mosaic-qr {
            width: 100%; height: 100%;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 12px;
            background: linear-gradient(135deg, #121212 0%, #1a1208 100%);
            position: relative; overflow: hidden;
            padding: 20px;
        }
        .mosaic-qr::before {
            content: '';
            position: absolute; inset: 0;
            background: repeating-linear-gradient(
                45deg,
                rgba(201,168,76,.03) 0px, rgba(201,168,76,.03) 1px,
                transparent 1px, transparent 28px
            );
        }
        .qr-box {
            position: relative; z-index: 2;
            width: 80px; height: 80px;
            border: 2px solid rgba(201,168,76,.5);
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            grid-template-rows: repeat(5, 1fr);
            gap: 3px; padding: 8px;
        }
        .qr-cell {
            background: var(--gold);
            border-radius: 1px;
        }
        /* sudut QR */
        .qr-box::before, .qr-box::after {
            content: '';
            position: absolute;
            width: 16px; height: 16px;
            border: 2px solid var(--gold);
        }
        .qr-box::before { top: -4px; left: -4px; }
        .qr-box::after  { bottom: -4px; right: -4px; }
        .qr-scan-line {
            position: absolute; z-index: 3;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(to right, transparent, var(--gold2), transparent);
            animation: scan 2.5s ease-in-out infinite;
            box-shadow: 0 0 8px var(--gold);
        }
        @keyframes scan {
            0%   { top: 0; opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }
        .qr-label {
            position: relative; z-index: 2;
            font-size: 10px; letter-spacing: 2.5px; text-transform: uppercase;
            color: rgba(201,168,76,.7); text-align: center;
        }
        .qr-status {
            position: relative; z-index: 2;
            display: flex; align-items: center; gap: 6px;
            font-size: 9px; letter-spacing: 1px; text-transform: uppercase;
            color: #4ADE80;
        }
        .qr-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: #4ADE80;
            animation: pulse 1.5s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: .5; transform: scale(.7); }
        }

        /* ── Panel 3: Laundry Status ── */
        .mosaic-laundry {
            width: 100%; height: 100%;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, #101010 0%, #141210 100%);
            position: relative; overflow: hidden;
            padding: 20px;
        }
        .mosaic-laundry::before {
            content: '';
            position: absolute; inset: 0;
            background-image: radial-gradient(
                circle at 50% 50%,
                rgba(201,168,76,.06) 0%, transparent 60%
            );
        }
        .laundry-icon {
            position: relative; z-index: 2;
            width: 52px; height: 52px;
            border: 1px solid rgba(201,168,76,.4);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            background: rgba(201,168,76,.08);
        }
        .laundry-icon svg { color: var(--gold); }
        /* Ring berputar */
        .laundry-ring {
            position: absolute;
            width: 64px; height: 64px;
            border: 1px dashed rgba(201,168,76,.3);
            border-radius: 50%;
            animation: spin 8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .laundry-bars {
            position: relative; z-index: 2;
            display: flex; gap: 3px; align-items: flex-end;
            height: 24px;
        }
        .laundry-bar {
            width: 5px;
            background: linear-gradient(to top, var(--gold), var(--gold2));
            border-radius: 2px;
            opacity: .7;
        }
        .laundry-bar:nth-child(1) { height: 40%; animation: bar 1.2s ease-in-out infinite 0s; }
        .laundry-bar:nth-child(2) { height: 70%; animation: bar 1.2s ease-in-out infinite .2s; }
        .laundry-bar:nth-child(3) { height: 100%; animation: bar 1.2s ease-in-out infinite .4s; }
        .laundry-bar:nth-child(4) { height: 60%; animation: bar 1.2s ease-in-out infinite .6s; }
        .laundry-bar:nth-child(5) { height: 30%; animation: bar 1.2s ease-in-out infinite .8s; }
        @keyframes bar {
            0%, 100% { opacity: .4; transform: scaleY(.7); }
            50%       { opacity: 1;  transform: scaleY(1); }
        }
        .laundry-label {
            position: relative; z-index: 2;
            font-size: 10px; letter-spacing: 2px; text-transform: uppercase;
            color: rgba(201,168,76,.6); text-align: center;
        }

        /* Label pojok bawah tiap panel */
        .hero-mosaic-label {
            position: absolute; bottom: 12px; left: 12px; z-index: 10;
            font-size: 9px; letter-spacing: 2px; text-transform: uppercase;
            color: rgba(201,168,76,.8);
            background: rgba(0,0,0,.7);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(201,168,76,.2);
            padding: 4px 10px;
        }

        /* ── STATS STRIP ── */
        .stats-strip {
            display: grid; grid-template-columns: repeat(4, 1fr);
            background: var(--dark3);
            border-top: 1px solid rgba(201,168,76,.1);
            border-bottom: 1px solid rgba(201,168,76,.1);
        }
        .strip-item {
            padding: 24px 32px;
            border-right: 1px solid rgba(255,255,255,.05);
            display: flex; align-items: center; gap: 16px;
        }
        .strip-item:last-child { border-right: none; }
        .strip-icon {
            width: 40px; height: 40px;
            background: rgba(201,168,76,.1);
            border: 1px solid rgba(201,168,76,.2);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            color: var(--gold); font-size: 18px;
        }
        .strip-num {
            font-family: 'Playfair Display', serif;
            font-size: 26px; font-weight: 700; color: var(--gold);
            line-height: 1;
        }
        .strip-lbl {
            font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase;
            color: var(--muted); margin-top: 3px;
        }

        /* ── KOLEKSI SECTION ── */
        .koleksi-section { padding: 0; background: var(--dark2); }
        .section-head {
            display: grid; grid-template-columns: 1fr auto;
            align-items: end;
            padding: 48px 48px 32px;
            border-bottom: 1px solid rgba(255,255,255,.05);
        }
        .section-eyebrow {
            font-size: 10px; letter-spacing: 3px; text-transform: uppercase;
            color: var(--gold); margin-bottom: 10px;
            display: flex; align-items: center; gap: 10px;
        }
        .section-eyebrow::before { content: ''; width: 24px; height: 1px; background: var(--gold); }
        .section-h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 3.5vw, 44px);
            font-weight: 700; color: var(--white); line-height: 1.1;
        }
        .section-h2 em { font-style: italic; color: var(--gold); }

        .koleksi-toolbar {
            padding: 16px 48px;
            display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
            background: var(--dark);
            border-bottom: 1px solid rgba(255,255,255,.04);
        }
        .filter-btn {
            padding: 7px 16px;
            font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase;
            border: 1px solid rgba(255,255,255,.08);
            color: var(--muted); background: none; cursor: pointer; transition: all .2s;
        }
        .filter-btn:hover { border-color: rgba(201,168,76,.3); color: var(--gold); }
        .filter-btn.on { background: var(--gold); border-color: var(--gold); color: #000; font-weight: 500; }

        .search-box {
            margin-left: auto;
            display: flex; align-items: center; gap: 8px;
            background: var(--dark3);
            border: 1px solid rgba(255,255,255,.07);
            padding: 7px 14px;
        }
        .search-box svg { color: var(--muted); flex-shrink: 0; }
        .search-box input {
            background: none; border: none; outline: none;
            color: var(--white); font-size: 12px; font-family: 'Outfit', sans-serif; width: 200px;
        }
        .search-box input::placeholder { color: var(--muted); }

        .jas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1px; background: rgba(0,0,0,.5); padding: 1px;
        }
        .jas-card {
            background: var(--dark3);
            position: relative; overflow: hidden; transition: transform .3s ease;
            margin: 0 0.5rem 1rem 0 ;

        }
        .jas-card:hover { transform: translateY(-6px); z-index: 2; box-shadow: 0 20px 60px rgba(0,0,0,.6); }
        .jas-card:hover .jas-img { transform: scale(1.07); }
        .jas-card:hover .jas-info-overlay { opacity: 1; transform: translateY(0); }
        .jas-thumb {
            aspect-ratio: 2/3; overflow: hidden;
            background: var(--dark4); position: relative;
        }
        .jas-img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
        .jas-no-photo {
            width: 100%; height: 100%;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center; gap: 12px;
        }
        .jas-no-photo-letter {
            font-family: 'Playfair Display', serif;
            font-size: 64px; font-weight: 900; font-style: italic;
            color: rgba(201,168,76,.12);
        }
        .jas-no-photo-lbl {
            font-size: 9px; letter-spacing: 2px; text-transform: uppercase;
            color: rgba(201,168,76,.25);
        }
        .jas-info-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(8,8,8,.95) 0%, rgba(8,8,8,.4) 50%, transparent 100%);
            display: flex; flex-direction: column; justify-content: flex-end;
            padding: 20px; opacity: 0; transform: translateY(10px); transition: all .3s ease;
        }
        .overlay-cta {
            font-size: 10px; letter-spacing: 2px; text-transform: uppercase;
            color: var(--gold); display: flex; align-items: center; gap: 8px;
        }
        .overlay-cta::after { content: '→'; }
        .jas-badge {
            position: absolute; top: 12px; left: 12px;
            font-size: 8px; letter-spacing: 1.5px; text-transform: uppercase;
            font-weight: 500; padding: 4px 9px;
        }
        .b-tersedia   { background: rgba(34,197,94,.15);  color: #4ADE80; border: 1px solid rgba(34,197,94,.25); }
        .b-dipinjam   { background: rgba(59,130,246,.15); color: #60A5FA; border: 1px solid rgba(59,130,246,.25); }
        .b-laundry    { background: rgba(245,158,11,.15); color: #FCD34D; border: 1px solid rgba(245,158,11,.25); }
        .b-maintenance{ background: rgba(239,68,68,.15);  color: #F87171; border: 1px solid rgba(239,68,68,.25); }
        .b-rusak      { background: rgba(100,100,100,.15);color: #9CA3AF; border: 1px solid rgba(100,100,100,.25); }
        .jas-body {
            padding: 14px 16px 18px;
            border-top: 1px solid rgba(255,255,255,.04);
        }
        .jas-name {
            font-family: 'Playfair Display', serif;
            font-size: 17px; font-weight: 700; color: var(--white); margin-bottom: 3px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .jas-sub { font-size: 11px; color: var(--muted); letter-spacing: .5px; margin-bottom: 12px; }
        .jas-bottom { display: flex; justify-content: space-between; align-items: flex-end; }
        .jas-price {
            font-family: 'Playfair Display', serif;
            font-size: 19px; font-weight: 700; color: var(--gold);
        }
        .jas-price-sub { font-size: 9px; letter-spacing: 1px; text-transform: uppercase; color: var(--muted); }
        .jas-kode {
            font-size: 9px; font-family: monospace;
            color: rgba(201,168,76,.4);
            background: rgba(201,168,76,.06);
            border: 1px solid rgba(201,168,76,.1);
            padding: 3px 7px;
        }
        .jas-empty { grid-column: 1/-1; padding: 80px 20px; text-align: center; }
        .jas-empty-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px; font-style: italic; color: var(--muted); margin-bottom: 8px;
        }
        .jas-empty-sub { font-size: 13px; color: rgba(107,101,96,.6); }

        /* ── LAYANAN ── */
        .layanan { background: var(--dark); padding: 0; }
        .layanan-head { padding: 48px 48px 0; }
        .layanan-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); margin-top: 32px;
        }
        .layanan-card {
            padding: 40px 40px;
            border-top: 1px solid rgba(255,255,255,.05);
            border-right: 1px solid rgba(255,255,255,.05);
            position: relative; overflow: hidden; transition: background .3s;
        }
        .layanan-card:last-child { border-right: none; }
        .layanan-card:hover { background: var(--dark2); }
        .layanan-card::after {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(to right, var(--gold), transparent);
            transform: scaleX(0); transform-origin: left; transition: transform .4s ease;
        }
        .layanan-card:hover::after { transform: scaleX(1); }
        .layanan-num {
            font-family: 'Playfair Display', serif;
            font-size: 52px; font-weight: 900;
            color: rgba(201,168,76,.07); line-height: 1; margin-bottom: 20px; transition: color .3s;
        }
        .layanan-card:hover .layanan-num { color: rgba(201,168,76,.2); }
        .layanan-icon {
            width: 44px; height: 44px;
            border: 1px solid rgba(201,168,76,.2);
            background: rgba(201,168,76,.06);
            display: flex; align-items: center; justify-content: center;
            color: var(--gold); font-size: 20px; margin-bottom: 18px;
        }
        .layanan-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px; font-weight: 700; color: var(--white); margin-bottom: 12px;
        }
        .layanan-desc { font-size: 13px; line-height: 1.85; color: var(--muted); }

        /* ── MARQUEE STRIP ── */
        .marquee-strip {
            background: var(--dark3);
            border-top: 1px solid rgba(201,168,76,.08);
            border-bottom: 1px solid rgba(201,168,76,.08);
            padding: 18px 0; overflow: hidden;
        }
        .marquee-inner { display: inline-flex; animation: ticker 30s linear infinite; }
        .marquee-item {
            display: inline-flex; align-items: center; gap: 16px; padding: 0 40px;
            font-family: 'Playfair Display', serif;
            font-size: 15px; font-style: italic;
            color: rgba(201,168,76,.3); white-space: nowrap;
        }
        .marquee-item span { width: 5px; height: 5px; background: rgba(201,168,76,.3); border-radius: 50%; }

        /* ── CTA FULL ── */
        .cta-full {
            background: var(--dark2); padding: 80px 48px;
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 60px; align-items: center;
            border-top: 1px solid rgba(201,168,76,.08);
        }
        .cta-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4vw, 52px);
            font-weight: 900; color: var(--white); line-height: 1.1; margin-bottom: 16px;
        }
        .cta-title em { font-style: italic; color: var(--gold); }
        .cta-desc { font-size: 14px; line-height: 1.9; color: var(--muted); margin-bottom: 32px; max-width: 400px; }
        .cta-right { display: grid; grid-template-columns: 1fr 1fr; gap: 2px; background: rgba(0,0,0,.4); }
        .cta-feat { background: var(--dark3); padding: 28px 24px; }
        .cta-feat-num {
            font-family: 'Playfair Display', serif;
            font-size: 36px; font-weight: 900; color: var(--gold); line-height: 1; margin-bottom: 6px;
        }
        .cta-feat-lbl { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; color: var(--muted); }

        /* ── FOOTER ── */
        footer {
            background: var(--dark); border-top: 1px solid rgba(255,255,255,.05);
            padding: 32px 48px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 18px; font-weight: 700;
            color: var(--gold); letter-spacing: 4px; text-transform: uppercase;
        }
        .footer-links { display: flex; gap: 24px; }
        .footer-links a {
            font-size: 10px; letter-spacing: 2px; text-transform: uppercase;
            color: var(--muted); text-decoration: none; transition: color .2s;
        }
        .footer-links a:hover { color: var(--gold); }
        .footer-copy { font-size: 11px; color: rgba(107,101,96,.5); }

        /* Animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .hero-tag     { animation: fadeUp .6s ease both; }
        .hero-title   { animation: fadeUp .6s ease .1s both; }
        .hero-divider { animation: fadeUp .6s ease .2s both; }
        .hero-desc    { animation: fadeUp .6s ease .25s both; }
        .hero-btns    { animation: fadeUp .6s ease .3s both; }
        .hero-stats   { animation: fadeUp .6s ease .4s both; }

        /* Responsive */
        @media (max-width: 960px) {
            nav { padding: 0 20px; }
            .nav-menu { display: none; }
            .hero { grid-template-columns: 1fr; }
            .hero-right { display: none; }
            .hero-left { padding: 40px 24px; }
            .stats-strip { grid-template-columns: repeat(2,1fr); }
            .section-head, .koleksi-toolbar, .layanan-head { padding-left: 20px; padding-right: 20px; }
            .layanan-grid { grid-template-columns: 1fr; }
            .layanan-card { border-right: none; border-bottom: 1px solid rgba(255,255,255,.05); }
            .cta-full { grid-template-columns: 1fr; padding: 60px 24px; }
            .cta-right { display: none; }
            footer { padding: 24px 20px; flex-direction: column; gap: 16px; text-align: center; }
            body { cursor: auto; }
            .cursor, .cursor-ring { display: none; }
        }
    </style>
</head>
<body>

<div class="cursor" id="cur"></div>
<div class="cursor-ring" id="curRing"></div>

{{-- NAV --}}
<nav>
    <a href="#" class="nav-logo">Veloura</a>
    <ul class="nav-menu">
        <li><a href="#koleksi">Koleksi</a></li>
        <li><a href="#layanan">Layanan</a></li>
        <li><a href="{{ route('login') }}" class="nav-login">Masuk</a></li>
    </ul>
</nav>

{{-- TICKER --}}
<div class="ticker">
    <div class="ticker-inner">
        @for($i = 0; $i < 2; $i++)
        <span class="ticker-item">Veloura Suit Management <span class="ticker-dot"></span></span>
        <span class="ticker-item">Sewa Jas Premium <span class="ticker-dot"></span></span>
        <span class="ticker-item">Wisuda · Pernikahan · Formal <span class="ticker-dot"></span></span>
        <span class="ticker-item">{{ $jasCollection->where('status','tersedia')->count() }} Jas Tersedia <span class="ticker-dot"></span></span>
        <span class="ticker-item">Laundry Profesional <span class="ticker-dot"></span></span>
        <span class="ticker-item">QR Code Tracking <span class="ticker-dot"></span></span>
        @endfor
    </div>
</div>

{{-- HERO --}}
<div class="hero">
    <div class="hero-left">
        <div class="hero-tag">Premium Suit Rental</div>
        <h1 class="hero-title">
            Tampil<br>
            <span class="hero-title-italic">Memukau</span><br>
            di Setiap Acara
        </h1>
        <div class="hero-divider"></div>
        <p class="hero-desc">
            Koleksi jas premium pilihan untuk wisuda, pernikahan, dan acara formal. Sistem manajemen modern dengan tracking real-time memastikan jas Anda selalu siap dan terawat sempurna.
        </p>
        <div class="hero-btns">
            <a href="#koleksi" class="btn-solid">Lihat Koleksi ↓</a>
            <a href="{{ route('login') }}" class="btn-outline">Masuk Sistem</a>
        </div>
        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-num">{{ $jasCollection->count() ?? 0 }}</div>
                <div class="hero-stat-lbl">Total Koleksi</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">{{ $jasCollection->where('status','tersedia')->count() }}</div>
                <div class="hero-stat-lbl">Tersedia</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">{{ $jasCollection->pluck('ukuran')->unique()->count() }}</div>
                <div class="hero-stat-lbl">Ukuran</div>
            </div>
        </div>
    </div>

    {{-- HERO RIGHT — 3 panel mosaic yang diperbaiki --}}
    <div class="hero-right">

        {{-- Panel 1 (besar, kiri, span 2 baris): Ilustrasi Jas --}}
        <div class="hero-mosaic">
            <div class="mosaic-suit">
                <div class="corner-tl"></div>
                <div class="corner-br"></div>

                {{-- SVG Ilustrasi Jas (bisa diganti <img> kalau punya foto) --}}
                <svg class="suit-svg" width="160" height="220" viewBox="0 0 160 220" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Badan jas -->
                    <path d="M20 60 L40 40 L70 80 L80 60 L90 80 L120 40 L140 60 L150 210 L10 210 Z"
                          fill="rgba(201,168,76,0.08)" stroke="rgba(201,168,76,0.5)" stroke-width="1.5"/>
                    <!-- Kerah kiri -->
                    <path d="M40 40 L70 80 L80 60 L80 40 Z"
                          fill="rgba(201,168,76,0.12)" stroke="rgba(201,168,76,0.6)" stroke-width="1.2"/>
                    <!-- Kerah kanan -->
                    <path d="M120 40 L90 80 L80 60 L80 40 Z"
                          fill="rgba(201,168,76,0.12)" stroke="rgba(201,168,76,0.6)" stroke-width="1.2"/>
                    <!-- Lipatan baju kiri -->
                    <path d="M70 80 L60 210" stroke="rgba(201,168,76,0.25)" stroke-width="1"/>
                    <!-- Lipatan baju kanan -->
                    <path d="M90 80 L100 210" stroke="rgba(201,168,76,0.25)" stroke-width="1"/>
                    <!-- Saku kiri -->
                    <rect x="25" y="130" width="35" height="22" rx="1"
                          fill="rgba(201,168,76,0.06)" stroke="rgba(201,168,76,0.35)" stroke-width="1"/>
                    <!-- Saku kanan -->
                    <rect x="100" y="130" width="35" height="22" rx="1"
                          fill="rgba(201,168,76,0.06)" stroke="rgba(201,168,76,0.35)" stroke-width="1"/>
                    <!-- Kancing 1 -->
                    <circle cx="80" cy="110" r="3.5" fill="none" stroke="rgba(201,168,76,0.6)" stroke-width="1.2"/>
                    <!-- Kancing 2 -->
                    <circle cx="80" cy="132" r="3.5" fill="none" stroke="rgba(201,168,76,0.6)" stroke-width="1.2"/>
                    <!-- Kancing 3 -->
                    <circle cx="80" cy="154" r="3.5" fill="none" stroke="rgba(201,168,76,0.6)" stroke-width="1.2"/>
                    <!-- Dasi -->
                    <path d="M80 60 L74 90 L80 130 L86 90 Z"
                          fill="rgba(201,168,76,0.15)" stroke="rgba(201,168,76,0.4)" stroke-width="1"/>
                    <!-- Simpul dasi -->
                    <path d="M76 62 L80 72 L84 62 L80 58 Z"
                          fill="rgba(201,168,76,0.25)" stroke="rgba(201,168,76,0.5)" stroke-width="1"/>
                    <!-- Bahu kiri -->
                    <path d="M10 80 L40 40" stroke="rgba(201,168,76,0.4)" stroke-width="1.5"/>
                    <!-- Bahu kanan -->
                    <path d="M150 80 L120 40" stroke="rgba(201,168,76,0.4)" stroke-width="1.5"/>
                    <!-- Hiasan saku dada -->
                    <path d="M38 100 L38 112 L52 112" fill="none" stroke="rgba(201,168,76,0.5)" stroke-width="1.2"/>
                </svg>

                <div class="mosaic-brand-text">Veloura Collection</div>
            </div>
            <div class="hero-mosaic-label">Premium Collection</div>
        </div>

        {{-- Panel 2 (kanan atas): QR Tracking --}}
        <div class="hero-mosaic">
            <div class="mosaic-qr">
                <div style="position:relative;z-index:2;font-size:10px;letter-spacing:3px;text-transform:uppercase;color:rgba(201,168,76,.5)">Smart Tracking</div>

                <div style="position:relative">
                    <div class="qr-scan-line"></div>
                    <div class="qr-box">
                        <!-- Pola QR sederhana (on/off cells) -->
                        <div class="qr-cell"></div><div class="qr-cell"></div><div class="qr-cell" style="background:transparent"></div><div class="qr-cell"></div><div class="qr-cell"></div>
                        <div class="qr-cell"></div><div class="qr-cell" style="background:transparent"></div><div class="qr-cell"></div><div class="qr-cell" style="background:transparent"></div><div class="qr-cell"></div>
                        <div class="qr-cell" style="background:transparent"></div><div class="qr-cell"></div><div class="qr-cell"></div><div class="qr-cell"></div><div class="qr-cell" style="background:transparent"></div>
                        <div class="qr-cell"></div><div class="qr-cell" style="background:transparent"></div><div class="qr-cell"></div><div class="qr-cell" style="background:transparent"></div><div class="qr-cell"></div>
                        <div class="qr-cell"></div><div class="qr-cell"></div><div class="qr-cell" style="background:transparent"></div><div class="qr-cell"></div><div class="qr-cell"></div>
                    </div>
                </div>

                <div class="qr-label">QR Code / Jas</div>
                <div class="qr-status">
                    <div class="qr-dot"></div>
                    Live Tracking
                </div>
            </div>
            <div class="hero-mosaic-label">Smart Tracking</div>
        </div>

        {{-- Panel 3 (kanan bawah): Laundry Status --}}
        <div class="hero-mosaic">
            <div class="mosaic-laundry">
                <div class="laundry-ring"></div>
                <div class="laundry-icon">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18"/>
                    </svg>
                </div>
                <div class="laundry-bars">
                    <div class="laundry-bar"></div>
                    <div class="laundry-bar"></div>
                    <div class="laundry-bar"></div>
                    <div class="laundry-bar"></div>
                    <div class="laundry-bar"></div>
                </div>
                <div class="laundry-label">Pro Laundry</div>
            </div>
            <div class="hero-mosaic-label">Pro Laundry</div>
        </div>

    </div>
</div>

{{-- STATS STRIP --}}
<div class="stats-strip">
    <div class="strip-item">
        <div class="strip-icon">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.57a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.57a2 2 0 0 0-1.34-2.23z"/>
            </svg>
        </div>
        <div>
            <div class="strip-num">{{ $jasCollection->count() }}</div>
            <div class="strip-lbl">Koleksi Jas</div>
        </div>
    </div>
    <div class="strip-item">
        <div class="strip-icon" style="background:rgba(34,197,94,.08);border-color:rgba(34,197,94,.2);color:#4ADE80">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path d="M20 6 9 17l-5-5"/>
            </svg>
        </div>
        <div>
            <div class="strip-num" style="color:#4ADE80">{{ $jasCollection->where('status','tersedia')->count() }}</div>
            <div class="strip-lbl">Tersedia Sekarang</div>
        </div>
    </div>
    <div class="strip-item">
        <div class="strip-icon" style="background:rgba(59,130,246,.08);border-color:rgba(59,130,246,.2);color:#60A5FA">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>
            </svg>
        </div>
        <div>
            <div class="strip-num" style="color:#60A5FA">{{ $jasCollection->where('status','dipinjam')->count() }}</div>
            <div class="strip-lbl">Sedang Dipinjam</div>
        </div>
    </div>
    <div class="strip-item">
        <div class="strip-icon" style="background:rgba(245,158,11,.08);border-color:rgba(245,158,11,.2);color:#FCD34D">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
            </svg>
        </div>
        <div>
            <div class="strip-num" style="color:#FCD34D">{{ $jasCollection->pluck('ukuran')->unique()->count() }}</div>
            <div class="strip-lbl">Pilihan Ukuran</div>
        </div>
    </div>
</div>

{{-- KOLEKSI --}}
<div class="koleksi-section" id="koleksi">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">Koleksi Lengkap</div>
            <h2 class="section-h2">Semua <em>Koleksi</em> Jas Kami</h2>
        </div>
        <div style="font-size:12px;color:var(--muted)">{{ $jasCollection->count() }} item tersedia</div>
    </div>

    <div class="koleksi-toolbar">
        <button class="filter-btn on" data-f="all">Semua</button>
        <button class="filter-btn" data-f="tersedia">Tersedia</button>
        <button class="filter-btn" data-f="dipinjam">Dipinjam</button>
        <button class="filter-btn" data-f="laundry">Laundry</button>
        <div class="search-box">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
            </svg>
            <input type="text" id="searchInp" placeholder="Cari nama, ukuran, warna...">
        </div>
    </div>

    <div class="jas-grid" id="jasGrid">
        @forelse($jasCollection as $jas)
        <div class="jas-card"
             data-status="{{ $jas->status }}"
             data-q="{{ strtolower($jas->nama . ' ' . $jas->ukuran . ' ' . ($jas->warna ?? '') . ' ' . ($jas->merk ?? '')) }}">
            <div class="jas-thumb">
                @if($jas->foto)
                    <img class="jas-img" src="{{ asset('storage/' . $jas->foto) }}" alt="{{ $jas->nama }}" loading="lazy">
                @else
                    <div class="jas-no-photo">
                        <div class="jas-no-photo-letter">{{ strtoupper(substr($jas->nama, 0, 1)) }}</div>
                        <div class="jas-no-photo-lbl">No Photo</div>
                    </div>
                @endif
                <div class="jas-info-overlay">
                    <div class="overlay-cta">Lihat Detail</div>
                </div>
                <span class="jas-badge b-{{ $jas->status }}">
                    {{ match($jas->status) {
                        'tersedia'    => 'Tersedia',
                        'dipinjam'    => 'Dipinjam',
                        'laundry'     => 'Laundry',
                        'maintenance' => 'Maintenance',
                        'rusak'       => 'Rusak',
                        default       => ucfirst($jas->status),
                    } }}
                </span>
            </div>
            <div class="jas-body">
                <div class="jas-name">{{ $jas->nama }}</div>
                <div class="jas-sub">
                    {{ $jas->ukuran }}
                    @if($jas->warna) · {{ $jas->warna }}@endif
                    @if($jas->merk) · {{ $jas->merk }}@endif
                </div>
                <div class="jas-bottom">
                    <div>
                        <div class="jas-price">Rp {{ number_format($jas->harga_sewa, 0, ',', '.') }}</div>
                        <div class="jas-price-sub">per hari</div>
                    </div>
                    <div class="jas-kode">{{ $jas->kode }}</div>
                </div>
            </div>
        </div>
        @empty
        <div class="jas-empty">
            <div class="jas-empty-title">Belum ada koleksi</div>
        </div>
        @endforelse
        <div class="jas-empty" id="emptyMsg" style="display:none">
            <div class="jas-empty-title">Tidak ditemukan</div>
            <div class="jas-empty-sub">Coba kata kunci lain</div>
        </div>
    </div>
</div>

{{-- MARQUEE --}}
<div class="marquee-strip">
    <div class="marquee-inner">
        @for($i = 0; $i < 2; $i++)
        <span class="marquee-item">Sewa Jas Premium <span></span></span>
        <span class="marquee-item">Wisuda <span></span></span>
        <span class="marquee-item">Pernikahan <span></span></span>
        <span class="marquee-item">Acara Formal <span></span></span>
        <span class="marquee-item">Veloura Suit Management <span></span></span>
        <span class="marquee-item">Laundry Profesional <span></span></span>
        <span class="marquee-item">QR Tracking <span></span></span>
        @endfor
    </div>
</div>

{{-- LAYANAN --}}
<div class="layanan" id="layanan">
    <div class="layanan-head">
        <div class="section-eyebrow">Keunggulan Kami</div>
        <h2 class="section-h2">Kenapa <em>Veloura?</em></h2>
    </div>
    <div class="layanan-grid">
        <div class="layanan-card">
            <div class="layanan-num">01</div>
            <div class="layanan-icon">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.57a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.57a2 2 0 0 0-1.34-2.23z"/>
                </svg>
            </div>
            <div class="layanan-title">Koleksi Pilihan</div>
            <div class="layanan-desc">Jas premium berbagai ukuran, warna, dan model. Setiap koleksi dijaga kualitasnya dengan standar perawatan tertinggi untuk tampilan terbaik Anda.</div>
        </div>
        <div class="layanan-card">
            <div class="layanan-num">02</div>
            <div class="layanan-icon">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                    <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                </svg>
            </div>
            <div class="layanan-title">Tracking QR Code</div>
            <div class="layanan-desc">Setiap jas dilengkapi QR code unik untuk pelacakan real-time. Status sewa, pengembalian, dan laundry terpantau akurat dalam satu sistem.</div>
        </div>
        <div class="layanan-card">
            <div class="layanan-num">03</div>
            <div class="layanan-icon">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18"/>
                </svg>
            </div>
            <div class="layanan-title">Laundry Profesional</div>
            <div class="layanan-desc">Jas dicuci dan dirawat secara profesional setelah setiap penggunaan. Anda selalu mendapatkan jas dalam kondisi bersih, rapi, dan wangi sempurna.</div>
        </div>
    </div>
</div>

{{-- CTA --}}
<div class="cta-full">
    <div class="cta-left">
        <div class="section-eyebrow" style="margin-bottom:16px">Mulai Sekarang</div>
        <h2 class="cta-title">Siap Tampil<br><em>Memukau?</em></h2>
        <p class="cta-desc">Akses sistem manajemen Veloura untuk melakukan pemesanan, pantau status jas, dan kelola transaksi dengan mudah.</p>
        <div style="display:flex;gap:12px">
            <a href="{{ route('login') }}" class="btn-solid">Masuk Sekarang</a>
        </div>
    </div>
    <div class="cta-right">
        <div class="cta-feat">
            <div class="cta-feat-num">{{ $jasCollection->count() }}</div>
            <div class="cta-feat-lbl">Total Koleksi</div>
        </div>
        <div class="cta-feat" style="background:rgba(201,168,76,.04)">
            <div class="cta-feat-num" style="color:#4ADE80">{{ $jasCollection->where('status','tersedia')->count() }}</div>
            <div class="cta-feat-lbl">Tersedia</div>
        </div>
        <div class="cta-feat" style="background:rgba(201,168,76,.04)">
            <div class="cta-feat-num" style="color:#60A5FA">{{ $jasCollection->where('status','dipinjam')->count() }}</div>
            <div class="cta-feat-lbl">Dipinjam</div>
        </div>
        <div class="cta-feat">
            <div class="cta-feat-num" style="color:#FCD34D">{{ $jasCollection->pluck('ukuran')->unique()->count() }}</div>
            <div class="cta-feat-lbl">Ukuran</div>
        </div>
    </div>
</div>

{{-- FOOTER --}}
<footer>
    <div class="footer-brand">Veloura</div>
    <div class="footer-links">
        <a href="#koleksi">Koleksi</a>
        <a href="#layanan">Layanan</a>
        <a href="{{ route('login') }}">Login</a>
    </div>
    <div class="footer-copy">© {{ date('Y') }} Veloura Suit Management</div>
</footer>

<script>
    // Custom cursor
    const cur = document.getElementById('cur');
    const ring = document.getElementById('curRing');
    let rx = 0, ry = 0;
    document.addEventListener('mousemove', e => {
        cur.style.left = e.clientX + 'px';
        cur.style.top  = e.clientY + 'px';
        rx += (e.clientX - rx) * .12;
        ry += (e.clientY - ry) * .12;
    });
    function animRing() {
        ring.style.left = rx + 'px';
        ring.style.top  = ry + 'px';
        requestAnimationFrame(animRing);
    }
    animRing();

    // Filter + Search
    const btns  = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.jas-card');
    const empty = document.getElementById('emptyMsg');
    const inp   = document.getElementById('searchInp');
    let filt = 'all', q = '';

    function render() {
        let n = 0;
        cards.forEach(c => {
            const mF = filt === 'all' || c.dataset.status === filt;
            const mQ = !q || c.dataset.q.includes(q);
            c.style.display = (mF && mQ) ? '' : 'none';
            if (mF && mQ) n++;
        });
        empty.style.display = n === 0 ? 'block' : 'none';
    }

    btns.forEach(b => b.addEventListener('click', () => {
        btns.forEach(x => x.classList.remove('on'));
        b.classList.add('on');
        filt = b.dataset.f;
        render();
    }));
    inp.addEventListener('input', e => { q = e.target.value.toLowerCase(); render(); });

    // Scroll reveal
    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.style.opacity = '1';
                e.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: .1 });

    document.querySelectorAll('.jas-card, .layanan-card, .strip-item').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity .5s ease, transform .5s ease';
        obs.observe(el);
    });
</script>
</body>
</html>