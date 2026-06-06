<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // =========================================================
    //  INDEX — Daftar user (admin lihat cabangnya + owner)
    // =========================================================
    public function index(Request $request)
    {
        $user     = auth()->user();
        $branchId = $user->branch_id;

        $query = User::with('branch')
            ->when(!$user->isOwner(), function ($q) use ($branchId) {
                // Admin: lihat user di cabangnya sendiri + semua owner
                $q->where(function ($sub) use ($branchId) {
                    $sub->where('branch_id', $branchId)
                        ->orWhere('role', 'owner');
                });
            })
            ->orderBy('role')
            ->orderBy('name');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status);
        }

        $users = $query->paginate(15)->withQueryString();

        $stats = [
            'total'    => User::when(!$user->isOwner(), fn($q) => $q->where(fn($s) =>
                            $s->where('branch_id', $branchId)->orWhere('role', 'owner')
                          ))->count(),
            'owner'    => User::where('role', 'owner')->count(),
            'admin'    => User::when(!$user->isOwner(), fn($q) => $q->where('branch_id', $branchId))
                            ->where('role', 'admin')->count(),
            'cs'       => User::when(!$user->isOwner(), fn($q) => $q->where('branch_id', $branchId))
                            ->where('role', 'cs')->count(),
            'nonaktif' => User::when(!$user->isOwner(), fn($q) => $q->where(fn($s) =>
                            $s->where('branch_id', $branchId)->orWhere('role', 'owner')
                          ))->where('is_active', false)->count(),
        ];

        $branches = Branch::where('is_active', true)->orderBy('nama')->get();

        return view('user.index', compact('users', 'stats', 'branches'));
    }

    // =========================================================
    //  CREATE — Form tambah user (owner only)
    // =========================================================
    public function create()
    {
        $branches = Branch::where('is_active', true)->orderBy('nama')->get();
        return view('user.create', compact('branches'));
    }

    // =========================================================
    //  STORE — Simpan user baru (owner only)
    // =========================================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:8|confirmed',
            'role'      => 'required|in:owner,admin,cs',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        if ($validated['role'] === 'owner') {
            $validated['branch_id'] = null;
        }

        $validated['password']  = Hash::make($validated['password']);
        $validated['is_active'] = true;

        User::create($validated);

        return redirect()->route('user.index')
            ->with('success', 'Akun berhasil dibuat!');
    }

    // =========================================================
    //  SHOW — Detail user
    // =========================================================
    public function show(User $user)
    {
        $user->load('branch');
        return view('user.show', compact('user'));
    }

    // =========================================================
    //  EDIT — Form edit user (owner only)
    // =========================================================
    public function edit(User $user)
    {
        $branches = Branch::where('is_active', true)->orderBy('nama')->get();
        return view('user.edit', compact('user', 'branches'));
    }

    // =========================================================
    //  UPDATE — Simpan perubahan user (owner only)
    // =========================================================
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'role'      => 'required|in:owner,admin,cs',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        if ($validated['role'] === 'owner') {
            $validated['branch_id'] = null;
        }

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8']);
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return redirect()->route('user.index')
            ->with('success', 'Akun berhasil diperbarui!');
    }

    // =========================================================
    //  TOGGLE — Aktif / nonaktifkan user (owner only)
    // =========================================================
    public function toggle(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }

        if ($user->isOwner()) {
            return back()->with('error', 'Akun Owner tidak dapat dinonaktifkan.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$status}.");
    }

    // =========================================================
    //  DESTROY — Hapus user (owner only)
    // =========================================================
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        if ($user->isOwner()) {
            return back()->with('error', 'Akun Owner tidak dapat dihapus.');
        }

        $user->delete();

        return redirect()->route('user.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}