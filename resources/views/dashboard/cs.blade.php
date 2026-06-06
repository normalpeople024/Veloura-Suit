@extends('layouts.app')

@section('title', 'Dashboard CS')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Selamat datang, ' . auth()->user()->name)

@push('styles')
<style>
/* ── CS: Gold Accent — konsisten dengan dashboard admin ── */
.cs-hero {
    background: linear-gradient(135deg, rgba(201,168,76,.08) 0%, rgba(201,168,76,.02) 100%);
    border: 1px solid rgba(201,168,76,.2);
    border-radius: 12px; padding: 20px 24px; margin-bottom: 20px;
    display: grid; grid-template-columns: auto 1fr auto;
    align-items: center; gap: 18px; position: relative; overflow: hidden;
}
.cs-hero::after {
    content: ''; position: absolute; right: -30px; top: -30px;
    width: 140px; height: 140px; border-radius: 50%;
    background: radial-gradient(circle, rgba(201,168,76,.07) 0%, transparent 70%);
    pointer-events: none;
}
.cs-hero-icon {
    width: 52px; height: 52px; background: var(--v-gold-dim);
    border: 1px solid rgba(201,168,76,.3); border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 26px; color: var(--v-gold); flex-shrink: 0;
    animation: cs-pulse 3s ease-in-out infinite;
}
@keyframes cs-pulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(201,168,76,.2); }
    50%      { box-shadow: 0 0 0 8px rgba(201,168,76,0); }
}
.cs-hero-scan-btn {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--v-gold); color: var(--v-black); border: none; border-radius: 9px;
    padding: 11px 22px; font-size: 14px; font-weight: 600;
    text-decoration: none; cursor: pointer;
    box-shadow: 0 4px 16px rgba(201,168,76,.25);
    transition: all .2s; position: relative; z-index: 1; white-space: nowrap;
}
.cs-hero-scan-btn:hover { background: #e0ba52; color: var(--v-black); transform: translateY(-1px); }

/* Urgensi */
.cs-urgency { display: grid; grid-template-columns: repeat(2,1fr); gap: 12px; margin-bottom: 16px; }
.cs-urg {
    background: var(--v-dark); border: 1px solid var(--v-border);
    border-radius: 12px; padding: 14px 16px;
    display: flex; align-items: center; gap: 14px;
}
.cs-urg-ico {
    width: 40px; height: 40px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 19px; flex-shrink: 0;
}
.cs-urg-num { font-size: 24px; font-weight: 700; line-height: 1; }
.cs-urg-lbl { font-size: 11px; color: var(--v-muted); margin-top: 3px; }
.cs-urg-sub { font-size: 10px; margin-top: 4px; display: flex; align-items: center; gap: 3px; }

/* Stats kecil */
.cs-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; margin-bottom: 20px; }
.cs-stat {
    background: var(--v-dark); border: 1px solid var(--v-border);
    border-radius: 10px; padding: 12px 14px; text-align: center;
    transition: border-color .2s;
}
.cs-stat:hover { border-color: rgba(201,168,76,.25); }
.cs-stat-ico { font-size: 18px; margin-bottom: 6px; }
.cs-stat-num { font-size: 20px; font-weight: 700; }
.cs-stat-lbl { font-size: 10px; color: var(--v-muted); margin-top: 3px; }

/* Grid utama */
.cs-grid { display: grid; grid-template-columns: 1fr 270px; gap: 16px; }

/* Tabel aktivitas */
.cs-tbl { width: 100%; border-collapse: collapse; }
.cs-tbl th {
    text-align: left; padding: 7px 12px;
    font-size: 10px; font-weight: 600; text-transform: uppercase;
    letter-spacing: .07em; color: var(--v-muted); border-bottom: 1px solid var(--v-border);
}
.cs-tbl td { padding: 9px 12px; border-bottom: 1px solid rgba(46,46,46,.4); font-size: 12px; }
.cs-tbl tr:last-child td { border-bottom: none; }
.cs-tbl tbody tr:hover td { background: rgba(201,168,76,.02); }

.cs-aksi {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 8px; border-radius: 5px; font-size: 10px; font-weight: 500;
}

/* Tombol aksi */
.btn-ambil {
    display: inline-flex; align-items: center; gap: 5px;
    background: rgba(34,197,94,.1); color: #4ADE80;
    border: 1px solid rgba(34,197,94,.25); border-radius: 7px;
    padding: 5px 10px; font-size: 11px; font-weight: 500;
    cursor: pointer; transition: all .15s; white-space: nowrap;
}
.btn-ambil:hover { background: rgba(34,197,94,.2); }

