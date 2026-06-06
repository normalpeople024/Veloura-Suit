@extends('layouts.app')
@section('title','QR Scanner')
@section('page-title','QR Scanner')
@section('breadcrumb','Scan QR code customer')

@section('content')

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;max-width:900px" class="scanner-grid">

    {{-- Left: Scanner --}}
    <div class="card" style="padding:0;overflow:hidden">
        <div style="padding:16px 20px;border-bottom:1px solid var(--v-border)">
            <div class="card-title">Kamera QR Scanner</div>
            <div class="card-sub">Arahkan kamera ke QR Code penyewa</div>
        </div>

        {{-- Camera viewfinder --}}
        <div style="position:relative;background:#0A0A0A;min-height:260px;display:flex;align-items:center;justify-content:center">
            <div id="qr-reader" style="width:100%"></div>

            {{-- Overlay corners --}}
            <div id="scanOverlay" style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;pointer-events:none">
                <div style="position:relative;width:140px;height:140px">
                    <div style="position:absolute;top:0;left:0;width:20px;height:20px;border-top:3px solid var(--v-gold);border-left:3px solid var(--v-gold);border-radius:4px 0 0 0"></div>
                    <div style="position:absolute;top:0;right:0;width:20px;height:20px;border-top:3px solid var(--v-gold);border-right:3px solid var(--v-gold);border-radius:0 4px 0 0"></div>
                    <div style="position:absolute;bottom:0;left:0;width:20px;height:20px;border-bottom:3px solid var(--v-gold);border-left:3px solid var(--v-gold);border-radius:0 0 0 4px"></div>
                    <div style="position:absolute;bottom:0;right:0;width:20px;height:20px;border-bottom:3px solid var(--v-gold);border-right:3px solid var(--v-gold);border-radius:0 0 4px 0"></div>
                    <div id="scanLine" style="position:absolute;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,var(--v-gold),transparent);animation:scanline 2s linear infinite"></div>
                </div>
                <div style="font-size:12px;color:rgba(154,152,144,.7)">Memuat kamera...</div>
            </div>
        </div>

        {{-- Manual input --}}
        <div style="padding:14px 16px;border-top:1px solid var(--v-border)">
            <div style="font-size:11px;color:var(--v-muted);margin-bottom:8px">Atau masukkan kode QR secara manual:</div>
            <div style="display:flex;gap:8px">
                <input type="text" id="manualQr" class="form-control"
                       placeholder="Kode QR (contoh: ABCD1234EFGH)"
                       style="font-family:monospace;font-size:12px">
                <button class="btn btn-gold" onclick="scanManual()">
                    <i class="ti ti-search"></i> Cari
                </button>
            </div>
        </div>
    </div>

    {{-- Right: Result --}}
    <div class="card" style="padding:0;overflow:hidden">
        <div style="padding:16px 20px;border-bottom:1px solid var(--v-border)">
            <div class="card-title">Hasil Scan</div>
            <div class="card-sub">Data customer akan tampil di sini</div>
        </div>

        <div id="scanResultWrap" style="padding:16px">

            {{-- Empty state --}}
            <div id="resultEmpty" class="empty-state">
                <div class="empty-icon"><i class="ti ti-qrcode"></i></div>
                <div class="empty-title">Belum ada scan</div>
                <div class="empty-sub">Scan QR code untuk melihat data customer</div>
            </div>

            {{-- Loading --}}
            <div id="resultLoading" style="display:none;text-align:center;padding:40px">
                <div style="font-size:28px;animation:spin 1s linear infinite;display:inline-block">
                    <i class="ti ti-loader"></i>
                </div>
                <div style="font-size:12px;color:var(--v-muted);margin-top:8px">Mencari data...</div>
            </div>

            {{-- Error --}}
            <div id="resultError" style="display:none">
                <div class="alert alert-error">
                    <i class="ti ti-alert-circle"></i>
                    <span id="errorMsg">QR tidak ditemukan</span>
                </div>
                <button class="btn btn-outline btn-sm" style="margin-top:8px;width:100%" onclick="resetScan()">
                    <i class="ti ti-refresh"></i> Scan Lagi
                </button>
            </div>

            {{-- Success result --}}
            <div id="resultData" style="display:none">

                {{-- Customer info --}}
                <div style="padding:12px;background:rgba(201,168,76,.07);border:1px solid rgba(201,168,76,.2);border-radius:10px;margin-bottom:14px">
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px">
                        <div id="resAvatar" style="width:42px;height:42px;border-radius:50%;background:rgba(201,168,76,.1);border:2px solid rgba(201,168,76,.3);display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:var(--v-gold);flex-shrink:0"></div>
                        <div>
                            <div id="resName" style="font-size:15px;font-weight:600;color:var(--v-white)"></div>
                            <div id="resPhone" style="font-size:12px;color:var(--v-muted)"></div>
                            <div style="margin-top:4px;display:flex;gap:5px" id="resBadges"></div>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;font-size:12px">
                        <div style="background:rgba(255,255,255,.04);border-radius:7px;padding:8px">
                            <div style="color:var(--v-muted);font-size:10px">Invoice</div>
                            <div id="resInvoice" style="color:var(--v-gold);font-family:monospace;margin-top:2px"></div>
                        </div>
                        <div style="background:rgba(255,255,255,.04);border-radius:7px;padding:8px">
                            <div style="color:var(--v-muted);font-size:10px">Jas</div>
                            <div id="resJas" style="color:var(--v-white);margin-top:2px"></div>
                        </div>
                        <div style="background:rgba(255,255,255,.04);border-radius:7px;padding:8px">
                            <div style="color:var(--v-muted);font-size:10px">Tgl Sewa</div>
                            <div id="resTglSewa" style="color:var(--v-white);margin-top:2px"></div>
                        </div>
                        <div style="background:rgba(255,255,255,.04);border-radius:7px;padding:8px">
                            <div style="color:var(--v-muted);font-size:10px">Tgl Kembali</div>
                            <div id="resTglKembali" style="color:var(--v-white);margin-top:2px"></div>
                        </div>
                        <div style="background:rgba(255,255,255,.04);border-radius:7px;padding:8px;grid-column:1/-1">
                            <div style="color:var(--v-muted);font-size:10px">Total</div>
                            <div id="resTotal" style="color:var(--v-gold);font-size:15px;font-weight:700;margin-top:2px"></div>
                        </div>
                    </div>

                    <div id="alertTerlambat" style="display:none;margin-top:10px;padding:8px 10px;background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.2);border-radius:7px;font-size:12px;color:#F87171">
                        <i class="ti ti-alert-triangle"></i> Customer terlambat! Denda: <span id="resDenda"></span>
                    </div>
                </div>

                {{-- Action buttons --}}
                <div id="actionButtons" style="display:grid;grid-template-columns:1fr 1fr;gap:8px"></div>

                {{-- Scan lagi --}}
                <button class="btn btn-outline btn-sm" style="margin-top:10px;width:100%" onclick="resetScan()">
                    <i class="ti ti-refresh"></i> Scan Lagi
                </button>

            </div>
        </div>
    </div>
