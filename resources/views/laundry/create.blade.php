@extends('layouts.app')
@section('title','Tambah Laundry')
@section('page-title','Tambah Laundry')
@section('breadcrumb','Masukkan jas ke laundry')

@push('styles')
<style>
    /* ── Dropdown & Select ── */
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

    select.form-control option:checked,
    select.form-control option:hover {
        background-color: #b8972e;
        color: #ffffff;
    }

    /* ── Scrollbar dropdown ── */
    select.form-control::-webkit-scrollbar {
        width: 6px;
    }

    select.form-control::-webkit-scrollbar-track {
        background: #1c1c2e;
    }

    select.form-control::-webkit-scrollbar-thumb {
        background: #3a3a5c;
        border-radius: 3px;
    }
</style>
@endpush

@section('content')
<div style="max-width:600px">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Form Input Laundry</div>
            <a href="{{ route('laundry.index') }}" class="btn btn-outline btn-sm">
                <i class="ti ti-arrow-left"></i>Kembali
            </a>
        </div>

        @if($errors->any())
        <div class="alert alert-error">
            <i class="ti ti-alert-circle"></i>
            <div>
                @foreach($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('laundry.store') }}">
            @csrf
            <div class="form-row">

                {{-- Pilih Jas --}}
                <div class="form-group form-full">
                    <label class="form-label">Pilih Jas *</label>
                    <select name="jas_id" class="form-control" required>
                        <option value="">— Pilih jas —</option>
                        @foreach($jasLaundry as $j)
                            <option value="{{ $j->id }}" {{ old('jas_id') == $j->id ? 'selected' : '' }}>
                                {{ $j->nama }} — {{ $j->ukuran }} ({{ ucfirst($j->status) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal Masuk (readonly) --}}
                <div class="form-group">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" class="form-control" value="{{ date('Y-m-d') }}" disabled>
                    <div class="form-hint">Otomatis hari ini</div>
                </div>

                {{-- Estimasi Selesai --}}
                <div class="form-group">
                    <label class="form-label">Estimasi Selesai *</label>
                    <input type="date"
                           name="estimasi_selesai"
                           class="form-control"
                           required
                           value="{{ old('estimasi_selesai') }}"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                </div>

                {{-- Nama Tempat Laundry --}}
                <div class="form-group form-full">
                    <label class="form-label">Nama Tempat Laundry</label>
                    <input type="text"
                           name="nama_laundry"
                           class="form-control"
                           placeholder="Laundry Kilat, Wash Express..."
                           value="{{ old('nama_laundry') }}">
                </div>

                {{-- Biaya Laundry --}}
                <div class="form-group">
                    <label class="form-label">Biaya Laundry (Rp)</label>
                    <div class="input-icon-wrap">
                        <i class="ti ti-currency-dollar input-icon"></i>
                        <input type="number"
                               name="biaya"
                               class="form-control"
                               placeholder="0"
                               min="0"
                               value="{{ old('biaya', 0) }}">
                    </div>
                </div>

                {{-- Catatan --}}
                <div class="form-group form-full">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan"
                              class="form-control"
                              rows="3"
                              placeholder="Kondisi jas, instruksi khusus...">{{ old('catatan') }}</textarea>
                </div>

            </div>

            {{-- Tombol Aksi --}}
            <div style="display:flex;gap:8px;justify-content:flex-end">
                <a href="{{ route('laundry.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-gold">
                    <i class="ti ti-wash-machine"></i>Masuk Laundry
                </button>
            </div>
        </form>
    </div>
</div>
@endsection