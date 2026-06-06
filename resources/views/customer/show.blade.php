@extends('layouts.app')
@section('title', $customer->nama)
@section('page-title', $customer->nama)
@section('breadcrumb', 'Detail customer')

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

        {{-- Edit form --}}
        <div class="card">
            <div class="card-title" style="margin-bottom:12px">Edit Data</div>
            <form method="POST" action="{{ route('customer.update', $customer) }}">
                @csrf @method('PUT')
                <div class="form-group">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="{{ $customer->nama }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ $customer->no_hp }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $customer->email }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2">{{ $customer->alamat }}</textarea>
                </div>
                <button type="submit" class="btn btn-gold w-full btn-sm"><i class="ti ti-device-floppy"></i>Simpan</button>
            </form>
        </div>
    </div>

    {{-- Right: Riwayat transaksi --}}
    <div class="card" style="padding:0">
        <div style="padding:16px 20px;border-bottom:1px solid var(--v-border)">
            <div class="card-title">Riwayat Penyewaan</div>
            <div class="card-sub">{{ $customer->transaksi->count() }} transaksi total</div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Jas</th>
                        <th>Periode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customer->transaksi as $t)
                    <tr>
                        <td style="font-family:monospace;font-size:12px;color:var(--v-gold)">{{ $t->no_invoice }}</td>
                        <td>
                            <div style="font-size:13px">{{ $t->jas->nama }}</div>
                            <div style="font-size:11px;color:var(--v-muted)">{{ $t->jas->ukuran }}</div>
                        </td>
                        <td style="font-size:12px">
                            {{ $t->tanggal_sewa->format('d M') }} — {{ $t->tanggal_kembali->format('d M Y') }}
                            <div style="font-size:11px;color:var(--v-muted)">{{ $t->durasi_hari }} hari</div>
                        </td>
                        <td style="font-size:13px;font-weight:500;color:var(--v-gold)">
                            Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                        </td>
                        <td>
                            @php $sc = match($t->status){ 'menunggu_ambil'=>'badge-menunggu','dipinjam'=>'badge-dipinjam','dikembalikan'=>'badge-dikembalikan',default=>'badge-dibatalkan' }; @endphp
                            <span class="badge {{ $sc }}">{{ $t->status_label }}</span>
                        </td>
                        <td>
                            <a href="{{ route('transaksi.invoice', $t) }}" class="btn btn-outline btn-xs">
                                <i class="ti ti-qrcode"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state" style="padding:30px">
                                <div class="empty-icon"><i class="ti ti-receipt-off"></i></div>
                                <div class="empty-title">Belum ada transaksi</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
@media(max-width:900px){ .cust-grid { grid-template-columns: 1fr !important; } }
</style>
@endpush