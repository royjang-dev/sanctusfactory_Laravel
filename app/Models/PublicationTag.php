<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicationTag extends Model
{
    protected $guarded = ['id'];

    public $timestamps = false;

    public function publication(): BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }
}
