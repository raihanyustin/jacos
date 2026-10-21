<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationLabel = 'Manage Admins';
    protected static ?string $navigationGroup = 'Administrator';
    protected static ?int $navigationSort = 1;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->role === 'super_admin';
    }

    public static function canViewAny(): bool
    {
        return auth()->check() && auth()->user()->role === 'super_admin';
    }

    public static function canDelete(Model $record): bool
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
                    ->description('Saat akun baru dibuat, sistem otomatis memilihkan 1 dari 6 foto profil default JACOS secara acak.')
                    ->schema([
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
                            ->revealable()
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
                Tables\Columns\TextColumn::make('avatar_display')
                    ->label('Profil')
                    ->state(fn (User $record): string => $record->getFilamentAvatarUrl())
                    ->formatStateUsing(fn (string $state): \Illuminate\Support\HtmlString => new \Illuminate\Support\HtmlString(
                        "<img src=\"{$state}\" alt=\"Avatar\" style=\"width: 42px; height: 42px; border-radius: 9999px; object-fit: cover; border: 2px solid #0D72B5; box-shadow: 0 2px 6px rgba(13,114,181,0.18); background-color: #F8FAFC;\" onerror=\"this.src='" . asset('Asset/LOGO-JACOS.png') . "'\" />"
                    )),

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
                    ->label('Created At')
                    ->formatStateUsing(fn ($state) => $state ? \Carbon\Carbon::parse($state)->translatedFormat('l, d M Y • H:i') : '-')
                    ->sortable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Update')
                    ->state(function (User $record): string {
                        if (!$record->updated_at || ($record->created_at && $record->updated_at->equalTo($record->created_at))) {
                            return 'No Updates Yet';
                        }
                        return $record->updated_at->translatedFormat('l, d M Y • H:i');
                    })
                    ->badge(fn (User $record): bool => !$record->updated_at || ($record->created_at && $record->updated_at->equalTo($record->created_at)))
                    ->color(fn (string $state): string => $state === 'No Updates Yet' ? 'gray' : 'info')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->hidden(fn (User $record): bool => $record->id === auth()->id())
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Hapus Admin')
                    ->modalDescription('Tindakan ini permanen. Ketik kata "Delete" di bawah ini untuk mengonfirmasi penghapusan user.')
                    ->form([
                        Forms\Components\TextInput::make('confirm_text')
                            ->label('Ketik "Delete" untuk konfirmasi')
                            ->placeholder('Delete')
                            ->required()
                            ->rules(['in:Delete'])
                            ->validationMessages([
                                'in' => 'Penulisan harus persis "Delete".',
                            ]),
                    ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->requiresConfirmation()
                        ->modalHeading('Konfirmasi Hapus Admin Terpilih')
                        ->modalDescription('Ketik kata "Delete" di bawah ini untuk menghapus akun admin yang dipilih.')
                        ->form([
                            Forms\Components\TextInput::make('confirm_text')
                                ->label('Ketik "Delete" untuk konfirmasi')
                                ->placeholder('Delete')
                                ->required()
                                ->rules(['in:Delete'])
                                ->validationMessages([
                                    'in' => 'Penulisan harus persis "Delete".',
                                ]),
                        ])
                        ->before(function (\Illuminate\Database\Eloquent\Collection $records) {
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