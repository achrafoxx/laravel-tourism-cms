<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'reference',
        'type',
        'tour_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_country',
        'travel_date',
        'adults',
        'children',
        'duration_days',
        'budget_range',
        'destinations_interest',
        'special_requests',
        'currency_code',
        'total_amount',
        'payment_method',
        'payment_status',
        'status',
        'locale',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'adults' => 'integer',
            'children' => 'integer',
            'duration_days' => 'integer',
            'destinations_interest' => 'array',
            'total_amount' => 'float',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
