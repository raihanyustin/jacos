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
            static::recordAdminLog($model, 'Menambahkan', 'Menambahkan');
        });

        static::updated(function (Model $model) {
            static::recordAdminLog($model, 'Mengubah', 'Mengubah');
        });

        static::deleted(function (Model $model) {
            static::recordAdminLog($model, 'Menghapus', 'Menghapus');
        });
    }

    protected static function recordAdminLog(Model $model, string $actionBadge, string $verb): void
    {
        if ($model->wasChanged('sort_order') && count($model->getChanges()) <= 3 && $actionBadge === 'Mengubah') {
            return;
        }

        $user = Auth::user();
        $adminName = $user ? $user->name : 'System';
        $moduleName = class_basename($model);

        $itemTitle = $model->title
            ?? $model->name
            ?? $model->heading
            ?? $model->child_name
            ?? ('ID #' . $model->getKey());

        // Tanpa nama admin di depan keterangan karena sudah ada kolom Nama Admin tersendiri
        ActivityLog::create([
            'user_id'     => $user?->id,
            'admin_name'  => $adminName,
            'action'      => $actionBadge,
            'module'      => $moduleName,
            'description' => "{$verb} {$moduleName}: \"{$itemTitle}\"",
        ]);
    }
}