<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Halaman publik yang perlu diindeks Google.
     * Halaman thank-you, screening (khusus pendaftar), dan preview tidak dimasukkan.
     */
    private const PAGES = [
        '/',
        '/celebrating-individuality',
        '/preschool-kindergarten',
        '/primary-school',
        '/admission',
        '/kindergarten-admissions',
        '/primary-admissions',
        '/open-house',
        '/career',
        '/merchandise',
        '/connect',
    ];

    /**
     * Sitemap utama: /sitemap.xml
     * Berisi daftar sub-sitemap (halaman + artikel). Daftarkan URL ini di Google Search Console.
     */
    public function index(): Response
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach (['/sitemap-pages.xml', '/sitemap-articles.xml'] as $path) {
            $xml .= '  <sitemap><loc>' . $this->esc(url($path)) . '</loc></sitemap>' . "\n";
        }

        $xml .= '</sitemapindex>' . "\n";

        return $this->xml($xml);
    }

    /**
     * Sitemap halaman statis: /sitemap-pages.xml
     */
    public function pages(): Response
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach (self::PAGES as $path) {
            $xml .= '  <url><loc>' . $this->esc(url($path)) . '</loc></url>' . "\n";
        }

        $xml .= '</urlset>' . "\n";

        return $this->xml($xml);
    }

    private function esc(string $s): string
    {
        return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function xml(string $body): Response
    {
        return response($body, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
