<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchTopic extends Model
{
    protected $guarded = ['id'];

    public function area(): BelongsTo
    {
        return $this->belongsTo(ResearchArea::class, 'research_area_id');
    }
}
