<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsResource\Pages;
use App\Models\News;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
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

                // ---- Slug (URL artikel) ----
                TextInput::make('slug')
                    ->label('Slug (untuk URL)')
                    ->placeholder('Kosongkan untuk dibuat otomatis dari judul')
                    ->helperText('Bagian akhir URL: jacos.sch.id/news/slug-artikel. Huruf kecil, angka, dipisah tanda hubung. Contoh: memilih-sd-islam-di-jakarta-timur. Setelah artikel terbit, hindari mengubah slug agar link lama tidak putus.')
                    ->maxLength(190)
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                    ->notIn(News::RESERVED_SLUGS)
                    ->unique(ignoreRecord: true)
                    ->suffixAction(
                        Action::make('generateSlug')
                            ->label('Generate')
                            ->icon('heroicon-m-arrow-path')
                            ->action(function (Get $get, Set $set) {
                                $set('slug', Str::slug((string) $get('title')));
                            })
                    )
                    ->columnSpanFull(),

                DateTimePicker::make('published_at')
                    ->label('Tanggal Terbit')
                    ->default(now())
                    ->seconds(false)
                    ->helperText('Tampil di halaman artikel dan dikirim ke Google sebagai tanggal publikasi.'),

                TextInput::make('reading_time')
                    ->label('Estimasi Waktu Baca')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(120)
                    ->suffix('menit baca')
                    ->helperText('Opsional. Kosongkan agar dihitung otomatis dari isi artikel.'),

                Forms\Components\TextInput::make('external_url')
                    ->label('Link Redirect ke Artikel Lain (Opsional)')
                    ->placeholder('https://jacos.sch.id/news/judul-artikel')
                    ->url()
                    ->nullable()
                    ->suffixIcon('heroicon-m-arrow-top-right-on-square')
                    ->helperText('Opsional: Isi link ini jika kartu berita ingin langsung mengarah ke halaman/artikel lain saat diklik. Kosongkan jika artikel ingin tampil lengkap di halaman artikelnya sendiri (jacos.sch.id/news/slug).')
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

                // Alt Teks & Caption Gambar (tepat di bawah gambar utama)
                TextInput::make('image_alt')
                    ->label('Alt Teks Gambar Utama (SEO)')
                    ->placeholder('Contoh: Siswa JACOS sedang melakukan kegiatan belajar STEAM')
                    ->helperText('Deskripsikan isi gambar dengan singkat. Kosongkan untuk memakai judul artikel.')
                    ->maxLength(255)
                    ->columnSpanFull(),

                TextInput::make('image_caption')
                    ->label('Caption / Deskripsi Gambar')
                    ->placeholder('Contoh: Dokumentasi kegiatan pembelajaran di kelas Primary School JACOS.')
                    ->maxLength(500)
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('excerpt')
                    ->label('Ringkasan Singkat (Excerpt)')
                    ->helperText('Tampil di kartu berita dan dipakai sebagai meta description jika kolom Meta Description kosong.')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),

                Forms\Components\RichEditor::make('content')
                    ->label('Isi Lengkap Berita')
                    ->helperText('Gunakan Heading 2 / Heading 3 untuk subjudul. Judul artikel otomatis menjadi satu-satunya H1 di halaman.')
                    ->required()
                    ->columnSpanFull(),

                // Tag Artikel (tampil sebagai link yang bisa diklik di halaman artikel)
                TagsInput::make('tags')
                    ->label('Tag Artikel')
                    ->placeholder('Ketik tag lalu tekan Enter (contoh: PPDB, Islamic School, STEAM)')
                    ->helperText('Tag tampil sebagai link di halaman artikel, mengarah ke daftar berita yang sudah difilter.')
                    ->separator(',')
                    ->columnSpanFull(),

                // Pengaturan SEO
                Section::make('Pengaturan SEO')
                    ->description('Semua kolom opsional. Yang dikosongkan akan diisi otomatis dari judul, ringkasan, dan gambar utama.')
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Meta Title')
                            ->placeholder('Kosongkan untuk memakai Judul + "— JACOS"')
                            ->maxLength(70)
                            ->live(onBlur: true)
                            ->hint(fn (?string $state): string => mb_strlen((string) $state) . ' / 70')
                            ->helperText('Disarankan 50–60 karakter agar tidak terpotong di hasil pencarian.')
                            ->columnSpanFull(),

                        Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->placeholder('Kosongkan untuk memakai Ringkasan Singkat...')
                            ->rows(3)
                            ->maxLength(160)
                            ->live(onBlur: true)
                            ->hint(fn (?string $state): string => mb_strlen((string) $state) . ' / 160')
                            ->helperText('Disarankan 120–160 karakter.')
                            ->columnSpanFull(),

                        TextInput::make('focus_keyword')
                            ->label('Focus Keyword')
                            ->placeholder('Contoh: SD Islam di Jakarta Timur')
                            ->helperText('Satu kata kunci utama. Usahakan muncul di judul, paragraf pertama, dan meta description.')
                            ->maxLength(190)
                            ->columnSpanFull(),

                        TagsInput::make('secondary_keywords')
                            ->label('Secondary Keywords')
                            ->placeholder('Ketik kata kunci lalu tekan Enter')
                            ->helperText('Kata kunci pendukung / variasi semantik (LSI). Keduanya disatukan di meta keywords.')
                            ->columnSpanFull(),

                        TextInput::make('og_title')
                            ->label('OG Title (Facebook / WhatsApp / LinkedIn)')
                            ->placeholder('Kosongkan untuk memakai Meta Title')
                            ->maxLength(255),

                        Textarea::make('og_description')
                            ->label('OG Description (Facebook / WhatsApp / LinkedIn)')
                            ->placeholder('Kosongkan untuk memakai Meta Description')
                            ->rows(2)
                            ->maxLength(500),

                        TextInput::make('twitter_title')
                            ->label('Twitter / X Title')
                            ->placeholder('Kosongkan untuk memakai OG Title')
                            ->maxLength(255),

                        Textarea::make('twitter_description')
                            ->label('Twitter / X Description')
                            ->placeholder('Kosongkan untuk memakai OG Description')
                            ->rows(2)
                            ->maxLength(500),
                    ])
                    ->columns(2)
                    ->collapsible(),

                // FAQ Artikel (juga dikirim ke mesin pencari sebagai structured data FAQPage)
                Section::make('FAQ Artikel (Tanya Jawab)')
                    ->schema([
                        Repeater::make('faqs')
                            ->label('Daftar Pertanyaan & Jawaban (FAQ)')
                            ->schema([
                                TextInput::make('question')
                                    ->label('Pertanyaan')
                                    ->placeholder('Contoh: Bagaimana cara mendaftar di JACOS?')
                                    ->required(),

                                Textarea::make('answer')
                                    ->label('Jawaban')
                                    ->placeholder('Tulis jawaban lengkap di sini...')
                                    ->rows(3)
                                    ->required(),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['question'] ?? null)
                            ->addActionLabel('Tambah FAQ')
                            ->collapsible()
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                // Paket SEO bawaan (ralphjsmit). Halaman News TIDAK membaca data dari sini;
                // semua kolom SEO yang dipakai halaman ada di "Pengaturan SEO" di atas.
                Section::make('SEO Lanjutan (paket SEO — opsional)')
                    ->schema([
                        SEO::make(),
                    ])
                    ->collapsible()
                    ->collapsed(),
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

                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),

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
                Tables\Actions\Action::make('viewPublic')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (News $record): string => $record->link_url)
                    ->openUrlInNewTab(),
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
