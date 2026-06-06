@extends('layouts.app')
@section('title','Kelola Cabang')
@section('page-title','Kelola Cabang')
@section('breadcrumb','Manajemen semua cabang')

@section('content')

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(201,168,76,.1);color:var(--v-gold)">
            <i class="ti ti-building-store"></i>
        </div>
        <div class="stat-number">{{ $branches->count() }}</div>
        <div class="stat-label">Total Cabang</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(34,197,94,.1);color:#4ADE80">
            <i class="ti ti-circle-check"></i>
        </div>
        <div class="stat-number">{{ $branches->where('is_active', true)->count() }}</div>
        <div class="stat-label">Cabang Aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(59,130,246,.1);color:#60A5FA">
            <i class="ti ti-users"></i>
        </div>
        <div class="stat-number">{{ $branches->sum('users_count') }}</div>
        <div class="stat-label">Total User</div>
    </div>
</div>

{{-- Toolbar --}}
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:10px">
    <div style="font-size:14px;color:var(--v-muted)">
        Kelola semua cabang Veloura
    </div>
    <a href="{{ route('branches.create') }}" class="btn btn-gold">
        <i class="ti ti-plus"></i>Tambah Cabang
    </a>
</div>

{{-- Filter Cabang untuk Owner (switch view) --}}
<div class="card" style="margin-bottom:16px;padding:14px">
    <form method="POST" action="{{ route('branches.switch') }}" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
        @csrf
        <span style="font-size:13px;color:var(--v-muted)"><i class="ti ti-eye"></i> Tampilkan data:</span>
        <select name="branch_id" class="form-control" style="width:auto;background:#1c1c2e;color:#f0f0f0;border:1px solid #3a3a5c">
            <option value="">Semua Cabang</option>
            @foreach($branches as $b)
            <option value="{{ $b->id }}" {{ session('filter_branch_id') == $b->id ? 'selected' : '' }}>
                {{ $b->nama }}
            </option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline btn-sm"><i class="ti ti-filter"></i>Terapkan</button>
        @if(session('filter_branch_id'))
        <span style="font-size:11px;background:rgba(201,168,76,.1);color:var(--v-gold);padding:4px 10px;border-radius:20px;border:1px solid rgba(201,168,76,.2)">
            <i class="ti ti-eye"></i> Sedang melihat: {{ $branches->find(session('filter_branch_id'))?->nama }}
        </span>
        @endif
    </form>
</div>

{{-- Daftar Cabang --}}
<div style="display:flex;flex-direction:column;gap:12px">
    @foreach($stats as $s)
    @php $branch = $branches->find($s['id']); @endphp
    <div class="card" style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;{{ !$s['is_active'] ? 'opacity:.6' : '' }}">

        {{-- Icon --}}
        <div style="width:48px;height:48px;border-radius:12px;background:rgba(201,168,76,.1);border:1px solid rgba(201,168,76,.2);display:flex;align-items:center;justify-content:center;font-size:22px;color:var(--v-gold);flex-shrink:0">
            <i class="ti ti-building-store"></i>
        </div>

        {{-- Info --}}
        <div style="flex:1;min-width:0">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;flex-wrap:wrap">
                <div style="font-size:15px;font-weight:600;color:var(--v-white)">{{ $s['nama'] }}</div>
                <span style="font-family:monospace;font-size:11px;color:var(--v-gold);background:rgba(201,168,76,.08);padding:2px 8px;border-radius:4px;border:1px solid rgba(201,168,76,.15)">
                    {{ $s['kode'] }}
                </span>
                @if(!$s['is_active'])
                <span class="badge badge-red">Nonaktif</span>
                @else
                <span class="badge badge-green">Aktif</span>
                @endif
            </div>
            <div style="font-size:12px;color:var(--v-muted)">
                <i class="ti ti-map-pin"></i> {{ $branch->alamat ?? '-' }}
                @if($branch->telepon)
                <span style="margin:0 6px">·</span>
                <i class="ti ti-phone"></i> {{ $branch->telepon }}
                @endif
            </div>
        </div>

        {{-- Statistik --}}
        <div style="display:flex;gap:20px;flex-shrink:0;flex-wrap:wrap">
            <div style="text-align:center">
                <div style="font-size:18px;font-weight:700;color:var(--v-white)">{{ $s['total_user'] }}</div>
                <div style="font-size:10px;color:var(--v-muted)">User</div>
            </div>
            <div style="text-align:center">
                <div style="font-size:18px;font-weight:700;color:#FCD34D">{{ $s['transaksi_aktif'] }}</div>
                <div style="font-size:10px;color:var(--v-muted)">Transaksi Aktif</div>
            </div>
            <div style="text-align:center">
                <div style="font-size:14px;font-weight:700;color:#4ADE80">
                    Rp {{ number_format($s['pendapatan_bulan'], 0, ',', '.') }}
                </div>
                <div style="font-size:10px;color:var(--v-muted)">Pendapatan Bulan Ini</div>
            </div>
        </div>

        {{-- Actions --}}
        <div style="display:flex;gap:6px;flex-shrink:0">
            <a href="{{ route('branches.edit', $branch) }}" class="btn btn-outline btn-sm">
                <i class="ti ti-edit"></i>Edit
            </a>
            @if($s['is_active'])
            <form method="POST" action="{{ route('branches.destroy', $branch) }}"
                  onsubmit="return confirm('Nonaktifkan cabang {{ $s['nama'] }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="ti ti-power"></i>Nonaktifkan
                </button>
            </form>
            @endif
        </div>

    </div>
    @endforeach
</div>

@endsection