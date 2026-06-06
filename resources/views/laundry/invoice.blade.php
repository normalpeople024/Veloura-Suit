@extends('layouts.app')
@section('title', 'Invoice Laundry - ' . $laundry->no_invoice_laundry)
@section('page-title', 'Invoice Laundry')
@section('breadcrumb', $laundry->no_invoice_laundry)

@push('styles')
<style>
    /* ── Print styles ───────────────────────────── */
    @media print {
        .no-print { display: none !important; }
        .card { box-shadow: none !important; border: 1px solid #ddd !important; }
        body { background: #fff !important; }
    }

    /* ── Invoice wrapper ────────────────────────── */
    .invoice-wrap {
        max-width: 720px;
        margin: 0 auto;
    }

    /* ── Header ─────────────────────────────────── */
    .inv-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 28px 32px 20px;
        border-bottom: 1px solid var(--v-border);
    }
    .inv-brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .inv-brand-logo {
        width: 40px;
        height: 40px;
        background: var(--v-gold);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 18px;
        color: #000;
    }
    .inv-brand-name {
        font-size: 18px;
        font-weight: 700;
        color: var(--v-white);
        letter-spacing: 0.5px;
    }
    .inv-brand-sub {
        font-size: 11px;
        color: var(--v-muted);
        margin-top: 2px;
    }
    .inv-meta {
        text-align: right;
    }
    .inv-number {
        font-size: 20px;
        font-weight: 700;
        color: var(--v-gold);
        font-family: monospace;
        letter-spacing: 1px;
    }
    .inv-type {
        font-size: 11px;
        color: var(--v-muted);
        margin-top: 3px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* ── Status badge ────────────────────────────── */
    .inv-status-bar {
        padding: 12px 32px;
        background: rgba(255,255,255,0.03);
        border-bottom: 1px solid var(--v-border);
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: var(--v-muted);
    }

    /* ── Info grid ───────────────────────────────── */
    .inv-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0;
        border-bottom: 1px solid var(--v-border);
    }
    .inv-info-block {
        padding: 20px 32px;
    }
    .inv-info-block:first-child {
        border-right: 1px solid var(--v-border);
    }
    .inv-info-label {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--v-muted);
        margin-bottom: 10px;
    }
    .inv-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
        font-size: 13px;
    }
    .inv-info-key {
        color: var(--v-muted);
    }
    .inv-info-val {
        color: var(--v-white);
        font-weight: 500;
        text-align: right;
    }

    /* ── Jas detail ──────────────────────────────── */
    .inv-jas-section {
        padding: 20px 32px;
        border-bottom: 1px solid var(--v-border);
    }
    .inv-section-title {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--v-muted);
        margin-bottom: 14px;
    }
    .inv-jas-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: rgba(255,255,255,0.04);
        border: 1px solid var(--v-border);
        border-radius: 10px;
        padding: 16px 20px;
    }
    .inv-jas-info {}
    .inv-jas-name {
        font-size: 15px;
        font-weight: 600;
        color: var(--v-white);
    }
    .inv-jas-meta {
        font-size: 12px;
        color: var(--v-muted);
        margin-top: 4px;
    }
    .inv-jas-kode {
        font-family: monospace;
        font-size: 12px;
        background: rgba(255,255,255,0.07);
        padding: 3px 8px;
        border-radius: 5px;
        color: var(--v-muted);
    }

    /* ── Summary table ───────────────────────────── */
    .inv-summary {
        padding: 20px 32px 0;
    }
    .inv-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .inv-table th {
        text-align: left;
        padding: 8px 0;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--v-muted);
        border-bottom: 1px solid var(--v-border);
    }
    .inv-table td {
        padding: 12px 0;
        color: var(--v-white);
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .inv-table tr:last-child td {
        border-bottom: none;
    }
    .inv-table .text-right { text-align: right; }
    .inv-table .text-gold  { color: var(--v-gold); font-weight: 700; }

    /* ── Total ───────────────────────────────────── */
    .inv-total-row {
        display: flex;
        justify-content: flex-end;
        padding: 16px 32px 24px;
        border-top: 1px solid var(--v-border);
        gap: 20px;
        align-items: center;
    }
    .inv-total-label {
        font-size: 13px;
        color: var(--v-muted);
    }
    .inv-total-value {
        font-size: 22px;
        font-weight: 700;
        color: var(--v-gold);
    }

    /* ── Catatan ─────────────────────────────────── */
    .inv-note {
        margin: 0 32px 20px;
        padding: 12px 16px;
        background: rgba(255,255,255,0.03);
        border-left: 3px solid var(--v-gold);
        border-radius: 0 8px 8px 0;
        font-size: 13px;
        color: var(--v-muted);
    }

    /* ── Footer ──────────────────────────────────── */
    .inv-footer {
        padding: 16px 32px;
        border-top: 1px solid var(--v-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 11px;
        color: var(--v-muted);
    }
    .inv-footer-stamp {
        font-size: 11px;
        color: var(--v-muted);
    }
</style>
@endpush

@section('content')

{{-- Action bar (tidak muncul saat print) --}}
<div class="no-print" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
    <a href="{{ route('laundry.index') }}" class="btn btn-outline btn-sm">
        <i class="ti ti-arrow-left"></i> Kembali ke Laundry
    </a>
    <div style="display:flex;gap:8px">
        <button onclick="window.print()" class="btn btn-outline btn-sm">
            <i class="ti ti-printer"></i> Print
        </button>
        <a href="{{ route('laundry.invoicePdf', $laundry) }}" class="btn btn-primary btn-sm">
            <i class="ti ti-download"></i> Download PDF
        </a>
    </div>
</div>

<div class="invoice-wrap">
    <div class="card" style="overflow:hidden;padding:0">

        {{-- Header --}}
        <div class="inv-header">
            <div class="inv-brand">
                <div class="inv-brand-logo">V</div>
                <div>
                    <div class="inv-brand-name">Veloura</div>
                    <div class="inv-brand-sub">Suit Management</div>
                </div>
            </div>
            <div class="inv-meta">
                <div class="inv-number">{{ $laundry->no_invoice_laundry }}</div>
                <div class="inv-type">Invoice Laundry</div>
            </div>
        </div>

        {{-- Status bar --}}
        <div class="inv-status-bar">
            <i class="ti ti-washing-machine" style="color:var(--v-gold)"></i>
            Dibuat pada {{ $laundry->created_at->format('d M Y, H:i') }} WIB
            &nbsp;·&nbsp;
            Petugas: <strong style="color:var(--v-white)">{{ $laundry->petugas->name }}</strong>
            &nbsp;·&nbsp;
            Status:
            @if($laundry->status === 'proses')
                <span class="badge badge-yellow">Proses</span>
            @elseif($laundry->status === 'selesai')
                <span class="badge badge-green">Selesai</span>
            @else
                <span class="badge badge-blue">Diambil</span>
            @endif
        </div>

        {{-- Info grid --}}
        <div class="inv-info-grid">
            {{-- Kiri: Info Laundry --}}
            <div class="inv-info-block">
                <div class="inv-info-label">Detail Laundry</div>
                <div class="inv-info-row">
                    <span class="inv-info-key">Tempat Laundry</span>
                    <span class="inv-info-val">{{ $laundry->nama_laundry ?? '—' }}</span>
                </div>
                <div class="inv-info-row">
                    <span class="inv-info-key">Tanggal Masuk</span>
                    <span class="inv-info-val">{{ $laundry->tanggal_masuk->format('d M Y') }}</span>
                </div>
                <div class="inv-info-row">
                    <span class="inv-info-key">Estimasi Selesai</span>
                    <span class="inv-info-val">{{ $laundry->estimasi_selesai->format('d M Y') }}</span>
                </div>
                @if($laundry->tanggal_selesai)
                <div class="inv-info-row">
                    <span class="inv-info-key">Tgl Selesai Aktual</span>
                    <span class="inv-info-val">{{ $laundry->tanggal_selesai->format('d M Y') }}</span>
                </div>
                @endif
            </div>

            {{-- Kanan: Transaksi terkait (jika ada) --}}
            <div class="inv-info-block">
                <div class="inv-info-label">Transaksi Terkait</div>
                @if($laundry->transaksi)
                    <div class="inv-info-row">
                        <span class="inv-info-key">No. Invoice Sewa</span>
                        <span class="inv-info-val" style="font-family:monospace;color:var(--v-gold)">
                            {{ $laundry->transaksi->no_invoice }}
                        </span>
                    </div>
                    <div class="inv-info-row">
                        <span class="inv-info-key">Customer</span>
                        <span class="inv-info-val">{{ $laundry->transaksi->customer->nama }}</span>
                    </div>
                    <div class="inv-info-row">
                        <span class="inv-info-key">Status Sewa</span>
                        <span class="inv-info-val">{{ $laundry->transaksi->status_label }}</span>
                    </div>
                @else
                    <div style="font-size:13px;color:var(--v-muted)">
                        <i class="ti ti-info-circle"></i>
                        Jas ini tidak sedang terkait dengan transaksi sewa aktif.
                    </div>
                @endif
            </div>
        </div>

        {{-- Detail jas --}}
        <div class="inv-jas-section">
            <div class="inv-section-title">Item Laundry</div>
            <div class="inv-jas-card">
                <div class="inv-jas-info">
                    <div class="inv-jas-name">{{ $laundry->jas->nama }}</div>
                    <div class="inv-jas-meta">
                        {{ $laundry->jas->ukuran }}
                        @if($laundry->jas->warna) · {{ $laundry->jas->warna }} @endif
                        @if($laundry->jas->merk) · {{ $laundry->jas->merk }} @endif
                    </div>
                </div>
                <div class="inv-jas-kode">{{ $laundry->jas->kode }}</div>
            </div>
        </div>

        {{-- Rincian biaya --}}
        <div class="inv-summary">
            <div class="inv-section-title">Rincian Biaya</div>
            <table class="inv-table">
                <thead>
                    <tr>
                        <th>Keterangan</th>
                        <th class="text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Biaya Laundry — {{ $laundry->jas->nama }}</td>
                        <td class="text-right">
                            @if($laundry->biaya > 0)
                                Rp {{ number_format($laundry->biaya, 0, ',', '.') }}
                            @else
                                <span style="color:var(--v-muted)">Belum ditentukan</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Total --}}
        <div class="inv-total-row">
            <span class="inv-total-label">Total Biaya</span>
            <span class="inv-total-value">
                @if($laundry->biaya > 0)
                    Rp {{ number_format($laundry->biaya, 0, ',', '.') }}
                @else
                    —
                @endif
            </span>
        </div>

        {{-- Catatan --}}
        @if($laundry->catatan)
        <div class="inv-note">
            <strong style="color:var(--v-white)">Catatan:</strong> {{ $laundry->catatan }}
        </div>
        @endif

        {{-- Footer --}}
        <div class="inv-footer">
            <span>Veloura Suit Management &copy; {{ date('Y') }}</span>
            <span class="inv-footer-stamp">
                Dicetak: {{ now()->format('d M Y, H:i') }} WIB
            </span>
        </div>

    </div>
</div>

@endsection