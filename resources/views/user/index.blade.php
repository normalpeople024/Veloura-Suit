@extends('layouts.app')
@section('title','Manajemen User')
@section('page-title','Manajemen User')
@section('breadcrumb','Kelola akun pengguna sistem')

@section('content')

{{-- Flash Message --}}
@if(session('success'))
<div style="background:rgba(74,222,128,.08);border:1px solid rgba(74,222,128,.2);border-radius:10px;padding:12px 16px;margin-bottom:16px;display:flex;align-items:center;gap:10px;font-size:13px;color:#4ADE80">
    <i class="ti ti-circle-check-filled"></i> {{ session('success') }}
</div>
@endif
@if(session('error'))
<div style="background:rgba(248,113,113,.08);border:1px solid rgba(248,113,113,.2);border-radius:10px;padding:12px 16px;margin-bottom:16px;display:flex;align-items:center;gap:10px;font-size:13px;color:#F87171">
    <i class="ti ti-circle-x-filled"></i> {{ session('error') }}
</div>
@endif

{{-- Stats --}}
<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">
    <div class="card card-sm" style="flex:1;min-width:90px;text-align:center">
        <div style="font-size:20px;font-weight:700;color:#4ADE80">{{ $stats['total'] }}</div>
        <div style="font-size:11px;color:var(--v-muted)">Total User</div>
    </div>
    <div class="card card-sm" style="flex:1;min-width:90px;text-align:center">
        <div style="font-size:20px;font-weight:700;color:#C084FC">{{ $stats['owner'] ?? 0 }}</div>
        <div style="font-size:11px;color:var(--v-muted)">Owner</div>
    </div>
    <div class="card card-sm" style="flex:1;min-width:90px;text-align:center">
        <div style="font-size:20px;font-weight:700;color:var(--v-gold)">{{ $stats['admin'] }}</div>
        <div style="font-size:11px;color:var(--v-muted)">Admin</div>
    </div>
    <div class="card card-sm" style="flex:1;min-width:90px;text-align:center">
        <div style="font-size:20px;font-weight:700;color:#60A5FA">{{ $stats['cs'] }}</div>
        <div style="font-size:11px;color:var(--v-muted)">CS</div>
    </div>
    <div class="card card-sm" style="flex:1;min-width:90px;text-align:center">
        <div style="font-size:20px;font-weight:700;color:#9CA3AF">{{ $stats['nonaktif'] }}</div>
        <div style="font-size:11px;color:var(--v-muted)">Non-Aktif</div>
    </div>
</div>

{{-- Toolbar --}}
<div class="card" style="margin-bottom:16px;padding:14px">
    <form method="GET" action="{{ route('user.index') }}">
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
            <div class="search-wrap" style="flex:1;min-width:180px">
                <i class="ti ti-search search-icon"></i>
                <input type="text" name="search" class="form-control"
                       placeholder="Cari nama atau email..."
                       value="{{ request('search') }}">
            </div>
            <select name="role" class="form-control" style="width:auto">
                <option value="">Semua Role</option>
                <option value="owner" {{ request('role')=='owner'?'selected':'' }}>Owner</option>
                <option value="admin" {{ request('role')=='admin'?'selected':'' }}>Admin</option>
                <option value="cs"    {{ request('role')=='cs'?'selected':'' }}>CS</option>
            </select>
            <select name="status" class="form-control" style="width:auto">
                <option value="">Semua Status</option>
                <option value="1" {{ request('status')==='1'?'selected':'' }}>Aktif</option>
                <option value="0" {{ request('status')==='0'?'selected':'' }}>Non-Aktif</option>
            </select>
            <button type="submit" class="btn btn-outline">
                <i class="ti ti-filter"></i> Filter
            </button>
            @if(request()->hasAny(['search','role','status']))
                <a href="{{ route('user.index') }}" class="btn btn-outline" style="color:var(--v-muted)">
                    <i class="ti ti-x"></i>
                </a>
            @endif
            <button type="button" onclick="openModal('modalTambahUser')" class="btn btn-gold">
                <i class="ti ti-plus"></i> Tambah User
            </button>
        </div>
    </form>
</div>

