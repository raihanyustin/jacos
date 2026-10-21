<?php

namespace App\Filament\Resources\AdmissionSettingResource\Pages;

use App\Filament\Resources\AdmissionSettingResource;
use Filament\Actions;
use App\Traits\HasJacosEditPageBehavior;
use Filament\Resources\Pages\EditRecord;

class EditAdmissionSetting extends EditRecord
{
    protected static string $resource = AdmissionSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    use HasJacosEditPageBehavior;
}