.btn-kembali {
    display: inline-flex; align-items: center; gap: 5px;
    background: var(--v-gold-dim); color: var(--v-gold);
    border: 1px solid rgba(201,168,76,.25); border-radius: 7px;
    padding: 5px 10px; font-size: 11px; font-weight: 500;
    cursor: pointer; transition: all .15s; white-space: nowrap;
}
.btn-kembali:hover { background: rgba(201,168,76,.2); }

.btn-laundry {
    display: inline-flex; align-items: center; gap: 5px;
    background: rgba(245,158,11,.1); color: var(--v-amber);
    border: 1px solid rgba(245,158,11,.25); border-radius: 7px;
    padding: 5px 10px; font-size: 11px; font-weight: 500;
    cursor: pointer; transition: all .15s; white-space: nowrap;
}
.btn-laundry:hover { background: rgba(245,158,11,.2); }

/* Menu cepat */
.cs-menu {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px; border-radius: 8px; border: 1px solid var(--v-border);
    text-decoration: none; color: var(--v-text); font-size: 12px;
    background: rgba(255,255,255,.02); transition: all .15s; margin-bottom: 6px;
}
.cs-menu:hover { border-color: rgba(201,168,76,.3); background: rgba(201,168,76,.04); }
.cs-menu-ico {
    width: 30px; height: 30px; border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; flex-shrink: 0;
}

/* Alert kembali */
.cs-return {
    background: rgba(239,68,68,.05); border: 1px solid rgba(239,68,68,.2);
    border-left: 3px solid var(--v-red); border-radius: 10px;
    padding: 12px 14px; margin-bottom: 8px;
}
.cs-return-head {
    font-size: 11px; font-weight: 600; color: #F87171;
    display: flex; align-items: center; gap: 6px; margin-bottom: 8px;
}
.cs-return-item { padding: 6px 0; border-bottom: 1px solid rgba(239,68,68,.08); font-size: 11px; }
.cs-return-item:last-child { border-bottom: none; padding-bottom: 0; }

.btn-wa {
    display: inline-flex; align-items: center; gap: 4px;
    background: rgba(34,197,94,.08); color: #4ADE80;
    border: 1px solid rgba(34,197,94,.2); border-radius: 6px;
    padding: 3px 9px; font-size: 11px; text-decoration: none; transition: background .15s;
}
.btn-wa:hover { background: rgba(34,197,94,.15); }

/* Row item */
.cs-row {
    padding: 10px 0; border-bottom: 1px solid var(--v-border);
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
}
.cs-row:last-child { border-bottom: none; padding-bottom: 0; }

