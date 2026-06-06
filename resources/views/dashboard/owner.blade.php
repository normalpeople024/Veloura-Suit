@extends('layouts.app')

@section('title', 'Dashboard Owner')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Selamat datang, ' . auth()->user()->name)

@push('styles')
<style>
.sa-banner {
    background: linear-gradient(135deg, rgba(201,168,76,.07) 0%, rgba(201,168,76,.02) 100%);
    border: 1px solid rgba(201,168,76,.2);
    border-radius: 12px; padding: 16px 20px; margin-bottom: 20px;
    display: flex; align-items: center; gap: 16px; position: relative; overflow: hidden;
}
.sa-banner::after {
    content: ''; position: absolute; right: -20px; top: -20px;
    width: 120px; height: 120px; border-radius: 50%;
    background: radial-gradient(circle, rgba(201,168,76,.06) 0%, transparent 70%);
    pointer-events: none;
}
.sa-banner-icon {
    width: 44px; height: 44px; background: var(--v-gold-dim);
    border: 1px solid rgba(201,168,76,.3); border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; color: var(--v-gold); flex-shrink: 0;
}
.sa-rev {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 12px; margin-bottom: 16px;
}
.sa-rev-card {
    background: var(--v-dark); border: 1px solid var(--v-border);
    border-radius: 12px; padding: 16px 18px; transition: border-color .2s;
}
.sa-rev-card:hover { border-color: rgba(201,168,76,.25); }
.sa-rev-label {
    font-size: 10px; font-weight: 600; text-transform: uppercase;
    letter-spacing: .06em; color: var(--v-muted); margin-bottom: 8px;
}
.sa-rev-amount { font-size: 20px; font-weight: 700; line-height: 1.1; }
.sa-rev-sub { font-size: 11px; color: var(--v-muted); margin-top: 5px; }
.sa-stats {
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 12px; margin-bottom: 16px;
}
.sa-stat {
    background: var(--v-dark); border: 1px solid var(--v-border);
    border-radius: 12px; padding: 16px; transition: border-color .2s;
}
.sa-stat:hover { border-color: rgba(201,168,76,.25); }
.sa-stat-ico {
    width: 34px; height: 34px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; margin-bottom: 10px;
}
.sa-stat-num { font-size: 24px; font-weight: 700; color: var(--v-white); line-height: 1; }
.sa-stat-lbl { font-size: 11px; color: var(--v-muted); margin-top: 4px; }
.sa-stat-sub { font-size: 11px; margin-top: 6px; display: flex; align-items: center; gap: 3px; }
.sa-inv {
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 10px; margin-bottom: 20px;
}
.sa-inv-card {
    background: var(--v-dark); border: 1px solid var(--v-border);
    border-radius: 10px; padding: 12px 14px; text-align: center;
}
.sa-inv-num { font-size: 20px; font-weight: 700; }
.sa-inv-lbl { font-size: 10px; color: var(--v-muted); margin-top: 3px; }
.sa-inv-bar { height: 3px; border-radius: 2px; margin-top: 8px; background: var(--v-border); overflow: hidden; }
.sa-inv-fill { height: 100%; border-radius: 2px; transition: width .4s; }
.sa-alert {
    background: rgba(239,68,68,.05); border: 1px solid rgba(239,68,68,.2);
    border-left: 3px solid var(--v-red); border-radius: 10px;
    padding: 14px 16px; margin-bottom: 20px;
}
.sa-alert-head {
    display: flex; align-items: center; gap: 8px;
    font-size: 13px; font-weight: 600; color: #F87171; margin-bottom: 10px;
}
.sa-late th {
    text-align: left; padding: 6px 10px;
    font-size: 10px; font-weight: 600; text-transform: uppercase;
    letter-spacing: .06em; color: var(--v-muted); border-bottom: 1px solid var(--v-border);
}
.sa-late td { padding: 8px 10px; border-bottom: 1px solid rgba(46,46,46,.4); font-size: 12px; }
.sa-late tr:last-child td { border-bottom: none; }
.pill-late {
    display: inline-flex; align-items: center; gap: 3px;
    background: rgba(239,68,68,.12); color: #F87171;
    border-radius: 99px; padding: 2px 8px; font-size: 10px; font-weight: 600;
}
.btn-wa {
    display: inline-flex; align-items: center; gap: 4px;
    background: rgba(34,197,94,.08); color: #4ADE80;
    border: 1px solid rgba(34,197,94,.2); border-radius: 6px;
    padding: 3px 9px; font-size: 11px; text-decoration: none; transition: background .15s;
}
.btn-wa:hover { background: rgba(34,197,94,.15); }
.sa-grid { display: grid; grid-template-columns: 1fr 300px; gap: 16px; margin-bottom: 16px; }
.sa-user {
    display: flex; align-items: center; gap: 10px;
    padding: 8px; border-radius: 8px; transition: background .15s; margin-bottom: 3px;
}
.sa-user:hover { background: rgba(255,255,255,.03); }
.sa-user-av {
    width: 30px; height: 30px; border-radius: 50%; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 600;
}
.sa-pills { display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap; }
.sa-pill {
    display: flex; align-items: center; gap: 7px;
    background: var(--v-dark); border: 1px solid var(--v-border);
    border-radius: 99px; padding: 5px 12px 5px 8px; font-size: 12px;
}
.sa-pill-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.badge-cabang {
    display: inline-flex; align-items: center; gap: 4px;
    background: rgba(201,168,76,.08);
    border: 1px solid rgba(201,168,76,.2);
    border-radius: 6px; padding: 2px 8px;
    font-size: 10px; font-weight: 600; color: var(--v-gold);
}
/* Tabel Jas per Cabang */
.jas-cabang-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 10px; margin-bottom: 6px;
}
.jas-cabang-card {
    background: var(--v-dark); border: 1px solid var(--v-border);
    border-radius: 10px; padding: 14px 16px; transition: border-color .2s;
}
.jas-cabang-card:hover { border-color: rgba(201,168,76,.25); }
.jas-cabang-name {
    font-size: 12px; font-weight: 600; color: var(--v-white);
    margin-bottom: 10px; display: flex; align-items: center; gap: 6px;
}
.jas-cabang-row {
    display: flex; justify-content: space-between; align-items: center;
    font-size: 11px; margin-bottom: 5px;
}
.jas-cabang-row:last-child { margin-bottom: 0; }
.jas-cabang-bar-wrap {
    height: 2px; background: var(--v-border); border-radius: 2px;
    margin-top: 8px; overflow: hidden;
}
.jas-cabang-bar-fill { height: 100%; border-radius: 2px; background: var(--v-gold); }
@media(max-width:900px){
    .sa-rev   { grid-template-columns: 1fr; }
    .sa-stats { grid-template-columns: repeat(2,1fr); }
    .sa-inv   { grid-template-columns: repeat(2,1fr); }
    .sa-grid  { grid-template-columns: 1fr; }
    .jas-cabang-grid { grid-template-columns: 1fr 1fr; }
}
</style>
@endpush

