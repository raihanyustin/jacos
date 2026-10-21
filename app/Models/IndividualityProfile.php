<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndividualityProfile extends Model
{
    use \App\Traits\LogsAdminActivity;
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static bool $isSyncing = false;

    protected static function booted(): void
    {
        // Saat Admin menambahkan data baru: otomatis jadi urutan 1 dan aktif
        static::creating(function (IndividualityProfile $profile) {
            static::query()->increment('sort_order');
            $profile->sort_order = 1;
            $profile->is_active = true;
            $profile->shape = 'square';
        });

        // Jika Admin mengaktifkan data lama (urutan > 10) dari tabel Filament, naikkan ke urutan 1
        static::updating(function (IndividualityProfile $profile) {
            if (!static::$isSyncing && $profile->isDirty('is_active') && $profile->is_active) {
                static::query()->where('id', '!=', $profile->id)->increment('sort_order');
                $profile->sort_order = 1;
            }
        });

        static::created(function () {
            static::syncTopTenActive();
        });

        static::updated(function () {
            if (!static::$isSyncing) {
                static::syncTopTenActive();
            }
        });

        static::deleted(function () {
            static::syncTopTenActive();
        });
    }

    /**
     * Pastikan nomor urut selalu rapi (1, 2, 3...)
     * Urutan 1 - 10 wajib Aktif (Tampil di Homepage)
     * Urutan 11 ke atas otomatis Tidak Aktif di Homepage
     */
    public static function syncTopTenActive(): void
    {
        if (static::$isSyncing) {
            return;
        }

        static::$isSyncing = true;

        $profiles = static::query()
            ->orderBy('sort_order', 'asc')
            ->orderBy('updated_at', 'desc')
            ->get();

        foreach ($profiles as $index => $item) {
            $newOrder = $index + 1;
            $shouldBeActive = $newOrder <= 10;

            if ($item->sort_order !== $newOrder || $item->is_active !== $shouldBeActive) {
                $item->updateQuietly([
                    'sort_order' => $newOrder,
                    'is_active'  => $shouldBeActive,
                ]);
            }
        }

        static::$isSyncing = false;
    }
}
