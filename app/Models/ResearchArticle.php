<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchArticle extends Model
{
    protected $guarded = ['id'];

    public const FIELDS = [
        'language_model' => 'Language Model',
        'machine_learning' => 'Machine Learning',
        'reinforcement_learning' => 'Reinforcement Learning',
        'speech_processing' => 'Speech Processing',
        'computer_vision' => 'Computer Vision',
    ];

    protected $casts = ['published_at' => 'datetime'];
}
