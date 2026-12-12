<?php

namespace App\Models;

use App\Traits\HasSeoMeta;
use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogPost extends Model
{
    use HasSeoMeta, HasTranslations;

    protected $fillable = [
        'slug',
        'author_name',
        'image_path',
        'image_width',
        'image_height',
        'published_at',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'image_width' => 'integer',
            'image_height' => 'integer',
        ];
    }

    public function translations(): HasMany
    {
        return $this->hasMany(BlogPostTranslation::class);
    }
}
