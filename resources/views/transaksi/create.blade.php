@extends('layouts.app')
@section('title','Buat Transaksi')
@section('page-title','Transaksi Baru')
@section('breadcrumb','Buat penyewaan & generate QR')

@section('content')

<div style="display:grid;grid-template-columns:1fr 380px;gap:16px" class="create-grid">

    {{-- Left: Form --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Data Penyewaan</div>
            <a href="{{ route('transaksi.index') }}" class="btn btn-outline btn-sm"><i class="ti ti-arrow-left"></i>Kembali</a>
        </div>

        @if($errors->any())
        <div class="alert alert-error">
            <i class="ti ti-alert-circle"></i>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
        @endif

        <form method="POST" action="{{ route('transaksi.store') }}" id="transaksiForm" enctype="multipart/form-data">
            @csrf

            {{-- ── Customer ─────────────────────────────────── --}}
            <div style="margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--v-border)">
                <div style="font-size:12px;font-weight:600;color:var(--v-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:12px">
                    <i class="ti ti-user"></i> Data Customer
                </div>
                <div class="form-group">
                    <label class="form-label">Cari Customer *</label>
                    <div class="input-icon-wrap">
                        <i class="ti ti-search input-icon"></i>
                        <input type="text" id="customerSearch" class="form-control" placeholder="Ketik nama atau nomor HP..." autocomplete="off">
                    </div>
                    <div id="customerDropdown" style="display:none;position:relative;z-index:100"></div>
                    <input type="hidden" name="customer_id" id="customerId" value="{{ old('customer_id') }}" required>
                    <div id="customerSelected" style="display:none;margin-top:8px;padding:10px 12px;background:rgba(201,168,76,.07);border:1px solid rgba(201,168,76,.2);border-radius:8px;display:flex;align-items:center;gap:10px">
                        <div id="customerAvatar" style="width:32px;height:32px;border-radius:50%;background:var(--v-gold-dim);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;color:var(--v-gold)"></div>
                        <div>
                            <div id="customerName" style="font-size:13px;font-weight:500;color:var(--v-white)"></div>
                            <div id="customerPhone" style="font-size:11px;color:var(--v-muted)"></div>
                        </div>
                        <button type="button" onclick="clearCustomer()" style="margin-left:auto;background:none;border:none;color:var(--v-muted);cursor:pointer;font-size:18px">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                </div>
                <div style="font-size:11px;color:var(--v-muted)">Customer belum terdaftar?
                    <span style="color:var(--v-gold);cursor:pointer" onclick="openNewCustomer()">Tambah baru</span>
                </div>
            </div>

            {{-- ── Jas ──────────────────────────────────────── --}}
            <div style="margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--v-border)">
                <div style="font-size:12px;font-weight:600;color:var(--v-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:12px">
                    <i class="ti ti-hanger"></i> Pilih Jas
                </div>
                <div class="form-group">
                    <label class="form-label">Jas Tersedia *</label>
                    <input type="hidden" name="jas_id" id="jasId" value="{{ old('jas_id') }}" required>
                    <div class="custom-select-wrap" id="jasSelectWrap">
                        <div class="custom-select-trigger" onclick="toggleDropdown('jasSelectWrap')">
                            <span id="jasSelectLabel" style="color:var(--v-muted)">— Pilih jas —</span>
                            <i class="ti ti-chevron-down csd-chevron"></i>
                        </div>
                        <div class="custom-select-dropdown">
                            <div class="custom-select-option" style="color:var(--v-muted)"
                                onclick="selectJas('','','','','')">— Pilih jas —</div>
                            @foreach($jasAvaailable as $j)
                            <div class="custom-select-option"
                                data-id="{{ $j->id }}"
                                onclick="selectJas('{{ $j->id }}','{{ addslashes($j->nama) }}','{{ $j->ukuran }}','{{ addslashes($j->warna) }}','{{ $j->harga_sewa }}')"
                                {{ old('jas_id') == $j->id ? 'data-preselect=true' : '' }}>
                                <div style="font-weight:500;color:var(--v-white)">{{ $j->nama }} — {{ $j->ukuran }}</div>
                                <div style="font-size:11px;color:var(--v-muted)">Rp {{ number_format($j->harga_sewa,0,',','.') }}/hari &middot; {{ $j->warna }}</div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Tanggal & Pembayaran ─────────────────────── --}}
            <div style="margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--v-border)">
                <div style="font-size:12px;font-weight:600;color:var(--v-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:12px">
                    <i class="ti ti-calendar"></i> Periode Sewa
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tanggal Sewa *</label>
                        <input type="date" name="tanggal_sewa" id="tglSewa" class="form-control"
                               value="{{ old('tanggal_sewa', date('Y-m-d')) }}"
                               min="{{ date('Y-m-d') }}" required onchange="hitungTotal()">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Kembali *</label>
                        <input type="date" name="tanggal_kembali" id="tglKembali" class="form-control"
                               value="{{ old('tanggal_kembali') }}"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}" required onchange="hitungTotal()">
                    </div>

                    {{-- Status Pembayaran --}}
                    <div class="form-group">
                        <label class="form-label">Status Pembayaran *</label>
                        <input type="hidden" name="status_pembayaran" id="statusPembayaran" value="{{ old('status_pembayaran', 'lunas') }}" required>
                        <div class="custom-select-wrap" id="statusSelectWrap">
                            <div class="custom-select-trigger" onclick="toggleDropdown('statusSelectWrap')">
                                <span id="statusSelectLabel">
                                    @php
                                        $statusDefault = old('status_pembayaran', 'lunas');
                                        $statusLabels  = ['lunas'=>'Lunas','dp'=>'DP','belum_lunas'=>'Belum Lunas'];
                                        $statusIcons   = ['lunas'=>'ti-circle-check','dp'=>'ti-clock','belum_lunas'=>'ti-alert-circle'];
                                        $statusColors  = ['lunas'=>'#4ade80','dp'=>'#facc15','belum_lunas'=>'#f87171'];
                                    @endphp
                                    <span style="display:inline-flex;align-items:center;gap:6px">
                                        <i class="ti {{ $statusIcons[$statusDefault] }}" style="color:{{ $statusColors[$statusDefault] }}"></i>
                                        {{ $statusLabels[$statusDefault] }}
                                    </span>
                                </span>
                                <i class="ti ti-chevron-down csd-chevron"></i>
                            </div>
                            <div class="custom-select-dropdown">
                                <div class="custom-select-option {{ old('status_pembayaran','lunas')=='lunas'?'selected':'' }}"
                                    data-value="lunas"
                                    onclick="selectStatus('lunas','Lunas','ti-circle-check','#4ade80')">
                                    <span style="display:inline-flex;align-items:center;gap:8px">
                                        <i class="ti ti-circle-check" style="color:#4ade80;font-size:15px"></i>
                                        <span style="color:var(--v-white)">Lunas</span>
                                    </span>
                                </div>
                                <div class="custom-select-option {{ old('status_pembayaran')=='dp'?'selected':'' }}"
                                    data-value="dp"
                                    onclick="selectStatus('dp','DP','ti-clock','#facc15')">
                                    <span style="display:inline-flex;align-items:center;gap:8px">
                                        <i class="ti ti-clock" style="color:#facc15;font-size:15px"></i>
                                        <span style="color:var(--v-white)">DP</span>
                                    </span>
                                </div>
                                <div class="custom-select-option {{ old('status_pembayaran')=='belum_lunas'?'selected':'' }}"
                                    data-value="belum_lunas"
                                    onclick="selectStatus('belum_lunas','Belum Lunas','ti-alert-circle','#f87171')">
                                    <span style="display:inline-flex;align-items:center;gap:8px">
                                        <i class="ti ti-alert-circle" style="color:#f87171;font-size:15px"></i>
                                        <span style="color:var(--v-white)">Belum Lunas</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Catatan</label>
                        <input type="text" name="catatan" class="form-control" placeholder="Keperluan, acara..." value="{{ old('catatan') }}">
                    </div>
                </div>
            </div>

            {{-- ══════════════════════════════════════════════
                 JAMINAN IDENTITAS
            ═══════════════════════════════════════════════ --}}
            <div style="margin-bottom:20px">
                <div style="font-size:12px;font-weight:600;color:var(--v-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:12px">
                    <i class="ti ti-id-badge"></i> Jaminan Identitas
                </div>

                {{-- Pilih Jenis Jaminan --}}
                <div class="form-group" style="margin-bottom:14px">
                    <label class="form-label">Jenis Jaminan</label>
                    <div style="display:flex;gap:8px">
                        <label class="jaminan-pill" id="pill-ktp">
                            <input type="radio" name="jenis_jaminan" value="ktp"
                                   {{ old('jenis_jaminan','ktp') == 'ktp' ? 'checked' : '' }}
                                   onchange="switchJaminan('ktp')" style="display:none">
                            <i class="ti ti-id-badge-2"></i> KTP
                        </label>
                        <label class="jaminan-pill" id="pill-sim">
                            <input type="radio" name="jenis_jaminan" value="sim"
                                   {{ old('jenis_jaminan') == 'sim' ? 'checked' : '' }}
                                   onchange="switchJaminan('sim')" style="display:none">
                            <i class="ti ti-license"></i> SIM
                        </label>
                        <label class="jaminan-pill" id="pill-lainnya">
                            <input type="radio" name="jenis_jaminan" value="lainnya"
                                   {{ old('jenis_jaminan') == 'lainnya' ? 'checked' : '' }}
                                   onchange="switchJaminan('lainnya')" style="display:none">
                            <i class="ti ti-file-description"></i> Lainnya
                        </label>
                    </div>
                </div>

                {{-- Keterangan (hanya muncul saat "Lainnya") --}}
                <div class="form-group" id="groupKeterangan" style="display:none">
                    <label class="form-label">Keterangan Jaminan</label>
                    <input type="text" name="keterangan_jaminan" id="keteranganJaminan"
                           class="form-control"
                           placeholder="Mis: Paspor, Kartu Pelajar..."
                           value="{{ old('keterangan_jaminan') }}">
                </div>

                {{-- Upload Foto Jaminan --}}
                <div class="form-group">
                    <label class="form-label">Foto <span id="labelFotoJaminan">KTP</span></label>
                    <div id="dropZoneJaminan"
                         style="border:2px dashed var(--v-border);border-radius:10px;padding:20px;
                                text-align:center;cursor:pointer;transition:border-color .2s;
                                background:rgba(255,255,255,.02)"
                         onclick="document.getElementById('fotoJaminanInput').click()">
                        <div id="dropPreviewJaminan">
                            <i class="ti ti-id-badge-2" style="font-size:28px;color:var(--v-muted)"></i>
                            <div style="font-size:12px;color:var(--v-muted);margin-top:8px">
                                Klik atau drag & drop foto identitas
                            </div>
                            <div style="font-size:10px;color:rgba(154,152,144,.5);margin-top:4px">
                                JPG, PNG — maks 2MB
                            </div>
                        </div>
                        <input type="file" id="fotoJaminanInput" name="foto_jaminan"
                               accept="image/*" style="display:none"
                               onchange="previewJaminan(this)">
                    </div>

                    {{-- Thumbnail setelah upload --}}
                    <div id="jaminanUploaded" style="display:none;margin-top:10px;
                         padding:10px 12px;background:rgba(201,168,76,.06);
                         border:1px solid rgba(201,168,76,.2);border-radius:8px;
                         align-items:center;gap:10px">
                        <img id="jaminanThumb" src="" alt="jaminan"
                             style="width:60px;height:40px;object-fit:cover;border-radius:5px;
                                    border:1px solid var(--v-border)">
                        <div style="flex:1;min-width:0">
                            <div id="jaminanFileName"
                                 style="font-size:12px;color:var(--v-white);
                                        white-space:nowrap;overflow:hidden;text-overflow:ellipsis"></div>
                            <div style="font-size:10px;color:var(--v-muted);margin-top:2px">
                                Foto berhasil dipilih
                            </div>
                        </div>
                        <button type="button" onclick="hapusJaminan()"
                                style="background:none;border:none;color:var(--v-muted);
                                       cursor:pointer;font-size:18px;flex-shrink:0">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                </div>
            </div>
            {{-- ══ END JAMINAN ══ --}}

            <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:8px">
                <a href="{{ route('transaksi.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-gold" id="submitBtn">
                    <i class="ti ti-qrcode"></i>Buat & Generate QR
                </button>
            </div>
        </form>
    </div>

    {{-- Right: Preview --}}
    <div>
        <div class="card" id="previewCard">
            <div class="card-title" style="margin-bottom:14px">Preview Invoice</div>
            <div id="previewContent">
                <div class="empty-state" style="padding:30px">
                    <div class="empty-icon"><i class="ti ti-receipt"></i></div>
                    <div class="empty-title" style="font-size:12px">Isi form untuk preview</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal: tambah customer baru --}}
