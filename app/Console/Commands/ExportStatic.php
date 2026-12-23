<?php

namespace App\Console\Commands;

use App\Models\Banner;
use App\Models\ContentBlock;
use App\Models\Page;
use App\Models\Person;
use App\Models\Popup;
use App\Models\Post;
use App\Models\Publication;
use App\Models\PublicationFilter;
use App\Models\PublicationTag;
use App\Models\ResearchArea;
use App\Models\ResearchTopic;
use App\Support\LegacyUrl;
use App\Support\SoftwareHtmlParser;
use DOMDocument;
use DOMElement;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Writes all public content as JSON for the static (GitHub Pages) site, plus media.json,
 * the list of files that site needs. Accounts, view counts, visit logs and secret posts
 * are never exported.
 */
class ExportStatic extends Command
{
    protected $signature = 'static:export {dir=storage/app/static-export : Output folder}
        {--media : Also copy the files, with photos scaled down to 2000 px (needs the gd and exif extensions)}';

    protected $description = 'Export the public content as JSON for the static site';

    /** Board slug => [JSON file, URL prefix on the static site]. */
    private const BOARDS = [
        'media' => ['news', '/news'],
        'papers' => ['paper-news', '/publications/papers'],
        'activity' => ['activity', '/family/activity'],
    ];

    /** Laravel path => static path, where they differ. */
    private const PATHS = [
        '/u-aim' => '/',
        '/board/media' => '/news',
        '/board/papers' => '/publications/papers',
        '/board/activity' => '/family/activity',
        '/board/demovideo' => '/research/demo-videos',
        '/board/project' => '/research/projects',
        '/board/project_2' => '/research/projects',
    ];

    /** @var array<string, string> source file (relative to public/) => name under /media, without extension for images */
    private array $media = [];

    /** @var list<string> */
    private array $missing = [];

    private string $dir;

    public function handle(): int
    {
        $this->dir = base_path($this->argument('dir'));
        @mkdir($this->dir.'/publications', 0755, true);

        $this->home();
        $this->people();
        $this->professor();
        $this->research();
        $this->posts();
        $this->publications();
        $this->write('legacy-redirects', $this->redirects());

        $files = [];
        foreach ($this->media as $src => $dest) {
            $files[] = ['src' => $src, 'dest' => $dest];
        }
        $this->write('media', $files);
        $this->info(count($files).' files referenced, '.count($this->missing).' of them missing here.');
        foreach ($this->missing as $m) {
            $this->line('  missing: '.$m);
        }
        if ($this->option('media')) {
            $this->copyMedia();
        }

        return self::SUCCESS;
    }

    private function home(): void
    {
        $block = fn (string $c) => ContentBlock::where('collection', $c)->where('is_visible', true)->orderBy('sort_order')->get();
        $lead = Banner::where('position', 'home')->orderBy('sort_order')->get();
        $caption = $lead->first(fn ($b) => $b->caption1) ?? $lead->first();
        $intro = $block('home_intro')->first();
        $summary = $block('home_summary')->first();

        $this->write('home', [
            'title' => $caption?->caption1,
            'tagline' => $caption?->caption3 ? ucfirst($caption->caption3) : null,
            'notice' => $caption?->caption2,
            'banners' => $lead->values()->map(fn ($b, $i) => ['image' => $this->file($b->image, 'home/banner-'.($i + 1)), 'alt' => $b->alt ?: 'U-AIM lab members'])->all(),
            'intro' => [
                'title' => implode("\n", array_filter([$intro?->subtitle1, $intro?->subtitle2, $intro?->subtitle3])),
                'text' => $intro?->content, 'link' => $this->link($intro?->link),
            ],
            'workingOn' => $block('home_features')->map(fn ($f) => [
                'title' => $f->title, 'text' => $f->content, 'image' => $this->file($f->image, 'home/'.Str::slug($f->title)), 'link' => '/research/',
            ])->all(),
            'centers' => $block('research_centers')->map(fn ($c) => [
                'title' => $c->title, 'image' => $this->file($c->image, 'home/'.Str::slug($c->title)), 'link' => $c->link,
            ])->all(),
            'publicationSummary' => [
                'title' => $summary?->title,
                'lines' => array_values(array_map(function ($l) {
                    [$label, $rest] = array_pad(explode(':', $l, 2), 2, '');

                    return ['label' => trim($label), 'text' => trim($rest)];
                }, array_filter([$summary?->subtitle1, $summary?->subtitle2, $summary?->subtitle3]))),
            ],
        ]);

        // Announcements shown in a pop-up on the home page between two dates.
        $this->write('popups', Popup::orderBy('id')->get()->filter(fn ($p) => $p->ends_at && $p->ends_at > now()->subYear())->values()->map(fn ($p) => [
            'title' => $p->title, 'from' => $p->starts_at?->toDateString(), 'until' => $p->ends_at->toDateString(), 'html' => $this->html($p->content, 'popups/'.$p->id),
        ])->all());
    }

