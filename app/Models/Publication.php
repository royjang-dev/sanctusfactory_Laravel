<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function tags(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PublicationTag::class)->orderBy('position');
    }
}
