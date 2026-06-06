<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Laundry {{ $laundry->no_invoice_laundry }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            color: #1a1a1a;
            background: #fff;
            padding: 30px;
        }

        /* ── Header ── */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #C9A84C;
            padding-bottom: 14px;
            margin-bottom: 16px;
        }
        .brand-name {
            font-size: 22px;
            font-weight: 700;
            color: #C9A84C;
            letter-spacing: 1px;
        }
        .brand-sub {
            font-size: 10px;
            color: #888;
            margin-top: 2px;
        }
        .invoice-number {
            text-align: right;
        }
        .invoice-number .no {
            font-size: 16px;
            font-weight: 700;
            color: #C9A84C;
            font-family: monospace;
        }
        .invoice-number .type {
            font-size: 10px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 3px;
        }

        /* ── Status bar ── */
        .status-bar {
            background: #f5f5f5;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 11px;
            color: #555;
            margin-bottom: 16px;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: 600;
        }
        .badge-proses   { background: #fef3c7; color: #92400e; }
        .badge-selesai  { background: #d1fae5; color: #065f46; }
        .badge-diambil  { background: #dbeafe; color: #1e40af; }

        /* ── Info grid ── */
        .info-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .info-grid td {
            width: 50%;
            vertical-align: top;
            padding: 0 8px 0 0;
        }
        .info-grid td:last-child { padding-right: 0; padding-left: 8px; }
        .info-block {
            border: 1px solid #e5e5e5;
            border-radius: 6px;
            padding: 10px 12px;
        }
        .info-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
            font-size: 11px;
        }
        .info-key { color: #666; }
        .info-val { font-weight: 500; color: #1a1a1a; text-align: right; }

        /* ── Jas section ── */
        .section-title {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .jas-card {
            border: 1px solid #e5e5e5;
            border-radius: 6px;
            padding: 10px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        .jas-name { font-size: 13px; font-weight: 600; color: #1a1a1a; }
        .jas-meta { font-size: 10px; color: #888; margin-top: 3px; }
        .jas-kode {
            font-family: monospace;
            font-size: 11px;
            background: #f5f5f5;
            padding: 3px 8px;
            border-radius: 4px;
            color: #555;
        }

        /* ── Biaya table ── */
        .biaya-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }
        .biaya-table th {
            text-align: left;
            padding: 6px 0;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
            border-bottom: 1px solid #e5e5e5;
            font-weight: 600;
        }
        .biaya-table th.right { text-align: right; }
        .biaya-table td {
            padding: 10px 0;
            font-size: 11px;
            color: #1a1a1a;
            border-bottom: 1px solid #f0f0f0;
        }
        .biaya-table td.right { text-align: right; }

        /* ── Total ── */
        .total-row {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 20px;
            padding: 12px 0 0;
            border-top: 2px solid #C9A84C;
            margin-top: 4px;
        }
        .total-label { font-size: 12px; color: #555; font-weight: 600; }
        .total-value { font-size: 18px; font-weight: 700; color: #C9A84C; }

        /* ── Catatan ── */
        .catatan {
            margin-top: 12px;
            padding: 8px 12px;
            border-left: 3px solid #C9A84C;
            background: #fffbeb;
            font-size: 11px;
            color: #555;
            border-radius: 0 4px 4px 0;
        }

        /* ── Footer ── */
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e5e5e5;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #aaa;
        }

        /* dompdf tidak support flexbox di semua versi — fallback table layout */
        table.flex-row { width: 100%; border-collapse: collapse; }
        table.flex-row td { vertical-align: middle; }
    </style>
</head>
<body>

    {{-- Header --}}
    <table class="flex-row" style="margin-bottom:14px;border-bottom:2px solid #C9A84C;padding-bottom:14px">
        <tr>
            <td>
                <div class="brand-name">Veloura</div>
                <div class="brand-sub">Suit Management</div>
            </td>
            <td style="text-align:right">
                <div class="no" style="font-size:16px;font-weight:700;color:#C9A84C;font-family:monospace">
                    {{ $laundry->no_invoice_laundry }}
                </div>
                <div style="font-size:10px;color:#888;text-transform:uppercase;letter-spacing:1px;margin-top:3px">
                    Invoice Laundry
                </div>
            </td>
        </tr>
    </table>

    {{-- Status bar --}}
    <div class="status-bar">
        Dibuat: {{ $laundry->created_at->format('d M Y, H:i') }} WIB
        &nbsp;&nbsp;|&nbsp;&nbsp;
        Petugas: <strong>{{ $laundry->petugas->name }}</strong>
        &nbsp;&nbsp;|&nbsp;&nbsp;
        Status:
        @if($laundry->status === 'proses')
            <span class="badge badge-proses">Proses</span>
        @elseif($laundry->status === 'selesai')
            <span class="badge badge-selesai">Selesai</span>
        @else
            <span class="badge badge-diambil">Diambil</span>
        @endif
    </div>

    {{-- Info grid --}}
    <table class="info-grid">
        <tr>
            <td>
                <div class="info-block">
                    <div class="info-label">Detail Laundry</div>
                    <table style="width:100%;font-size:11px">
                        <tr>
                            <td style="color:#666;padding:2px 0">Tempat Laundry</td>
                            <td style="text-align:right;font-weight:500">{{ $laundry->nama_laundry ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td style="color:#666;padding:2px 0">Tanggal Masuk</td>
                            <td style="text-align:right;font-weight:500">{{ $laundry->tanggal_masuk->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <td style="color:#666;padding:2px 0">Estimasi Selesai</td>
                            <td style="text-align:right;font-weight:500">{{ $laundry->estimasi_selesai->format('d M Y') }}</td>
                        </tr>
                        @if($laundry->tanggal_selesai)
                        <tr>
                            <td style="color:#666;padding:2px 0">Selesai Aktual</td>
                            <td style="text-align:right;font-weight:500">{{ $laundry->tanggal_selesai->format('d M Y') }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </td>
            <td>
                <div class="info-block">
                    <div class="info-label">Transaksi Terkait</div>
                    @if($laundry->transaksi)
                    <table style="width:100%;font-size:11px">
                        <tr>
                            <td style="color:#666;padding:2px 0">No. Invoice Sewa</td>
                            <td style="text-align:right;font-weight:500;color:#C9A84C;font-family:monospace">
                                {{ $laundry->transaksi->no_invoice }}
                            </td>
                        </tr>
                        <tr>
                            <td style="color:#666;padding:2px 0">Customer</td>
                            <td style="text-align:right;font-weight:500">{{ $laundry->transaksi->customer->nama }}</td>
                        </tr>
                    </table>
                    @else
                    <div style="font-size:11px;color:#aaa">Tidak ada transaksi terkait</div>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    {{-- Detail Jas --}}
    <div class="section-title">Item Laundry</div>
    <div class="jas-card">
        <div>
            <div class="jas-name">{{ $laundry->jas->nama }}</div>
            <div class="jas-meta">
                {{ $laundry->jas->ukuran }}
                @if($laundry->jas->warna) · {{ $laundry->jas->warna }} @endif
                @if($laundry->jas->merk) · {{ $laundry->jas->merk }} @endif
            </div>
        </div>
        <div class="jas-kode">{{ $laundry->jas->kode }}</div>
    </div>

    {{-- Rincian Biaya --}}
    <div class="section-title">Rincian Biaya</div>
    <table class="biaya-table">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th class="right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Biaya Laundry — {{ $laundry->jas->nama }}</td>
                <td class="right">
                    @if($laundry->biaya > 0)
                        Rp {{ number_format($laundry->biaya, 0, ',', '.') }}
                    @else
                        <span style="color:#aaa">Belum ditentukan</span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    {{-- Total --}}
    <table style="width:100%;margin-top:4px;border-top:2px solid #C9A84C;padding-top:10px">
        <tr>
            <td style="text-align:right;padding-top:10px">
                <span style="font-size:12px;color:#555;font-weight:600;margin-right:20px">Total Biaya</span>
                <span style="font-size:18px;font-weight:700;color:#C9A84C">
                    @if($laundry->biaya > 0)
                        Rp {{ number_format($laundry->biaya, 0, ',', '.') }}
                    @else
                        —
                    @endif
                </span>
            </td>
        </tr>
    </table>

    {{-- Catatan --}}
    @if($laundry->catatan)
    <div class="catatan">
        <strong>Catatan:</strong> {{ $laundry->catatan }}
    </div>
    @endif

    {{-- Footer --}}
    <table style="width:100%;margin-top:20px;padding-top:10px;border-top:1px solid #e5e5e5;font-size:10px;color:#aaa">
        <tr>
            <td>Veloura Suit Management &copy; {{ date('Y') }}</td>
            <td style="text-align:right">Dicetak: {{ now()->format('d M Y, H:i') }} WIB</td>
        </tr>
    </table>

</body>
</html>