@section('content')

{{-- Banner --}}
<div class="sa-banner">
    <div class="sa-banner-icon"><i class="ti ti-crown"></i></div>
    <div>
        <div style="font-size:14px;font-weight:600;color:var(--v-white)">
            Owner — Pantauan Global Sistem
        </div>
        <div style="font-size:12px;color:var(--v-muted);margin-top:2px">
            {{ now()->translatedFormat('l, d F Y') }} — Hanya tampilan, tidak ada aksi CRUD
        </div>
    </div>
    <div style="margin-left:auto;display:flex;gap:8px">
        <a href="{{ route('user.index') }}" class="btn btn-outline btn-sm">
            <i class="ti ti-user-cog"></i> Kelola User
        </a>
        <a href="{{ route('laporan.index') }}" class="btn btn-gold btn-sm">
            <i class="ti ti-chart-bar"></i> Laporan
        </a>
    </div>
</div>

{{-- 3 Kartu Pendapatan --}}
<div class="sa-rev">
    <div class="sa-rev-card" style="border-color:rgba(201,168,76,.2)">
        <div class="sa-rev-label">Pendapatan Hari Ini</div>
        <div class="sa-rev-amount" style="color:var(--v-gold)">
            Rp {{ number_format($stats['pendapatan_hari_ini'], 0, ',', '.') }}
        </div>
        <div class="sa-rev-sub">{{ $stats['transaksi_hari_ini'] }} transaksi</div>
    </div>
    <div class="sa-rev-card" style="border-color:rgba(34,197,94,.2)">
        <div class="sa-rev-label">Pendapatan Bulan Ini</div>
        <div class="sa-rev-amount" style="color:var(--v-green)">
            Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
        </div>
        <div class="sa-rev-sub">{{ now()->translatedFormat('F Y') }}</div>
    </div>
    <div class="sa-rev-card" style="border-color:rgba(59,130,246,.2)">
        <div class="sa-rev-label">Pendapatan Tahun Ini</div>
        <div class="sa-rev-amount" style="color:var(--v-blue)">
            Rp {{ number_format($pendapatanTahunIni, 0, ',', '.') }}
        </div>
        <div class="sa-rev-sub">{{ now()->year }}</div>
    </div>
