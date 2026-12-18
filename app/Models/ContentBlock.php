<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentBlock extends Model
{
    protected $guarded = ['id'];

    public const COLLECTIONS = [
        'home_intro' => 'Home: intro section',
        'home_features' => 'Home: 3 feature cards',
        'home_summary' => 'Home: publications summary box',
        'research_centers' => 'Home: Research Centers',
        'publications_menu' => 'Publications submenu',
        'biopage' => 'Bio page',
        'biopage_gallery' => 'Bio page gallery',
        'icon_gallery' => 'Icon gallery',
    ];

    protected $casts = ['is_visible' => 'boolean'];

    public function scopeCollection($query, string $collection)
    {
        return $query->where('collection', $collection)->orderBy('sort_order');
    }
}
