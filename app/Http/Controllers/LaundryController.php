<?php

namespace App\Http\Controllers;

use App\Models\Laundry;
use App\Models\Jas;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;

class LaundryController extends Controller
{
    // =========================================================
    //  INDEX — Daftar laundry aktif (proses & selesai)
    // =========================================================
    public function index(Request $request)
    {
        $query = Laundry::forUser()->with(['jas', 'transaksi.customer', 'petugas', 'branch']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', ['proses', 'selesai']);
        }

        $laundry = $query->orderBy('estimasi_selesai')
                         ->paginate(15)
                         ->withQueryString();

        $stats = [
            'proses'  => Laundry::forUser()->where('status', 'proses')->count(),
            'selesai' => Laundry::forUser()->where('status', 'selesai')->count(),
            'diambil' => Laundry::forUser()->where('status', 'diambil')->count(),

            'pengeluaran_bulan_ini' => Laundry::forUser()
                ->where('status', 'diambil')
                ->whereMonth('tanggal_selesai', now()->month)
                ->whereYear('tanggal_selesai', now()->year)
                ->sum('biaya'),
        ];

        return view('laundry.index', compact('laundry', 'stats'));
    }

    // =========================================================
    //  CREATE — Form tambah laundry baru
    // =========================================================
    public function create()
    {
        $user = auth()->user();

        if (!$user->hasRole([User::ROLE_ADMIN, User::ROLE_OWNER])) {
            abort(403, 'Hanya Admin yang dapat menambahkan laundry.');
        }

        // Owner: lihat semua jas tersedia dari semua cabang
        // Admin: lihat jas tersedia dari cabang sendiri
        $jasLaundry = Jas::with('branch')
            ->where('status', 'tersedia')
            ->when(!$user->isOwner(), fn($q) => $q->where('branch_id', $user->branch_id))
            ->orderBy('nama')
            ->get();

        // Kirim daftar cabang hanya untuk owner (untuk info tampilan)
        $branches = $user->isOwner()
            ? Branch::orderBy('nama')->get()
            : collect();

        return view('laundry.create', compact('jasLaundry', 'branches'));
    }

