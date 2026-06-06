<?php

namespace App\Http\Controllers;

use App\Models\Jas;
use App\Models\Laundry;
use App\Models\Transaksi;
use App\Models\Customer;
use App\Models\User;
use App\Models\Branch;

class DashboardController extends Controller
{
    public function index()
    {
        $user     = auth()->user();
        $branchId = $user->branch_id; // null untuk Owner

        // ── Stats ────────────────────────────────────────────────
        $stats = [
            'total_jas'    => Jas::when($branchId, fn($q) => $q->where('branch_id', $branchId))->count(),
            'jas_tersedia' => Jas::when($branchId, fn($q) => $q->where('branch_id', $branchId))->where('status', 'tersedia')->count(),
            'jas_dipinjam' => Jas::when($branchId, fn($q) => $q->where('branch_id', $branchId))->where('status', 'dipinjam')->count(),
            'jas_laundry'  => Jas::when($branchId, fn($q) => $q->where('branch_id', $branchId))->where('status', 'laundry')->count(),

            'total_transaksi'    => Transaksi::when($branchId, fn($q) => $q->where('branch_id', $branchId))->count(),
            'transaksi_hari_ini' => Transaksi::when($branchId, fn($q) => $q->where('branch_id', $branchId))->whereDate('created_at', today())->count(),
            'total_customer'     => Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))->count(),

