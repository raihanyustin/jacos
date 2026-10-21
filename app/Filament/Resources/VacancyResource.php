<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VacancyResource\Pages;
use App\Models\Vacancy;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VacancyResource extends Resource
{
    protected static ?string $model = Vacancy::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationLabel = 'Manage Career';
    protected static ?string $navigationGroup = 'Content Management';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Job Position Title')
                    ->placeholder('Masukkan nama posisi lowongan...')
                    ->required(),

                Forms\Components\TextInput::make('department')
                    ->label('Department / Division')
                    ->placeholder('Contoh: Primary School / Kindergarten / Operations')
                    ->required(),

                Forms\Components\Select::make('type')
                    ->label('Employment Type')
                    ->placeholder('Pilih tipe pekerjaan...')
                    ->options([
                        'Full-Time' => 'Full-Time',
                        'Part-Time' => 'Part-Time',
                        'Contract'  => 'Contract',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('location')
                    ->label('Campus Location')
                    ->placeholder('Contoh: Duren Sawit, East Jakarta')
                    ->required(),

                Forms\Components\TextInput::make('apply_link')
                    ->label('WhatsApp / Application Link')
                    ->placeholder('Contoh: https://wa.me/6282140000477')
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('description')
                    ->label('Role Description & Requirements')
                    ->placeholder('Tuliskan deskripsi pekerjaan dan kualifikasi...')
                    ->rows(4)
                    ->required()
                    ->columnSpanFull(),

                Forms\Components\Toggle::make('is_active')
                    ->label('Publish Vacancy on Website'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Position')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('department')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('type')
                    ->badge(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->formatStateUsing(fn ($state) => $state ? Carbon::parse($state)->translatedFormat('l, d M Y • H:i') : '-')
                    ->sortable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Update')
                    ->state(function (Vacancy $record): string {
                        if (!$record->updated_at || ($record->created_at && $record->updated_at->equalTo($record->created_at))) {
                            return 'No Updates Yet';
                        }
                        return $record->updated_at->translatedFormat('l, d M Y • H:i');
                    })
                    ->badge(fn (Vacancy $record): bool => !$record->updated_at || ($record->created_at && $record->updated_at->equalTo($record->created_at)))
                    ->color(fn (string $state): string => $state === 'No Updates Yet' ? 'gray' : 'info')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListVacancies::route('/'),
            'create' => Pages\CreateVacancy::route('/create'),
            'edit'   => Pages\EditVacancy::route('/{record}/edit'),
        ];
    }
}