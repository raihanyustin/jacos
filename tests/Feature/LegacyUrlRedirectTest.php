<?php

namespace Tests\Feature;

use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegacyUrlRedirectTest extends TestCase
{
    use RefreshDatabase;

    private function makeNews(string $slug): News
    {
        return News::create([
            'title'   => 'Artikel ' . $slug,
            'slug'    => $slug,
            'content' => 'Isi',
            'excerpt' => 'Ringkasan',
            'category' => 'Academic',
            'image' => 'Asset/x.webp',
        ]);
    }

    public function test_old_root_slug_redirects_to_news_article(): void
    {
        $this->makeNews('tk-islam-bilingual-atau-trilingual-ini-perbedaannya-untuk-anak');

        $this->get('/tk-islam-bilingual-atau-trilingual-ini-perbedaannya-untuk-anak')
            ->assertStatus(301)
            ->assertRedirect(url('/news/tk-islam-bilingual-atau-trilingual-ini-perbedaannya-untuk-anak'));
    }

    public function test_slug_with_different_hyphens_still_matches(): void
    {
        $this->makeNews('pendaftaran-jacos-20272028-mengenal-preschool-kindergarten-dan-primary-school');

        $this->get('/pendaftaran-jacos-2027-2028mengenal-preschool-kindergarten-dan-primary-school')
            ->assertStatus(301)
            ->assertRedirect(url('/news/pendaftaran-jacos-20272028-mengenal-preschool-kindergarten-dan-primary-school'));
    }

    public function test_legacy_pages_and_retired_posts(): void
    {
        $this->get('/profile')->assertStatus(301)->assertRedirect('/');
        $this->get('/jacos-admission')->assertStatus(301)->assertRedirect('/admission');
        $this->get('/jakarta-leadership-summit-innovation-2026')->assertStatus(301)->assertRedirect(route('news'));
    }

    public function test_unknown_path_is_still_404(): void
    {
        $this->get('/halaman-yang-tidak-ada')->assertNotFound();
        $this->get('/foo/bar')->assertNotFound();
    }
}
