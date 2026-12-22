<?php

namespace App\Console\Commands;

use App\Support\LegacyContent;
use Illuminate\Console\Attributes\AsCommand;
use Illuminate\Console\Command;
use Illuminate\Database\Connection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * Copies content from the old Gnuboard5/Youngcart database into the new schema.
 *
 * Safe to re-run: every target table is emptied first, so run it again right before go-live
 * to pick up the latest content from the old site.
 */
#[AsCommand(name: 'legacy:import')]
class LegacyImport extends Command
{
    protected $signature = 'legacy:import
        {--copy-files : Also copy the old data/ upload folder into public/data}
        {--force : Do not ask for confirmation}';

    protected $description = 'Import content from the old Gnuboard database (LEGACY_DB_*) into this app';

    private Connection $old;

    private const PUBLICATION_TABLES = [
        'g5_publications_international_conferences' => 'international_conference',
        'g5_publications_international_journals' => 'international_journal',
        'g5_publications_domestic_conferences' => 'domestic_conference',
        'g5_publications_domestic_journals' => 'domestic_journal',
        'g5_publications_international_patents' => 'international_patent',
        'g5_publications_domestic_patents' => 'domestic_patent',
        'g5_publications_softwares' => 'software',
        'g5_publications_book_chapters' => 'book_chapter',
    ];

    private const CONFERENCE_SECTIONS = [1 => 'major_conference', 2 => 'general', 3 => 'major_journal'];

    private const RESEARCH_ARTICLE_TABLES = [
        'c_language_model' => 'language_model',
        'c_machine_learning' => 'machine_learning',
        'c_reinforcement_learning' => 'reinforcement_learning',
        'c_speech_processing' => 'speech_processing',
        'computer_vision' => 'computer_vision',
    ];

    private const BLOCK_TABLES = [
        'g5_content_research_centers' => 'research_centers',
        'g5_content_publications_menu' => 'publications_menu',
        'g5_content_biopage' => 'biopage',
        'g5_content_biopage_gallery' => 'biopage_gallery',
        'g5_content_icon_gallery' => 'icon_gallery',
    ];

    private const TARGET_TABLES = [
        'attachments', 'posts', 'boards', 'publication_tags', 'publications', 'publication_filters',
        'research_topics', 'research_areas', 'research_articles', 'pages', 'content_blocks',
        'popups', 'banners', 'settings', 'daily_visits',
    ];

    public function handle(): int
    {
        $this->old = DB::connection('legacy');

        try {
            $this->old->getPdo();
        } catch (\Throwable $e) {
            $this->error('Cannot connect to the legacy database: '.$e->getMessage());

            return self::FAILURE;
        }

        if (! $this->option('force') && ! $this->confirm('This empties the content tables in '.DB::getDatabaseName().' and re-imports them. Continue?', true)) {
            return self::SUCCESS;
        }

        // Settings that only exist in the new site survive a re-import.
        $keep = DB::table('settings')->whereIn('key', ['theme'])->get()->map(fn ($r) => (array) $r)->all();

        Schema::disableForeignKeyConstraints();
        foreach (self::TARGET_TABLES as $table) {
            DB::table($table)->truncate();
        }
        Schema::enableForeignKeyConstraints();

        $this->importUsers();
        $this->importPublications();
        $this->importPublicationFilters();
        $this->importResearch();
        $this->importPages();
        $this->importContentBlocks();
        $this->importBoards();
        $this->importPopupsAndBanners();
        $this->importSettings();
        $this->importVisits();
        DB::table('settings')->insertOrIgnore($keep ?: [['key' => 'theme', 'value' => json_encode(['public' => 'classic']), 'created_at' => now(), 'updated_at' => now()]]);
        $this->call('people:import', ['--force' => true]);
        LegacyContent::localizeLinks();

        if ($this->option('copy-files')) {
            $this->copyFiles();
        }

        $this->info('Legacy import finished.');

        return self::SUCCESS;
    }

