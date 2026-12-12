<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HeroSlideTranslation extends Model
{
    protected $fillable = [
        'hero_slide_id',
        'locale',
        'title',
        'subtitle',
        'cta_text',
        'cta_url',
    ];

    public function heroSlide(): BelongsTo
    {
        return $this->belongsTo(HeroSlide::class);
    }
}
