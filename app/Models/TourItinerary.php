<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourItinerary extends Model
{
    use HasTranslations;

    protected $fillable = [
        'tour_id',
        'day_number',
        'image_path',
        'image_width',
        'image_height',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'day_number' => 'integer',
            'image_width' => 'integer',
            'image_height' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(TourItineraryTranslation::class);
    }

    /**
     * Generate rich, localized alt and title text for this itinerary day image.
     * Format: "{Tour Title} - Day {day_number}: {Day Title}"
     */
    public function dynamicAlt(?string $locale = null): string
    {
        $loc = $locale ?? app()->getLocale();
        $tour = $this->tour;
        $tourTitle = $tour ? $tour->tField('title', $tour->slug, $loc) : 'Morocco Tour';
        $dayTitle = $this->tField('title', 'Day '.$this->day_number, $loc);

        return "{$tourTitle} - Day {$this->day_number}: {$dayTitle}";
    }
}
