<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Veloura Suit') — Rental Management</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    {{-- QR Code generator --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    {{-- HTML5 QR Scanner --}}
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

    @php
        $namaToko   = \App\Models\Setting::get('nama_toko', 'Veloura Suit');
        $warnaTema  = \App\Models\Setting::get('warna_tema', '#C9A84C');
        $logoPath   = \App\Models\Setting::get('logo', '');
    @endphp

    <style>
        :root {
            --v-cus:        #2c2b2b;
            --v-black:      #0F0F0F;
            --v-dark:       #1A1A1A;
            --v-card:       #222222;
            --v-border:     #2E2E2E;
            --v-gold:       {{ $warnaTema }};
            --v-gold-light: {{ $warnaTema }}dd;
            --v-gold-dim:   {{ $warnaTema }}1f;
            --v-navy:       #0D2137;
            --v-white:      #F8F6F2;
            --v-muted:      #9A9890;
            --v-text:       #E8E6E1;
            --v-green:      #22C55E;
            --v-blue:       #3B82F6;
            --v-amber:      #F59E0B;
            --v-red:        #EF4444;
            --v-purple:     #8B5CF6;
            --sidebar-w:    220px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--v-black);
            color: var(--v-text);
            min-height: 100vh;
            display: flex;
        }

        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-track { background: var(--v-dark); }
        ::-webkit-scrollbar-thumb { background: var(--v-border); border-radius: 2px; }

        .sidebar {
            width: var(--sidebar-w);
            background: var(--v-dark);
            border-right: 1px solid var(--v-border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            z-index: 50;
            transition: transform .3s ease;
            overflow-y: auto;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 20px 16px;
            border-bottom: 1px solid var(--v-border);
            flex-shrink: 0;
        }

        .logo-icon {
            width: 34px; height: 34px;
            background: var(--v-gold);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: var(--v-black);
            font-size: 17px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .logo-brand { font-size: 15px; font-weight: 600; color: var(--v-white); }
        .logo-sub   { font-size: 10px; color: var(--v-muted); }

        .sidebar-nav { padding: 12px 8px; flex: 1; }

        .nav-section-label {
            font-size: 10px;
            font-weight: 600;
            color: var(--v-muted);
            text-transform: uppercase;
            letter-spacing: .08em;
            padding: 8px 10px 4px;
            margin-top: 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 10px;
            border-radius: 8px;
            cursor: pointer;
            color: var(--v-muted);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all .15s;
            margin-bottom: 2px;
            position: relative;
        }

        .nav-item:hover  { background: var(--v-gold-dim); color: var(--v-gold-light); }
        .nav-item.active { background: var(--v-gold-dim); color: var(--v-gold); }
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 25%; bottom: 25%;
            width: 3px;
            background: var(--v-gold);
            border-radius: 0 2px 2px 0;
        }

        .nav-item i { font-size: 17px; flex-shrink: 0; }

        .nav-badge {
            margin-left: auto;
            background: var(--v-red);
            color: #fff;
            font-size: 10px;
            font-weight: 600;
            padding: 1px 6px;
            border-radius: 10px;
        }

        .sidebar-footer {
            padding: 12px 8px;
            border-top: 1px solid var(--v-border);
            flex-shrink: 0;
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 10px;
            border-radius: 8px;
            background: rgba(255,255,255,.03);
        }

        .user-avatar {
            width: 30px; height: 30px;
            border-radius: 50%;
            background: var(--v-gold-dim);
            border: 1px solid var(--v-gold);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 600;
            color: var(--v-gold);
            flex-shrink: 0;
        }

        .user-name { font-size: 12px; font-weight: 500; color: var(--v-white); }
        .user-role { font-size: 10px; color: var(--v-muted); }

        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-width: 0;
        }

        .topbar {
            height: 56px;
            background: var(--v-dark);
            border-bottom: 1px solid var(--v-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            position: sticky;
            top: 0;
            z-index: 40;
            gap: 12px;
        }

        .topbar-left  { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .topbar-right { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }

        .menu-btn {
            display: none;
            background: none;
            border: none;
            color: var(--v-muted);
            font-size: 20px;
            cursor: pointer;
            padding: 4px;
            flex-shrink: 0;
        }

        .page-title {
            font-size: 15px; font-weight: 600;
            color: var(--v-white);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .page-breadcrumb { font-size: 11px; color: var(--v-muted); }

        .topbar-icon-btn {
            width: 34px; height: 34px;
            border-radius: 8px;
            background: rgba(255,255,255,.04);
            border: 1px solid var(--v-border);
            display: flex; align-items: center; justify-content: center;
            color: var(--v-muted);
            cursor: pointer;
            font-size: 17px;
            text-decoration: none;
            transition: all .15s;
            flex-shrink: 0;
        }

        .topbar-icon-btn:hover { border-color: var(--v-gold); color: var(--v-gold); }

        .topbar-role-badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            white-space: nowrap;
        }

        .role-owner { background: rgba(201,168,76,.20); color: var(--v-gold-light); border: 1px solid rgba(201,168,76,.3); }
        .role-admin { background: var(--v-gold-dim); color: var(--v-gold); }
        .role-cs    { background: rgba(59,130,246,.12); color: #60A5FA; }

        .page-content { padding: 20px; flex: 1; }

        .card {
            background: var(--v-dark);
            border: 1px solid var(--v-border);
            border-radius: 12px;
            padding: 20px;
        }

        .card-sm { padding: 14px; }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .card-title { font-size: 14px; font-weight: 600; color: var(--v-white); }
        .card-sub   { font-size: 12px; color: var(--v-muted); margin-top: 2px; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--v-dark);
            border: 1px solid var(--v-border);
            border-radius: 12px;
            padding: 16px;
            transition: border-color .2s;
        }

        .stat-card:hover { border-color: rgba(201,168,76,.3); }

        .stat-icon {
            width: 36px; height: 36px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .stat-number { font-size: 26px; font-weight: 700; color: var(--v-white); line-height: 1; }
        .stat-label  { font-size: 12px; color: var(--v-muted); margin-top: 4px; }
        .stat-delta  { font-size: 11px; margin-top: 6px; display: flex; align-items: center; gap: 3px; }
        .delta-up    { color: var(--v-green); }
        .delta-down  { color: var(--v-red); }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            white-space: nowrap;
        }

        .badge-tersedia    { background: rgba(34,197,94,.12);  color: #4ADE80; }
        .badge-dipinjam    { background: rgba(59,130,246,.12); color: #60A5FA; }
        .badge-laundry     { background: rgba(245,158,11,.12); color: #FCD34D; }
        .badge-maintenance { background: rgba(139,92,246,.12); color: #A78BFA; }
        .badge-rusak       { background: rgba(239,68,68,.12);  color: #F87171; }
        .badge-lunas       { background: rgba(34,197,94,.12);  color: #4ADE80; }
        .badge-belum-lunas { background: rgba(239,68,68,.12);  color: #F87171; }
        .badge-dp          { background: rgba(245,158,11,.12); color: #FCD34D; }
        .badge-menunggu    { background: rgba(201,168,76,.12); color: var(--v-gold); }
        .badge-dikembalikan{ background: rgba(34,197,94,.12);  color: #4ADE80; }
        .badge-dibatalkan  { background: rgba(100,100,100,.2); color: #999; }
        .badge-gold        { background: var(--v-gold-dim); color: var(--v-gold); }
        .badge-blue        { background: rgba(59,130,246,.12); color: #60A5FA; }
        .badge-green       { background: rgba(34,197,94,.12);  color: #4ADE80; }
        .badge-red         { background: rgba(239,68,68,.12);  color: #F87171; }
        .badge-admin       { background: var(--v-gold-dim); color: var(--v-gold); }
        .badge-cs          { background: rgba(59,130,246,.12); color: #60A5FA; }
        .badge-yellow      { background: rgba(245,158,11,.12); color: #FCD34D; }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .15s;
            white-space: nowrap;
        }

        .btn-gold         { background: var(--v-gold); color: var(--v-black); }
        .btn-gold:hover   { background: var(--v-gold-light); color: var(--v-black); }
        .btn-primary      { background: var(--v-gold); color: var(--v-black); }
        .btn-primary:hover{ background: var(--v-gold-light); }

        .btn-outline {
            background: transparent;
            color: var(--v-muted);
            border: 1px solid var(--v-border);
        }
        .btn-outline:hover { border-color: var(--v-muted); color: var(--v-white); }

        .btn-danger  { background: rgba(239,68,68,.12); color: #F87171; border: 1px solid rgba(239,68,68,.2); }
        .btn-danger:hover  { background: rgba(239,68,68,.2); }
        .btn-success { background: rgba(34,197,94,.12);  color: #4ADE80; border: 1px solid rgba(34,197,94,.2); }
        .btn-success:hover { background: rgba(34,197,94,.2); }

        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-xs { padding: 3px 8px;  font-size: 11px; }

        .form-group  { margin-bottom: 14px; }
        .form-row    { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .form-full   { grid-column: 1/-1; }

        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--v-muted);
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            background: var(--v-cus);
            border: 1px solid var(--v-border);
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 13px;
            color: var(--v-text);
            outline: none;
            font-family: inherit;
            transition: border-color .15s;
        }

        .form-control:focus       { border-color: var(--v-gold); }
        .form-control::placeholder{ color: rgba(154,152,144,.5); }
        select.form-control       { cursor: pointer; }
        textarea.form-control     { resize: vertical; min-height: 80px; }
        .form-hint                { font-size: 11px; color: var(--v-muted); margin-top: 4px; }

        .input-icon-wrap { position: relative; }
        .input-icon-wrap .form-control { padding-left: 36px; }
        .input-icon {
            position: absolute; left: 11px; top: 50%;
            transform: translateY(-50%);
            color: var(--v-muted); font-size: 16px; pointer-events: none;
        }

        .search-wrap { position: relative; flex: 1; min-width: 180px; }
        .search-wrap .form-control { padding-left: 36px; }
        .search-icon {
            position: absolute; left: 11px; top: 50%;
            transform: translateY(-50%);
            color: var(--v-muted); font-size: 16px;
        }

        .table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }

        table { width: 100%; border-collapse: collapse; font-size: 13px; }

        th {
            text-align: left;
            padding: 10px 14px;
            font-size: 11px; font-weight: 600;
            color: var(--v-muted);
            text-transform: uppercase; letter-spacing: .05em;
            border-bottom: 1px solid var(--v-border);
            white-space: nowrap;
        }

        td {
            padding: 12px 14px;
            border-bottom: 1px solid rgba(46,46,46,.6);
            color: var(--v-text);
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td      { background: rgba(255,255,255,.02); }

        .alert {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 12px 14px; border-radius: 10px;
            margin-bottom: 16px; font-size: 13px;
        }

        .alert-success { background: rgba(34,197,94,.08);  border: 1px solid rgba(34,197,94,.2);  color: #4ADE80; }
        .alert-error   { background: rgba(239,68,68,.08);  border: 1px solid rgba(239,68,68,.2);  color: #F87171; }
        .alert-warning { background: rgba(245,158,11,.08); border: 1px solid rgba(245,158,11,.2); color: #FCD34D; }
        .alert-info    { background: rgba(59,130,246,.08); border: 1px solid rgba(59,130,246,.2); color: #60A5FA; }

        .pagination { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; }

        .pagination a, .pagination span {
            display: flex; align-items: center; justify-content: center;
            width: 32px; height: 32px;
            border-radius: 7px; font-size: 12px; font-weight: 500;
            border: 1px solid var(--v-border);
            color: var(--v-muted); text-decoration: none; transition: all .15s;
        }

        .pagination a:hover   { border-color: var(--v-gold); color: var(--v-gold); }
        .pagination .active   { background: var(--v-gold); color: var(--v-black); border-color: var(--v-gold); }
        .pagination .disabled { opacity: .3; cursor: not-allowed; }

        .progress      { height: 4px; background: var(--v-border); border-radius: 2px; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 2px; transition: width .4s; }

        .toast-container {
            position: fixed; top: 16px; right: 16px;
            z-index: 9999;
            display: flex; flex-direction: column; gap: 8px;
            pointer-events: none;
        }

        .toast {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 14px; border-radius: 10px;
            min-width: 260px; max-width: 340px;
            pointer-events: all;
            animation: toastIn .3s ease;
        }

        @keyframes toastIn {
            from { opacity: 0; transform: translateX(20px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .toast-success { background: #1A2E1A; border: 1px solid rgba(34,197,94,.3); }
        .toast-error   { background: #2E1A1A; border: 1px solid rgba(239,68,68,.3); }
        .toast-icon    { font-size: 18px; }
        .toast-success .toast-icon { color: #4ADE80; }
        .toast-error   .toast-icon { color: #F87171; }
        .toast-text    { font-size: 13px; color: var(--v-white); flex: 1; }

        .empty-state  { text-align: center; padding: 48px 20px; }
        .empty-icon   { font-size: 48px; color: var(--v-border); margin-bottom: 12px; }
        .empty-title  { font-size: 15px; font-weight: 600; color: var(--v-muted); }
        .empty-sub    { font-size: 13px; color: rgba(154,152,144,.6); margin-top: 4px; }

        .modal-backdrop {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.7);
            z-index: 200;
            align-items: center; justify-content: center;
            padding: 16px;
        }

        .modal-backdrop.open { display: flex; }

        .modal {
            background: var(--v-dark);
            border: 1px solid var(--v-border);
            border-radius: 14px;
            width: 100%; max-width: 480px;
            max-height: 90vh; overflow-y: auto;
            animation: modalIn .25s ease;
        }

        @keyframes modalIn {
            from { opacity: 0; transform: scale(.95); }
            to   { opacity: 1; transform: scale(1); }
        }

        .modal-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid var(--v-border);
        }

        .modal-title  { font-size: 15px; font-weight: 600; color: var(--v-white); }
        .modal-body   { padding: 20px; }
        .modal-footer {
            padding: 14px 20px;
            border-top: 1px solid var(--v-border);
            display: flex; justify-content: flex-end; gap: 8px;
        }

        .v-modal-backdrop {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.65); backdrop-filter: blur(4px);
            z-index: 1000; align-items: center; justify-content: center;
        }
        .v-modal-backdrop.active { display: flex; }
        .v-modal {
            background: var(--v-card); border: 1px solid var(--v-border);
            border-radius: 14px; width: 100%; max-width: 460px;
            animation: modalIn .2s ease; overflow: hidden;
            max-height: 90vh; overflow-y: auto;
        }
        .v-modal-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            padding: 20px 20px 16px; border-bottom: 1px solid var(--v-border);
        }
        .v-modal-close {
            background: rgba(255,255,255,.05); border: 1px solid var(--v-border);
            color: var(--v-muted); border-radius: 8px; width: 30px; height: 30px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 14px; transition: all .15s;
        }
        .v-modal-close:hover { background: rgba(255,255,255,.1); color: var(--v-white); }
        .v-modal-body   { padding: 20px; display: flex; flex-direction: column; gap: 14px; }
        .v-modal-footer { padding: 16px 20px; border-top: 1px solid var(--v-border); display: flex; justify-content: flex-end; gap: 8px; }
        .v-field  { display: flex; flex-direction: column; gap: 6px; }
        .v-label  { font-size: 12px; font-weight: 600; color: var(--v-muted); }
        .v-input  {
            background: rgba(255,255,255,.04); border: 1px solid var(--v-border);
            border-radius: 8px; padding: 9px 12px; font-size: 13px; color: var(--v-white);
            outline: none; transition: border-color .15s; width: 100%; box-sizing: border-box;
        }
        .v-input:focus        { border-color: var(--v-gold); }
        .v-input-error        { border-color: #F87171 !important; }
        .v-input::placeholder { color: var(--v-muted); }
        .v-select option      { background: #1a1a1a; color: var(--v-white); }
        .v-error-msg          { font-size: 11px; color: #F87171; }

        .sidebar-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.6); z-index: 45;
        }

        .mobile-nav {
            display: none;
            position: fixed; bottom: 0; left: 0; right: 0;
            background: var(--v-dark);
            border-top: 1px solid var(--v-border);
            z-index: 50;
            padding: 6px 0 env(safe-area-inset-bottom, 8px);
        }

        .mobile-nav-items { display: flex; justify-content: space-around; }

        .mob-nav-item {
            display: flex; flex-direction: column; align-items: center; gap: 2px;
            padding: 4px 10px; cursor: pointer;
            color: var(--v-muted); font-size: 10px; font-weight: 500;
            text-decoration: none; transition: color .15s; flex: 1;
        }

        .mob-nav-item.active { color: var(--v-gold); }
        .mob-nav-item i { font-size: 22px; }

        .flex            { display: flex; }
        .items-center    { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .mb-4  { margin-bottom: 16px; }
        .mb-5  { margin-bottom: 20px; }
        .mt-auto     { margin-top: auto; }
        .text-gold   { color: var(--v-gold); }
        .text-muted  { color: var(--v-muted); }
        .text-white  { color: var(--v-white); }
        .text-sm     { font-size: 12px; }
        .font-semibold { font-weight: 600; }
        .w-full { width: 100%; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .main-wrapper { margin-left: 0; }
            .menu-btn { display: flex; }
            .page-breadcrumb { display: none; }
            .page-content { padding: 14px 14px 80px; }
            .topbar { padding: 0 14px; }
            .mobile-nav { display: block; }
            .form-row { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 8px; }
            .stat-number { font-size: 22px; }
            .card { padding: 14px; border-radius: 10px; }
            .table-wrap { border-radius: 0; }
            td, th { padding: 10px 12px; }
            .toolbar-wrap { flex-wrap: wrap; gap: 6px; }
            .hide-mobile { display: none !important; }
            .toast-container { left: 12px; right: 12px; top: 12px; }
            .toast { min-width: unset; max-width: unset; width: 100%; }
            .modal, .v-modal { max-width: 100%; border-radius: 14px 14px 0 0; }
            .modal-backdrop, .v-modal-backdrop { align-items: flex-end; padding: 0; }
        }

        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .topbar-role-badge { display: none; }
            .grid-2, .grid-3 { grid-template-columns: 1fr; }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        {{-- Logo: tampilkan gambar jika ada, fallback ke ikon --}}
        <div class="logo-icon">
            @if($logoPath)
                <img src="{{ Storage::url($logoPath) }}"
                     style="width:100%;height:100%;object-fit:cover;border-radius:8px">
            @else
                <i class="ti ti-hanger"></i>
            @endif
        </div>
        <div>
            <div class="logo-brand">{{ $namaToko }}</div>
            <div class="logo-sub">Suit Management</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>

        <a href="{{ route('dashboard') }}"
           class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="ti ti-layout-dashboard"></i> Dashboard
        </a>

        <a href="{{ route('jas.index') }}"
           class="nav-item {{ request()->routeIs('jas.*') ? 'active' : '' }}">
            <i class="ti ti-hanger"></i> Data Jas
        </a>

        <a href="{{ route('customer.index') }}"
           class="nav-item {{ request()->routeIs('customer.*') ? 'active' : '' }}">
            <i class="ti ti-users"></i> Customer
        </a>

        <a href="{{ route('transaksi.index') }}"
           class="nav-item {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
            <i class="ti ti-receipt"></i> Penyewaan
        </a>

        <div class="nav-section-label">Operasional</div>

        <a href="{{ route('scanner.index') }}"
           class="nav-item {{ request()->routeIs('scanner.*') ? 'active' : '' }}">
            <i class="ti ti-scan"></i> Scan QR
        </a>

        <a href="{{ route('laundry.index') }}"
           class="nav-item {{ request()->routeIs('laundry.*') ? 'active' : '' }}">
            <i class="ti ti-wash-machine"></i> Laundry
        </a>

        {{-- Manajemen: Owner & Admin --}}
        @if(auth()->user()->isOwner() || auth()->user()->isAdmin())
        <div class="nav-section-label">Manajemen</div>

        <a href="{{ route('laporan.index') }}"
           class="nav-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="ti ti-chart-bar"></i> Laporan
        </a>

        <a href="{{ route('user.index') }}"
           class="nav-item {{ request()->routeIs('user.*') ? 'active' : '' }}">
            <i class="ti ti-user-cog"></i> Kelola User
        </a>
        @endif

        {{-- Pengaturan: Admin only --}}
        @if(auth()->user()->isAdmin())
        <a href="{{ route('setting.index') }}"
           class="nav-item {{ request()->routeIs('setting.*') ? 'active' : '' }}">
            <i class="ti ti-settings"></i> Pengaturan
        </a>
        @endif

        {{-- Owner only --}}
        @if(auth()->user()->isOwner())
        <div class="nav-section-label">Owner</div>

        <a href="{{ route('branches.index') }}"
           class="nav-item {{ request()->routeIs('branches.*') ? 'active' : '' }}">
            <i class="ti ti-building-store"></i> Cabang
        </a>
        @endif

    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div style="flex:1;min-width:0">
                <div class="user-name" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    {{ auth()->user()->name }}
                </div>
                <div class="user-role">
                    {{ match(auth()->user()->role) {
                        'owner' => 'Owner',
                        'admin' => 'Admin',
                        'cs'    => 'Customer Service',
                        default => strtoupper(auth()->user()->role)
                    } }}
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="topbar-icon-btn" title="Keluar"
                        style="width:26px;height:26px;font-size:14px">
                    <i class="ti ti-logout"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

<div class="main-wrapper">

    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-btn" onclick="toggleSidebar()">
                <i class="ti ti-menu-2"></i>
            </button>
            <div>
                <div class="page-title">@yield('page-title', 'Dashboard')</div>
                <div class="page-breadcrumb">@yield('breadcrumb', '{{ $namaToko }}')</div>
            </div>
        </div>
        <div class="topbar-right">

            {{-- Info Cabang --}}
            @if(!auth()->user()->isOwner())
                <span class="hide-mobile" style="font-size:11px;color:var(--v-muted);display:flex;align-items:center;gap:4px">
                    <i class="ti ti-building-store"></i>
                    {{ auth()->user()->branch?->nama ?? 'Tanpa Cabang' }}
                </span>
            @else
                @if(session('filter_branch_id'))
                    <span class="hide-mobile" style="font-size:11px;color:var(--v-gold);display:flex;align-items:center;gap:4px">
                        <i class="ti ti-eye"></i>
                        {{ App\Models\Branch::find(session('filter_branch_id'))?->nama }}
                    </span>
                @else
                    <span class="hide-mobile" style="font-size:11px;color:var(--v-muted);display:flex;align-items:center;gap:4px">
                        <i class="ti ti-eye"></i> Semua Cabang
                    </span>
                @endif
            @endif

            @php
                $roleBadgeClass = match(auth()->user()->role) {
                    'owner' => 'role-owner',
                    'admin' => 'role-admin',
                    default => 'role-cs',
                };
                $roleLabel = match(auth()->user()->role) {
                    'owner' => 'Owner',
                    'admin' => 'Admin',
                    'cs'    => 'CS',
                    default => strtoupper(auth()->user()->role),
                };
            @endphp
            <span class="topbar-role-badge {{ $roleBadgeClass }}">
                @if(auth()->user()->isOwner())
                    <i class="ti ti-crown" style="font-size:11px"></i>
                @endif
                {{ $roleLabel }}
            </span>

            <a href="{{ route('scanner.index') }}" class="topbar-icon-btn" title="Scan QR">
                <i class="ti ti-scan"></i>
            </a>

            {{-- Shortcut pengaturan untuk admin --}}
            @if(auth()->user()->isAdmin())
            <a href="{{ route('setting.index') }}" class="topbar-icon-btn" title="Pengaturan"
               style="{{ request()->routeIs('setting.*') ? 'border-color:var(--v-gold);color:var(--v-gold)' : '' }}">
                <i class="ti ti-settings"></i>
            </a>
            @endif
        </div>
    </header>

    @if(session('success') || session('error') || session('warning'))
    <div class="toast-container" id="toastContainer">
        @if(session('success'))
        <div class="toast toast-success">
            <i class="ti ti-circle-check toast-icon"></i>
            <span class="toast-text">{{ session('success') }}</span>
        </div>
        @endif
        @if(session('error'))
        <div class="toast toast-error">
            <i class="ti ti-alert-circle toast-icon"></i>
            <span class="toast-text">{{ session('error') }}</span>
        </div>
        @endif
    </div>
    @endif

    <main class="page-content">
        @yield('content')
    </main>
</div>

{{-- Mobile Bottom Nav --}}
<nav class="mobile-nav">
    <div class="mobile-nav-items">
        <a href="{{ route('dashboard') }}"
           class="mob-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="ti ti-layout-dashboard"></i>Beranda
        </a>

        <a href="{{ route('jas.index') }}"
           class="mob-nav-item {{ request()->routeIs('jas.*') ? 'active' : '' }}">
            <i class="ti ti-hanger"></i>Jas
        </a>

        <a href="{{ route('scanner.index') }}"
           class="mob-nav-item {{ request()->routeIs('scanner.*') ? 'active' : '' }}">
            <i class="ti ti-scan"></i>Scan
        </a>

        <a href="{{ route('transaksi.index') }}"
           class="mob-nav-item {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
            <i class="ti ti-receipt"></i>Sewa
        </a>

        @if(auth()->user()->isOwner())
        <a href="{{ route('branches.index') }}"
           class="mob-nav-item {{ request()->routeIs('branches.*') ? 'active' : '' }}">
            <i class="ti ti-building-store"></i>Cabang
        </a>
        @elseif(auth()->user()->isAdmin())
        <a href="{{ route('setting.index') }}"
           class="mob-nav-item {{ request()->routeIs('setting.*') ? 'active' : '' }}">
            <i class="ti ti-settings"></i>Setelan
        </a>
        @else
        <a href="{{ route('laundry.index') }}"
           class="mob-nav-item {{ request()->routeIs('laundry.*') ? 'active' : '' }}">
            <i class="ti ti-wash-machine"></i>Laundry
        </a>
        @endif
    </div>
</nav>

@stack('modals')

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('open');
    document.body.style.overflow = document.getElementById('sidebar').classList.contains('open') ? 'hidden' : '';
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('open');
    document.body.style.overflow = '';
}

document.querySelectorAll('.nav-item').forEach(el => {
    el.addEventListener('click', () => {
        if (window.innerWidth <= 768) closeSidebar();
    });
});

setTimeout(() => {
    const c = document.getElementById('toastContainer');
    if (c) { c.style.opacity = '0'; c.style.transition = 'opacity .5s'; setTimeout(() => c.remove(), 500); }
}, 4000);
</script>

@stack('scripts')
</body>
</html>