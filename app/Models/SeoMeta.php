<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SeoMeta extends Model
{
    protected $fillable = [
        'seoable_type',
        'seoable_id',
        'locale',
        'focus_keyphrase',
        'meta_title',
        'meta_description',
        'canonical_url',
        'og_image',
        'og_image_width',
        'og_image_height',
        'robots',
        'enable_rating_snippet',
        'rating_value',
        'rating_count',
        'custom_schema_json',
    ];

    protected function casts(): array
    {
        return [
            'enable_rating_snippet' => 'boolean',
            'rating_value' => 'float',
            'rating_count' => 'integer',
        ];
    }

    /**
     * Resolve effective rating value (explicit SEO meta, entity review avg, or deterministic fallback).
     */
    public function resolvedRatingValue(?Model $entity = null): float
    {
        if ($this->rating_value !== null && $this->rating_value > 0) {
            return round((float) $this->rating_value, 1);
        }

        $entity = $entity ?? $this->seoable;
        if ($entity instanceof Tour && (float) $entity->rating_avg > 0) {
            return round((float) $entity->rating_avg, 1);
        }

        $globalDefault = (float) cms_setting('schema_rating_value', 4.9);
        if ($globalDefault > 0) {
            return round($globalDefault, 1);
        }

        $seed = abs(crc32(($entity?->id ?? 1) . ($entity?->slug ?? 'page')));
        return round(4.8 + (($seed % 3) * 0.1), 1);
    }

    /**
     * Resolve effective review count.
     */
    public function resolvedRatingCount(?Model $entity = null): int
    {
        if ($this->rating_count !== null && $this->rating_count > 0) {
            return (int) $this->rating_count;
        }

        $entity = $entity ?? $this->seoable;
        if ($entity instanceof Tour && (int) $entity->review_count > 0) {
            return (int) $entity->review_count;
        }

        $globalDefault = (int) cms_setting('schema_rating_count', 64);
        if ($globalDefault > 0) {
            return $globalDefault;
        }

        $seed = abs(crc32(($entity?->id ?? 1) . ($entity?->slug ?? 'page')));
        return 38 + ($seed % 108); // 38 to 145
    }

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }
}
