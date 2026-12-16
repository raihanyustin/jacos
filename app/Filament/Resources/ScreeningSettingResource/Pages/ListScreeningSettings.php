<?php

namespace App\Filament\Resources\ScreeningSettingResource\Pages;

use App\Filament\Resources\ScreeningSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListScreeningSettings extends ListRecords
{
    protected static string $resource = ScreeningSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Buka Screening Baru')
                ->icon('heroicon-o-plus-circle'),
        ];
    }
}
