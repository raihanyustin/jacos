<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VacancyResource\Pages;
use App\Filament\Resources\VacancyResource\RelationManagers;
use App\Models\Vacancy;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VacancyResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationLabel = 'Manage Career';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 4;

    protected static ?string $model = Vacancy::class;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->placeholder('e.g., We’re Hiring Primary Teacher!'),
                Forms\Components\Select::make('department')
                    ->options([
                        'primary' => 'Primary School',
                        'preschool' => 'Preschool & Kindergarten',
                        'islamic' => 'Islamic & Qur\'anic Studies',
                        'admin' => 'Administration & Support',
                    ])
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn ($state, callable $set) => $set('department_label', match ($state) {
                        'primary' => 'Primary School Department',
                        'preschool' => 'Preschool & Kindergarten Department',
                        'islamic' => 'Islamic & Qur\'anic Studies Department',
                        'admin' => 'Administration & Support Department',
                        default => 'Academic Department',
                    })),
                Forms\Components\TextInput::make('department_label')
                    ->required()
                    ->default('Primary School Department'),
                Forms\Components\TextInput::make('location')
                    ->default('Duren Sawit, East Jakarta'),
                Forms\Components\TextInput::make('recruitment_email')
                    ->email()
                    ->default('career@jacos.sch.id')
                    ->required(),
                Forms\Components\Toggle::make('is_active')
                    ->label('Status Lowongan Aktif (Open Vacancy)')
                    ->default(true),
                Forms\Components\Textarea::make('intro_description')
                    ->required()
                    ->default('Jakarta Cosmopolite Islamic School (JACOS) is looking for passionate and dedicated educators to join our growing team.')
                    ->columnSpanFull(),
                Forms\Components\Repeater::make('requirements')
                    ->label('Qualifications & Requirements')
                    ->simple(
                        Forms\Components\TextInput::make('item')->required()
                    )
                    ->default([
                        'Bachelor’s degree in Primary Education (PGSD).',
                        'Minimum GPA of 3.25.',
                        'At least 2 years of teaching experience.',
                        'English proficiency certificate (minimum TOEFL 500 or TOEIC 750).',
                        'Teaching portfolio.',
                        'A short teaching demonstration video (approximately 5 minutes), conducted entirely in English, showcasing your teaching skills and instructional delivery.',
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('department_label')->badge()->color('warning'),
                Tables\Columns\TextColumn::make('recruitment_email'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Open Vacancy'),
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
            'index' => Pages\ListVacancies::route('/'),
            'create' => Pages\CreateVacancy::route('/create'),
            'edit' => Pages\EditVacancy::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('is_active', true)->count();
    }
}
