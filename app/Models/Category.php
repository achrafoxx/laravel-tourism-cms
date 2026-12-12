<?php

namespace App\Models;

use App\Traits\HasSeoMeta;
use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasSeoMeta, HasTranslations;

    protected $fillable = [
        'slug',
        'image_path',
        'image_width',
        'image_height',
        'show_in_header',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'show_in_header' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'image_width' => 'integer',
            'image_height' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (): void {
            site_cache()->forgetCategories();
        });
        static::deleted(function (): void {
            site_cache()->forgetCategories();
        });
    }

    public function translations(): HasMany
    {
        return $this->hasMany(CategoryTranslation::class);
    }

    public function tours(): HasMany
    {
        return $this->hasMany(Tour::class);
    }
}
