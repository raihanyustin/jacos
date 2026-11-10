<?php

namespace App\Models;

use App\Traits\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;

class News extends Model
{
    use LogsAdminActivity;
    use HasSEO;

    protected $guarded = [];

    protected $casts = [
        'is_featured'  => 'boolean',
        'published_at' => 'datetime',
    ];

    public function getDynamicSEOData(): SEOData
    {
        return new SEOData(
            title: $this->title,
            description: $this->excerpt ?? \Illuminate\Support\Str::limit(strip_tags((string) ($this->body ?? $this->content ?? '')), 160),
            image: $this->image,
        );
    }

    /**
     * Mengecek apakah artikel memiliki link redirect eksternal/artikel lain
     */
    public function getHasRedirectAttribute(): bool
    {
        return !empty($this->external_url);
    }

    /**
     * Mengambil URL tujuan jika artikel memiliki link redirect
     */
    public function getTargetUrlAttribute(): ?string
    {
        return !empty($this->external_url) ? $this->external_url : null;
    }

    protected static function booted(): void
    {
        static::creating(function (News $news) {
            if (empty($news->publisher) && auth()->check()) {
                $news->publisher = auth()->user()->name;
            }
            if (empty($news->published_at)) {
                $news->published_at = now();
            }
        });

        static::saving(function (News $news) {
            // Sinkronkan otomatis kolom content dan body agar tidak error di database maupun frontend
            if (!empty($news->content) && empty($news->body)) {
                $news->body = $news->content;
            } elseif (!empty($news->body) && empty($news->content)) {
                $news->content = $news->body;
            }

            // Jika artikel hanya berisi link redirect dan isi berita dikosongkan, beri nilai default agar tidak terkena error NOT NULL di MySQL
            if (!empty($news->external_url) && empty($news->body) && empty($news->content)) {
                $news->body = $news->excerpt ?? '-';
                $news->content = $news->excerpt ?? '-';
            }

            // Jika berita ini di-set Featured, matikan Featured pada semua berita lainnya
            if ($news->is_featured) {
                static::query()
                    ->where('id', '!=', $news->id ?? 0)
                    ->where('is_featured', true)
                    ->update(['is_featured' => false]);
            }
        });
    }
}