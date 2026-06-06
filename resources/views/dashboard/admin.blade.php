@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Selamat datang, ' . auth()->user()->name)

@push('styles')
<style>
/* ── Banner ─────────────────────────────────────────────── */
.adm-banner {
    background: linear-gradient(135deg, rgba(201,168,76,.07) 0%, rgba(201,168,76,.02) 100%);
    border: 1px solid rgba(201,168,76,.2);
    border-radius: 12px; padding: 16px 20px; margin-bottom: 20px;
    display: flex; align-items: center; gap: 16px; position: relative; overflow: hidden;
}
.adm-banner::after {
    content: ''; position: absolute; right: -20px; top: -20px;
    width: 120px; height: 120px; border-radius: 50%;
    background: radial-gradient(circle, rgba(201,168,76,.06) 0%, transparent 70%);
    pointer-events: none;
}
.adm-banner-icon {
    width: 44px; height: 44px; background: var(--v-gold-dim);
    border: 1px solid rgba(201,168,76,.3); border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; color: var(--v-gold); flex-shrink: 0;
}

/* ── Stats 4 Kolom ──────────────────────────────────────── */
.adm-stats {
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 12px; margin-bottom: 16px;
}
.adm-stat {
    background: var(--v-dark); border: 1px solid var(--v-border);
    border-radius: 12px; padding: 16px; transition: border-color .2s;
}
.adm-stat:hover { border-color: rgba(201,168,76,.25); }
.adm-stat-ico {
    width: 34px; height: 34px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; margin-bottom: 10px;
}
.adm-stat-num { font-size: 24px; font-weight: 700; color: var(--v-white); line-height: 1; }
.adm-stat-lbl { font-size: 11px; color: var(--v-muted); margin-top: 4px; }
.adm-stat-sub { font-size: 11px; margin-top: 6px; display: flex; align-items: center; gap: 3px; }

/* ── Inventaris ─────────────────────────────────────────── */
.adm-inv {
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 10px; margin-bottom: 20px;
}
.adm-inv-card {
    background: var(--v-dark); border: 1px solid var(--v-border);
    border-radius: 10px; padding: 12px 14px; text-align: center;
}
.adm-inv-num { font-size: 20px; font-weight: 700; }
.adm-inv-lbl { font-size: 10px; color: var(--v-muted); margin-top: 3px; }
.adm-inv-bar { height: 3px; border-radius: 2px; margin-top: 8px; background: var(--v-border); overflow: hidden; }
.adm-inv-fill { height: 100%; border-radius: 2px; transition: width .4s; }

/* ── Alert Telat ────────────────────────────────────────── */
.adm-alert {
    background: rgba(239,68,68,.05); border: 1px solid rgba(239,68,68,.2);
    border-left: 3px solid var(--v-red); border-radius: 10px;
    padding: 14px 16px; margin-bottom: 20px;
}
.adm-alert-head {
    display: flex; align-items: center; gap: 8px;
    font-size: 13px; font-weight: 600; color: #F87171; margin-bottom: 10px;
}
.adm-late th {
    text-align: left; padding: 6px 10px;
    font-size: 10px; font-weight: 600; text-transform: uppercase;
    letter-spacing: .06em; color: var(--v-muted); border-bottom: 1px solid var(--v-border);
}
.adm-late td { padding: 8px 10px; border-bottom: 1px solid rgba(46,46,46,.4); font-size: 12px; }
.adm-late tr:last-child td { border-bottom: none; }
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

/* ── Grid Chart + Laundry ───────────────────────────────── */
.adm-grid { display: grid; grid-template-columns: 1fr 300px; gap: 16px; margin-bottom: 16px; }

