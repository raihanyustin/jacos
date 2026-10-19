<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApplicantResource\Pages;
use App\Filament\Resources\ApplicantResource\RelationManagers;
use App\Models\Applicant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ApplicantResource extends Resource
{
    protected static ?string $model = Applicant::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('child_name')->required(),
                Forms\Components\TextInput::make('child_age')->required()->placeholder('e.g., 4 Years Old'),
                Forms\Components\TextInput::make('parent_name')->required(),
                Forms\Components\TextInput::make('phone')->required()->placeholder('62812xxxxxxx'),
                Forms\Components\Select::make('program_level')
                    ->options([
                        'Preschool (P1 & P2)' => 'Preschool (P1 & P2)',
                        'Kindergarten (K1 & K2)' => 'Kindergarten (K1 & K2)',
                        'Primary School' => 'Primary School',
                    ])->required(),
                Forms\Components\Select::make('stage')
                    ->options([
                        'Stage One: Application & Assessment' => 'Stage One: Application & Assessment',
                        'Stage Two: Assessment Results & Policy Review' => 'Stage Two: Assessment Results & Policy Review',
                        'Stage Three: Final Enrollment & Welcome' => 'Stage Three: Final Enrollment & Welcome',
                    ])
                    ->default('Stage One: Application & Assessment')
                    ->required(),
                Forms\Components\Textarea::make('notes')->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('child_name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('child_age'),
                Tables\Columns\TextColumn::make('parent_name')->searchable(),
                Tables\Columns\TextColumn::make('phone'),
                Tables\Columns\TextColumn::make('program_level')->badge()->color('info'),
                Tables\Columns\TextColumn::make('stage')->badge()->color('warning'),
            ])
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
            'index' => Pages\ListApplicants::route('/'),
            'create' => Pages\CreateApplicant::route('/create'),
            'edit' => Pages\EditApplicant::route('/{record}/edit'),
        ];
    }
}