    private function people(): void
    {
        foreach (['member' => 'members', 'associate_professor' => 'research-associate-professor', 'visiting' => 'visiting-students', 'alumni' => 'alumni'] as $status => $file) {
            $groups = Person::where('status', $status)->where('is_visible', true)->orderByDesc('sort_order')->get()->groupBy(fn ($p) => $p->group ?: '');
            $this->write($file, $groups->map(fn ($people, $group) => [
                'group' => $group,
                'people' => $people->map(fn ($p) => $this->compact([
                    'name' => $p->name, 'note' => $p->note, 'photo' => $this->file($p->photo, 'people/'.Str::slug($p->name)),
                    'email' => $p->email, 'homepage' => $p->homepage, 'researchInterest' => $p->research_interest,
                    'thesis' => $p->thesis, 'affiliation' => $p->affiliation,
                ]))->values()->all(),
            ])->values()->all());
        }
    }

    private function professor(): void
    {
        $cv = setting('professor_cv', []);
        $cvFile = $cv['file'] ?? null;
        $blocks = ContentBlock::where('is_visible', true)->whereIn('collection', ['biopage', 'biopage_gallery'])->orderByDesc('sort_order')->get();
        $intro = $blocks->first(fn ($b) => $b->collection === 'biopage' && $b->type === 'introduce');

        $this->write('professor', [
            'name' => 'Chang D. Yoo', 'nameKorean' => '유창동',
            'photo' => $this->file(setting('professor_images')['theme1'] ?? null, 'professor/chang-d-yoo'),
            'cv' => $cvFile ? $this->file(str_contains($cvFile, '/') ? $cvFile : 'professor/'.$cvFile, 'professor/cv') : ($cv['url'] ?? null),
            'html' => $this->html(Page::where('slug', 'professor')->value('content'), 'professor/page'),
            'bio' => ['photo' => $this->file($intro?->image, 'professor/bio'), 'html' => $this->html($intro?->content, 'professor/bio')],
            'sketches' => $blocks->filter(fn ($b) => $b->collection === 'biopage' && $b->type === 'sketch')->values()->map(fn ($b, $i) => [
                'title' => $b->title, 'image' => $this->file($b->image, 'professor/sketch-'.($i + 1)), 'html' => $this->html($b->content, 'professor/sketch-'.($i + 1)),
            ])->all(),
            'gallery' => $blocks->where('collection', 'biopage_gallery')->values()->map(fn ($b) => [
                'title' => $b->title, 'image' => $this->file($b->image, 'professor/'.Str::slug($b->title)),
            ])->all(),
        ]);
    }