/* ── Responsive ─────────────────────────────────────────── */
@media(max-width:900px){
    .adm-stats { grid-template-columns: repeat(2,1fr); }
    .adm-inv   { grid-template-columns: repeat(2,1fr); }
    .adm-grid  { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')

{{-- Banner Admin --}}
<div class="adm-banner">
    <div class="adm-banner-icon"><i class="ti ti-shield-check"></i></div>
    <div>
        <div style="font-size:14px;font-weight:600;color:var(--v-white)">Panel Admin — Operasional Harian</div>
        <div style="font-size:12px;color:var(--v-muted);margin-top:2px">{{ now()->translatedFormat('l, d F Y') }}</div>
    </div>
    <div style="margin-left:auto;display:flex;gap:8px">
        <a href="{{ route('transaksi.create') }}" class="btn btn-gold btn-sm">
            <i class="ti ti-plus"></i> Transaksi Baru
        </a>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline btn-sm">
            <i class="ti ti-chart-bar"></i> Laporan
        </a>
    </div>
</div>

{{-- Stats 4 Kolom --}}
<div class="adm-stats">

    {{-- Sedang Dipinjam --}}
    <div class="adm-stat">
        <div class="adm-stat-ico" style="background:rgba(59,130,246,.1);color:var(--v-blue)">
            <i class="ti ti-clock"></i>
        </div>
        <div class="adm-stat-num" style="color:var(--v-blue)">{{ $stats['jas_dipinjam'] }}</div>
        <div class="adm-stat-lbl">Sedang Dipinjam</div>
        @if($jasTelatKembali->count() > 0)
        <div class="adm-stat-sub" style="color:var(--v-red)">
            <i class="ti ti-alert-circle"></i> {{ $jasTelatKembali->count() }} telat kembali
        </div>
        @endif
    </div>

    {{-- Menunggu Diambil --}}
    <div class="adm-stat">
        <div class="adm-stat-ico" style="background:var(--v-gold-dim);color:var(--v-gold)">
            <i class="ti ti-clock-hour-4"></i>
        </div>
        <div class="adm-stat-num" style="color:var(--v-gold)">{{ $menungguAmbil }}</div>
        <div class="adm-stat-lbl">Menunggu Diambil</div>
        <div class="adm-stat-sub" style="color:var(--v-muted)">Perlu konfirmasi CS</div>
    </div>

    {{-- Harus Kembali Hari Ini --}}
    <div class="adm-stat">
        <div class="adm-stat-ico" style="background:rgba(239,68,68,.1);color:var(--v-red)">
            <i class="ti ti-calendar-due"></i>
        </div>
        <div class="adm-stat-num" style="color:var(--v-red)">{{ $harisDikembalikan }}</div>
        <div class="adm-stat-lbl">Harus Kembali Hari Ini</div>
        @if($harisDikembalikan > 0)
        <div class="adm-stat-sub" style="color:var(--v-red)">
            <i class="ti ti-alert-triangle"></i> Segera tindak lanjut
        </div>
        @endif
    </div>

    {{-- Pendapatan Hari Ini --}}
    <div class="adm-stat" style="border-color:rgba(201,168,76,.2)">
        <div class="adm-stat-ico" style="background:var(--v-gold-dim);color:var(--v-gold)">
            <i class="ti ti-currency-dollar"></i>
        </div>
        <div class="adm-stat-num" style="color:var(--v-gold);font-size:18px">
            Rp {{ number_format($stats['pendapatan_hari_ini'], 0, ',', '.') }}
        </div>
        <div class="adm-stat-lbl">Pendapatan Hari Ini</div>
        <div class="adm-stat-sub" style="color:var(--v-muted)">
            <i class="ti ti-receipt"></i> {{ $stats['transaksi_hari_ini'] }} transaksi
        </div>
    </div>

</div>

{{-- Inventaris Jas --}}
<div class="adm-inv">
    <div class="adm-inv-card">
        <div class="adm-inv-num" style="color:var(--v-white)">{{ $stats['total_jas'] }}</div>
        <div class="adm-inv-lbl">Total Jas</div>
        <div class="adm-inv-bar">
            <div class="adm-inv-fill" style="width:100%;background:var(--v-border)"></div>
        </div>
    </div>
    <div class="adm-inv-card">
        <div class="adm-inv-num" style="color:var(--v-green)">{{ $stats['jas_tersedia'] }}</div>
        <div class="adm-inv-lbl">Tersedia</div>
        <div class="adm-inv-bar">
            <div class="adm-inv-fill"
                 style="width:{{ $stats['total_jas'] > 0 ? round(($stats['jas_tersedia']/$stats['total_jas'])*100) : 0 }}%;background:var(--v-green)">
            </div>
        </div>
    </div>
    <div class="adm-inv-card">
        <div class="adm-inv-num" style="color:var(--v-blue)">{{ $stats['jas_dipinjam'] }}</div>
        <div class="adm-inv-lbl">Dipinjam</div>
        <div class="adm-inv-bar">
            <div class="adm-inv-fill"
                 style="width:{{ $stats['total_jas'] > 0 ? round(($stats['jas_dipinjam']/$stats['total_jas'])*100) : 0 }}%;background:var(--v-blue)">
            </div>
        </div>
    </div>
    <div class="adm-inv-card">
        <div class="adm-inv-num" style="color:var(--v-amber)">{{ $stats['jas_laundry'] }}</div>
        <div class="adm-inv-lbl">Laundry</div>
        <div class="adm-inv-bar">
            <div class="adm-inv-fill"
                 style="width:{{ $stats['total_jas'] > 0 ? round(($stats['jas_laundry']/$stats['total_jas'])*100) : 0 }}%;background:var(--v-amber)">
            </div>
        </div>
    </div>
</div>

{{-- Alert Telat Kembali --}}
@if($jasTelatKembali->count() > 0)
<div class="adm-alert">
    <div class="adm-alert-head">
        <i class="ti ti-alert-triangle"></i>
        {{ $jasTelatKembali->count() }} Jas Telat Dikembalikan
        <span style="margin-left:auto;font-size:11px;font-weight:400;color:var(--v-muted)">
            Segera hubungi customer
        </span>
    </div>
    <div class="table-wrap">
        <table class="adm-late" style="width:100%;border-collapse:collapse">
            <thead>
                <tr>
                    <th>Customer</th>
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
                    <td style="color:var(--v-muted)">{{ $t->jas->nama }} · {{ $t->jas->ukuran }}</td>
                    <td style="color:#F87171">{{ $t->tanggal_kembali->format('d M Y') }}</td>
                    <td>
                        <span class="pill-late">
                            <i class="ti ti-clock"></i>
                            {{ $t->tanggal_kembali->diffInDays(today()) }} hari
                        </span>
                    </td>
                    <td>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $t->customer->no_hp) }}"
                           target="_blank" class="btn-wa">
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

