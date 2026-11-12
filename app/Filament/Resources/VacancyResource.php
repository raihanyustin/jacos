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
                Forms\Components\Section::make('Vacancy Details')
                    ->description('Isi informasi lowongan pekerjaan. Seluruh kolom dikosongkan dengan contoh placeholder.')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Job Position Title')
                            ->placeholder('e.g., Homeroom Teacher - Primary School')
                            ->required(),

                        // Mengubah teks input menjadi Select Option
                        Forms\Components\Select::make('department')
                            ->label('Department / Division')
                            ->options([
                                'preschool' => 'Preschool & Kindergarten',
                                'primary'   => 'Primary School',
                                'islamic'   => 'Islamic & Qur\'anic Studies',
                                'admin'     => 'Administration & Support',
                            ])
                            ->placeholder('Select department...')
                            ->required(),

                        Forms\Components\Select::make('type')
                            ->label('Employment Type')
                            ->placeholder('Select employment type...')
                            ->options([
                                'Full-Time' => 'Full-Time',
                                'Part-Time' => 'Part-Time',
                                'Contract'  => 'Contract',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('location')
                            ->label('Campus Location')
                            ->placeholder('e.g., Duren Sawit, East Jakarta')
                            ->required(),

                        Forms\Components\TextInput::make('apply_link')
                            ->label('WhatsApp / Application Link (Optional)')
                            ->placeholder('e.g., https://wa.me/6282140000477')
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('description')
                            ->label('Role Description')
                            ->placeholder('Write brief role overview and responsibilities here...')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\Repeater::make('requirements')
                            ->label('Job Requirements / Qualifications')
                            ->schema([
                                Forms\Components\TextInput::make('item')
                                    ->label('Requirement Point')
                                    ->placeholder('e.g., Bachelor\'s Degree (S1) in Education or relevant field')
                                    ->required(),
                            ])
                            ->default([])
                            ->addActionLabel('+ Add Requirement')
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->columnSpanFull(),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Publish Vacancy on Website')
                            ->default(true),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Vacancy')
                    ->searchable()
                    ->weight('bold'),

                // Menampilkan nama departemen yang lebih rapi
                Tables\Columns\TextColumn::make('department')
                    ->label('Department')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'preschool' => 'Preschool & Kindergarten',
                        'primary'   => 'Primary School',
                        'islamic'   => 'Islamic & Qur\'anic Studies',
                        'admin'     => 'Administration & Support',
                        default     => ucfirst($state),
                    })
                    ->badge()
                    ->color('info')
                    ->searchable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('location')
                    ->label('Location')
                    ->icon('heroicon-o-map-pin'),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->formatStateUsing(fn ($state) => $state ? Carbon::parse($state)->translatedFormat('l, d M Y H:i') : '-')
                    ->sortable()
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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

    public static function canAccess(): bool
{
    $user = auth()->user();
    if (!$user || $user->isAdmissionOfficer()) {
        return false;
    }

    return true;
}
}