<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class HeroSlide extends Model
{
    use HasTranslations;

    protected $fillable = [
        'image_path',
        'image_width',
        'image_height',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'image_width' => 'integer',
            'image_height' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (): void {
            Cache::forget('cms.hero_slides.active');
        });
        static::deleted(function (): void {
            Cache::forget('cms.hero_slides.active');
        });
    }

    public function translations(): HasMany
    {
        return $this->hasMany(HeroSlideTranslation::class);
    }
}
