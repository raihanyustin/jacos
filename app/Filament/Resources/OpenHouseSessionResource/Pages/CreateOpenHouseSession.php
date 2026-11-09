<?php

namespace App\Filament\Resources\OpenHouseSessionResource\Pages;

use App\Filament\Resources\OpenHouseSessionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOpenHouseSession extends CreateRecord
{
    protected static string $resource = OpenHouseSessionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}