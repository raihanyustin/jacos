<?php

namespace App\Filament\Resources\StudentScreeningResource\Pages;

use App\Filament\Resources\StudentScreeningResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStudentScreening extends EditRecord
{
    protected static string $resource = StudentScreeningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
