<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProgramResource\Pages;
use App\Filament\Resources\ProgramResource\RelationManagers;
use App\Models\Program;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProgramResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Manage Programs';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 2;

    protected static ?string $model = Program::class;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->placeholder('e.g., Preschool (P1 & P2)'),
                Forms\Components\TextInput::make('subtitle')
                    ->required()
                    ->placeholder('e.g., Preschool Class • Early Sensory & Faith Foundation'),
                Forms\Components\TextInput::make('age_badge')
                    ->required()
                    ->placeholder('e.g., Ages 2.5 – 4 Years'),
                Forms\Components\Select::make('status_badge')
                    ->options([
                        'Open Enrollment' => 'Open Enrollment',
                        'Academic Year 2027/2028' => 'Academic Year 2027/2028',
                    ])->required(),
                Forms\Components\TextInput::make('category_label')
                    ->required()
                    ->placeholder('e.g., Preschool Class'),
                Forms\Components\TextInput::make('schedule')
                    ->placeholder('e.g., Monday – Friday (08:00 – 11:00 WIB)'),
                Forms\Components\Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Repeater::make('highlights')
                    ->schema([
                        Forms\Components\TextInput::make('label')->required()->placeholder('e.g., Islamic Habit'),
                        Forms\Components\TextInput::make('value')->required()->placeholder('e.g., Daily Du\'a & Juz 30'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory('programs')
                    ->helperText('Ukuran rekomendasi: 800x500 px')
                    ->columnSpanFull(),
                Forms\Components\Toggle::make('is_featured_dark')
                    ->label('Gunakan Tema Kartu Indigo/Emas (Seperti Kartu Primary School)'),
                Forms\Components\TextInput::make('sort_order')
                    ->numeric()
                    ->default(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('Photo'),
                Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('age_badge')->badge()->color('warning'),
                Tables\Columns\TextColumn::make('status_badge')->badge()->color('success'),
                Tables\Columns\TextColumn::make('sort_order')->sortable(),
            ])
            ->defaultSort('sort_order')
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
            'index' => Pages\ListPrograms::route('/'),
            'create' => Pages\CreateProgram::route('/create'),
            'edit' => Pages\EditProgram::route('/{record}/edit'),
        ];
    }
    
        public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }
}