<div class="modal-backdrop" id="modalCustomer">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Tambah Customer Baru</div>
            <button type="button" onclick="closeModal('modalCustomer')" style="background:none;border:none;color:var(--v-muted);font-size:20px;cursor:pointer">
                <i class="ti ti-x"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="form-row">
                <div class="form-group form-full">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" id="newNama" class="form-control" placeholder="Nama lengkap">
                </div>
                <div class="form-group">
                    <label class="form-label">No. HP / WA *</label>
                    <input type="text" id="newHp" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" id="newEmail" class="form-control" placeholder="(Opsional)">
                </div>
                <div class="form-group form-full">
                    <label class="form-label">Alamat</label>
                    <textarea id="newAlamat" class="form-control" rows="2" placeholder="(Opsional)"></textarea>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('modalCustomer')">Batal</button>
            <button type="button" class="btn btn-gold" onclick="simpanCustomer()"><i class="ti ti-plus"></i>Simpan Customer</button>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* ── Jaminan Pills ── */
.jaminan-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border: 1px solid var(--v-border);
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    color: var(--v-muted);
    cursor: pointer;
    transition: all .15s;
    user-select: none;
}
.jaminan-pill:hover {
    border-color: var(--v-gold);
    color: var(--v-white);
}
.jaminan-pill.active {
    background: rgba(201,168,76,.12);
    border-color: var(--v-gold);
    color: var(--v-gold);
}
.jaminan-pill i { font-size: 14px; }

