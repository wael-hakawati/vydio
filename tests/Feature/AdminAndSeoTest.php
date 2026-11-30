<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Provider;
use App\Models\User;
use App\Services\SettingsService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAndSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_seo_endpoints_and_multilingual_pages_work_with_security_headers(): void
    {
        $homeEn = $this->get('/');
        $homeEn->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false)
            ->assertSee('hreflang="ar"', false)
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $homeAr = $this->get('/ar');
        $homeAr->assertOk()
            ->assertSee('lang="ar"', false)
            ->assertSee('dir="rtl"', false);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap:');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<urlset', false)
            ->assertSee('hreflang="ar"', false)
            ->assertSee('/privacy-policy', false);
    }

    public function test_advertising_is_disabled_by_default(): void
    {
        $bootstrap = $this->getJson('/api/bootstrap');
        $bootstrap->assertOk()
            ->assertJsonPath('settings.ads.enabled', false);
    }

    public function test_admin_rbac_and_youtube_compliance_safeguard(): void
    {
        $this->getJson('/api/admin/overview')->assertStatus(401);

        $viewer = User::factory()->create(['role' => User::ROLE_VIEWER, 'is_active' => true]);
        $this->actingAs($viewer)->getJson('/api/admin/overview')->assertStatus(403);

        $editor = User::factory()->create(['role' => User::ROLE_EDITOR, 'is_active' => true]);
        $this->actingAs($editor)->getJson('/api/admin/overview')->assertOk();
        $this->actingAs($editor)->getJson('/api/admin/settings')->assertStatus(403);

        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $this->actingAs($admin)->getJson('/api/admin/settings')->assertOk();

        // Admin cannot enable YouTube downloads without authorized server endpoint
        $youtube = Provider::query()->where('slug', 'youtube')->firstOrFail();
        $this->actingAs($admin)->putJson("/api/admin/providers/{$youtube->id}", [
            'is_enabled' => true,
            'downloads_enabled' => true,
        ])->assertStatus(422)
            ->assertJsonPath('error_code', 'COMPLIANCE_RESTRICTION');

        // DMCA page never allows ads even if requested
        $dmcaPage = Page::query()->where('slug', 'dmca')->firstOrFail();
        $this->actingAs($admin)->putJson("/api/admin/pages/{$dmcaPage->id}", [
            'is_published' => true,
            'allow_ads' => true,
            'title_en' => $dmcaPage->title_en,
            'title_ar' => $dmcaPage->title_ar,
            'content_en' => $dmcaPage->content_en,
            'content_ar' => $dmcaPage->content_ar,
        ])->assertOk()
            ->assertJsonPath('page.allow_ads', false);
    }

    public function test_maintenance_mode_blocks_public_but_allows_admin(): void
    {
        app(SettingsService::class)->setMany(['maintenance_mode' => true], 'maintenance');

        $this->get('/')->assertStatus(503);
        $this->get('/admin')->assertOk();
    }
}
