@extends('layouts.app')
@section('title','Customer')
@section('page-title','Data Customer')
@section('breadcrumb','Kelola data penyewa')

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

{{-- Toolbar --}}
<div class="card" style="margin-bottom:16px;padding:14px">
    <form method="GET" action="{{ route('customer.index') }}">
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
            <div class="search-wrap" style="flex:1;min-width:200px">
                <i class="ti ti-search search-icon"></i>
                <input type="text" name="search" class="form-control"
                       placeholder="Cari nama, HP, email..."
                       value="{{ request('search') }}">
            </div>
            <button type="submit" class="btn btn-outline">
                <i class="ti ti-filter"></i> Cari
            </button>
            @if(request('search'))
                <a href="{{ route('customer.index') }}" class="btn btn-outline" style="color:var(--v-muted)">
                    <i class="ti ti-x"></i>
                </a>
            @endif

            @if(!auth()->user()->isOwner())
            <button type="button" class="btn btn-gold" id="btnTambahCustomer" style="margin-left:auto">
                <i class="ti ti-plus"></i> Tambah Customer
            </button>
            @endif
        </div>
    </form>
</div>

{{-- Table --}}
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>No. HP</th>
                    <th>Email</th>
                    <th>Total Sewa</th>
                    <th>Terdaftar</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $c)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div style="width:34px;height:34px;border-radius:50%;background:rgba(201,168,76,.1);border:1px solid rgba(201,168,76,.2);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:var(--v-gold);flex-shrink:0">
                                {{ $c->initials }}
                            </div>
                            <div>
                                <div style="font-size:13px;font-weight:500;color:var(--v-white)">{{ $c->nama }}</div>
                                @if($c->alamat)
                                <div style="font-size:11px;color:var(--v-muted)">{{ Str::limit($c->alamat, 35) }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="font-size:13px">{{ $c->no_hp }}</td>
                    <td style="font-size:12px;color:var(--v-muted)">{{ $c->email ?? '—' }}</td>
                    <td>
                        <span class="badge badge-gold">{{ $c->transaksi_count }}x sewa</span>
                    </td>
                    <td style="font-size:12px;color:var(--v-muted)">
                        {{ $c->created_at->format('d M Y') }}
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center">
                            <a href="{{ route('customer.show', $c) }}" class="btn btn-outline btn-xs">
                                <i class="ti ti-eye"></i> Detail
                            </a>
                            @if(!auth()->user()->isOwner())
                            <a href="{{ route('customer.edit', $c) }}" class="btn btn-outline btn-xs">
                                <i class="ti ti-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('customer.destroy', $c) }}"
                                  onsubmit="return confirm('Hapus customer {{ $c->nama }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="ti ti-users"></i></div>
                            <div class="empty-title">Belum ada customer</div>
                            <div class="empty-sub">
                                @if(request('search'))
                                    Tidak ada hasil untuk "{{ request('search') }}"
                                @else
                                    Belum ada customer terdaftar
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($customers->hasPages())
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-top:1px solid var(--v-border)">
        <span style="font-size:12px;color:var(--v-muted)">
            Menampilkan {{ $customers->firstItem() }}–{{ $customers->lastItem() }}
            dari {{ $customers->total() }} customer
        </span>
        <div class="pagination">
            {{ $customers->withQueryString()->links('vendor.pagination.custom') }}
        </div>
    </div>
    @endif
</div>

@endsection

{{-- Modal Tambah Customer --}}
@if(!auth()->user()->isOwner())
@push('modals')
<div class="modal-backdrop" id="modalAddCustomer">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Tambah Customer Baru</div>
            <button type="button" id="btnCloseModal"
                    style="background:none;border:none;color:var(--v-muted);font-size:20px;cursor:pointer">
                <i class="ti ti-x"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('customer.store') }}">
            @csrf
            <div class="modal-body">

                @if($errors->any())
                <div style="background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.2);border-radius:8px;padding:10px 14px;margin-bottom:16px;">
                    <div style="font-size:12px;font-weight:600;color:#F87171;margin-bottom:6px;display:flex;align-items:center;gap:6px">
                        <i class="ti ti-alert-circle"></i> Mohon perbaiki kesalahan berikut:
                    </div>
                    <ul style="margin:0;padding-left:16px;font-size:12px;color:#F87171">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="form-row">
                    <div class="form-group form-full">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="nama"
                               class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                               placeholder="Nama lengkap customer"
                               value="{{ old('nama') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. HP / WA *</label>
                        <input type="text" name="no_hp"
                               class="form-control {{ $errors->has('no_hp') ? 'is-invalid' : '' }}"
                               placeholder="08xxxxxxxxxx"
                               value="{{ old('no_hp') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                               placeholder="(Opsional)"
                               value="{{ old('email') }}">
                    </div>
                    <div class="form-group form-full">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2"
                                  placeholder="(Opsional)">{{ old('alamat') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" id="btnBatalModal">Batal</button>
                <button type="submit" class="btn btn-gold">
                    <i class="ti ti-plus"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endpush
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function openModal(id)  { const el = document.getElementById(id); if (el) el.classList.add('open'); }
    function closeModal(id) { const el = document.getElementById(id); if (el) el.classList.remove('open'); }
    window.openModal  = openModal;
    window.closeModal = closeModal;

    const btnTambah = document.getElementById('btnTambahCustomer');
    if (btnTambah) btnTambah.addEventListener('click', () => openModal('modalAddCustomer'));

    const btnClose = document.getElementById('btnCloseModal');
    if (btnClose) btnClose.addEventListener('click', () => closeModal('modalAddCustomer'));

    const btnBatal = document.getElementById('btnBatalModal');
    if (btnBatal) btnBatal.addEventListener('click', () => closeModal('modalAddCustomer'));

    const backdrop = document.getElementById('modalAddCustomer');
    if (backdrop) backdrop.addEventListener('click', e => { if (e.target === backdrop) closeModal('modalAddCustomer'); });

    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal('modalAddCustomer'); });

    @if($errors->any())
        openModal('modalAddCustomer');
    @endif
});
</script>
<style>
.form-control.is-invalid { border-color: #F87171 !important; }
</style>
@endpush