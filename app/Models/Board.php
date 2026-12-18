<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function posts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Post::class);
    }
}