{{-- Chart + Laundry --}}
<div class="adm-grid">

    {{-- Chart 7 Hari --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Grafik Penyewaan 7 Hari</div>
                <div class="card-sub">Sewa vs pengembalian harian</div>
            </div>
            <div style="display:flex;gap:12px;font-size:11px;color:var(--v-muted)">
                <span style="display:flex;align-items:center;gap:4px">
                    <span style="width:8px;height:8px;border-radius:2px;background:var(--v-gold);display:inline-block"></span>
                    Sewa
                </span>
                <span style="display:flex;align-items:center;gap:4px">
                    <span style="width:8px;height:8px;border-radius:2px;background:var(--v-blue);display:inline-block"></span>
                    Kembali
                </span>
            </div>
        </div>
        <canvas id="chartSewa" height="130"></canvas>
    </div>

    {{-- Laundry Aktif --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Laundry Aktif</div>
            <a href="{{ route('laundry.index') }}"
               style="font-size:11px;color:var(--v-gold);text-decoration:none">Semua →</a>
        </div>

        @forelse($laundryAktif as $l)
        @php
            // Hitung progress jika tidak ada accessor di model
            $progress = 0;
            if ($l->created_at && $l->estimasi_selesai) {
                $total   = max(1, $l->created_at->diffInDays($l->estimasi_selesai));
                $elapsed = $l->created_at->diffInDays(now());
                $progress = min(100, (int) round(($elapsed / $total) * 100));
            }
        @endphp
        <div style="margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid var(--v-border)">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                <div style="font-size:13px;font-weight:500;color:var(--v-white)">{{ $l->jas->nama }}</div>
                <span style="font-size:10px;color:var(--v-muted)">{{ $progress }}%</span>
            </div>
            <div class="progress">
                <div class="progress-fill" style="width:{{ $progress }}%;background:var(--v-gold)"></div>
            </div>
            <div style="font-size:10px;color:var(--v-muted);margin-top:5px">
                Estimasi: {{ $l->estimasi_selesai->format('d M Y') }}
            </div>
        </div>
        @empty
        <div class="empty-state" style="padding:24px">
            <div class="empty-icon" style="font-size:32px"><i class="ti ti-wash-machine"></i></div>
            <div class="empty-title" style="font-size:12px">Tidak ada laundry aktif</div>
        </div>
        @endforelse
    </div>

</div>

{{-- Tabel Aktivitas Terbaru --}}
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Aktivitas Transaksi Terbaru</div>
            <div class="card-sub">8 transaksi terakhir dari semua CS</div>
        </div>
        <a href="{{ route('transaksi.index') }}"
           style="font-size:11px;color:var(--v-gold);text-decoration:none">Lihat semua →</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Invoice</th>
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
                        <div style="display:flex;align-items:center;gap:8px">
                            <div style="width:28px;height:28px;border-radius:50%;
                                        background:var(--v-gold-dim);border:1px solid rgba(201,168,76,.2);
                                        display:flex;align-items:center;justify-content:center;
                                        font-size:10px;font-weight:600;color:var(--v-gold);flex-shrink:0">
                                {{-- Aman tanpa accessor initials --}}
                                {{ strtoupper(substr($t->customer->nama, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-size:12px;font-weight:500">{{ $t->customer->nama }}</div>
                                <div style="font-size:10px;color:var(--v-muted)">{{ $t->customer->no_hp }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-size:12px">{{ $t->jas->nama }}</div>
                        <div style="font-size:10px;color:var(--v-muted)">
                            {{ $t->jas->ukuran }} · {{ $t->jas->warna }}
                        </div>
                    </td>
                    <td style="font-size:11px;color:var(--v-muted)">
                        {{ $t->tanggal_sewa->format('d M Y') }}
                    </td>
                    <td style="font-size:11px;
                               color:{{ $t->tanggal_kembali->isPast() && $t->status === 'dipinjam' ? '#F87171' : 'var(--v-muted)' }}">
                        {{ $t->tanggal_kembali->format('d M Y') }}
                        @if($t->tanggal_kembali->isPast() && $t->status === 'dipinjam')
                            <i class="ti ti-alert-circle" style="font-size:10px"></i>
                        @endif
                    </td>
                    <td style="font-size:12px;font-weight:600;color:var(--v-gold)">
                        Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                    </td>
                    <td>
                        <span class="badge {{ $t->status_pembayaran === 'lunas' ? 'badge-dikembalikan' : 'badge-menunggu' }}">
                            {{ ucfirst($t->status_pembayaran) }}
                        </span>
                    </td>
                    <td>
                        @php
                            $sc = match($t->status) {
                                'menunggu_ambil' => 'badge-menunggu',
                                'dipinjam'       => 'badge-dipinjam',
                                'dikembalikan'   => 'badge-dikembalikan',
                                'dibatalkan'     => 'badge-dibatalkan',
                                default          => '',
                            };
                        @endphp
                        <span class="badge {{ $sc }}">
                            {{ $t->status_label ?? ucfirst(str_replace('_', ' ', $t->status)) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('transaksi.show', $t) }}" class="btn btn-outline btn-xs">
                            <i class="ti ti-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9">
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
            x: {
                grid: { color: 'rgba(46,46,46,.6)' },
                ticks: { color: '#9A9890', font: { size: 11 } }
            },
            y: {
                grid: { color: 'rgba(46,46,46,.6)' },
                ticks: { color: '#9A9890', font: { size: 11 }, stepSize: 1 },
                beginAtZero: true
            }
        }
    }
});
</script>
@endpush