<?php

namespace App\Filament\Resources\OpenHouseSessionResource\Pages;

use App\Filament\Resources\OpenHouseSessionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOpenHouseSessions extends ListRecords
{
    protected static string $resource = OpenHouseSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
