<?php

namespace App\Filament\Widgets;

use App\Models\Applicant;
use App\Models\IndividualityProfile;
use App\Models\News;
use App\Models\Program;
use App\Models\Vacancy;
use Filament\Widgets\Widget;

class JacosDashboardOverview extends Widget
{
    protected static string $view = 'filament.widgets.jacos-dashboard-overview';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'programsCount'      => class_exists(Program::class) ? Program::count() : 0,
            'newsCount'          => class_exists(News::class) ? News::count() : 0,
            'featuredNewsCount'  => class_exists(News::class) ? News::where('is_featured', true)->count() : 0,
            'vacanciesCount'     => class_exists(Vacancy::class) ? Vacancy::where('is_active', true)->count() : 0,
            'applicantsCount'    => class_exists(Applicant::class) ? Applicant::count() : 0,
            'individualityCount' => class_exists(IndividualityProfile::class) ? IndividualityProfile::where('is_active', true)->count() : 0,
            'recentApplicants'   => class_exists(Applicant::class) ? Applicant::latest()->take(4)->get() : collect(),
        ];
    }
}