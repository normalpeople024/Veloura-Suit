@extends('layouts.app')
@section('title', 'Jas Dipinjam')
@section('page-title', 'Jas Dipinjam')
@section('breadcrumb', 'Daftar jas yang sedang dipinjam')

@section('content')

{{-- Stat Cards --}}
<div class="stats-grid" style="margin-bottom:16px">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(59,130,246,.1)">
            <i class="ti ti-package" style="color:#60A5FA"></i>
        </div>
        <div class="stat-number" style="color:#60A5FA">{{ $totalDipinjam }}</div>
        <div class="stat-label">Sedang Dipinjam</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(201,168,76,.1)">
            <i class="ti ti-clock" style="color:var(--v-gold)"></i>
        </div>
        <div class="stat-number" style="color:var(--v-gold)">{{ $totalMenunggu }}</div>
        <div class="stat-label">Menunggu Ambil</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(239,68,68,.1)">
            <i class="ti ti-alert-triangle" style="color:#F87171"></i>
        </div>
        <div class="stat-number" style="color:#F87171">{{ $totalTerlambat }}</div>
        <div class="stat-label">Terlambat Kembali</div>
    </div>
</div>

{{-- Toolbar --}}
<div class="card" style="margin-bottom:16px;padding:14px">
    <form method="GET" action="{{ route('transaksi.jas-aktif') }}">
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
            <div class="search-wrap" style="flex:1;min-width:200px">
                <i class="ti ti-search search-icon"></i>
                <input type="text" name="search" class="form-control"
                       placeholder="Cari invoice, nama customer, nama/kode jas..."
                       value="{{ request('search') }}">
            </div>

            {{-- Filter status --}}
            <select name="status" class="form-control" style="width:auto;min-width:160px">
                <option value="">Semua Status Aktif</option>
                <option value="dipinjam"       {{ request('status') === 'dipinjam'       ? 'selected' : '' }}>Dipinjam</option>
                <option value="menunggu_ambil" {{ request('status') === 'menunggu_ambil' ? 'selected' : '' }}>Menunggu Ambil</option>
            </select>

            <button type="submit" class="btn btn-outline">
                <i class="ti ti-filter"></i> Filter
            </button>

            @if(request('search') || request('status'))
            <a href="{{ route('transaksi.jas-aktif') }}" class="btn btn-outline" style="color:var(--v-muted)">
                <i class="ti ti-x"></i> Reset
            </a>
            @endif
        </div>
    </form>
</div>

{{-- Table --}}
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Jas</th>
                    <th>Customer</th>
                    <th>Invoice</th>
                    <th>Tgl Ambil</th>
                    <th>Tgl Kembali</th>
                    <th>Durasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jasAktif as $t)
                @php
                    $terlambat = $t->status === 'dipinjam' && now()->gt($t->tanggal_kembali);
                    $hariSisa  = now()->diffInDays($t->tanggal_kembali, false);
                @endphp
                <tr>
                    {{-- Jas --}}
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div style="width:34px;height:34px;border-radius:8px;background:rgba(201,168,76,.1);border:1px solid rgba(201,168,76,.2);display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0">
                                🧥
                            </div>
                            <div>
                                <div style="font-size:13px;font-weight:500;color:var(--v-white)">
                                    {{ $t->jas->nama }}
                                </div>
                                <div style="font-size:11px;color:var(--v-gold)">{{ $t->jas->kode }}</div>
                                @if($t->jas->ukuran)
                                <div style="font-size:11px;color:var(--v-muted)">Ukuran: {{ $t->jas->ukuran }}</div>
                                @endif
                            </div>
                        </div>
                    </td>

                    {{-- Customer --}}
                    <td>
                        <div style="font-size:13px;font-weight:500;color:var(--v-white)">
                            {{ $t->customer->nama }}
                        </div>
                        <div style="font-size:11px;color:var(--v-muted)">{{ $t->customer->no_hp }}</div>
                    </td>

                    {{-- Invoice --}}
                    <td>
                        <span style="font-family:monospace;font-size:12px;color:var(--v-gold)">
                            {{ $t->no_invoice }}
                        </span>
                    </td>

                    {{-- Tgl Sewa --}}
                    <td style="font-size:12px;color:var(--v-muted)">
                        {{ $t->tanggal_sewa->format('d M Y') }}
                    </td>

                    {{-- Tgl Kembali --}}
                    <td>
                        <div style="font-size:12px;{{ $terlambat ? 'color:#F87171;font-weight:600' : 'color:var(--v-muted)' }}">
                            {{ $t->tanggal_kembali->format('d M Y') }}
                        </div>
                        @if($terlambat)
                        <div style="font-size:10px;color:#F87171">
                            <i class="ti ti-alert-triangle"></i>
                            Terlambat {{ abs($hariSisa) }} hari
                        </div>
                        @elseif($t->status === 'dipinjam' && $hariSisa <= 2 && $hariSisa >= 0)
                        <div style="font-size:10px;color:#FCD34D">
                            <i class="ti ti-clock"></i>
                            {{ $hariSisa == 0 ? 'Hari ini' : $hariSisa . ' hari lagi' }}
                        </div>
                        @endif
                    </td>

                    {{-- Durasi --}}
                    <td style="font-size:12px;color:var(--v-muted)">
                        {{ $t->durasi_hari }} hari
                    </td>

                    {{-- Status --}}
                    <td>
                        @if($t->status === 'dipinjam')
                            <span class="badge badge-dipinjam">Dipinjam</span>
                        @else
                            <span class="badge badge-menunggu">Menunggu Ambil</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="ti ti-package-off"></i></div>
                            <div class="empty-title">Tidak ada jas aktif</div>
                            <div class="empty-sub">
                                @if(request('search') || request('status'))
                                    Tidak ada hasil untuk filter yang dipilih
                                @else
                                    Semua jas sedang tersedia
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($jasAktif->hasPages())
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-top:1px solid var(--v-border)">
        <span style="font-size:12px;color:var(--v-muted)">
            Menampilkan {{ $jasAktif->firstItem() }}–{{ $jasAktif->lastItem() }}
            dari {{ $jasAktif->total() }} transaksi aktif
        </span>
        <div class="pagination">
            {{ $jasAktif->withQueryString()->links('vendor.pagination.custom') }}
        </div>
    </div>
    @endif
</div>

@endsection