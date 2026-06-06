<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Laundry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScannerController extends Controller
{
    public function index()
    {
        return view('scanner.index');
    }

    public function scan(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $transaksi = Transaksi::with(['customer', 'jas'])
            ->where('qr_code', $request->qr_code)
            ->first();

        if (!$transaksi) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak ditemukan atau sudah tidak berlaku.',
            ], 404);
        }

        return response()->json([
            'success'   => true,
            'transaksi' => [
                'id'                => $transaksi->id,
                'no_invoice'        => $transaksi->no_invoice,
                'status'            => $transaksi->status,
                'status_label'      => $transaksi->status_label,
                'status_pembayaran' => $transaksi->status_pembayaran,
                'tanggal_sewa'      => $transaksi->tanggal_sewa->format('d M Y'),
                'tanggal_kembali'   => $transaksi->tanggal_kembali->format('d M Y'),
                'total_harga'       => 'Rp ' . number_format($transaksi->total_harga, 0, ',', '.'),
                'denda'             => $transaksi->hitungDenda(),
                'is_terlambat'      => $transaksi->isDenied(),
                'customer' => [
                    'nama'     => $transaksi->customer->nama,
                    'no_hp'    => $transaksi->customer->no_hp,
                    'initials' => $transaksi->customer->initials,
                ],
                'jas' => [
                    'nama'   => $transaksi->jas->nama,
                    'kode'   => $transaksi->jas->kode,
                    'ukuran' => $transaksi->jas->ukuran,
                    'warna'  => $transaksi->jas->warna,
                ],
            ],
        ]);
    }

    public function konfirmasiAmbil(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->status !== 'menunggu_ambil') {
            return back()->with('error', 'Status transaksi tidak valid untuk konfirmasi pengambilan.');
        }

        $transaksi->update([
            'status'       => 'dipinjam',
            'cs_ambil_id'  => auth()->id(),
            'waktu_ambil'  => now(),
        ]);

        return back()->with('success', 'Pengambilan jas dikonfirmasi!');
    }

    public function konfirmasiKembali(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->status !== 'dipinjam') {
            return back()->with('error', 'Status transaksi tidak valid untuk konfirmasi pengembalian.');
        }

        $denda = $transaksi->hitungDenda();

        DB::transaction(function () use ($transaksi, $denda) {
            $transaksi->update([
                'status'               => 'dikembalikan',
                'cs_kembali_id'        => auth()->id(),
                'waktu_kembali'        => now(),
                'tanggal_dikembalikan' => today(),
                'denda'                => $denda,
            ]);

            $transaksi->jas->update(['status' => 'tersedia']);
        });

        return back()->with('success', 'Pengembalian jas dikonfirmasi! Denda: Rp ' . number_format($denda, 0, ',', '.'));
    }

    public function masukLaundry(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'estimasi_selesai' => 'required|date|after:today',
            'nama_laundry'     => 'nullable|string|max:100',
            'catatan'          => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $transaksi) {
            if ($transaksi->status === 'dipinjam') {
                $transaksi->update([
                    'status'               => 'dikembalikan',
                    'cs_kembali_id'        => auth()->id(),
                    'waktu_kembali'        => now(),
                    'tanggal_dikembalikan' => today(),
                ]);
            }

            Laundry::create([
                'jas_id'           => $transaksi->jas_id,
                'transaksi_id'     => $transaksi->id,
                'masuk_oleh'       => auth()->id(),
                'tanggal_masuk'    => today(),
                'estimasi_selesai' => $request->estimasi_selesai,
                'nama_laundry'     => $request->nama_laundry,
                'catatan'          => $request->catatan,
            ]);

            $transaksi->jas->update(['status' => 'laundry']);
        });

        return back()->with('success', 'Jas berhasil dimasukkan ke antrian laundry!');
    }
}