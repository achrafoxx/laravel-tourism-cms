<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DestinationTranslation extends Model
{
    protected $fillable = [
        'destination_id',
        'locale',
        'name',
        'tagline',
        'description',
        'highlights',
        'best_time',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
        ];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
