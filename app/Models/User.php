<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'branch_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // ──────────────────────────────────────────
    // ROLE CONSTANTS — hanya 3 role
    // ──────────────────────────────────────────
    const ROLE_OWNER = 'owner'; // Owner / Super Admin — akses semua cabang
    const ROLE_ADMIN = 'admin'; // Admin — kelola 1 cabang
    const ROLE_CS    = 'cs';    // CS — operasional harian 1 cabang

    // ──────────────────────────────────────────
    // ROLE HELPER METHODS
    // ──────────────────────────────────────────

    /**
     * Owner — akses semua cabang, semua fitur
     */
    public function isOwner(): bool
    {
        return $this->role === self::ROLE_OWNER;
    }

    /**
     * Admin — kelola data 1 cabang
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * CS — operasional harian 1 cabang
     */
    public function isCS(): bool
    {
        return $this->role === self::ROLE_CS;
    }

    /**
     * Alias untuk kompatibilitas kode lama yang masih pakai isSuperAdmin()
     * @deprecated Gunakan isOwner() sebagai gantinya
     */
    public function isSuperAdmin(): bool
    {
        return $this->isOwner();
    }

    /**
     * Cek apakah user punya salah satu dari role yang diberikan
     * Contoh: $user->hasRole(['owner', 'admin'])
     */
    public function hasRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }

    /**
     * Owner atau Admin — bisa akses fitur manajemen
     */
    public function isManagement(): bool
    {
        return $this->hasRole([self::ROLE_OWNER, self::ROLE_ADMIN]);
    }

    /**
     * Label tampilan untuk badge di UI
     */
    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_OWNER => 'Owner',
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_CS    => 'CS',
            default          => 'Unknown',
        };
    }

    /**
     * Daftar semua role valid — dipakai di validation
     */
    public static function roles(): array
    {
        return [
            self::ROLE_OWNER,
            self::ROLE_ADMIN,
            self::ROLE_CS,
        ];
    }

    // ──────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────

    /**
     * Filter user yang aktif
     * Contoh: User::active()->get()
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Filter berdasarkan role
     * Contoh: User::byRole('admin')->get()
     */
    public function scopeByRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Filter berdasarkan cabang
     * Contoh: User::byBranch(1)->get()
     */
    public function scopeByBranch($query, int $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    // ──────────────────────────────────────────
    // RELASI
    // ──────────────────────────────────────────

    /**
     * Cabang tempat user bertugas (null untuk Owner)
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function transaksiDibuat()
    {
        return $this->hasMany(Transaksi::class, 'admin_id');
    }

    public function transaksiAmbil()
    {
        return $this->hasMany(Transaksi::class, 'cs_ambil_id');
    }

    public function transaksiKembali()
    {
        return $this->hasMany(Transaksi::class, 'cs_kembali_id');
    }

    public function laundryMasuk()
    {
        return $this->hasMany(Laundry::class, 'masuk_oleh');
    }
}