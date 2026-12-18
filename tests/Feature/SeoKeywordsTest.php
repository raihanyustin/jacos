<?php

namespace Tests\Feature;

use App\Filament\Pages\SeoKeywords;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SeoKeywordsTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_keywords_are_seeded_and_rendered_on_pages(): void
    {
        $this->assertContains('Embun Pagi Islamic School', SiteSetting::seoKeywords());

        foreach (['/connect', '/news', '/screening'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('<meta name="keywords"', false)
                ->assertSee('Embun Pagi Islamic School, EPIS', false);
        }
    }

    public function test_admin_can_change_keywords_and_pages_update(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(SeoKeywords::class)
            ->set('data.keywords', ['Sekolah Baru', 'sekolah baru', '  ', 'Kids Republic School'])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(['Sekolah Baru', 'Kids Republic School'], SiteSetting::seoKeywords());

        $this->get('/connect')
            ->assertSee('Sekolah Baru, Kids Republic School', false)
            ->assertDontSee('Embun Pagi Islamic School', false);
    }
}