</div>

{{-- Stat 4 Kolom --}}
<div class="sa-stats">
    <div class="sa-stat">
        <div class="sa-stat-ico" style="background:rgba(59,130,246,.1);color:var(--v-blue)">
            <i class="ti ti-clock"></i>
        </div>
        <div class="sa-stat-num" style="color:var(--v-blue)">{{ $stats['jas_dipinjam'] }}</div>
        <div class="sa-stat-lbl">Sedang Dipinjam</div>
        @if($jasTelatKembali->count() > 0)
        <div class="sa-stat-sub" style="color:var(--v-red)">
            <i class="ti ti-alert-circle"></i>{{ $jasTelatKembali->count() }} telat kembali
        </div>
        @endif
    </div>
    <div class="sa-stat">
        <div class="sa-stat-ico" style="background:var(--v-gold-dim);color:var(--v-gold)">
            <i class="ti ti-clock-hour-4"></i>
        </div>
        <div class="sa-stat-num" style="color:var(--v-gold)">{{ $menungguAmbil }}</div>
        <div class="sa-stat-lbl">Menunggu Diambil</div>
        <div class="sa-stat-sub" style="color:var(--v-muted)">Perlu konfirmasi CS</div>
    </div>
    <div class="sa-stat">
        <div class="sa-stat-ico" style="background:rgba(34,197,94,.1);color:var(--v-green)">
            <i class="ti ti-users"></i>
        </div>
        <div class="sa-stat-num" style="color:var(--v-green)">{{ $stats['total_customer'] }}</div>
        <div class="sa-stat-lbl">Total Customer</div>
    </div>
    <div class="sa-stat" style="border-color:rgba(201,168,76,.2)">
        <div class="sa-stat-ico" style="background:var(--v-gold-dim);color:var(--v-gold)">
            <i class="ti ti-receipt"></i>
        </div>
        <div class="sa-stat-num" style="color:var(--v-gold);font-size:18px">
            {{ $stats['total_transaksi'] }}
        </div>
        <div class="sa-stat-lbl">Total Transaksi</div>
        <div class="sa-stat-sub" style="color:var(--v-muted)">
            <i class="ti ti-plus"></i>{{ $stats['transaksi_hari_ini'] }} hari ini
        </div>
    </div>
</div>

