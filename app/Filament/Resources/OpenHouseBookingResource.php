<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OpenHouseBookingResource\Pages;
use App\Models\OpenHouseBooking;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OpenHouseBookingResource extends Resource
{
    protected static ?string $model = OpenHouseBooking::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';
    protected static ?string $navigationLabel = 'Data Booking Seat';
    protected static ?string $navigationGroup = 'JACOS Activity';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Pemesanan Kursi Open House')
                    ->schema([
                        Forms\Components\Select::make('open_house_session_id')
                            ->label('Sesi Open House')
                            ->relationship('session', 'title')
                            ->required()
                            ->native(false),

                        Forms\Components\TextInput::make('booking_code')
                            ->label('Kode Tiket / Booking')
                            ->default(fn () => 'OH-JACOS-' . strtoupper(substr(uniqid(), -4)))
                            ->required(),

                        Forms\Components\TextInput::make('parent_name')
                            ->label('Nama Orang Tua (Ayah / Bunda)')
                            ->required(),

                        Forms\Components\TextInput::make('whatsapp')
                            ->label('Nomor WhatsApp')
                            ->required(),

                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email(),

                        Forms\Components\TextInput::make('student_name')
                            ->label('Nama Calon Siswa')
                            ->required(),
                            
                        Forms\Components\DatePicker::make('child_dob')
                            ->label("Child's Date of Birth")
                            ->native(false)
                            ->displayFormat('d M Y'),

                        Forms\Components\TextInput::make('school')
                            ->label('School')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('domicile')
                            ->label('Domicile')
                            ->maxLength(255),

                        Forms\Components\Select::make('target_level')
                            ->label('Jenjang yang Diminati')
                            ->options([
                                'Preschool (P1 - P2)'    => 'Preschool (P1 - P2)',
                                'Kindergarten (K1 - K2)' => 'Kindergarten (K1 - K2)',
                                'Primary School (SD)'    => 'Primary School (SD)',
                            ])
                            ->required()
                            ->native(false),

                        Forms\Components\Select::make('seats_count')
                            ->label('Jumlah Kehadiran')
                            ->options([
                                1 => '1 Orang (1 Kursi)',
                                2 => '2 Orang (2 Kursi)',
                            ])
                            ->default(1)
                            ->required()
                            ->native(false)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('seat_numbers', $state . ' Orang')),

                        Forms\Components\Hidden::make('seat_numbers')
                            ->default('1 Orang'),

                        Forms\Components\Select::make('status')
                            ->label('Status Kehadiran')
                            ->options([
                                'Booked'    => 'Booked (Terdaftar)',
                                'Confirmed' => 'Confirmed (Terkonfirmasi WA)',
                                'Attended'  => 'Attended (Hadir)',
                                'Cancelled' => 'Cancelled (Dibatalkan - Kursi Dilepas)',
                            ])
                            ->default('Booked')
                            ->required()
                            ->native(false),

                        Forms\Components\Textarea::make('notes')
                            ->label('Pertanyaan / Catatan Tambahan')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('booking_code')
                    ->label('Kode Booking')
                    ->searchable()
                    ->copyable()
                    ->weight('bold')
                    ->color('primary'),

                Tables\Columns\TextColumn::make('session.title')
                    ->label('Sesi Open House')
                    ->limit(28)
                    ->sortable(),

                Tables\Columns\TextColumn::make('seat_numbers')
                    ->label('Nomor Kursi')
                    ->badge()
                    ->color('warning')
                    ->searchable(),

                Tables\Columns\TextColumn::make('parent_name')
                    ->label('Orang Tua')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('student_name')
                    ->label('Calon Siswa')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('child_dob')
                    ->label("Child's Date of Birth")
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('school')
                    ->label('School')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('domicile')
                    ->label('Domicile')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('target_level')
                    ->label('Jenjang')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('whatsapp')
                    ->label('WhatsApp')
                    ->url(fn (OpenHouseBooking $record): string => 'https://wa.me/' . preg_replace('/[^0-9]/', '', $record->whatsapp), shouldOpenInNewTab: true)
                    ->color('success'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Booked'    => 'info',
                        'Confirmed' => 'primary',
                        'Attended'  => 'success',
                        'Cancelled' => 'danger',
                        default     => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu Daftar')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('open_house_session_id')
                    ->label('Filter Sesi')
                    ->relationship('session', 'title'),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Booked'    => 'Booked',
                        'Confirmed' => 'Confirmed',
                        'Attended'  => 'Attended',
                        'Cancelled' => 'Cancelled',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListOpenHouseBookings::route('/'),
            'create' => Pages\CreateOpenHouseBooking::route('/create'),
            'edit'   => Pages\EditOpenHouseBooking::route('/{record}/edit'),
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