    private function research(): void
    {
        $this->write('research', ResearchArea::with('topics')->orderByDesc('sort_order')->get()->map(function ($area) {
            $seen = [];

            return [
                'id' => Str::slug($area->title), 'title' => $area->title,
                'image' => $this->file($area->thumbnail, 'research/'.Str::slug($area->title)),
                'topics' => $area->topics->sortByDesc('sort_order')->map(function ($t) use (&$seen) {
                    $slug = Str::slug($t->title);
                    if ($slug === 'test' || isset($seen[$slug])) {
                        return null;
                    }
                    $seen[$slug] = true;
                    $html = $this->topicHtml($t);

                    return $this->compact(['title' => $t->title, 'slug' => $slug, 'html' => $this->html($html, 'research/'.$slug)]);
                })->filter()->values()->all(),
            ];
        })->all());

        $this->write('related-links', ['html' => $this->html(Page::where('slug', 'related_links')->value('content'), 'related-links')]);
        $this->write('lectures', $this->lectures((string) Page::where('slug', 'lectures')->value('content')));

        $this->write('software', array_map(fn ($s, $i) => $this->compact(['image' => $this->file($s['image'], 'software/'.Str::limit(Str::slug($s['title']), 60, ''))] + $s),
            $items = SoftwareHtmlParser::parse((string) Page::where('slug', 'software')->value('content')), array_keys($items)));
    }

    /** The Lectures page as groups of courses: name, course code and terms. */
    private function lectures(string $html): array
    {
        $groups = [];
        foreach (array_slice(preg_split('#<h3[^>]*>#', $html), 1) as $part) {
            [$title, $body] = explode('</h3>', $part, 2);
            preg_match_all('#<dt>(.*?)</dt>(.*?)(?=<dt>|$)#s', $body, $m, PREG_SET_ORDER);
            $groups[] = ['title' => $this->text($title), 'courses' => array_map(function ($c) {
                preg_match('/^(.*?)\s*(\([^()]*\))?$/u', $this->text($c[1]), $name);

                return ['name' => $name[1], 'code' => $name[2] ?? '', 'terms' => preg_split('/\s*,\s*/', $this->text($c[2]))];
            }, $m)];
        }

        return $groups;
    }

    /** Topic text: the old site's detail page for that topic (the topics' own text field only ever held test data). */
    private function topicHtml(ResearchTopic $topic): ?string
    {
        $page = array_search(Str::slug(preg_replace('/\(.*?\)/', '', $topic->title)), self::DETAIL_TITLES, true);

        return $page ? Page::where('slug', $page)->value('content') : null;
    }

    /** Old detail page => slug of the topic title it was linked from. */
    private const DETAIL_TITLES = [
        'image_fingerprinting' => 'image-fingerprinting', 'energy_minimization' => 'energy-minimization', 'segmentation' => 'segmentation',
        'watermarking' => 'watermarking', 'face_verification' => 'face-verification', 'video_question_answe' => 'video-question-answering',
        'video_moment_retriev' => 'video-moment-retrieval', 'video_fingerprinting' => 'video-fingerprinting', 'distance_metric_lear' => 'distance-metric-learning',
        'video_scene_analysis' => 'video-scene-analysis', 'drowsiness_detection' => 'drowsiness-detection', 'augmented_reality' => 'augmented-reality',
        'speech_enhancement' => 'speech-enhancement', 'emotion_recognition' => 'emotion-recognition', 'blind_source_separat' => 'blind-source-separation',
        'direction_of_arrival' => 'direction-of-arrival-estimation', 'speaker_verification' => 'speaker-verification', 'phonetic_recognition' => 'phonetic-recognition',
        'audio_fingerprinting' => 'audio-fingerprinting', 'melody_extraction' => 'melody-extraction', 'sound_classification' => 'sound-classification',
    ];