/* ── Drop zone hover ── */
#dropZoneJaminan:hover { border-color: var(--v-gold); }
#dropZoneJaminan.drag-over {
    border-color: var(--v-gold);
    background: rgba(201,168,76,.05);
}

/* ── Customer search dropdown ── */
.customer-option {
    padding: 10px 12px;
    cursor: pointer;
    border-bottom: 1px solid var(--v-border);
    font-size: 13px;
    background: #0a0a0a;
    transition: background .1s;
}
.customer-option:hover { background: #1a1a1a; }
.customer-option:last-child { border-bottom: none; }
.dropdown-wrap {
    background: #0a0a0a;
    border: 1px solid var(--v-border);
    border-radius: 8px;
    overflow: hidden;
    position: absolute;
    width: 100%;
    top: 4px;
    box-shadow: 0 8px 24px rgba(0,0,0,.5);
    max-height: 200px;
    overflow-y: auto;
    z-index: 200;
}

/* ── Custom Select ── */
.custom-select-wrap { position: relative; }
.custom-select-trigger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 12px;
    background: #0a0a0a;
    border: 1px solid var(--v-border);
    border-radius: 8px;
    cursor: pointer;
    font-size: 13px;
    color: var(--v-white);
    transition: border-color .15s;
    user-select: none;
    min-height: 40px;
}
.custom-select-trigger:hover { border-color: var(--v-gold); }
.custom-select-wrap.open .custom-select-trigger {
    border-color: var(--v-gold);
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}
.csd-chevron { transition: transform .2s; color: var(--v-muted); font-size: 14px; flex-shrink: 0; }
.custom-select-wrap.open .csd-chevron { transform: rotate(180deg); }
.custom-select-dropdown {
    display: none;
    position: absolute;
    top: 100%; left: 0; right: 0;
    background: #0a0a0a;
    border: 1px solid var(--v-gold);
    border-top: none;
    border-bottom-left-radius: 8px;
    border-bottom-right-radius: 8px;
    max-height: 240px;
    overflow-y: auto;
    z-index: 300;
    box-shadow: 0 8px 24px rgba(0,0,0,.5);
}
.custom-select-wrap.open .custom-select-dropdown { display: block; }
.custom-select-option {
    padding: 10px 12px;
    cursor: pointer;
    border-bottom: 1px solid var(--v-border);
    transition: background .1s;
    font-size: 13px;
}
.custom-select-option:last-child { border-bottom: none; }
.custom-select-option:hover { background: #1a1a1a; }
.custom-select-option.selected { background: rgba(201,168,76,.08); }

.custom-select-dropdown::-webkit-scrollbar,
.dropdown-wrap::-webkit-scrollbar { width: 4px; }
.custom-select-dropdown::-webkit-scrollbar-track,
.dropdown-wrap::-webkit-scrollbar-track { background: #0a0a0a; }
.custom-select-dropdown::-webkit-scrollbar-thumb,
.dropdown-wrap::-webkit-scrollbar-thumb { background: #333; border-radius: 2px; }

@media(max-width:900px){ .create-grid { grid-template-columns: 1fr !important; } }
</style>
@endpush

@push('scripts')
<script>
/* ─── Generic dropdown toggle ─────────────── */
function toggleDropdown(wrapId) {
    const wrap = document.getElementById(wrapId);
    const isOpen = wrap.classList.contains('open');
    document.querySelectorAll('.custom-select-wrap.open').forEach(el => el.classList.remove('open'));
    if (!isOpen) wrap.classList.add('open');
}
document.addEventListener('click', e => {
    if (!e.target.closest('.custom-select-wrap'))
        document.querySelectorAll('.custom-select-wrap.open').forEach(el => el.classList.remove('open'));
    if (!e.target.closest('#customerSearch') && !e.target.closest('#customerDropdown'))
        document.getElementById('customerDropdown').style.display = 'none';
});

/* ─── Jas dropdown ────────────────────────── */
let selectedJasData = { id:'', nama:'', ukuran:'', warna:'', harga:0 };

function selectJas(id, nama, ukuran, warna, harga) {
    selectedJasData = { id, nama, ukuran, warna, harga: parseFloat(harga) || 0 };
    document.getElementById('jasId').value = id;
    const label = document.getElementById('jasSelectLabel');
    if (id) {
        label.style.color = '';
        label.textContent = nama + ' — ' + ukuran + ' (Rp ' + selectedJasData.harga.toLocaleString('id') + '/hari)';
    } else {
        label.style.color = 'var(--v-muted)';
        label.textContent = '— Pilih jas —';
    }
    document.querySelectorAll('#jasSelectWrap .custom-select-option').forEach(el => el.classList.remove('selected'));
    if (id) {
        const match = document.querySelector('#jasSelectWrap .custom-select-option[data-id="' + id + '"]');
        if (match) match.classList.add('selected');
    }
    document.getElementById('jasSelectWrap').classList.remove('open');
    hitungTotal();
}

/* ─── Status Pembayaran dropdown ─────────── */
function selectStatus(value, label, icon, color) {
    document.getElementById('statusPembayaran').value = value;
    document.getElementById('statusSelectLabel').innerHTML =
        '<span style="display:inline-flex;align-items:center;gap:6px">' +
            '<i class="ti ' + icon + '" style="color:' + color + '"></i>' + label +
        '</span>';
    document.querySelectorAll('#statusSelectWrap .custom-select-option').forEach(el => el.classList.remove('selected'));
    const match = document.querySelector('#statusSelectWrap .custom-select-option[data-value="' + value + '"]');
    if (match) match.classList.add('selected');
    document.getElementById('statusSelectWrap').classList.remove('open');
}

/* ─── Restore old() values ────────────────── */
document.addEventListener('DOMContentLoaded', () => {
    const preselectJas = document.querySelector('#jasSelectWrap .custom-select-option[data-preselect="true"]');
    if (preselectJas) preselectJas.click();

    // Init pill jaminan aktif
    const jenisDefault = document.querySelector('input[name="jenis_jaminan"]:checked')?.value || 'ktp';
    switchJaminan(jenisDefault);
});

/* ─── Customer search ─────────────────────── */
let searchTimer;
document.getElementById('customerSearch').addEventListener('input', function() {
    clearTimeout(searchTimer);
    const q = this.value.trim();
    if (q.length < 2) { document.getElementById('customerDropdown').style.display = 'none'; return; }
    searchTimer = setTimeout(() => searchCustomer(q), 300);
});

async function searchCustomer(q) {
    const res  = await fetch('/customer/search?q=' + encodeURIComponent(q));
    const data = await res.json();
    const dd   = document.getElementById('customerDropdown');
    if (!data.length) {
        dd.innerHTML = '<div class="dropdown-wrap"><div class="customer-option" style="color:var(--v-muted)">Tidak ditemukan — <span style="color:var(--v-gold);cursor:pointer" onclick="openNewCustomer()">tambah baru</span></div></div>';
    } else {
        dd.innerHTML = '<div class="dropdown-wrap">' + data.map(c =>
            '<div class="customer-option" onclick=\'selectCustomer(' + JSON.stringify(c) + ')\'>' +
                '<div style="font-weight:500">' + c.nama + '</div>' +
                '<div style="font-size:11px;color:var(--v-muted)">' + c.no_hp + '</div>' +
            '</div>'
        ).join('') + '</div>';
    }
    dd.style.display = 'block';
}

function selectCustomer(c) {
    document.getElementById('customerId').value = c.id;
    document.getElementById('customerSearch').value = c.nama;
    document.getElementById('customerDropdown').style.display = 'none';
    document.getElementById('customerAvatar').textContent = c.nama.split(' ').slice(0,2).map(w=>w[0]).join('').toUpperCase();
    document.getElementById('customerName').textContent  = c.nama;
    document.getElementById('customerPhone').textContent = c.no_hp;
    document.getElementById('customerSelected').style.display = 'flex';
    updatePreview();
}

function clearCustomer() {
    document.getElementById('customerId').value = '';
    document.getElementById('customerSearch').value = '';
    document.getElementById('customerSelected').style.display = 'none';
}

function openNewCustomer() {
    document.getElementById('customerDropdown').style.display = 'none';
    document.getElementById('modalCustomer').classList.add('open');
}

function closeModal(id) { document.getElementById(id).classList.remove('open'); }

async function simpanCustomer() {
    const payload = {
        nama:   document.getElementById('newNama').value,
        no_hp:  document.getElementById('newHp').value,
        email:  document.getElementById('newEmail').value,
        alamat: document.getElementById('newAlamat').value,
        _token: document.querySelector('meta[name="csrf-token"]').content
    };
    const res  = await fetch('/customer', { method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json'}, body:JSON.stringify(payload) });
    const data = await res.json();
    if (data.success) { selectCustomer(data.customer); closeModal('modalCustomer'); }
}

/* ─── Jaminan Pills ───────────────────────── */
const jaminanLabels = {
    ktp:     { label: 'KTP',  icon: 'ti-id-badge-2'      },
    sim:     { label: 'SIM',  icon: 'ti-license'          },
    lainnya: { label: 'Lain', icon: 'ti-file-description' },
};

function switchJaminan(jenis) {
    document.querySelectorAll('.jaminan-pill').forEach(el => el.classList.remove('active'));
    const pill = document.getElementById('pill-' + jenis);
    if (pill) pill.classList.add('active');

    const radio = document.querySelector('input[name="jenis_jaminan"][value="' + jenis + '"]');
    if (radio) radio.checked = true;

    const info = jaminanLabels[jenis] || jaminanLabels.lainnya;
    document.getElementById('labelFotoJaminan').textContent = info.label;

    const icon = document.querySelector('#dropPreviewJaminan .ti');
    if (icon) { icon.className = 'ti ' + info.icon; icon.style.fontSize = '28px'; icon.style.color = 'var(--v-muted)'; }

    // Tampilkan field keterangan hanya untuk "lainnya"
    document.getElementById('groupKeterangan').style.display = jenis === 'lainnya' ? '' : 'none';
}

/* ─── Upload preview jaminan ─────────────── */
function previewJaminan(input) {
    if (!input.files || !input.files[0]) return;
    const file   = input.files[0];
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('dropZoneJaminan').style.display = 'none';
        const uploaded = document.getElementById('jaminanUploaded');
        document.getElementById('jaminanThumb').src            = e.target.result;
        document.getElementById('jaminanFileName').textContent = file.name;
        uploaded.style.display = 'flex';
    };
    reader.readAsDataURL(file);
}

function hapusJaminan() {
    document.getElementById('fotoJaminanInput').value         = '';
    document.getElementById('jaminanUploaded').style.display  = 'none';
    document.getElementById('dropZoneJaminan').style.display  = '';
}

// Drag & drop jaminan
const dzJaminan = document.getElementById('dropZoneJaminan');
dzJaminan.addEventListener('dragover',  e => { e.preventDefault(); dzJaminan.classList.add('drag-over'); });
dzJaminan.addEventListener('dragleave', () => dzJaminan.classList.remove('drag-over'));
dzJaminan.addEventListener('drop', e => {
    e.preventDefault();
    dzJaminan.classList.remove('drag-over');
    const input = document.getElementById('fotoJaminanInput');
    input.files = e.dataTransfer.files;
    previewJaminan(input);
});

/* ─── Preview & total ─────────────────────── */
function hitungTotal() {
    const tgl1 = document.getElementById('tglSewa').value;
    const tgl2 = document.getElementById('tglKembali').value;
    if (tgl1 && tgl2) {
        const diff = Math.ceil((new Date(tgl2) - new Date(tgl1)) / 86400000);
        if (diff > 0) { updatePreview(diff); return; }
    }
    updatePreview(1);
}

function updatePreview(durasi) {
    if (!selectedJasData.id) return;
    const harga    = selectedJasData.harga;
    const d        = durasi || 1;
    const total    = harga * d;
    const tgl1     = document.getElementById('tglSewa').value;
    const tgl2     = document.getElementById('tglKembali').value;
    const custName = document.getElementById('customerName').textContent || '—';
    const jenis    = document.querySelector('input[name="jenis_jaminan"]:checked')?.value || '—';

    document.getElementById('previewContent').innerHTML =
        '<div style="padding:12px;background:rgba(201,168,76,.05);border:1px solid rgba(201,168,76,.15);border-radius:10px;margin-bottom:14px">' +
            '<div style="font-size:10px;color:var(--v-muted);margin-bottom:6px">PREVIEW INVOICE</div>' +
            '<div style="display:flex;flex-direction:column;gap:5px;font-size:12px">' +
                '<div style="display:flex;justify-content:space-between"><span style="color:var(--v-muted)">Customer</span><span style="color:var(--v-white)">' + custName + '</span></div>' +
                '<div style="display:flex;justify-content:space-between"><span style="color:var(--v-muted)">Jas</span><span style="color:var(--v-white)">' + selectedJasData.nama + ' (' + selectedJasData.ukuran + ')</span></div>' +
                '<div style="display:flex;justify-content:space-between"><span style="color:var(--v-muted)">Tgl Sewa</span><span style="color:var(--v-white)">' + (tgl1||'—') + '</span></div>' +
                '<div style="display:flex;justify-content:space-between"><span style="color:var(--v-muted)">Tgl Kembali</span><span style="color:var(--v-white)">' + (tgl2||'—') + '</span></div>' +
                '<div style="display:flex;justify-content:space-between"><span style="color:var(--v-muted)">Durasi</span><span style="color:var(--v-white)">' + d + ' hari</span></div>' +
                '<div style="height:1px;background:var(--v-border);margin:4px 0"></div>' +
                '<div style="display:flex;justify-content:space-between"><span style="color:var(--v-muted)">Harga/Hari</span><span style="color:var(--v-white)">Rp ' + harga.toLocaleString('id') + '</span></div>' +
                '<div style="display:flex;justify-content:space-between"><span style="font-weight:600;color:var(--v-white)">TOTAL</span><span style="font-size:15px;font-weight:700;color:var(--v-gold)">Rp ' + total.toLocaleString('id') + '</span></div>' +
                '<div style="height:1px;background:var(--v-border);margin:4px 0"></div>' +
                '<div style="display:flex;justify-content:space-between"><span style="color:var(--v-muted)">Jaminan</span><span style="color:var(--v-white);text-transform:uppercase">' + jenis + '</span></div>' +
            '</div>' +
        '</div>' +
        '<div style="text-align:center;padding:14px;background:#111;border-radius:10px">' +
            '<div style="font-size:11px;color:var(--v-muted);margin-bottom:8px">QR Code akan digenerate setelah submit</div>' +
            '<div style="font-size:28px">🔲</div>' +
            '<div style="font-size:10px;color:rgba(154,152,144,.4);margin-top:4px">VS-YYYY-XXXX</div>' +
        '</div>';
}
</script>
@endpush