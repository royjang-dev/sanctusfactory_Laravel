<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicationTag extends Model
{
    protected $guarded = ['id'];

    public $timestamps = false;

    public function publication(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }
}
