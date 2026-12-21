<?php

namespace Tests\Feature;

use App\Models\Board;
use App\Models\Person;
use App\Models\Post;
use App\Support\PeopleHtmlParser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModernThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_modern_pages_render(): void
    {
        $this->withoutVite();
        $board = Board::create(['slug' => 'media', 'name' => 'Media', 'skin' => 'uaim_media']);
        $post = Post::create(['board_id' => $board->id, 'title' => 'Hello news', 'content' => '<p>Body</p>', 'published_at' => now()]);
        Person::create(['status' => 'member', 'group' => 'Ph.D Course', 'name' => 'Test Student', 'email' => 's@example.test']);

        $this->get('/u-aim?theme=modern')->assertOk()->assertSee('U-AIM')->assertSee('Hello news');
        foreach (['/family', '/research', '/publications/international', '/publications/top-tier', '/board/media', "/board/media/{$post->id}", '/lectures', '/search?keyword=hello', '/login'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/family/members')->assertOk()->assertSee('Test Student');

        // Switching back shows the classic look again.
        $this->get('/family/members?theme=classic')->assertOk()->assertDontSee('container-x');
    }

    public function test_people_parser_reads_old_member_html(): void
    {
        $html = '<h3>Ph.D Course</h3><ul><li><div class="item"><p class="img box"><a href="https://x.github.io/"><img src="/img/q1.png"></a></p>'
            .'<div class="box"><p class="name">Ji Woo Hong (Lab Leader)</p><p class="item_tit">■ Email Address</p><span>j@kaist.ac.kr</span>'
            .'<p class="item_tit">■ Research Interest</p><span>3D Generation</span></div></div></li></ul>'
            .'<h3>Undergraduate Interns</h3><p class="name">Dukho Wee</p><p class="item_tit">Dec 2024 - Present</p><p class="item_tit">○ Email Address: d@kaist.ac.kr</p>';

        $people = PeopleHtmlParser::parse($html);

        $this->assertSame('Ji Woo Hong', $people[0]['name']);
        $this->assertSame('Lab Leader', $people[0]['note']);
        $this->assertSame('j@kaist.ac.kr', $people[0]['email']);
        $this->assertSame('3D Generation', $people[0]['research_interest']);
        $this->assertSame('https://x.github.io/', $people[0]['homepage']);
        $this->assertSame(['Undergraduate Interns', 'Dukho Wee', 'Dec 2024 - Present', 'd@kaist.ac.kr'],
            [$people[1]['group'], $people[1]['name'], $people[1]['note'], $people[1]['email']]);
    }
}