            'pendapatan_hari_ini' => Transaksi::when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->where('status_pembayaran', 'lunas')
                ->where(function ($q) {
                    $q->whereDate('tanggal_dikembalikan', today())
                      ->orWhere(function ($q2) {
                          $q2->whereNull('tanggal_dikembalikan')
                             ->whereDate('created_at', today());
                      });
                })
                ->selectRaw('SUM(total_harga + COALESCE(denda, 0)) as total')
                ->value('total') ?? 0,
        ];

        // ── Aktivitas terbaru ────────────────────────────────────
        $aktivitasTerbaru = Transaksi::with(['customer', 'jas', 'branch'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->latest()
            ->limit(8)
            ->get();

        // ── Chart 7 hari ─────────────────────────────────────────
        $chartData = collect(range(6, 0))->map(function ($daysAgo) use ($branchId) {
            $date = now()->subDays($daysAgo);
            return [
                'label'   => $date->translatedFormat('D'),
                'sewa'    => Transaksi::when($branchId, fn($q) => $q->where('branch_id', $branchId))
                                ->whereDate('created_at', $date)->count(),
                'kembali' => Transaksi::when($branchId, fn($q) => $q->where('branch_id', $branchId))
                                ->whereDate('tanggal_dikembalikan', $date)->count(),
            ];
        });

        // ── Laundry aktif ────────────────────────────────────────
        $laundryAktif = Laundry::with('jas')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('status', 'proses')
            ->orderBy('estimasi_selesai')
            ->limit(3)
            ->get();

        // ── Menunggu ambil & jatuh tempo ─────────────────────────
        $menungguAmbil = Transaksi::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('status', 'menunggu_ambil')
            ->count();

        $harisDikembalikan = Transaksi::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_kembali', today())
            ->count();

        $jasTelatKembali = Transaksi::with(['customer', 'jas', 'branch'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('status', 'dipinjam')
            ->where('tanggal_kembali', '<', today())
            ->get();

        // ── Transaksi CS hari ini ────────────────────────────────
        $transaksiCS = Transaksi::with(['customer', 'jas'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where(function ($q) {
                $q->where('cs_ambil_id', auth()->id())
                  ->orWhere('cs_kembali_id', auth()->id());
            })
            ->whereDate('updated_at', today())
            ->latest()
            ->limit(5)
            ->get();

        // ── Pendapatan bulan & tahun ini ─────────────────────────
        $pendapatanBulanIni = Transaksi::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('status_pembayaran', 'lunas')
            ->whereMonth('tanggal_dikembalikan', now()->month)
            ->whereYear('tanggal_dikembalikan', now()->year)
            ->selectRaw('SUM(total_harga + COALESCE(denda, 0)) as total')
            ->value('total') ?? 0;

        $pendapatanTahunIni = Transaksi::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('status_pembayaran', 'lunas')
            ->whereYear('tanggal_dikembalikan', now()->year)
            ->selectRaw('SUM(total_harga + COALESCE(denda, 0)) as total')
            ->value('total') ?? 0;

        // ── Chart pendapatan 6 bulan ──────────────────────────────
        $chartPendapatan = collect(range(5, 0))->map(function ($monthsAgo) use ($branchId) {
            $date = now()->subMonths($monthsAgo);
            return [
                'label'      => $date->translatedFormat('M'),
                'pendapatan' => Transaksi::when($branchId, fn($q) => $q->where('branch_id', $branchId))
                                    ->where('status_pembayaran', 'lunas')
                                    ->whereYear('tanggal_dikembalikan', $date->year)
                                    ->whereMonth('tanggal_dikembalikan', $date->month)
                                    ->selectRaw('SUM(total_harga + COALESCE(denda, 0)) as total')
                                    ->value('total') ?? 0,
            ];
        });

        // ── User stats ───────────────────────────────────────────
        $totalUser  = User::when($branchId, fn($q) => $q->where('branch_id', $branchId))->count();
        $totalAdmin = User::when($branchId, fn($q) => $q->where('branch_id', $branchId))->where('role', 'admin')->count();
        $totalCS    = User::when($branchId, fn($q) => $q->where('branch_id', $branchId))->where('role', 'cs')->count();

        // ── Daftar semua jas dengan relasi branch ─────────────────
        $jasList = Jas::with('branch')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->orderBy('status')
            ->orderBy('nama')
            ->get();

        // ── Rekap jas per cabang (khusus owner, semua cabang) ─────
        $jasPerCabang = Branch::withCount([
            'jas as jas_count',
            'jas as jas_tersedia_count' => fn($q) => $q->where('status', 'tersedia'),
            'jas as jas_dipinjam_count' => fn($q) => $q->where('status', 'dipinjam'),
            'jas as jas_laundry_count'  => fn($q) => $q->where('status', 'laundry'),
        ])->where('is_active', true)->get();

        // ── Query khusus dashboard CS (dipindah dari blade) ───────
        // Semua query di bawah sudah difilter branch_id agar CS
        // hanya melihat data dari cabangnya sendiri.

        $menungguList = Transaksi::with(['customer', 'jas'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('status', 'menunggu_ambil')
            ->latest()
            ->limit(6)
            ->get();

        $dipinjamList = Transaksi::with(['customer', 'jas'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('status', 'dipinjam')
            ->orderBy('tanggal_kembali')
            ->limit(8)
            ->get();

        $dikembalikanList = Transaksi::with(['customer', 'jas'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('status', 'dikembalikan')
            ->whereHas('jas', fn($q) => $q->where('status', 'tersedia'))
            ->whereDate('tanggal_dikembalikan', today())
            ->latest()
            ->limit(5)
            ->get();

        $hariIni = Transaksi::with(['customer', 'jas'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_kembali', today())
            ->limit(5)
            ->get();

        // ── Compact semua variabel ───────────────────────────────
        $compact = compact(
            'stats',
            'aktivitasTerbaru',
            'chartData',
            'laundryAktif',
            'menungguAmbil',
            'harisDikembalikan',
            'jasTelatKembali',
            'transaksiCS',
            'pendapatanBulanIni',
            'pendapatanTahunIni',
            'chartPendapatan',
            'totalUser',
            'totalAdmin',
            'totalCS',
            'jasList',
            'jasPerCabang',
            // Variabel baru untuk dashboard CS
            'menungguList',
            'dipinjamList',
            'dikembalikanList',
            'hariIni'
        );

        // ── Return view sesuai role ──────────────────────────────
        if ($user->isOwner()) {
            return view('dashboard.owner', $compact);
        }

        if ($user->isAdmin()) {
            return view('dashboard.admin', $compact);
        }

        return view('dashboard.cs', $compact);
    }
}