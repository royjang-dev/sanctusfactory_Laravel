<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\PublicationFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/** Port of the old publications.php and publications_01..07.php pages. */
class PublicationController extends Controller
{
    /** url => [sub title (banner), page heading, nav key]. */
    private const LISTS = [
        'top-tier' => ['International Conferences', 'Major AI Publication'],
        'international' => ['International Conferences/Journals', 'Conferences/Journals'],
        'domestic' => ['Domestic Journals', 'Conferences/Journals'],
        'domestic-conferences' => ['Domestic Conferences', 'Domestic Conferences'],
        'patents' => ['International Patents', 'International Patents'],
        'domestic-patents' => ['Domestic Patents', 'Domestic Patents'],
        'book-chapters' => ['Book Chapters', 'Book Chapters'],
        'softwares' => ['Softwares', 'Softwares'],
    ];

    public function show(Request $request, string $list)
    {
        abort_unless(isset(self::LISTS[$list]), 404);
        [$subTitle, $heading] = self::LISTS[$list];

        $tab = in_array($request->query('type'), ['Y', 'J', 'C'], true) ? $request->query('type') : 'Y';
        $tag = trim((string) $request->query('tag', '')) ?: null;
        $filters = PublicationFilter::orderBy('sort_order')->get();

        $sections = match ($list) {
            'top-tier' => $this->topTier(),
            'international' => $this->international($tab, $this->tagsFor($tag, $filters)),
            'domestic' => [
                $this->section('Domestic Conferences', $this->numbered($this->query('domestic_conference')->get(), 'C'), simple: true),
                $this->section('Domestic Journals', $this->numbered($this->query('domestic_journal')->get(), 'J'), simple: true),
            ],
            'domestic-conferences' => [$this->section('Domestic Conferences', $this->plain('domestic_conference'), simple: true)],
            'patents' => [$this->section('Enrollment', $this->plain('international_patent'))],
            'domestic-patents' => [$this->section('Enrollment', $this->plain('domestic_patent'), simple: true)],
            'book-chapters' => [$this->section('Book Chapters', $this->plain('book_chapter'), simple: true, korText: false)],
            'softwares' => [$this->section('Softwares', $this->plain('software'), simple: true)],
        };

        return view('publications.show', [
            'title' => 'Publications', 'subTitle' => $subTitle, 'heading' => $heading,
            'nav' => 'publications.'.$list, 'list' => $list, 'tab' => $tab, 'tag' => $tag,
            'filters' => $filters, 'sections' => $sections, 'style' => setting('publications.style', []),
        ]);
    }

    private function query(string $type)
    {
        return Publication::with('tags')->where('type', $type)->where('is_visible', true)->orderByDesc('sort_order')->orderByDesc('id');
    }

    private function plain(string $type): Collection
    {
        return $this->query($type)->get()->map(fn ($p) => ['pub' => $p, 'prefix' => null]);
    }

    /** Number items "[C12]", "[C11]"... from the total down, in display order. */
    private function numbered(Collection $pubs, string $letter): Collection
    {
        $n = $pubs->count();

        return $pubs->values()->map(function ($p) use (&$n, $letter) {
            return ['pub' => $p, 'prefix' => $letter.$n--];
        });
    }

    private function section(?string $heading, Collection $items, bool $simple = false, bool $korText = true, bool $byYear = false): array
    {
        return [
            'heading' => $heading, 'simple' => $simple, 'korText' => $korText, 'byYear' => $byYear,
            'groups' => $byYear ? $items->groupBy(fn ($e) => $e['pub']->year)->sortKeysDesc() : collect([0 => $items]),
        ];
    }

    /** Major AI conferences [C] and journals [J], grouped by year. */
    private function topTier(): array
    {
        $pubs = Publication::with('tags')->where('type', 'international_conference')
            ->whereIn('section', ['major_conference', 'major_journal'])->where('is_visible', true)
            ->orderByDesc('sort_order')->orderByDesc('id')->get();

        $counts = ['major_conference' => $pubs->where('section', 'major_conference')->count(), 'major_journal' => $pubs->where('section', 'major_journal')->count()];
        $items = $pubs->filter(fn ($p) => $p->year)->sortByDesc('year', SORT_NUMERIC)->values()
            ->map(function ($p) use (&$counts) {
                $letter = $p->section === 'major_conference' ? 'C' : 'J';

                return ['pub' => $p, 'prefix' => $letter.$counts[$p->section]--];
            });

        return [$this->section(null, $items, byYear: true)];
    }

    /** Years / Journals / Conferences tabs, optionally filtered by a filter chip. */
    private function international(string $tab, ?array $tags): array
    {
        $base = fn (string $type) => Publication::with('tags')->where('type', $type)->where('is_visible', true)
            ->when($type === 'international_conference', fn ($q) => $q->where('section', 'general'))
            ->when($tags !== null, fn ($q) => $q->whereHas('tags', fn ($t) => $t->whereIn(\DB::raw('LOWER(label)'), $tags)))
            ->orderByDesc('sort_order')->orderByDesc('id');

        if ($tab === 'C') {
            return [$this->section(null, $this->numbered($base('international_conference')->get(), 'C'))];
        }
        if ($tab === 'J') {
            return [$this->section(null, $this->numbered($base('international_journal')->get(), 'J'))];
        }

        // Years: conferences and journals mixed, newest first, each numbered within its own kind.
        $all = $base('international_conference')->get()->map(fn ($p) => [$p, 'C'])
            ->concat($base('international_journal')->get()->map(fn ($p) => [$p, 'J']))
            ->filter(fn ($e) => $e[0]->year)
            ->sortBy([fn ($a, $b) => (int) $b[0]->year <=> (int) $a[0]->year, fn ($a, $b) => $b[0]->sort_order <=> $a[0]->sort_order])
            ->values();
        $counts = ['C' => $all->where(1, 'C')->count(), 'J' => $all->where(1, 'J')->count()];
        $items = $all->map(function ($e) use (&$counts) {
            return ['pub' => $e[0], 'prefix' => $e[1].$counts[$e[1]]--];
        });

        return [$this->section(null, $items, byYear: true)];
    }

    /** Lower-cased tags matched by a chip: the chip label itself plus its matching tags. */
    private function tagsFor(?string $tag, Collection $filters): ?array
    {
        if ($tag === null) {
            return null;
        }
        $filter = $filters->first(fn ($f) => strcasecmp($f->label, $tag) === 0);
        $tags = $filter ? array_merge([$filter->label], $filter->matching_tags ?? []) : [$tag];

        return array_map(fn ($t) => mb_strtolower(trim($t)), $tags);
    }
}
