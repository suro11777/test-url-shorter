<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use App\Services\ShortUrlService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ShortUrlTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_short_url_redirects_and_logs_click(): void
    {
        $link = Link::factory()->create([
            'original_url' => 'https://example.com',
        ]);

        $response = $this->get('/'.$link->short_code);

        $response->assertRedirect('https://example.com');

        $this->assertDatabaseHas('click_logs', [
            'link_id' => $link->id,
        ]);
    }

    public function test_short_url_returns_404_for_invalid_code(): void
    {
        $response = $this->get('/nonexistent');

        $response->assertNotFound();
    }

    public function test_service_generates_unique_short_codes(): void
    {
        $service = app(ShortUrlService::class);

        $code1 = $service->generateUniqueCode();
        $code2 = $service->generateUniqueCode();

        $this->assertNotEquals($code1, $code2);
        $this->assertEquals(6, strlen($code1));
    }

    public function test_service_creates_link(): void
    {
        $service = app(ShortUrlService::class);
        $user = User::factory()->create();

        $link = $service->create('https://example.com', $user->id);

        $this->assertDatabaseHas('links', [
            'id' => $link->id,
            'original_url' => 'https://example.com',
            'user_id' => $user->id,
        ]);
        $this->assertNotNull($link->short_code);
        $this->assertEquals(6, strlen($link->short_code));
    }

    public function test_click_log_saves_ip_address(): void
    {
        $link = Link::factory()->create([
            'original_url' => 'https://example.com',
        ]);

        $this->get('/'.$link->short_code, ['REMOTE_ADDR' => '192.168.1.1']);

        $this->assertDatabaseHas('click_logs', [
            'link_id' => $link->id,
            'ip_address' => '192.168.1.1',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login');
    }

    public function test_admin_login_page_accessible(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
    }
}