@media(max-width:900px){
    .cs-hero    { grid-template-columns: 1fr; text-align: center; }
    .cs-hero-scan-btn { justify-content: center; }
    .cs-urgency { grid-template-columns: 1fr; }
    .cs-stats   { grid-template-columns: repeat(2,1fr); }
    .cs-grid    { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')

{{-- Hero Scanner --}}
<div class="cs-hero">
    <div class="cs-hero-icon"><i class="ti ti-scan"></i></div>
    <div style="position:relative;z-index:1">
        <div style="font-size:14px;font-weight:600;color:var(--v-white)">Siap melayani customer?</div>
        <div style="font-size:12px;color:var(--v-muted);margin-top:3px">
            Scan QR code untuk konfirmasi pengambilan atau pengembalian jas secara instan
        </div>
    </div>
    <a href="{{ route('scanner.index') }}" class="cs-hero-scan-btn">
        <i class="ti ti-scan"></i>Buka Scanner QR
    </a>
</div>

{{-- 2 Kotak Urgensi --}}
<div class="cs-urgency">
    <div class="cs-urg" style="border-color:rgba(201,168,76,.2)">
        <div class="cs-urg-ico" style="background:var(--v-gold-dim);color:var(--v-gold)">
            <i class="ti ti-package"></i>
        </div>
        <div>
            <div class="cs-urg-num" style="color:var(--v-gold)">{{ $menungguAmbil }}</div>
            <div class="cs-urg-lbl">Menunggu Diambil</div>
            <div class="cs-urg-sub" style="color:var(--v-muted)">
                <i class="ti ti-info-circle"></i>Perlu konfirmasi
            </div>
        </div>
    </div>
    <div class="cs-urg" style="border-color:{{ $harisDikembalikan > 0 ? 'rgba(239,68,68,.2)' : 'var(--v-border)' }}">
        <div class="cs-urg-ico"
             style="background:{{ $harisDikembalikan > 0 ? 'rgba(239,68,68,.1)' : 'var(--v-gold-dim)' }};
                    color:{{ $harisDikembalikan > 0 ? '#F87171' : 'var(--v-gold)' }}">
            <i class="ti ti-calendar-due"></i>
        </div>
        <div>
            <div class="cs-urg-num" style="color:{{ $harisDikembalikan > 0 ? '#F87171' : 'var(--v-gold)' }}">
                {{ $harisDikembalikan }}
            </div>
            <div class="cs-urg-lbl">Harus Kembali Hari Ini</div>
            @if($harisDikembalikan > 0)
            <div class="cs-urg-sub" style="color:var(--v-red)">
                <i class="ti ti-alert-circle"></i>Segera hubungi customer
            </div>
            @else
            <div class="cs-urg-sub" style="color:var(--v-muted)">
                <i class="ti ti-circle-check"></i>Tidak ada yang jatuh tempo
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Stats 4 Kolom --}}
<div class="cs-stats">
    <div class="cs-stat" style="border-color:rgba(201,168,76,.2)">
        <div class="cs-stat-ico" style="color:var(--v-gold)"><i class="ti ti-receipt"></i></div>
        <div class="cs-stat-num" style="color:var(--v-gold)">{{ $stats['transaksi_hari_ini'] }}</div>
        <div class="cs-stat-lbl">Transaksi Hari Ini</div>
    </div>
    <div class="cs-stat">
        <div class="cs-stat-ico" style="color:var(--v-muted)"><i class="ti ti-clock"></i></div>
        <div class="cs-stat-num">{{ $stats['jas_dipinjam'] }}</div>
        <div class="cs-stat-lbl">Sedang Dipinjam</div>
    </div>
    <div class="cs-stat">
        <div class="cs-stat-ico" style="color:var(--v-amber)"><i class="ti ti-wash-machine"></i></div>
        <div class="cs-stat-num" style="color:var(--v-amber)">{{ $stats['jas_laundry'] }}</div>
        <div class="cs-stat-lbl">Di Laundry</div>
    </div>
    <div class="cs-stat">
        <div class="cs-stat-ico" style="color:var(--v-green)"><i class="ti ti-circle-check"></i></div>
        <div class="cs-stat-num" style="color:var(--v-green)">{{ $stats['jas_tersedia'] }}</div>
        <div class="cs-stat-lbl">Jas Tersedia</div>
    </div>
</div>

