@extends('layouts.app')
@section('title','Laporan')
@section('page-title','Laporan')
@section('breadcrumb','Statistik penyewaan & pendapatan')

@section('content')

{{-- ═══════════════════════════════════════════════
     FILTER TOOLBAR
════════════════════════════════════════════════ --}}
<div class="card" style="margin-bottom:16px;padding:14px">
    <form method="GET" action="{{ route('laporan.index') }}" id="form-laporan">
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">

            {{-- Periode Preset --}}
            <div style="display:flex;gap:4px">
                @foreach(['harian','mingguan','bulanan'] as $p)
                <a href="{{ route('laporan.index', ['periode' => $p, 'cabang_id' => $cabangDipilih]) }}"
                   class="btn {{ $periode === $p ? 'btn-gold' : 'btn-outline' }} btn-sm">
                    {{ ucfirst($p) }}
                </a>
                @endforeach
            </div>

            {{-- Custom Tanggal --}}
            <div style="display:flex;gap:6px;align-items:center;margin-left:8px">
                <span style="font-size:12px;color:var(--v-muted)">Custom:</span>
                <input type="date" name="dari" class="form-control" style="width:auto"
                       value="{{ request('dari', $dari->format('Y-m-d')) }}">
                <span style="color:var(--v-muted)">—</span>
                <input type="date" name="sampai" class="form-control" style="width:auto"
                       value="{{ request('sampai', $sampai->format('Y-m-d')) }}">
                <button type="submit" class="btn btn-outline btn-sm">
                    <i class="ti ti-filter"></i> Terapkan
                </button>
            </div>

            {{-- Filter Cabang: Pill/Tab (hanya owner) --}}
            @if(auth()->user()->role === 'owner' && $cabangList->count() > 1)
            <div style="display:flex;gap:4px;align-items:center;flex-wrap:wrap;
                        padding-left:8px;border-left:1px solid var(--v-border);margin-left:4px">
                <i class="ti ti-building-store"
                   style="font-size:13px;color:var(--v-muted);margin-right:2px;flex-shrink:0"></i>

                {{-- Pill: Semua --}}
                <a href="{{ route('laporan.index', [
                        'dari'    => request('dari',    $dari->format('Y-m-d')),
                        'sampai'  => request('sampai',  $sampai->format('Y-m-d')),
                        'periode' => $periode,
                    ]) }}"
                   class="btn btn-sm {{ !$cabangDipilih ? 'btn-gold' : 'btn-outline' }}">
                    Semua
                </a>

                {{-- Pill per cabang --}}
                @foreach($cabangList as $cab)
                <a href="{{ route('laporan.index', [
                        'dari'      => request('dari',   $dari->format('Y-m-d')),
                        'sampai'    => request('sampai', $sampai->format('Y-m-d')),
                        'periode'   => $periode,
                        'cabang_id' => $cab->id,
                    ]) }}"
                   class="btn btn-sm {{ $cabangDipilih == $cab->id ? 'btn-gold' : 'btn-outline' }}"
                   title="{{ $cab->alamat ?? $cab->nama }}">
                    {{ $cab->nama }}
                    @if($cab->kode)
                        <span style="font-size:9px;opacity:.7;margin-left:2px">
                            {{ $cab->kode }}
                        </span>
                    @endif
                </a>
                @endforeach
            </div>
            @endif

            {{-- Export PDF --}}
            <a href="{{ route('laporan.exportPdf', [
                    'dari'      => $dari->format('Y-m-d'),
                    'sampai'    => $sampai->format('Y-m-d'),
                    'cabang_id' => $cabangDipilih,
               ]) }}"
               class="btn btn-gold btn-sm" style="margin-left:auto">
                <i class="ti ti-download"></i> Export PDF
            </a>
        </div>
    </form>
</div>

