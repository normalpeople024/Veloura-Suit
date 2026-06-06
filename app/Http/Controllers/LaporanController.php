<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Transaksi;
use App\Models\Laundry;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // ── Periode preset ───────────────────────────────────
        $periode = $request->get('periode');
        $dari    = $request->get('dari');
        $sampai  = $request->get('sampai');

        if ($periode === 'harian') {
            $dari   = Carbon::today();
            $sampai = Carbon::today();
        } elseif ($periode === 'mingguan') {
            $dari   = Carbon::now()->startOfWeek();
            $sampai = Carbon::now()->endOfWeek();
        } elseif ($periode === 'bulanan') {
            $dari   = Carbon::now()->startOfMonth();
            $sampai = Carbon::now()->endOfMonth();
        } else {
            $dari   = $dari   ? Carbon::parse($dari)   : Carbon::now()->startOfMonth();
            $sampai = $sampai ? Carbon::parse($sampai) : Carbon::now()->endOfMonth();
        }

        $dariStart   = $dari->copy()->startOfDay();
        $sampaiEnd   = $sampai->copy()->endOfDay();

        // ── Filter cabang (branch) ───────────────────────────
        // Owner bisa lihat semua cabang, admin hanya cabangnya sendiri
        $user          = auth()->user();
        $isOwner       = $user->role === 'owner'; // sesuaikan jika pakai enum/method
        $cabangList    = $isOwner
                            ? Branch::where('is_active', true)->orderBy('nama')->get()
                            : Branch::where('id', $user->branch_id)->get();

        // Admin: paksa cabang_id ke cabang miliknya, tidak bisa ganti
        $cabangDipilih = $isOwner
                            ? $request->get('cabang_id')
                            : $user->branch_id;

        // ── Query Transaksi ──────────────────────────────────
        $qTransaksi = Transaksi::with(['customer', 'jas', 'jas.branch'])
            ->whereBetween('created_at', [$dariStart, $sampaiEnd]);

        if ($cabangDipilih) {
            $qTransaksi->where('branch_id', $cabangDipilih);
        }

        $transaksi = $qTransaksi->latest()->get();

        // ── Query Laundry selesai (status = diambil) ─────────
        $qLaundry = Laundry::with(['jas', 'petugas'])
            ->where('status', 'diambil')
            ->where(function ($q) use ($dariStart, $sampaiEnd) {
                // Prioritas: tanggal_selesai, fallback ke tanggal_masuk
                $q->whereBetween('tanggal_selesai', [$dariStart, $sampaiEnd])
                  ->orWhere(function ($q2) use ($dariStart, $sampaiEnd) {
                      $q2->whereNull('tanggal_selesai')
                         ->whereBetween('tanggal_masuk', [$dariStart, $sampaiEnd]);
                  });
            });

        if ($cabangDipilih) {
            $qLaundry->where('branch_id', $cabangDipilih);
        }

        $laundrySelesai = $qLaundry->latest('tanggal_selesai')->get();

        // ── Stats ────────────────────────────────────────────
        $transaksiLunas = $transaksi->where('status_pembayaran', 'lunas');

        $stats = [
            'total_pendapatan'          => $transaksiLunas->sum(fn($t) => $t->total_harga + ($t->denda ?? 0)),
            'total_denda'               => $transaksi->sum('denda'),
            'total_pengeluaran_laundry' => $laundrySelesai->sum('biaya'),
            'total_transaksi'           => $transaksi->count(),
            'dikembalikan'              => $transaksi->where('status', 'dikembalikan')->count(),
            'pendapatan_belum_lunas'    => $transaksi
                                            ->whereIn('status_pembayaran', ['belum_lunas', 'dp'])
                                            ->sum(fn($t) => $t->total_harga + ($t->denda ?? 0)),
        ];
        $stats['laba_bersih'] = $stats['total_pendapatan'] - $stats['total_pengeluaran_laundry'];

        // ── Jas terlaris ─────────────────────────────────────
        $qJasTerlaris = Transaksi::selectRaw('jas_id, COUNT(*) as total_sewa')
            ->whereBetween('created_at', [$dariStart, $sampaiEnd]);

        if ($cabangDipilih) {
            $qJasTerlaris->where('branch_id', $cabangDipilih);
        }

        $jasTerlaris = $qJasTerlaris
            ->with('jas')
            ->groupBy('jas_id')
            ->orderByDesc('total_sewa')
            ->limit(5)
            ->get();

        $cabangAktif = $cabangDipilih
            ? $cabangList->firstWhere('id', $cabangDipilih)
            : null;

        return view('laporan.index', compact(
            'transaksi', 'laundrySelesai', 'stats', 'jasTerlaris',
            'dari', 'sampai', 'periode',
            'cabangList', 'cabangDipilih', 'cabangAktif'
        ));
    }

    // ── Export PDF ───────────────────────────────────────────
    public function exportPdf(Request $request)
    {
        $dari    = Carbon::parse($request->get('dari',   now()->startOfMonth()));
        $sampai  = Carbon::parse($request->get('sampai', now()->endOfMonth()));
        $cabangDipilih = $request->get('cabang_id');

        $dariStart = $dari->copy()->startOfDay();
        $sampaiEnd = $sampai->copy()->endOfDay();

        $qTransaksi = Transaksi::with(['customer', 'jas'])
            ->whereBetween('created_at', [$dariStart, $sampaiEnd]);

        if ($cabangDipilih) {
            $qTransaksi->where('branch_id', $cabangDipilih);
        }

        $transaksi = $qTransaksi->latest()->get();

        $qLaundry = Laundry::with(['jas', 'petugas'])
            ->where('status', 'diambil')
            ->where(function ($q) use ($dariStart, $sampaiEnd) {
                $q->whereBetween('tanggal_selesai', [$dariStart, $sampaiEnd])
                  ->orWhere(function ($q2) use ($dariStart, $sampaiEnd) {
                      $q2->whereNull('tanggal_selesai')
                         ->whereBetween('tanggal_masuk', [$dariStart, $sampaiEnd]);
                  });
            });

        if ($cabangDipilih) {
            $qLaundry->where('branch_id', $cabangDipilih);
        }

        $laundrySelesai = $qLaundry->latest('tanggal_selesai')->get();

        $transaksiLunas = $transaksi->where('status_pembayaran', 'lunas');

        $stats = [
            'total_pendapatan'          => $transaksiLunas->sum(fn($t) => $t->total_harga + ($t->denda ?? 0)),
            'total_denda'               => $transaksi->sum('denda'),
            'total_pengeluaran_laundry' => $laundrySelesai->sum('biaya'),
            'total_transaksi'           => $transaksi->count(),
            'dikembalikan'              => $transaksi->where('status', 'dikembalikan')->count(),
        ];
        $stats['laba_bersih'] = $stats['total_pendapatan'] - $stats['total_pengeluaran_laundry'];

        $cabangAktif = $cabangDipilih
            ? Branch::find($cabangDipilih)
            : null;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.pdf', compact(
            'transaksi', 'laundrySelesai', 'stats',
            'dari', 'sampai', 'cabangAktif'
        ))->setPaper('a4', 'landscape');

        $filename = 'laporan-'
            . ($cabangAktif ? \Str::slug($cabangAktif->nama).'-' : '')
            . $dari->format('Y-m-d') . '_' . $sampai->format('Y-m-d')
            . '.pdf';

        return $pdf->download($filename);
    }
}