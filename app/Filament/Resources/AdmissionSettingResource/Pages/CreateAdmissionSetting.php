<?php

namespace App\Filament\Resources\AdmissionSettingResource\Pages;

use App\Filament\Resources\AdmissionSettingResource;
use Filament\Actions;
use App\Traits\HasJacosCreatePageBehavior;
use Filament\Resources\Pages\CreateRecord;

class CreateAdmissionSetting extends CreateRecord
{
    protected static string $resource = AdmissionSettingResource::class;
    
    use HasJacosCreatePageBehavior;
}
