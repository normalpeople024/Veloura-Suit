@extends('layouts.app')
@section('title','Data Jas')
@section('page-title','Data Jas')
@section('breadcrumb', $jas->total() . ' koleksi jas premium')

@section('content')

{{-- Header row --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px">
    <div>
        <h1 style="font-size:28px;font-weight:700;color:var(--v-white)">Data Jas</h1>
        <div style="font-size:13px;color:var(--v-muted);margin-top:2px">{{ $jas->total() }} koleksi jas premium</div>
    </div>
    {{-- ✅ Admin & CS bisa tambah, Owner tidak --}}
    @if(!auth()->user()->isOwner())
    <a href="{{ route('jas.create') }}" class="btn btn-gold" style="padding:10px 20px;font-size:13px">
        <i class="ti ti-plus"></i> Tambah Jas
    </a>
    @endif
</div>

{{-- Search + Filter pills --}}
<form method="GET" action="{{ route('jas.index') }}" id="filterForm">
    <div style="margin-bottom:14px">
        <div style="position:relative">
            <i class="ti ti-search" style="position:absolute;left:16px;top:50%;transform:translateY(-50%);color:var(--v-muted);font-size:18px;pointer-events:none"></i>
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari nama atau kode jas..."
                value="{{ request('search') }}"
                style="padding:12px 16px 12px 48px;border-radius:12px;font-size:14px;background:var(--v-dark);border:1px solid var(--v-border)"
            >
        </div>
    </div>

    {{-- Filter pills --}}
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px;align-items:center">
        <i class="ti ti-filter" style="color:var(--v-muted);font-size:16px"></i>
        @php
        $filters = [
            ['', 'Semua'],
            ['tersedia', 'Tersedia'],
            ['dipinjam', 'Dipinjam'],
            ['laundry', 'Laundry'],
            ['maintenance', 'Maintenance'],
            ['rusak', 'Rusak'],
        ];
        $activeStatus = request('status','');
        @endphp
        @foreach($filters as [$val,$label])
        <a href="{{ route('jas.index', array_merge(request()->except('status','page'), $val ? ['status'=>$val] : [])) }}"
           style="padding:6px 16px;border-radius:20px;font-size:12px;font-weight:500;text-decoration:none;transition:all .15s;
               {{ $activeStatus === $val
                   ? 'background:var(--v-gold);color:#0F0F0F;border:1px solid var(--v-gold)'
                   : 'background:transparent;color:var(--v-muted);border:1px solid var(--v-border)' }}">
            {{ $label }}
        </a>
        @endforeach

        @if(request('search'))
        <button type="submit" class="btn btn-outline btn-sm" style="margin-left:auto">
            <i class="ti ti-search"></i>Cari
        </button>
        @endif
    </div>
</form>

{{-- Grid --}}
@if($jas->isEmpty())
<div style="text-align:center;padding:60px 20px;background:var(--v-dark);border:1px solid var(--v-border);border-radius:16px">
    <i class="ti ti-hanger" style="font-size:56px;color:var(--v-border)"></i>
    <div style="font-size:16px;font-weight:600;color:var(--v-muted);margin-top:12px">Tidak ada jas ditemukan</div>
    <div style="font-size:13px;color:rgba(154,152,144,.5);margin-top:4px">Coba ubah filter atau tambah jas baru</div>
    @if(!auth()->user()->isOwner())
    <a href="{{ route('jas.create') }}" class="btn btn-gold" style="margin-top:20px">
        <i class="ti ti-plus"></i>Tambah Jas
    </a>
    @endif
</div>
@else

<div class="jas-grid">
    @foreach($jas as $j)
    @php
    $statusColor = match($j->status) {
        'tersedia'    => '#4ADE80',
        'dipinjam'    => '#60A5FA',
        'laundry'     => '#FCD34D',
        'maintenance' => '#A78BFA',
        'rusak'       => '#F87171',
        default       => '#9A9890',
    };
    $statusLabel = [
        'tersedia'    => 'Tersedia',
        'dipinjam'    => 'Dipinjam',
        'laundry'     => 'Laundry',
        'maintenance' => 'Maintenance',
        'rusak'       => 'Rusak',
    ];
    @endphp

    <div class="jas-card" onclick="window.location='{{ route('jas.show', $j) }}'">

        {{-- Foto area --}}
        <div class="jas-foto">
            <div class="status-badge" style="background:rgba(15,15,15,.75);border:1px solid {{ $statusColor }}40">
                <span style="width:7px;height:7px;border-radius:50%;background:{{ $statusColor }};display:inline-block;flex-shrink:0"></span>
                <span style="color:{{ $statusColor }};font-size:11px;font-weight:600">{{ $statusLabel[$j->status] ?? $j->status }}</span>
            </div>

            @if($j->foto)
                <img src="{{ Storage::url($j->foto) }}" alt="{{ $j->nama }}">
            @else
                <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;gap:8px;opacity:.4">
                    <i class="ti ti-hanger" style="font-size:52px;color:var(--v-muted)"></i>
                    <span style="font-size:11px;color:var(--v-muted)">Belum ada foto</span>
                </div>
            @endif
        </div>

        {{-- Info area --}}
        <div class="jas-info">
            <div style="font-size:10px;font-weight:600;color:var(--v-muted);font-family:monospace;letter-spacing:.06em">{{ $j->kode }}</div>
            <div style="font-size:15px;font-weight:700;color:var(--v-white);margin-top:4px;line-height:1.3">{{ $j->nama }}</div>
            <div style="font-size:12px;color:var(--v-muted);margin-top:4px">
                Size {{ $j->ukuran }} &nbsp;•&nbsp; {{ $j->warna }}
            </div>
            <div style="margin-top:10px;display:flex;align-items:center;justify-content:space-between">
                <div>
                    <div style="font-size:10px;color:var(--v-muted);margin-bottom:2px">Harga sewa</div>
                    <div style="font-size:16px;font-weight:700;color:var(--v-white)">
                        Rp {{ number_format($j->harga_sewa,0,',','.') }}
                    </div>
                </div>
                <a href="{{ route('jas.show', $j) }}"
                   class="detail-btn"
                   onclick="event.stopPropagation()">
                    Detail
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
<div style="margin-top:20px">
    {{ $jas->links('vendor.pagination.custom') }}
</div>

@endif

@endsection

@push('styles')
<style>
.jas-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 20px;
}
.jas-card {
    background: var(--v-dark);
    border: 1px solid var(--v-border);
    border-radius: 16px;
    overflow: hidden;
    cursor: pointer;
    transition: transform .2s, border-color .2s, box-shadow .2s;
}
.jas-card:hover {
    transform: translateY(-4px);
    border-color: rgba(201,168,76,.35);
    box-shadow: 0 12px 32px rgba(0,0,0,.4);
}
.jas-foto {
    position: relative;
    width: 100%;
    aspect-ratio: 3 / 4;
    background: #181818;
    border-bottom: 1px solid var(--v-border);
    overflow: hidden;
}
.jas-foto img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top;
    transition: transform .3s ease;
}
.jas-card:hover .jas-foto img {
    transform: scale(1.04);
}
.status-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 20px;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}
.jas-info {
    padding: 14px 16px 16px;
}
.detail-btn {
    display: inline-flex;
    align-items: center;
    padding: 6px 16px;
    background: transparent;
    border: 1px solid var(--v-border);
    border-radius: 8px;
    font-size: 12px;
    font-weight: 500;
    color: var(--v-muted);
    text-decoration: none;
    transition: all .15s;
    cursor: pointer;
}
.detail-btn:hover {
    border-color: var(--v-gold);
    color: var(--v-gold);
    background: rgba(201,168,76,.07);
}
@media (max-width: 640px) {
    .jas-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
}
@media (max-width: 360px) {
    .jas-grid { grid-template-columns: 1fr; }
}
</style>
@endpush