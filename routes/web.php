<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaundryController;
use App\Http\Controllers\ScannerController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

// ── Auth (Breeze) ──
require __DIR__.'/auth.php';

// ── Landing Page (publik) ──
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    $jasCollection = \App\Models\Jas::where('kode', 'like', '%-P')
                        ->orderBy('nama')
                        ->get();
    return view('landing', compact('jasCollection'));
})->name('landing');

// ── Protected Routes ──
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ──────────────────────────────────────────
    // OWNER ONLY — kelola user, cabang, laporan
    // ──────────────────────────────────────────
    Route::middleware('role:owner')->group(function () {

        Route::resource('branches', BranchController::class);
        Route::post('branches/switch', [BranchController::class, 'switchBranch'])
            ->name('branches.switch');

        Route::post('user', [UserController::class, 'store'])->name('user.store');
        Route::get('user/create', [UserController::class, 'create'])->name('user.create');
        Route::get('user/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::put('user/{user}', [UserController::class, 'update'])->name('user.update');
        Route::delete('user/{user}', [UserController::class, 'destroy'])->name('user.destroy');
        Route::post('user/{user}/toggle', [UserController::class, 'toggle'])->name('user.toggle');

        Route::get('laporan/global', [LaporanController::class, 'global'])
            ->name('laporan.global');
    });

    // ──────────────────────────────────────────
    // OWNER & ADMIN — lihat user & laporan
    // ──────────────────────────────────────────
    Route::middleware('role:owner,admin')->group(function () {

        Route::get('user', [UserController::class, 'index'])->name('user.index');
        Route::get('user/{user}', [UserController::class, 'show'])->name('user.show');

        Route::get('laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');
        Route::get('laporan/export-excel', [LaporanController::class, 'exportExcel'])
            ->name('laporan.exportExcel');
        Route::get('laporan/export-pdf', [LaporanController::class, 'exportPdf'])
            ->name('laporan.exportPdf');
    });

    // ──────────────────────────────────────────
    // ADMIN & CS — CRUD jas, customer, transaksi
    // ──────────────────────────────────────────
    Route::middleware('role:admin,cs')->group(function () {

        // Jas — full CRUD
        Route::get('jas/create', [JasController::class, 'create'])->name('jas.create');
        Route::post('jas', [JasController::class, 'store'])->name('jas.store');
        Route::get('jas/{jas}/edit', [JasController::class, 'edit'])->name('jas.edit');
        Route::put('jas/{jas}', [JasController::class, 'update'])->name('jas.update');
        Route::delete('jas/{jas}', [JasController::class, 'destroy'])->name('jas.destroy');

        // Customer — full CRUD
        Route::get('customer/create', [CustomerController::class, 'create'])->name('customer.create');
        Route::post('customer', [CustomerController::class, 'store'])->name('customer.store');
        Route::get('customer/{customer}/edit', [CustomerController::class, 'edit'])->name('customer.edit');
        Route::put('customer/{customer}', [CustomerController::class, 'update'])->name('customer.update');
        Route::delete('customer/{customer}', [CustomerController::class, 'destroy'])->name('customer.destroy');

        // Transaksi — buat & batalkan
        Route::get('transaksi/create', [TransaksiController::class, 'create'])
            ->name('transaksi.create');
        Route::post('transaksi', [TransaksiController::class, 'store'])
            ->name('transaksi.store');
        Route::post('transaksi/{transaksi}/batalkan', [TransaksiController::class, 'batalkan'])
            ->name('transaksi.batalkan');

        // Laundry — CRUD
        Route::get('laundry/create', [LaundryController::class, 'create'])
            ->name('laundry.create');
        Route::post('laundry', [LaundryController::class, 'store'])
            ->name('laundry.store');
        Route::get('laundry/{laundry}/edit', [LaundryController::class, 'edit'])
            ->name('laundry.edit');
        Route::put('laundry/{laundry}', [LaundryController::class, 'update'])
            ->name('laundry.update');
        Route::delete('laundry/{laundry}', [LaundryController::class, 'destroy'])
            ->name('laundry.destroy');

        // Scanner — aksi (hanya admin & cs)
        Route::post('scanner/{transaksi}/ambil', [ScannerController::class, 'konfirmasiAmbil'])
            ->name('scanner.ambil');
        Route::post('scanner/{transaksi}/kembali', [ScannerController::class, 'konfirmasiKembali'])
            ->name('scanner.kembali');
        Route::post('scanner/{transaksi}/laundry', [ScannerController::class, 'masukLaundry'])
            ->name('scanner.laundry');
    });

    // ──────────────────────────────────────────
    // SEMUA ROLE — view only (owner, admin, cs)
    // ──────────────────────────────────────────
    Route::middleware('role:owner,admin,cs')->group(function () {

        // ── Jas ──
        Route::get('jas', [JasController::class, 'index'])->name('jas.index');
        Route::get('jas/{jas}', [JasController::class, 'show'])->name('jas.show');

        // ── Customer ── (static sebelum wildcard)
        Route::get('customer/search', [CustomerController::class, 'search'])->name('customer.search');
        Route::get('customer', [CustomerController::class, 'index'])->name('customer.index');
        Route::get('customer/{customer}', [CustomerController::class, 'show'])->name('customer.show');

        // ── Transaksi ── (static sebelum wildcard)
        Route::get('transaksi', [TransaksiController::class, 'index'])
            ->name('transaksi.index');
        Route::get('transaksi/hitung-harga', [TransaksiController::class, 'hitungHarga'])
            ->name('transaksi.hitungHarga');
        Route::get('penyewaan', [TransaksiController::class, 'jasAktif'])
            ->name('transaksi.jasAktif');
        Route::get('transaksi/{transaksi}', [TransaksiController::class, 'show'])
            ->name('transaksi.show');
        Route::get('transaksi/{transaksi}/invoice', [TransaksiController::class, 'invoice'])
            ->name('transaksi.invoice');
        Route::post('transaksi/{transaksi}/ambil', [TransaksiController::class, 'konfirmasiAmbil'])
            ->name('transaksi.ambil');
        Route::post('transaksi/{transaksi}/kembali', [TransaksiController::class, 'konfirmasiKembali'])
            ->name('transaksi.kembali');
        Route::patch('transaksi/{transaksi}/pembayaran', [TransaksiController::class, 'updatePembayaran'])
            ->name('transaksi.updatePembayaran');

        // ── Laundry ── (static sebelum wildcard)
        Route::get('laundry', [LaundryController::class, 'index'])
            ->name('laundry.index');
        Route::get('laundry/riwayat', [LaundryController::class, 'riwayat'])
            ->name('laundry.riwayat');
        Route::get('laundry/{laundry}', [LaundryController::class, 'show'])
            ->name('laundry.show');
        Route::get('laundry/{laundry}/invoice', [LaundryController::class, 'invoice'])
            ->name('laundry.invoice');
        Route::get('laundry/{laundry}/invoice-pdf', [LaundryController::class, 'invoicePdf'])
            ->name('laundry.invoicePdf');
        Route::post('laundry/{laundry}/selesai', [LaundryController::class, 'selesai'])
            ->name('laundry.selesai');
        Route::post('laundry/{laundry}/ambil', [LaundryController::class, 'ambil'])
            ->name('laundry.ambil');

        // ── Scanner ── (view & scan — semua role bisa akses)
        Route::get('scanner', [ScannerController::class, 'index'])->name('scanner.index');
        Route::post('scanner/scan', [ScannerController::class, 'scan'])->name('scanner.scan');

        // ── Setting ──
        Route::get('setting', [SettingController::class, 'index'])->name('setting.index');
        Route::put('setting', [SettingController::class, 'update'])->name('setting.update');
    });
});