@extends('layouts.app')
@section('title', 'Edit ' . $customer->nama)
@section('page-title', 'Edit Customer')
@section('breadcrumb', 'Perbarui data customer')

@section('content')

<div style="display:grid;grid-template-columns:320px 1fr;gap:16px" class="cust-grid">

    {{-- Left: Profile card --}}
    <div style="display:flex;flex-direction:column;gap:12px">
        <div class="card" style="text-align:center;padding:24px">
            <div style="width:72px;height:72px;border-radius:50%;background:rgba(201,168,76,.1);border:2px solid rgba(201,168,76,.3);display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;color:var(--v-gold);margin:0 auto 12px">
                {{ $customer->initials }}
            </div>
            <div style="font-size:17px;font-weight:700;color:var(--v-white)">{{ $customer->nama }}</div>
            <div style="font-size:13px;color:var(--v-muted);margin-top:4px">{{ $customer->no_hp }}</div>
            @if($customer->email)
            <div style="font-size:12px;color:var(--v-muted)">{{ $customer->email }}</div>
            @endif
            <div style="margin-top:12px">
                <span class="badge badge-gold">{{ $customer->transaksi->count() }}x penyewaan</span>
            </div>
        </div>

        {{-- Info detail --}}
        <div class="card">
            <div class="card-title" style="margin-bottom:12px">Informasi</div>
            @php
            $info = [
                ['Nama', $customer->nama],
                ['No. HP', $customer->no_hp],
                ['Email', $customer->email ?? '—'],
                ['Alamat', $customer->alamat ?? '—'],
                ['Terdaftar', $customer->created_at->format('d M Y')],
            ];
            @endphp
            @foreach($info as [$k,$v])
            <div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid rgba(46,46,46,.5);font-size:12px">
                <span style="color:var(--v-muted)">{{ $k }}</span>
                <span style="color:var(--v-white);text-align:right;max-width:170px">{{ $v }}</span>
            </div>
            @endforeach
        </div>

        {{-- Tombol kembali --}}
        <a href="{{ route('customer.show', $customer) }}" class="btn btn-outline w-full">
            <i class="ti ti-arrow-left"></i> Kembali ke Detail
        </a>
    </div>

    {{-- Right: Form Edit --}}
    <div class="card">
        <div style="padding:0 0 16px 0;border-bottom:1px solid var(--v-border);margin-bottom:20px">
            <div class="card-title">Edit Data Customer</div>
            <div class="card-sub">Perbarui informasi customer di bawah ini</div>
        </div>

        @if($errors->any())
        <div style="background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.25);border-radius:8px;padding:12px 16px;margin-bottom:16px">
            <div style="font-size:12px;color:#F87171;font-weight:600;margin-bottom:6px"><i class="ti ti-alert-circle"></i> Terdapat kesalahan:</div>
            <ul style="margin:0;padding-left:16px">
                @foreach($errors->all() as $e)
                <li style="font-size:12px;color:#F87171">{{ $e }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('customer.update', $customer) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px" class="form-grid">
                {{-- Nama --}}
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span style="color:#F87171">*</span></label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $customer->nama) }}" required>
                    @error('nama')
                    <div style="font-size:11px;color:#F87171;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                {{-- No. HP --}}
                <div class="form-group">
                    <label class="form-label">No. HP <span style="color:#F87171">*</span></label>
                    <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                           value="{{ old('no_hp', $customer->no_hp) }}" required>
                    @error('no_hp')
                    <div style="font-size:11px;color:#F87171;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $customer->email) }}">
                    @error('email')
                    <div style="font-size:11px;color:#F87171;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Foto KTP --}}
                <div class="form-group">
                    <label class="form-label">Foto KTP</label>
                    @if($customer->foto_ktp)
                    <div style="margin-bottom:8px;display:flex;align-items:center;gap:8px">
                        <img src="{{ Storage::url($customer->foto_ktp) }}"
                             style="height:40px;border-radius:6px;border:1px solid var(--v-border)">
                        <span style="font-size:11px;color:var(--v-muted)">Foto saat ini</span>
                    </div>
                    @endif
                    <input type="file" name="foto_ktp" class="form-control @error('foto_ktp') is-invalid @enderror"
                           accept="image/jpg,image/jpeg,image/png">
                    <div style="font-size:11px;color:var(--v-muted);margin-top:4px">JPG/PNG, maks 5MB. Kosongkan jika tidak ingin mengubah.</div>
                    @error('foto_ktp')
                    <div style="font-size:11px;color:#F87171;margin-top:4px">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Alamat --}}
            <div class="form-group" style="margin-top:4px">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                          rows="3">{{ old('alamat', $customer->alamat) }}</textarea>
                @error('alamat')
                <div style="font-size:11px;color:#F87171;margin-top:4px">{{ $message }}</div>
                @enderror
            </div>

            {{-- Actions --}}
            <div style="display:flex;gap:8px;margin-top:20px;padding-top:16px;border-top:1px solid var(--v-border)">
                <button type="submit" class="btn btn-gold">
                    <i class="ti ti-device-floppy"></i> Simpan Perubahan
                </button>
                <a href="{{ route('customer.show', $customer) }}" class="btn btn-outline">
                    <i class="ti ti-x"></i> Batal
                </a>
            </div>
        </form>
    </div>

</div>

@endsection

@push('styles')
<style>
@media(max-width:900px){
    .cust-grid  { grid-template-columns: 1fr !important; }
    .form-grid  { grid-template-columns: 1fr !important; }
}
</style>
@endpush