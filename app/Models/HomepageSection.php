<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class HomepageSection extends Model
{
    protected $fillable = [
        'section_key',
        'title',
        'subtitle',
        'body',
        'is_active',
        'sort_order',
        'meta',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta'      => 'array',
    ];

    /**
     * Retrieve a section by key, with caching.
     */
    public static function getSection(string $key): ?static
    {
        return static::where('section_key', $key)->where('is_active', true)->first();
    }

    /**
     * Retrieve all active sections as a keyed collection, without caching to prevent serialization issues.
     */
    public static function getAllActive(): \Illuminate\Support\Collection
    {
        return static::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('section_key');
    }
}