{{-- Inventaris Jas (ringkasan global) --}}
<div class="sa-inv">
    <div class="sa-inv-card">
        <div class="sa-inv-num" style="color:var(--v-white)">{{ $stats['total_jas'] }}</div>
        <div class="sa-inv-lbl">Total Jas</div>
        <div class="sa-inv-bar">
            <div class="sa-inv-fill" style="width:100%;background:var(--v-border)"></div>
        </div>
    </div>
    <div class="sa-inv-card">
        <div class="sa-inv-num" style="color:var(--v-green)">{{ $stats['jas_tersedia'] }}</div>
        <div class="sa-inv-lbl">Tersedia</div>
        <div class="sa-inv-bar">
            <div class="sa-inv-fill" style="width:{{ $stats['total_jas'] > 0 ? ($stats['jas_tersedia']/$stats['total_jas'])*100 : 0 }}%;background:var(--v-green)"></div>
        </div>
    </div>
    <div class="sa-inv-card">
        <div class="sa-inv-num" style="color:var(--v-blue)">{{ $stats['jas_dipinjam'] }}</div>
        <div class="sa-inv-lbl">Dipinjam</div>
        <div class="sa-inv-bar">
            <div class="sa-inv-fill" style="width:{{ $stats['total_jas'] > 0 ? ($stats['jas_dipinjam']/$stats['total_jas'])*100 : 0 }}%;background:var(--v-blue)"></div>
        </div>
    </div>
    <div class="sa-inv-card">
        <div class="sa-inv-num" style="color:var(--v-amber)">{{ $stats['jas_laundry'] }}</div>
        <div class="sa-inv-lbl">Laundry</div>
        <div class="sa-inv-bar">
            <div class="sa-inv-fill" style="width:{{ $stats['total_jas'] > 0 ? ($stats['jas_laundry']/$stats['total_jas'])*100 : 0 }}%;background:var(--v-amber)"></div>
        </div>
    </div>
</div>

{{-- Rekap Jas per Cabang --}}
<div class="card" style="margin-bottom:16px">
    <div class="card-header">
        <div>
            <div class="card-title">Inventaris Jas per Cabang</div>
            <div class="card-sub">Distribusi stok jas di setiap cabang</div>
        </div>
        <a href="{{ route('jas.index') }}" style="font-size:11px;color:var(--v-gold);text-decoration:none">
            Kelola Jas →
        </a>
    </div>
    @if($jasPerCabang->count() > 0)
    <div class="jas-cabang-grid">
        @foreach($jasPerCabang as $cabang)
        @php
            $pct = $cabang->jas_count > 0 ? ($cabang->jas_tersedia_count / $cabang->jas_count) * 100 : 0;
        @endphp
        <div class="jas-cabang-card">
            <div class="jas-cabang-name">
                <i class="ti ti-building" style="color:var(--v-gold);font-size:13px"></i>
                {{ $cabang->nama }}
            </div>
            <div class="jas-cabang-row">
                <span style="color:var(--v-muted)">Total</span>
                <span style="font-weight:600;color:var(--v-white)">{{ $cabang->jas_count }}</span>
            </div>
            <div class="jas-cabang-row">
                <span style="color:var(--v-muted)">Tersedia</span>
                <span style="font-weight:600;color:var(--v-green)">{{ $cabang->jas_tersedia_count }}</span>
            </div>
            <div class="jas-cabang-row">
                <span style="color:var(--v-muted)">Dipinjam</span>
                <span style="font-weight:600;color:var(--v-blue)">{{ $cabang->jas_dipinjam_count }}</span>
            </div>
            <div class="jas-cabang-row">
                <span style="color:var(--v-muted)">Laundry</span>
                <span style="font-weight:600;color:var(--v-amber)">{{ $cabang->jas_laundry_count }}</span>
            </div>
            <div class="jas-cabang-bar-wrap">
                <div class="jas-cabang-bar-fill" style="width:{{ $pct }}%"></div>
            </div>
            <div style="font-size:10px;color:var(--v-muted);margin-top:4px;text-align:right">
                {{ number_format($pct, 0) }}% tersedia
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <div class="empty-icon"><i class="ti ti-building-off"></i></div>
        <div class="empty-title">Belum ada data cabang</div>
    </div>
    @endif
</div>

