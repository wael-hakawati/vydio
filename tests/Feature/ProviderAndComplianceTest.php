<?php

namespace Tests\Feature;

use App\Models\Provider;
use App\Services\SettingsService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ProviderAndComplianceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['vydio.security.verify_dns_in_tests' => false]);
        $this->seed(DatabaseSeeder::class);
    }

    public function test_youtube_inspection_returns_oembed_metadata_and_keeps_downloads_disabled(): void
    {
        Http::fake([
            'https://www.youtube.com/oembed*' => Http::response([
                'title' => 'Sample Authorized Video',
                'author_name' => 'Vydio Channel',
                'thumbnail_url' => 'https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg',
            ], 200),
        ]);

        $response = $this->postJson('/api/tools/inspect', [
            'url' => 'https://youtu.be/dQw4w9WgXcQ',
            'locale' => 'en',
        ]);

        $response->assertOk()
            ->assertJsonPath('provider.slug', 'youtube')
            ->assertJsonPath('media_id', 'dQw4w9WgXcQ')
            ->assertJsonPath('capabilities.download_permitted', false)
            ->assertJsonPath('metadata.title', 'Sample Authorized Video')
            ->assertJsonPath('error_code', 'DOWNLOAD_NOT_PERMITTED');

        $this->assertDatabaseHas('video_requests', [
            'provider_slug' => 'youtube',
            'status' => 'unsupported',
        ]);
    }

    public function test_youtube_download_endpoint_is_strictly_blocked_by_default(): void
    {
        $response = $this->postJson('/api/tools/download', [
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'format_id' => 'authorized-mp4-hd',
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error_code', 'DOWNLOAD_NOT_PERMITTED');
    }

    public function test_instagram_and_facebook_require_authorization(): void
    {
        $ig = $this->postJson('/api/tools/inspect', [
            'url' => 'https://www.instagram.com/reel/CxYz1234567/',
        ]);
        $ig->assertOk()
            ->assertJsonPath('provider.slug', 'instagram')
            ->assertJsonPath('capabilities.download_permitted', false)
            ->assertJsonPath('error_code', 'AUTHORIZATION_REQUIRED');

        $fb = $this->postJson('/api/tools/inspect', [
            'url' => 'https://www.facebook.com/watch/?v=123456789012345',
        ]);
        $fb->assertOk()
            ->assertJsonPath('provider.slug', 'facebook')
            ->assertJsonPath('capabilities.download_permitted', false)
            ->assertJsonPath('error_code', 'AUTHORIZATION_REQUIRED');
    }

    public function test_ssrf_attempt_is_blocked_and_logged(): void
    {
        $response = $this->postJson('/api/tools/inspect', [
            'url' => 'http://127.0.0.1/admin',
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('status', 'blocked')
            ->assertJsonPath('error_code', 'IP_LITERAL_BLOCKED');

        $this->assertDatabaseHas('video_requests', [
            'status' => 'blocked',
            'error_code' => 'IP_LITERAL_BLOCKED',
        ]);
    }

    public function test_disabled_provider_rejects_requests(): void
    {
        Provider::query()->where('slug', 'instagram')->update(['is_enabled' => false]);

        $response = $this->postJson('/api/tools/inspect', [
            'url' => 'https://www.instagram.com/reel/CxYz1234567/',
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('error_code', 'PROVIDER_DISABLED');
    }

    public function test_dmca_and_contact_forms_store_submissions(): void
    {
        $dmca = $this->postJson('/api/dmca/complaints', [
            'claimant_name' => 'Jane Rights',
            'claimant_email' => 'legal@example.com',
            'organization' => 'Example Studio',
            'target_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'copyrighted_work_description' => 'Original audiovisual production registered under copyright #12345.',
            'good_faith_statement' => true,
            'accuracy_statement' => true,
            'signature' => 'Jane Rights',
        ]);

        $dmca->assertCreated()
            ->assertJsonPath('success', true);

        $this->assertDatabaseCount('copyright_complaints', 1);

        $contact = $this->postJson('/api/contact', [
            'name' => 'Alex',
            'email' => 'alex@example.com',
            'subject' => 'Integration Inquiry',
            'message' => 'Hello, we would like to discuss official API integration.',
        ]);

        $contact->assertCreated()->assertJsonPath('success', true);
        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_rate_limiting_enforces_configured_threshold(): void
    {
        app(SettingsService::class)->setMany(['rate_limit_inspect_per_minute' => 2], 'rate_limit');

        $this->postJson('/api/tools/inspect', ['url' => 'https://www.instagram.com/reel/CxYz1234567/'])->assertOk();
        $this->postJson('/api/tools/inspect', ['url' => 'https://www.instagram.com/reel/CxYz1234567/'])->assertOk();
        $this->postJson('/api/tools/inspect', ['url' => 'https://www.instagram.com/reel/CxYz1234567/'])
            ->assertStatus(429)
            ->assertJsonPath('error_code', 'RATE_LIMITED');
    }
}
