@extends('layouts.app')
@section('title', 'Edit Jas')
@section('page-title', 'Edit Jas')
@section('breadcrumb', $jas->kode . ' · Edit')

@section('content')

<div style="max-width:700px">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Edit Data Jas</div>
                <div class="card-sub">
                    Kode: <span style="color:var(--v-gold);font-family:monospace">{{ $jas->kode }}</span>
                </div>
            </div>
            <a href="{{ route('jas.show', $jas) }}" class="btn btn-outline btn-sm">
                <i class="ti ti-arrow-left"></i>Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('jas.update', $jas) }}"
              enctype="multipart/form-data"
              style="padding:20px">
            @csrf
            @method('PUT')

            @if($errors->any())
            <div class="alert alert-error" style="margin-bottom:16px">
                <i class="ti ti-alert-circle"></i>
                <div>
                    @foreach($errors->all() as $e)
                    <div>{{ $e }}</div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Nama & Merk --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div class="form-group">
                    <label class="form-label">Nama Jas <span style="color:#F87171">*</span></label>
                    <input type="text" name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $jas->nama) }}"
                           placeholder="Classic Black, Navy Premium...">
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Merk / Brand</label>
                    <input type="text" name="merk" class="form-control"
                           value="{{ old('merk', $jas->merk) }}"
                           placeholder="Opsional">
                </div>
            </div>

            {{-- Ukuran & Warna --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div class="form-group">
                    <label class="form-label">Ukuran <span style="color:#F87171">*</span></label>
                    <select name="ukuran" class="form-control @error('ukuran') is-invalid @enderror">
                        @foreach(['XS','S','M','L','XL','XXL'] as $u)
                        <option value="{{ $u }}" {{ old('ukuran', $jas->ukuran) == $u ? 'selected' : '' }}>{{ $u }}</option>
                        @endforeach
                    </select>
                    @error('ukuran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Warna <span style="color:#F87171">*</span></label>
                    <input type="text" name="warna"
                           class="form-control @error('warna') is-invalid @enderror"
                           value="{{ old('warna', $jas->warna) }}"
                           placeholder="Hitam, Biru Navy, Abu...">
                    @error('warna')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Harga & Status --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div class="form-group">
                    <label class="form-label">Harga Sewa / Hari (Rp) <span style="color:#F87171">*</span></label>
                    <div style="position:relative">
                        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:12px;color:var(--v-muted)">Rp</span>
                        <input type="number" name="harga_sewa"
                               class="form-control @error('harga_sewa') is-invalid @enderror"
                               style="padding-left:30px"
                               value="{{ old('harga_sewa', $jas->harga_sewa) }}"
                               min="0">
                    </div>
                    @error('harga_sewa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Status <span style="color:#F87171">*</span></label>
                    <select name="status" class="form-control @error('status') is-invalid @enderror">
                        @foreach([
                            'tersedia'    => 'Tersedia',
                            'dipinjam'    => 'Dipinjam',
                            'laundry'     => 'Laundry',
                            'maintenance' => 'Maintenance',
                            'rusak'       => 'Rusak',
                        ] as $val => $label)
                        <option value="{{ $val }}" {{ old('status', $jas->status) == $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control"
                          placeholder="Bahan, kondisi, catatan khusus...">{{ old('deskripsi', $jas->deskripsi) }}</textarea>
            </div>

            {{-- Foto --}}
            <div class="form-group">
                <label class="form-label">Foto Jas</label>

                {{-- Foto yang sudah ada --}}
                @if($jas->foto)
                <div id="fotoExisting"
                     style="display:flex;align-items:center;gap:12px;padding:10px 12px;background:rgba(255,255,255,.03);border:1px solid var(--v-border);border-radius:8px;margin-bottom:10px">
                    <img src="{{ Storage::url($jas->foto) }}"
                         style="width:56px;height:56px;object-fit:cover;border-radius:6px;flex-shrink:0"
                         alt="{{ $jas->nama }}">
                    <div>
                        <div style="font-size:12px;color:var(--v-white)">Foto saat ini</div>
                        <div style="font-size:11px;color:var(--v-muted);margin-top:2px">Upload baru untuk mengganti</div>
                    </div>
                </div>
                @endif

                <div id="dropZone"
                     onclick="document.getElementById('fotoInput').click()"
                     style="border:2px dashed var(--v-border);border-radius:10px;padding:24px;text-align:center;cursor:pointer;transition:border-color .2s">
                    <div id="dropPreview">
                        <i class="ti ti-cloud-upload" style="font-size:32px;color:var(--v-muted)"></i>
                        <div style="font-size:13px;color:var(--v-muted);margin-top:8px">
                            {{ $jas->foto ? 'Klik atau drag & drop untuk ganti foto' : 'Klik atau drag & drop foto jas' }}
                        </div>
                        <div style="font-size:11px;color:rgba(154,152,144,.5);margin-top:4px">JPG, PNG, WebP — maks 2MB</div>
                    </div>
                    <input type="file" id="fotoInput" name="foto"
                           accept="image/jpeg,image/png,image/webp"
                           style="display:none"
                           onchange="previewFoto(this)">
                </div>
                @error('foto')
                <div style="color:#F87171;font-size:12px;margin-top:6px">
                    <i class="ti ti-alert-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <div style="display:flex;gap:8px;justify-content:flex-end">
                <a href="{{ route('jas.show', $jas) }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-gold">
                    <i class="ti ti-device-floppy"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Danger zone --}}
    <div class="card" style="margin-top:14px;border-color:rgba(239,68,68,.2);padding:16px 20px">
        <div style="font-size:13px;font-weight:600;color:#F87171;margin-bottom:6px">
            <i class="ti ti-alert-triangle"></i> Zona Berbahaya
        </div>
        <div style="font-size:12px;color:var(--v-muted);margin-bottom:12px">
            Menghapus jas akan menghapus semua data terkait secara permanen dan tidak dapat dibatalkan.
        </div>
        <form method="POST" action="{{ route('jas.destroy', $jas) }}"
              onsubmit="return confirm('Yakin hapus jas \'{{ addslashes($jas->nama) }}\'?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="ti ti-trash"></i> Hapus Jas Ini
            </button>
        </form>
    </div>

</div>

@endsection

@push('scripts')
<script>
function previewFoto(input) {
    if (!input.files || !input.files[0]) return;

    const existing = document.getElementById('fotoExisting');
    if (existing) existing.style.display = 'none';

    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('dropPreview').innerHTML = `
            <img src="${e.target.result}" style="max-height:130px;border-radius:8px;margin-bottom:8px;object-fit:contain">
            <div style="font-size:12px;color:var(--v-muted)">${input.files[0].name}</div>
            <div style="font-size:11px;color:rgba(154,152,144,.5);margin-top:2px">Klik lagi untuk ganti</div>
        `;
    };
    reader.readAsDataURL(input.files[0]);
}

const dropZone = document.getElementById('dropZone');
dropZone.addEventListener('dragover', function(e) {
    e.preventDefault();
    dropZone.style.borderColor = 'var(--v-gold)';
});
dropZone.addEventListener('dragleave', function() {
    dropZone.style.borderColor = 'var(--v-border)';
});
dropZone.addEventListener('drop', function(e) {
    e.preventDefault();
    dropZone.style.borderColor = 'var(--v-border)';
    const input = document.getElementById('fotoInput');
    const dt = new DataTransfer();
    dt.items.add(e.dataTransfer.files[0]);
    input.files = dt.files;
    previewFoto(input);
});
</script>
@endpush