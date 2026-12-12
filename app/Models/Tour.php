<?php

namespace App\Models;

use App\Traits\HasSeoMeta;
use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tour extends Model
{
    use HasSeoMeta, HasTranslations;

    protected $fillable = [
        'slug',
        'category_id',
        'departure_destination_id',
        'duration_days',
        'duration_nights',
        'travel_styles',
        'group_types',
        'max_group_size',
        'base_price_usd',
        'booking_mode',
        'is_featured',
        'is_popular',
        'is_active',
        'sort_order',
        'rating_avg',
        'review_count',
    ];

    protected function casts(): array
    {
        return [
            'travel_styles' => 'array',
            'group_types' => 'array',
            'duration_days' => 'integer',
            'duration_nights' => 'integer',
            'max_group_size' => 'integer',
            'base_price_usd' => 'float',
            'is_featured' => 'boolean',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'rating_avg' => 'float',
            'review_count' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function departureDestination(): BelongsTo
    {
        return $this->belongsTo(Destination::class, 'departure_destination_id');
    }

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class, 'destination_tour');
    }

    public function translations(): HasMany
    {
        return $this->hasMany(TourTranslation::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(TourImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function primaryImage(): ?TourImage
    {
        $images = $this->relationLoaded('images') ? $this->images : $this->images()->get();

        return $images->firstWhere('is_primary', true) ?? $images->first();
    }

    /**
     * Determine the effective booking mode ('inquiry_only', 'online_payment', or 'both').
     * Normalizes 'inquiry' -> 'inquiry_only' and 'payment' -> 'online_payment' and respects global override if set.
     */
    public function effectiveBookingMode(): string
    {
        $globalMode = cms_setting('global_booking_mode');
        if ($globalMode === 'inquiry_only' || $globalMode === 'inquiry') {
            return 'inquiry_only';
        }
        if ($globalMode === 'online_payment' || $globalMode === 'payment') {
            return 'online_payment';
        }

        $mode = $this->booking_mode ?: 'both';
        if ($mode === 'inquiry' || $mode === 'inquiry_only') {
            return 'inquiry_only';
        }
        if ($mode === 'payment' || $mode === 'online_payment') {
            return 'online_payment';
        }

        return 'both';
    }

    public function allowsInquiry(): bool
    {
        return in_array($this->effectiveBookingMode(), ['inquiry_only', 'both'], true);
    }

    public function allowsOnlinePayment(): bool
    {
        return in_array($this->effectiveBookingMode(), ['online_payment', 'both'], true);
    }

    /**
     * Generate rich, localized alt and title attributes for the tour cover or gallery images.
     * Format: "{Tour Title} - {Departure/Destination City} Morocco Tour (Photo {index})"
     */
    public function coverImageAlt(?string $locale = null, int $index = 1): string
    {
        $loc = $locale ?? app()->getLocale();
        $title = $this->tField('title', $this->slug, $loc);

        $city = $this->departureDestination?->tField('name', '', $loc);
        if (! $city) {
            $dest = $this->relationLoaded('destinations') ? $this->destinations->first() : $this->destinations()->first();
            $city = $dest?->tField('name', '', $loc) ?: 'Morocco';
        }

        return "{$title} - {$city} Morocco Tour (Photo {$index})";
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(TourItinerary::class)->orderBy('sort_order')->orderBy('day_number');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(TourFaq::class)->orderBy('sort_order')->orderBy('id');
    }

    public function routePoints(): HasMany
    {
        return $this->hasMany(TourRoutePoint::class)->orderBy('sort_order')->orderBy('id');
    }

    public function pricingTiers(): HasMany
    {
        return $this->hasMany(TourPricingTier::class)->orderBy('min_people');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_active', true);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function durationBucket(): string
    {
        if ($this->duration_days <= 3) {
            return '1-3';
        }
        if ($this->duration_days <= 7) {
            return '4-7';
        }

        return '8+';
    }
}
