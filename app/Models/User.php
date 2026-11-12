<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable implements FilamentUser, HasAvatar
{
    use HasFactory, Notifiable, \App\Traits\LogsAdminActivity;

    // Daftar konstanta 5 Role (menggunakan format snake_case sesuai 'super_admin' yang sudah ada)
    public const ROLE_SUPER_ADMIN       = 'super_admin';
    public const ROLE_ADMIN             = 'admin';
    public const ROLE_ADMISSION_OFFICER = 'admission_officer';
    public const ROLE_HRD               = 'hrd';
    public const ROLE_TEACHER           = 'teacher';

    /**
     * Daftar opsi Role untuk digunakan pada Select di UserResource Filament
     */
    public static function roleOptions(): array
    {
        return [
            self::ROLE_SUPER_ADMIN       => 'Super Admin',
            self::ROLE_ADMIN             => 'Admin',
            self::ROLE_ADMISSION_OFFICER => 'Admission Officer',
            self::ROLE_HRD               => 'HRD',
            self::ROLE_TEACHER           => 'Teacher',
        ];
    }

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
            'visible_password'  => 'encrypted',
        ];
    }

    /**
     * Membaca otomatis semua file gambar dari folder public/Asset/Default_Profile_Picture/
     */
    public static function defaultAvatars(): array
    {
        $directories = [
            'Asset/Default_Profile_Picture',
            'Asset/Default_Profile_Pictures',
            'asset/Default_Profile_Picture',
        ];

        foreach ($directories as $dir) {
            $fullPath = public_path($dir);
            if (File::isDirectory($fullPath)) {
                $files = collect(File::files($fullPath))
                    ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['png', 'jpg', 'jpeg', 'webp', 'svg', 'avif']))
                    ->values()
                    ->map(fn ($file) => $dir . '/' . $file->getFilename())
                    ->all();

                if (!empty($files)) {
                    return $files;
                }
            }
        }

        return ['Asset/LOGO-JACOS.png'];
    }

    public function getFilamentAvatarUrl(): ?string
    {
        $path = $this->avatar_url;

        // 1. Jika kosong atau masih memakai link ui-avatars lama, ganti otomatis ke salah satu dari 6 gambar Default_Profile_Picture
        if (empty($path) || str_starts_with($path, 'http')) {
            $avatars = static::defaultAvatars();
            $path = $avatars[($this->id ?? 0) % count($avatars)];

            if ($this->exists && $this->avatar_url !== $path) {
                $this->updateQuietly(['avatar_url' => $path]);
            }
        }

        // 2. Jika gambar berasal dari folder public/Asset/...
        if (str_starts_with($path, 'Asset/') || str_starts_with($path, 'asset/')) {
            // Jika file path lama tidak ditemukan di disk, arahkan ke file yang benar-benar ada di folder Default_Profile_Picture
            if (!File::exists(public_path($path))) {
                $avatars = static::defaultAvatars();
                $path = $avatars[($this->id ?? 0) % count($avatars)];
                if ($this->exists) {
                    $this->updateQuietly(['avatar_url' => $path]);
                }
            }

            // Encode setiap bagian path agar aman jika nama file gambar memiliki spasi
            $encodedPath = implode('/', array_map('rawurlencode', explode('/', $path)));
            return asset($encodedPath);
        }

        // 3. Jika merupakan foto kustom yang di-upload ke storage/app/public/admin-avatars
        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        // Fallback terakhir jika file di storage terhapus
        $avatars = static::defaultAvatars();
        $fallback = $avatars[($this->id ?? 0) % count($avatars)];
        $encodedFallback = implode('/', array_map('rawurlencode', explode('/', $fallback)));

        return asset($encodedFallback);
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (static::count() === 0) {
                $user->role = 'super_admin';
            }

            // Jika saat membuat admin baru tidak upload foto, pilihkan 1 dari 6 gambar di folder Default_Profile_Picture
            if (empty($user->avatar_url)) {
                $avatars = static::defaultAvatars();
                $user->avatar_url = $avatars[array_rand($avatars)];
            }
        });
    }

    /**
     * Normalisasi string role agar aman terhadap perbedaan huruf besar/kecil maupun spasi/underscore
     */
    public function normalizedRole(): string
    {
        return strtolower(str_replace(' ', '_', trim((string) $this->role)));
    }

    public function hasRole(array|string $roles): bool
    {
        $current = $this->normalizedRole();
        $targets = array_map(
            fn ($r) => strtolower(str_replace(' ', '_', trim((string) $r))),
            (array) $roles
        );

        return in_array($current, $targets, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(['super_admin']);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(['admin']);
    }

    public function isAdmissionOfficer(): bool
    {
        return $this->hasRole(['admission_officer']);
    }

    public function isHrd(): bool
    {
        return $this->hasRole(['hrd']);
    }

    public function isTeacher(): bool
    {
        return $this->hasRole(['teacher']);
    }

    /**
     * Hak akses khusus untuk menu grup "JACOS Activity" (Open House & Screening Siswa)
     */
    public function canAccessJacosActivity(): bool
    {
        return $this->hasRole(['super_admin', 'admin', 'admission_officer']);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }
}