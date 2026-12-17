<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MerchandiseResource\Pages;
use App\Models\Merchandise;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MerchandiseResource extends Resource
{
    protected static ?string $model = Merchandise::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Merchandise';
    protected static ?string $navigationGroup = 'Website Content';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Produk Merchandise JACOS')
                    ->description('Kelola produk merchandise resmi sekolah. Urutan tampil otomatis menggunakan sistem LIFO (produk terbaru tampil paling depan).')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Produk Merchandise')
                            ->placeholder('Contoh: JACOS Signature Navy Hoodie')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'T-Shirt'  => 'T-Shirt',
                                'Hoodie'   => 'Hoodie',
                                'Sweater'  => 'Sweater',
                                'Cap'      => 'Cap',
                                'Stickers' => 'Stickers',
                            ])
                            ->required()
                            ->native(false),

                        Forms\Components\TextInput::make('price')
                            ->label('Harga (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->placeholder('185000')
                            ->required(),

                        Forms\Components\Select::make('badge')
                            ->label('Badge / Label')
                            ->options([
                                'No Label'       => 'No Label',
                                'Best Seller'    => 'Best Seller',
                                'New Arrival'    => 'New Arrival',
                                'Official Merch' => 'Official Merch',
                            ])
                            ->default('No Label')
                            ->required()
                            ->native(false),

                        Forms\Components\TextInput::make('ecommerce_url')
                            ->label('Link Direct E-Commerce (Shopee / Tokopedia / Store)')
                            ->placeholder('https://shopee.co.id/nama-produk-jacos')
                            ->url()
                            ->suffixIcon('heroicon-m-arrow-top-right-on-square')
                            ->helperText('Masukkan URL lengkap produk di E-Commerce. Saat pengunjung mengklik produk, mereka akan langsung diarahkan ke link ini.')
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi Singkat')
                            ->rows(3)
                            ->placeholder('Bahan katun combed premium dengan bordir perisai eksklusif JACOS...')
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('image')
                            ->label('Foto Produk (Wajib Square 1:1 — Bisa Lebih dari 1 Foto)')
                            ->image()
                            ->maxSize(5120) // 5 MB; file lebih besar ditolak dengan pesan error, bukan gagal diam-diam
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->maxFiles(6)
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '1:1',
                            ])
                            ->imageCropAspectRatio('1:1')
                            ->imageResizeTargetWidth('800')
                            ->imageResizeTargetHeight('800')
                            ->imageResizeMode('cover')
                            ->directory('merchandises')
                            ->helperText('Anda dapat mengunggah hingga 6 foto persegi (1:1) untuk ditampilkan sebagai slideshow detail produk.')
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Jual')
                            ->helperText('Jika aktif maka statusnya "Dijual" (tampil di Running Etalase & Halaman Merchandise). Jika tidak aktif maka "Tidak Dijual".')
                            ->onColor('success')
                            ->offColor('danger')
                            ->default(true)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto (1:1)')
                    ->square()
                    ->size(64),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'T-Shirt'  => 'info',
                        'Hoodie'   => 'primary',
                        'Sweater'  => 'warning',
                        'Cap'      => 'success',
                        'Stickers' => 'gray',
                        default    => 'primary',
                    }),

                Tables\Columns\TextColumn::make('badge')
                    ->label('Badge')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Best Seller'    => 'warning',
                        'New Arrival'    => 'success',
                        'Official Merch' => 'info',
                        default          => 'gray',
                    }),

                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                Tables\Columns\TextColumn::make('ecommerce_url')
                    ->label('Link E-Commerce')
                    ->limit(28)
                    ->url(fn (Merchandise $record): string => $record->ecommerce_url, shouldOpenInNewTab: true)
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->color('primary'),

                Tables\Columns\TextColumn::make('is_active')
                    ->label('Status Jual')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Dijual' : 'Tidak Dijual')
                    ->color(fn (bool $state): string => $state ? 'success' : 'danger'),
            ])
            ->defaultSort('id', 'desc') // LIFO: Produk terbaru tampil paling atas
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'T-Shirt'  => 'T-Shirt',
                        'Hoodie'   => 'Hoodie',
                        'Sweater'  => 'Sweater',
                        'Cap'      => 'Cap',
                        'Stickers' => 'Stickers',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Jual')
                    ->trueLabel('Dijual')
                    ->falseLabel('Tidak Dijual'),
            ])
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
            'index'  => Pages\ListMerchandises::route('/'),
            'create' => Pages\CreateMerchandise::route('/create'),
            'edit'   => Pages\EditMerchandise::route('/{record}/edit'),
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