<?php

namespace App\Console\Commands;

use App\Models\Page;
use App\Models\Person;
use App\Support\PeopleHtmlParser;
use Illuminate\Console\Command;

/** Turns the old hand-written people pages into People records (re-runnable; replaces all people). */
class ImportPeople extends Command
{
    protected $signature = 'people:import {--force : Do not ask before replacing existing people}';

    protected $description = 'Create People records from the imported Members / Alumni / Visiting / Associate Professor pages';

    /** page slug => person status */
    private const PAGES = [
        'research_ap' => 'associate_professor',
        'members' => 'member',
        'visiting_students' => 'visiting',
        'alumi' => 'alumni',
    ];

    public function handle(): int
    {
        if (Person::exists() && ! $this->option('force') && ! $this->confirm('This replaces all people records. Continue?', false)) {
            return self::SUCCESS;
        }

        Person::query()->delete();
        foreach (self::PAGES as $slug => $status) {
            $people = PeopleHtmlParser::parse((string) Page::where('slug', $slug)->value('content'));
            $order = count($people);
            foreach ($people as $p) {
                Person::create(array_merge($p, [
                    'status' => $status,
                    'photo' => $this->localPath($p['photo'] ?? null),
                    'sort_order' => $order--,
                ]));
            }
            $this->line(sprintf('  %-28s %d', Person::STATUSES[$status], count($people)));
        }

        return self::SUCCESS;
    }

    /** "https://sanctusfactory.com/data/x.png" and "/data/x.png" => "x.png" on the uploads disk; other paths are kept. */
    private function localPath(?string $src): ?string
    {
        if (! $src) {
            return null;
        }
        $src = preg_replace('#^https?://(www\.)?sanctusfactory\.com#i', '', $src);

        return str_starts_with($src, '/data/') ? substr($src, 6) : $src;
    }
}
