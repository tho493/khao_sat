<?php

namespace Tests\Feature;

use Illuminate\Contracts\Encryption\Encrypter;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LoginCsrfTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Prevent CheckSurveyStatus from invoking DB-backed console command in :memory: sqlite tests
        Cache::put('survey_status_last_run', now()->timestamp);
    }

    public function test_login_page_sets_no_store_cache_headers(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);
        $this->assertStringContainsString('must-revalidate', $cacheControl);
        $this->assertSame('no-cache', $response->headers->get('Pragma'));
        $response->assertSee('name="_token"', false);
        $response->assertSee('/refresh-csrf-token', false);
    }

    public function test_refresh_csrf_token_endpoint_returns_valid_token_without_caching(): void
    {
        $response = $this->getJson('/refresh-csrf-token');

        $response->assertStatus(200)
            ->assertJsonStructure(['csrf_token']);

        $token = $response->json('csrf_token');
        $this->assertIsString($token);
        $this->assertNotEmpty($token);

        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);
    }

    public function test_login_post_rejects_stale_token_and_accepts_refreshed_csrf_token(): void
    {
        // Enforce real CSRF verification during this test
        $this->app->bind(ValidateCsrfToken::class, function ($app) {
            return new class ($app, $app->make(Encrypter::class)) extends ValidateCsrfToken {
                protected function runningUnitTests()
                {
                    return false;
                }
            };
        });

        $this->get('/login')->assertStatus(200);

        // Stale token triggers 419
        $staleResponse = $this->post('/login', [
            '_token' => 'stale-token-from-cached-html',
            'tendangnhap' => '',
            'matkhau' => '',
        ]);
        $staleResponse->assertStatus(419);

        // Refreshed token passes CSRF verification
        $refreshResponse = $this->getJson('/refresh-csrf-token');
        $refreshResponse->assertStatus(200);
        $freshToken = $refreshResponse->json('csrf_token');

        $validResponse = $this->post('/login', [
            '_token' => $freshToken,
            'tendangnhap' => '',
            'matkhau' => '',
            'g-recaptcha-response' => '1x00000000000000000000AA',
        ]);
        $validResponse->assertStatus(302);
        $validResponse->assertSessionHasErrors('tendangnhap');
    }

    public function test_service_worker_does_not_cache_html_or_login_routes(): void
    {
        $sw = file_get_contents(public_path('sw.js'));
        $this->assertIsString($sw);
        $this->assertStringContainsString("CACHE_NAME = 'sdu-survey-cache-v4'", $sw);
        $this->assertStringNotContainsString("'/',", $sw);
        $this->assertStringContainsString('if (!isStaticAsset)', $sw);
        $this->assertStringContainsString("url.pathname === '/sw.js'", $sw);
    }
}
