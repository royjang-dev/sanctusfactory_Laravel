<?php

namespace Tests\Feature;

use App\Models\Board;
use App\Models\Person;
use App\Models\Post;
use App\Support\PeopleHtmlParser;
use App\Support\SoftwareHtmlParser;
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

    public function test_video_posts_embed_youtube_player(): void
    {
        $this->withoutVite();
        $board = Board::create(['slug' => 'demovideo', 'name' => 'Demo Videos', 'skin' => 'uaim_youtube']);
        $post = Post::create(['board_id' => $board->id, 'title' => 'Lab introduction', 'content' => 'xC29i86mZHI', 'published_at' => now()]);

        $this->get('/board/demovideo?theme=modern')->assertOk()->assertSee('data-video="xC29i86mZHI"', false);
        $this->get("/board/demovideo/{$post->id}?theme=modern")->assertOk()->assertSee('youtube-nocookie.com/embed/xC29i86mZHI', false);
        $this->get("/board/demovideo/{$post->id}?theme=classic")->assertOk()->assertSee('youtube-nocookie.com/embed/xC29i86mZHI', false);

        // An 11-letter word on a normal board is not a video id.
        $news = Board::create(['slug' => 'media', 'name' => 'Media', 'skin' => 'uaim_media']);
        $this->assertNull(Post::create(['board_id' => $news->id, 'title' => 'x', 'content' => 'Hello_world'])->youtubeId());
    }

    public function test_software_parser_reads_old_page(): void
    {
        $html = '<div class="fl_right"><div class="text_wrap"><div class="box img"><img src="http://sanctusfactory.com/data/editor/a.png"></div>'
            .'<div class="box txt"><h4 class="mb10">SQuiDNet</h4><p>Sunjae Yoon, Chang D. Yoo</p><p class="mb20">ECCV 2022</p>'
            .'<a href="https://arxiv.org/pdf/2210.08714.pdf"><img src="/img/pdf_icon.png" alt="pdf_down"></a>'
            .'<a href="https://github.com/x/y"><img src="/img/git.png" alt="git_down"></a></div></div>'
            .'<div class="text_wrap"><div class="box img"><img src="/img/list_img09.png"></div><div class="box txt"><h4>Old</h4><p>A</p><p>B</p><img src="/img/pdf_icon.png"></div></div></div>';

        $items = SoftwareHtmlParser::parse($html);
        $this->assertCount(2, $items);
        $this->assertSame('/data/editor/a.png', $items[0]['image']);
        $this->assertSame(['Paper', 'Code'], array_column($items[0]['links'], 'label'));
        $this->assertSame('ECCV 2022', $items[0]['venue']);
        $this->assertSame([], $items[1]['links']);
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
