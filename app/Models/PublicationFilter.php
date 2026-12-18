<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicationFilter extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['matching_tags' => 'array'];
}
