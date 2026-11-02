<?php

namespace App\Filament\Widgets;

use App\Models\Applicant;
use App\Models\IndividualityProfile;
use App\Models\News;
use App\Models\Program;
use App\Models\Vacancy;
use App\Models\WebsiteAnalytic;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class JacosDashboardOverview extends Widget
{
    protected static string $view = 'filament.widgets.jacos-dashboard-overview';
    protected int | string | array $columnSpan = 'full';

    // Property untuk menangkap pilihan filter (daily, weekly, monthly)
    public string $period = 'weekly';

    public function setPeriod(string $period): void
    {
        if (in_array($period, ['daily', 'weekly', 'monthly'])) {
            $this->period = $period;
        }
    }

    protected function getViewData(): array
    {
        $hasAnalytics = Schema::hasTable('website_analytics');
        $now = Carbon::now();

        // Tentukan rentang tanggal berdasarkan tombol yang dipilih
        if ($this->period === 'daily') {
            $startDate = $now->copy()->startOfDay();
            $endDate   = $now->copy()->endOfDay();
        } elseif ($this->period === 'monthly') {
            // 30 hari ke belakang (1 Bulan)
            $startDate = $now->copy()->subDays(29)->startOfDay();
            $endDate   = $now->copy()->endOfDay();
        } else {
            // 7 hari ke belakang (1 Minggu)
            $startDate = $now->copy()->subDays(6)->startOfDay();
            $endDate   = $now->copy()->endOfDay();
        }

        // 1. Page Views per Halaman & Popular Pages
        $trackedPages = ['Homepage', 'Programs', 'News', 'Career', 'Admission', 'Celebrating Individuality'];
        $pageViewsData = [];
        $totalPageViews = 0;

        if ($hasAnalytics) {
            $rawCounts = WebsiteAnalytic::where('event_type', 'page_view')
                ->whereBetween('created_at', [$startDate, $endDate])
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

            usort($pageViewsData, fn ($a, $b) => $b['views'] <=> $a['views']);
        }

        // 2. Klik Tombol (Apply Now & Contact Us) berdasarkan rentang tanggal
        $applyNowClicks = $hasAnalytics
            ? WebsiteAnalytic::where('event_type', 'button_click')->where('button_name', 'Apply Now')->whereBetween('created_at', [$startDate, $endDate])->count()
            : 0;

        $contactUsClicks = $hasAnalytics
            ? WebsiteAnalytic::where('event_type', 'button_click')->where('button_name', 'Contact Us')->whereBetween('created_at', [$startDate, $endDate])->count()
            : 0;

        // 3. Data Grafik Traffic Berdasarkan Filter (Harian / Mingguan / Bulanan)
        $labels = [];
        $values = [];
        $rowsForExport = [];

        if ($this->period === 'daily') {
            for ($hour = 0; $hour <= 21; $hour += 3) {
                $slotStart = $now->copy()->startOfDay()->addHours($hour);
                $slotEnd   = $slotStart->copy()->addHours(2)->endOfHour();
                $label     = $slotStart->format('H:00');

                $count = $hasAnalytics
                    ? WebsiteAnalytic::where('event_type', 'page_view')->whereBetween('created_at', [$slotStart, $slotEnd])->count()
                    : 0;

                $labels[] = $label;
                $values[] = $count;
                $rowsForExport[] = [
                    'date'  => $now->format('Y-m-d') . ' ' . $label,
                    'views' => $count,
                ];
            }
        } else {
            $dateRange = CarbonPeriod::create($startDate, '1 day', $endDate);
            
            $rawVisits = $hasAnalytics
                ? WebsiteAnalytic::where('event_type', 'page_view')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->selectRaw('DATE(created_at) as d, COUNT(*) as total')
                    ->groupBy('d')
                    ->pluck('total', 'd')
                : collect();

            foreach ($dateRange as $date) {
                $dateKey = $date->format('Y-m-d');
                $label   = $this->period === 'weekly' ? $date->format('D, d M') : $date->format('d M');
                $count   = (int) ($rawVisits[$dateKey] ?? 0);

                $labels[] = $label;
                $values[] = $count;
                $rowsForExport[] = [
                    'date'  => $date->format('d M Y'),
                    'views' => $count,
                ];
            }
        }

        return [
            'programsCount'      => Program::count(),
            'individualityCount' => IndividualityProfile::count(),
            'newsCount'          => News::count(),
            'featuredNewsCount'  => News::where('is_featured', true)->count(),
            'vacanciesCount'     => Vacancy::where('is_active', true)->count(),
            'applicantsCount'    => Applicant::count(),
            'recentApplicants'   => Applicant::latest()->take(5)->get(),

            // Data Website Analytics Terkini
            'period'             => $this->period,
            'periodLabel'        => match ($this->period) {
                'daily'   => 'Hari Ini (' . $now->format('d M Y') . ')',
                'monthly' => '1 Bulan Terakhir (' . $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y') . ')',
                default   => '1 Minggu Terakhir (' . $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y') . ')',
            },
            'totalPageViews'     => $totalPageViews,
            'pageViewsData'      => $pageViewsData,
            'applyNowClicks'     => $applyNowClicks,
            'contactUsClicks'    => $contactUsClicks,
            'chartData'          => ['labels' => $labels, 'values' => $values],
            'exportRows'         => $rowsForExport,
        ];
    }

    /**
     * Fungsi untuk mendownload laporan analitik dalam format CSV
     */
    public function downloadReport(): StreamedResponse
    {
        $data = $this->getViewData();
        $filename = 'Laporan-Analitik-JACOS-' . ucfirst($this->period) . '-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');
            
            // Tambah UTF-8 BOM untuk Microsoft Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['LAPORAN ANALITIK LAMAN WEB JACOS']);
            fputcsv($handle, ['Tempoh Laporan', $data['periodLabel']]);
            fputcsv($handle, ['Tarikh Dijana', now()->format('d M Y H:i')]);
            fputcsv($handle, []);

            fputcsv($handle, ['RINGKASAN METRIK', 'JUMLAH']);
            fputcsv($handle, ['Jumlah Kunjungan (Page Views)', $data['totalPageViews']]);
            fputcsv($handle, ['Klik Butang: Apply Now', $data['applyNowClicks']]);
            fputcsv($handle, ['Klik Butang: Contact Us', $data['contactUsClicks']]);
            fputcsv($handle, []);

            fputcsv($handle, ['TRAFIK MENGIKUT LAMAN (POPULAR PAGES)']);
            fputcsv($handle, ['Nama Laman', 'Jumlah Views']);
            foreach ($data['pageViewsData'] as $page) {
                fputcsv($handle, [$page['name'], $page['views']]);
            }
            fputcsv($handle, []);

            fputcsv($handle, ['PERINCIAN TRAFIK HARIAN/MASA']);
            fputcsv($handle, ['Tarikh / Masa', 'Jumlah Views']);
            foreach ($data['exportRows'] as $row) {
                fputcsv($handle, [$row['date'], $row['views']]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}