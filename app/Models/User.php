<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;


class User extends Authenticatable implements FilamentUser, HasAvatar
{
    use HasFactory, Notifiable;
    use HasFactory, Notifiable, \App\Traits\LogsAdminActivity;

    protected $fillable = [
        'name',
        'email',
        'role',
        'avatar_url',
        'password',
        'visible_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'visible_password'  => 'encrypted', // Disimpan terenkripsi tapi bisa dibaca oleh Super Admin
        ];
    }

    /**
     * Daftar 6 Avatar Profil Default bertema JACOS 2026
     */
    public static function defaultAvatars(): array
    {
        return [
            'https://ui-avatars.com/api/?name=Admin+01&background=0D72B5&color=FFD225&bold=true&size=256',
            'https://ui-avatars.com/api/?name=Admin+02&background=2F3181&color=FFD225&bold=true&size=256',
            'https://ui-avatars.com/api/?name=Admin+03&background=1E205E&color=FFFFFF&bold=true&size=256',
            'https://ui-avatars.com/api/?name=Admin+04&background=FFD225&color=2F3181&bold=true&size=256',
            'https://ui-avatars.com/api/?name=Admin+05&background=3D8EC5&color=FFFFFF&bold=true&size=256',
            'https://ui-avatars.com/api/?name=Admin+06&background=484A92&color=FFD225&bold=true&size=256',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            // Jika user pertama di sistem, otomatis jadikan Super Admin
            if (static::count() === 0) {
                $user->role = 'super_admin';
            }

            // Jika belum ada foto profil, berikan salah satu dari 6 profil default secara acak/bergilir
            if (empty($user->avatar_url)) {
                $avatars = static::defaultAvatars();
                $user->avatar_url = $avatars[array_rand($avatars)];
            }
        });
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        if (empty($this->avatar_url)) {
            $avatars = static::defaultAvatars();
            return $avatars[$this->id % count($avatars)];
        }

        if (str_starts_with($this->avatar_url, 'http') || str_starts_with($this->avatar_url, 'Asset/')) {
            return asset($this->avatar_url);
        }

        return Storage::url($this->avatar_url);
    }
}