<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use App\Traits\HasJacosCreatePageBehavior;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    use HasJacosCreatePageBehavior;

    protected static string $resource = UserResource::class;

    /**
     * Saat Super Admin klik tombol Create, otomatis pilihkan 1 dari 6 foto profil default secara acak
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $avatars = User::defaultAvatars();

        if (!empty($avatars)) {
            $data['avatar_url'] = $avatars[array_rand($avatars)];
        }

        return $data;
    }
}