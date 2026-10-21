<?php

namespace App\Filament\Resources\ActivityLogResource\Pages;

use App\Filament\Resources\ActivityLogResource;
use App\Models\ActivityLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Get;
use Filament\Resources\Pages\ListRecords;

class ListActivityLogs extends ListRecords
{
    protected static string $resource = ActivityLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_archive_pdf')
                ->label('Download Arsip PDF (Bulanan / Tahunan)')
                ->icon('heroicon-o-document-arrow-down')
                ->color('primary')
                ->modalHeading('Download Laporan Arsip Activity Logs (PDF)')
                ->modalDescription('Pilih periode bulanan atau tahunan untuk mengunduh arsip riwayat aktivitas dalam format PDF.')
                ->modalSubmitActionLabel('Download PDF')
                ->form([
                    Forms\Components\Select::make('archive_type')
                        ->label('Jenis Laporan Arsip')
                        ->options([
                            'monthly' => 'Arsip Bulanan (Laporan Per Bulan)',
                            'yearly'  => 'Arsip Tahunan (Laporan Satu Tahun Penuh)',
                        ])
                        ->default('monthly')
                        ->live()
                        ->required(),

                    Forms\Components\Select::make('month')
                        ->label('Pilih Bulan')
                        ->options([
                            1  => 'Januari',
                            2  => 'Februari',
                            3  => 'Maret',
                            4  => 'April',
                            5  => 'Mei',
                            6  => 'Juni',
                            7  => 'Juli',
                            8  => 'Agustus',
                            9  => 'September',
                            10 => 'Oktober',
                            11 => 'November',
                            12 => 'Desember',
                        ])
                        ->default((int) date('n'))
                        ->visible(fn (Get $get): bool => $get('archive_type') === 'monthly')
                        ->required(fn (Get $get): bool => $get('archive_type') === 'monthly'),

                    Forms\Components\Select::make('year')
                        ->label('Pilih Tahun')
                        ->options(function () {
                            $current = (int) date('Y');
                            $years = [];
                            for ($y = $current - 2; $y <= $current + 1; $y++) {
                                $years[$y] = (string) $y;
                            }
                            return $years;
                        })
                        ->default((int) date('Y'))
                        ->required(),
                ])
                ->action(function (array $data) {
                    $year = (int) $data['year'];
                    $query = ActivityLog::query()->whereYear('created_at', $year)->orderBy('created_at', 'desc');

                    if ($data['archive_type'] === 'monthly') {
                        $month = (int) $data['month'];
                        $query->whereMonth('created_at', $month);
                        $monthName = Carbon::createFromDate($year, $month, 1)->translatedFormat('F');
                        $periodLabel = "Bulan {$monthName} {$year}";
                        $filename = "JACOS-Arsip-Log-Bulanan-{$monthName}-{$year}.pdf";
                    } else {
                        $periodLabel = "Tahun {$year} (Januari - Desember)";
                        $filename = "JACOS-Arsip-Log-Tahunan-{$year}.pdf";
                    }

                    $logs = $query->get();

                    $pdf = Pdf::loadView('pdf.activity-logs', [
                        'title'  => 'Arsip Resmi Riwayat Aktivitas Admin (Activity Logs)',
                        'period' => $periodLabel,
                        'logs'   => $logs,
                    ])->setPaper('a4', 'landscape');

                    return response()->streamDownload(
                        fn () => print($pdf->output()),
                        $filename
                    );
                }),
        ];
    }
}