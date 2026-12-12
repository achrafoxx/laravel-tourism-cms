<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourFaqTranslation extends Model
{
    protected $fillable = ['tour_faq_id', 'locale', 'question', 'answer'];

    public function faq(): BelongsTo
    {
        return $this->belongsTo(TourFaq::class, 'tour_faq_id');
    }
}
