<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $guarded = [];

    protected $casts = ['is_visible' => 'boolean'];

    public const STATUSES = [
        'member' => 'Current member',
        'associate_professor' => 'Research Associate Professor',
        'visiting' => 'Visiting student',
        'alumni' => 'Alumni',
    ];

    /** Initials for people without a photo. */
    public function initials(): string
    {
        return collect(preg_split('/\s+/', trim($this->name)))->filter()->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    }
}
