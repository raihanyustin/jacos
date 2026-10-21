<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IndividualityProfileResource\Pages;
use App\Filament\Resources\IndividualityProfileResource\RelationManagers;
use App\Models\IndividualityProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class IndividualityProfileResource extends Resource
{
    protected static ?string $model = IndividualityProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Celebrating Individuality';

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
                Forms\Components\Select::make('shape')
                    ->label('Card Frame Shape')
                    ->options([
                        'portrait' => 'Portrait (Tall - 265x385 px)',
                        'square' => 'Square (215x235 px)',
                    ])
                    ->default('portrait')
                    ->required(),
                Forms\Components\TextInput::make('grade')
                    ->label('Grade / Role & Achievement Title')
                    ->required()
                    ->placeholder('e.g., Primary Grade 4 • STEAM Science Gold')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('image')
                    ->label('Profile Photo')
                    ->image()
                    ->directory('individuality')
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('story')
                    ->label('Achievement Story (Displayed in Pop-up Modal)')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),
                Forms\Components\Placeholder::make('queue_info')
                    ->label('Info Antrean Otomatis Homepage (Min 6 - Max 10)')
                    ->content('Data baru akan otomatis menjadi No. Urut 1 (Aktif di Homepage). Maksimal 10 data teratas akan aktif di Homepage, dan urutan ke-11 otomatis menjadi Nonaktif di Homepage (namun tetap tampil di halaman See More).')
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
                Tables\Columns\ImageColumn::make('image')->label('Photo'),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('role_type')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Teacher' ? 'warning' : 'info'),
                Tables\Columns\TextColumn::make('tag')->badge(),
                Tables\Columns\TextColumn::make('grade')->limit(30),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active on Homepage (Top 10)'),
            ])
            ->defaultSort('sort_order', 'asc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIndividualityProfiles::route('/'),
            'create' => Pages\CreateIndividualityProfile::route('/create'),
            'edit' => Pages\EditIndividualityProfile::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }
}