{{-- Tabel --}}
@if($users->isEmpty())
<div class="card">
    <div class="empty-state">
        <div class="empty-icon"><i class="ti ti-users-off"></i></div>
        <div class="empty-title">Tidak ada user ditemukan</div>
        <div class="empty-sub">Coba ubah filter atau tambah user baru</div>
        <button type="button" onclick="openModal('modalTambahUser')"
                class="btn btn-gold" style="margin-top:16px">
            <i class="ti ti-plus"></i> Tambah User
        </button>
    </div>
</div>
@else
<div class="card" style="margin-bottom:16px">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $index => $user)
                <tr>
                    <td style="font-size:12px;color:var(--v-muted)">
                        {{ $users->firstItem() + $index }}
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            {{-- Avatar warna berbeda per role --}}
                            @php
                                $avatarColor = match($user->role) {
                                    'owner','super_admin' => 'rgba(192,132,252,.1)',
                                    'admin'               => 'rgba(201,168,76,.1)',
                                    default               => 'rgba(96,165,250,.1)',
                                };
                                $avatarBorder = match($user->role) {
                                    'owner','super_admin' => 'rgba(192,132,252,.25)',
                                    'admin'               => 'rgba(201,168,76,.2)',
                                    default               => 'rgba(96,165,250,.2)',
                                };
                                $avatarText = match($user->role) {
                                    'owner','super_admin' => '#C084FC',
                                    'admin'               => 'var(--v-gold)',
                                    default               => '#60A5FA',
                                };
                            @endphp
                            <div style="width:32px;height:32px;border-radius:50%;background:{{ $avatarColor }};border:1px solid {{ $avatarBorder }};display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:{{ $avatarText }};flex-shrink:0">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span style="font-size:13px;font-weight:500;color:var(--v-white)">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td style="font-size:12px;color:var(--v-muted)">{{ $user->email }}</td>
                    <td>
                        @if(in_array($user->role, ['owner','super_admin']))
                            <span class="badge badge-owner">
                                <i class="ti ti-crown-filled" style="font-size:10px"></i> Owner
                            </span>
                        @elseif($user->role === 'admin')
                            <span class="badge badge-dipinjam">
                                <i class="ti ti-shield-filled" style="font-size:10px"></i> Admin
                            </span>
                        @else
                            <span class="badge badge-menunggu">
                                <i class="ti ti-headset" style="font-size:10px"></i> CS
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($user->is_active ?? true)
                            <span class="badge badge-dikembalikan">
                                <i class="ti ti-circle-filled" style="font-size:8px"></i> Aktif
                            </span>
                        @else
                            <span class="badge" style="background:rgba(107,114,128,.1);color:#9CA3AF;border:1px solid rgba(107,114,128,.2)">
                                <i class="ti ti-circle" style="font-size:8px"></i> Non-Aktif
                            </span>
                        @endif
                    </td>
                    <td style="font-size:12px;color:var(--v-muted)">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;justify-content:flex-end">

                            {{-- Sembunyikan aksi toggle & hapus untuk role owner --}}
                            @if(!in_array($user->role, ['owner','super_admin']))

                                {{-- Toggle Aktif --}}
                                <form action="{{ route('user.toggle', $user) }}" method="POST"
                                      onsubmit="return confirm('Ubah status user ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-outline btn-xs"
                                            title="{{ ($user->is_active ?? true) ? 'Non-aktifkan' : 'Aktifkan' }}"
                                            style="color:{{ ($user->is_active ?? true) ? '#FCD34D' : '#4ADE80' }}">
                                        <i class="ti ti-{{ ($user->is_active ?? true) ? 'player-pause' : 'player-play' }}"></i>
                                    </button>
                                </form>

                                {{-- Edit --}}
                                <button class="btn btn-outline btn-xs" title="Edit"
                                        onclick="openEditModal(
                                            '{{ $user->id }}',
                                            '{{ addslashes($user->name) }}',
                                            '{{ $user->email }}',
                                            '{{ $user->role }}'
                                        )">
                                    <i class="ti ti-pencil"></i>
                                </button>

                                {{-- Hapus --}}
                                <form action="{{ route('user.destroy', $user) }}" method="POST"
                                      onsubmit="return confirm('Hapus user {{ addslashes($user->name) }}? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline btn-xs"
                                            style="color:#F87171" title="Hapus">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>

                            @else
                                {{-- Owner: hanya tampilkan badge protected, tidak bisa diedit/hapus --}}
                                <span style="font-size:11px;color:var(--v-muted);padding:4px 8px;background:rgba(192,132,252,.06);border:1px solid rgba(192,132,252,.15);border-radius:6px;white-space:nowrap">
                                    <i class="ti ti-lock" style="font-size:10px"></i> Protected
                                </span>
                            @endif

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-top:1px solid var(--v-border)">
        <span style="font-size:12px;color:var(--v-muted)">
            Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} user
        </span>
        <div class="pagination">
            {{ $users->withQueryString()->links('vendor.pagination.custom') }}
        </div>
    </div>
    @endif