    private function posts(): void
    {
        $query = fn (string $board) => Post::with(['board', 'attachments'])->whereHas('board', fn ($q) => $q->where('slug', $board))
            ->whereNull('parent_id')->where('is_secret', false)->orderByDesc('is_notice')->orderByDesc('published_at')->orderByDesc('id')->get();

        foreach (self::BOARDS as $board => [$file]) {
            $this->write($file, $query($board)->map(function (Post $p) use ($file) {
                $id = $this->postId($p);
                $images = $p->attachments->filter(fn ($a) => $p->isImage($a))->values();

                return $this->compact([
                    'id' => $id, 'date' => $p->published_at?->toDateString(), 'title' => $p->title,
                    'featured' => $p->is_featured ?: null, 'notice' => $p->is_notice ?: null,
                    'images' => $images->map(fn ($a, $i) => $this->file($a->path, "$file/$id".($i ? '-'.($i + 1) : '')))->filter()->values()->all(),
                    'youtube' => $p->youtubeId(),
                    'links' => array_values(array_filter([$this->link($p->link1), $this->link($p->link2)])),
                    'files' => $p->attachments->reject(fn ($a) => $p->isImage($a))->map(fn ($a) => ['name' => $a->original_name, 'url' => $this->file($a->path, "$file/$id-".pathinfo($a->path, PATHINFO_FILENAME))])->values()->all(),
                    'html' => $this->html($p->content, "$file/$id-text"),
                ]);
            })->all());
        }

        $this->write('demo-videos', $query('demovideo')->map(fn (Post $p) => ['title' => $p->title, 'youtube' => $p->youtubeId()])->all());

        $this->write('projects', $query('project')->map(fn (Post $p) => $this->compact([
            'title' => $p->title, 'description' => $this->text((string) $p->content),
            'status' => str_starts_with((string) $p->category, 'Current') ? 'current' : 'completed',
            'from' => $p->extra['wr_1'] ?? null, 'to' => $p->extra['wr_2'] ?? null,
        ]))->all());
    }

    private function publications(): void
    {
        $sets = [
            'major-ai' => fn ($q) => $q->where('type', 'international_conference')->whereIn('section', ['major_conference', 'major_journal']),
            'conferences' => fn ($q) => $q->where('type', 'international_conference')->where('section', 'general'),
            'journals' => fn ($q) => $q->where('type', 'international_journal'),
            'patents' => fn ($q) => $q->where('type', 'international_patent'),
            'domestic-conferences' => fn ($q) => $q->where('type', 'domestic_conference'),
            'domestic-journals' => fn ($q) => $q->where('type', 'domestic_journal'),
            'domestic-patents' => fn ($q) => $q->where('type', 'domestic_patent'),
            'book-chapters' => fn ($q) => $q->where('type', 'book_chapter'),
            'softwares' => fn ($q) => $q->where('type', 'software'),
        ];
        foreach ($sets as $file => $scope) {
            $list = $scope(Publication::with('tags')->where('is_visible', true))->orderByDesc('sort_order')->orderByDesc('id')->get();
            $this->write('publications/'.$file, $list->map(function (Publication $p) use ($file) {
                $dataset = null;
                $tags = [];
                foreach ($p->tags as $t) {
                    // One tag holds a dataset link instead of a name.
                    if (preg_match('/<a[^>]+href="([^"]+)"/', $t->label, $m)) {
                        $dataset = $m[1];
                    } else {
                        $tags[] = $t->label;
                    }
                }
                $venue = $p->venueText();
                $short = $venue !== '' ? $p->venueShort() : '';

                return $this->compact([
                    'title' => $this->text($p->title), 'authors' => $p->authorsText(), 'venue' => $venue,
                    'badge' => $short !== $venue ? $short : null,
                    'year' => $p->year ? (int) $p->year : null,
                    'kind' => $p->section === 'major_journal' ? 'journal' : null,
                    'tags' => $tags,
                    'links' => $this->compact([
                        'PDF' => (str_starts_with((string) $p->pdf_url, 'http') ? $p->pdf_url : null) ?: $this->file($p->pdf_file, 'papers/'.$file.'-'.$p->id), 'Code' => $p->github_url, 'Project' => $p->project_url,
                        'OpenReview' => $p->openreview_url, 'Video' => $p->youtube_url, 'Slides' => $p->slides_url, 'Dataset' => $p->dataset_url ?: $dataset,
                    ]),
                ]);
            })->all());
        }

        $colors = PublicationTag::orderBy('id')->get()->reject(fn ($t) => str_contains($t->label, '<'))->groupBy('label')
            ->map(fn ($g) => $g->countBy('background_color')->sortDesc()->keys()->first());
        $this->write('publication-tags', [
            'filters' => PublicationFilter::orderBy('sort_order')->get()->map(fn ($f) => [
                'label' => $f->label, 'color' => $f->background_color, 'tags' => array_values(array_unique([$f->label, ...($f->matching_tags ?? [])])),
            ])->all(),
            'colors' => $colors->all(),
        ]);
    }

