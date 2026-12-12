<?php

namespace App\Models;

use App\Traits\HasSeoMeta;
use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Page extends Model
{
    use HasSeoMeta, HasTranslations;

    protected $fillable = [
        'slug',
        'template',
        'banner_image',
        'banner_width',
        'banner_height',
        'secondary_image',
        'secondary_width',
        'secondary_height',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'banner_width' => 'integer',
            'banner_height' => 'integer',
            'secondary_width' => 'integer',
            'secondary_height' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (): void {
            Cache::forget('cms.pages.all');
        });
        static::deleted(function (): void {
            Cache::forget('cms.pages.all');
        });
    }

    public function translations(): HasMany
    {
        return $this->hasMany(PageTranslation::class);
    }
}
