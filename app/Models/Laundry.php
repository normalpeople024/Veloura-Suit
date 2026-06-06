<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasBranchScope;

class Laundry extends Model
{
    use HasFactory, HasBranchScope;

    protected $table = 'laundry';

    protected $fillable = [
        'no_invoice_laundry',
        'jas_id',
        'masuk_oleh',
        'tanggal_masuk',
        'estimasi_selesai',
        'tanggal_selesai',
        'nama_laundry',
        'biaya',
        'catatan',
        'status',
        'branch_id',
    ];

    protected $casts = [
        'tanggal_masuk'    => 'date',
        'estimasi_selesai' => 'date',
        'tanggal_selesai'  => 'date',
        'biaya'            => 'decimal:2',
    ];

    // ── Relasi ────────────────────────────────────────────────

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function jas()
    {
        return $this->belongsTo(Jas::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'masuk_oleh');
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'jas_id', 'jas_id')
                    ->whereIn('status', ['menunggu_ambil', 'dipinjam', 'dikembalikan'])
                    ->latest();
    }

    // ── Generate No Invoice Laundry ──────────────────────────

    public static function generateNoInvoice(): string
    {
        $year  = date('Y');
        $month = date('m');

        $last = static::whereYear('created_at', $year)
                       ->whereMonth('created_at', $month)
                       ->orderByDesc('id')
                       ->first();

        $num = $last ? ((int) substr($last->no_invoice_laundry, -4)) + 1 : 1;

        return 'LDR-' . $year . $month . '-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}