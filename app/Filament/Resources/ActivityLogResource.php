<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages;
use App\Models\ActivityLog;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationLabel = 'Activity Logs';
    protected static ?string $navigationGroup = 'Administrator';
    protected static ?int $navigationSort = 2;

    // 1. Sembunyikan dari Sidebar jika bukan Super Admin
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->role === 'super_admin';
    }

    // 2. Blokir akses URL langsung jika bukan Super Admin
    public static function canViewAny(): bool
    {
        return auth()->check() && auth()->user()->role === 'super_admin';
    }

    // 3. Matikan fitur tambah manual (karena log otomatis)
    public static function canCreate(): bool
    {
        return false;
    }

    // 4. Matikan fitur edit log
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
                    ->label('Tanggal & Waktu')
                    ->dateTime('d M Y • H:i:s')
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
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivityLogs::route('/'),
        ];
    }
}