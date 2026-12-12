<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourImage extends Model
{
    protected $fillable = [
        'tour_id',
        'image_path',
        'image_width',
        'image_height',
        'alt_text',
        'sort_order',
        'is_primary',
    ];

    protected function casts(): array
    {
        return [
            'image_width' => 'integer',
            'image_height' => 'integer',
            'sort_order' => 'integer',
            'is_primary' => 'boolean',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    /**
     * Generate rich, localized alt and title text for this gallery image.
     * Format: "{Tour Title} - {Departure/Destination City} Morocco Tour (Photo {index})"
     */
    public function dynamicAlt(?string $locale = null, ?int $index = null): string
    {
        $loc = $locale ?? app()->getLocale();
        $tour = $this->tour;
        $idx = $index ?? ($this->sort_order ?: 1);

        if ($tour) {
            return $tour->coverImageAlt($loc, $idx);
        }

        return $this->alt_text ?: "Morocco Tour (Photo {$idx})";
    }
}
