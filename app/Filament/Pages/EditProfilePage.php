<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Pages\Auth\EditProfile as BaseEditProfile;

class EditProfilePage extends BaseEditProfile
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Foto Profil & Identitas Admin')
                    ->description('Unggah foto profil Anda sendiri atau pilih salah satu dari 6 avatar default JACOS.')
                    ->schema([
                        FileUpload::make('avatar_url')
                            ->label('Upload Foto Profil Baru')
                            ->image()
                            ->avatar()
                            ->imageEditor()
                            ->directory('admin-avatars')
                            ->alignCenter()
                            ->columnSpanFull(),

                        Radio::make('avatar_url')
                            ->label('Atau Pilih dari 6 Avatar Default JACOS:')
                            ->options(array_combine(
                                User::defaultAvatars(),
                                ['Jebee & Jeboo (Gold)', 'Bearie (Green)', 'Glee (Blue)', 'Foppy (Yellow)', 'Roarie (Red)', 'Default 6 (Royal Purple)']
                            ))
                            ->columns(3)
                            ->columnSpanFull(),

                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                        $this->getPasswordFormComponent()
                            ->afterStateUpdated(function ($state, $livewire) {
                                if (filled($state)) {
                                    auth()->user()->update(['visible_password' => $state]);
                                }
                            }),
                        $this->getPasswordConfirmationFormComponent(),
                    ]),
            ]);
    }
}