</div>
@endif

{{-- ============================================================ --}}
{{-- Modal Tambah User --}}
{{-- ============================================================ --}}
<div id="modalTambahUser" class="v-modal-backdrop" onclick="closeModalBackdrop(event,'modalTambahUser')">
    <div class="v-modal">
        <div class="v-modal-header">
            <div>
                <div style="font-size:15px;font-weight:600;color:var(--v-white)">Tambah User Baru</div>
                <div style="font-size:12px;color:var(--v-muted);margin-top:2px">Isi data pengguna baru</div>
            </div>
            <button type="button" onclick="closeModal('modalTambahUser')" class="v-modal-close">
                <i class="ti ti-x"></i>
            </button>
        </div>
        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            <div class="v-modal-body">
                <div class="v-field">
                    <label class="v-label">Nama Lengkap</label>
                    <input type="text" name="name"
                           class="v-input {{ $errors->has('name') ? 'v-input-error' : '' }}"
                           placeholder="Masukkan nama lengkap"
                           value="{{ old('name') }}" required>
                    @error('name')<div class="v-error-msg">{{ $message }}</div>@enderror
                </div>
                <div class="v-field">
                    <label class="v-label">Email</label>
                    <input type="email" name="email"
                           class="v-input {{ $errors->has('email') ? 'v-input-error' : '' }}"
                           placeholder="contoh@email.com"
                           value="{{ old('email') }}" required>
                    @error('email')<div class="v-error-msg">{{ $message }}</div>@enderror
                </div>
                <div class="v-field">
                    <label class="v-label">Role</label>
                    <select name="role" class="v-input v-select {{ $errors->has('role') ? 'v-input-error' : '' }}" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" {{ old('role')=='admin'?'selected':'' }}>Admin</option>
                        <option value="cs"    {{ old('role')=='cs'?'selected':'' }}>CS (Customer Service)</option>
                    </select>
                    @error('role')<div class="v-error-msg">{{ $message }}</div>@enderror
                </div>
                <div class="v-field">
                    <label class="v-label">Password</label>
                    <input type="password" name="password"
                           class="v-input {{ $errors->has('password') ? 'v-input-error' : '' }}"
                           placeholder="Minimal 8 karakter" required>
                    @error('password')<div class="v-error-msg">{{ $message }}</div>@enderror
                </div>
                <div class="v-field">
                    <label class="v-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                           class="v-input" placeholder="Ulangi password" required>
                </div>
            </div>
            <div class="v-modal-footer">
                <button type="button" onclick="closeModal('modalTambahUser')" class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-gold">
                    <i class="ti ti-plus"></i> Simpan User
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================ --}}
{{-- Modal Edit User --}}
{{-- ============================================================ --}}
<div id="modalEditUser" class="v-modal-backdrop" onclick="closeModalBackdrop(event,'modalEditUser')">
    <div class="v-modal">
        <div class="v-modal-header">
            <div>
                <div style="font-size:15px;font-weight:600;color:var(--v-white)">Edit User</div>
                <div style="font-size:12px;color:var(--v-muted);margin-top:2px">Ubah data pengguna</div>
            </div>
            <button type="button" onclick="closeModal('modalEditUser')" class="v-modal-close">
                <i class="ti ti-x"></i>
            </button>
        </div>
        <form id="formEditUser" method="POST">
            @csrf
            @method('PUT')
            <div class="v-modal-body">
                <div class="v-field">
                    <label class="v-label">Nama Lengkap</label>
                    <input type="text" name="name" id="editName" class="v-input"
                           placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="v-field">
                    <label class="v-label">Email</label>
                    <input type="email" name="email" id="editEmail" class="v-input"
                           placeholder="contoh@email.com" required>
                </div>
                <div class="v-field">
                    <label class="v-label">Role</label>
                    <select name="role" id="editRole" class="v-input v-select" required>
                        <option value="admin">Admin</option>
                        <option value="cs">CS (Customer Service)</option>
                    </select>
                </div>
                <div class="v-field">
                    <label class="v-label">
                        Password Baru
                        <span style="color:var(--v-muted);font-weight:400">(kosongkan jika tidak diubah)</span>
                    </label>
                    <input type="password" name="password" class="v-input"
                           placeholder="Minimal 8 karakter">
                </div>
            </div>
            <div class="v-modal-footer">
                <button type="button" onclick="closeModal('modalEditUser')" class="btn btn-outline">Batal</button>
                <button type="submit" class="btn btn-gold">
                    <i class="ti ti-check"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
