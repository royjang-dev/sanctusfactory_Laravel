<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchArea extends Model
{
    protected $guarded = ['id'];

    public function topics(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ResearchTopic::class)->orderBy('sort_order');
    }
}
