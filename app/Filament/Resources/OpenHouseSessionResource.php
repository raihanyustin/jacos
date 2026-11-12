<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OpenHouseSessionResource\Pages;
use App\Models\OpenHouseSession;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OpenHouseSessionResource extends Resource
{
    protected static ?string $model = OpenHouseSession::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Jadwal Open House';
    protected static ?string $navigationGroup = 'JACOS Activity';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Pengaturan Sesi & Kuota Kursi Open House')
                    ->description('Buat jadwal pelaksanaan Open House beserta kuota tempat duduk (seat) yang tersedia.')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Nama Sesi Open House')
                            ->placeholder('Contoh: JACOS Grand Open House 2027/2028 — Sesi Pagi')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Select::make('level')
                            ->label('Jenjang Sekolah')
                            ->options([
                                'All Levels'               => 'All Levels (Preschool, TK & Primary)',
                                'Preschool & Kindergarten' => 'Preschool & Kindergarten',
                                'Primary School'           => 'Primary School (SD)',
                            ])
                            ->default('All Levels')
                            ->required()
                            ->native(false),

                        Forms\Components\DatePicker::make('event_date')
                            ->label('Tanggal Pelaksanaan')
                            ->required()
                            ->native(false),

                        Forms\Components\TextInput::make('event_time')
                            ->label('Waktu Pelaksanaan')
                            ->placeholder('09:00 - 11:30 WIB')
                            ->required(),

                        Forms\Components\TextInput::make('location')
                            ->label('Lokasi / Ruangan')
                            ->default('Auditorium Utama JACOS, Duren Sawit, Jakarta Timur')
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('total_seats')
                            ->label('Total Kuota Kursi (Seat)')
                            ->numeric()
                            ->default(40)
                            ->minValue(8)
                            ->maxValue(200)
                            ->helperText('Jumlah kursi yang akan ditampilkan pada denah pemilihan kursi (kelipatan 8 direkomendasikan agar baris kursi rapi).')
                            ->required(),

                        Forms\Components\Select::make('max_seats_per_booking')
                            ->label('Maksimal Kursi per Pendaftaran Keluarga')
                            ->options([
                                1 => 'Maksimal 1 Kursi',
                                2 => 'Maksimal 2 Kursi (Ayah & Bunda)',
                            ])
                            ->default(2)
                            ->required()
                            ->native(false),

                        Forms\Components\Textarea::make('description')
                            ->label('Agenda / Keterangan Sesi')
                            ->rows(3)
                            ->placeholder('Presentasi Kurikulum Cambridge & Tahfiz, School Tour, Trial Class, dan Konsultasi Psikolog...')
                            ->columnSpanFull(),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Buka Pendaftaran Sesi Ini')
                            ->helperText('Jika aktif, sesi ini dapat dipilih oleh orang tua di halaman Booking Seat Open House.')
                            ->onColor('success')
                            ->offColor('danger')
                            ->default(true)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Nama Sesi')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('level')
                    ->label('Jenjang')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('event_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('event_time')
                    ->label('Waktu'),

                Tables\Columns\TextColumn::make('total_seats')
                    ->label('Total Kursi')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('booked_seats_count')
                    ->label('Terisi')
                    ->badge()
                    ->color('warning')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('remaining_seats')
                    ->label('Sisa Kursi')
                    ->badge()
                    ->color(fn (int $state): string => $state > 5 ? 'success' : ($state > 0 ? 'warning' : 'danger'))
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('is_active')
                    ->label('Status Sesi')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Dibuka' : 'Ditutup')
                    ->color(fn (bool $state): string => $state ? 'success' : 'danger'),
            ])
            ->defaultSort('id', 'desc')
            ->actions([
                // Tombol Download Excel/CSV Rekap
                Tables\Actions\Action::make('download_csv')
                    ->label('Unduh Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(function (OpenHouseSession $record) {
                        $path = "open_house/rekap_sesi_{$record->id}.csv";
                        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($path)) {
                            return response()->download(storage_path("app/private/{$path}"));
                        }
                        // Jika menggunakan Laravel versi lama, pakai: storage_path("app/{$path}")
                        
                        \Filament\Notifications\Notification::make()
                            ->title('File belum tersedia / masih kosong.')
                            ->danger()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListOpenHouseSessions::route('/'),
            'create' => Pages\CreateOpenHouseSession::route('/create'),
            'edit'   => Pages\EditOpenHouseSession::route('/{record}/edit'),
        ];
    }


public static function canAccess(): bool
{
    return auth()->user()?->canAccessJacosActivity() ?? false;
}

public static function canViewAny(): bool
{
    return static::canAccess();
}

}