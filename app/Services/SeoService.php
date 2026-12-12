<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Support\Collection;

class SeoService
{
    /**
     * Build hreflang URLs for all active languages given a localized path builder.
     *
     * @return array<int, array{locale: string, url: string}>
     */
    public function hreflangLinks(callable $urlBuilder): array
    {
        $languages = site_cache()->languages();
        $links = [];

        foreach ($languages as $language) {
            $links[] = [
                'locale' => $language->code,
                'url' => $urlBuilder($language->code),
            ];
        }

        return $links;
    }

    /**
     * Build JSON-LD schema for the TravelAgency / Organization.
     *
     * @return array<string, mixed>
     */
    public function organizationSchema(): array
    {
        $siteName = cms_setting('schema_agency_name') ?: cms_setting('site_name', 'Atlas & Sahara Expeditions');
        $schemaType = cms_setting('schema_type', 'TravelAgency');
        $priceRange = cms_setting('schema_price_range', '$$');
        $ratingValue = (float) cms_setting('schema_rating_value', 4.9);
        $ratingCount = (int) cms_setting('schema_rating_count', 64);
        $logo = cms_setting('logo_main') ? webp_url(cms_setting('logo_main')) : null;
        $socialUrls = site_cache()->socialLinks()->pluck('url')->values()->all();

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $schemaType,
            'name' => $siteName,
            'url' => url('/'),
            'priceRange' => $priceRange,
            'telephone' => cms_setting('contact_phone', ''),
            'email' => cms_setting('contact_email', ''),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => cms_setting('office_address', 'Marrakech, Morocco'),
                'addressCountry' => 'MA',
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format($ratingValue, 1),
                'reviewCount' => $ratingCount,
                'bestRating' => '5',
                'worstRating' => '1',
            ],
        ];

        if ($logo) {
            $schema['logo'] = $logo;
            $schema['image'] = $logo;
        }

        if (! empty($socialUrls)) {
            $schema['sameAs'] = $socialUrls;
        }

        return $schema;
    }

    /**
     * Build JSON-LD schemas for a Tour detail page (TouristTrip + Product + FAQPage + BreadcrumbList).
     *
     * @param  array<int, array{name: string, url: string}>  $breadcrumbs
     * @return array<int, array<string, mixed>>
     */
    public function tourSchemas(Tour $tour, string $locale, array $breadcrumbs = []): array
    {
        $translation = $tour->translate($locale);
        $title = $translation?->title ?? $tour->slug;
        $description = strip_tags((string) ($translation?->subtitle ?: $translation?->overview ?? ''));
        $primaryImg = $tour->primaryImage();
        $imageUrl = $primaryImg ? webp_url($primaryImg->image_path) : null;
        $tourUrl = locale_route('tours.show', ['slug' => $tour->slug], $locale);
        $siteName = cms_setting('site_name', 'Morocco Tours');

        $touristTrip = [
            '@context' => 'https://schema.org',
            '@type' => 'TouristTrip',
            'name' => $title,
            'description' => mb_substr($description, 0, 300),
            'url' => $tourUrl,
            'touristType' => $tour->group_types ?? ['Couples', 'Families', 'Solo Travelers'],
            'provider' => [
                '@type' => 'TravelAgency',
                'name' => $siteName,
                'url' => url('/'),
            ],
        ];

        if ($imageUrl) {
            $touristTrip['image'] = $imageUrl;
        }

        if ($tour->itineraries->isNotEmpty()) {
            $touristTrip['itinerary'] = [
                '@type' => 'ItemList',
                'numberOfItems' => $tour->itineraries->count(),
                'itemListElement' => $tour->itineraries->map(function ($day, int $idx) use ($locale): array {
                    $dt = $day->translate($locale);

                    return [
                        '@type' => 'ListItem',
                        'position' => $idx + 1,
                        'name' => $dt?->title ?? 'Day '.$day->day_number,
                        'description' => mb_substr(strip_tags((string) ($dt?->description ?? '')), 0, 200),
                    ];
                })->values()->all(),
            ];
        }

        $product = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $title,
            'description' => mb_substr($description, 0, 300),
            'url' => $tourUrl,
            'brand' => [
                '@type' => 'Brand',
                'name' => $siteName,
            ],
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'USD',
                'price' => number_format((float) $tour->base_price_usd, 2, '.', ''),
                'availability' => 'https://schema.org/InStock',
                'url' => $tourUrl,
            ],
        ];

        if ($imageUrl) {
            $product['image'] = $imageUrl;
        }

        $seo = $tour->seoForLocale($locale);
        $enableRating = $seo ? $seo->enable_rating_snippet : true;

        if ($enableRating) {
            $ratingValue = $seo ? $seo->resolvedRatingValue($tour) : round((float) ($tour->rating_avg ?: 4.9), 1);
            $ratingCount = $seo ? $seo->resolvedRatingCount($tour) : (int) ($tour->review_count ?: 64);

            $aggregateRating = [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format($ratingValue, 1),
                'reviewCount' => $ratingCount,
                'bestRating' => '5',
                'worstRating' => '1',
            ];

            $product['aggregateRating'] = $aggregateRating;
            $touristTrip['aggregateRating'] = $aggregateRating;
        }

        $schemas = [$touristTrip, $product];

        $faqEntities = $tour->faqs->map(function ($faq) use ($locale): ?array {
            $ft = $faq->translate($locale);
            if (! $ft || ! $ft->question || ! $ft->answer) {
                return null;
            }

            return [
                '@type' => 'Question',
                'name' => $ft->question,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => strip_tags((string) $ft->answer),
                ],
            ];
        })->filter()->values()->all();

        if (! empty($faqEntities)) {
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqEntities,
            ];
        }

        if (! empty($breadcrumbs)) {
            $schemas[] = $this->breadcrumbSchema($breadcrumbs);
        }

        return $schemas;
    }

    /**
     * @param  array<int, array{name: string, url: string}>  $breadcrumbs
     * @return array<string, mixed>
     */
    public function breadcrumbSchema(array $breadcrumbs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($breadcrumbs)->values()->map(function (array $item, int $idx): array {
                return [
                    '@type' => 'ListItem',
                    'position' => $idx + 1,
                    'name' => $item['name'],
                    'item' => $item['url'],
                ];
            })->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function blogPostingSchema(BlogPost $post, string $locale): array
    {
        $t = $post->translate($locale);

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $t?->title ?? $post->slug,
            'description' => strip_tags((string) ($t?->excerpt ?? '')),
            'image' => $post->image_path ? webp_url($post->image_path) : null,
            'author' => [
                '@type' => 'Person',
                'name' => $post->author_name,
            ],
            'datePublished' => optional($post->published_at ?? $post->created_at)->toIso8601String(),
            'dateModified' => optional($post->updated_at)->toIso8601String(),
            'mainEntityOfPage' => locale_route('blog.show', ['slug' => $post->slug], $locale),
        ];
    }

    /**
     * @param  Collection<int, Tour>  $tours
     * @return array<string, mixed>
     */
    public function destinationSchema(Destination $destination, string $locale, Collection $tours): array
    {
        $t = $destination->translate($locale);

        return [
            '@context' => 'https://schema.org',
            '@type' => 'TouristDestination',
            'name' => $t?->name ?? $destination->slug,
            'description' => strip_tags((string) ($t?->description ?? $t?->tagline ?? '')),
            'image' => $destination->image_path ? webp_url($destination->image_path) : null,
            'url' => locale_route('destinations.show', ['slug' => $destination->slug], $locale),
        ];
    }

    /**
     * Interpolate dynamic placeholders in custom JSON-LD or head scripts.
     * Supported: {site_name}, {page_title}, {page_description}, {current_url}, {rating_value}, {rating_count}.
     *
     * @param  array<string, mixed>  $context
     */
    public function interpolatePlaceholders(?string $rawScript, array $context = []): string
    {
        if ($rawScript === null || trim($rawScript) === '') {
            return '';
        }

        $siteName = (string) ($context['site_name'] ?? (cms_setting('schema_agency_name') ?: cms_setting('site_name', 'Atlas & Sahara Expeditions')));
        $pageTitle = (string) ($context['page_title'] ?? '');
        $pageDesc = (string) ($context['page_description'] ?? '');
        $currentUrl = (string) ($context['current_url'] ?? url()->current());
        $ratingVal = isset($context['rating_value']) ? number_format((float) $context['rating_value'], 1) : number_format((float) cms_setting('schema_rating_value', 4.9), 1);
        $ratingCnt = (string) ($context['rating_count'] ?? cms_setting('schema_rating_count', 64));

        $placeholders = [
            '{site_name}' => $siteName,
            '{page_title}' => $pageTitle,
            '{page_description}' => $pageDesc,
            '{current_url}' => $currentUrl,
            '{rating_value}' => $ratingVal,
            '{rating_count}' => $ratingCnt,
        ];

        return str_replace(array_keys($placeholders), array_values($placeholders), $rawScript);
    }

    /**
     * Format a custom schema script: if not wrapped in <script>, wrap it cleanly in <script type="application/ld+json">.
     *
     * @param  array<string, mixed>  $context
     */
    public function formatCustomSchemaScript(?string $script, array $context = []): string
    {
        $interpolated = $this->interpolatePlaceholders($script, $context);
        $trimmed = trim($interpolated);

        if ($trimmed === '') {
            return '';
        }

        if (str_contains(strtolower($trimmed), '<script')) {
            return $trimmed;
        }

        return '<script type="application/ld+json">' . PHP_EOL . $trimmed . PHP_EOL . '</script>';
    }
}
