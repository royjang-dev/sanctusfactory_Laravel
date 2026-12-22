<?php

namespace Tests\Feature;

use App\Models\Board;
use App\Models\Person;
use App\Models\Post;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_every_resource(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'password', 'role' => 'admin']);
        $pub = Publication::create(['type' => 'international_conference', 'section' => 'general', 'title' => 'Test paper', 'sort_order' => 1]);
        $pub->tags()->create(['position' => 1, 'label' => 'Audio']);
        $board = Board::create(['slug' => 'papers', 'name' => 'Papers']);
        Post::create(['board_id' => $board->id, 'title' => 'Hello']);
        Person::create(['status' => 'member', 'name' => 'Test Person', 'photo' => '/img/q1.png']);

        foreach (['publications', 'publication-filters', 'research-areas', 'research-topics', 'research-articles', 'pages',
            'content-blocks', 'boards', 'posts', 'popups', 'banners', 'users', 'settings', 'people'] as $slug) {
            $this->actingAs($admin)->get("/admin/$slug")->assertOk();
        }
    }

    public function test_members_cannot_open_admin(): void
    {
        $member = User::create(['name' => 'Member', 'email' => 'm@example.test', 'password' => 'password', 'role' => 'member']);

        $this->actingAs($member)->get('/admin')->assertForbidden();
    }
}
