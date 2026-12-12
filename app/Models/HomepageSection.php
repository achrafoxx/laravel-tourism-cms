<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomepageSection extends Model
{
    use HasTranslations;

    protected $fillable = [
        'section_key',
        'type',
        'background_style',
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
            site_cache()->forgetHomepageSections();
        });
        static::deleted(function (): void {
            site_cache()->forgetHomepageSections();
        });
    }

    public function translations(): HasMany
    {
        return $this->hasMany(HomepageSectionTranslation::class);
    }
}