    /** Old addresses (*.php, /bbs/...) and the addresses of the Laravel version => static addresses. */
    private function redirects(): array
    {
        $out = ['/u-aim' => '/', '/publications' => '/publications/international/'];
        foreach (array_keys(LegacyUrl::PAGES) as $file) {
            if ($file !== 'intranet.php') {
                $out['/'.$file] = $this->link('/'.$file);
            }
        }
        foreach (array_keys(LegacyUrl::RESEARCH_DETAIL_PAGES) as $n) {
            $out["/research_detail_$n.php"] = $this->link("/research_detail_$n.php");
        }

        return $out;
    }

    /** Address on the static site for an internal link; other links pass through. */
    private function link(?string $url): ?string
    {
        if (! $url || $url === 'http://') {
            return null;
        }
        $url = LegacyUrl::link(html_entity_decode($url));
        if (! str_starts_with($url, '/') || str_starts_with($url, '//')) {
            return $url;
        }
        $path = rtrim(parse_url($url, PHP_URL_PATH) ?? '/', '/') ?: '/';

        if (preg_match('#^/board/(\w+)/(\d+)$#', $path, $m)) {
            $post = Post::find((int) $m[2]);
            $base = self::BOARDS[$m[1]][1] ?? null;

            return $post && $base ? $base.'/'.$this->postId($post).'/' : (self::PATHS['/board/'.$m[1]] ?? '').'/';
        }
        if (preg_match('#^/page/(\w+)$#', $path, $m)) {
            foreach (ResearchTopic::all() as $t) {
                if ((self::DETAIL_TITLES[$m[1]] ?? null) === Str::slug(preg_replace('/\(.*?\)/', '', $t->title))) {
                    return '/research/topics/'.Str::slug($t->title).'/';
                }
            }

            return '/research/';
        }
        $path = self::PATHS[$path] ?? $path;

        return $path === '/' ? '/' : $path.'/';
    }

    /** Old post number, as in the old site's wr_id. */
    private function postId(Post $p): int
    {
        return $p->legacy_id ?: 10000 + $p->id;
    }

    /** Register an uploaded file and return its address on the static site (images become .webp). */
    private function file(?string $path, string $name): ?string
    {
        if (! $path) {
            return null;
        }
        if (preg_match('#^(https?:)?//#', $path)) {
            return $path;
        }
        $src = ltrim(rawurldecode(parse_url(upload_url($path), PHP_URL_PATH)), '/');
        $real = public_path($src);
        if (! is_file($real)) {
            $this->missing[] = $src;
        }
        $ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
        $image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', ''], true);
        if (! isset($this->media[$src])) {
            $dest = $name;
            for ($i = 2; in_array($dest.($image ? '' : ".$ext"), $this->media, true); $i++) {
                $dest = "$name-$i";
            }
            $this->media[$src] = $dest.($image ? '' : ".$ext");
        }

        return '/media/'.$this->media[$src].($image ? '.webp' : '');
    }

