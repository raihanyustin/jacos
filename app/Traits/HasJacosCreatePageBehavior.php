<?php

namespace App\Traits;

use Filament\Actions\Action;

trait HasJacosCreatePageBehavior
{
    // Wajib menggunakan 'public static function' sesuai bawaan CreateRecord Filament
    public static function canCreateAnother(): bool
    {
        return false;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Back')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(static::getResource()::getUrl('index')),
        ];
    }

    // Otomatis refresh dan kembali ke halaman tabel sebelumnya setelah klik Create
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}