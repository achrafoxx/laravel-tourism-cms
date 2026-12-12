<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UiTranslation extends Model
{
    protected $fillable = ['group', 'key', 'locale', 'value'];

    protected static function booted(): void
    {
        static::saved(function (UiTranslation $item): void {
            site_cache()->forgetUiTranslations($item->locale);
        });
        static::deleted(function (UiTranslation $item): void {
            site_cache()->forgetUiTranslations($item->locale);
        });
    }
}
