<?php

namespace App\Filament\Resources\ScreeningSettingResource\Pages;

use App\Filament\Resources\ScreeningSettingResource;
use Filament\Resources\Pages\EditRecord;

class EditScreeningSetting extends EditRecord
{
    protected static string $resource = ScreeningSettingResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
