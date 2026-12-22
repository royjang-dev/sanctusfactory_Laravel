<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Publication extends Model
{
    protected $guarded = ['id'];

    public const TYPES = [
        'international_conference' => 'International Conferences',
        'international_journal' => 'International Journals',
        'domestic_conference' => 'Domestic Conferences',
        'domestic_journal' => 'Domestic Journals',
        'international_patent' => 'International Patents',
        'domestic_patent' => 'Domestic Patents',
        'software' => 'Softwares',
        'book_chapter' => 'Book Chapters',
    ];

    public const SECTIONS = [
        'major_conference' => 'Major AI Conferences',
        'major_journal' => 'Major AI Journals',
        'general' => 'International Conferences',
    ];

    protected $casts = ['published_at' => 'datetime', 'is_visible' => 'boolean'];

    public function tags(): HasMany
    {
        return $this->hasMany(PublicationTag::class)->orderBy('position');
    }

    /** Author list as plain text (the stored HTML puts the venue after the first <br>). */
    public function authorsText(): string
    {
        $parts = preg_split('#<br\s*/?>#i', (string) $this->authors, 2);

        return self::text($parts[0] ?? '');
    }

    /** Venue line as plain text, e.g. "NeurIPS 2026 (Neural Information Processing Systems)". */
    public function venueText(): string
    {
        $parts = preg_split('#<br\s*/?>#i', (string) $this->authors, 2);

        return self::text($parts[1] ?? '');
    }

    /** Short venue, e.g. "NeurIPS 2026" (the bold part of the venue line). */
    public function venueShort(): string
    {
        $parts = preg_split('#<br\s*/?>#i', (string) $this->authors, 2);
        if (isset($parts[1]) && preg_match('#<b[^>]*>(.*?)</b>#is', $parts[1], $m)) {
            return self::text($m[1]);
        }

        return Str::before($this->venueText(), ' (');
    }

    /** First link worth showing on the title: PDF, else project, else OpenReview. */
    public function primaryUrl(): ?string
    {
        return $this->pdf_url ?: upload_url($this->pdf_file) ?: $this->project_url ?: $this->openreview_url;
    }

    private static function text(string $html): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }
}
