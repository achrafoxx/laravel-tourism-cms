<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourPricingTier extends Model
{
    protected $fillable = [
        'tour_id',
        'min_people',
        'max_people',
        'price_per_person_usd',
        'label',
    ];

    protected function casts(): array
    {
        return [
            'min_people' => 'integer',
            'max_people' => 'integer',
            'price_per_person_usd' => 'float',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
