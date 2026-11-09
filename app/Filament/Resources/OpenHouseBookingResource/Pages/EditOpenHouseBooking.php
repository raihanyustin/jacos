<?php

namespace App\Filament\Resources\OpenHouseBookingResource\Pages;

use App\Filament\Resources\OpenHouseBookingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOpenHouseBooking extends EditRecord
{
    protected static string $resource = OpenHouseBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