    // =========================================================
    //  STORE — Simpan data laundry baru
    // =========================================================
    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->hasRole([User::ROLE_ADMIN, User::ROLE_OWNER])) {
            abort(403, 'Hanya Admin yang dapat menambahkan laundry.');
        }

        $validated = $request->validate([
            'jas_id'           => 'required|exists:jas,id',
            'estimasi_selesai' => 'required|date|after:today',
            'nama_laundry'     => 'nullable|string|max:100',
            'biaya'            => 'nullable|numeric|min:0',
            'catatan'          => 'nullable|string',
        ]);

        $jas = Jas::findOrFail($validated['jas_id']);

        if ($jas->status !== 'tersedia') {
            return back()
                ->with('error', 'Jas tidak bisa dimasukkan ke laundry karena statusnya: ' . $jas->status . '.')
                ->withInput();
        }

        $sudahAda = Laundry::where('jas_id', $validated['jas_id'])
            ->whereIn('status', ['proses', 'selesai'])
            ->exists();

        if ($sudahAda) {
            return back()
                ->with('error', 'Jas ini sudah ada dalam antrian laundry yang aktif.')
                ->withInput();
        }

        $validated['masuk_oleh']         = auth()->id();
        $validated['tanggal_masuk']      = today();
        $validated['status']             = 'proses';
        $validated['no_invoice_laundry'] = Laundry::generateNoInvoice();

        // branch_id diambil otomatis dari jas yang dipilih
        $validated['branch_id'] = $jas->branch_id;

        $laundry = Laundry::create($validated);
        $jas->update(['status' => 'laundry']);

        return redirect()->route('laundry.invoice', $laundry)
                         ->with('success', 'Jas berhasil dimasukkan ke laundry!');
    }

    // =========================================================
    //  SHOW — Detail satu record laundry
    // =========================================================
    public function show(Laundry $laundry)
    {
        $this->authorizeForUser($laundry);

        $laundry->load(['jas', 'petugas', 'transaksi.customer', 'branch']);

        return view('laundry.show', compact('laundry'));
    }

    // =========================================================
    //  EDIT — Form edit laundry
    // =========================================================
    public function edit(Laundry $laundry)
    {
        $this->authorizeForUser($laundry);

        $user = auth()->user();

        if (!$user->hasRole([User::ROLE_ADMIN, User::ROLE_OWNER])) {
            abort(403, 'Hanya Admin yang dapat mengedit laundry.');
        }

        if ($laundry->status === 'diambil') {
            return back()->with('error', 'Laundry yang sudah diambil tidak bisa diedit.');
        }

        $laundry->load(['jas', 'branch']);

        return view('laundry.edit', compact('laundry'));
    }

    // =========================================================
    //  UPDATE — Simpan perubahan data laundry
    // =========================================================
    public function update(Request $request, Laundry $laundry)
    {
        $this->authorizeForUser($laundry);

        $user = auth()->user();

        if (!$user->hasRole([User::ROLE_ADMIN, User::ROLE_OWNER])) {
            abort(403, 'Hanya Admin yang dapat mengubah data laundry.');
        }

        if ($laundry->status === 'diambil') {
            return back()->with('error', 'Laundry yang sudah diambil tidak bisa diubah.');
        }

        $validated = $request->validate([
            'estimasi_selesai' => 'required|date',
            'nama_laundry'     => 'nullable|string|max:100',
            'biaya'            => 'nullable|numeric|min:0',
            'catatan'          => 'nullable|string',
        ]);

        $laundry->update($validated);

        return redirect()->route('laundry.index')
                         ->with('success', 'Data laundry berhasil diperbarui.');
    }

    // =========================================================
    //  DESTROY — Hapus record laundry
    // =========================================================
    public function destroy(Laundry $laundry)
    {
        $this->authorizeForUser($laundry);

        $user = auth()->user();

        if (!$user->hasRole([User::ROLE_ADMIN, User::ROLE_OWNER])) {
            abort(403, 'Hanya Admin yang dapat menghapus data laundry.');
        }

        if ($laundry->status !== 'proses') {
            return back()->with('error', 'Hanya laundry berstatus "proses" yang dapat dihapus.');
        }

        $laundry->jas->update(['status' => 'tersedia']);
        $laundry->delete();

        return back()->with('success', 'Data laundry berhasil dihapus.');
    }

    // =========================================================
    //  SELESAI — Tandai laundry sudah selesai
    // =========================================================
    public function selesai(Laundry $laundry)
    {
        $this->authorizeForUser($laundry);

        $user = auth()->user();

        if (!$user->hasRole([User::ROLE_ADMIN, User::ROLE_OWNER])) {
            abort(403, 'Hanya Admin yang dapat mengubah status laundry.');
        }

        if ($laundry->status !== 'proses') {
            return back()->with('error', 'Status laundry tidak valid untuk ditandai selesai.');
        }

        $laundry->update([
            'status'          => 'selesai',
            'tanggal_selesai' => today(),
        ]);

        return back()->with('success', 'Status laundry diperbarui ke Selesai!');
    }

    // =========================================================
    //  AMBIL — Tandai jas sudah diambil
    // =========================================================
    public function ambil(Laundry $laundry)
    {
        $this->authorizeForUser($laundry);

        $user = auth()->user();

        if (!$user->hasRole([User::ROLE_ADMIN, User::ROLE_OWNER])) {
            abort(403, 'Hanya Admin yang dapat menandai laundry diambil.');
        }

        if ($laundry->status !== 'selesai') {
            return back()->with('error', 'Laundry belum selesai, tidak bisa diambil.');
        }

        $laundry->update(['status' => 'diambil']);
        $laundry->jas->update(['status' => 'tersedia']);

        return back()->with('success', 'Jas telah diambil dari laundry dan siap disewa!');
    }

    // =========================================================
    //  RIWAYAT — Daftar laundry yang sudah diambil
    // =========================================================
    public function riwayat(Request $request)
    {
        $query = Laundry::forUser()
            ->with(['jas', 'transaksi.customer', 'petugas', 'branch'])
            ->where('status', 'diambil');

        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tanggal_selesai', $request->bulan)
                  ->whereYear('tanggal_selesai', $request->tahun);
        }

        $laundry = $query->latest('tanggal_selesai')->paginate(20)->withQueryString();

        return view('laundry.riwayat', compact('laundry'));
    }

    // =========================================================
    //  INVOICE — Tampilkan invoice di halaman web
    // =========================================================
    public function invoice(Laundry $laundry)
    {
        $this->authorizeForUser($laundry);

        $laundry->load(['jas', 'petugas', 'transaksi.customer', 'branch']);

        return view('laundry.invoice', compact('laundry'));
    }

    // =========================================================
    //  INVOICE PDF — Download invoice sebagai PDF (A5)
    // =========================================================
    public function invoicePdf(Laundry $laundry)
    {
        $this->authorizeForUser($laundry);

        $laundry->load(['jas', 'petugas', 'transaksi.customer', 'branch']);

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('laundry.invoice-pdf', compact('laundry'));
        $pdf->setPaper('A5', 'portrait');

        return $pdf->download('invoice-laundry-' . $laundry->no_invoice_laundry . '.pdf');
    }

    // =========================================================
    //  PRIVATE HELPER — Otorisasi akses berdasarkan role & cabang
    // =========================================================
    private function authorizeForUser(Laundry $laundry): void
    {
        $user = auth()->user();

        // Owner: bebas akses semua cabang
        if ($user->isOwner()) return;

        // Admin & CS: hanya bisa akses laundry dari cabang sendiri
        if ($user->hasRole([User::ROLE_ADMIN, User::ROLE_CS])) {
            if ($laundry->branch_id !== $user->branch_id) {
                abort(403, 'Data ini bukan milik cabang Anda.');
            }
            return;
        }

        abort(403, 'Anda tidak memiliki akses ke data laundry ini.');
    }
}