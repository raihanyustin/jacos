<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Pages\Auth\EditProfile as BaseEditProfile;
use Illuminate\Support\HtmlString;

class EditProfilePage extends BaseEditProfile
{
    // Setelah klik Save changes, otomatis kembali ke Dashboard Admin
    protected function getRedirectUrl(): ?string
    {
        return filament()->getUrl();
    }

    // Tambahkan tombol Back di barisan tombol bawah (sebelah Save changes)
    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction(),
            Action::make('back')
                ->label('Back to Dashboard')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(filament()->getUrl()),
        ];
    }

    public function form(Form $form): Form
    {
        
        $avatarOptions = [];

        $namaKarakter = [
            'Jebee',
            'Jeboo',
            'Bearie',
            'Glee',
            'Foppy',
            'Roarie',
        ];
        
        foreach (User::defaultAvatars() as $index => $path) {
            $encodedPath = implode('/', array_map(
                'rawurlencode',
                explode('/', $path)
            ));
        
            $imgUrl = asset($encodedPath);
            $nama = $namaKarakter[$index] ?? 'Avatar ' . ($index + 1);
        
            $avatarOptions[$path] = new HtmlString(
                "<div style='display:flex; align-items:center; gap:10px;'>
                    <img src='{$imgUrl}'
                        alt='{$nama}'
                        style='width:44px;height:44px;border-radius:9999px;object-fit:cover;border:2px solid #0D72B5;'
                    />
                    <span style='font-weight:700;color:#2F3181;'>{$nama}</span>
                </div>"
            );
        }


        $dashboardUrl = filament()->getUrl();

        return $form
            ->schema([
                // Tombol Back di bagian paling atas halaman Edit Profile
                Placeholder::make('top_back_button')
                    ->hiddenLabel()
                    ->content(new HtmlString("
                        <div style='margin-bottom: 0.25rem;'>
                            <a href='{$dashboardUrl}' style='display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border-radius: 0.65rem; background-color: #FFFFFF; color: #2F3181; font-family: Montserrat, sans-serif; font-weight: 700; font-size: 0.8rem; text-decoration: none; border: 1px solid #CBD5E1; box-shadow: 0 2px 5px rgba(0,0,0,0.04);'>
                                <span>&larr; Back to Dashboard</span>
                            </a>
                        </div>
                    "))
                    ->columnSpanFull(),

                Section::make('Foto Profil & Identitas Admin')
                    ->description('Pilih salah satu dari 6 avatar default JACOS atau unggah foto profil Anda sendiri.')
                    ->schema([
                        Radio::make('preset_avatar')
                            ->label('Pilih dari 6 Avatar Default JACOS:')
                            ->options($avatarOptions)
                            ->columns(3)
                            ->live()
                            ->afterStateHydrated(function (Radio $component) {
                                $current = auth()->user()->avatar_url;
                                if ($current && str_starts_with($current, 'Asset/')) {
                                    $component->state($current);
                                }
                            })
                            ->afterStateUpdated(function ($state, Set $set) {
                                if (filled($state)) {
                                    $set('custom_avatar', []);
                                }
                            })
                            ->columnSpanFull(),

                        FileUpload::make('custom_avatar')
                            ->label('Atau Upload Foto Profil Kustom Baru')
                            ->image()
                            ->maxSize(5120) // 5 MB; file lebih besar ditolak dengan pesan error, bukan gagal diam-diam
                            ->avatar()
                            ->imageEditor()
                            ->directory('admin-avatars')
                            ->live()
                            ->afterStateHydrated(function (FileUpload $component) {
                                $current = auth()->user()->avatar_url;
                                if ($current && !str_starts_with($current, 'Asset/') && !str_starts_with($current, 'http')) {
                                    $component->state([$current]);
                                }
                            })
                            ->afterStateUpdated(function ($state, Set $set) {
                                if (!empty($state)) {
                                    $set('preset_avatar', null);
                                }
                            })
                            ->columnSpanFull(),

                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                        $this->getPasswordFormComponent()
                            ->afterStateUpdated(function ($state) {
                                if (filled($state)) {
                                    auth()->user()->update(['visible_password' => $state]);
                                }
                            }),
                        $this->getPasswordConfirmationFormComponent(),
                    ]),
            ]);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (!empty($data['custom_avatar'])) {
            $data['avatar_url'] = is_array($data['custom_avatar'])
                ? reset($data['custom_avatar'])
                : $data['custom_avatar'];
        } elseif (!empty($data['preset_avatar'])) {
            $data['avatar_url'] = $data['preset_avatar'];
        }

        unset($data['preset_avatar'], $data['custom_avatar']);

        return $data;
    }
}