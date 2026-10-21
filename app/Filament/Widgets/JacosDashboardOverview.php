<?php

namespace App\Filament\Widgets;

use App\Models\Applicant;
use App\Models\IndividualityProfile;
use App\Models\News;
use App\Models\Program;
use App\Models\Vacancy;
use App\Models\WebsiteAnalytic;
use Carbon\Carbon;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Schema;

class JacosDashboardOverview extends Widget
{
    protected static string $view = 'filament.widgets.jacos-dashboard-overview';
    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $hasAnalytics = Schema::hasTable('website_analytics');

        // 1. Page Views per Halaman & Popular Pages
        $trackedPages = ['Homepage', 'Programs', 'News', 'Career', 'Admission', 'Celebrating Individuality'];
        $pageViewsData = [];
        $totalPageViews = 0;

        if ($hasAnalytics) {
            $rawCounts = WebsiteAnalytic::where('event_type', 'page_view')
                ->selectRaw('page_name, COUNT(*) as total')
                ->groupBy('page_name')
                ->pluck('total', 'page_name')
                ->toArray();

            foreach ($trackedPages as $page) {
                $views = (int) ($rawCounts[$page] ?? 0);
                $pageViewsData[] = [
                    'name'  => $page,
                    'views' => $views,
                ];
                $totalPageViews += $views;
            }

            // Urutkan dari yang paling populer (Popular Pages)
            usort($pageViewsData, fn ($a, $b) => $b['views'] <=> $a['views']);
        }

        // 2. Klik Tombol (Apply Now & Contact Us)
        $applyNowClicks = $hasAnalytics
            ? WebsiteAnalytic::where('event_type', 'button_click')->where('button_name', 'Apply Now')->count()
            : 0;

        $contactUsClicks = $hasAnalytics
            ? WebsiteAnalytic::where('event_type', 'button_click')->where('button_name', 'Contact Us')->count()
            : 0;

        // 3. Data Grafik Traffic Harian (7 Hari Terakhir)
        $dailyLabels = [];
        $dailyValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dailyLabels[] = $date->translatedFormat('D, d M');
            $dailyValues[] = $hasAnalytics
                ? WebsiteAnalytic::where('event_type', 'page_view')->whereDate('created_at', $date)->count()
                : 0;
        }

        // 4. Data Grafik Traffic Mingguan (4 Minggu Terakhir)
        $weeklyLabels = [];
        $weeklyValues = [];
        for ($w = 3; $w >= 0; $w--) {
            $start = Carbon::now()->subWeeks($w)->startOfWeek();
            $end = Carbon::now()->subWeeks($w)->endOfWeek();
            $weeklyLabels[] = $start->format('d M') . ' - ' . $end->format('d M');
            $weeklyValues[] = $hasAnalytics
                ? WebsiteAnalytic::where('event_type', 'page_view')->whereBetween('created_at', [$start, $end])->count()
                : 0;
        }

        // 5. Data Grafik Traffic Bulanan (6 Bulan Terakhir)
        $monthlyLabels = [];
        $monthlyValues = [];
        for ($m = 5; $m >= 0; $m--) {
            $monthDate = Carbon::now()->subMonths($m);
            $monthlyLabels[] = $monthDate->translatedFormat('M Y');
            $monthlyValues[] = $hasAnalytics
                ? WebsiteAnalytic::where('event_type', 'page_view')
                    ->whereYear('created_at', $monthDate->year)
                    ->whereMonth('created_at', $monthDate->month)
                    ->count()
                : 0;
        }

        return [
            'programsCount'      => Program::count(),
            'individualityCount' => IndividualityProfile::count(),
            'newsCount'          => News::count(),
            'featuredNewsCount'  => News::where('is_featured', true)->count(),
            'vacanciesCount'     => Vacancy::where('is_active', true)->count(),
            'applicantsCount'    => Applicant::count(),
            'recentApplicants'   => Applicant::latest()->take(5)->get(),

            // Data Website Analytics
            'totalPageViews'     => $totalPageViews,
            'pageViewsData'      => $pageViewsData,
            'applyNowClicks'     => $applyNowClicks,
            'contactUsClicks'    => $contactUsClicks,
            'dailyChart'         => ['labels' => $dailyLabels, 'values' => $dailyValues],
            'weeklyChart'        => ['labels' => $weeklyLabels, 'values' => $weeklyValues],
            'monthlyChart'       => ['labels' => $monthlyLabels, 'values' => $monthlyValues],
        ];
    }
}