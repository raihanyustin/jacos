<?php

namespace App\Filament\Resources\OpenHouseSessionResource\Pages;

use App\Filament\Resources\OpenHouseSessionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOpenHouseSession extends EditRecord
{
    protected static string $resource = OpenHouseSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
