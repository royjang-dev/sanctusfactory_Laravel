<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Board extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['categories' => 'array'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function canRead(?User $user): bool
    {
        return match ($this->read_role) {
            'admin' => (bool) $user?->isAdmin(),
            'member' => $user !== null,
            default => true,
        };
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
