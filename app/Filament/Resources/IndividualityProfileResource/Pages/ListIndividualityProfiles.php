<?php

namespace App\Filament\Resources\IndividualityProfileResource\Pages;

use App\Filament\Resources\IndividualityProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIndividualityProfiles extends ListRecords
{
    protected static string $resource = IndividualityProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