{{-- Grid Utama --}}
<div class="cs-grid">

    {{-- Kolom Kiri --}}
    <div style="display:flex;flex-direction:column;gap:16px">

        {{-- 1. Menunggu Diambil --}}
        @if($menungguList->count() > 0)
        <div class="card" style="border-color:rgba(201,168,76,.2)">
            <div class="card-header">
                <div>
                    <div class="card-title" style="display:flex;align-items:center;gap:8px">
                        <span style="width:8px;height:8px;border-radius:50%;background:var(--v-gold);
                                     display:inline-block;box-shadow:0 0 0 3px rgba(201,168,76,.2)"></span>
                        Menunggu Diambil
                    </div>
                    <div class="card-sub">Konfirmasi saat customer datang mengambil jas</div>
                </div>
                <span class="badge badge-menunggu">{{ $menungguList->count() }} antrian</span>
            </div>
            @foreach($menungguList as $t)
            <div class="cs-row">
                <div style="width:32px;height:32px;border-radius:50%;background:var(--v-gold-dim);
                            border:1px solid rgba(201,168,76,.2);display:flex;align-items:center;
                            justify-content:center;font-size:11px;font-weight:600;color:var(--v-gold);flex-shrink:0">
                    {{ $t->customer->initials }}
                </div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:12px;font-weight:500;color:var(--v-white)">{{ $t->customer->nama }}</div>
                    <div style="font-size:10px;color:var(--v-muted)">
                        {{ $t->jas->nama }} · {{ $t->jas->ukuran }}
                        <span style="margin-left:6px;font-family:monospace;color:var(--v-gold)">{{ $t->no_invoice }}</span>
                    </div>
                </div>
                <form method="POST" action="{{ route('transaksi.ambil', $t) }}"
                      onsubmit="return confirm('Konfirmasi jas sudah diambil oleh {{ addslashes($t->customer->nama) }}?')">
                    @csrf
                    <button type="submit" class="btn-ambil">
                        <i class="ti ti-package"></i>Konfirmasi Ambil
                    </button>
                </form>
            </div>
            @endforeach
        </div>
        @endif

        {{-- 2. Sedang Dipinjam --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Sedang Dipinjam</div>
                    <div class="card-sub">Konfirmasi saat customer mengembalikan jas</div>
                </div>
                <a href="{{ route('transaksi.index') }}?status=dipinjam"
                   style="font-size:11px;color:var(--v-gold);text-decoration:none">Semua →</a>
            </div>
            @forelse($dipinjamList as $t)
            @php $telat = $t->tanggal_kembali->isPast(); @endphp
            <div class="cs-row">
                <div style="width:30px;height:30px;border-radius:50%;flex-shrink:0;
                            background:{{ $telat ? 'rgba(239,68,68,.1)' : 'var(--v-gold-dim)' }};
                            border:1px solid {{ $telat ? 'rgba(239,68,68,.2)' : 'rgba(201,168,76,.2)' }};
                            display:flex;align-items:center;justify-content:center;
                            font-size:10px;font-weight:600;
                            color:{{ $telat ? '#F87171' : 'var(--v-gold)' }}">
                    {{ $t->customer->initials }}
                </div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:12px;font-weight:500;color:var(--v-white)">{{ $t->customer->nama }}</div>
                    <div style="font-size:10px;color:{{ $telat ? '#F87171' : 'var(--v-muted)' }}">
                        {{ $t->jas->nama }}
                        · Kembali {{ $t->tanggal_kembali->format('d M Y') }}
                        @if($telat)
                            · <i class="ti ti-alert-circle" style="font-size:10px"></i>
                            {{ $t->tanggal_kembali->diffInDays(today()) }} hari telat
                        @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('transaksi.kembali', $t) }}"
                      onsubmit="return konfirmasiKembali('{{ addslashes($t->customer->nama) }}', {{ $telat ? 'true' : 'false' }}, {{ $t->hitungDenda() }})">
                    @csrf
                    <button type="submit" class="btn-kembali">
                        <i class="ti ti-package-import"></i>Kembali
                    </button>
                </form>
            </div>
            @empty
            <div style="text-align:center;padding:20px 0;color:var(--v-muted);font-size:12px">
                <i class="ti ti-circle-check" style="font-size:24px;display:block;margin-bottom:6px;color:var(--v-green);opacity:.5"></i>
                Tidak ada jas yang sedang dipinjam
            </div>
            @endforelse
        </div>

        {{-- 3. Dikembalikan Hari Ini --}}
        @if($dikembalikanList->count() > 0)
        <div class="card" style="border-color:rgba(245,158,11,.15)">
            <div class="card-header">
                <div>
                    <div class="card-title">Dikembalikan Hari Ini</div>
                    <div class="card-sub">Jas siap dimasukkan ke laundry</div>
                </div>
                <span class="badge badge-laundry">{{ $dikembalikanList->count() }} jas</span>
            </div>
            @foreach($dikembalikanList as $t)
            <div class="cs-row">
                <div style="flex:1;min-width:0">
                    <div style="font-size:12px;font-weight:500;color:var(--v-white)">
                        {{ $t->jas->nama }} <span style="color:var(--v-muted)">· {{ $t->jas->ukuran }}</span>
                    </div>
                    <div style="font-size:10px;color:var(--v-muted);margin-top:2px">
                        Dari: {{ $t->customer->nama }} ·
                        <span style="font-family:monospace;color:var(--v-gold)">{{ $t->no_invoice }}</span>
                        @if($t->denda > 0)
                        · <span style="color:#F87171">Denda: Rp {{ number_format($t->denda, 0, ',', '.') }}</span>
                        @endif
                    </div>
                </div>
                <button type="button" class="btn-laundry"
                        onclick="bukaModalLaundry({{ $t->id }}, '{{ addslashes($t->jas->nama) }}')">
                    <i class="ti ti-wash-machine"></i>Masuk Laundry
                </button>
            </div>
            @endforeach
        </div>
        @endif

        {{-- 4. Aktivitas Saya Hari Ini --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Aktivitas Saya Hari Ini</div>
                    <div class="card-sub">Transaksi yang Anda proses</div>
                </div>
                <a href="{{ route('transaksi.index') }}" style="font-size:11px;color:var(--v-gold);text-decoration:none">Semua →</a>
            </div>
            @if($transaksiCS->isEmpty())
            <div class="empty-state" style="padding:28px">
                <div class="empty-icon"><i class="ti ti-receipt-off"></i></div>
                <div class="empty-title">Belum ada aktivitas hari ini</div>
                <div class="empty-sub">Gunakan tombol aksi di atas untuk memproses transaksi</div>
            </div>
            @else
            <div class="table-wrap">
                <table class="cs-tbl">
                    <thead>
                        <tr>
                            <th>Invoice</th><th>Customer</th><th>Jas</th><th>Aksi Saya</th><th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksiCS as $t)
                        <tr>
                            <td style="font-family:monospace;color:var(--v-gold)">{{ $t->no_invoice }}</td>
                            <td>
                                <div style="display:flex;align-items:center;gap:8px">
                                    <div style="width:26px;height:26px;border-radius:50%;
                                                background:var(--v-gold-dim);
                                                border:1px solid rgba(201,168,76,.2);
                                                display:flex;align-items:center;justify-content:center;
                                                font-size:9px;font-weight:700;color:var(--v-gold);flex-shrink:0">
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
                                <div style="font-size:10px;color:var(--v-muted)">{{ $t->jas->ukuran }}</div>
                            </td>
                            <td>
                                @if($t->cs_ambil_id === auth()->id() && $t->waktu_ambil)
                                <span class="cs-aksi" style="background:rgba(34,197,94,.1);color:#4ADE80">
                                    <i class="ti ti-package"></i>Diambil {{ $t->waktu_ambil->format('H:i') }}
                                </span>
                                @elseif($t->cs_kembali_id === auth()->id() && $t->waktu_kembali)
                                <span class="cs-aksi" style="background:var(--v-gold-dim);color:var(--v-gold)">
                                    <i class="ti ti-package-import"></i>Kembali {{ $t->waktu_kembali->format('H:i') }}
                                </span>
                                @else
                                <span style="font-size:10px;color:var(--v-muted)">—</span>
                                @endif
                            </td>
                            <td>
                                @php $sc = match($t->status){ 'menunggu_ambil'=>'badge-menunggu','dipinjam'=>'badge-dipinjam','dikembalikan'=>'badge-dikembalikan',default=>'badge-dibatalkan' }; @endphp
                                <span class="badge {{ $sc }}">{{ $t->status_label }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

    </div>

    {{-- Panel Kanan --}}
    <div style="display:flex;flex-direction:column;gap:12px">

        {{-- Menu Cepat --}}
        <div class="card">
            <div style="font-size:10px;font-weight:600;text-transform:uppercase;
                        letter-spacing:.06em;color:var(--v-muted);margin-bottom:10px">Menu Cepat</div>
            <a href="{{ route('scanner.index') }}" class="cs-menu" style="border-color:rgba(201,168,76,.25);background:rgba(201,168,76,.04)">
                <div class="cs-menu-ico" style="background:var(--v-gold-dim);color:var(--v-gold)"><i class="ti ti-scan"></i></div>
                Scan QR Customer
            </a>
            <a href="{{ route('transaksi.index') }}?status=menunggu_ambil" class="cs-menu">
                <div class="cs-menu-ico" style="background:var(--v-gold-dim);color:var(--v-gold)"><i class="ti ti-package"></i></div>
                Menunggu Diambil
            </a>
            <a href="{{ route('transaksi.index') }}?status=dipinjam" class="cs-menu">
                <div class="cs-menu-ico" style="background:var(--v-gold-dim);color:var(--v-gold)"><i class="ti ti-clock"></i></div>
                Sedang Dipinjam
            </a>
            <a href="{{ route('transaksi.index') }}" class="cs-menu">
                <div class="cs-menu-ico" style="background:rgba(139,92,246,.1);color:var(--v-purple)"><i class="ti ti-receipt"></i></div>
                Semua Transaksi
            </a>
            <a href="{{ route('laundry.index') }}" class="cs-menu">
                <div class="cs-menu-ico" style="background:rgba(245,158,11,.1);color:var(--v-amber)"><i class="ti ti-wash-machine"></i></div>
                Cek Status Laundry
            </a>
        </div>

        {{-- Alert Harus Kembali Hari Ini --}}
        @if($hariIni->count() > 0)
        <div class="cs-return">
            <div class="cs-return-head">
                <i class="ti ti-alert-triangle"></i>Harus Kembali Hari Ini
            </div>
            @foreach($hariIni as $t)
            <div class="cs-return-item">
                <div style="font-weight:500;color:var(--v-white)">{{ $t->customer->nama }}</div>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-top:2px">
                    <span style="color:var(--v-muted)">{{ $t->jas->nama }}</span>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $t->customer->no_hp) }}"
                       target="_blank" class="btn-wa">
                        <i class="ti ti-brand-whatsapp"></i>WA
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Laundry Aktif --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Laundry Aktif</div>
                <a href="{{ route('laundry.index') }}" style="font-size:11px;color:var(--v-gold);text-decoration:none">Semua →</a>
            </div>
            @forelse($laundryAktif as $l)
            <div style="margin-bottom:12px">
                <div style="display:flex;justify-content:space-between;align-items:center;font-size:12px;margin-bottom:5px">
                    <span style="color:var(--v-white);font-weight:500">{{ $l->jas->nama }}</span>
                    <span style="font-size:10px;color:{{ $l->status==='selesai' ? 'var(--v-green)' : 'var(--v-gold)' }}">
                        {{ $l->status==='selesai' ? '✓ Selesai' : $l->progress.'%' }}
                    </span>
                </div>
                <div class="progress">
                    <div class="progress-fill"
                         style="width:{{ $l->progress }}%;background:{{ $l->status==='selesai' ? 'var(--v-green)' : 'var(--v-gold)' }}">
                    </div>
                </div>
                <div style="font-size:10px;color:var(--v-muted);margin-top:4px">
                    Estimasi: {{ $l->estimasi_selesai->format('d M Y') }}
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:16px 0;font-size:12px;color:var(--v-muted)">
                <i class="ti ti-wash-machine" style="font-size:22px;display:block;margin-bottom:6px;opacity:.3"></i>
                Tidak ada laundry aktif
            </div>
            @endforelse
        </div>

    </div>
