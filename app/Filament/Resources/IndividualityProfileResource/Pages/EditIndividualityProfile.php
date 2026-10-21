<?php

namespace App\Filament\Resources\IndividualityProfileResource\Pages;

use App\Filament\Resources\IndividualityProfileResource;
use Filament\Actions;
use App\Traits\HasJacosEditPageBehavior;
use Filament\Resources\Pages\EditRecord;

class EditIndividualityProfile extends EditRecord
{
    protected static string $resource = IndividualityProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    use HasJacosEditPageBehavior;
}
