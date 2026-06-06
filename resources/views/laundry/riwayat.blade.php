@extends('layouts.app')
@section('title','Riwayat Laundry')
@section('page-title','Riwayat Laundry')
@section('breadcrumb','Semua riwayat laundry selesai')

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
    <div></div>
    <a href="{{ route('laundry.index') }}" class="btn btn-outline btn-sm"><i class="ti ti-arrow-left"></i>Kembali</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Jas</th>
                    <th>Tgl Masuk</th>
                    <th>Tgl Selesai</th>
                    <th>Tempat Laundry</th>
                    <th>Biaya</th>
                    <th>Petugas</th>
                    <th>Invoice Laundry</th>
                    <th>Invoice Sewa</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laundry as $l)
                <tr>
                    <td>
                        <div style="font-weight:500;color:var(--v-white)">{{ $l->jas->nama }}</div>
                        <div style="font-size:11px;color:var(--v-muted)">{{ $l->jas->ukuran }} · {{ $l->jas->kode }}</div>
                    </td>
                    <td style="font-size:12px">{{ $l->tanggal_masuk->format('d M Y') }}</td>
                    <td style="font-size:12px">{{ $l->tanggal_selesai?->format('d M Y') ?? '—' }}</td>
                    <td style="font-size:12px">{{ $l->nama_laundry ?? '—' }}</td>
                    <td style="font-size:13px;color:var(--v-gold)">
                        {{ $l->biaya > 0 ? 'Rp ' . number_format($l->biaya, 0, ',', '.') : '—' }}
                    </td>
                    <td style="font-size:12px">{{ $l->petugas->name }}</td>

                    {{-- Invoice Laundry (selalu ada) --}}
                    <td>
                        @if($l->no_invoice_laundry)
                            <a href="{{ route('laundry.invoice', $l) }}"
                               style="font-family:monospace;font-size:12px;color:var(--v-gold);text-decoration:none"
                               title="Lihat Invoice Laundry">
                                <i class="ti ti-file-invoice" style="font-size:11px"></i>
                                {{ $l->no_invoice_laundry }}
                            </a>
                        @else
                            <span style="color:var(--v-muted);font-size:12px">—</span>
                        @endif
                    </td>

                    {{-- Invoice Sewa (jika jas terkait transaksi) --}}
                    <td>
                        @if($l->transaksi)
                            <a href="{{ route('transaksi.invoice', $l->transaksi) }}"
                               style="font-family:monospace;font-size:12px;color:var(--v-muted);text-decoration:none"
                               title="Lihat Invoice Sewa">
                                {{ $l->transaksi->no_invoice }}
                            </a>
                        @else
                            <span style="color:var(--v-muted);font-size:12px">—</span>
                        @endif
                    </td>

                    <td><span class="badge badge-green">Selesai</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="9">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="ti ti-history"></i></div>
                            <div class="empty-title">Belum ada riwayat</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:14px;border-top:1px solid var(--v-border)">
        {{ $laundry->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection