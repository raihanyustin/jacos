<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class EducationalStagesCardWidget extends Widget
{
    // Matikan auto-discovery agar tidak muncul di Dashboard Admin
    protected static bool $isDiscovered = false;

    protected static string $view = 'filament-panels::components.layout.simple';

    public static function canView(): bool
    {
        return false;
    }
}