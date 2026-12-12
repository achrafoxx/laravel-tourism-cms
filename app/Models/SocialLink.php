<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $fillable = [
        'platform_name',
        'url',
        'icon_type',
        'builtin_icon',
        'custom_icon_path',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (): void {
            site_cache()->forgetSocialLinks();
        });
        static::deleted(function (): void {
            site_cache()->forgetSocialLinks();
        });
    }
}
