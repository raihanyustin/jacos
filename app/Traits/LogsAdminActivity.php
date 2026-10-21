<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait LogsAdminActivity
{
    public static function bootLogsAdminActivity(): void
    {
        static::created(function (Model $model) {
            static::recordAdminLog($model, 'Menambahkan', 'menambahkan');
        });

        static::updated(function (Model $model) {
            static::recordAdminLog($model, 'Mengubah', 'mengubah');
        });

        static::deleted(function (Model $model) {
            static::recordAdminLog($model, 'Menghapus', 'menghapus');
        });
    }

    protected static function recordAdminLog(Model $model, string $actionBadge, string $verb): void
    {
        // Hindari duplikasi log saat sistem melakukan sinkronisasi urutan otomatis
        if ($model->wasChanged('sort_order') && count($model->getChanges()) <= 3 && $actionBadge === 'Mengubah') {
            return;
        }

        $user = Auth::user();
        $adminName = $user ? $user->name : 'System / Seeder';
        $moduleName = class_basename($model);

        $itemTitle = $model->title
            ?? $model->name
            ?? $model->heading
            ?? $model->child_name
            ?? ('ID #' . $model->getKey());

        ActivityLog::create([
            'user_id'     => $user?->id,
            'admin_name'  => $adminName,
            'action'      => $actionBadge,
            'module'      => $moduleName,
            'description' => "{$adminName} {$verb} {$moduleName}: \"{$itemTitle}\"",
        ]);
    }
}