</div>

{{-- ── Modal: Konfirmasi Kembali + Catatan Kondisi ── --}}
<div class="modal-backdrop" id="modalKembali">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title"><i class="ti ti-package-import"></i> Konfirmasi Pengembalian</div>
            <button type="button" onclick="closeModalKembali()"
                    style="background:none;border:none;color:var(--v-muted);font-size:20px;cursor:pointer">
                <i class="ti ti-x"></i>
            </button>
        </div>
        <form id="formKembali" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Status Pembayaran *</label>
                    <select name="status_pembayaran" class="form-control" required
                            style="background-color:#1c1c2e;color:#f0f0f0;border:1px solid #3a3a5c">
                        <option value="lunas"       style="background:#1c1c2e">Lunas</option>
                        <option value="dp"          style="background:#1c1c2e">DP / Uang Muka</option>
                        <option value="belum_lunas" style="background:#1c1c2e">Belum Lunas</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">
                        Catatan Kondisi Jas
                        <span style="font-size:10px;color:var(--v-muted);font-weight:400">(opsional — isi jika ada kerusakan atau keterangan khusus)</span>
                    </label>
                    <textarea
                        name="catatan_kembali"
                        class="form-control"
                        rows="3"
                        placeholder="Contoh: Terdapat sobekan kecil di bagian lengan kiri, kancing hilang 1..."
                        style="font-size:13px;resize:vertical"></textarea>
                </div>
                <div id="dendaInfo" style="display:none;padding:10px 12px;background:rgba(239,68,68,.07);border:1px solid rgba(239,68,68,.2);border-radius:8px;font-size:12px;color:#F87171">
                    <i class="ti ti-alert-triangle"></i>
                    <span id="dendaInfoText"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModalKembali()">Batal</button>
                <button type="submit" class="btn btn-success">
                    <i class="ti ti-package-import"></i> Konfirmasi Kembali
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── Modal: Masuk Laundry ── --}}
<div class="modal-backdrop" id="modalLaundry">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title"><i class="ti ti-wash-machine"></i> Masuk Laundry</div>
            <button type="button" onclick="closeModal()"
                    style="background:none;border:none;color:var(--v-muted);font-size:20px;cursor:pointer">
                <i class="ti ti-x"></i>
            </button>
        </div>
        <form id="formLaundry" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Estimasi Selesai *</label>
                    <input type="date" name="estimasi_selesai" class="form-control" required
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Laundry</label>
                    <input type="text" name="nama_laundry" class="form-control" placeholder="Nama tempat laundry">
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="2"
                              placeholder="Kondisi jas, catatan khusus..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-gold">
                    <i class="ti ti-wash-machine"></i> Masuk Laundry
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
@keyframes scanline {
    0%   { top: 0; }
    100% { top: 100%; }
}
@keyframes spin {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
}

