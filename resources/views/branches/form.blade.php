@extends('layouts.app')
@section('title', isset($branch) ? 'Edit Cabang' : 'Tambah Cabang')
@section('page-title', isset($branch) ? 'Edit Cabang' : 'Tambah Cabang')
@section('breadcrumb', isset($branch) ? 'Perbarui data cabang' : 'Daftarkan cabang baru')

@section('content')
<div style="max-width:560px">
    <div class="card">
        <div class="card-header">
            <div class="card-title">{{ isset($branch) ? 'Edit Cabang' : 'Form Tambah Cabang' }}</div>
            <a href="{{ route('branches.index') }}" class="btn btn-outline btn-sm">
                <i class="ti ti-arrow-left"></i>Kembali
            </a>
        </div>

        @if($errors->any())
        <div class="alert alert-error">
            <i class="ti ti-alert-circle"></i>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
        @endif

        <form method="POST" action="{{ isset($branch) ? route('branches.update', $branch) : route('branches.store') }}">
            @csrf
            @if(isset($branch)) @method('PUT') @endif

            <div class="form-row">
                <div class="form-group form-full">
                    <label class="form-label">Nama Cabang *</label>
                    <input type="text" name="nama" class="form-control"
                           placeholder="Veloura Jogja"
                           value="{{ old('nama', $branch->nama ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Kode Cabang *</label>
                    <input type="text" name="kode" class="form-control"
                           placeholder="VLR-JOG"
                           value="{{ old('kode', $branch->kode ?? '') }}"
                           style="text-transform:uppercase" required>
                    <div class="form-hint">Maks 10 karakter, unik</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control"
                           placeholder="0274-123456"
                           value="{{ old('telepon', $branch->telepon ?? '') }}">
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           placeholder="cabang@veloura.id"
                           value="{{ old('email', $branch->email ?? '') }}">
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3"
                              placeholder="Jl. Contoh No. 1, Kota...">{{ old('alamat', $branch->alamat ?? '') }}</textarea>
                </div>

                @if(isset($branch))
                <div class="form-group form-full">
                    <label class="form-label">Status</label>
                    <div style="display:flex;gap:12px">
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer">
                            <input type="radio" name="is_active" value="1"
                                   {{ old('is_active', $branch->is_active) ? 'checked' : '' }}>
                            <span style="color:var(--v-white)">Aktif</span>
                        </label>
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer">
                            <input type="radio" name="is_active" value="0"
                                   {{ !old('is_active', $branch->is_active) ? 'checked' : '' }}>
                            <span style="color:var(--v-white)">Nonaktif</span>
                        </label>
                    </div>
                </div>

                {{-- Daftar user di cabang ini --}}
                @if(isset($users) && $users->count())
                <div class="form-group form-full">
                    <label class="form-label">User di Cabang Ini</label>
                    <div style="display:flex;flex-direction:column;gap:6px">
                        @foreach($users as $u)
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 12px;background:rgba(255,255,255,.03);border-radius:8px">
                            <div>
                                <span style="font-size:13px;color:var(--v-white)">{{ $u->name }}</span>
                                <span style="font-size:11px;color:var(--v-muted);margin-left:8px">{{ $u->email }}</span>
                            </div>
                            <span class="badge badge-{{ $u->role === 'admin' ? 'dipinjam' : 'laundry' }}">
                                {{ ucfirst($u->role) }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                @endif
            </div>

            <div style="display:flex;gap:8px;justify-content:flex-end">
                <a href="{{ route('branches.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-gold">
                    <i class="ti ti-{{ isset($branch) ? 'device-floppy' : 'plus' }}"></i>
                    {{ isset($branch) ? 'Simpan Perubahan' : 'Tambah Cabang' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection