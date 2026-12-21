<?php

namespace App\Support;

/** Main navigation of the modern theme: label, url, active key prefix, children. */
class SiteNav
{
    public static function items(): array
    {
        $intranet = setting('intranet', []);

        return [
            ['label' => 'Family', 'url' => route('family.professor'), 'key' => 'family', 'children' => [
                ['label' => 'Professor', 'url' => route('family.professor'), 'key' => 'family.professor'],
                ['label' => 'Members', 'url' => route('family.page', 'members'), 'key' => 'family.members'],
                ['label' => 'Research Associate Professor', 'url' => route('family.page', 'research-associate-professor'), 'key' => 'family.research-associate-professor'],
                ['label' => 'Visiting Students', 'url' => route('family.page', 'visiting-students'), 'key' => 'family.visiting-students'],
                ['label' => 'Alumni', 'url' => route('family.page', 'alumni'), 'key' => 'family.alumni'],
                ['label' => 'Activity', 'url' => route('boards.show', 'activity'), 'key' => 'family.activity'],
            ]],
            ['label' => 'Research', 'url' => route('research.index'), 'key' => 'research', 'children' => [
                ['label' => 'Research Areas', 'url' => route('research.index'), 'key' => 'research.areas'],
                ['label' => 'Projects', 'url' => route('boards.show', ['board' => 'project', 'category' => 'Current Projects']), 'key' => 'research.projects'],
                ['label' => 'Demo Videos', 'url' => route('boards.show', 'demovideo'), 'key' => 'research.demovideo'],
                ['label' => 'Related Links', 'url' => route('research.page', 'related-links'), 'key' => 'research.related-links'],
                ['label' => 'Software', 'url' => route('research.page', 'software'), 'key' => 'research.software'],
            ]],
            ['label' => 'Publications', 'url' => route('publications.show', 'international'), 'key' => 'publications', 'children' => [
                ['label' => 'Conferences/Journals', 'url' => route('publications.show', 'international'), 'key' => 'publications.international', 'also' => ['publications.domestic']],
                ['label' => setting('labels')[0]['label'] ?? 'Top-tier Conference', 'url' => route('publications.show', 'top-tier'), 'key' => 'publications.top-tier', 'also' => ['publications.domestic-conferences']],
                ['label' => 'Patents', 'url' => route('publications.show', 'patents'), 'key' => 'publications.patents', 'also' => ['publications.domestic-patents']],
                ['label' => 'Book Chapters', 'url' => route('publications.show', 'book-chapters'), 'key' => 'publications.book-chapters'],
                ['label' => 'Softwares', 'url' => route('publications.show', 'softwares'), 'key' => 'publications.softwares'],
                ['label' => 'Papers News', 'url' => route('boards.show', 'papers'), 'key' => 'publications.papers'],
            ]],
            ['label' => 'News', 'url' => route('boards.show', 'media'), 'key' => 'news'],
            ['label' => 'Lectures', 'url' => route('lectures'), 'key' => 'lectures'],
            ['label' => 'Intranet', 'url' => $intranet['url'] ?? 'https://slsp.kaist.ac.kr/wiki/', 'key' => 'intranet', 'external' => true],
        ];
    }

    public static function isActive(?string $nav, string $key, array $also = []): bool
    {
        foreach ([$key, ...$also] as $k) {
            if ($nav !== null && ($nav === $k || str_starts_with($nav, $k.'.'))) {
                return true;
            }
        }

        return false;
    }
}
