<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentScreeningResource\Pages;
use App\Mail\ScreeningConfirmationMail;
use App\Models\ScreeningSetting;
use App\Models\StudentScreening;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class StudentScreeningResource extends Resource
{
    protected static ?string $model = StudentScreening::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Data Screening Siswa';
    protected static ?string $modelLabel = 'Konfirmasi Observasi Siswa';
    protected static ?string $pluralModelLabel = 'Data Screening & Observasi Siswa';
    protected static ?string $navigationGroup = 'JACOS Activity';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Konfirmasi Observasi Kesiapan Belajar (2027/2028)')
                    ->schema([
                        Forms\Components\Select::make('screening_setting_id')
                            ->label('Gelombang / Batch Screening')
                            ->relationship('screeningSetting', 'title')
                            ->default(fn () => ScreeningSetting::current()->id)
                            ->required()
                            ->native(false)
                            ->searchable()
                            ->preload(),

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
                            ->options(function (?StudentScreening $record): array {
                                $options = [
                                    'Preschool & Kindergarten' => 'Preschool & Kindergarten',
                                    'Primary School Grade 1'   => 'Primary School Grade 1',
                                ];

                                if ($record && $record->target_level && !isset($options[$record->target_level])) {
                                    $options[$record->target_level] = $record->target_level . ' (Data Lama)';
                                }

                                return $options;
                            })
                            ->required()
                            ->native(false),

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
                            ->label('5. Konfirmasi Kehadiran')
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
                Tables\Columns\TextColumn::make('screeningSetting.title')
                    ->label('Gelombang')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->searchable()
                    ->placeholder('Batch Sebelumnya'),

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
                    ->label('Sesi (Data Lama)')
                    ->badge()
                    ->color('warning')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('parent_name')
                    ->label('Nama Orang Tua')
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),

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
                Tables\Filters\SelectFilter::make('screening_setting_id')
                    ->label('Gelombang Screening')
                    ->relationship('screeningSetting', 'title')
                    ->preload(),

                Tables\Filters\SelectFilter::make('attendance_status')
                    ->label('Status Kehadiran')
                    ->options([
                        'Hadir'       => 'Hadir',
                        'Tidak Hadir' => 'Tidak Hadir',
                    ]),

                Tables\Filters\SelectFilter::make('target_level')
                    ->label('Jenjang')
                    ->options([
                        'Preschool & Kindergarten' => 'Preschool & Kindergarten',
                        'Primary School Grade 1'   => 'Primary School Grade 1',
                        'Preschool 1 (P1)'         => 'Preschool 1 (P1) (Lama)',
                        'Preschool 2 (P2)'         => 'Preschool 2 (P2) (Lama)',
                        'Kindergarten 1 (K1)'      => 'Kindergarten 1 (K1) (Lama)',
                        'Kindergarten 2 (K2)'      => 'Kindergarten 2 (K2) (Lama)',
                        'Primary School Grade 4'   => 'Primary School Grade 4 (Lama)',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export_excel')
                    ->label('Download Semua Rekap (.csv)')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(fn (): string => route('screening.export.excel'), shouldOpenInNewTab: true),
            ])
            ->actions([
                Tables\Actions\Action::make('resend_email')
                    ->label('Kirim Ulang Email')
                    ->icon('heroicon-o-envelope')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Kirim Ulang Konfirmasi via Email?')
                    ->modalDescription(fn (StudentScreening $record): string => "Email konfirmasi observasi akan dikirim ulang ke {$record->email} untuk {$record->student_name} (Orang Tua: {$record->parent_name}).")
                    ->modalSubmitActionLabel('Ya, Kirim Email')
                    ->action(function (StudentScreening $record) {
                        if (empty($record->email)) {
                            Notification::make()
                                ->title('Alamat email peserta kosong.')
                                ->danger()
                                ->send();
                            return;
                        }

                        try {
                            $record->loadMissing('screeningSetting');
                            Mail::to($record->email)->send(new ScreeningConfirmationMail($record));

                            Notification::make()
                                ->title('Email konfirmasi berhasil dikirim ulang!')
                                ->body("Terkirim ke {$record->email} ({$record->student_name}).")
                                ->success()
                                ->send();
                        } catch (\Throwable $e) {
                            Log::error("Gagal kirim ulang email screening #{$record->id}: " . $e->getMessage());

                            Notification::make()
                                ->title('Gagal mengirim email konfirmasi.')
                                ->body('Periksa konfigurasi SMTP atau log Laravel: ' . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('bulk_resend_email')
                        ->label('Kirim Ulang Email Terpilih')
                        ->icon('heroicon-o-envelope')
                        ->color('info')
                        ->requiresConfirmation()
                        ->modalHeading('Kirim Ulang Email ke Semua Peserta Terpilih?')
                        ->modalDescription('Email konfirmasi observasi akan dikirim ulang ke seluruh peserta yang Anda centang.')
                        ->modalSubmitActionLabel('Ya, Kirim Semua')
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records) {
                            $sent = 0;
                            $failed = 0;

                            $records->loadMissing('screeningSetting');

                            foreach ($records as $record) {
                                if (empty($record->email)) {
                                    $failed++;
                                    continue;
                                }

                                try {
                                    Mail::to($record->email)->send(new ScreeningConfirmationMail($record));
                                    $sent++;
                                } catch (\Throwable $e) {
                                    $failed++;
                                    Log::error("Gagal bulk kirim ulang email screening #{$record->id}: " . $e->getMessage());
                                }
                            }

                            Notification::make()
                                ->title("Selesai: {$sent} email terkirim" . ($failed > 0 ? ", {$failed} gagal." : '.'))
                                ->color($failed > 0 ? 'warning' : 'success')
                                ->send();
                        }),

                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