/* ── Badge Owner ──────────────────────────────────── */
.badge-owner {
    background: rgba(192,132,252,.12);
    color: #C084FC;
    border: 1px solid rgba(192,132,252,.25);
}

/* ── Modal Backdrop ───────────────────────────────── */
.v-modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.65);
    backdrop-filter: blur(4px);
    z-index: 1000;
    align-items: center;
    justify-content: center;
}
.v-modal-backdrop.active { display: flex; }

/* ── Modal Box ────────────────────────────────────── */
.v-modal {
    background: var(--v-card);
    border: 1px solid var(--v-border);
    border-radius: 14px;
    width: 100%;
    max-width: 460px;
    animation: modalIn .2s ease;
    overflow: hidden;
}
@keyframes modalIn {
    from { opacity:0; transform:translateY(-16px) scale(.97); }
    to   { opacity:1; transform:translateY(0) scale(1); }
}

/* ── Modal Parts ──────────────────────────────────── */
.v-modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 20px 20px 16px;
    border-bottom: 1px solid var(--v-border);
}
.v-modal-close {
    background: rgba(255,255,255,.05);
    border: 1px solid var(--v-border);
    color: var(--v-muted);
    border-radius: 8px;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 14px;
    transition: all .15s;
}
.v-modal-close:hover { background:rgba(255,255,255,.1); color:var(--v-white); }
.v-modal-body   { padding: 20px; display: flex; flex-direction: column; gap: 14px; }
.v-modal-footer { padding: 16px 20px; border-top: 1px solid var(--v-border); display: flex; justify-content: flex-end; gap: 8px; }

/* ── Form Fields ──────────────────────────────────── */
.v-field  { display: flex; flex-direction: column; gap: 6px; }
.v-label  { font-size: 12px; font-weight: 600; color: var(--v-muted); }
.v-input  {
    background: rgba(255,255,255,.04);
    border: 1px solid var(--v-border);
    border-radius: 8px;
    padding: 9px 12px;
    font-size: 13px;
    color: var(--v-white);
    outline: none;
    transition: border-color .15s;
    width: 100%;
    box-sizing: border-box;
}
.v-input:focus        { border-color: var(--v-gold); }
.v-input-error        { border-color: #F87171 !important; }
.v-input::placeholder { color: var(--v-muted); }
.v-select option      { background: #1a1a1a; color: var(--v-white); }
.v-error-msg          { font-size: 11px; color: #F87171; }
</style>
@endpush

@push('scripts')
<script>
function openModal(id) {
    document.getElementById(id).classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeModal(id) {
    document.getElementById(id).classList.remove('active');
    document.body.style.overflow = '';
}
function closeModalBackdrop(e, id) {
    if (e.target === document.getElementById(id)) closeModal(id);
}
function openEditModal(id, name, email, role) {
    document.getElementById('formEditUser').action = '/user/' + id;
    document.getElementById('editName').value  = name;
    document.getElementById('editEmail').value = email;
    document.getElementById('editRole').value  = role;
    openModal('modalEditUser');
}

// Buka modal otomatis jika ada error validasi dari server
@if($errors->any())
    openModal('modalTambahUser');
@endif
</script>
@endpush