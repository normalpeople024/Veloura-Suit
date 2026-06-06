@extends('layouts.app')
@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')
@section('breadcrumb', 'Konfigurasi aplikasi')

@section('content')

{{-- Flash --}}
@if(session('success'))
<div style="background:rgba(74,222,128,.08);border:1px solid rgba(74,222,128,.2);border-radius:10px;padding:12px 16px;margin-bottom:16px;display:flex;align-items:center;gap:10px;font-size:13px;color:#4ADE80">
    <i class="ti ti-circle-check-filled"></i> {{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('setting.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px" class="setting-grid">

        {{-- ── Identitas Toko ─────────────────────────────── --}}
        <div class="card">
            <div style="padding-bottom:14px;margin-bottom:18px;border-bottom:1px solid var(--v-border)">
                <div class="card-title">Identitas Toko</div>
                <div class="card-sub">Informasi dasar usaha Anda</div>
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

            {{-- Nama Toko --}}
            <div class="form-group">
                <label class="form-label">Nama Toko <span style="color:#F87171">*</span></label>
                <input type="text" name="nama_toko" class="form-control @error('nama_toko') is-invalid @enderror"
                       value="{{ old('nama_toko', $settings['nama_toko'] ?? '') }}"
                       placeholder="Nama usaha Anda" required>
                @error('nama_toko')
                <div style="font-size:11px;color:#F87171;margin-top:4px">{{ $message }}</div>
                @enderror
            </div>

            {{-- No. WhatsApp --}}
            <div class="form-group">
                <label class="form-label">Nomor WhatsApp</label>
                <div style="position:relative">
                    <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:13px;color:#4ADE80">
                        <i class="ti ti-brand-whatsapp"></i>
                    </span>
                    <input type="text" name="no_whatsapp" class="form-control"
                           style="padding-left:32px"
                           value="{{ old('no_whatsapp', $settings['no_whatsapp'] ?? '') }}"
                           placeholder="628xxxxxxxxxx">
                </div>
                <div style="font-size:11px;color:var(--v-muted);margin-top:4px">Format internasional tanpa tanda +</div>
            </div>

            {{-- Alamat --}}
            <div class="form-group">
                <label class="form-label">Alamat Toko</label>
                <textarea name="alamat_toko" class="form-control" rows="3"
                          placeholder="Alamat lengkap toko">{{ old('alamat_toko', $settings['alamat_toko'] ?? '') }}</textarea>
            </div>
        </div>

        {{-- ── Tampilan ────────────────────────────────────── --}}
        <div style="display:flex;flex-direction:column;gap:16px">

            {{-- Logo --}}
            <div class="card">
                <div style="padding-bottom:14px;margin-bottom:18px;border-bottom:1px solid var(--v-border)">
                    <div class="card-title">Logo Aplikasi</div>
                    <div class="card-sub">Tampil di header & invoice</div>
                </div>

                {{-- Preview logo saat ini --}}
                @php $logoUrl = !empty($settings['logo']) ? Storage::url($settings['logo']) : null; @endphp
                <div id="logoPreviewWrap" style="margin-bottom:14px;text-align:center">
                    @if($logoUrl)
                    <img id="logoPreview" src="{{ $logoUrl }}"
                         style="max-height:80px;max-width:200px;object-fit:contain;border-radius:8px;border:1px solid var(--v-border);padding:8px;background:#111">
                    @else
                    <div id="logoPlaceholder" style="width:100px;height:100px;border-radius:12px;background:rgba(201,168,76,.08);border:2px dashed rgba(201,168,76,.3);display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:32px;color:var(--v-gold)">
                        <i class="ti ti-photo"></i>
                    </div>
                    @endif
                </div>

                {{-- Upload area --}}
                <div id="dropZoneLogo"
                     style="border:2px dashed var(--v-border);border-radius:10px;padding:16px;text-align:center;cursor:pointer;transition:border-color .2s"
                     onclick="document.getElementById('logoInput').click()">
                    <i class="ti ti-upload" style="font-size:22px;color:var(--v-muted)"></i>
                    <div style="font-size:12px;color:var(--v-muted);margin-top:6px">Klik untuk upload logo baru</div>
                    <div style="font-size:10px;color:rgba(154,152,144,.5);margin-top:3px">JPG, PNG, SVG, WebP — maks 2MB</div>
                    <input type="file" id="logoInput" name="logo" accept="image/*"
                           style="display:none" onchange="previewLogo(this)">
                </div>

                {{-- Hapus logo --}}
                @if($logoUrl)
                <div style="margin-top:10px;display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="hapus_logo" id="hapusLogo" value="1"
                           style="accent-color:var(--v-gold)">
                    <label for="hapusLogo" style="font-size:12px;color:#F87171;cursor:pointer">
                        <i class="ti ti-trash"></i> Hapus logo saat ini
                    </label>
                </div>
                @endif
            </div>

            {{-- Warna Tema --}}
            <div class="card">
                <div style="padding-bottom:14px;margin-bottom:18px;border-bottom:1px solid var(--v-border)">
                    <div class="card-title">Warna Tema</div>
                    <div class="card-sub">Warna aksen utama aplikasi</div>
                </div>

                <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px">
                    <input type="color" name="warna_tema" id="warnaInput"
                           value="{{ old('warna_tema', $settings['warna_tema'] ?? '#C9A84C') }}"
                           style="width:48px;height:48px;border:none;border-radius:8px;cursor:pointer;background:none;padding:0"
                           onchange="updateWarnaPreview(this.value)">
                    <div>
                        <div id="warnaHex" style="font-size:15px;font-weight:600;color:var(--v-white);font-family:monospace">
                            {{ $settings['warna_tema'] ?? '#C9A84C' }}
                        </div>
                        <div style="font-size:11px;color:var(--v-muted);margin-top:2px">Klik kotak untuk mengubah warna</div>
                    </div>
                </div>

                {{-- Preset warna --}}
                <div style="font-size:11px;color:var(--v-muted);margin-bottom:8px">Preset warna:</div>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    @php
                    $presets = [
                        '#C9A84C' => 'Gold',
                        '#E5E7EB' => 'Silver',
                        '#3B82F6' => 'Biru',
                        '#10B981' => 'Hijau',
                        '#8B5CF6' => 'Ungu',
                        '#EF4444' => 'Merah',
                        '#F59E0B' => 'Amber',
                        '#EC4899' => 'Pink',
                    ];
                    @endphp
                    @foreach($presets as $hex => $nama)
                    <div onclick="setWarna('{{ $hex }}')"
                         title="{{ $nama }}"
                         style="width:28px;height:28px;border-radius:50%;background:{{ $hex }};cursor:pointer;border:2px solid transparent;transition:border-color .15s"
                         class="warna-preset {{ ($settings['warna_tema'] ?? '#C9A84C') === $hex ? 'active-preset' : '' }}">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Tombol Simpan --}}
    <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:16px">
        <a href="{{ route('dashboard') }}" class="btn btn-outline">
            <i class="ti ti-x"></i> Batal
        </a>
        <button type="submit" class="btn btn-gold">
            <i class="ti ti-device-floppy"></i> Simpan Pengaturan
        </button>
    </div>

</form>

@endsection

@push('styles')
<style>
@media(max-width:900px){ .setting-grid { grid-template-columns: 1fr !important; } }
.form-control.is-invalid { border-color: #F87171 !important; }
#dropZoneLogo:hover { border-color: var(--v-gold); }
.warna-preset:hover { border-color: rgba(255,255,255,.5) !important; transform: scale(1.1); }
.active-preset { border-color: white !important; }
</style>
@endpush

@push('scripts')
<script>
function previewLogo(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = e => {
        const wrap = document.getElementById('logoPreviewWrap');
        wrap.innerHTML = '<img id="logoPreview" src="' + e.target.result + '" style="max-height:80px;max-width:200px;object-fit:contain;border-radius:8px;border:1px solid var(--v-border);padding:8px;background:#111">';
    };
    reader.readAsDataURL(input.files[0]);
}

function updateWarnaPreview(val) {
    document.getElementById('warnaHex').textContent = val;
    document.querySelectorAll('.warna-preset').forEach(el => el.style.borderColor = 'transparent');
}

function setWarna(hex) {
    document.getElementById('warnaInput').value = hex;
    document.getElementById('warnaHex').textContent = hex;
    document.querySelectorAll('.warna-preset').forEach(el => {
        el.style.borderColor = el.getAttribute('onclick').includes(hex) ? 'white' : 'transparent';
    });
}

// Drag & drop logo
const dz = document.getElementById('dropZoneLogo');
dz.addEventListener('dragover',  e => { e.preventDefault(); dz.style.borderColor = 'var(--v-gold)'; });
dz.addEventListener('dragleave', () => dz.style.borderColor = 'var(--v-border)');
dz.addEventListener('drop', e => {
    e.preventDefault();
    dz.style.borderColor = 'var(--v-border)';
    const input = document.getElementById('logoInput');
    input.files = e.dataTransfer.files;
    previewLogo(input);
});
</script>
@endpush