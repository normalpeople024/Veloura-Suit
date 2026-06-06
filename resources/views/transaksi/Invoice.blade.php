@extends('layouts.app')
@section('title', 'Invoice ' . $transaksi->no_invoice)
@section('page-title', 'Invoice')
@section('breadcrumb', $transaksi->no_invoice)

@push('styles')
<style>
    .invoice-wrap {
        max-width: 780px;
        margin: 0 auto;
    }

    /* ── Invoice Card ── */
    .invoice-card {
        background: var(--v-dark);
        border: 1px solid var(--v-border);
        border-radius: 16px;
        overflow: hidden;
    }

    /* ── Header ── */
    .invoice-header {
        background: linear-gradient(135deg, #1a1a1a 0%, #222 60%, rgba(201,168,76,.08) 100%);
        border-bottom: 1px solid var(--v-border);
        padding: 28px 32px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        position: relative;
        overflow: hidden;
    }

    .invoice-header::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 180px; height: 180px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(201,168,76,.12) 0%, transparent 70%);
        pointer-events: none;
    }

    .brand-block { display: flex; align-items: flex-start; gap: 12px; }

    .brand-icon {
        width: 44px; height: 44px;
        background: var(--v-gold);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: var(--v-black);
        font-size: 22px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .brand-name  { font-size: 20px; font-weight: 700; color: var(--v-white); letter-spacing: -.3px; }
    .brand-sub   { font-size: 11px; color: var(--v-muted); margin-top: 2px; }
    .brand-addr  {
        font-size: 11px; color: var(--v-muted);
        margin-top: 7px;
        display: flex; align-items: flex-start; gap: 5px;
        max-width: 260px; line-height: 1.6;
    }
    .brand-addr i { color: var(--v-gold); font-size: 12px; margin-top: 2px; flex-shrink: 0; }

    .invoice-meta { text-align: right; }
    .invoice-no   { font-size: 18px; font-weight: 700; color: var(--v-gold); letter-spacing: .5px; }
    .invoice-date { font-size: 12px; color: var(--v-muted); margin-top: 4px; }

    .invoice-status-row {
        display: flex; align-items: center; justify-content: flex-end;
        gap: 6px; margin-top: 8px;
    }

    /* ── Body ── */
    .invoice-body { padding: 28px 32px; }

    /* ── Info Grid ── */
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }

    .info-box {
        background: rgba(255,255,255,.02);
        border: 1px solid var(--v-border);
        border-radius: 10px;
        padding: 16px;
    }

    .info-box-title {
        font-size: 10px;
        font-weight: 700;
        color: var(--v-gold);
        text-transform: uppercase;
        letter-spacing: .08em;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 13px;
    }

    .info-row:last-child { margin-bottom: 0; }
    .info-label { color: var(--v-muted); flex-shrink: 0; }
    .info-value { color: var(--v-white); font-weight: 500; text-align: right; }

    /* ── Jas Detail ── */
    .jas-block {
        background: rgba(201,168,76,.05);
        border: 1px solid rgba(201,168,76,.15);
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .jas-icon {
        width: 48px; height: 48px;
        background: rgba(201,168,76,.1);
        border: 1px solid rgba(201,168,76,.2);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px; color: var(--v-gold);
        flex-shrink: 0;
    }

    .jas-name  { font-size: 15px; font-weight: 600; color: var(--v-white); }
    .jas-meta  { font-size: 12px; color: var(--v-muted); margin-top: 3px; }
    .jas-kode  { font-size: 11px; color: var(--v-gold); margin-top: 2px; font-weight: 500; }

    /* ── Pricing Table ── */
    .pricing-table {
        border: 1px solid var(--v-border);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 24px;
    }

    .pricing-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 20px;
        font-size: 13px;
        border-bottom: 1px solid rgba(46,46,46,.6);
    }

    .pricing-row:last-child { border-bottom: none; }
    .pricing-row.total-row  {
        background: rgba(201,168,76,.06);
        border-top: 1px solid rgba(201,168,76,.2) !important;
    }

    .pricing-label { color: var(--v-muted); }
    .pricing-value { color: var(--v-white); font-weight: 500; }
    .pricing-row.total-row .pricing-label { color: var(--v-gold); font-weight: 600; font-size: 14px; }
    .pricing-row.total-row .pricing-value { color: var(--v-gold); font-weight: 700; font-size: 16px; }

    /* ── QR Section ── */
    .qr-section {
        display: flex;
        align-items: center;
        gap: 20px;
        background: rgba(255,255,255,.02);
        border: 1px solid var(--v-border);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 24px;
    }

    .qr-box {
        background: #fff;
        border-radius: 10px;
        padding: 10px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .qr-info-title { font-size: 14px; font-weight: 600; color: var(--v-white); margin-bottom: 6px; }
    .qr-info-sub   { font-size: 12px; color: var(--v-muted); line-height: 1.6; }
    .qr-code-text  {
        font-size: 16px; font-weight: 700;
        color: var(--v-gold); letter-spacing: 2px;
        margin-top: 8px; font-family: monospace;
    }

    /* ── Catatan ── */
    .catatan-box {
        background: rgba(245,158,11,.04);
        border: 1px solid rgba(245,158,11,.15);
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 24px;
        font-size: 13px;
        color: var(--v-text);
        display: flex;
        gap: 10px;
    }

    .catatan-box i { color: #FCD34D; font-size: 16px; flex-shrink: 0; margin-top: 1px; }

    /* ── Footer ── */
    .invoice-footer {
        border-top: 1px solid var(--v-border);
        padding: 16px 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-size: 11px;
        color: var(--v-muted);
    }

    /* ── Action Bar ── */
    .action-bar {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
        align-items: center;
    }

    /* ── WA Button ── */
    .btn-wa {
        background: #1a7d3b;
        color: #fff !important;
        border: 1px solid #1f9447;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: all .15s;
        white-space: nowrap;
    }
    .btn-wa:hover { background: #1f9447; }

    /* ── Print styles ── */
    @media print {
        @page { size: A4; margin: 12mm 14mm; }

        .action-bar,
        .sidebar,
        .topbar,
        .mobile-nav,
        .sidebar-overlay,
        .toast-container { display: none !important; }

        html, body       { height: auto !important; overflow: visible !important; }
        body             { background: #fff !important; color: #111 !important; font-size: 12px !important; }
        .main-wrapper    { margin-left: 0 !important; display: block !important; }
        .page-content    { padding: 0 !important; }
        .invoice-wrap    { max-width: 100% !important; }
        .invoice-card    { border: none !important; border-radius: 0 !important; overflow: visible !important; box-shadow: none !important; }

        .info-grid,
        .info-box,
        .jas-block,
        .pricing-table,
        .pricing-row,
        .qr-section,
        .catatan-box,
        .invoice-footer  { page-break-inside: avoid !important; break-inside: avoid !important; }

        .invoice-header    { background: #f5f5f5 !important; border-bottom: 1px solid #ddd !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .brand-name        { color: #111 !important; }
        .brand-sub         { color: #666 !important; }
        .brand-addr        { color: #666 !important; }
        .brand-addr i      { color: #b8860b !important; }
        .invoice-no        { color: #b8860b !important; }
        .invoice-date      { color: #666 !important; }
        .info-value        { color: #111 !important; }
        .info-label        { color: #666 !important; }
        .info-box          { border-color: #ddd !important; background: #fafafa !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .info-box-title    { color: #b8860b !important; }
        .info-grid         { grid-template-columns: 1fr 1fr !important; }
        .pricing-label     { color: #666 !important; }
        .pricing-value     { color: #111 !important; }
        .pricing-table     { border-color: #ddd !important; }
        .pricing-row       { border-bottom-color: #eee !important; }
        .pricing-row.total-row { background: #fff9e6 !important; border-top-color: #ddc060 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .pricing-row.total-row .pricing-label,
        .pricing-row.total-row .pricing-value { color: #b8860b !important; }
        .jas-block         { background: #fffbf0 !important; border-color: #ddc060 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .jas-name          { color: #111 !important; }
        .jas-meta          { color: #666 !important; }
        .jas-kode          { color: #b8860b !important; }
        .qr-section        { border-color: #ddd !important; background: #fafafa !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .qr-info-title     { color: #111 !important; }
        .qr-info-sub       { color: #666 !important; }
        .qr-code-text      { color: #b8860b !important; }
        .qr-box            { background: #fff !important; border: 1px solid #ddd !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .qr-box svg        { width: 110px !important; height: 110px !important; }
        .catatan-box       { background: #fffdf0 !important; border-color: #e6d47a !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .invoice-footer    { border-top-color: #ddd !important; color: #999 !important; }
        .badge             { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }

    @media (max-width: 600px) {
        .invoice-header  { flex-direction: column; padding: 20px; }
        .invoice-meta    { text-align: left; }
        .invoice-status-row { justify-content: flex-start; }
        .invoice-body    { padding: 20px; }
        .invoice-footer  { padding: 14px 20px; flex-direction: column; text-align: center; gap: 6px; }
        .info-grid       { grid-template-columns: 1fr; }
        .qr-section      { flex-direction: column; text-align: center; }
        .action-bar      { gap: 8px; }
    }
</style>
@endpush

@section('content')

{{-- ── Persiapan data WhatsApp ── --}}
@php
    $noHp = preg_replace('/[^0-9]/', '', $transaksi->customer->no_hp);
    if (str_starts_with($noHp, '0')) {
        $noHp = '62' . substr($noHp, 1);
    }

    $bayarLabelWa = match($transaksi->status_pembayaran) {
        'lunas'       => 'Lunas ✅',
        'belum_lunas' => 'Belum Lunas ❌',
        'dp'          => 'DP / Uang Muka',
        default       => '-',
    };

    $bayarLabelBadge = match($transaksi->status_pembayaran) {
        'lunas'       => 'Lunas',
        'belum_lunas' => 'Belum Lunas',
        'dp'          => 'DP',
        default       => '-',
    };

    $bayarClass = match($transaksi->status_pembayaran) {
        'lunas'       => 'badge-lunas',
        'belum_lunas' => 'badge-belum-lunas',
        'dp'          => 'badge-dp',
        default       => 'badge-gold',
    };

    $statusClass = match($transaksi->status) {
        'menunggu_ambil' => 'badge-menunggu',
        'dipinjam'       => 'badge-dipinjam',
        'dikembalikan'   => 'badge-dikembalikan',
        'dibatalkan'     => 'badge-dibatalkan',
        default          => 'badge-gold',
    };

    // Alamat cabang dari user yang login
    $branch = auth()->user()->branch;

    $pesanWa = urlencode(
        "Halo *{$transaksi->customer->nama}* 👋\n\n" .
        "Berikut detail transaksi sewa jas Anda di *Veloura Suit*:\n\n" .
        "━━━━━━━━━━━━━━━━━━\n" .
        "🧾 *No. Invoice:* {$transaksi->no_invoice}\n" .
        "👔 *Jas:* {$transaksi->jas->nama}\n" .
        "🏷️ *Kode Jas:* {$transaksi->jas->kode}\n" .
        "📅 *Tanggal Ambil:* {$transaksi->tanggal_sewa->format('d M Y')}\n" .
        "📅 *Tanggal Kembali:* {$transaksi->tanggal_kembali->format('d M Y')}\n" .
        "💰 *Total:* Rp " . number_format($transaksi->total_harga, 0, ',', '.') . "\n" .
        "💳 *Pembayaran:* {$bayarLabelWa}\n" .
        "━━━━━━━━━━━━━━━━━━\n\n" .
        "🔑 *Kode QR Anda:*\n" .
        "*{$transaksi->qr_code}*\n\n" .
        "Tunjukkan kode QR ini kepada petugas saat pengambilan dan pengembalian jas.\n\n" .
        "Terima kasih telah mempercayai *Veloura Suit* 🙏"
    );
@endphp

<div class="invoice-wrap">

    {{-- ── Action Bar ── --}}
    <div class="action-bar">
        <a href="{{ route('transaksi.show', $transaksi) }}" class="btn btn-outline">
            <i class="ti ti-arrow-left"></i> Kembali
        </a>

        <button onclick="window.print()" class="btn btn-outline">
            <i class="ti ti-printer"></i> Cetak
        </button>

        <a href="https://wa.me/{{ $noHp }}?text={{ $pesanWa }}"
           target="_blank"
           class="btn-wa">
            <i class="ti ti-brand-whatsapp"></i> Kirim ke WA
        </a>

        @if(!auth()->user()->isOwner() && $transaksi->status === 'menunggu_ambil')
        <form method="POST" action="{{ route('transaksi.batalkan', $transaksi) }}"
              onsubmit="return confirm('Yakin ingin membatalkan transaksi ini?')"
              style="margin-left:auto">
            @csrf
            <button type="submit" class="btn btn-danger">
                <i class="ti ti-x"></i> Batalkan Transaksi
            </button>
        </form>
        @endif
    </div>

    {{-- ── Invoice Card ── --}}
    <div class="invoice-card">

        {{-- Header --}}
        <div class="invoice-header">
            <div class="brand-block">
                <div class="brand-icon"><i class="ti ti-hanger"></i></div>
                <div>
                    <div class="brand-name">Veloura Suit</div>
                    <div class="brand-sub">Rental Management System</div>

                    {{-- Alamat cabang user yang login --}}
                    @if($branch)
                    <div class="brand-addr">
                        <i class="ti ti-map-pin"></i>
                        <span>
                            <strong style="color:var(--v-gold)">{{ $branch->nama }}</strong>
                            @if($branch->alamat)
                                <br>{{ $branch->alamat }}
                            @endif
                            @if($branch->telepon)
                                <br>{{ $branch->telepon }}
                            @endif
                            @if($branch->email)
                                <br>{{ $branch->email }}
                            @endif
                        </span>
                    </div>
                    @endif
                </div>
            </div>
            <div class="invoice-meta">
                <div class="invoice-no">{{ $transaksi->no_invoice }}</div>
                <div class="invoice-date">
                    Dibuat: {{ $transaksi->created_at->format('d M Y, H:i') }}
                </div>
                <div class="invoice-status-row">
                    <span class="badge {{ $statusClass }}">{{ $transaksi->status_label }}</span>
                    <span class="badge {{ $bayarClass }}">{{ $bayarLabelBadge }}</span>
                </div>
            </div>
        </div>

        {{-- Body --}}
        <div class="invoice-body">

            {{-- Info Grid --}}
            <div class="info-grid">

                {{-- Data Customer --}}
                <div class="info-box">
                    <div class="info-box-title">
                        <i class="ti ti-user"></i> Data Penyewa
                    </div>
                    <div class="info-row">
                        <span class="info-label">Nama</span>
                        <span class="info-value">{{ $transaksi->customer->nama }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">No. HP</span>
                        <span class="info-value">{{ $transaksi->customer->no_hp }}</span>
                    </div>
                    @if($transaksi->customer->email)
                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $transaksi->customer->email }}</span>
                    </div>
                    @endif
                    @if($transaksi->customer->alamat)
                    <div class="info-row">
                        <span class="info-label">Alamat</span>
                        <span class="info-value">{{ Str::limit($transaksi->customer->alamat, 40) }}</span>
                    </div>
                    @endif
                </div>

                {{-- Periode Sewa --}}
                <div class="info-box">
                    <div class="info-box-title">
                        <i class="ti ti-calendar"></i> Periode Sewa
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tanggal Ambil</span>
                        <span class="info-value">{{ $transaksi->tanggal_sewa->format('d M Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tanggal Kembali</span>
                        <span class="info-value">{{ $transaksi->tanggal_kembali->format('d M Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Dibuat oleh</span>
                        <span class="info-value">{{ $transaksi->admin->name ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- Detail Jas --}}
            <div class="jas-block">
                <div class="jas-icon"><i class="ti ti-hanger"></i></div>
                <div style="flex:1;min-width:0">
                    <div class="jas-name">{{ $transaksi->jas->nama }}</div>
                    <div class="jas-meta">
                        @if($transaksi->jas->ukuran) Ukuran: {{ $transaksi->jas->ukuran }} @endif
                        @if($transaksi->jas->ukuran && $transaksi->jas->warna) &nbsp;·&nbsp; @endif
                        @if($transaksi->jas->warna) Warna: {{ $transaksi->jas->warna }} @endif
                        @if($transaksi->jas->merk) &nbsp;·&nbsp; Merk: {{ $transaksi->jas->merk }} @endif
                    </div>
                    <div class="jas-kode">{{ $transaksi->jas->kode }}</div>
                </div>
                <div style="text-align:right;flex-shrink:0">
                    <div style="font-size:11px;color:var(--v-muted)">Harga Sewa</div>
                    <div style="font-size:15px;font-weight:700;color:var(--v-gold)">
                        Rp {{ number_format($transaksi->harga_per_hari, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            {{-- Rincian Biaya --}}
            <div class="pricing-table">
                <div class="pricing-row">
                    <span class="pricing-label">Harga Sewa</span>
                    <span class="pricing-value">Rp {{ number_format($transaksi->harga_per_hari, 0, ',', '.') }}</span>
                </div>
                @if($transaksi->denda > 0)
                <div class="pricing-row">
                    <span class="pricing-label" style="color:#F87171;display:flex;align-items:center;gap:5px">
                        <i class="ti ti-alert-triangle" style="font-size:12px"></i> Denda Keterlambatan
                    </span>
                    <span class="pricing-value" style="color:#F87171">
                        + Rp {{ number_format($transaksi->denda, 0, ',', '.') }}
                    </span>
                </div>
                @endif
                <div class="pricing-row total-row">
                    <span class="pricing-label">Total Pembayaran</span>
                    <span class="pricing-value">
                        Rp {{ number_format($transaksi->total_harga + $transaksi->denda, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- QR Code --}}
            <div class="qr-section">
                <div class="qr-box" id="qrContainer"></div>
                <div style="flex:1">
                    <div class="qr-info-title">QR Code Transaksi</div>
                    <div class="qr-info-sub">
                        Tunjukkan QR code ini kepada petugas saat pengambilan<br>
                        dan pengembalian jas. Petugas akan scan untuk verifikasi.
                    </div>
                    <div class="qr-code-text">{{ $transaksi->qr_code }}</div>
                </div>
            </div>

            {{-- Catatan --}}
            @if($transaksi->catatan)
            <div class="catatan-box">
                <i class="ti ti-notes"></i>
                <div>
                    <div style="font-size:11px;font-weight:600;color:#FCD34D;margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">
                        Catatan
                    </div>
                    {{ $transaksi->catatan }}
                </div>
            </div>
            @endif

            {{-- Timeline Aktivitas --}}
            @if($transaksi->waktu_ambil || $transaksi->waktu_kembali)
            <div>
                <div style="font-size:11px;font-weight:700;color:var(--v-gold);text-transform:uppercase;letter-spacing:.08em;margin-bottom:12px;display:flex;align-items:center;gap:6px">
                    <i class="ti ti-timeline"></i> Riwayat Aktivitas
                </div>

                @if($transaksi->waktu_ambil)
                <div style="display:flex;gap:12px;align-items:flex-start">
                    <div style="display:flex;flex-direction:column;align-items:center;flex-shrink:0">
                        <div style="width:28px;height:28px;border-radius:50%;background:rgba(59,130,246,.15);border:2px solid #3B82F6;display:flex;align-items:center;justify-content:center;font-size:13px;color:#60A5FA">
                            <i class="ti ti-package"></i>
                        </div>
                        @if($transaksi->waktu_kembali)
                        <div style="width:2px;height:28px;background:var(--v-border);margin:3px 0"></div>
                        @endif
                    </div>
                    <div style="padding-top:4px;padding-bottom:{{ $transaksi->waktu_kembali ? '16px' : '0' }}">
                        <div style="font-size:13px;font-weight:500;color:var(--v-white)">Jas Diambil</div>
                        <div style="font-size:11px;color:var(--v-muted);margin-top:2px">
                            {{ $transaksi->waktu_ambil->format('d M Y, H:i') }}
                            @if($transaksi->csAmbil)
                                &nbsp;·&nbsp; oleh <strong style="color:var(--v-text)">{{ $transaksi->csAmbil->name }}</strong>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                @if($transaksi->waktu_kembali)
                <div style="display:flex;gap:12px;align-items:flex-start">
                    <div style="flex-shrink:0">
                        <div style="width:28px;height:28px;border-radius:50%;background:rgba(34,197,94,.15);border:2px solid #22C55E;display:flex;align-items:center;justify-content:center;font-size:13px;color:#4ADE80">
                            <i class="ti ti-check"></i>
                        </div>
                    </div>
                    <div style="padding-top:4px">
                        <div style="font-size:13px;font-weight:500;color:var(--v-white)">Jas Dikembalikan</div>
                        <div style="font-size:11px;color:var(--v-muted);margin-top:2px">
                            {{ $transaksi->waktu_kembali->format('d M Y, H:i') }}
                            @if($transaksi->csKembali)
                                &nbsp;·&nbsp; oleh <strong style="color:var(--v-text)">{{ $transaksi->csKembali->name }}</strong>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @endif

        </div>{{-- /invoice-body --}}

        {{-- Footer --}}
        <div class="invoice-footer">
            <span>
                Veloura Suit Rental Management &copy; {{ date('Y') }}
                @if($branch) &nbsp;·&nbsp; {{ $branch->nama }} @endif
            </span>
            <span>Dicetak: {{ now()->format('d M Y, H:i') }}</span>
        </div>

    </div>{{-- /invoice-card --}}
</div>{{-- /invoice-wrap --}}
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const qrContainer = document.getElementById('qrContainer');
    if (qrContainer && typeof QRCode !== 'undefined') {
        new QRCode(qrContainer, {
            text: '{{ $transaksi->qr_code }}',
            width: 110,
            height: 110,
            colorDark: '#000000',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M,
        });
    }
});
</script>
@endpush