    /** Clean stored HTML: no inline styles, scripts or editor leftovers; links and images point to the static site. */
    private function html(?string $html, string $name): ?string
    {
        if (trim(strip_tags((string) $html, '<img><iframe>')) === '') {
            return null;
        }
        $doc = new DOMDocument;
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        $root = $doc->getElementsByTagName('div')->item(0);

        foreach (iterator_to_array($root->getElementsByTagName('*')) as $el) {
            /** @var DOMElement $el */
            if (in_array($el->tagName, ['script', 'style', 'form', 'input'], true)) {
                $el->parentNode?->removeChild($el);

                continue;
            }
            foreach (iterator_to_array($el->attributes) as $attr) {
                if (! in_array($attr->name, ['href', 'src', 'alt', 'colspan', 'rowspan', 'allowfullscreen'], true)) {
                    $el->removeAttribute($attr->name);
                }
            }
            if ($el->tagName === 'a' && $el->hasAttribute('href')) {
                $href = trim($el->getAttribute('href'));
                $new = str_starts_with($href, '/data/') || str_starts_with($href, '/img/') ? $this->file($href, $name) : $this->link($href);
                $new ? $el->setAttribute('href', $new) : $el->removeAttribute('href');
                if (preg_match('#^https?://#', (string) $new)) {
                    $el->setAttribute('target', '_blank');
                    $el->setAttribute('rel', 'noopener');
                }
            }
            if ($el->tagName === 'img') {
                $el->setAttribute('src', (string) $this->file(trim($el->getAttribute('src')), $name));
                if (preg_match('/^[0-9a-f]{20,}/', $el->getAttribute('alt'))) {
                    $el->setAttribute('alt', '');
                }
                $el->setAttribute('loading', 'lazy');
            }
        }
        // Unwrap tags that only carried styling.
        foreach (['span', 'font', 'center'] as $tag) {
            while ($el = $root->getElementsByTagName($tag)->item(0)) {
                while ($el->firstChild) {
                    $el->parentNode->insertBefore($el->firstChild, $el);
                }
                $el->parentNode->removeChild($el);
            }
        }
        // Drop empty headings and paragraphs.
        foreach (['h2', 'h3', 'p'] as $tag) {
            foreach (iterator_to_array($root->getElementsByTagName($tag)) as $el) {
                if (trim($el->textContent, " \t\n\r\0\x0B\u{A0}") === '' && ! $el->getElementsByTagName('img')->length && ! $el->getElementsByTagName('iframe')->length) {
                    $el->parentNode->removeChild($el);
                }
            }
        }

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        return trim(preg_replace(['/[ \t\r]+/', '/\s*\n\s*/'], [' ', "\n"], $out));
    }

    private function text(string $html): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    private function compact(array $row): array
    {
        return array_filter($row, fn ($v) => $v !== null && $v !== '' && $v !== []);
    }

    /** Copy every referenced file to <dir>/files/<source path>; big photos become smaller JPEGs, the rest is copied as is. */
    private function copyMedia(): void
    {
        ini_set('memory_limit', '2G');
        foreach (array_keys($this->media) as $src) {
            $from = public_path($src);
            $to = $this->dir.'/files/'.$src;
            if (! is_file($from) || is_file($to)) {
                continue;
            }
            @mkdir(dirname($to), 0755, true);
            [$w, $h, $type] = @getimagesize($from) ?: [0, 0, 0];
            if (! in_array($type, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) || filesize($from) < 300_000) {
                copy($from, $to);

                continue;
            }
            $img = imagecreatefromstring(file_get_contents($from));
            $turn = $type === IMAGETYPE_JPEG ? ((@exif_read_data($from) ?: [])['Orientation'] ?? 1) : 1;
            $scale = min(1, 2000 / max($w, $h));
            $img = $scale < 1 ? imagescale($img, (int) round($w * $scale), (int) round($h * $scale), IMG_BICUBIC) : $img;
            $img = match ($turn) {
                3, 4 => imagerotate($img, 180, 0),
                5, 6 => imagerotate($img, -90, 0),
                7, 8 => imagerotate($img, 90, 0),
                default => $img,
            };
            $flat = imagecreatetruecolor(imagesx($img), imagesy($img));
            imagefill($flat, 0, 0, imagecolorallocate($flat, 255, 255, 255));
            imagecopy($flat, $img, 0, 0, 0, 0, imagesx($img), imagesy($img));
            imagejpeg($flat, $to, 90);
        }
        $this->info('Files copied to '.$this->dir.'/files');
    }

    private function write(string $name, array $data): void
    {
        file_put_contents("$this->dir/$name.json", json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n");
    }
}
