@extends('layouts.app')
@section('title','Detail Transaksi')
@section('page-title','Detail Transaksi')
@section('breadcrumb', $transaksi->no_invoice)

@section('content')

<div style="display:grid;grid-template-columns:1fr 340px;gap:16px" class="detail-grid">

    {{-- Left --}}
    <div style="display:flex;flex-direction:column;gap:14px">

        {{-- Header card --}}
        <div class="card">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px">
                <div>
                    <div style="font-size:20px;font-weight:700;font-family:monospace;color:var(--v-gold)">{{ $transaksi->no_invoice }}</div>
                    <div style="font-size:12px;color:var(--v-muted);margin-top:3px">Dibuat {{ $transaksi->created_at->format('d M Y, H:i') }} oleh {{ $transaksi->admin->name }}</div>
                </div>
                <div style="display:flex;gap:6px;flex-wrap:wrap">
                    @php $sc = match($transaksi->status){ 'menunggu_ambil'=>'badge-menunggu','dipinjam'=>'badge-dipinjam','dikembalikan'=>'badge-dikembalikan',default=>'badge-dibatalkan' }; @endphp
                    <span class="badge {{ $sc }}">{{ $transaksi->status_label }}</span>

                    @php $pc = ['lunas'=>'badge-lunas','belum_lunas'=>'badge-belum-lunas','dp'=>'badge-dp']; @endphp
                    <span class="badge {{ $pc[$transaksi->status_pembayaran] ?? '' }}">
                        {{ ucfirst(str_replace('_',' ', $transaksi->status_pembayaran)) }}
                    </span>

                    @if($transaksi->isTerlambatDenda())
                        <span class="badge badge-rusak">
                            <i class="ti ti-alert-triangle"></i>
                            Terlambat {{ today()->diffInDays($transaksi->tanggal_kembali) }} hari
                        </span>
                    @elseif($transaksi->isDenied())
                        <span class="badge badge-yellow">
                            <i class="ti ti-clock"></i>
                            Kembalikan hari ini
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Customer & Jas --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="card">
                <div style="font-size:11px;font-weight:600;color:var(--v-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px"><i class="ti ti-user"></i> Customer</div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
                    <div style="width:38px;height:38px;border-radius:50%;background:rgba(201,168,76,.1);border:1px solid rgba(201,168,76,.2);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:var(--v-gold);flex-shrink:0">
                        {{ $transaksi->customer->initials }}
                    </div>
                    <div>
                        <div style="font-size:14px;font-weight:600;color:var(--v-white)">{{ $transaksi->customer->nama }}</div>
                        <div style="font-size:12px;color:var(--v-muted)">{{ $transaksi->customer->no_hp }}</div>
                    </div>
                </div>
                <a href="{{ route('customer.show', $transaksi->customer) }}" class="btn btn-outline btn-xs w-full" style="justify-content:center">
                    <i class="ti ti-eye"></i>Lihat Profil
                </a>
            </div>

            <div class="card">
                <div style="font-size:11px;font-weight:600;color:var(--v-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px"><i class="ti ti-hanger"></i> Jas</div>
                <div style="font-size:14px;font-weight:600;color:var(--v-white);margin-bottom:3px">{{ $transaksi->jas->nama }}</div>
                <div style="font-size:12px;color:var(--v-muted);margin-bottom:3px">{{ $transaksi->jas->ukuran }} · {{ $transaksi->jas->warna }}</div>
                <div style="font-family:monospace;font-size:11px;color:var(--v-gold)">{{ $transaksi->jas->kode }}</div>
                <a href="{{ route('jas.show', $transaksi->jas) }}" class="btn btn-outline btn-xs w-full" style="margin-top:10px;justify-content:center">
                    <i class="ti ti-eye"></i>Lihat Jas
                </a>
            </div>
        </div>

        {{-- Detail sewa --}}
        <div class="card">
            <div style="font-size:11px;font-weight:600;color:var(--v-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:12px"><i class="ti ti-calendar"></i> Detail Penyewaan</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                @php
                $details = [
                    ['Tanggal Sewa',    'calendar',         $transaksi->tanggal_sewa->format('d M Y')],
                    ['Tanggal Kembali', 'calendar-due',     $transaksi->tanggal_kembali->format('d M Y')],
                    ['Harga Sewa',      'currency-dollar',  'Rp ' . number_format($transaksi->harga_per_hari, 0, ',', '.')],
                ];
                @endphp
                @foreach($details as [$label, $icon, $val])
                <div style="background:rgba(255,255,255,.03);border-radius:8px;padding:10px 12px">
                    <div style="font-size:10px;color:var(--v-muted);margin-bottom:3px"><i class="ti ti-{{ $icon }}"></i> {{ $label }}</div>
                    <div style="font-size:13px;font-weight:500;color:var(--v-white)">{{ $val }}</div>
                </div>
                @endforeach
            </div>

            <div style="margin-top:12px;padding:12px;background:rgba(201,168,76,.07);border:1px solid rgba(201,168,76,.2);border-radius:8px;display:flex;justify-content:space-between;align-items:center">
                <span style="font-weight:600;color:var(--v-white)">Total Pembayaran</span>
                <span style="font-size:18px;font-weight:700;color:var(--v-gold)">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
            </div>

            @if($transaksi->denda > 0)
            <div style="margin-top:8px;padding:10px 12px;background:rgba(239,68,68,.07);border:1px solid rgba(239,68,68,.2);border-radius:8px;display:flex;justify-content:space-between">
                <span style="color:#F87171">Denda Keterlambatan</span>
                <span style="font-weight:600;color:#F87171">Rp {{ number_format($transaksi->denda, 0, ',', '.') }}</span>
            </div>
            @endif

            @if($transaksi->isTerlambatDenda())
            <div style="margin-top:8px;padding:10px 12px;background:rgba(239,68,68,.05);border:1px dashed rgba(239,68,68,.3);border-radius:8px;display:flex;justify-content:space-between">
                <span style="color:#F87171;font-size:12px">
                    <i class="ti ti-calculator"></i>
                    Estimasi denda saat ini ({{ today()->diffInDays($transaksi->tanggal_kembali) }} hari)
                </span>
                <span style="font-weight:600;color:#F87171;font-size:12px">
                    Rp {{ number_format($transaksi->hitungDenda(), 0, ',', '.') }}
                </span>
            </div>
            @endif

            @if($transaksi->catatan)
            <div style="margin-top:10px;font-size:12px;color:var(--v-muted);padding:8px 10px;background:rgba(255,255,255,.02);border-radius:6px">
                <i class="ti ti-notes"></i> {{ $transaksi->catatan }}
            </div>
            @endif

            {{-- Catatan kondisi saat kembali --}}
            @if($transaksi->catatan_kembali)
            <div style="margin-top:8px;padding:10px 12px;background:rgba(239,68,68,.05);border:1px solid rgba(239,68,68,.15);border-radius:8px">
                <div style="font-size:10px;font-weight:700;color:#F87171;text-transform:uppercase;letter-spacing:.05em;margin-bottom:5px">
                    <i class="ti ti-alert-circle"></i> Catatan Kondisi Pengembalian
                </div>
                <div style="font-size:13px;color:var(--v-text)">{{ $transaksi->catatan_kembali }}</div>
            </div>
            @endif
        </div>

        {{-- Timeline --}}
        <div class="card">
            <div style="font-size:11px;font-weight:600;color:var(--v-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:14px"><i class="ti ti-timeline"></i> Timeline</div>
            <div style="display:flex;flex-direction:column;gap:0">
                @php
                $timeline = [
                    ['Transaksi dibuat',  $transaksi->created_at->format('d M Y, H:i'), $transaksi->admin->name,      'receipt',        true],
                    ['Jas diambil',       $transaksi->waktu_ambil?->format('d M Y, H:i'),  $transaksi->csAmbil?->name,  'package',        (bool)$transaksi->waktu_ambil],
                    ['Jas dikembalikan',  $transaksi->waktu_kembali?->format('d M Y, H:i'), $transaksi->csKembali?->name, 'package-import', (bool)$transaksi->waktu_kembali],
                ];
                @endphp
                @foreach($timeline as [$label, $time, $by, $icon, $done])
                <div style="display:flex;gap:12px;{{ !$loop->last ? 'padding-bottom:16px' : '' }}">
                    <div style="display:flex;flex-direction:column;align-items:center">
                        <div style="width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;
                            {{ $done ? 'background:rgba(201,168,76,.1);color:var(--v-gold)' : 'background:var(--v-border);color:var(--v-muted)' }}">
                            <i class="ti ti-{{ $icon }}"></i>
                        </div>
                        @if(!$loop->last)
                        <div style="width:1px;flex:1;background:{{ $done ? 'rgba(201,168,76,.2)' : 'var(--v-border)' }};margin-top:4px;min-height:20px"></div>
                        @endif
                    </div>
                    <div style="padding-top:4px">
                        <div style="font-size:13px;font-weight:500;color:{{ $done ? 'var(--v-white)' : 'var(--v-muted)' }}">{{ $label }}</div>
                        @if($done && $time)
                        <div style="font-size:11px;color:var(--v-muted);margin-top:2px">{{ $time }}{{ $by ? ' · ' . $by : '' }}</div>
                        @else
                        <div style="font-size:11px;color:rgba(154,152,144,.4);margin-top:2px">Belum dilakukan</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right: QR & actions --}}
    <div style="display:flex;flex-direction:column;gap:12px">

        {{-- QR Code --}}
        <div class="card" style="text-align:center">
            <div class="card-title" style="margin-bottom:14px">QR Code Invoice</div>
            <div style="background:#F8F6F2;border-radius:10px;padding:14px;display:inline-block;margin-bottom:10px">
                <div id="qrcode"></div>
            </div>
            <div style="font-size:11px;font-family:monospace;color:var(--v-gold);letter-spacing:.08em">{{ $transaksi->qr_code }}</div>
            <div style="font-size:11px;color:var(--v-muted);margin-top:4px">Tunjukkan ke CS saat ambil/kembali</div>
        </div>

        {{-- Actions --}}
        <div class="card">
            <div class="card-title" style="margin-bottom:12px">Aksi</div>
            <div style="display:flex;flex-direction:column;gap:8px">

                <a href="{{ route('transaksi.invoice', $transaksi) }}" class="btn btn-gold w-full" style="justify-content:center">
                    <i class="ti ti-printer"></i>Cetak Invoice
                </a>
                <a href="{{ route('scanner.index') }}" class="btn btn-outline w-full" style="justify-content:center">
                    <i class="ti ti-scan"></i>Buka Scanner
                </a>

                @if(
                    $transaksi->status === 'dipinjam' ||
                    ($transaksi->status === 'dikembalikan' && $transaksi->status_pembayaran !== 'lunas')
                )
                <div style="border-top:1px solid var(--v-border);padding-top:10px;margin-top:2px">
                    <div style="font-size:11px;font-weight:600;color:var(--v-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:8px">
                        <i class="ti ti-cash"></i> Status Pembayaran
                    </div>

                    @if($transaksi->status === 'dipinjam')
                    {{-- Konfirmasi kembali + update pembayaran + catatan kondisi --}}
                    <form method="POST" action="{{ route('transaksi.kembali', $transaksi) }}"
                          onsubmit="return confirm('Konfirmasi jas sudah dikembalikan?{{ $transaksi->isTerlambatDenda() ? " Denda: Rp " . number_format($transaksi->hitungDenda(), 0, ",", ".") . " akan dikenakan." : "" }}')">
                        @csrf
                        <div style="margin-bottom:8px">
                            <select name="status_pembayaran" class="form-control" style="background-color:#1c1c2e;color:#f0f0f0;border:1px solid #3a3a5c">
                                <option value="dp"          {{ $transaksi->status_pembayaran === 'dp'          ? 'selected' : '' }} style="background:#1c1c2e">DP</option>
                                <option value="lunas"       {{ $transaksi->status_pembayaran === 'lunas'       ? 'selected' : '' }} style="background:#1c1c2e">Lunas</option>
                                <option value="belum_lunas" {{ $transaksi->status_pembayaran === 'belum_lunas' ? 'selected' : '' }} style="background:#1c1c2e">Belum Lunas</option>
                            </select>
                        </div>
                        <div style="margin-bottom:8px">
                            <textarea
                                name="catatan_kembali"
                                class="form-control"
                                rows="3"
                                placeholder="Catatan kondisi jas saat dikembalikan... (opsional, isi jika ada kerusakan atau keterangan khusus)"
                                style="font-size:12px;resize:vertical">{{ old('catatan_kembali') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-full" style="justify-content:center">
                            <i class="ti ti-package-import"></i>Konfirmasi Kembali
                        </button>
                    </form>

                    @else
                    {{-- Sudah dikembalikan, update pembayaran saja --}}
                    <form method="POST" action="{{ route('transaksi.updatePembayaran', $transaksi) }}">
                        @csrf
                        @method('PATCH')
                        <div style="margin-bottom:8px">
                            <select name="status_pembayaran" class="form-control" style="background-color:#1c1c2e;color:#f0f0f0;border:1px solid #3a3a5c">
                                <option value="dp"          {{ $transaksi->status_pembayaran === 'dp'          ? 'selected' : '' }} style="background:#1c1c2e">DP</option>
                                <option value="lunas"       {{ $transaksi->status_pembayaran === 'lunas'       ? 'selected' : '' }} style="background:#1c1c2e">Lunas</option>
                                <option value="belum_lunas" {{ $transaksi->status_pembayaran === 'belum_lunas' ? 'selected' : '' }} style="background:#1c1c2e">Belum Lunas</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-outline w-full" style="justify-content:center">
                            <i class="ti ti-check"></i>Simpan Pembayaran
                        </button>
                    </form>
                    @endif
                </div>
                @endif

                @if($transaksi->status === 'menunggu_ambil' && auth()->user()->isAdmin())
                <form method="POST" action="{{ route('transaksi.batalkan', $transaksi) }}" onsubmit="return confirm('Batalkan transaksi ini?')">
                    @csrf
                    <button type="submit" class="btn btn-danger w-full" style="justify-content:center">
                        <i class="ti ti-x"></i>Batalkan Transaksi
                    </button>
                </form>
                @endif

            </div>
        </div>

        <a href="{{ route('transaksi.index') }}" class="btn btn-outline w-full" style="justify-content:center">
            <i class="ti ti-arrow-left"></i>Kembali ke Daftar
        </a>
    </div>
</div>

@endsection

@push('styles')
<style>
@media(max-width:900px){ .detail-grid { grid-template-columns: 1fr !important; } }
select.form-control option { background-color: #1c1c2e; color: #f0f0f0; }
</style>
@endpush

@push('scripts')
<script>
new QRCode(document.getElementById("qrcode"), {
    text: "{{ $transaksi->qr_code }}|{{ $transaksi->no_invoice }}",
    width: 140, height: 140,
    colorDark: "#1A1A1A", colorLight: "#F8F6F2",
    correctLevel: QRCode.CorrectLevel.M
});
</script>
@endpush