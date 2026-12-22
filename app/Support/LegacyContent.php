<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class LegacyContent
{
    /** Content columns that can hold full links to the old live site. */
    private const COLUMNS = [
        'pages' => ['content', 'mobile_content'],
        'posts' => ['content'],
        'content_blocks' => ['content', 'link', 'image'],
        'research_topics' => ['content'],
        'popups' => ['content'],
    ];

    private const HOSTS = ['https://www.sanctusfactory.com/', 'http://www.sanctusfactory.com/', 'https://sanctusfactory.com/', 'http://sanctusfactory.com/'];

    /**
     * Old content links to the live site by full address (http://sanctusfactory.com/data/...).
     * Make those site-relative so images and links work on any host (local, staging, Gabia).
     */
    public static function localizeLinks(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            foreach ($columns as $column) {
                $expr = $column;
                foreach (self::HOSTS as $host) {
                    $expr = "REPLACE($expr, '$host', '/')";
                }
                DB::table($table)->where($column, 'like', '%sanctusfactory.com/%')->update([$column => DB::raw($expr)]);
            }
        }
    }
}
