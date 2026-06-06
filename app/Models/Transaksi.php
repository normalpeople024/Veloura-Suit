<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Traits\HasBranchScope;

class Transaksi extends Model
{
    use HasFactory, HasBranchScope;

    protected $table = 'transaksi';

    protected $fillable = [
        'no_invoice',
        'customer_id',
        'jas_id',
        'admin_id',
        'tanggal_sewa',
        'tanggal_kembali',
        'tanggal_dikembalikan',
        'harga_per_hari',
        'total_harga',
        'denda',
        'status',
        'status_pembayaran',
        'qr_code',
        'catatan',
        'cs_ambil_id',
        'cs_kembali_id',
        'waktu_ambil',
        'waktu_kembali',
        'catatan_kembali',
    ];

    protected $casts = [
        'tanggal_sewa'         => 'date',
        'tanggal_kembali'      => 'date',
        'tanggal_dikembalikan' => 'date',
        'waktu_ambil'          => 'datetime',
        'waktu_kembali'        => 'datetime',
        'harga_per_hari'       => 'decimal:2',
        'total_harga'          => 'decimal:2',
        'denda'                => 'decimal:2',
    ];

    // ─── Relasi ────────────────────────────────────────────────

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function jas()
    {
        return $this->belongsTo(Jas::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function branch()
    {
        return $this->belongsTo(\App\Models\Branch::class);
    }

    public function csAmbil()
    {
        return $this->belongsTo(User::class, 'cs_ambil_id');
    }

    public function csKembali()
    {
        return $this->belongsTo(User::class, 'cs_kembali_id');
    }

    public function laundry()
    {
        return $this->hasOne(Laundry::class);
    }

    // ─── Generate ──────────────────────────────────────────────

    public static function generateNoInvoice(): string
    {
        $year  = date('Y');
        $month = date('m');
        $last  = static::whereYear('created_at', $year)
                        ->whereMonth('created_at', $month)
                        ->orderByDesc('id')
                        ->first();
        $num = $last ? ((int) substr($last->no_invoice, -4)) + 1 : 1;
        return 'VS-' . $year . $month . '-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public static function generateQrCode(): string
    {
        return Str::upper(Str::random(12));
    }

    // ─── Status Helpers ────────────────────────────────────────

    /**
     * Apakah perlu PERINGATAN?
     * True mulai hari H (tanggal_kembali) jika belum dikembalikan.
     *
     * Contoh: tanggal_kembali = 22 Mei
     *   → 22 Mei (hari H) = true → tampilkan badge peringatan
     *   → 23 Mei dst      = true → tampilkan badge peringatan + denda
     */
    public function isDenied(): bool
    {
        return now()->startOfDay()->gte($this->tanggal_kembali)
            && $this->status === 'dipinjam';
    }

    /**
     * Apakah sudah melewati batas toleransi (H+1) sehingga KENA DENDA?
     * Denda baru dihitung jika dikembalikan SETELAH hari H.
     *
     * Contoh: tanggal_kembali = 22 Mei
     *   → Dikembalikan 22 Mei = false → tidak kena denda
     *   → Dikembalikan 23 Mei = true  → kena denda 1 hari
     */
    public function isTerlambatDenda(): bool
    {
        return today()->gt($this->tanggal_kembali)
            && $this->status === 'dipinjam';
    }

    /**
     * Hitung denda keterlambatan.
     * Mulai dihitung dari H+1 (bukan hari H).
     * Besaran denda = 50% harga sewa per hari.
     *
     * | Tanggal Kembali | Dikembalikan | Hari Telat | Denda        |
     * |-----------------|--------------|------------|--------------|
     * | 22 Mei          | 22 Mei       | 0          | Rp 0         |
     * | 22 Mei          | 23 Mei       | 1          | 1 × 50%/hari |
     * | 22 Mei          | 25 Mei       | 3          | 3 × 50%/hari |
     */
    public function hitungDenda(): float
    {
        if (!$this->isTerlambatDenda()) return 0;

        $hariTerlambat = $this->tanggal_kembali->diffInDays(today());

        return $hariTerlambat * ($this->harga_per_hari * 0.5);
    }

    // ─── Label ─────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu_ambil' => 'Menunggu Ambil',
            'dipinjam'       => 'Dipinjam',
            'dikembalikan'   => 'Dikembalikan',
            'dibatalkan'     => 'Dibatalkan',
            default          => '-',
        };
    }
}