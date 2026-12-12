<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    protected static function booted(): void
    {
        static::saved(function (): void {
            site_cache()->forgetSettings();
        });
        static::deleted(function (): void {
            site_cache()->forgetSettings();
        });
    }
}
