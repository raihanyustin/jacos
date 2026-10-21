<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationLabel = 'Manage Admins';
    protected static ?string $navigationGroup = 'Administrator';
    protected static ?int $navigationSort = 1;

    // Hanya Super Admin yang bisa melihat menu Manage Admins
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->role === 'super_admin';
    }

    public static function canViewAny(): bool
    {
        return auth()->check() && auth()->user()->role === 'super_admin';
    }

    // Mencegah Admin / Super Admin menghapus akunnya sendiri (baik dari tabel maupun bulk action)
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->check()
            && auth()->user()->role === 'super_admin'
            && $record->getKey() !== auth()->id();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Akun Administrator')
                    ->description('Jika foto profil dikosongkan, sistem otomatis memberikan salah satu dari 6 profil default JACOS.')
                    ->schema([
                        Forms\Components\FileUpload::make('avatar_url')
                            ->label('Foto Profil (Opsional - Otomatis 6 Default jika kosong)')
                            ->image()
                            ->avatar()
                            ->directory('admin-avatars')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap Admin')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->label('Alamat Email Login')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Forms\Components\Select::make('role')
                            ->label('Level Akses (Role)')
                            ->options([
                                'admin'       => 'Admin Biasa (Kelola Konten)',
                                'super_admin' => 'Super Admin (Kelola Admin & Log)',
                            ])
                            ->default('admin')
                            ->required(),

                        Forms\Components\TextInput::make('visible_password')
                            ->label('Password Login User')
                            ->password()
                            ->revealable() // Super Admin bisa klik ikon mata untuk melihat password
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->helperText('Ketik password untuk user ini. Super Admin dapat melihat password ini kapan saja.')
                            ->afterStateHydrated(function (Forms\Components\TextInput $component, ?User $record) {
                                if ($record) {
                                    $component->state($record->visible_password);
                                }
                            })
                            ->dehydrated(true)
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                if (filled($state)) {
                                    $set('password', Hash::make($state));
                                }
                            }),

                        Forms\Components\Hidden::make('password')
                            ->dehydrateStateUsing(fn ($state, Forms\Get $get) => filled($get('visible_password')) ? Hash::make($get('visible_password')) : $state)
                            ->dehydrated(fn (Forms\Get $get) => filled($get('visible_password'))),
                    ])->columns(2),
            ]);
    }

    
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->label('Profil')
                    ->state(fn (User $record): ?string => $record->getFilamentAvatarUrl())
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Admin')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'super_admin' ? 'Super Admin' : 'Admin')
                    ->color(fn (string $state): string => $state === 'super_admin' ? 'warning' : 'info'),

                Tables\Columns\TextColumn::make('visible_password')
                    ->label('Password User')
                    ->default('•••••••• (Belum diset)')
                    ->badge()
                    ->color('gray')
                    ->copyable()
                    ->copyMessage('Password disalin!')
                    ->tooltip('Klik untuk menyalin password'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Terdaftar Pada')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->hidden(fn (User $record): bool => $record->id === auth()->id()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(function (\Illuminate\Database\Eloquent\Collection $records) {
                            // Jangan izinkan menghapus akun sendiri lewat centang massal
                            if ($records->contains('id', auth()->id())) {
                                \Filament\Notifications\Notification::make()
                                    ->danger()
                                    ->title('Aksi Ditolak')
                                    ->body('Anda tidak dapat menghapus akun Anda sendiri.')
                                    ->send();

                                throw new \Filament\Support\Exceptions\Halt();
                            }
                        }),
                ]),
            ]);
    }


    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit'   => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}