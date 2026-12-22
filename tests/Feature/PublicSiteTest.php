<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_main_pages_render_on_an_empty_database(): void
    {
        foreach (['/', '/u-aim', '/family', '/research', '/publications/international', '/lectures', '/search', '/login'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_old_urls_redirect_permanently(): void
    {
        $this->get('/family_02.php')->assertRedirect('/family/members')->assertStatus(301);
        $this->get('/bbs/login.php')->assertRedirect('/login');
        $this->get('/nope_page.php')->assertNotFound();
    }

    public function test_member_can_log_in_with_username_or_email(): void
    {
        User::create(['username' => 'roy', 'name' => 'Roy', 'email' => 'roy@example.test', 'password' => 'secret-pass', 'role' => 'member']);

        $this->post('/login', ['login' => 'roy', 'password' => 'secret-pass'])->assertRedirect();
        $this->assertAuthenticated();
        $this->post('/logout');
        $this->post('/login', ['login' => 'roy@example.test', 'password' => 'secret-pass'])->assertRedirect();
        $this->assertAuthenticated();
    }

    public function test_links_use_https_behind_the_local_tunnel(): void
    {
        $this->withoutVite();
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->get('/login', ['X-Forwarded-Proto' => 'https'])->assertOk()->assertSee('https://localhost', false);
    }

    public function test_other_clients_cannot_spoof_https(): void
    {
        $this->withoutVite();
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
            ->get('/login', ['X-Forwarded-Proto' => 'https'])->assertOk()->assertDontSee('https://localhost', false);
    }

    public function test_classic_layout_icons_exist(): void
    {
        preg_match_all('#(?:href|src)="(/img/[^"]+)"#', $this->get('/login?theme=classic')->assertOk()->getContent(), $m);
        $this->assertNotEmpty($m[1]);
        foreach (array_diff($m[1], ['/img/url_logo.png']) as $path) {
            $this->assertFileExists(public_path($path));
        }
    }
}
