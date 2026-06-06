<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasBranchScope;

class Customer extends Model
{
    use HasFactory, HasBranchScope;

    protected $fillable = [
        'nama',
        'no_hp',
        'email',
        'alamat',
        'foto_ktp',
        'branch_id',
    ];

    // ── Relasi ──────────────────────────────────────────────

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function transaksiAktif()
    {
        return $this->hasOne(Transaksi::class)
            ->whereIn('status', ['menunggu_ambil', 'dipinjam']);
    }

    // ── Accessor ─────────────────────────────────────────────

    public function getInitialsAttribute(): string
    {
        $words    = explode(' ', $this->nama);
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        return $initials;
    }
}