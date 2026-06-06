<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    // ─── Tampilkan halaman pengaturan ───────────────────────
    public function index()
    {
        $settings = Setting::all_map();
        return view('setting.index', compact('settings'));
    }

    // ─── Simpan semua pengaturan ────────────────────────────
    public function update(Request $request)
    {
        $request->validate([
            'nama_toko'    => 'required|string|max:100',
            'no_whatsapp'  => 'nullable|string|max:20',
            'alamat_toko'  => 'nullable|string|max:500',
            'warna_tema'   => 'required|string|max:7',
            'logo'         => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
        ]);

        Setting::set('nama_toko',   $request->nama_toko);
        Setting::set('no_whatsapp', $request->no_whatsapp ?? '');
        Setting::set('alamat_toko', $request->alamat_toko ?? '');
        Setting::set('warna_tema',  $request->warna_tema);

        // Upload logo baru jika ada
        if ($request->hasFile('logo')) {
            // Hapus logo lama
            $logoLama = Setting::get('logo');
            if ($logoLama && Storage::disk('public')->exists($logoLama)) {
                Storage::disk('public')->delete($logoLama);
            }
            $path = $request->file('logo')->store('settings', 'public');
            Setting::set('logo', $path);
        }

        // Hapus logo jika diminta
        if ($request->boolean('hapus_logo')) {
            $logoLama = Setting::get('logo');
            if ($logoLama && Storage::disk('public')->exists($logoLama)) {
                Storage::disk('public')->delete($logoLama);
            }
            Setting::set('logo', '');
        }

        return redirect()->route('setting.index')
            ->with('success', 'Pengaturan berhasil disimpan!');
    }
}