{{-- Tabel Daftar Jas --}}
<div class="card" style="margin-bottom:16px">
    <div class="card-header">
        <div>
            <div class="card-title">Daftar Semua Jas</div>
            <div class="card-sub">{{ $jasList->count() }} jas terdaftar di seluruh cabang</div>
        </div>
        <a href="{{ route('jas.index') }}" style="font-size:11px;color:var(--v-gold);text-decoration:none">
            Lihat semua →
        </a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Ukuran</th>
                    <th>Warna</th>
                    <th>Merk</th>
                    <th>Cabang</th>
                    <th>Harga Sewa</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jasList as $jas)
                <tr>
                    <td style="font-family:monospace;font-size:12px;color:var(--v-gold)">
                        {{ $jas->kode }}
                    </td>
                    <td style="font-size:12px;font-weight:500;color:var(--v-white)">
                        {{ $jas->nama }}
                    </td>
                    <td style="font-size:12px;color:var(--v-muted)">{{ $jas->ukuran }}</td>
                    <td style="font-size:12px;color:var(--v-muted)">{{ $jas->warna }}</td>
                    <td style="font-size:12px;color:var(--v-muted)">{{ $jas->merk ?? '—' }}</td>
                    <td>
                        @if($jas->branch)
                            <span class="badge-cabang">
                                <i class="ti ti-building" style="font-size:10px"></i>
                                {{ $jas->branch->nama }}
                            </span>
                        @else
                            <span style="color:var(--v-muted)">—</span>
                        @endif
                    </td>
                    <td style="font-size:12px;font-weight:600;color:var(--v-gold)">
                        Rp {{ number_format($jas->harga_sewa, 0, ',', '.') }}
                    </td>
                    <td>{!! $jas->status_badge !!}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="ti ti-hanger-off"></i></div>
                            <div class="empty-title">Belum ada data jas</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pills ringkasan --}}
@php $totalOwner = $totalUser - $totalAdmin - $totalCS; @endphp
<div class="sa-pills">
    <div class="sa-pill">
        <div class="sa-pill-dot" style="background:var(--v-gold)"></div>
        <span style="color:var(--v-muted)">Owner:</span>
        <span style="font-weight:600">{{ $totalOwner }}</span>
    </div>
    <div class="sa-pill">
        <div class="sa-pill-dot" style="background:var(--v-blue)"></div>
        <span style="color:var(--v-muted)">Admin:</span>
        <span style="font-weight:600">{{ $totalAdmin }}</span>
    </div>
    <div class="sa-pill">
        <div class="sa-pill-dot" style="background:var(--v-green)"></div>
        <span style="color:var(--v-muted)">CS:</span>
        <span style="font-weight:600">{{ $totalCS }}</span>
    </div>
    <div class="sa-pill" style="margin-left:auto">
        <div class="sa-pill-dot" style="background:var(--v-red)"></div>
        <span style="color:var(--v-muted)">Telat Kembali:</span>
        <span style="font-weight:600;color:var(--v-red)">{{ $jasTelatKembali->count() }}</span>
    </div>
    <div class="sa-pill">
        <div class="sa-pill-dot" style="background:var(--v-gold)"></div>
        <span style="color:var(--v-muted)">Menunggu Ambil:</span>
        <span style="font-weight:600">{{ $menungguAmbil }}</span>
    </div>
</div>