    private function importUsers(): void
    {
        $count = 0;
        foreach ($this->old->table('g5_member')->get() as $m) {
            if ($m->mb_leave_date || $m->mb_intercept_date) {
                continue;
            }
            $email = trim((string) $m->mb_email) ?: null;
            $attributes = [
                'name' => $m->mb_name ?: $m->mb_nick ?: $m->mb_id,
                'password' => $m->mb_password, // kept as-is; upgraded to bcrypt on first login
                'role' => $m->mb_level >= 10 ? 'admin' : 'member',
                'phone' => $m->mb_hp ?: null,
                'email' => $email && ! DB::table('users')->where('email', $email)->where('username', '!=', $m->mb_id)->exists() ? $email : null,
                'created_at' => $this->date($m->mb_datetime) ?? now(),
                'updated_at' => now(),
            ];
            // Users are upserted, never truncated, so accounts created in the new app survive a re-import.
            DB::table('users')->updateOrInsert(['username' => $m->mb_id], $attributes);
            $count++;
        }
        $this->line("users: $count");
    }

    private function importPublications(): void
    {
        $total = 0;
        foreach (self::PUBLICATION_TABLES as $table => $type) {
            $columns = $this->old->getSchemaBuilder()->getColumnListing($table);
            foreach ($this->old->table($table)->orderBy('id')->get() as $row) {
                $r = (array) $row;
                $id = DB::table('publications')->insertGetId([
                    'type' => $type,
                    'section' => $type === 'international_conference'
                        ? (self::CONFERENCE_SECTIONS[(int) ($r['category'] ?? 2)] ?? 'general')
                        : null,
                    'title' => trim((string) $r['title']),
                    'authors' => $this->str($r['writter'] ?? null),
                    'year' => $this->str($r['year'] ?? null),
                    'pdf_file' => $this->str($r['pdf'] ?? null),
                    'pdf_url' => $this->str($r['pdf_link'] ?? null),
                    'github_url' => $this->str($r['github'] ?? null),
                    'slides_url' => $this->str($r['slide'] ?? null),
                    'dataset_url' => $this->str($r['dataset'] ?? null),
                    'youtube_url' => $this->str($r['youtube'] ?? null),
                    'openreview_url' => $this->str($r['openriview'] ?? null),
                    'project_url' => $this->str($r['project'] ?? null),
                    'sort_order' => (int) ($r['order'] ?? 0),
                    'published_at' => $this->date($r['wdate'] ?? null),
                    'legacy_table' => $table,
                    'legacy_id' => $r['id'],
                    'created_at' => $this->date($r['wdate'] ?? null) ?? now(),
                    'updated_at' => now(),
                ]);

                $tags = [];
                for ($i = 1; $i <= 5; $i++) {
                    $label = trim((string) ($r["text$i"] ?? ''));
                    if ($label !== '' && in_array("text$i", $columns, true)) {
                        $tags[] = [
                            'publication_id' => $id,
                            'position' => $i,
                            'label' => $label,
                            'text_color' => $this->str($r["color$i"] ?? null),
                            'background_color' => $this->str($r["background$i"] ?? null),
                        ];
                    }
                }
                if ($tags) {
                    DB::table('publication_tags')->insert($tags);
                }
                $total++;
            }
        }
        $this->line("publications: $total (tags: ".DB::table('publication_tags')->count().')');
    }

