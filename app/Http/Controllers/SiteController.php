<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\ContentBlock;
use App\Models\Page;
use App\Models\Person;
use App\Models\Post;
use App\Models\Publication;
use App\Models\ResearchArea;
use App\Models\ResearchTopic;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    /** Family pages that are plain HTML pages: url slug => [page slug, sub title]. */
    private const FAMILY_PAGES = [
        'research-associate-professor' => ['research_ap', 'Research Associate Professor'],
        'members' => ['members', 'Members'],
        'visiting-students' => ['visiting_students', 'Visiting Students'],
        'alumni' => ['alumi', 'Alumni'],
    ];

    private const RESEARCH_PAGES = [
        'related-links' => ['related_links', 'Related Links'],
        'software' => ['software', 'Software'],
    ];

    public function entrance(Request $request)
    {
        $mobile = (bool) preg_match('/iPhone|iPod|Android|Blackberry|Opera Mini|Windows ce|Nokia|sony/i', (string) $request->userAgent());

        return view('site.entrance', compact('mobile'));
    }

    public function home()
    {
        $featured = fn (string $board, int $limit) => Post::with(['board', 'attachments'])
            ->whereHas('board', fn ($q) => $q->where('slug', $board))
            ->whereNull('parent_id')->where('is_featured', true)
            ->orderByDesc('legacy_id')->orderByDesc('id')->limit($limit)->get();

        return view('site.home', [
            'banners' => Banner::where('position', 'home')->orderBy('sort_order')->get(),
            'intro' => ContentBlock::where('collection', 'home_intro')->where('is_visible', true)->first(),
            'features' => ContentBlock::where('collection', 'home_features')->where('is_visible', true)->orderBy('sort_order')->get(),
            'summary' => ContentBlock::where('collection', 'home_summary')->where('is_visible', true)->first(),
            'centers' => ContentBlock::where('collection', 'research_centers')->where('is_visible', true)->orderBy('sort_order')->get(),
            'news' => $featured('media', 2),
            'papers' => $featured('papers', 6),
            // Used by the modern theme only.
            'areas' => ResearchArea::withCount('topics')->orderByDesc('sort_order')->get(),
            'latestNews' => Post::with(['board', 'attachments'])
                ->whereHas('board', fn ($q) => $q->whereIn('slug', ['media', 'papers']))
                ->whereNull('parent_id')->where('is_secret', false)
                ->orderByDesc('published_at')->orderByDesc('id')->limit(6)->get(),
            'recentPubs' => Publication::with('tags')->where('is_visible', true)->where('section', 'major_conference')
                ->orderByDesc('year')->orderByDesc('sort_order')->limit(6)->get(),
            'stats' => [
                'publications' => Publication::where('is_visible', true)->count(),
                'members' => Person::where('is_visible', true)->where('status', 'member')->count(),
                'alumni' => Person::where('is_visible', true)->where('status', 'alumni')->count(),
            ],
        ]);
    }

    public function professor()
    {
        return view('site.professor', [
            'title' => 'Family', 'subTitle' => 'Professor', 'nav' => 'family.professor',
            'html' => $this->html('professor'),
        ]);
    }

    public function bio()
    {
        $blocks = ContentBlock::where('is_visible', true)->whereIn('collection', ['biopage', 'biopage_gallery'])->orderByDesc('sort_order')->get();

        return view('site.bio', [
            'title' => 'Biosketch', 'nav' => 'family.professor',
            'intro' => $blocks->first(fn ($b) => $b->collection === 'biopage' && $b->type === 'introduce'),
            'sketches' => $blocks->filter(fn ($b) => $b->collection === 'biopage' && $b->type === 'sketch'),
            'gallery' => $blocks->where('collection', 'biopage_gallery'),
        ]);
    }

    public function familyPage(string $page)
    {
        abort_unless(isset(self::FAMILY_PAGES[$page]), 404);
        [$slug, $subTitle] = self::FAMILY_PAGES[$page];

        $status = ['research-associate-professor' => 'associate_professor', 'members' => 'member',
            'visiting-students' => 'visiting', 'alumni' => 'alumni'][$page];

        return view('site.page', [
            'title' => 'Family', 'subTitle' => $subTitle, 'nav' => "family.$page", 'html' => $this->html($slug),
            // Structured people records, used by the modern theme (the classic theme shows the HTML page).
            'people' => Person::where('status', $status)->where('is_visible', true)->orderByDesc('sort_order')->get(),
        ]);
    }

    public function research()
    {
        return view('site.research', [
            'title' => 'Research', 'subTitle' => 'Research Areas', 'nav' => 'research.areas',
            'areas' => ResearchArea::with('topics')->orderByDesc('sort_order')->get(),
        ]);
    }

    public function researchTopic(ResearchTopic $topic)
    {
        return view('site.research-topic', ['title' => $topic->title, 'nav' => 'research.areas', 'topic' => $topic->load('area')]);
    }

    public function researchPage(string $page)
    {
        abort_unless(isset(self::RESEARCH_PAGES[$page]), 404);
        [$slug, $subTitle] = self::RESEARCH_PAGES[$page];

        // These two pages carry their own "fl_right" wrapper inside the HTML, like the old site.
        $html = $this->html($slug);

        return view('site.page', [
            'title' => 'Research', 'subTitle' => $subTitle, 'nav' => "research.$page", 'html' => $html, 'wrap' => false,
            'software' => $page === 'software' ? \App\Support\SoftwareHtmlParser::parse($html) : [],
        ]);
    }

    public function lectures()
    {
        return view('site.lectures', ['title' => 'Lectures', 'nav' => 'lectures', 'html' => $this->html('lectures')]);
    }

    public function intranet()
    {
        return redirect()->away(setting('intranet')['url'] ?? route('home'));
    }

    /** Any admin-managed page by slug, shown without banner/left menu (old research_detail_NN.php). */
    public function page(string $slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        $page->increment('views');

        return view('site.bare-page', ['title' => $page->title ?: null, 'html' => $page->content]);
    }

    public function search(Request $request)
    {
        $keyword = trim((string) $request->query('keyword', $request->query('q', '')));
        $groups = [];

        if ($keyword !== '') {
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $keyword).'%';
            $labels = ['activity' => 'Family - Activity', 'demovideo' => 'Research - Demovideo', 'media' => 'Media',
                'papers' => 'Publications - papers', 'project' => 'Research - project'];

            foreach ($labels as $slug => $label) {
                $posts = Post::with('board')->whereNull('parent_id')
                    ->whereHas('board', fn ($q) => $q->where('slug', $slug))
                    ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('content', 'like', $like))
                    ->orderByDesc('published_at')->limit(50)->get();
                if ($posts->isNotEmpty()) {
                    $groups[] = ['label' => $label, 'url' => route('boards.show', $slug), 'items' => $posts->map(fn ($p) => [
                        'url' => route('boards.post', [$p->board, $p]), 'title' => $p->title, 'content' => $p->content,
                    ])];
                }
            }

            $pages = ['research_ap' => ['Family - Research Associate Professor', route('family.page', 'research-associate-professor')],
                'members' => ['Family - Members', route('family.page', 'members')],
                'visiting_students' => ['Family - Visiting Students', route('family.page', 'visiting-students')],
                'alumi' => ['Family - Alumni', route('family.page', 'alumni')],
                'professor' => ['Family - Professor', route('family.professor')],
                'lectures' => ['Lectures', route('lectures')]];
            foreach (Page::whereIn('slug', array_keys($pages))->where('content', 'like', $like)->get() as $page) {
                [$label, $url] = $pages[$page->slug];
                $groups[] = ['label' => $label, 'url' => $url, 'items' => [['url' => $url, 'title' => '', 'content' => $page->content]]];
            }
        }

        return view('site.search', ['title' => 'Search', 'keyword' => $keyword, 'groups' => $groups]);
    }

    private function html(string $slug): string
    {
        return (string) Page::where('slug', $slug)->value('content');
    }
}
