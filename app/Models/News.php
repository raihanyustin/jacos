<?php

namespace App\Models;

use App\Traits\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;

class News extends Model
{
    use LogsAdminActivity;
    use HasSEO;

    /** Slug yang tidak boleh dipakai karena bentrok dengan route lain (/news/all). */
    public const RESERVED_SLUGS = ['all', 'create'];

    protected $guarded = [];

    protected $fillable = [
    'title',
    'slug',
    'category',
    'publisher',
    'badge',
    'published_at',
    'location',
    'is_featured',
    'image',
    'image_alt',
    'image_caption',
    'excerpt',
    'content',
    'body',
    'external_url',
    'reading_time',

    // SEO
    'tags',
    'meta_title',
    'meta_description',
    'focus_keyword',
    'secondary_keywords',
    'og_title',
    'og_description',
    'twitter_title',
    'twitter_description',
    'faqs',
];

    protected $casts = [
        'is_featured'        => 'boolean',
        'published_at'       => 'datetime',
        'tags' => 'array',
        'faqs' => 'array',
        'secondary_keywords' => 'array',
        'reading_time'       => 'integer',
    ];

    public function getDynamicSEOData(): SEOData
    {
        return new SEOData(
            title: $this->meta_title ?: $this->title,
            description: $this->seo_description,
            image: $this->image,
        );
    }

    /* ------------------------------------------------------------------
     |  Redirect (sudah ada sebelumnya)
     | ------------------------------------------------------------------ */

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

    /* ------------------------------------------------------------------
     |  URL & konten
     | ------------------------------------------------------------------ */

    /** URL kanonis halaman artikel, contoh: https://jacos.sch.id/news/judul-artikel */
    public function getPageUrlAttribute(): string
    {
        return filled($this->slug) ? url('/news/' . $this->slug) : url('/news');
    }

    /** Tujuan link di kartu/daftar: link redirect jika ada, kalau tidak halaman artikel sendiri. */
    public function getLinkUrlAttribute(): string
    {
        return $this->has_redirect ? $this->external_url : $this->page_url;
    }

    /** URL gambar utama (absolut) atau null jika tidak ada gambar. */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        return (str_starts_with($this->image, 'http') || str_starts_with($this->image, 'Asset/'))
            ? asset($this->image)
            : asset('storage/' . $this->image);
    }

    public function getImageAltTextAttribute(): string
    {
        return filled($this->image_alt) ? $this->image_alt : (string) $this->title;
    }

    public function getTagsListAttribute(): array
    {
        $tags = $this->tags;
        if (is_string($tags)) {
            $tags = explode(',', $tags);
        }

        return collect(is_array($tags) ? $tags : [])
            ->map(fn ($t) => trim((string) $t))
            ->filter()
            ->values()
            ->all();
    }

    public function getFaqsListAttribute(): array
    {
        return collect(is_array($this->faqs) ? $this->faqs : [])
            ->filter(fn ($f) => !empty($f['question']) && !empty($f['answer']))
            ->values()
            ->all();
    }

    /**
     * Isi artikel yang aman untuk SEO:
     * - <h1> dari editor diturunkan jadi <h2> (halaman hanya boleh punya satu H1: judul artikel)
     * - gambar di dalam isi dimuat lazy
     */
    public function getBodyHtmlAttribute(): string
    {
        $html = (string) ($this->body ?? $this->content ?? '');
        $html = preg_replace('/<(\/?)h1(\s|>)/i', '<$1h2$2', $html);
        $html = preg_replace('/<img(?![^>]*\sloading=)/i', '<img loading="lazy" decoding="async"', $html);

        return $html;
    }

    /* ------------------------------------------------------------------
     |  Waktu baca
     | ------------------------------------------------------------------ */

    /** Menit baca: nilai manual jika diisi, kalau kosong dihitung dari isi (±200 kata/menit). */
    public function getReadingTimeMinutesAttribute(): int
    {
        if (!empty($this->reading_time)) {
            return (int) $this->reading_time;
        }

        $text = trim(strip_tags(html_entity_decode((string) ($this->body ?? $this->content ?? ''))));
        $words = $text === '' ? 0 : count(preg_split('/\s+/u', $text));

        return max(1, (int) ceil($words / 200));
    }

    public function getReadingTimeLabelAttribute(): string
    {
        return $this->reading_time_minutes . ' menit baca';
    }

    /* ------------------------------------------------------------------
     |  Meta SEO (dengan fallback otomatis)
     | ------------------------------------------------------------------ */

    public function getSeoTitleAttribute(): string
    {
        return filled($this->meta_title) ? $this->meta_title : ($this->title . ' — JACOS');
    }

    public function getSeoDescriptionAttribute(): string
    {
        if (filled($this->meta_description)) {
            return $this->meta_description;
        }

        return Str::limit(trim(strip_tags((string) ($this->excerpt ?: ($this->body ?? $this->content ?? '')))), 155);
    }

    public function getSocialTitleAttribute(): string
    {
        return filled($this->og_title) ? $this->og_title : $this->seo_title;
    }

    public function getSocialDescriptionAttribute(): string
    {
        return filled($this->og_description) ? $this->og_description : $this->seo_description;
    }

    public function getTwitterCardTitleAttribute(): string
    {
        return filled($this->twitter_title) ? $this->twitter_title : $this->social_title;
    }

    public function getTwitterCardDescriptionAttribute(): string
    {
        return filled($this->twitter_description) ? $this->twitter_description : $this->social_description;
    }

    /** Focus keyword + secondary keywords + tag, tanpa duplikat. */
    public function getKeywordsListAttribute(): array
    {
        return collect([$this->focus_keyword])
            ->merge(is_array($this->secondary_keywords) ? $this->secondary_keywords : [])
            ->merge($this->tags_list)
            ->map(fn ($k) => trim((string) $k))
            ->filter()
            ->unique(fn ($k) => mb_strtolower($k))
            ->values()
            ->all();
    }

    /* ------------------------------------------------------------------
     |  Slug
     | ------------------------------------------------------------------ */

    public static function generateUniqueSlug(?string $source, ?int $ignoreId = null): string
    {
        $base = rtrim(Str::limit(Str::slug((string) $source), 150, ''), '-') ?: 'artikel';

        if (in_array($base, self::RESERVED_SLUGS, true)) {
            $base .= '-artikel';
        }

        $slug = $base;
        $i = 2;
        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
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
            // Slug: otomatis dari judul jika kosong; dinormalkan & dijaga unik jika diisi/diubah manual.
            // Slug TIDAK diubah otomatis saat judul diedit, supaya URL lama tidak putus.
            if (blank($news->slug)) {
                $news->slug = static::generateUniqueSlug($news->title, $news->id);
            } elseif ($news->isDirty('slug')) {
                $news->slug = static::generateUniqueSlug($news->slug, $news->id);
            }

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