    private function importPublicationFilters(): void
    {
        $row = $this->old->table('journal_page_manage')->first();
        if (! $row) {
            return;
        }
        $r = (array) $row;

        for ($i = 1; $i <= 10; $i++) {
            $label = trim((string) ($r["fulltag$i"] ?? ''));
            if ($label === '') {
                continue;
            }
            $matching = [];
            for ($j = 1; $j <= 12; $j++) {
                $tag = trim((string) ($r["matchingtag{$i}{$j}"] ?? ''));
                if ($tag !== '') {
                    $matching[] = $tag;
                }
            }
            DB::table('publication_filters')->insert([
                'label' => $label,
                'matching_tags' => json_encode($matching, JSON_UNESCAPED_UNICODE),
                'text_color' => $this->str($r["fontcolor$i"] ?? null),
                'background_color' => $this->str($r["backcolor$i"] ?? null),
                'sort_order' => $i,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Title/author typography for the publication list.
        $this->setting('publications.style', collect($r)->only([
            'title_font_size', 'title_font_weight', 'title_color',
            'author_font_size', 'author_font_weight', 'author_color', 'title_author_gap',
        ])->all());

        $this->line('publication_filters: '.DB::table('publication_filters')->count());
    }

    private function importResearch(): void
    {
        foreach ($this->old->table('g5_research_section')->get() as $s) {
            DB::table('research_areas')->insert([
                'title' => $s->title,
                'thumbnail' => $this->path($s->thumbnail),
                'sort_order' => (int) $s->serial,
                'legacy_id' => $s->id,
                'created_at' => $this->date($s->wdate) ?? now(),
                'updated_at' => now(),
            ]);
        }
        $areaIds = DB::table('research_areas')->pluck('id', 'legacy_id');

        foreach ($this->old->table('g5_research_section_item')->get() as $item) {
            DB::table('research_topics')->insert([
                'research_area_id' => $areaIds[$item->cate] ?? null,
                'title' => $item->title,
                'content' => $item->content,
                'sort_order' => (int) $item->serial,
                'legacy_id' => $item->id,
                'created_at' => $this->date($item->wdate) ?? now(),
                'updated_at' => now(),
            ]);
        }

        foreach (self::RESEARCH_ARTICLE_TABLES as $table => $field) {
            foreach ($this->old->table($table)->get() as $a) {
                DB::table('research_articles')->insert([
                    'field' => $field,
                    'category' => $this->str($a->cate),
                    'title' => (string) $a->title,
                    'content' => $a->content,
                    'sort_order' => (int) $a->seq,
                    'published_at' => $this->date($a->wdate),
                    'legacy_table' => $table,
                    'legacy_id' => $a->id,
                    'created_at' => $this->date($a->wdate) ?? now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->line(sprintf('research: %d areas, %d topics, %d articles',
            DB::table('research_areas')->count(), DB::table('research_topics')->count(), DB::table('research_articles')->count()));
    }

    private function importPages(): void
    {
        foreach ($this->old->table('g5_content')->get() as $c) {
            DB::table('pages')->insert([
                'slug' => $c->co_id,
                'title' => $this->str($c->co_subject),
                'seo_title' => $this->str($c->co_seo_title),
                'content' => $c->co_content,
                'mobile_content' => $this->str($c->co_mobile_content),
                'views' => (int) $c->co_hit,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $this->line('pages: '.DB::table('pages')->count());
    }

    private function importContentBlocks(): void
    {
        foreach (self::BLOCK_TABLES as $table => $collection) {
            $hasSeq = $this->old->getSchemaBuilder()->hasColumn($table, 'seq');
            foreach ($this->old->table($table)->orderBy('id')->get() as $b) {
                DB::table('content_blocks')->insert([
                    'collection' => $collection,
                    'title' => $this->str($b->title),
                    'subtitle1' => $this->str($b->title1),
                    'subtitle2' => $this->str($b->title2),
                    'subtitle3' => $this->str($b->title3),
                    'image' => $this->path($b->img),
                    'link' => $this->str($b->link),
                    'content' => $this->str($b->content),
                    'type' => $this->str($b->type ?? null),
                    'sort_order' => $hasSeq ? (int) $b->seq : (int) $b->id,
                    'legacy_table' => $table,
                    'legacy_id' => $b->id,
                    'created_at' => $this->date($b->wdate) ?? now(),
                    'updated_at' => now(),
                ]);
            }
        }
        $this->importHomeBlocks();

        $this->line('content_blocks: '.DB::table('content_blocks')->count());
    }

    /** Home page intro (g5_shop_content), its 3 feature cards (use1..3) and the summary box (g5_shop_article). */
    private function importHomeBlocks(): void
    {
        $block = fn (array $data) => DB::table('content_blocks')->insert($data + [
            'is_visible' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);

        if ($c = $this->old->table('g5_shop_content')->orderBy('id')->first()) {
            $block([
                'collection' => 'home_intro', 'title' => $this->str($c->title),
                'subtitle1' => $this->str($c->title1), 'subtitle2' => $this->str($c->title2), 'subtitle3' => $this->str($c->title3),
                'image' => $this->path($c->img), 'link' => $this->str($c->link), 'content' => $this->str($c->content),
                'legacy_table' => 'g5_shop_content', 'legacy_id' => $c->id,
            ]);
            for ($i = 1; $i <= 3; $i++) {
                $block([
                    'collection' => 'home_features', 'title' => $this->str($c->{"txt$i"}),
                    'image' => $this->path($c->{"img$i"}), 'link' => $this->str($c->{"url$i"}),
                    'content' => $this->str($c->{"description$i"}), 'sort_order' => $i,
                    'is_visible' => (bool) $c->{"use$i"},
                ]);
            }
        }

        if ($a = $this->old->table('g5_shop_article')->orderBy('id')->first()) {
            $block([
                'collection' => 'home_summary', 'title' => $this->str($a->title),
                'subtitle1' => $this->str($a->title1), 'subtitle2' => $this->str($a->title2), 'subtitle3' => $this->str($a->title3),
                'image' => $this->path($a->img), 'link' => $this->str($a->link), 'content' => $this->str($a->content),
                'legacy_table' => 'g5_shop_article', 'legacy_id' => $a->id,
            ]);
        }
    }

    private function importBoards(): void
    {
        $roleFor = fn (int $level) => $level >= 10 ? 'admin' : ($level >= 2 ? 'member' : 'guest');
        $userIds = DB::table('users')->pluck('id', 'username');

        foreach ($this->old->table('g5_board')->orderBy('bo_order')->get() as $b) {
            $boardId = DB::table('boards')->insertGetId([
                'slug' => $b->bo_table,
                'name' => $b->bo_subject,
                'skin' => $b->bo_skin,
                'categories' => $b->bo_use_category && $b->bo_category_list
                    ? json_encode(array_map('trim', explode('|', $b->bo_category_list)))
                    : null,
                'read_role' => $roleFor((int) $b->bo_read_level),
                'write_role' => $roleFor((int) $b->bo_write_level),
                'per_page' => max(1, (int) $b->bo_page_rows),
                'sort_order' => (int) $b->bo_order,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $table = 'g5_write_'.$b->bo_table;
            if (! $this->old->getSchemaBuilder()->hasTable($table)) {
                continue;
            }

            $notices = array_filter(array_map('intval', explode(',', (string) $b->bo_notice)));
            $postIds = [];
            // Posts first, then comments, so parent ids exist.
            $rows = $this->old->table($table)->orderBy('wr_is_comment')->orderBy('wr_id')->get();
            foreach ($rows as $w) {
                $extra = [];
                for ($i = 1; $i <= 10; $i++) {
                    if (($w->{"wr_$i"} ?? '') !== '') {
                        $extra["wr_$i"] = $w->{"wr_$i"};
                    }
                }
                $postIds[$w->wr_id] = DB::table('posts')->insertGetId([
                    'board_id' => $boardId,
                    'user_id' => $userIds[$w->mb_id] ?? null,
                    'parent_id' => $w->wr_is_comment ? ($postIds[$w->wr_parent] ?? null) : null,
                    'category' => $this->str($w->ca_name),
                    'title' => (string) $w->wr_subject,
                    'content' => $w->wr_content,
                    'author_name' => $this->str($w->wr_name),
                    'link1' => $this->str($w->wr_link1),
                    'link2' => $this->str($w->wr_link2),
                    'extra' => $extra ? json_encode($extra, JSON_UNESCAPED_UNICODE) : null,
                    'is_notice' => in_array((int) $w->wr_id, $notices, true),
                    'is_secret' => str_contains((string) $w->wr_option, 'secret'),
                    'is_featured' => (bool) ($w->wr_ismain ?? false),
                    'views' => (int) $w->wr_hit,
                    'published_at' => $this->date($w->wr_datetime),
                    'legacy_id' => $w->wr_id,
                    'created_at' => $this->date($w->wr_datetime) ?? now(),
                    'updated_at' => $this->date($w->wr_last) ?? now(),
                ]);
            }

            foreach ($this->old->table('g5_board_file')->where('bo_table', $b->bo_table)->orderBy('wr_id')->orderBy('bf_no')->get() as $f) {
                if (! isset($postIds[$f->wr_id]) || $f->bf_file === '') {
                    continue;
                }
                DB::table('attachments')->insert([
                    'post_id' => $postIds[$f->wr_id],
                    'original_name' => $f->bf_source,
                    'path' => "file/{$b->bo_table}/{$f->bf_file}",
                    'size' => (int) $f->bf_filesize,
                    'width' => $f->bf_width ?: null,
                    'height' => $f->bf_height ?: null,
                    'downloads' => (int) $f->bf_download,
                    'sort_order' => (int) $f->bf_no,
                    'created_at' => $this->date($f->bf_datetime) ?? now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->line(sprintf('boards: %d, posts: %d, attachments: %d',
            DB::table('boards')->count(), DB::table('posts')->count(), DB::table('attachments')->count()));
    }

    private function importPopupsAndBanners(): void
    {
        foreach ($this->old->table('g5_new_win')->get() as $n) {
            DB::table('popups')->insert([
                'title' => $n->nw_subject,
                'content' => $n->nw_content,
                'device' => $n->nw_device ?: 'both',
                'starts_at' => $this->date($n->nw_begin_time),
                'ends_at' => $this->date($n->nw_end_time),
                'hide_hours' => (int) $n->nw_disable_hours,
                'left' => (int) $n->nw_left,
                'top' => (int) $n->nw_top,
                'width' => (int) $n->nw_width,
                'height' => (int) $n->nw_height,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($this->old->table('g5_shop_banner')->get() as $bn) {
            DB::table('banners')->insert([
                'alt' => $this->str($bn->bn_alt),
                'image' => "banner/{$bn->bn_id}", // Youngcart stores banner images as data/banner/<id>
                'url' => $this->str($bn->bn_url),
                'position' => $bn->bn_position === '테마2' ? 'home' : $this->str($bn->bn_position),
                'caption1' => $this->str($bn->bn_text1),
                'caption2' => $this->str($bn->bn_text2),
                'caption3' => $this->str($bn->bn_text3),
                'caption4' => $this->str($bn->bn_text4),
                'caption5' => $this->str($bn->bn_text5),
                'device' => $bn->bn_device ?: 'both',
                'new_window' => (bool) $bn->bn_new_win,
                'starts_at' => $this->date($bn->bn_begin_time),
                'ends_at' => $this->date($bn->bn_end_time),
                'sort_order' => (int) $bn->bn_order,
                'created_at' => $this->date($bn->bn_time) ?? now(),
                'updated_at' => now(),
            ]);
        }
        $this->line(sprintf('popups: %d, banners: %d', DB::table('popups')->count(), DB::table('banners')->count()));
    }

    private function importSettings(): void
    {
        $config = $this->old->table('g5_config')->first();
        if ($config) {
            $this->setting('site', [
                'title' => $config->cf_title,
                'admin_email' => $config->cf_admin_email,
                'admin_email_name' => $config->cf_admin_email_name,
                'add_meta' => $config->cf_add_meta ?? null,
                'analytics' => $config->cf_analytics ?? null,
            ]);
        }

        if ($logo = $this->old->table('g5_logo')->first()) {
            $this->setting('logo', array_map(fn ($v) => $this->path($v), [
                'pc' => $logo->l_pc_logo, 'mobile' => $logo->l_mobile_logo,
                'theme1' => $logo->l_theme1_logo, 'theme1_sub' => $logo->l_theme1_sub,
                'theme2' => $logo->l_theme2_logo, 'theme2_sub' => $logo->l_theme2_sub,
            ]));
        }

        if ($prof = $this->old->table('g5_professor')->first()) {
            $this->setting('professor_images', array_map(fn ($v) => $this->path($v), [
                'pc' => $prof->l_pc_logo, 'mobile' => $prof->l_mobile_logo,
                'theme1' => $prof->l_theme1_logo, 'theme1_sub' => $prof->l_theme1_sub,
                'theme2' => $prof->l_theme2_logo, 'theme2_sub' => $prof->l_theme2_sub,
            ]));
        }

        if ($cv = $this->old->table('g5_professor_pdf')->orderByDesc('id')->first()) {
            $this->setting('professor_cv', ['file' => $this->path($cv->pdf_file), 'url' => $this->str($cv->pdf_link)]);
        }

        if ($menu = $this->old->table('left_menu_manage')->first()) {
            $this->setting('left_menu.style', collect((array) $menu)->except(['id', 'created_at', 'updated_at'])->all());
        }

        if ($intranet = $this->old->table('intranet_setting')->first()) {
            $this->setting('intranet', ['url' => $intranet->url, 'new_window' => (bool) $intranet->new_window]);
        }

        // g5_name: labels used on the publications page (e.g. "Top-tier (H5 index > 200) Conference").
        $this->setting('labels', $this->old->table('g5_name')->orderBy('id')->get()
            ->map(fn ($n) => ['label' => $n->pre, 'suffix' => $n->next])->all());

        $this->line('settings: '.DB::table('settings')->count());
    }

    private function importVisits(): void
    {
        $this->old->table('g5_visit_sum')->orderBy('vs_date')->chunk(1000, function ($rows) {
            DB::table('daily_visits')->insert($rows->map(fn ($v) => [
                'date' => $v->vs_date, 'count' => (int) $v->vs_count,
            ])->all());
        });
        $this->line('daily_visits: '.DB::table('daily_visits')->count());
    }

    private function copyFiles(): void
    {
        $source = rtrim((string) env('LEGACY_DATA_PATH'), '/\\');
        if ($source === '' || ! is_dir($source)) {
            $this->warn('LEGACY_DATA_PATH is not set or not a folder; skipping file copy.');

            return;
        }
        $target = public_path('data');
        File::ensureDirectoryExists($target);
        foreach (['file', 'common', 'content_img', 'editor', 'banner', 'biopage', 'icon', 'logo', 'professor', 'publications'] as $dir) {
            if (is_dir("$source/$dir")) {
                File::copyDirectory("$source/$dir", "$target/$dir");
                $this->line("copied data/$dir");
            }
        }
    }

    private function setting(string $key, mixed $value): void
    {
        DB::table('settings')->updateOrInsert(['key' => $key], [
            'value' => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function str(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : $value;

        return ($value === null || $value === '' || $value === 'NULL') ? null : (string) $value;
    }

    /** Store "/data/x/y.png" as "x/y.png" (relative to the uploads disk); keep external URLs. */
    private function path(mixed $value): ?string
    {
        $value = $this->str($value);
        if ($value === null || preg_match('#^https?://#', $value)) {
            return $value;
        }

        return preg_replace('#^/?data/#', '', $value);
    }

    private function date(mixed $value): ?Carbon
    {
        if (! $value || str_starts_with((string) $value, '0000')) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }
}
