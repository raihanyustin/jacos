<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Pengaturan website sederhana (key → value JSON), diedit dari admin.
 * Nilai di-cache supaya tidak query database di setiap halaman.
 */
class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    protected $casts = [
        'value' => 'array',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        try {
            return Cache::rememberForever("site_setting.{$key}", function () use ($key, $default) {
                if (!Schema::hasTable('site_settings')) {
                    return $default;
                }

                return static::where('key', $key)->value('value') ?? $default;
            });
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("site_setting.{$key}");
    }

    /** Daftar keyword global (dipakai di meta keywords semua halaman). */
    public static function seoKeywords(): array
    {
        $value = static::get('seo_keywords', []);

        return collect(is_array($value) ? $value : [])
            ->map(fn ($k) => trim((string) $k))
            ->filter()
            ->values()
            ->all();
    }
}
