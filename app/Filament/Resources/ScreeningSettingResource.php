<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScreeningSettingResource\Pages;
use App\Models\ScreeningSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ScreeningSettingResource extends Resource
{
    protected static ?string $model = ScreeningSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Jadwal & Rekap Screening';
    protected static ?string $modelLabel = 'Jadwal Screening';
    protected static ?string $pluralModelLabel = 'Jadwal & Rekap Screening';
    protected static ?string $navigationGroup = 'JACOS Activity';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        $last = ScreeningSetting::latest('id')->first();
        $nextNumber = ScreeningSetting::count() + 1;

        return $form
            ->schema([
                Forms\Components\Section::make('Gelombang, Tanggal, Tempat & Kuota Per Jenjang')
                    ->description('Atur kuota terpisah untuk Preschool & Kindergarten serta Primary School. Saat membuka screening baru dalam status aktif, gelombang lama otomatis ditutup menjadi rekap.')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Nama Gelombang / Batch Screening')
                            ->placeholder("Contoh: Screening Batch {$nextNumber}")
                            ->default("Screening Batch {$nextNumber}")
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Toggle::make('is_open')
                            ->label('Aktifkan & Tampilkan di Halaman Publik (/screening)')
                            ->helperText('Jika aktif, gelombang ini langsung tampil di web dan gelombang sebelumnya otomatis ditutup menjadi rekap.')
                            ->onColor('success')
                            ->offColor('danger')
                            ->default(true)
                            ->columnSpanFull(),

                        Forms\Components\DatePicker::make('event_date')
                            ->label('Tanggal Pelaksanaan')
                            ->displayFormat('l, d F Y')
                            ->native(false)
                            ->required(),

                        Forms\Components\DateTimePicker::make('confirmation_deadline')
                            ->label('Batas Waktu Konfirmasi (Tanggal & Jam)')
                            ->displayFormat('d M Y, H:i')
                            ->seconds(false)
                            ->native(false)
                            ->required(),

                        Forms\Components\TextInput::make('location_text')
                            ->label('Tempat / Lokasi Pelaksanaan')
                            ->default($last?->location_text ?? 'Gedung Preschool & Kindergarten, JACOS')
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('preschool_quota')
                            ->label('Kuota Preschool & Kindergarten')
                            ->numeric()
                            ->minValue(0)
                            ->default($last?->preschool_quota ?? 20)
                            ->helperText('Isi 0 jika tanpa batas kuota.')
                            ->required(),

                        Forms\Components\TextInput::make('primary_quota')
                            ->label('Kuota Primary School (Grade 1)')
                            ->numeric()
                            ->minValue(0)
                            ->default($last?->primary_quota ?? 20)
                            ->helperText('Isi 0 jika tanpa batas kuota.')
                            ->required(),

                        Forms\Components\Placeholder::make('seat_status')
                            ->label('Rekap Kuota Gelombang Ini')
                            ->columnSpanFull()
                            ->content(function (?ScreeningSetting $record): string {
                                if (!$record) {
                                    return 'Baru dibuka (Preschool & Kindergarten: 0 | Primary School: 0)';
                                }

                                $tkText = $record->preschool_quota > 0
                                    ? "{$record->preschool_used_count}/{$record->preschool_quota} (Sisa {$record->preschool_remaining})"
                                    : "{$record->preschool_used_count} (Unlimited)";

                                $sdText = $record->primary_quota > 0
                                    ? "{$record->primary_used_count}/{$record->primary_quota} (Sisa {$record->primary_remaining})"
                                    : "{$record->primary_used_count} (Unlimited)";

                                return "Preschool & Kindergarten: {$tkText}  •  Primary School: {$sdText}  •  Tidak Hadir: {$record->absent_count}";
                            }),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Kotak B — Jadwal dan Lokasi Pelaksanaan')
                    ->schema([
                        Forms\Components\Textarea::make('box_b_primary_info')
                            ->label('Informasi Primary School (Grade 1)')
                            ->default($last?->box_b_primary_info ?? "Waktu: 08.00 – 10.00 WIB\nPeserta wajib hadir paling lambat pukul 07.30 WIB untuk registrasi dan persiapan.")
                            ->rows(3)
                            ->required(),

                        Forms\Components\Textarea::make('box_b_preschool_info')
                            ->label('Informasi Preschool & Kindergarten')
                            ->default($last?->box_b_preschool_info ?? "Observasi dilaksanakan secara individual dan bergiliran.\nBagi peserta yang mengonfirmasi hadir, panitia akan menyusun dan menyampaikan jadwal giliran observasi masing-masing anak.")
                            ->rows(3)
                            ->required(),

                        Forms\Components\Textarea::make('box_b_important_note')
                            ->label('Catatan Penting (Kotak Kuning)')
                            ->default($last?->box_b_important_note ?? 'Orang tua wajib hadir bersama anak 30 menit sebelum jadwal giliran observasi yang ditentukan.')
                            ->rows(2),
                    ]),

                Forms\Components\Section::make('Kotak D — Ketentuan dan Persiapan Peserta')
                    ->schema([
                        Forms\Components\Textarea::make('box_d_rules')
                            ->label('Daftar Ketentuan (1 baris = 1 nomor)')
                            ->helperText('Gunakan format "Judul: Isi ketentuan" pada setiap baris agar judul otomatis dicetak tebal.')
                            ->default($last?->box_d_rules ?? implode("\n", [
                                'Kehadiran: Peserta wajib hadir 30 menit sebelum jadwal observasi masing-masing.',
                                'Pakaian: Anak mengenakan pakaian yang sopan, rapi, dan nyaman untuk beraktivitas.',
                                'Air minum: Seluruh peserta wajib membawa botol atau tumbler berisi air minum.',
                                'Alat tulis: Peserta Primary School Grade 1 wajib membawa pensil atau pulpen serta penghapus pribadi. Peserta Preschool & Kindergarten tidak diwajibkan membawa alat tulis.',
                                'Pendampingan: Orang tua Primary School Grade 1 menunggu di area yang disediakan. Orang tua Preschool & Kindergarten diperbolehkan mendampingi anak sesuai arahan psikolog.',
                                'Ruang tunggu: Sekolah menyediakan area tunggu bagi orang tua.',
                                'Kondisi anak: Mohon memastikan anak hadir dalam keadaan sehat, mendapatkan istirahat yang cukup, dan telah sarapan.',
                                'Ketidakhadiran: Orang tua yang berhalangan hadir tetap dimohon memberikan konfirmasi melalui formulir ini.',
                            ]))
                            ->rows(9)
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Gelombang Screening')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('event_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('confirmation_deadline')
                    ->label('Batas Konfirmasi')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('preschool_quota_display')
                    ->label('Preschool & TK')
                    ->badge()
                    ->alignCenter()
                    ->getStateUsing(function (ScreeningSetting $record): string {
                        if ($record->preschool_quota <= 0) {
                            return "{$record->preschool_used_count} / ∞";
                        }
                        return "{$record->preschool_used_count} / {$record->preschool_quota} (Sisa {$record->preschool_remaining})";
                    })
                    ->color(fn (ScreeningSetting $record): string => $record->is_preschool_full ? 'danger' : (($record->preschool_remaining !== null && $record->preschool_remaining <= 5) ? 'warning' : 'success')),

                Tables\Columns\TextColumn::make('primary_quota_display')
                    ->label('Primary School')
                    ->badge()
                    ->alignCenter()
                    ->getStateUsing(function (ScreeningSetting $record): string {
                        if ($record->primary_quota <= 0) {
                            return "{$record->primary_used_count} / ∞";
                        }
                        return "{$record->primary_used_count} / {$record->primary_quota} (Sisa {$record->primary_remaining})";
                    })
                    ->color(fn (ScreeningSetting $record): string => $record->is_primary_full ? 'danger' : (($record->primary_remaining !== null && $record->primary_remaining <= 5) ? 'warning' : 'info')),

                Tables\Columns\TextColumn::make('absent_count')
                    ->label('Tidak Hadir')
                    ->badge()
                    ->color('gray')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('is_open')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Aktif (Dibuka)' : 'Rekap (Ditutup)')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
            ])
            ->defaultSort('id', 'desc')
            ->actions([
                Tables\Actions\Action::make('download_csv')
                    ->label('Unduh Rekap')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(function (ScreeningSetting $record) {
                        $rows = $record->screenings()->orderBy('id')->get();

                        if ($rows->isEmpty()) {
                            Notification::make()
                                ->title('Belum ada data pendaftar pada gelombang ini.')
                                ->warning()
                                ->send();
                            return null;
                        }

                        $slug = \Illuminate\Support\Str::slug($record->title ?: "screening-{$record->id}");
                        $filename = "rekap_{$slug}.csv";

                        return response()->streamDownload(function () use ($rows, $record) {
                            $handle = fopen('php://output', 'w');
                            fwrite($handle, "\xEF\xBB\xBF");

                            fputcsv($handle, [
                                'Gelombang Screening',
                                'Tanggal Pelaksanaan',
                                'Kode Konfirmasi',
                                'Nama Calon Murid',
                                'Jenjang',
                                'Nama Orang Tua / Wali',
                                'WhatsApp',
                                'Email',
                                'Status Kehadiran',
                                'Catatan Khusus',
                                'Alasan Tidak Hadir',
                                'Waktu Konfirmasi',
                            ]);

                            foreach ($rows as $row) {
                                fputcsv($handle, [
                                    $record->title,
                                    $record->event_date_text,
                                    $row->confirmation_code,
                                    $row->student_name,
                                    $row->target_level,
                                    $row->parent_name,
                                    "'" . $row->whatsapp,
                                    $row->email,
                                    $row->attendance_status,
                                    $row->special_notes ?? '-',
                                    $row->absence_reason ?? '-',
                                    $row->created_at?->format('d-m-Y H:i'),
                                ]);
                            }

                            fclose($handle);
                        }, $filename, [
                            'Content-Type' => 'text/csv; charset=UTF-8',
                        ]);
                    }),

                Tables\Actions\Action::make('toggle_open')
                    ->label(fn (ScreeningSetting $record): string => $record->is_open ? 'Tutup' : 'Aktifkan')
                    ->icon(fn (ScreeningSetting $record): string => $record->is_open ? 'heroicon-o-lock-closed' : 'heroicon-o-lock-open')
                    ->color(fn (ScreeningSetting $record): string => $record->is_open ? 'warning' : 'primary')
                    ->requiresConfirmation()
                    ->action(function (ScreeningSetting $record) {
                        $record->update(['is_open' => !$record->is_open]);
                        Notification::make()
                            ->title($record->is_open ? 'Gelombang screening diaktifkan di halaman publik.' : 'Gelombang screening ditutup dan masuk rekap.')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListScreeningSettings::route('/'),
            'create' => Pages\CreateScreeningSetting::route('/create'),
            'edit'   => Pages\EditScreeningSetting::route('/{record}/edit'),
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