#qr-reader video { border-radius: 0 !important; }
#qr-reader { background: #0A0A0A; }

.action-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    padding: 12px 8px;
    border-radius: 10px;
    cursor: pointer;
    border: none;
    font-size: 11px;
    font-weight: 500;
    font-family: inherit;
    transition: all .15s;
    text-align: center;
    line-height: 1.3;
}

.action-btn i       { font-size: 22px; }
.btn-take           { background: rgba(34,197,94,.1);  color: #4ADE80; border: 1px solid rgba(34,197,94,.2); }
.btn-return         { background: rgba(59,130,246,.1);  color: #60A5FA; border: 1px solid rgba(59,130,246,.2); }
.btn-laundry        { background: rgba(245,158,11,.1);  color: #FCD34D; border: 1px solid rgba(245,158,11,.2); }
.btn-take:hover     { background: rgba(34,197,94,.2); }
.btn-return:hover   { background: rgba(59,130,246,.2); }
.btn-laundry:hover  { background: rgba(245,158,11,.2); }

.info-only-box {
    grid-column: 1/-1;
    text-align: center;
    padding: 16px;
    font-size: 12px;
    color: var(--v-muted);
    background: rgba(255,255,255,.02);
    border: 1px solid var(--v-border);
    border-radius: 10px;
}

select.form-control option { background-color: #1c1c2e; color: #f0f0f0; }

@media(max-width:768px) { .scanner-grid { grid-template-columns: 1fr !important; } }
</style>
@endpush

@push('scripts')
<script>
const USER_ROLE = '{{ auth()->user()->role }}';
const IS_CS     = USER_ROLE === 'cs';
const IS_ADMIN  = USER_ROLE === 'admin' || USER_ROLE === 'super_admin';

let currentTransaksiId  = null;
let currentTransaksiData = null;
let html5QrCode         = null;

// ── Start camera scanner ──
document.addEventListener('DOMContentLoaded', () => {
    html5QrCode = new Html5Qrcode("qr-reader");

    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: { width: 200, height: 200 } },
        (decodedText) => {
            const code = decodedText.split('|')[0];
            doScan(code);
            html5QrCode.pause();
        },
        () => {}
    ).then(() => {
        document.getElementById('scanOverlay').style.display = 'none';
    }).catch(() => {
        document.getElementById('scanOverlay').querySelector('div:last-child').textContent =
            'Kamera tidak tersedia — gunakan input manual';
    });
});

function scanManual() {
    const code = document.getElementById('manualQr').value.trim();
    if (!code) return;
    doScan(code);
}

async function doScan(code) {
    showState('loading');
    try {
        const res  = await fetch('{{ route("scanner.scan") }}', {
            method : 'POST',
            headers: {
                'Content-Type' : 'application/json',
                'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ qr_code: code }),
        });

        const data = await res.json();

        if (!data.success) {
            showState('error');
            document.getElementById('errorMsg').textContent = data.message;
            if (html5QrCode) html5QrCode.resume();
            return;
        }

        renderResult(data.transaksi);

    } catch (e) {
        showState('error');
        document.getElementById('errorMsg').textContent = 'Gagal terhubung ke server.';
        if (html5QrCode) html5QrCode.resume();
    }
}

function renderResult(t) {
    currentTransaksiId   = t.id;
    currentTransaksiData = t;

    document.getElementById('resAvatar').textContent     = t.customer.initials;
    document.getElementById('resName').textContent       = t.customer.nama;
    document.getElementById('resPhone').textContent      = t.customer.no_hp;
    document.getElementById('resInvoice').textContent    = t.no_invoice;
    document.getElementById('resJas').textContent        = t.jas.nama + (t.jas.ukuran ? ' (' + t.jas.ukuran + ')' : '');
    document.getElementById('resTglSewa').textContent    = t.tanggal_sewa;
    document.getElementById('resTglKembali').textContent = t.tanggal_kembali;
    document.getElementById('resTotal').textContent      = t.total_harga;

    // Badges
    const statusMap = {
        menunggu_ambil : ['badge-menunggu',    'Menunggu Ambil'],
        dipinjam       : ['badge-dipinjam',     'Dipinjam'],
        dikembalikan   : ['badge-dikembalikan', 'Dikembalikan'],
        dibatalkan     : ['badge-dibatalkan',   'Dibatalkan'],
    };
    const payMap = {
        lunas       : 'badge-lunas',
        belum_lunas : 'badge-belum-lunas',
        dp          : 'badge-dp',
    };
    const [sc, sl] = statusMap[t.status] || ['', t.status];
    document.getElementById('resBadges').innerHTML = `
        <span class="badge ${sc}">${sl}</span>
        <span class="badge ${payMap[t.status_pembayaran] || ''}">${t.status_pembayaran.replace('_',' ')}</span>
    `;

    // Denda alert
    if (t.is_terlambat) {
        document.getElementById('alertTerlambat').style.display = 'block';
        document.getElementById('resDenda').textContent = 'Rp ' + Number(t.denda).toLocaleString('id');
    } else {
        document.getElementById('alertTerlambat').style.display = 'none';
    }

    // ── Tombol aksi ──
    let btns = '';

    if (IS_CS) {
        if (t.status === 'menunggu_ambil') {
            // ✅ Hanya tampilkan tombol ambil saat status menunggu_ambil
            btns = `
                <button class="action-btn btn-take" style="grid-column:1/-1"
                        onclick="konfirmasiAmbil()">
                    <i class="ti ti-package"></i>
                    Konfirmasi Pengambilan
                </button>`;

        } else if (t.status === 'dipinjam') {
            // ✅ Hanya tampilkan tombol kembali saat status dipinjam
            btns = `
                <button class="action-btn btn-return"
                        onclick="openModalKembali()">
                    <i class="ti ti-package-import"></i>
                    Konfirmasi Kembali
                </button>
                <button class="action-btn btn-laundry"
                        onclick="openLaundry()">
                    <i class="ti ti-wash-machine"></i>
                    Masuk Laundry
                </button>`;

        } else if (t.status === 'dikembalikan') {
            btns = `
                <button class="action-btn btn-laundry" style="grid-column:1/-1"
                        onclick="openLaundry()">
                    <i class="ti ti-wash-machine"></i>
                    Masuk Laundry
                </button>`;

        } else {
            btns = `
                <div class="info-only-box">
                    <i class="ti ti-circle-x" style="font-size:22px;color:#F87171;display:block;margin-bottom:6px"></i>
                    Transaksi dibatalkan
                </div>`;
        }

    } else {
        // Admin / owner — hanya lihat info
        if (t.status === 'menunggu_ambil' || t.status === 'dipinjam') {
            btns = `
                <div class="info-only-box">
                    <i class="ti ti-info-circle" style="font-size:22px;color:var(--v-gold);display:block;margin-bottom:6px"></i>
                    <div style="font-weight:500;color:var(--v-white);margin-bottom:4px">Transaksi Aktif</div>
                    <div>Konfirmasi pengambilan/pengembalian hanya bisa dilakukan oleh <strong style="color:var(--v-gold)">CS</strong></div>
                </div>`;

        } else if (t.status === 'dikembalikan') {
            btns = `
                <div class="info-only-box">
                    <i class="ti ti-circle-check" style="font-size:22px;color:#4ADE80;display:block;margin-bottom:6px"></i>
                    <div style="color:#4ADE80;font-weight:500">Jas sudah dikembalikan</div>
                </div>`;

        } else {
            btns = `
                <div class="info-only-box">
                    <i class="ti ti-circle-x" style="font-size:22px;color:#F87171;display:block;margin-bottom:6px"></i>
                    Transaksi dibatalkan
                </div>`;
        }
    }

    document.getElementById('actionButtons').innerHTML = btns;
    showState('data');
}

// ── Konfirmasi Ambil — langsung submit tanpa modal ──
function konfirmasiAmbil() {
    if (!currentTransaksiId || !IS_CS) return;

    const form = document.createElement('form');
    form.method  = 'POST';
    form.action  = `/scanner/${currentTransaksiId}/ambil`;
    form.innerHTML = `<input type="hidden" name="_token"
                             value="${document.querySelector('meta[name="csrf-token"]').content}">`;
    document.body.appendChild(form);
    form.submit();
}

// ── Buka Modal Konfirmasi Kembali ──
function openModalKembali() {
    if (!currentTransaksiId || !IS_CS) return;

    const t = currentTransaksiData;

    // Set action form
    document.getElementById('formKembali').action = `/scanner/${currentTransaksiId}/kembali`;

    // Reset textarea
    document.querySelector('#formKembali textarea[name="catatan_kembali"]').value = '';

    // Set status pembayaran sesuai data saat ini
    const sel = document.querySelector('#formKembali select[name="status_pembayaran"]');
    if (sel && t.status_pembayaran) {
        sel.value = t.status_pembayaran;
    }

    // Tampilkan info denda jika terlambat
    const dendaInfo = document.getElementById('dendaInfo');
    if (t.is_terlambat && t.denda > 0) {
        document.getElementById('dendaInfoText').textContent =
            'Customer terlambat! Denda yang akan dikenakan: Rp ' +
            Number(t.denda).toLocaleString('id');
        dendaInfo.style.display = 'block';
    } else {
        dendaInfo.style.display = 'none';
    }

    document.getElementById('modalKembali').classList.add('open');
}

function closeModalKembali() {
    document.getElementById('modalKembali').classList.remove('open');
}

// ── Buka Modal Laundry ──
function openLaundry() {
    if (!currentTransaksiId || !IS_CS) return;
    document.getElementById('formLaundry').action = `/scanner/${currentTransaksiId}/laundry`;
    document.getElementById('modalLaundry').classList.add('open');
}

function closeModal() {
    document.getElementById('modalLaundry').classList.remove('open');
}

function resetScan() {
    currentTransaksiId   = null;
    currentTransaksiData = null;
    document.getElementById('manualQr').value = '';
    showState('empty');
    if (html5QrCode) {
        try { html5QrCode.resume(); } catch (e) {}
    }
}

function showState(state) {
    document.getElementById('resultEmpty').style.display   = state === 'empty'   ? 'block' : 'none';
    document.getElementById('resultLoading').style.display = state === 'loading' ? 'block' : 'none';
    document.getElementById('resultError').style.display   = state === 'error'   ? 'block' : 'none';
    document.getElementById('resultData').style.display    = state === 'data'    ? 'block' : 'none';
}
</script>
@endpush 