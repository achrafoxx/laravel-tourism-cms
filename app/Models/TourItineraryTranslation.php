<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourItineraryTranslation extends Model
{
    protected $fillable = [
        'tour_itinerary_id',
        'locale',
        'title',
        'description',
        'overnight',
        'meals',
    ];

    public function itinerary(): BelongsTo
    {
        return $this->belongsTo(TourItinerary::class, 'tour_itinerary_id');
    }
}
