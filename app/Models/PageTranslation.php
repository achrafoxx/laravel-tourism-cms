<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageTranslation extends Model
{
    protected $fillable = [
        'page_id',
        'locale',
        'banner_title',
        'banner_subtitle',
        'content',
        'sections_data',
    ];

    protected function casts(): array
    {
        return [
            'sections_data' => 'array',
        ];
    }

    public function section(string $key, mixed $default = null): mixed
    {
        return data_get($this->sections_data, $key, $default);
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }
}
