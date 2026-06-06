<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::withCount(['users', 'transaksi'])
            ->latest()->get();

        // Statistik per cabang untuk owner dashboard
        $stats = $branches->map(function ($b) {
            return [
                'id'              => $b->id,
                'nama'            => $b->nama,
                'kode'            => $b->kode,
                'is_active'       => $b->is_active,
                'total_user'      => $b->users_count,
                'transaksi_aktif' => $b->totalTransaksiAktif(),
                'pendapatan_bulan'=> $b->totalPendapatanBulanIni(),
            ];
        });

        return view('branches.index', compact('branches', 'stats'));
    }

    public function create()
    {
        return view('branches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'kode'     => 'required|string|max:10|unique:branches,kode',
            'alamat'   => 'nullable|string',
            'telepon'  => 'nullable|string|max:20',
            'email'    => 'nullable|email',
        ]);

        Branch::create($validated);

        return redirect()->route('branches.index')
            ->with('success', 'Cabang berhasil ditambahkan!');
    }

    public function edit(Branch $branch)
    {
        $users = User::where('branch_id', $branch->id)->get();
        return view('branches.edit', compact('branch', 'users'));
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:100',
            'kode'      => 'required|string|max:10|unique:branches,kode,' . $branch->id,
            'alamat'    => 'nullable|string',
            'telepon'   => 'nullable|string|max:20',
            'email'     => 'nullable|email',
            'is_active' => 'boolean',
        ]);

        $branch->update($validated);

        return redirect()->route('branches.index')
            ->with('success', 'Cabang berhasil diperbarui!');
    }

    public function destroy(Branch $branch)
    {
        // Cegah hapus cabang yang masih punya user aktif
        if ($branch->users()->where('is_active', true)->exists()) {
            return back()->with('error', 'Cabang masih memiliki user aktif, tidak bisa dihapus.');
        }

        // Cegah hapus cabang yang masih ada transaksi aktif
        if ($branch->transaksi()->whereIn('status', ['menunggu_ambil', 'dipinjam'])->exists()) {
            return back()->with('error', 'Cabang masih memiliki transaksi aktif, tidak bisa dihapus.');
        }

        $branch->update(['is_active' => false]);

        return redirect()->route('branches.index')
            ->with('success', 'Cabang berhasil dinonaktifkan.');
    }

    // Owner: switch filter cabang
    public function switchBranch(Request $request)
    {
        $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        session(['filter_branch_id' => $request->branch_id]);

        return back()->with('success',
            $request->branch_id
                ? 'Menampilkan data cabang: ' . Branch::find($request->branch_id)->nama
                : 'Menampilkan semua cabang.'
        );
    }
}