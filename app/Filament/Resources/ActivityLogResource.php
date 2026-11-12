<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages;
use App\Models\ActivityLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationLabel = 'Activity Logs';
    protected static ?string $navigationGroup = 'Administrator';
    protected static ?int $navigationSort = 2;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->role === 'super_admin';
    }

    public static function canViewAny(): bool
    {
        return auth()->check() && auth()->user()->role === 'super_admin';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Hari, Tanggal & Waktu')
                    ->formatStateUsing(fn ($state) => $state ? Carbon::parse($state)->translatedFormat('l, d M Y • H:i:s') : '-')
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('admin_name')
                    ->label('Nama Admin')
                    ->searchable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('action')
                    ->label('Aksi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menambahkan' => 'success',
                        'Mengubah'    => 'warning',
                        'Menghapus'   => 'danger',
                        default       => 'gray',
                    }),

                Tables\Columns\TextColumn::make('module')
                    ->label('Modul')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('description')
                    ->label('Keterangan Aktivitas')
                    ->formatStateUsing(function (string $state, ActivityLog $record): string {
                        // Bersihkan nama admin di awal kalimat jika ada pada log lama
                        $cleaned = preg_replace('/^' . preg_quote($record->admin_name, '/') . '\s+/i', '', $state);
                        return ucfirst($cleaned);
                    })
                    ->searchable()
                    ->wrap(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('action')
                    ->label('Filter Aksi')
                    ->options([
                        'Menambahkan' => 'Menambahkan',
                        'Mengubah'    => 'Mengubah',
                        'Menghapus'   => 'Menghapus',
                    ]),

                Tables\Filters\Filter::make('archive_period')
                    ->form([
                        Forms\Components\Select::make('month')
                            ->label('Arsip Bulan')
                            ->options([
                                '1'  => 'Januari',
                                '2'  => 'Februari',
                                '3'  => 'Maret',
                                '4'  => 'April',
                                '5'  => 'Mei',
                                '6'  => 'Juni',
                                '7'  => 'Juli',
                                '8'  => 'Agustus',
                                '9'  => 'September',
                                '10' => 'Oktober',
                                '11' => 'November',
                                '12' => 'Desember',
                            ]),
                        Forms\Components\Select::make('year')
                            ->label('Arsip Tahun')
                            ->options(function () {
                                $currentYear = (int) date('Y');
                                $years = [];
                                for ($y = $currentYear - 2; $y <= $currentYear + 1; $y++) {
                                    $years[(string) $y] = (string) $y;
                                }
                                return $years;
                            }),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['month'] ?? null, fn (Builder $q, $month) => $q->whereMonth('created_at', $month))
                            ->when($data['year'] ?? null, fn (Builder $q, $year) => $q->whereYear('created_at', $year));
                    }),
            ])
            // Kolom aksi per baris dikosongkan (hapus tombol delete di tiap baris)
            ->actions([])
            // Saat checkbox dipilih: muncul tombol Print PDF & Delete (dengan konfirmasi ketik "Delete")
            ->bulkActions([
                Tables\Actions\BulkAction::make('print_pdf')
                    ->label('Print PDF')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->action(function (Collection $records) {
                        $pdf = Pdf::loadView('pdf.activity-logs', [
                            'title'  => 'Laporan Riwayat Aktivitas Admin (Data Terpilih)',
                            'period' => 'Data Terpilih (' . $records->count() . ' Baris)',
                            'logs'   => $records,
                        ])->setPaper('a4', 'landscape');

                        return response()->streamDownload(
                            fn () => print($pdf->output()),
                            'JACOS-Activity-Logs-Selected-' . now()->format('Ymd-His') . '.pdf'
                        );
                    }),

                Tables\Actions\DeleteBulkAction::make()
                    ->label('Delete')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Hapus Activity Logs')
                    ->modalDescription('Untuk menghapus riwayat log yang dipilih, ketik kata "Delete" pada kolom di bawah ini.')
                    ->form([
                        Forms\Components\TextInput::make('confirm_text')
                            ->label('Ketik "Delete" untuk konfirmasi')
                            ->placeholder('Delete')
                            ->required()
                            ->rules(['in:Delete'])
                            ->validationMessages([
                                'in' => 'Penulisan harus persis "Delete".',
                            ]),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivityLogs::route('/'),
        ];
    }

    public static function canAccess(): bool
{
    $user = auth()->user();
    if (!$user || $user->isAdmissionOfficer()) {
        return false;
    }

    return true;
}
}