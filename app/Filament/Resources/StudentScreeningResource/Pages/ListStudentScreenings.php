<?php

namespace App\Filament\Resources\StudentScreeningResource\Pages;

use App\Filament\Resources\StudentScreeningResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStudentScreenings extends ListRecords
{
    protected static string $resource = StudentScreeningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