{{-- ═══════════════════════════════════════════════
     BANNER CABANG AKTIF
════════════════════════════════════════════════ --}}
@if($cabangAktif)
<div style="background:rgba(201,168,76,.08);border:1px solid rgba(201,168,76,.3);
            border-radius:10px;padding:12px 18px;margin-bottom:16px;
            display:flex;align-items:center;gap:12px">
    <div style="width:36px;height:36px;border-radius:8px;background:rgba(201,168,76,.15);
                display:flex;align-items:center;justify-content:center;flex-shrink:0">
        <i class="ti ti-building-store" style="color:var(--v-gold);font-size:18px"></i>
    </div>
    <div style="flex:1">
        <div style="font-size:14px;font-weight:700;color:var(--v-gold)">
            {{ $cabangAktif->nama }}
        </div>
        <div style="font-size:11px;color:var(--v-muted);margin-top:2px">
            Laporan periode {{ $dari->format('d M Y') }} — {{ $sampai->format('d M Y') }}
        </div>
    </div>
    @if(auth()->user()->role === 'owner')
    <a href="{{ route('laporan.index', ['dari' => $dari->format('Y-m-d'), 'sampai' => $sampai->format('Y-m-d')]) }}"
       style="font-size:11px;color:var(--v-muted);text-decoration:none;display:flex;align-items:center;gap:4px;
              padding:5px 10px;border:1px solid var(--v-border);border-radius:6px">
        <i class="ti ti-x" style="font-size:12px"></i> Semua Cabang
    </a>
    @endif
</div>
@endif



{{-- ═══════════════════════════════════════════════
     BARIS 1: PENDAPATAN & LABA
════════════════════════════════════════════════ --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:12px"
     class="stat-grid-3">

    {{-- Total Pendapatan --}}
    <div class="stat-card" style="border-color:rgba(34,197,94,.2)">
        <div class="stat-icon" style="background:rgba(34,197,94,.1);color:#4ADE80">
            <i class="ti ti-trending-up"></i>
        </div>
        <div class="stat-number" style="font-size:17px;color:#4ADE80">
            Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}
        </div>
        <div class="stat-label">Total Pendapatan (Lunas)</div>
        @if($stats['total_denda'] > 0)
        <div style="font-size:10px;color:#4ADE80;margin-top:4px">
            <i class="ti ti-info-circle"></i>
            Termasuk denda Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}
        </div>
        @endif
    </div>

    {{-- Total Pengeluaran Laundry --}}
    <div class="stat-card" style="border-color:rgba(239,68,68,.2)">
        <div class="stat-icon" style="background:rgba(239,68,68,.1);color:#F87171">
            <i class="ti ti-wash-machine"></i>
        </div>
        <div class="stat-number" style="font-size:17px;color:#F87171">
            Rp {{ number_format($stats['total_pengeluaran_laundry'], 0, ',', '.') }}
        </div>
        <div class="stat-label">Pengeluaran Laundry</div>
        <div style="font-size:10px;color:var(--v-muted);margin-top:4px">
            <i class="ti ti-info-circle"></i>
            {{ $laundrySelesai->count() }} item diambil periode ini
        </div>
    </div>

    {{-- Laba Bersih --}}
    <div class="stat-card" style="border-color:rgba(201,168,76,.2)">
        <div class="stat-icon" style="background:rgba(201,168,76,.1);color:var(--v-gold)">
            <i class="ti ti-cash"></i>
        </div>
        <div class="stat-number"
             style="font-size:17px;color:{{ $stats['laba_bersih'] >= 0 ? 'var(--v-gold)' : '#F87171' }}">
            @if($stats['laba_bersih'] < 0)
                <span style="font-size:12px;font-weight:400">Rugi</span>
            @endif
            Rp {{ number_format(abs($stats['laba_bersih']), 0, ',', '.') }}
        </div>
        <div class="stat-label">Laba Bersih</div>
        <div style="font-size:10px;color:var(--v-muted);margin-top:4px">
            Pendapatan − Pengeluaran Laundry
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════
     BARIS 2: STAT TRANSAKSI
════════════════════════════════════════════════ --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px"
     class="stat-grid-4">

    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(201,168,76,.1);color:var(--v-gold)">
            <i class="ti ti-receipt"></i>
        </div>
        <div class="stat-number">{{ $stats['total_transaksi'] }}</div>
        <div class="stat-label">Total Transaksi</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(239,68,68,.1);color:#F87171">
            <i class="ti ti-alert-triangle"></i>
        </div>
        <div class="stat-number" style="font-size:17px">
            Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}
        </div>
        <div class="stat-label">Total Denda</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(59,130,246,.1);color:#60A5FA">
            <i class="ti ti-package-import"></i>
        </div>
        <div class="stat-number">{{ $stats['dikembalikan'] }}</div>
        <div class="stat-label">Dikembalikan</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,.1);color:#FCD34D">
            <i class="ti ti-clock-dollar"></i>
        </div>
        <div class="stat-number" style="font-size:17px">
            Rp {{ number_format($stats['pendapatan_belum_lunas'] ?? 0, 0, ',', '.') }}
        </div>
        <div class="stat-label">Tagihan Belum Lunas</div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════
     TABEL + JAS TERLARIS
