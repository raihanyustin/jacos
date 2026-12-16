<?php

namespace App\Filament\Resources\ScreeningSettingResource\Pages;

use App\Filament\Resources\ScreeningSettingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateScreeningSetting extends CreateRecord
{
    protected static string $resource = ScreeningSettingResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
