<?php

namespace App\Traits;

use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;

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
                ->hidden(fn (): bool => $this->record instanceof \App\Models\User && $this->record->getKey() === auth()->id())
                ->requiresConfirmation()
                ->modalDescription('Ketik kata "Delete" di bawah ini untuk mengonfirmasi penghapusan data.')
                ->form([
                    TextInput::make('confirm_text')
                        ->label('Ketik "Delete" untuk konfirmasi')
                        ->placeholder('Delete')
                        ->required()
                        ->rules(['in:Delete'])
                        ->validationMessages([
                            'in' => 'Penulisan harus persis "Delete".',
                        ]),
                ]),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}