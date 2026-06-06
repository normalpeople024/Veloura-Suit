@extends('layouts.app')
@section('title', isset($jas) ? 'Edit Jas' : 'Tambah Jas')
@section('page-title', isset($jas) ? 'Edit Jas' : 'Tambah Jas Baru')
@section('breadcrumb', isset($jas) ? $jas->kode : 'Koleksi baru')

@section('content')

<div style="max-width:700px">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">{{ isset($jas) ? 'Edit Data Jas' : 'Tambah Jas Baru' }}</div>
                <div class="card-sub">Kode otomatis: <span style="color:var(--v-gold);font-family:monospace">{{ $jas->kode ?? $kode }}</span></div>
            </div>
            <a href="{{ route('jas.index') }}" class="btn btn-outline btn-sm"><i class="ti ti-arrow-left"></i>Kembali</a>
        </div>

        <form method="POST"
              action="{{ isset($jas) ? route('jas.update', $jas) : route('jas.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if(isset($jas)) @method('PUT') @endif

            {{-- Validation errors --}}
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

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Jas *</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $jas->nama ?? '') }}" placeholder="Classic Black, Navy Premium..." required>
                </div>
                <div class="form-group">
                    <label class="form-label">Merk / Brand</label>
                    <input type="text" name="merk" class="form-control" value="{{ old('merk', $jas->merk ?? '') }}" placeholder="(Opsional)">
                </div>
                <div class="form-group">
                    <label class="form-label">Ukuran *</label>
                    <select name="ukuran" class="form-control" required>
                        @foreach(['XS','S','M','L','XL','XXL'] as $u)
                        <option value="{{ $u }}" {{ old('ukuran', $jas->ukuran ?? '') == $u ? 'selected' : '' }}>{{ $u }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Warna *</label>
                    <input type="text" name="warna" class="form-control" value="{{ old('warna', $jas->warna ?? '') }}" placeholder="Hitam, Biru Navy, Abu..." required>
                </div>
                <div class="form-group">
                    <label class="form-label">Harga Sewa / Hari (Rp) *</label>
                    <div class="input-icon-wrap">
                        <i class="ti ti-currency-dollar input-icon"></i>
                        <input type="number" name="harga_sewa" class="form-control" value="{{ old('harga_sewa', $jas->harga_sewa ?? '') }}" placeholder="85000" required>
                    </div>
                </div>
                @if(isset($jas))
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        @foreach(['tersedia','dipinjam','laundry','maintenance','rusak'] as $s)
                        <option value="{{ $s }}" {{ old('status', $jas->status) == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="form-group form-full">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $jas->deskripsi ?? '') }}</textarea>
                </div>
            </div>

            {{-- Foto upload --}}
            <div class="form-group">
                <label class="form-label">Foto Jas</label>
                <div id="dropZone" style="border:2px dashed var(--v-border);border-radius:10px;padding:24px;text-align:center;cursor:pointer;transition:border-color .2s" onclick="document.getElementById('fotoInput').click()">
                    <div id="dropPreview">
                        @if(isset($jas) && $jas->foto)
                            <img src="{{ Storage::url($jas->foto) }}" style="max-height:120px;border-radius:8px;margin-bottom:8px">
                            <div style="font-size:12px;color:var(--v-muted)">Klik untuk ganti foto</div>
                        @else
                            <i class="ti ti-cloud-upload" style="font-size:32px;color:var(--v-muted)"></i>
                            <div style="font-size:13px;color:var(--v-muted);margin-top:8px">Klik atau drag & drop foto jas</div>
                            <div style="font-size:11px;color:rgba(154,152,144,.5);margin-top:4px">JPG, PNG, WebP — maks 2MB</div>
                        @endif
                    </div>
                    <input type="file" id="fotoInput" name="foto" accept="image/*" style="display:none" onchange="previewFoto(this)">
                </div>
            </div>

            <div style="display:flex;gap:8px;justify-content:flex-end">
                <a href="{{ route('jas.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-gold">
                    <i class="ti ti-{{ isset($jas) ? 'device-floppy' : 'plus' }}"></i>
                    {{ isset($jas) ? 'Simpan Perubahan' : 'Tambah Jas' }}
                </button>
            </div>
        </form>
    </div>

    {{-- Danger zone for edit --}}
    @if(isset($jas))
    <div class="card" style="margin-top:14px;border-color:rgba(239,68,68,.2)">
        <div style="font-size:13px;font-weight:600;color:#F87171;margin-bottom:8px">Zona Berbahaya</div>
        <div style="font-size:12px;color:var(--v-muted);margin-bottom:12px">Menghapus jas akan menghapus semua data terkait. Tidak dapat dibatalkan.</div>
        <form method="POST" action="{{ route('jas.destroy', $jas) }}" onsubmit="return confirm('Yakin hapus jas {{ $jas->nama }}?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm"><i class="ti ti-trash"></i>Hapus Jas</button>
        </form>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('dropPreview').innerHTML = `
                <img src="${e.target.result}" style="max-height:120px;border-radius:8px;margin-bottom:8px">
                <div style="font-size:12px;color:var(--v-muted)">${input.files[0].name}</div>
            `;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

const dropZone = document.getElementById('dropZone');
dropZone.addEventListener('dragover', e => {
    e.preventDefault();
    dropZone.style.borderColor = 'var(--v-gold)';
});
dropZone.addEventListener('dragleave', () => dropZone.style.borderColor = 'var(--v-border)');
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.style.borderColor = 'var(--v-border)';
    const input = document.getElementById('fotoInput');
    input.files = e.dataTransfer.files;
    previewFoto(input);
});
</script>
@endpush