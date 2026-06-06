<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * Tambahkan trait ini ke semua model yang butuh filter per cabang:
 * Jas, Transaksi, Customer, Laundry
 *
 * Cara pakai di controller:
 *   Jas::forUser()->latest()->paginate(12);
 */
trait HasBranchScope
{
    /**
     * Scope otomatis filter data sesuai cabang user yang login.
     * Owner bisa lihat semua atau filter by session 'filter_branch_id'.
     * Admin & CS hanya bisa lihat cabang sendiri.
     */
    public function scopeForUser(Builder $query): Builder
    {
        $user = auth()->user();

        if (!$user) return $query;

        // Owner: lihat semua, atau filter by pilihan cabang
        if ($user->isOwner()) {
            $filterId = session('filter_branch_id');
            if ($filterId) {
                return $query->where($this->getTable() . '.branch_id', $filterId);
            }
            return $query; // semua cabang
        }

        // Admin & CS: hanya cabang sendiri
        return $query->where($this->getTable() . '.branch_id', $user->branch_id);
    }

    /**
     * Set branch_id otomatis saat create jika belum diisi
     */
    protected static function bootHasBranchScope(): void
    {
        static::creating(function ($model) {
            if (empty($model->branch_id) && auth()->check()) {
                $model->branch_id = auth()->user()->branch_id;
            }
        });
    }
}