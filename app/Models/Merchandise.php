<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Merchandise extends Model
{
    protected $fillable = [
        'name',
        'category',
        'price',
        'description',
        'image',
        'ecommerce_url',
        'badge',
        'is_active',
    ];

    protected $casts = [
        'price'     => 'integer',
        'image'     => 'array', // Mendukung upload lebih dari 1 foto
        'is_active' => 'boolean',
    ];

    // Mengambil seluruh daftar URL foto produk untuk Slideshow
    public function getImagesListAttribute(): array
    {
        $raw = $this->image;

        if (empty($raw)) {
            return [asset('Asset/LOGO-JACOS.png')];
        }

        // Jika data lama masih berupa string tunggal
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : [$raw];
        }

        return array_values(array_map(function ($path) {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
                return $path;
            }
            if (str_starts_with($path, 'Asset/')) {
                return asset($path);
            }
            return asset('storage/' . $path);
        }, array_filter((array) $raw)));
    }

    // Mengambil foto pertama sebagai thumbnail utama
    public function getImageUrlAttribute(): string
    {
        $list = $this->images_list;
        return $list[0] ?? asset('Asset/LOGO-JACOS.png');
    }
}