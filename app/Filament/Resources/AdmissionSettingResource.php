<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdmissionSettingResource\Pages;
use App\Filament\Resources\AdmissionSettingResource\RelationManagers;
use App\Models\AdmissionSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AdmissionSettingResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-Identification';

    protected static ?string $navigationLabel = 'Manage Admission Info';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 5;

    protected static ?string $model = AdmissionSetting::class;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Main Admission Banner Card')
                    ->schema([
                        Forms\Components\TextInput::make('eyebrow')
                            ->required()
                            ->default('JACOS Admission'),
                        Forms\Components\TextInput::make('heading')
                            ->required()
                            ->default('ONLINE SCHOOL ADMISSION'),
                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('eyebrow'),
                Tables\Columns\TextColumn::make('heading')->weight('bold'),
                Tables\Columns\TextColumn::make('apply_url'),
                Tables\Columns\TextColumn::make('updated_at')->dateTime()->label('Last Updated'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListAdmissionSettings::route('/'),
            'create' => Pages\CreateAdmissionSetting::route('/create'),
            'edit' => Pages\EditAdmissionSetting::route('/{record}/edit'),
        ];
    }
}
