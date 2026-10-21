<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IndividualityProfileResource\Pages;
use App\Models\IndividualityProfile;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class IndividualityProfileResource extends Resource
{
    protected static ?string $model = IndividualityProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    protected static ?string $navigationLabel = 'Celebrating Individuality';
    protected static ?string $navigationGroup = 'Content Management';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Student / Teacher Name')
                    ->required()
                    ->placeholder('e.g., Aisyah Humaira / Ustadzah Siti'),

                Forms\Components\Select::make('role_type')
                    ->label('Category')
                    ->options([
                        'Student' => 'Student Achievement',
                        'Teacher' => 'Teacher Achievement',
                    ])
                    ->default('Student')
                    ->required(),

                Forms\Components\TextInput::make('tag')
                    ->label('Top-Left Vertical Ribbon Tag')
                    ->required()
                    ->placeholder('e.g., 14/08/2026 or Best Educator 2026'),

                Forms\Components\TextInput::make('grade')
                    ->label('Grade / Role & Achievement Title')
                    ->required()
                    ->placeholder('e.g., Primary Grade 4 • STEAM Science Gold'),

                Forms\Components\FileUpload::make('image')
                    ->label('Photo 1:1 (Square)')
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatios(['1:1'])
                    ->imageCropAspectRatio('1:1')
                    ->directory('individuality')
                    ->helperText('Unggah foto dengan rasio 1:1 (persegi/square).')
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('story')
                    ->label('Achievement Story (Displayed in Pop-up Modal)')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                Forms\Components\Placeholder::make('queue_info')
                    ->label('Info Antrean Otomatis Homepage (Min 6 - Max 10)')
                    ->content('Data baru akan otomatis menjadi No. Urut 1 (Aktif di Homepage). Maksimal 10 data teratas akan aktif di Homepage, dan urutan ke-11 otomatis menjadi Nonaktif di Homepage.')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('No. Urut')
                    ->badge()
                    ->color(fn (int $state): string => $state <= 10 ? 'success' : 'gray')
                    ->sortable(),

                Tables\Columns\ImageColumn::make('image')
                    ->label('Photo 1:1')
                    ->square(),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('role_type')
                    ->label('Category')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Teacher' ? 'warning' : 'info'),

                Tables\Columns\TextColumn::make('tag')->badge(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active on Homepage (Top 10)'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->formatStateUsing(fn ($state) => $state ? Carbon::parse($state)->translatedFormat('l, d M Y • H:i') : '-')
                    ->sortable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Update')
                    ->state(function (IndividualityProfile $record): string {
                        if (!$record->updated_at || ($record->created_at && $record->updated_at->equalTo($record->created_at))) {
                            return 'No Updates Yet';
                        }
                        return $record->updated_at->translatedFormat('l, d M Y • H:i');
                    })
                    ->badge(fn (IndividualityProfile $record): bool => !$record->updated_at || ($record->created_at && $record->updated_at->equalTo($record->created_at)))
                    ->color(fn (string $state): string => $state === 'No Updates Yet' ? 'gray' : 'info')
                    ->sortable(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListIndividualityProfiles::route('/'),
            'create' => Pages\CreateIndividualityProfile::route('/create'),
            'edit'   => Pages\EditIndividualityProfile::route('/{record}/edit'),
        ];
    }
}