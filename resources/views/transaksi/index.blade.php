@extends('layouts.app')
@section('title','Penyewaan')
@section('page-title','Transaksi Penyewaan')
@section('breadcrumb','Daftar semua transaksi')

@section('content')

{{-- Toolbar --}}
<div class="card" style="margin-bottom:16px;padding:14px">
    <form method="GET" action="{{ route('transaksi.index') }}">
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
            <div class="search-wrap" style="flex:1;min-width:200px">
                <i class="ti ti-search search-icon"></i>
                <input type="text" name="search" class="form-control"
                       placeholder="Cari invoice, nama customer..."
                       value="{{ request('search') }}">
            </div>
            <select name="status" class="form-control" style="width:auto">
                <option value="">Semua Status</option>
                <option value="menunggu_ambil" {{ request('status')=='menunggu_ambil'?'selected':'' }}>Menunggu Ambil</option>
                <option value="dipinjam"       {{ request('status')=='dipinjam'?'selected':'' }}>Dipinjam</option>
                <option value="dikembalikan"   {{ request('status')=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                <option value="dibatalkan"     {{ request('status')=='dibatalkan'?'selected':'' }}>Dibatalkan</option>
            </select>
            <input type="date" name="tanggal" class="form-control" style="width:auto" value="{{ request('tanggal') }}">
            <button type="submit" class="btn btn-outline"><i class="ti ti-filter"></i>Filter</button>
            @if(auth()->user()->isAdmin() || auth()->user()->isCS())
            <a href="{{ route('transaksi.create') }}" class="btn btn-gold">
                <i class="ti ti-plus"></i>Buat Transaksi
            </a>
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
                    <th>Invoice</th>
                    <th>Customer</th>
                    <th>Jas</th>
                    <th>Tgl Sewa</th>
                    <th>Tgl Kembali</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                <tr>
                    <td>
                        <div style="font-family:monospace;font-size:12px;color:var(--v-gold)">{{ $t->no_invoice }}</div>
                        <div style="font-size:10px;color:var(--v-muted)">{{ $t->created_at->format('d M Y') }}</div>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div style="width:30px;height:30px;border-radius:50%;background:rgba(201,168,76,.1);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;color:var(--v-gold);flex-shrink:0">
                                {{ $t->customer->initials }}
                            </div>
                            <div>
                                <div style="font-size:13px;font-weight:500">{{ $t->customer->nama }}</div>
                                <div style="font-size:11px;color:var(--v-muted)">{{ $t->customer->no_hp }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-size:13px">{{ $t->jas->nama }}</div>
                        <div style="font-size:11px;color:var(--v-muted)">{{ $t->jas->ukuran }} · {{ $t->jas->kode }}</div>
                    </td>
                    <td style="font-size:12px">{{ $t->tanggal_sewa->format('d M Y') }}</td>
                    <td style="font-size:12px">
                        {{ $t->tanggal_kembali->format('d M Y') }}

                        @if($t->isTerlambatDenda())
                            <div>
                                <span class="badge badge-rusak" style="font-size:9px">
                                    ⚠ Telat {{ today()->diffInDays($t->tanggal_kembali) }} hari
                                </span>
                            </div>
                        @elseif($t->isDenied())
                            <div>
                                <span class="badge badge-yellow" style="font-size:9px">
                                    ⏰ Kembalikan hari ini
                                </span>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-size:13px;font-weight:600;color:var(--v-gold)">
                            Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                        </div>
                        @if($t->denda > 0)
                        <div style="font-size:10px;color:#F87171">
                            +denda Rp {{ number_format($t->denda, 0, ',', '.') }}
                        </div>
                        @endif
                    </td>
                    <td>
                        @php
                            $pc = [
                                'lunas'      => 'badge-lunas',
                                'belum_lunas'=> 'badge-belum-lunas',
                                'dp'         => 'badge-dp',
                            ];
                        @endphp
                        <span class="badge {{ $pc[$t->status_pembayaran] ?? '' }}">
                            {{ ucfirst(str_replace('_', ' ', $t->status_pembayaran)) }}
                        </span>
                    </td>
                    <td>
                        @php
                            $sc = match($t->status) {
                                'menunggu_ambil' => 'badge-menunggu',
                                'dipinjam'       => 'badge-dipinjam',
                                'dikembalikan'   => 'badge-dikembalikan',
                                'dibatalkan'     => 'badge-dibatalkan',
                                default          => '',
                            };
                        @endphp
                        <span class="badge {{ $sc }}">{{ $t->status_label }}</span>
                    </td>
                    <td>
                        <div style="display:flex;gap:4px">
                            <a href="{{ route('transaksi.show', $t) }}" class="btn btn-outline btn-xs" title="Detail">
                                <i class="ti ti-eye"></i>
                            </a>
                            <a href="{{ route('transaksi.invoice', $t) }}" class="btn btn-outline btn-xs" title="Invoice / QR">
                                <i class="ti ti-qrcode"></i>
                            </a>
                            @if($t->status === 'menunggu_ambil' && (auth()->user()->isAdmin() || auth()->user()->isCS()))
                            <form method="POST" action="{{ route('transaksi.batalkan', $t) }}"
                                  onsubmit="return confirm('Batalkan transaksi ini?')">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-xs" title="Batalkan">
                                    <i class="ti ti-x"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="ti ti-receipt-off"></i></div>
                            <div class="empty-title">Tidak ada transaksi</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="padding:14px;border-top:1px solid var(--v-border)">
        {{ $transaksi->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection