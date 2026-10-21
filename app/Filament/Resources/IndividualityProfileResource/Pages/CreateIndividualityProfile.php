<?php

namespace App\Filament\Resources\IndividualityProfileResource\Pages;

use App\Filament\Resources\IndividualityProfileResource;
use Filament\Actions;
use App\Traits\HasJacosCreatePageBehavior;
use Filament\Resources\Pages\CreateRecord;

class CreateIndividualityProfile extends CreateRecord
{
    protected static string $resource = IndividualityProfileResource::class;

    use HasJacosCreatePageBehavior;
}
