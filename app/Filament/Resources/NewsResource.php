<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsResource\Pages;
use App\Models\News;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use RalphJSmit\Filament\SEO\SEO;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationLabel = 'Manage News';
    protected static ?string $navigationGroup = 'Content Management';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Judul Berita / Artikel')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Forms\Components\Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'Summit'      => 'Summit & Conference',
                        'Academic'    => 'Academic & STEAM',
                        'Islamic'     => 'Islamic Character & Tahfiz',
                        'Campus Life' => 'Campus Life & Events',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('publisher')
                    ->label('Publisher (Admin / Nama Media)')
                    ->default(fn () => auth()->user()?->name)
                    ->placeholder('Contoh: Admin JACOS / Media Edukasi')
                    ->required(),

                Forms\Components\TextInput::make('external_url')
                    ->label('Link Redirect ke Artikel Lain (Opsional)')
                    ->placeholder('https://jacos.sch.id/news/judul-artikel')
                    ->url()
                    ->nullable()
                    ->suffixIcon('heroicon-m-arrow-top-right-on-square')
                    ->helperText('Opsional: Isi link ini jika artikel ingin langsung di-redirect ke halaman/artikel lain saat diklik. Kosongkan jika artikel ingin ditampilkan lengkap di pop-up baca berita.')
                    ->columnSpanFull(),

                Forms\Components\Toggle::make('is_featured')
                    ->label('Set as Featured Headline (Hanya 1 Berita Utama)')
                    ->helperText('Jika diaktifkan, berita Featured sebelumnya akan otomatis dinonaktifkan.')
                    ->columnSpanFull(),

                Forms\Components\FileUpload::make('image')
                    ->label('Gambar Utama Berita')
                    ->image()
                    ->directory('news')
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('excerpt')
                    ->label('Ringkasan Singkat (Excerpt)')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),

                Forms\Components\RichEditor::make('content')
                    ->label('Isi Lengkap Berita')
                    ->required()
                    ->columnSpanFull(),
                SEO::make(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('Thumb'),

                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->limit(38)
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('publisher')
                    ->label('Publisher')
                    ->default('Admin JACOS')
                    ->badge()
                    ->color('primary')
                    ->searchable(),

                Tables\Columns\ToggleColumn::make('is_featured')
                    ->label('Featured (Max 1)')
                    ->afterStateUpdated(function (News $record, bool $state, $livewire) {
                        if ($state) {
                            News::where('id', '!=', $record->id)->update(['is_featured' => false]);
                        }
                        $livewire->dispatch('$refresh');
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->formatStateUsing(fn ($state) => $state ? Carbon::parse($state)->translatedFormat('l, d M Y • H:i') : '-')
                    ->sortable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Update')
                    ->state(function (News $record): string {
                        if (!$record->updated_at || ($record->created_at && $record->updated_at->equalTo($record->created_at))) {
                            return 'No Updates Yet';
                        }
                        return $record->updated_at->translatedFormat('l, d M Y • H:i');
                    })
                    ->badge(fn (News $record): bool => !$record->updated_at || ($record->created_at && $record->updated_at->equalTo($record->created_at)))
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
            'index'  => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit'   => Pages\EditNews::route('/{record}/edit'),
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