</div>

{{-- ── Modal Masuk Laundry ── --}}
<div class="modal-backdrop" id="modalLaundry">
    <div class="modal" style="max-width:420px">
        <div class="modal-header">
            <div>
                <div class="modal-title">
                    <i class="ti ti-wash-machine" style="color:var(--v-amber)"></i> Masuk Laundry
                </div>
                <div style="font-size:12px;color:var(--v-muted);margin-top:2px" id="modalLaundryJasNama"></div>
            </div>
            <button onclick="tutupModalLaundry()" class="topbar-icon-btn" style="width:28px;height:28px;font-size:14px">
                <i class="ti ti-x"></i>
            </button>
        </div>
        <form id="formLaundry" method="POST" action="">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Estimasi Selesai Laundry <span style="color:var(--v-red)">*</span></label>
                    <input type="date" name="estimasi_selesai" class="form-control"
                           min="{{ now()->addDay()->toDateString() }}" required>
                    <div class="form-hint">Minimal 1 hari dari sekarang</div>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="catatan_laundry" class="form-control" rows="2"
                              placeholder="Noda khusus, instruksi cuci, dll..."></textarea>
                </div>
            </div>
            <div style="padding:12px 20px;background:rgba(201,168,76,.06);border-top:1px solid rgba(201,168,76,.15)">
                <div style="font-size:11px;color:var(--v-gold);display:flex;align-items:center;gap:6px">
                    <i class="ti ti-info-circle"></i>
                    Status jas akan otomatis berubah menjadi <strong>Laundry</strong> setelah dikonfirmasi.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="tutupModalLaundry()" class="btn btn-outline btn-sm">Batal</button>
                <button type="submit" class="btn btn-gold btn-sm">
                    <i class="ti ti-wash-machine"></i>Konfirmasi Laundry
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function konfirmasiKembali(nama, telat, denda) {
    let msg = `Konfirmasi jas sudah dikembalikan oleh ${nama}?`;
    if (telat && denda > 0) {
        const fmt = new Intl.NumberFormat('id-ID').format(denda);
        msg += `\n\n⚠️ Keterlambatan terdeteksi!\nDenda: Rp ${fmt}`;
    }
    return confirm(msg);
}

function bukaModalLaundry(transaksiId, jasNama) {
    document.getElementById('modalLaundryJasNama').textContent = jasNama;
    document.getElementById('formLaundry').action = `/transaksi/${transaksiId}/laundry`;
    document.getElementById('modalLaundry').classList.add('open');
}
function tutupModalLaundry() {
    document.getElementById('modalLaundry').classList.remove('open');
    document.getElementById('formLaundry').reset();
}
document.getElementById('modalLaundry').addEventListener('click', function(e) {
    if (e.target === this) tutupModalLaundry();
});
</script>
@endpush