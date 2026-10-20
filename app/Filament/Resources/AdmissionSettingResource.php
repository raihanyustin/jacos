<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdmissionSettingResource\Pages;
use App\Filament\Resources\AdmissionSettingResource\RelationManagers;
use App\Models\AdmissionSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AdmissionSettingResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-Identification';

    protected static ?string $navigationLabel = 'Manage Admission Info';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 5;

    protected static ?string $model = AdmissionSetting::class;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Main Admission Banner Card')
                    ->schema([
                        Forms\Components\TextInput::make('eyebrow')
                            ->required()
                            ->default('JACOS Admission 2027'),
                        Forms\Components\TextInput::make('heading')
                            ->required()
                            ->default('ONLINE SCHOOL ADMISSION 2026/2027'),
                        Forms\Components\TextInput::make('apply_url')
                            ->label('"Apply Now" Button Link')
                            ->required()
                            ->default('https://jacos.sch.id/connect/'),
                        Forms\Components\TextInput::make('contact_whatsapp')
                            ->label('WhatsApp Number')
                            ->required()
                            ->default('6282140000477'),
                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('brochure_file')
                            ->label('Upload School Brochure (PDF)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->directory('brochures')
                            ->helperText('Kosongkan jika tetap menggunakan Asset/Brosur-SD-TK.pdf bawaan.')
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Admission Procedure Stages (Bisa Diubah & Ditambah)')
                    ->schema([
                        Forms\Components\Repeater::make('stages')
                            ->label('Daftar Tahapan Pendaftaran (Stages)')
                            ->schema([
                                Forms\Components\TextInput::make('number')
                                    ->label('Nomor (01, 02, dst)')
                                    ->required()
                                    ->placeholder('01'),
                                Forms\Components\TextInput::make('title')
                                    ->label('Judul Stage')
                                    ->required()
                                    ->placeholder('Stage One: Application & Assessment'),
                                Forms\Components\Textarea::make('description')
                                    ->label('Penjelasan Detail Stage (Saat Diklik)')
                                    ->required()
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->addActionLabel('Tambah Informasi / Stage Baru')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('eyebrow'),
                Tables\Columns\TextColumn::make('heading')->weight('bold'),
                Tables\Columns\TextColumn::make('apply_url'),
                Tables\Columns\TextColumn::make('updated_at')->dateTime()->label('Last Updated'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListAdmissionSettings::route('/'),
            'create' => Pages\CreateAdmissionSetting::route('/create'),
            'edit' => Pages\EditAdmissionSetting::route('/{record}/edit'),
        ];
    }
}
