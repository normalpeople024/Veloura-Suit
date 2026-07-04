<?php

namespace App\Http\Controllers;

use App\Models\Jas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class JasController extends Controller
{
    // =========================================================
    //  INDEX — Daftar jas (filter by branch untuk admin/cs)
    // =========================================================
    public function index(Request $request)
    {
        $user     = Auth::user();
        $branchId = $user->branch_id; // null untuk Owner

        $query = Jas::with('branch')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId));

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('kode', 'like', '%' . $request->search . '%')
                  ->orWhere('warna', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('ukuran')) {
            $query->where('ukuran', $request->ukuran);
        }

        $jas = $query->latest()->paginate(12)->withQueryString();

        $stats = [
            'tersedia'    => Jas::when($branchId, fn($q) => $q->where('branch_id', $branchId))->where('status', 'tersedia')->count(),
            'dipinjam'    => Jas::when($branchId, fn($q) => $q->where('branch_id', $branchId))->where('status', 'dipinjam')->count(),
            'laundry'     => Jas::when($branchId, fn($q) => $q->where('branch_id', $branchId))->where('status', 'laundry')->count(),
            'maintenance' => Jas::when($branchId, fn($q) => $q->where('branch_id', $branchId))->where('status', 'maintenance')->count(),
        ];

        return view('jas.index', compact('jas', 'stats'));
    }

    // =========================================================
    //  CREATE — Form tambah jas baru
    // =========================================================
    public function create()
    {
        $kode = Jas::generateKode();
        return view('jas.create', compact('kode'));
    }

    // =========================================================
    //  STORE — Simpan jas baru
    // =========================================================
    public function store(Request $request)
    {
        $user     = Auth::user();
        $validated = $request->validate([
            'nama'       => 'required|string|max:100',
            'ukuran'     => 'required|in:XS,S,M,L,XL,XXL',
            'warna'      => 'required|string|max:50',
            'merk'       => 'nullable|string|max:100',
            'deskripsi'  => 'nullable|string',
            'harga_sewa' => 'required|numeric|min:0',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['kode']      = Jas::generateKode() . '-P';
        $validated['branch_id'] = $user->branch_id; // otomatis set branch

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $validated['foto'] = $request->file('foto')->store('jas', 'public');
        }

        Jas::create($validated);

        return redirect()->route('jas.index')
            ->with('success', 'Jas berhasil ditambahkan!');
    }

    // =========================================================
    //  SHOW — Detail satu jas
    // =========================================================
    public function show(Jas $jas)
    {
        $riwayat = $jas->transaksi()->with('customer')->latest()->limit(10)->get();
        return view('jas.show', compact('jas', 'riwayat'));
    }

    // =========================================================
    //  EDIT — Form edit jas
    // =========================================================
    public function edit(Jas $jas)
    {
        return view('jas.edit', compact('jas'));
    }

    // =========================================================
    //  UPDATE — Simpan perubahan jas
    // =========================================================
    public function update(Request $request, Jas $jas)
    {
        $validated = $request->validate([
            'nama'       => 'required|string|max:100',
            'ukuran'     => 'required|in:XS,S,M,L,XL,XXL',
            'warna'      => 'required|string|max:50',
            'merk'       => 'nullable|string|max:100',
            'deskripsi'  => 'nullable|string',
            'harga_sewa' => 'required|numeric|min:0',
            'status'     => 'required|in:tersedia,dipinjam,laundry,maintenance,rusak',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            if ($jas->foto && Storage::disk('public')->exists($jas->foto)) {
                Storage::disk('public')->delete($jas->foto);
            }
            $validated['foto'] = $request->file('foto')->store('jas', 'public');
        } else {
            unset($validated['foto']);
        }

        $jas->update($validated);

        return redirect()->route('jas.show', $jas)
            ->with('success', 'Data jas berhasil diperbarui!');
    }

    // =========================================================
    //  DESTROY — Hapus jas
    // =========================================================
    public function destroy(Jas $jas)
    {
        if ($jas->status === 'dipinjam') {
            return back()->with('error', 'Jas sedang dipinjam, tidak dapat dihapus.');
        }

        if ($jas->foto && Storage::disk('public')->exists($jas->foto)) {
            Storage::disk('public')->delete($jas->foto);
        }

        $jas->delete();

        return redirect()->route('jas.index')
            ->with('success', 'Jas berhasil dihapus.');
    }
}