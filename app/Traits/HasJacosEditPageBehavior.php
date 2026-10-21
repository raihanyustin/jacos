<?php

namespace App\Traits;

use Filament\Actions;
use Filament\Actions\Action;

trait HasJacosEditPageBehavior
{
    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Back')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(static::getResource()::getUrl('index')),

            Actions\DeleteAction::make()
                ->hidden(fn (): bool => $this->record instanceof \App\Models\User && $this->record->getKey() === auth()->id()),
        ];
    }

    // Otomatis refresh dan kembali ke halaman tabel sebelumnya setelah klik Save
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}