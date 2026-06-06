<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    // ─── Ambil satu nilai setting ───────────────────────────
    public static function get(string $key, $default = null): mixed
    {
        return Cache::rememberForever('setting_' . $key, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting?->value ?? $default;
        });
    }

    // ─── Simpan / update satu nilai setting ─────────────────
    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('setting_' . $key);
    }

    // ─── Ambil semua setting sebagai array key => value ──────
    public static function all_map(): array
    {
        return static::all()->pluck('value', 'key')->toArray();
    }
}