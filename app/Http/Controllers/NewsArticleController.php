<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Response;

class NewsArticleController extends Controller
{
    /**
     * Halaman artikel mandiri: /news/{slug}
     * Route model binding memakai kolom slug (lihat routes/news-routes.php).
     */
    public function show(News $news)
    {
        // Artikel yang hanya berfungsi sebagai pengalih ke link lain tidak punya halaman sendiri.
        if ($news->has_redirect) {
            return redirect()->away($news->target_url);
        }

        // Artikel terkait (internal linking): kategori yang sama dulu, lalu dilengkapi artikel terbaru lainnya.
        $related = News::query()
            ->where('id', '!=', $news->id)
            ->whereNotNull('slug')
            ->when($news->category, fn ($q) => $q->where('category', $news->category))
            ->latest('published_at')
            ->limit(3)
            ->get();

        if ($related->count() < 3) {
            $more = News::query()
                ->where('id', '!=', $news->id)
                ->whereNotNull('slug')
                ->whereNotIn('id', $related->pluck('id'))
                ->latest('published_at')
                ->limit(3 - $related->count())
                ->get();

            $related = $related->concat($more);
        }

        // Dipakai footer ("Recent Articles").
        $latestNews = News::query()->whereNotNull('slug')->latest('published_at')->limit(4)->get();

        return view('news-show', compact('news', 'related', 'latestNews'));
    }

    /**
     * Sitemap khusus artikel: /sitemap-articles.xml
     * Daftarkan di robots.txt dan di Google Search Console.
     */
    public function sitemap(): Response
    {
        $articles = News::query()
            ->whereNotNull('slug')
            ->where(fn ($q) => $q->whereNull('external_url')->orWhere('external_url', ''))
            ->orderByDesc('published_at')
            ->get(['slug', 'published_at', 'updated_at', 'created_at']);

        $esc = fn (string $s) => htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        $latest = $articles->max('updated_at');

        foreach (['/news', '/news/all'] as $path) {
            $xml .= '  <url><loc>' . $esc(url($path)) . '</loc>'
                . ($latest ? '<lastmod>' . $latest->toAtomString() . '</lastmod>' : '')
                . '</url>' . "\n";
        }

        foreach ($articles as $a) {
            $last = $a->updated_at ?? $a->published_at ?? $a->created_at;
            $xml .= '  <url><loc>' . $esc(url('/news/' . $a->slug)) . '</loc>'
                . ($last ? '<lastmod>' . $last->toAtomString() . '</lastmod>' : '')
                . '</url>' . "\n";
        }

        $xml .= '</urlset>' . "\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