{{-- Alert Telat Kembali --}}
@if($jasTelatKembali->count() > 0)
<div class="sa-alert">
    <div class="sa-alert-head">
        <i class="ti ti-alert-triangle"></i>
        {{ $jasTelatKembali->count() }} Jas Telat Dikembalikan
        <span style="margin-left:auto;font-size:11px;font-weight:400;color:var(--v-muted)">Segera hubungi customer</span>
    </div>
    <div class="table-wrap">
        <table class="sa-late" style="width:100%;border-collapse:collapse">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Cabang</th>
                    <th>Jas</th>
                    <th>Seharusnya Kembali</th>
                    <th>Keterlambatan</th>
                    <th>Kontak</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jasTelatKembali as $t)
                <tr>
                    <td style="font-weight:500;color:var(--v-white)">{{ $t->customer->nama }}</td>
                    <td>
                        @if($t->branch)
                            <span class="badge-cabang">
                                <i class="ti ti-building" style="font-size:10px"></i>
                                {{ $t->branch->nama }}
                            </span>
                        @else
                            <span style="color:var(--v-muted)">—</span>
                        @endif
                    </td>
                    <td style="color:var(--v-muted)">{{ $t->jas->nama }} · {{ $t->jas->ukuran }}</td>
                    <td style="color:#F87171">{{ $t->tanggal_kembali->format('d M Y') }}</td>
                    <td>
                        <span class="pill-late">
                            <i class="ti ti-clock"></i>
                            {{ $t->tanggal_kembali->diffInDays(today()) }} hari
                        </span>
                    </td>
                    <td>
                        @php
                            $noHp = preg_replace('/[^0-9]/', '', $t->customer->no_hp);
                            if (str_starts_with($noHp, '0')) $noHp = '62' . substr($noHp, 1);
                        @endphp
                        <a href="https://wa.me/{{ $noHp }}" target="_blank" class="btn-wa">
                            <i class="ti ti-brand-whatsapp"></i> WA
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Chart + Daftar User --}}
<div class="sa-grid">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Grafik Penyewaan 7 Hari</div>
                <div class="card-sub">Sewa vs pengembalian harian</div>
            </div>
            <div style="display:flex;gap:12px;font-size:11px;color:var(--v-muted)">
                <span style="display:flex;align-items:center;gap:4px">
                    <span style="width:8px;height:8px;border-radius:2px;background:var(--v-gold);display:inline-block"></span>Sewa
                </span>
                <span style="display:flex;align-items:center;gap:4px">
                    <span style="width:8px;height:8px;border-radius:2px;background:var(--v-blue);display:inline-block"></span>Kembali
                </span>
            </div>
        </div>
        <canvas id="chartSewa" height="130"></canvas>
    </div>

    {{-- Daftar User --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">User Sistem</div>
            <a href="{{ route('user.index') }}" style="font-size:11px;color:var(--v-gold);text-decoration:none">
                Kelola →
            </a>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:6px;margin-bottom:14px">
            <div style="text-align:center;padding:8px;background:rgba(255,255,255,.02);border:1px solid var(--v-border);border-radius:8px">
                <div style="font-size:16px;font-weight:700;color:var(--v-gold)">{{ $totalUser }}</div>
                <div style="font-size:9px;color:var(--v-muted);margin-top:2px">Total</div>
            </div>
            <div style="text-align:center;padding:8px;background:rgba(255,255,255,.02);border:1px solid var(--v-border);border-radius:8px">
                <div style="font-size:16px;font-weight:700;color:var(--v-blue)">{{ $totalAdmin }}</div>
                <div style="font-size:9px;color:var(--v-muted);margin-top:2px">Admin</div>
            </div>
            <div style="text-align:center;padding:8px;background:rgba(255,255,255,.02);border:1px solid var(--v-border);border-radius:8px">
                <div style="font-size:16px;font-weight:700;color:var(--v-green)">{{ $totalCS }}</div>
                <div style="font-size:9px;color:var(--v-muted);margin-top:2px">CS</div>
            </div>
        </div>
        @php $users = \App\Models\User::with('branch')->latest()->limit(8)->get(); @endphp
        @foreach($users as $u)
        <div class="sa-user">
            <div class="sa-user-av"
                 style="{{ $u->role === 'owner'
                    ? 'background:var(--v-gold-dim);color:var(--v-gold)'
                    : ($u->role === 'admin'
                        ? 'background:rgba(59,130,246,.1);color:var(--v-blue)'
                        : 'background:rgba(34,197,94,.1);color:var(--v-green)') }}">
                {{ strtoupper(substr($u->name, 0, 2)) }}
            </div>
            <div style="flex:1;min-width:0">
                <div style="font-size:12px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--v-white)">
                    {{ $u->name }}
                </div>
                <div style="font-size:10px;color:var(--v-muted)">
                    {{ match($u->role) {
                        'owner' => 'Owner',
                        'admin' => 'Admin',
                        'cs'    => 'Customer Service',
                        default => $u->role
                    } }}
                    @if($u->branch)
                        · {{ $u->branch->nama }}
                    @endif
                </div>
            </div>
            <div style="width:7px;height:7px;border-radius:50%;flex-shrink:0;background:{{ ($u->is_active ?? true) ? 'var(--v-green)' : 'var(--v-red)' }}"></div>
        </div>
        @endforeach
    </div>
</div>

