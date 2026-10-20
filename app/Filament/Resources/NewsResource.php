<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsResource\Pages;
use App\Filament\Resources\NewsResource\RelationManagers;
use App\Models\News;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NewsResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationLabel = 'Manage News';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 3;

    protected static ?string $model = News::class;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Select::make('category')
                    ->options([
                        'summit' => 'Education Summit',
                        'leadership' => 'Leadership & Values',
                    ])->required(),
                Forms\Components\TextInput::make('badge')
                    ->required()
                    ->placeholder('e.g., Education Summit / Grand Introduction'),
                Forms\Components\DatePicker::make('published_at')
                    ->required()
                    ->default(now()),
                Forms\Components\TextInput::make('location')
                    ->default('UI Salemba Campus'),
                Forms\Components\Toggle::make('is_featured')
                    ->label('Jadikan Featured Headline Utama'),
                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory('news')
                    ->helperText('Ukuran rekomendasi: 1024x576 px (atau 1536x864 px untuk Featured)')
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('excerpt')
                    ->label('Ringkasan Singkat (Tampil di Kartu)')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('body')
                    ->label('Isi Lengkap Artikel (Tampil di Pop-up Read More)')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('external_url')
                    ->label('Tautan Artikel Asli (Opsional)')
                    ->url()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('title')->searchable()->limit(45),
                Tables\Columns\TextColumn::make('badge')->badge()->color('info'),
                Tables\Columns\TextColumn::make('published_at')->date()->sortable(),
                Tables\Columns\ToggleColumn::make('is_featured')->label('Featured'),
            ])
            ->defaultSort('published_at', 'desc')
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
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }
}
