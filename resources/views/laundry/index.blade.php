@extends('layouts.app')
@section('title','Laundry')
@section('page-title','Manajemen Laundry')
@section('breadcrumb','Tracking status laundry jas')

@push('styles')
<style>
    select.form-control {
        background-color: #1c1c2e;
        color: #f0f0f0;
        border: 1px solid #3a3a5c;
    }
    select.form-control:focus {
        outline: none;
        border-color: #b8972e;
        box-shadow: 0 0 0 3px rgba(184, 151, 46, 0.15);
    }
    select.form-control option {
        background-color: #1c1c2e;
        color: #f0f0f0;
    }
    select.form-control option:checked {
        background-color: #b8972e;
        color: #ffffff;
    }
    select.form-control::-webkit-scrollbar { width: 6px; }
    select.form-control::-webkit-scrollbar-track { background: #1c1c2e; }
    select.form-control::-webkit-scrollbar-thumb { background: #3a3a5c; border-radius: 3px; }
</style>
@endpush

@section('content')

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,.1);color:#FCD34D">
            <i class="ti ti-wash-machine"></i>
        </div>
        <div class="stat-number">{{ $stats['proses'] }}</div>
        <div class="stat-label">Sedang Proses</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(34,197,94,.1);color:#4ADE80">
            <i class="ti ti-check"></i>
        </div>
        <div class="stat-number">{{ $stats['selesai'] }}</div>
        <div class="stat-label">Selesai (belum diambil)</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(59,130,246,.1);color:#60A5FA">
            <i class="ti ti-package-import"></i>
        </div>
        <div class="stat-number">{{ $stats['diambil'] }}</div>
        <div class="stat-label">Total Diambil</div>
    </div>

    <div class="stat-card" style="border-color:rgba(239,68,68,.2)">
        <div class="stat-icon" style="background:rgba(239,68,68,.1);color:#F87171">
            <i class="ti ti-currency-dollar"></i>
        </div>
        <div class="stat-number" style="font-size:16px;color:#F87171">
            Rp {{ number_format($stats['pengeluaran_bulan_ini'], 0, ',', '.') }}
        </div>
        <div class="stat-label">Pengeluaran Laundry Bulan Ini</div>
        <div style="font-size:10px;color:var(--v-muted);margin-top:4px">
            {{ now()->translatedFormat('F Y') }}
        </div>
    </div>
</div>

{{-- Toolbar --}}
<div class="card" style="margin-bottom:16px;padding:14px">
    <form method="GET" action="{{ route('laundry.index') }}">
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
            <select name="status" class="form-control" style="width:auto">
                <option value="">Aktif (Proses + Selesai)</option>
                <option value="proses"  {{ request('status')=='proses'?'selected':'' }}>Proses</option>
                <option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>Selesai</option>
                <option value="diambil" {{ request('status')=='diambil'?'selected':'' }}>Diambil</option>
            </select>
            <button type="submit" class="btn btn-outline"><i class="ti ti-filter"></i>Filter</button>
            <a href="{{ route('laundry.riwayat') }}" class="btn btn-outline"><i class="ti ti-history"></i>Riwayat</a>
            @if(auth()->user()->isAdmin() || auth()->user()->isCS())
            <a href="{{ route('laundry.create') }}" class="btn btn-gold" style="margin-left:auto">
                <i class="ti ti-plus"></i>Tambah Laundry
            </a>
            @endif
        </div>
    </form>
</div>

{{-- List --}}
@if($laundry->isEmpty())
<div class="card">
    <div class="empty-state">
        <div class="empty-icon"><i class="ti ti-wash-machine"></i></div>
        <div class="empty-title">Tidak ada laundry aktif</div>
        <div class="empty-sub">Semua jas sudah tersedia</div>
    </div>
</div>
@else
<div style="display:flex;flex-direction:column;gap:10px;margin-bottom:16px">
    @foreach($laundry as $l)
    <div class="card card-sm" style="display:flex;align-items:center;gap:14px;{{ $l->status === 'selesai' ? 'border-color:rgba(34,197,94,.25)' : '' }}">

        {{-- Icon --}}
        <div style="width:44px;height:44px;border-radius:10px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:20px;
            {{ $l->status === 'selesai' ? 'background:rgba(34,197,94,.1);color:#4ADE80' : 'background:rgba(245,158,11,.1);color:#FCD34D' }}">
            <i class="ti ti-{{ $l->status === 'selesai' ? 'check' : 'wash-machine' }}"></i>
        </div>

        {{-- Info --}}
        <div style="flex:1;min-width:0">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:3px">
                <div style="font-size:14px;font-weight:600;color:var(--v-white)">{{ $l->jas->nama }}</div>
                <span class="badge badge-{{ $l->jas->status === 'laundry' ? 'laundry' : 'tersedia' }}">{{ $l->jas->ukuran }}</span>
                @if($l->status === 'selesai' || $l->status === 'diambil')
                    <span class="badge badge-green">Selesai</span>
                @else
                    <span class="badge badge-laundry">Proses</span>
                @endif

                @if($l->biaya > 0)
                <span style="font-size:11px;color:#F87171;background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.2);border-radius:6px;padding:2px 8px">
                    <i class="ti ti-currency-dollar" style="font-size:10px"></i>
                    Rp {{ number_format($l->biaya, 0, ',', '.') }}
                </span>
                @endif
            </div>

            <div style="font-size:12px;color:var(--v-muted);margin-bottom:6px">
                <span>Masuk: {{ $l->tanggal_masuk->format('d M Y') }}</span>
                <span style="margin:0 6px">·</span>
                <span>Estimasi: {{ $l->estimasi_selesai->format('d M Y') }}</span>
                @if($l->nama_laundry)
                <span style="margin:0 6px">·</span>
                <span><i class="ti ti-map-pin"></i> {{ $l->nama_laundry }}</span>
                @endif
                @if($l->transaksi)
                <span style="margin:0 6px">·</span>
                <span style="color:var(--v-gold)">{{ $l->transaksi->no_invoice }}</span>
                @endif
            </div>

            {{-- Progress bar --}}
            <div class="progress" style="max-width:300px">
                <div class="progress-fill" style="width:{{ $l->progress }}%;background:{{ $l->status === 'selesai' ? '#22C55E' : 'var(--v-gold)' }}"></div>
            </div>
            <div style="font-size:10px;color:var(--v-muted);margin-top:3px">Progress: {{ $l->progress }}%</div>
        </div>

        {{-- Actions --}}
        <div style="display:flex;flex-direction:column;gap:6px;align-items:flex-end;flex-shrink:0">
            @if($l->status === 'proses' && (auth()->user()->isAdmin() || auth()->user()->isCS()))
            <form method="POST" action="{{ route('laundry.selesai', $l) }}">
                @csrf
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="ti ti-check"></i>Tandai Selesai
                </button>
            </form>
            @elseif($l->status === 'selesai' && (auth()->user()->isAdmin() || auth()->user()->isCS()))
            <form method="POST" action="{{ route('laundry.ambil', $l) }}"
                  onsubmit="return confirm('Konfirmasi jas sudah diambil dari laundry?')">
                @csrf
                <button type="submit" class="btn btn-gold btn-sm">
                    <i class="ti ti-package-import"></i>Jas Diambil
                </button>
            </form>
            @endif
            @if($l->catatan)
            <div style="font-size:11px;color:var(--v-muted);max-width:160px;text-align:right">
                <i class="ti ti-notes"></i> {{ Str::limit($l->catatan, 40) }}
            </div>
            @endif
        </div>

    </div>
    @endforeach
</div>

{{-- Pagination --}}
<div>{{ $laundry->links('vendor.pagination.custom') }}</div>
@endif

@endsection