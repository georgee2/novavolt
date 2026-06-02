<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SeoSetting extends Model
{
    protected $fillable = [
        'seoable_type',
        'seoable_id',
        'page_key',
        'meta_title',
        'meta_description',
        'keywords',
        'og_image',
        'canonical_url',
    ];

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Find SEO settings for a static page key (e.g. 'home', 'about').
     */
    public static function forPage(string $pageKey): ?static
    {
        return static::where('page_key', $pageKey)->first();
    }
}
