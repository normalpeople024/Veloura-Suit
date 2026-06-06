@extends('layouts.app')
@section('title', $jas->nama)
@section('page-title', $jas->nama)
@section('breadcrumb', $jas->kode . ' · Detail Jas')

@section('content')

<div style="display:grid;grid-template-columns:300px 1fr;gap:16px" class="jas-detail-grid">

    {{-- Left --}}
    <div style="display:flex;flex-direction:column;gap:12px">
        <div class="card" style="padding:0;overflow:hidden">
            <div style="height:180px;background:#1C1C1C;display:flex;align-items:center;justify-content:center;border-bottom:1px solid var(--v-border)">
                @if($jas->foto)
                    <img src="{{ Storage::url($jas->foto) }}" alt="{{ $jas->nama }}" style="width:100%;height:100%;object-fit:cover">
                @else
                    <i class="ti ti-hanger" style="font-size:56px;color:var(--v-muted)"></i>
                @endif
            </div>
            <div style="padding:16px">
                <div style="font-size:10px;font-family:monospace;color:var(--v-gold)">{{ $jas->kode }}</div>
                <div style="font-size:17px;font-weight:700;color:var(--v-white);margin:4px 0">{{ $jas->nama }}</div>
                @php $bc = match($jas->status){ 'tersedia'=>'badge-tersedia','dipinjam'=>'badge-dipinjam','laundry'=>'badge-laundry','maintenance'=>'badge-maintenance',default=>'badge-rusak' }; @endphp
                <span class="badge {{ $bc }}">{{ ucfirst($jas->status) }}</span>

                @foreach([['Ukuran',$jas->ukuran],['Warna',$jas->warna],['Merk',$jas->merk??'—']] as [$k,$v])
                <div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid rgba(46,46,46,.5);font-size:12px;margin-top:8px">
                    <span style="color:var(--v-muted)">{{ $k }}</span>
                    <span style="color:var(--v-white)">{{ $v }}</span>
                </div>
                @endforeach

                <div style="margin-top:12px;font-size:17px;font-weight:700;color:var(--v-gold)">
                    Rp {{ number_format($jas->harga_sewa, 0, ',', '.') }}<span style="font-size:12px;font-weight:400;color:var(--v-muted)">/hari</span>
                </div>

                @if($jas->deskripsi)
                <div style="margin-top:10px;font-size:12px;color:var(--v-muted);line-height:1.6">{{ $jas->deskripsi }}</div>
                @endif
            </div>
        </div>

        <div style="display:flex;gap:8px">
            <a href="{{ route('jas.edit', $jas) }}" class="btn btn-gold" style="flex:1;justify-content:center"><i class="ti ti-pencil"></i>Edit</a>
            <a href="{{ route('jas.index') }}" class="btn btn-outline" style="flex:1;justify-content:center"><i class="ti ti-arrow-left"></i>Kembali</a>
        </div>
    </div>

    {{-- Right: riwayat --}}
    <div class="card" style="padding:0">
        <div style="padding:16px 20px;border-bottom:1px solid var(--v-border)">
            <div class="card-title">Riwayat Penyewaan</div>
            <div class="card-sub">{{ $riwayat->count() }} transaksi terakhir</div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Invoice</th><th>Customer</th><th>Periode</th><th>Total</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $t)
                    <tr>
                        <td style="font-family:monospace;font-size:12px;color:var(--v-gold)">{{ $t->no_invoice }}</td>
                        <td style="font-size:13px">{{ $t->customer->nama }}</td>
                        <td style="font-size:12px">
                            {{ $t->tanggal_sewa->format('d M') }} — {{ $t->tanggal_kembali->format('d M Y') }}
                        </td>
                        <td style="font-size:13px;font-weight:500;color:var(--v-gold)">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @php $sc = match($t->status){ 'menunggu_ambil'=>'badge-menunggu','dipinjam'=>'badge-dipinjam','dikembalikan'=>'badge-dikembalikan',default=>'badge-dibatalkan' }; @endphp
                            <span class="badge {{ $sc }}">{{ $t->status_label }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5"><div class="empty-state" style="padding:30px"><div class="empty-title">Belum ada riwayat</div></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
@media(max-width:800px){ .jas-detail-grid { grid-template-columns: 1fr !important; } }
</style>
@endpush