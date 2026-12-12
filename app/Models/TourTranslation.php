<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourTranslation extends Model
{
    protected $fillable = [
        'tour_id',
        'locale',
        'title',
        'subtitle',
        'overview',
        'highlights',
        'included',
        'excluded',
        'best_time_to_visit',
        'expected_temperature',
        'quick_packing_tip',
        'departure_info',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'included' => 'array',
            'excluded' => 'array',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
