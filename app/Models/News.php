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

    public function getDynamicSEOData(): SEOData
    {
        return new SEOData(
            title: $this->title,
            description: $this->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($this->body), 160),
            image: $this->image,
        );
    }


    protected $guarded = [];

    protected $casts = [
        'is_featured'  => 'boolean',
        'published_at' => 'datetime',
    ];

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