════════════════════════════════════════════════ --}}
<div style="display:grid;grid-template-columns:1fr 340px;gap:16px;margin-bottom:16px"
     class="lap-grid">

    {{-- Kolom kiri: Tabel Transaksi + Laundry --}}
    <div style="display:flex;flex-direction:column;gap:14px">

        {{-- ─── Tabel Transaksi Sewa ─── --}}
        <div class="card" style="padding:0">
            <div style="padding:16px 20px;border-bottom:1px solid var(--v-border);
                        display:flex;align-items:center;justify-content:space-between">
                <div>
                    <div class="card-title">Transaksi Sewa</div>
                    <div class="card-sub">
                        {{ $dari->format('d M Y') }} — {{ $sampai->format('d M Y') }}
                        @if($cabangAktif)
                            · <span style="color:var(--v-gold)">{{ $cabangAktif->nama }}</span>
                        @endif
                    </div>
                </div>
                <span style="font-size:12px;color:var(--v-muted)">
                    {{ $transaksi->count() }} transaksi
                </span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Jas</th>
                            @if(!$cabangAktif && $cabangList->count() > 1)
                            <th>Cabang</th>
                            @endif
                            <th>Sewa</th>
                            <th>Denda</th>
                            <th>Total Bayar</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi->take(20) as $t)
                        @php $totalBayar = $t->total_harga + ($t->denda ?? 0); @endphp
                        <tr>
                            <td style="font-family:monospace;font-size:11px;color:var(--v-gold)">
                                {{ $t->no_invoice }}
                            </td>
                            <td style="font-size:12px">{{ $t->customer->nama }}</td>
                            <td style="font-size:12px">
                                {{ $t->jas->nama }}
                                <span style="color:var(--v-muted)">({{ $t->jas->ukuran }})</span>
                            </td>
                            @if(!$cabangAktif && $cabangList->count() > 1)
                            <td style="font-size:11px;color:var(--v-muted)">
                                {{ $t->jas->cabang->nama ?? '—' }}
                            </td>
                            @endif
                            <td style="font-size:12px;color:var(--v-muted)">
                                Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                            </td>
                            <td style="font-size:12px">
                                @if($t->denda > 0)
                                    <span style="color:#F87171;font-weight:500">
                                        +Rp {{ number_format($t->denda, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span style="color:var(--v-muted)">—</span>
                                @endif
                            </td>
                            <td style="font-size:12px;font-weight:600;color:var(--v-gold)">
                                Rp {{ number_format($totalBayar, 0, ',', '.') }}
                            </td>
                            <td>
                                @php
                                    $pc = [
                                        'lunas'      => 'badge-lunas',
                                        'belum_lunas'=> 'badge-belum-lunas',
                                        'dp'         => 'badge-dp',
                                    ];
                                @endphp
                                <span class="badge {{ $pc[$t->status_pembayaran] ?? '' }}"
                                      style="font-size:10px">
                                    {{ ucfirst(str_replace('_', ' ', $t->status_pembayaran)) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $sc = match($t->status) {
                                        'menunggu_ambil' => 'badge-menunggu',
                                        'dipinjam'       => 'badge-dipinjam',
                                        'dikembalikan'   => 'badge-dikembalikan',
                                        default          => 'badge-dibatalkan',
                                    };
                                @endphp
                                <span class="badge {{ $sc }}" style="font-size:10px">
                                    {{ $t->status_label }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ (!$cabangAktif && $cabangList->count() > 1) ? 9 : 8 }}">
                                <div class="empty-state" style="padding:24px">
                                    <div class="empty-title">Tidak ada data transaksi</div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($transaksi->count() > 20)
            <div style="padding:10px 16px;border-top:1px solid var(--v-border);
                        font-size:12px;color:var(--v-muted);text-align:center">
                +{{ $transaksi->count() - 20 }} transaksi lainnya —
                <a href="{{ route('laporan.exportPdf', [
                        'dari'      => $dari->format('Y-m-d'),
                        'sampai'    => $sampai->format('Y-m-d'),
                        'cabang_id' => $cabangDipilih,
                    ]) }}"
                   style="color:var(--v-gold);text-decoration:none">
                    export PDF untuk data lengkap
                </a>
            </div>
            @endif
        </div>

        {{-- ─── Tabel Pengeluaran Laundry ─── --}}
        <div class="card" style="padding:0">
            <div style="padding:16px 20px;border-bottom:1px solid var(--v-border);
                        display:flex;justify-content:space-between;align-items:center">
                <div>
                    <div class="card-title" style="display:flex;align-items:center;gap:8px">
                        <i class="ti ti-wash-machine" style="color:#F87171"></i>
                        Pengeluaran Laundry
                    </div>
                    <div class="card-sub">
                        Jas yang sudah diambil periode ini
                        @if($cabangAktif)
                            · <span style="color:var(--v-gold)">{{ $cabangAktif->nama }}</span>
                        @endif
                    </div>
                </div>
                <div style="font-size:15px;font-weight:700;color:#F87171">
                    − Rp {{ number_format($stats['total_pengeluaran_laundry'], 0, ',', '.') }}
                </div>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Invoice Laundry</th>
                            <th>Jas</th>
                            @if(!$cabangAktif && $cabangList->count() > 1)
                            <th>Cabang</th>
                            @endif
                            <th>Tempat Laundry</th>
                            <th>Tgl Selesai</th>
                            <th>Petugas</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laundrySelesai as $l)
                        <tr>
                            <td style="font-family:monospace;font-size:11px;color:var(--v-gold)">
                                {{ $l->no_invoice_laundry ?? '—' }}
                            </td>
                            <td>
                                <div style="font-size:12px;font-weight:500">{{ $l->jas->nama }}</div>
                                <div style="font-size:10px;color:var(--v-muted)">
                                    {{ $l->jas->ukuran }} · {{ $l->jas->kode }}
                                </div>
                            </td>
                            @if(!$cabangAktif && $cabangList->count() > 1)
                            <td style="font-size:11px;color:var(--v-muted)">
                                {{ $l->jas->cabang->nama ?? '—' }}
                            </td>
                            @endif
                            <td style="font-size:12px;color:var(--v-muted)">
                                {{ $l->nama_laundry ?? '—' }}
                            </td>
                            <td style="font-size:12px">
                                {{ $l->tanggal_selesai?->format('d M Y') ?? '—' }}
                            </td>
                            <td style="font-size:12px">{{ $l->petugas->name }}</td>
                            <td style="font-size:12px;font-weight:600;color:#F87171">
                                @if($l->biaya > 0)
                                    Rp {{ number_format($l->biaya, 0, ',', '.') }}
                                @else
                                    <span style="color:var(--v-muted)">—</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ (!$cabangAktif && $cabangList->count() > 1) ? 7 : 6 }}">
                                <div class="empty-state" style="padding:20px">
                                    <div class="empty-title" style="font-size:12px">
                                        Tidak ada pengeluaran laundry
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>{{-- /kolom kiri --}}

    {{-- ─── Kolom Kanan: Jas Terlaris ─── --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Jas Terlaris</div>
                @if($cabangAktif)
                <div class="card-sub" style="color:var(--v-gold);font-size:10px">
                    {{ $cabangAktif->nama }}
                </div>
                @endif
            </div>
        </div>

        @forelse($jasTerlaris as $j)
        @php $maxSewa = $jasTerlaris->first()->total_sewa ?: 1; @endphp
        <div style="margin-bottom:16px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px">
                <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:500;color:var(--v-white);
                                white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        {{ $j->jas->nama }}
                    </div>
                    <div style="font-size:11px;color:var(--v-muted)">
                        {{ $j->jas->ukuran }}
                        @if(!$cabangAktif && isset($j->jas->cabang))
                            · {{ $j->jas->cabang->nama }}
                        @endif
                    </div>
                </div>
                <span style="font-size:14px;font-weight:700;color:var(--v-gold);
                             margin-left:8px;flex-shrink:0">
                    {{ $j->total_sewa }}×
                </span>
            </div>
            <div class="progress">
                <div class="progress-fill"
                     style="width:{{ round(($j->total_sewa / $maxSewa) * 100) }}%;
                            background:var(--v-gold)">
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state" style="padding:20px">
            <div class="empty-title" style="font-size:12px">Belum ada data</div>
        </div>
        @endforelse
    </div>

</div>{{-- /lap-grid --}}

@endsection

@push('styles')
<style>
/* ── Responsive ─────────────────────────────────── */
@media (max-width: 900px) {
    .lap-grid        { grid-template-columns: 1fr !important; }
    .stat-grid-3     { grid-template-columns: 1fr !important; }
    .stat-grid-4     { grid-template-columns: repeat(2,1fr) !important; }
}
@media (max-width: 480px) {
    .stat-grid-4     { grid-template-columns: 1fr !important; }
}
</style>
@endpush