{{-- Tabel Aktivitas Terbaru --}}
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Aktivitas Transaksi Terbaru</div>
            <div class="card-sub">Pantauan global semua transaksi dari semua cabang</div>
        </div>
        <a href="{{ route('transaksi.index') }}" style="font-size:11px;color:var(--v-gold);text-decoration:none">
            Lihat semua →
        </a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Cabang</th>
                    <th>Customer</th>
                    <th>Jas</th>
                    <th>Tgl Sewa</th>
                    <th>Tgl Kembali</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($aktivitasTerbaru as $t)
                <tr>
                    <td style="font-family:monospace;font-size:12px;color:var(--v-gold)">
                        {{ $t->no_invoice }}
                    </td>
                    <td>
                        @if($t->branch)
                            <span class="badge-cabang">
                                <i class="ti ti-building" style="font-size:10px"></i>
                                {{ $t->branch->nama }}
                            </span>
                        @else
                            <span style="color:var(--v-muted);font-size:11px">—</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div style="width:28px;height:28px;border-radius:50%;background:var(--v-gold-dim);
                                        border:1px solid rgba(201,168,76,.2);display:flex;align-items:center;
                                        justify-content:center;font-size:10px;font-weight:600;
                                        color:var(--v-gold);flex-shrink:0">
                                {{ $t->customer->initials }}
                            </div>
                            <div>
                                <div style="font-size:12px;font-weight:500">{{ $t->customer->nama }}</div>
                                <div style="font-size:10px;color:var(--v-muted)">{{ $t->customer->no_hp }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-size:12px">{{ $t->jas->nama }}</div>
                        <div style="font-size:10px;color:var(--v-muted)">{{ $t->jas->ukuran }} · {{ $t->jas->warna }}</div>
                    </td>
                    <td style="font-size:11px;color:var(--v-muted)">
                        {{ $t->tanggal_sewa->format('d M Y') }}
                    </td>
                    <td style="font-size:11px;color:{{ $t->tanggal_kembali->isPast() && $t->status==='dipinjam' ? '#F87171' : 'var(--v-muted)' }}">
                        {{ $t->tanggal_kembali->format('d M Y') }}
                        @if($t->tanggal_kembali->isPast() && $t->status==='dipinjam')
                            <i class="ti ti-alert-circle" style="font-size:10px"></i>
                        @endif
                    </td>
                    <td style="font-size:12px;font-weight:600;color:var(--v-gold)">
                        Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                    </td>
                    <td>
                        <span class="badge {{ $t->status_pembayaran==='lunas' ? 'badge-lunas' : ($t->status_pembayaran==='dp' ? 'badge-dp' : 'badge-belum-lunas') }}">
                            {{ match($t->status_pembayaran) { 'lunas'=>'Lunas','dp'=>'DP',default=>'Belum Lunas' } }}
                        </span>
                    </td>
                    <td>
                        @php
                            $sc = match($t->status) {
                                'menunggu_ambil' => 'badge-menunggu',
                                'dipinjam'       => 'badge-dipinjam',
                                'dikembalikan'   => 'badge-dikembalikan',
                                'dibatalkan'     => 'badge-dibatalkan',
                                default          => ''
                            };
                        @endphp
                        <span class="badge {{ $sc }}">{{ $t->status_label }}</span>
                    </td>
                    <td>
                        <a href="{{ route('transaksi.show', $t) }}" class="btn btn-outline btn-xs">
                            <i class="ti ti-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="ti ti-receipt-off"></i></div>
                            <div class="empty-title">Belum ada transaksi</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
const chartData = @json($chartData);
new Chart(document.getElementById('chartSewa').getContext('2d'), {
    type: 'bar',
    data: {
        labels: chartData.map(d => d.label),
        datasets: [
            {
                label: 'Sewa',
                data: chartData.map(d => d.sewa),
                backgroundColor: 'rgba(201,168,76,.7)',
                borderRadius: 5,
                borderSkipped: false
            },
            {
                label: 'Kembali',
                data: chartData.map(d => d.kembali),
                backgroundColor: 'rgba(59,130,246,.5)',
                borderRadius: 5,
                borderSkipped: false
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { color: 'rgba(46,46,46,.6)' }, ticks: { color: '#9A9890', font: { size: 11 } } },
            y: { grid: { color: 'rgba(46,46,46,.6)' }, ticks: { color: '#9A9890', font: { size: 11 }, stepSize: 1 }, beginAtZero: true }
        }
    }
});
</script>
@endpush