<?php

namespace App\Traits;

use App\Models\SeoMeta;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasSeoMeta
{
    public function seoMetas(): MorphMany
    {
        return $this->morphMany(SeoMeta::class, 'seoable');
    }

    public function seoForLocale(?string $locale = null): ?SeoMeta
    {
        $locale = $locale ?: app()->getLocale();
        $metas = $this->relationLoaded('seoMetas')
            ? $this->seoMetas
            : $this->seoMetas()->get();

        return $metas->firstWhere('locale', $locale)
            ?? $metas->firstWhere('locale', 'en')
            ?? $metas->first();
    }
}
