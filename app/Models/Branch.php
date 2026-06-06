<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'kode',
        'alamat',
        'telepon',
        'email',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ── Relasi ──
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function jas()
    {
        return $this->hasMany(Jas::class);
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function laundry()
    {
        return $this->hasMany(Laundry::class);
    }

    // ── Statistik cabang ──
    public function totalTransaksiAktif(): int
    {
        return $this->transaksi()->whereIn('status', ['menunggu_ambil', 'dipinjam'])->count();
    }

    public function totalPendapatanBulanIni(): float
    {
        return $this->transaksi()
            ->where('status', 'dikembalikan')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_harga');
    }
}