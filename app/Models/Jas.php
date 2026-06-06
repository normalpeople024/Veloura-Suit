<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasBranchScope;

class Jas extends Model
{
    use HasFactory, HasBranchScope;

    protected $table = 'jas';

    protected $fillable = [
        'kode',
        'nama',
        'ukuran',
        'warna',
        'merk',
        'deskripsi',
        'harga_sewa',
        'status',
        'foto',
        'branch_id',
    ];

    protected $casts = [
        'harga_sewa' => 'decimal:2',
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

    public function laundry()
    {
        return $this->hasMany(Laundry::class);
    }

    // ── Accessor ─────────────────────────────────────────────

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'tersedia'    => '<span class="badge-status badge-tersedia">Tersedia</span>',
            'dipinjam'    => '<span class="badge-status badge-dipinjam">Dipinjam</span>',
            'laundry'     => '<span class="badge-status badge-laundry">Laundry</span>',
            'maintenance' => '<span class="badge-status badge-maintenance">Maintenance</span>',
            'rusak'       => '<span class="badge-status badge-rusak">Rusak</span>',
            default       => '<span class="badge-status">-</span>',
        };
    }

    // ── Generate Kode ─────────────────────────────────────────

    public static function generateKode(): string
    {
        $last = static::orderByDesc('id')->first();
        $num  = $last ? ((int) substr($last->kode, 4)) + 1 : 1;
        return 'JAS-' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}