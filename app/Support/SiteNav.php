<?php

namespace App\Support;

/** Main navigation of the modern theme: label, url, active key prefix, children. */
class SiteNav
{
    public static function items(): array
    {
        $intranet = setting('intranet', []);

        return [
            ['label' => 'People', 'url' => route('family.professor'), 'key' => 'family', 'children' => [
                ['label' => 'Professor', 'url' => route('family.professor'), 'key' => 'family.professor'],
                ['label' => 'Members', 'url' => route('family.page', 'members'), 'key' => 'family.members'],
                ['label' => 'Research Associate Professors', 'url' => route('family.page', 'research-associate-professor'), 'key' => 'family.research-associate-professor'],
                ['label' => 'Visiting Students', 'url' => route('family.page', 'visiting-students'), 'key' => 'family.visiting-students'],
                ['label' => 'Alumni', 'url' => route('family.page', 'alumni'), 'key' => 'family.alumni'],
                ['label' => 'Activity', 'url' => route('boards.show', 'activity'), 'key' => 'family.activity'],
            ]],
            ['label' => 'Research', 'url' => route('research.index'), 'key' => 'research', 'children' => [
                ['label' => 'Research Areas', 'url' => route('research.index'), 'key' => 'research.areas'],
                ['label' => 'Current Projects', 'url' => route('boards.show', ['board' => 'project', 'category' => 'Current Projects']), 'key' => 'research.projects.current'],
                ['label' => 'Completed Projects', 'url' => route('boards.show', ['board' => 'project', 'category' => 'Completed Projects']), 'key' => 'research.projects.completed'],
                ['label' => 'Demo Videos', 'url' => route('boards.show', 'demovideo'), 'key' => 'research.demovideo'],
                ['label' => 'Software', 'url' => route('research.page', 'software'), 'key' => 'research.software'],
                ['label' => 'Related Links', 'url' => route('research.page', 'related-links'), 'key' => 'research.related-links'],
            ]],
            ['label' => 'Publications', 'url' => route('publications.show', 'international'), 'key' => 'publications', 'children' => [
                ['label' => setting('labels')[0]['label'] ?? 'Major AI Publications', 'url' => route('publications.show', 'top-tier'), 'key' => 'publications.top-tier'],
                ['label' => 'Conferences & Journals', 'url' => route('publications.show', 'international'), 'key' => 'publications.international'],
                ['label' => 'Domestic Papers', 'url' => route('publications.show', 'domestic'), 'key' => 'publications.domestic'],
                ['label' => 'Patents', 'url' => route('publications.show', 'patents'), 'key' => 'publications.patents'],
                ['label' => 'Book Chapters', 'url' => route('publications.show', 'book-chapters'), 'key' => 'publications.book-chapters'],
                ['label' => 'Software Registrations', 'url' => route('publications.show', 'softwares'), 'key' => 'publications.softwares'],
                ['label' => 'Paper News', 'url' => route('boards.show', 'papers'), 'key' => 'publications.papers'],
            ]],
            ['label' => 'News', 'url' => route('boards.show', 'media'), 'key' => 'news'],
            ['label' => 'Lectures', 'url' => route('lectures'), 'key' => 'lectures'],
            ['label' => 'Intranet', 'url' => $intranet['url'] ?? 'https://slsp.kaist.ac.kr/wiki/', 'key' => 'intranet', 'external' => true],
        ];
    }

    public static function isActive(?string $nav, string $key): bool
    {
        return $nav !== null && ($nav === $key || str_starts_with($nav, $key.'.'));
    }
}
