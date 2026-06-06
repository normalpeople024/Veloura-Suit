<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    // =========================================================
    //  INDEX — Daftar customer per cabang
    // =========================================================
    public function index(Request $request)
    {
        $user     = auth()->user();
        $branchId = $user->branch_id;

        $query = Customer::withCount('transaksi')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId));

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('no_hp', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        return view('customer.index', compact('customers'));
    }

    // =========================================================
    //  CREATE — Form tambah customer baru
    // =========================================================
    public function create()
    {
        return view('customer.create');
    }

    // =========================================================
    //  STORE — Simpan customer baru
    // =========================================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'no_hp'    => 'required|string|max:20',
            'email'    => 'nullable|email|max:100',
            'alamat'   => 'nullable|string',
            'foto_ktp' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('foto_ktp')) {
            $validated['foto_ktp'] = $request->file('foto_ktp')->store('ktp', 'public');
        }

        // Otomatis set branch_id sesuai user yang login
        $validated['branch_id'] = auth()->user()->branch_id;

        $customer = Customer::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'customer' => $customer]);
        }

        return redirect()->route('customer.index')
            ->with('success', 'Customer berhasil ditambahkan!');
    }

    // =========================================================
    //  SHOW — Detail customer
    // =========================================================
    public function show(Customer $customer)
    {
        $customer->load(['transaksi.jas']);
        return view('customer.show', compact('customer'));
    }

    // =========================================================
    //  EDIT — Form edit customer
    // =========================================================
    public function edit(Customer $customer)
    {
        return view('customer.edit', compact('customer'));
    }

    // =========================================================
    //  UPDATE — Perbarui data customer
    // =========================================================
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'no_hp'    => 'required|string|max:20',
            'email'    => 'nullable|email|max:100',
            'alamat'   => 'nullable|string',
            'foto_ktp' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('foto_ktp')) {
            // Hapus foto lama jika ada
            if ($customer->foto_ktp && Storage::disk('public')->exists($customer->foto_ktp)) {
                Storage::disk('public')->delete($customer->foto_ktp);
            }
            $validated['foto_ktp'] = $request->file('foto_ktp')->store('ktp', 'public');
        }

        $customer->update($validated);

        return redirect()->route('customer.show', $customer)
            ->with('success', 'Data customer diperbarui!');
    }

    // =========================================================
    //  DESTROY — Hapus customer
    // =========================================================
    public function destroy(Customer $customer)
    {
        if ($customer->transaksi()->exists()) {
            return back()->with('error', 'Customer memiliki riwayat transaksi, tidak dapat dihapus.');
        }

        if ($customer->foto_ktp && Storage::disk('public')->exists($customer->foto_ktp)) {
            Storage::disk('public')->delete($customer->foto_ktp);
        }

        $customer->delete();

        return redirect()->route('customer.index')
            ->with('success', 'Customer berhasil dihapus.');
    }

    // =========================================================
    //  SEARCH — Cari customer (untuk dropdown transaksi)
    // =========================================================
    public function search(Request $request)
    {
        $user     = auth()->user();
        $branchId = $user->branch_id;

        $customers = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->q . '%')
                  ->orWhere('no_hp', 'like', '%' . $request->q . '%');
            })
            ->limit(10)
            ->get(['id', 'nama', 'no_hp', 'email']);

        return response()->json($customers);
    }
}