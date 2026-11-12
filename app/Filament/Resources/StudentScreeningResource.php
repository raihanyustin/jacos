<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentScreeningResource\Pages;
use App\Models\StudentScreening;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class StudentScreeningResource extends Resource
{
    protected static ?string $model = StudentScreening::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Data Screening Siswa';
    protected static ?string $modelLabel = 'Konfirmasi Observasi Siswa';
    protected static ?string $pluralModelLabel = 'Data Screening & Observasi Siswa';
    protected static ?string $navigationGroup = 'JACOS Activity';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        $sessionOptions = [
            'Sesi 1 Primary (08.00-10.00 WIB)' => 'Sesi 1 Primary (08.00-10.00 WIB)',
        ];
        foreach (StudentScreening::preschoolSessionsConfig() as $key => $info) {
            $sessionOptions[$key] = "{$info['label']} — {$info['time']} (Kuota {$info['quota']})";
        }

        return $form
            ->schema([
                Forms\Components\Section::make('Data Konfirmasi Observasi Kesiapan Belajar (2027/2028)')
                    ->schema([
                        Forms\Components\TextInput::make('confirmation_code')
                            ->label('Kode Konfirmasi')
                            ->default(fn () => 'OBS-JACOS-' . strtoupper(substr(uniqid(), -5)))
                            ->required()
                            ->maxLength(50),

                        Forms\Components\TextInput::make('student_name')
                            ->label('1. Nama Lengkap Calon Murid')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Select::make('target_level')
                            ->label('2. Jenjang Pendidikan yang Dituju')
                            ->options([
                                'Preschool 1 (P1)'       => 'Preschool 1 (P1)',
                                'Preschool 2 (P2)'       => 'Preschool 2 (P2)',
                                'Kindergarten 1 (K1)'    => 'Kindergarten 1 (K1)',
                                'Kindergarten 2 (K2)'    => 'Kindergarten 2 (K2)',
                                'Primary School Grade 1' => 'Primary School Grade 1',
                                'Primary School Grade 4' => 'Primary School Grade 4',
                            ])
                            ->required()
                            ->native(false),

                        Forms\Components\Select::make('selected_session')
                            ->label('Jadwal Sesi Observasi yang Dipilih')
                            ->options($sessionOptions)
                            ->native(false)
                            ->searchable(),

                        Forms\Components\TextInput::make('parent_name')
                            ->label('3. Nama Lengkap Orang Tua / Wali')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('whatsapp')
                            ->label('4. Nomor WhatsApp Aktif')
                            ->required()
                            ->maxLength(30),

                        Forms\Components\TextInput::make('email')
                            ->label('Alamat Email')
                            ->email()
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Select::make('attendance_status')
                            ->label('5. Konfirmasi Kehadiran (Sabtu, 21 Nov 2026)')
                            ->options([
                                'Hadir'       => 'Ya, Hadir',
                                'Tidak Hadir' => 'Tidak, Berhalangan Hadir',
                            ])
                            ->default('Hadir')
                            ->required()
                            ->native(false),

                        Forms\Components\Textarea::make('special_notes')
                            ->label('6. Informasi Khusus untuk Tim Psikolog (Peserta Hadir)')
                            ->rows(2)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('absence_reason')
                            ->label('8. Alasan Berhalangan Hadir (Peserta Tidak Hadir)')
                            ->rows(2)
                            ->columnSpanFull(),

                        Forms\Components\Toggle::make('observation_consent')
                            ->label('7. Menyetujui Observasi Tim Psikolog')
                            ->default(true),

                        Forms\Components\Toggle::make('statement_confirmed')
                            ->label('9. Memahami Ketentuan Observasi')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('confirmation_code')
                    ->label('Kode')
                    ->searchable()
                    ->copyable()
                    ->weight('bold')
                    ->color('primary'),

                Tables\Columns\TextColumn::make('student_name')
                    ->label('Nama Calon Murid')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('target_level')
                    ->label('Jenjang')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('selected_session')
                    ->label('Sesi Pilihan')
                    ->badge()
                    ->color('warning')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('parent_name')
                    ->label('Nama Orang Tua')
                    ->searchable(),

                Tables\Columns\TextColumn::make('whatsapp')
                    ->label('WhatsApp')
                    ->url(fn (StudentScreening $record): string => 'https://wa.me/' . preg_replace('/[^0-9]/', '', $record->whatsapp), shouldOpenInNewTab: true)
                    ->color('success'),

                Tables\Columns\TextColumn::make('attendance_status')
                    ->label('Kehadiran')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Hadir' ? 'success' : 'danger'),

                Tables\Columns\TextColumn::make('special_notes')
                    ->label('Catatan Psikolog / Alasan')
                    ->formatStateUsing(fn (StudentScreening $record): string => $record->attendance_status === 'Hadir' ? ($record->special_notes ?: '-') : ($record->absence_reason ?: '-'))
                    ->limit(35),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu Konfirmasi')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('attendance_status')
                    ->label('Status Kehadiran')
                    ->options([
                        'Hadir'       => 'Hadir',
                        'Tidak Hadir' => 'Tidak Hadir',
                    ]),
                Tables\Filters\SelectFilter::make('target_level')
                    ->label('Jenjang')
                    ->options([
                        'Preschool 1 (P1)'       => 'Preschool 1 (P1)',
                        'Preschool 2 (P2)'       => 'Preschool 2 (P2)',
                        'Kindergarten 1 (K1)'    => 'Kindergarten 1 (K1)',
                        'Kindergarten 2 (K2)'    => 'Kindergarten 2 (K2)',
                        'Primary School Grade 1' => 'Primary School Grade 1',
                        'Primary School Grade 4' => 'Primary School Grade 4',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export_excel')
                    ->label('Download Excel (.xls)')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(fn (): string => route('screening.export.excel'), shouldOpenInNewTab: true),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListStudentScreenings::route('/'),
            'create' => Pages\CreateStudentScreening::route('/create'),
            'edit'   => Pages\EditStudentScreening::route('/{record}/edit'),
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