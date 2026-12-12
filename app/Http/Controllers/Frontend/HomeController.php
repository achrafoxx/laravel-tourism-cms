<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Review;
use App\Models\Tour;
use App\Services\SeoService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(string $locale, SeoService $seoService): View
    {
        $sections = site_cache()->homepageSections();

        $heroSlides = site_cache()->heroSlides();

        $destinations = site_cache()->destinations()->where('is_featured', true)->take(6);
        $categories = Category::query()
            ->with('translations')
            ->withCount(['tours' => fn ($q) => $q->where('is_active', true)])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $popularTours = Tour::query()
            ->with(['translations', 'images', 'category.translations', 'departureDestination.translations'])
            ->where('is_active', true)
            ->orderByDesc('is_popular')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $allActiveToursForQuiz = Tour::query()
            ->with(['translations', 'images', 'departureDestination.translations'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function (Tour $tour) use ($locale): array {
                $t = $tour->translate($locale);
                $img = $tour->primaryImage();

                return [
                    'id' => $tour->id,
                    'slug' => $tour->slug,
                    'title' => $t?->title ?? $tour->slug,
                    'subtitle' => $t?->subtitle ?? '',
                    'duration_days' => $tour->duration_days,
                    'duration_bucket' => $tour->durationBucket(),
                    'travel_styles' => $tour->travel_styles ?? [],
                    'group_types' => $tour->group_types ?? [],
                    'base_price_usd' => (float) $tour->base_price_usd,
                    'rating_avg' => (float) ($tour->rating_avg ?: 4.9),
                    'review_count' => (int) ($tour->review_count ?: 48),
                    'departure' => $tour->departureDestination?->tField('name', '', $locale) ?? '',
                    'image' => $img ? webp_url($img->image_path, 'medium') : '',
                    'url' => locale_route('tours.show', ['slug' => $tour->slug], $locale),
                ];
            })
            ->values();

        $reviews = cms_feature('module_reviews')
            ? Review::query()->where('is_active', true)->where('is_featured', true)->latest()->take(6)->get()
            : collect();

        $blogPosts = cms_feature('module_blog')
            ? BlogPost::query()->with('translations')->where('is_active', true)->orderByDesc('published_at')->take(3)->get()
            : collect();

        $hreflangs = $seoService->hreflangLinks(fn (string $code): string => route('home', ['locale' => $code]));
        $schemas = [$seoService->organizationSchema()];

        return view('frontend.home', [
            'sections' => $sections,
            'heroSlides' => $heroSlides,
            'featuredDestinations' => $destinations,
            'allDestinations' => site_cache()->destinations(),
            'categories' => $categories,
            'popularTours' => $popularTours,
            'quizTours' => $allActiveToursForQuiz,
            'reviews' => $reviews,
            'blogPosts' => $blogPosts,
            'hreflangs' => $hreflangs,
            'schemas' => $schemas,
            'metaTitle' => cms_setting('site_name', 'Morocco Tours').' — '.cms_setting('site_tagline', 'Private Morocco Tours'),
            'metaDescription' => cms_setting('footer_about', 'Bespoke private Morocco tours and luxury Sahara desert camps.'),
        ]);
    }
}
