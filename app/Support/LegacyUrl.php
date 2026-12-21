<?php

namespace App\Support;

use App\Models\Board;
use App\Models\Page;
use App\Models\Post;
use App\Models\ResearchTopic;

/**
 * Maps URLs of the old Gnuboard site to the new routes.
 * Used for 301 redirects and to rewrite old links stored in the database (menus, cards).
 */
class LegacyUrl
{
    /** Old page file => [route name, route params]. */
    public const PAGES = [
        'family.php' => ['family.professor', []],
        'family2.php' => ['family.bio', []],
        'family_01.php' => ['family.page', ['page' => 'research-associate-professor']],
        'family_02.php' => ['family.page', ['page' => 'members']],
        'family_03.php' => ['family.page', ['page' => 'visiting-students']],
        'family_04.php' => ['family.page', ['page' => 'alumni']],
        'research.php' => ['research.index', []],
        'research_01.php' => ['research.page', ['page' => 'related-links']],
        'research_02.php' => ['research.page', ['page' => 'software']],
        'publications.php' => ['publications.show', ['list' => 'top-tier']],
        'publications_01.php' => ['publications.show', ['list' => 'international']],
        'publications_02.php' => ['publications.show', ['list' => 'patents']],
        'publications_03.php' => ['publications.show', ['list' => 'domestic']],
        'publications_04.php' => ['publications.show', ['list' => 'domestic-conferences']],
        'publications_05.php' => ['publications.show', ['list' => 'domestic-patents']],
        'publications_06.php' => ['publications.show', ['list' => 'book-chapters']],
        'publications_07.php' => ['publications.show', ['list' => 'softwares']],
        'lectures.php' => ['lectures', []],
        'intranet.php' => ['intranet', []],
        'search.php' => ['search', []],
    ];

    /** research_detail_NN.php => page slug (old g5_content co_id). */
    public const RESEARCH_DETAIL_PAGES = [
        '01' => 'image_fingerprinting', '02' => 'energy_minimization', '03' => 'segmentation',
        '04' => 'watermarking', '05' => 'face_verification', '06' => 'video_question_answe',
        '07' => 'video_moment_retriev', '08' => 'video_fingerprinting', '09' => 'distance_metric_lear',
        '10' => 'video_scene_analysis', '11' => 'drowsiness_detection', '12' => 'augmented_reality',
        '13' => 'speech_enhancement', '14' => 'emotion_recognition', '15' => 'blind_source_separat',
        '16' => 'direction_of_arrival', '17' => 'speaker_verification', '18' => 'phonetic_recognition',
        '19' => 'audio_fingerprinting', '20' => 'melody_extraction', '21' => 'sound_classification',
    ];

    /**
     * Resolve an old path + query string to a new absolute path, or null if unknown.
     *
     * @param  array<string, mixed>  $query
     */
    public static function resolve(string $path, array $query = []): ?string
    {
        $path = '/'.ltrim(parse_url($path, PHP_URL_PATH) ?? '', '/');
        if (in_array(rtrim($path, '/'), ['/u-aim', '/u-aim/index.php', '/u-aim/shop', '/u-aim/shop/index.php'], true)) {
            return route('home', absolute: false);
        }
        $path = preg_replace('#^/u-aim(?=/)#', '', $path); // the old /u-aim/ copy served the same pages
        $file = substr($path, strrpos($path, '/') + 1); // not basename(): it treats \ as a separator on Windows
        $atRoot = substr_count($path, '/') === 1;

        if ($path === '/' || $path === '/index.php') {
            return '/';
        }

        // Board list / post
        if (in_array($path, ['/bbs/board.php', '/bbs/list.php'], true) && ! empty($query['bo_table'])) {
            $board = Board::where('slug', $query['bo_table'])->first();
            if (! $board) {
                return null;
            }
            if (! empty($query['wr_id'])) {
                $post = Post::where('board_id', $board->id)->where('legacy_id', (int) $query['wr_id'])->first();

                return $post ? route('boards.post', [$board, $post], false) : route('boards.show', $board, false);
            }
            $params = [];
            if (! empty($query['sca'])) {
                $params['category'] = trim((string) $query['sca']);
            }

            return route('boards.show', ['board' => $board] + $params, false);
        }

        if ($path === '/bbs/login.php') {
            return route('login', absolute: false);
        }

        if ($file === 'research_detail.php' && ! empty($query['id'])) {
            $topic = ResearchTopic::where('legacy_id', (int) $query['id'])->first();

            return $topic ? route('research.topic', $topic, false) : route('research.index', absolute: false);
        }

        if (preg_match('/^research_detail_(\d\d)\.php$/', $file, $m) && isset(self::RESEARCH_DETAIL_PAGES[$m[1]])) {
            return route('pages.show', self::RESEARCH_DETAIL_PAGES[$m[1]], false);
        }

        if ($path === '/bbs/content.php' && ! empty($query['co_id']) && Page::where('slug', $query['co_id'])->exists()) {
            return route('pages.show', $query['co_id'], false);
        }

        if (isset(self::PAGES[$file]) && $atRoot) {
            [$name, $params] = self::PAGES[$file];
            if ($file === 'publications_01.php') {
                $params += array_filter(['type' => $query['type'] ?? null, 'tag' => $query['tag'] ?? null]);
            }
            if ($file === 'search.php' && isset($query['keyword'])) {
                $params['keyword'] = $query['keyword'];
            }

            return route($name, $params, false);
        }

        return null;
    }

    /** For links stored in the DB: return the new URL for an old internal link, otherwise the link unchanged. */
    public static function link(?string $url): ?string
    {
        if (! $url) {
            return $url;
        }
        $parts = parse_url($url);
        $host = $parts['host'] ?? null;
        if ($host && ! in_array($host, ['sanctusfactory.com', 'www.sanctusfactory.com'], true)) {
            return $url;
        }
        parse_str($parts['query'] ?? '', $query);

        return self::resolve($parts['path'] ?? '/', $query) ?? $url;
    }
}
