<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Veloura Suit</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1A1A1A; background: #fff; }
        .header { background: #1A1A1A; color: #C9A84C; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; }
        .header-brand { font-size: 18px; font-weight: 700; letter-spacing: 1px; }
        .header-sub { font-size: 10px; color: #9A9890; margin-top: 2px; }
        .header-right { text-align: right; font-size: 10px; }
        .header-cabang { font-size: 12px; font-weight: 700; color: #C9A84C; margin-bottom: 3px; }
        .header-periode { color: #9A9890; }
        .header-cetak { color: #9A9890; margin-top: 2px; }
        .cabang-banner { background: #F5F0E0; border-left: 3px solid #C9A84C; padding: 8px 14px; margin: 16px 24px 0; border-radius: 0 4px 4px 0; display: flex; align-items: center; gap: 8px; }
        .cabang-banner-label { font-size: 9px; color: #888; text-transform: uppercase; letter-spacing: .05em; }
        .cabang-banner-nama { font-size: 13px; font-weight: 700; color: #1A1A1A; }
        .content { padding: 16px 24px; }
        .section-title { font-size: 13px; font-weight: 700; color: #1A1A1A; margin-bottom: 12px; padding-bottom: 6px; border-bottom: 2px solid #C9A84C; }
        .stats-table { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin-bottom: 0; table-layout: fixed; }
        .stat-cell { background: #F7F7F7; border-radius: 8px; padding: 14px 16px; border: 1px solid #E8E8E8; border-top: 3px solid #C9A84C; vertical-align: top; width: 25%; }
        .stat-cell.hijau-border { border-top-color: #16A34A; }
        .stat-cell.merah-border { border-top-color: #DC2626; }
        .stat-icon { font-size: 9px; text-transform: uppercase; letter-spacing: .06em; color: #999; margin-bottom: 8px; font-weight: 600; }
        .stat-num { font-size: 15px; font-weight: 700; color: #C9A84C; line-height: 1.2; }
        .stat-num.merah { color: #DC2626; }
        .stat-num.hijau { color: #16A34A; }
        .stat-lbl { font-size: 9px; color: #888; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th { background: #1A1A1A; color: #C9A84C; padding: 7px 10px; text-align: left; font-size: 9px; text-transform: uppercase; letter-spacing: .04em; }
        td { padding: 7px 10px; border-bottom: 1px solid #EBEBEB; vertical-align: middle; }
        tr:nth-child(even) td { background: #FAFAFA; }
        .badge { display: inline-block; padding: 2px 7px; border-radius: 10px; font-size: 9px; font-weight: 600; }
        .badge-ok      { background: #DCFCE7; color: #166534; }
        .badge-pending { background: #FEF9C3; color: #854D0E; }
        .badge-late    { background: #FEE2E2; color: #991B1B; }
        .section-gap { margin-top: 24px; }
        .footer { margin-top: 20px; padding-top: 10px; border-top: 1px solid #EBEBEB; font-size: 9px; color: #999; display: flex; justify-content: space-between; }
        .laundry-total { text-align: right; font-size: 11px; font-weight: 700; color: #DC2626; margin-top: 6px; }
        .laba-box { margin-top: 16px; background: #1A1A1A; color: #C9A84C; border-radius: 6px; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center; }
        .laba-box-label { font-size: 10px; color: #9A9890; }
        .laba-box-num { font-size: 18px; font-weight: 700; }
        .laba-box-num.rugi { color: #F87171; }
    </style>
</head>
<body>

    {{-- ═══ HEADER ═══ --}}
    <div class="header">
        <div>
            <div class="header-brand">VELOURA SUIT</div>
            <div class="header-sub">Rental Management System — Laporan Penyewaan</div>
        </div>
        <div class="header-right">
            @if($cabangAktif)
                <div class="header-cabang">{{ $cabangAktif->nama }}</div>
            @else
                <div class="header-cabang">Semua Cabang</div>
            @endif
            <div class="header-periode">{{ $dari->format('d M Y') }} — {{ $sampai->format('d M Y') }}</div>
            <div class="header-cetak">Dicetak: {{ now()->format('d M Y, H:i') }}</div>
        </div>
    </div>

    {{-- ═══ BANNER CABANG (hanya jika filter satu cabang) ═══ --}}
    @if($cabangAktif)
    <div class="cabang-banner">
        <div>
            <div class="cabang-banner-label">Laporan Cabang</div>
            <div class="cabang-banner-nama">{{ $cabangAktif->nama }}</div>
        </div>
        @if($cabangAktif->alamat)
        <div style="font-size:10px;color:#666;margin-left:16px">
            {{ $cabangAktif->alamat }}
        </div>
        @endif
    </div>
    @endif

    <div class="content">

        {{-- ═══ RINGKASAN ═══ --}}
        <div class="section-title">Ringkasan Laporan</div>

        {{-- Baris 1: 4 stat card --}}
        <table class="stats-table" style="margin-bottom:10px">
            <tr>
                {{-- Total Transaksi --}}
                <td class="stat-cell gold-border">
                    <div class="stat-icon">Total Transaksi</div>
                    <div class="stat-num">{{ $stats['total_transaksi'] }}</div>
                    <div class="stat-lbl">transaksi dalam periode ini</div>
                </td>
                {{-- Pendapatan --}}
                <td class="stat-cell hijau-border">
                    <div class="stat-icon">Pendapatan</div>
                    <div class="stat-num hijau">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</div>
                    <div class="stat-lbl">sudah lunas</div>
                </td>
                {{-- Denda --}}
                <td class="stat-cell" style="border-top-color:#F59E0B">
                    <div class="stat-icon">Total Denda</div>
                    <div class="stat-num" style="color:#D97706">Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}</div>
                    <div class="stat-lbl">dari keterlambatan</div>
                </td>
                {{-- Laundry --}}
                <td class="stat-cell merah-border">
                    <div class="stat-icon">Pengeluaran Laundry</div>
                    <div class="stat-num merah">Rp {{ number_format($stats['total_pengeluaran_laundry'], 0, ',', '.') }}</div>
                    <div class="stat-lbl">{{ $laundrySelesai->count() }} item diambil</div>
                </td>
            </tr>
        </table>

        {{-- Kotak laba bersih --}}
        <div class="laba-box">
            <div>
                <div class="laba-box-label">Laba Bersih (Pendapatan − Laundry)</div>
                @if($cabangAktif)
                <div style="font-size:9px;color:#9A9890;margin-top:2px">{{ $cabangAktif->nama }}</div>
                @endif
            </div>
            <div class="laba-box-num {{ $stats['laba_bersih'] < 0 ? 'rugi' : '' }}">
                @if($stats['laba_bersih'] < 0)
                    <span style="font-size:11px;font-weight:400">Rugi</span>
                    − Rp {{ number_format(abs($stats['laba_bersih']), 0, ',', '.') }}
                @else
                    Rp {{ number_format($stats['laba_bersih'], 0, ',', '.') }}
                @endif
            </div>
        </div>

        {{-- ═══ TABEL TRANSAKSI ═══ --}}
        <div class="section-title section-gap">Detail Transaksi Sewa</div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Invoice</th>
                    <th>Customer</th>
                    <th>Jas</th>
                    @if(!$cabangAktif)
                    <th>Cabang</th>
                    @endif
                    <th>Tgl Sewa</th>
                    <th>Tgl Kembali</th>
                    <th>Durasi</th>
                    <th>Total</th>
                    <th>Denda</th>
                    <th>Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="font-weight:600;font-size:9px">{{ $t->no_invoice }}</td>
                    <td>{{ $t->customer->nama }}</td>
                    <td>{{ $t->jas->nama }} ({{ $t->jas->ukuran }})</td>
                    @if(!$cabangAktif)
                    <td style="color:#666">{{ $t->jas->branch->nama ?? '—' }}</td>
                    @endif
                    <td>{{ $t->tanggal_sewa->format('d/m/Y') }}</td>
                    <td>{{ $t->tanggal_kembali->format('d/m/Y') }}</td>
                    <td>{{ $t->durasi_hari }}h</td>
                    <td style="font-weight:600">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                    <td style="color:#DC2626">
                        {{ $t->denda > 0 ? '+Rp ' . number_format($t->denda, 0, ',', '.') : '—' }}
                    </td>
                    <td>
                        @php $pc = ['lunas'=>'badge-ok','belum_lunas'=>'badge-late','dp'=>'badge-pending']; @endphp
                        <span class="badge {{ $pc[$t->status_pembayaran] ?? 'badge-pending' }}">
                            {{ ucfirst(str_replace('_',' ',$t->status_pembayaran)) }}
                        </span>
                    </td>
                    <td>
                        @php $sc = match($t->status){ 'dikembalikan'=>'badge-ok','dibatalkan'=>'badge-late',default=>'badge-pending' }; @endphp
                        <span class="badge {{ $sc }}">{{ $t->status_label }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $cabangAktif ? 11 : 12 }}" style="text-align:center;color:#999;padding:16px">
                        Tidak ada data transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- ═══ TABEL LAUNDRY ═══ --}}
        @if($laundrySelesai->count() > 0)
        <div class="section-title section-gap">Pengeluaran Laundry</div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Invoice Laundry</th>
                    <th>Jas</th>
                    @if(!$cabangAktif)
                    <th>Cabang</th>
                    @endif
                    <th>Tempat Laundry</th>
                    <th>Tgl Masuk</th>
                    <th>Tgl Selesai</th>
                    <th>Petugas</th>
                    <th style="text-align:right">Biaya</th>
                </tr>
            </thead>
            <tbody>
                @foreach($laundrySelesai as $i => $l)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="font-size:9px;font-weight:600">{{ $l->no_invoice_laundry ?? '—' }}</td>
                    <td>
                        {{ $l->jas->nama }}
                        <span style="color:#888">({{ $l->jas->ukuran }})</span>
                    </td>
                    @if(!$cabangAktif)
                    <td style="color:#666">{{ $l->jas->branch->nama ?? '—' }}</td>
                    @endif
                    <td>{{ $l->nama_laundry ?? '—' }}</td>
                    <td>{{ $l->tanggal_masuk?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $l->tanggal_selesai?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $l->petugas->name }}</td>
                    <td style="text-align:right;font-weight:600;color:#DC2626">
                        {{ $l->biaya > 0 ? 'Rp ' . number_format($l->biaya, 0, ',', '.') : '—' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="laundry-total">
            Total Pengeluaran Laundry:
            Rp {{ number_format($laundrySelesai->sum('biaya'), 0, ',', '.') }}
        </div>
        @endif

        {{-- ═══ FOOTER ═══ --}}
        <div class="footer">
            <span>
                Laporan otomatis dibuat oleh sistem Veloura Suit
                @if($cabangAktif) · {{ $cabangAktif->nama }} @endif
            </span>
            <span>{{ $transaksi->count() }} transaksi · {{ now()->format('d M Y, H:i') }}</span>
        </div>

    </div>
</body>
</html>