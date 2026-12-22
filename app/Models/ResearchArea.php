<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResearchArea extends Model
{
    protected $guarded = ['id'];

    public function topics(): HasMany
    {
        return $this->hasMany(ResearchTopic::class)->orderBy('sort_order');
    }
}
