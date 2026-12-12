<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Page;
use App\Models\Tour;
use App\Services\SeoService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class TourController extends Controller
{
    public function index(Request $request, string $locale, SeoService $seoService): View
    {
        $query = Tour::query()
            ->with(['translations', 'images', 'category.translations', 'departureDestination.translations'])
            ->where('is_active', true);

        if ($search = trim((string) $request->string('q'))) {
            $query->whereHas('translations', function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%");
            });
        }

        if ($destinationSlug = $request->string('destination')->toString()) {
            $query->where(function ($q) use ($destinationSlug): void {
                $q->whereHas('departureDestination', fn ($dq) => $dq->where('slug', $destinationSlug))
                    ->orWhereHas('destinations', fn ($dq) => $dq->where('slug', $destinationSlug));
            });
        }

        if ($categorySlug = $request->string('category')->toString()) {
            $query->whereHas('category', fn ($cq) => $cq->where('slug', $categorySlug));
        }

        if ($duration = $request->string('duration')->toString()) {
            if ($duration === '1-3') {
                $query->whereBetween('duration_days', [1, 3]);
            } elseif ($duration === '4-7') {
                $query->whereBetween('duration_days', [4, 7]);
            } elseif ($duration === '8+') {
                $query->where('duration_days', '>=', 8);
            }
        }

        if ($style = $request->string('style')->toString()) {
            $query->whereJsonContains('travel_styles', $style);
        }

        $tours = $query->orderBy('sort_order')->orderByDesc('is_featured')->paginate(12)->withQueryString();
        $page = Page::query()->with(['translations', 'seoMetas'])->where('slug', 'tours')->first();
        $seo = $page?->seoForLocale($locale);
        $categories = Category::query()->with('translations')->where('is_active', true)->orderBy('sort_order')->get();

        $hreflangs = $seoService->hreflangLinks(fn (string $code): string => route('tours.index', ['locale' => $code]));
        $breadcrumbs = [
            ['name' => ui_label('home', 'Home', $locale), 'url' => route('home', ['locale' => $locale])],
            ['name' => ui_label('tours', 'All Tours', $locale), 'url' => route('tours.index', ['locale' => $locale])],
        ];

        return view('frontend.tours.index', [
            'tours' => $tours,
            'page' => $page,
            'categories' => $categories,
            'destinations' => site_cache()->destinations(),
            'hreflangs' => $hreflangs,
            'schemas' => [$seoService->breadcrumbSchema($breadcrumbs)],
            'metaTitle' => $seo?->meta_title ?: ($page?->tField('banner_title', 'All Morocco Tours', $locale)),
            'metaDescription' => $seo?->meta_description ?: ($page?->tField('banner_subtitle', '', $locale)),
            'ogImage' => $seo?->og_image ?: $page?->banner_image,
        ]);
    }

    public function show(string $locale, string $slug, SeoService $seoService): View
    {
        $tour = Tour::query()
            ->with([
                'translations',
                'images',
                'category.translations',
                'departureDestination.translations',
                'destinations.translations',
                'itineraries.translations',
                'faqs.translations',
                'routePoints',
                'pricingTiers',
                'reviews' => fn ($q) => $q->latest()->take(6),
                'seoMetas',
            ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedTours = Tour::query()
            ->with(['translations', 'images', 'departureDestination.translations', 'category.translations'])
            ->where('is_active', true)
            ->where('id', '!=', $tour->id)
            ->orderByDesc('is_popular')
            ->take(3)
            ->get();

        $t = $tour->translate($locale);
        $seo = $tour->seoForLocale($locale);
        $primaryImg = $tour->primaryImage();

        $breadcrumbs = [
            ['name' => ui_label('home', 'Home', $locale), 'url' => route('home', ['locale' => $locale])],
            ['name' => ui_label('tours', 'All Tours', $locale), 'url' => route('tours.index', ['locale' => $locale])],
            ['name' => $t?->title ?? $tour->slug, 'url' => route('tours.show', ['locale' => $locale, 'slug' => $tour->slug])],
        ];

        $hreflangs = $seoService->hreflangLinks(
            fn (string $code): string => route('tours.show', ['locale' => $code, 'slug' => $tour->slug]),
        );

        return view('frontend.tours.show', [
            'tour' => $tour,
            'seo' => $seo,
            'translation' => $t,
            'relatedTours' => $relatedTours,
            'breadcrumbs' => $breadcrumbs,
            'hreflangs' => $hreflangs,
            'schemas' => $seoService->tourSchemas($tour, $locale, $breadcrumbs),
            'metaTitle' => $seo?->meta_title ?: ($t?->title ?? $tour->slug),
            'metaDescription' => $seo?->meta_description ?: mb_substr(strip_tags((string) ($t?->subtitle ?: $t?->overview)), 0, 160),
            'canonicalUrl' => $seo?->canonical_url,
            'ogImage' => $seo?->og_image ?: $primaryImg?->image_path,
        ]);
    }

    public function downloadPdf(string $locale, string $slug): Response
    {
        $tour = Tour::query()
            ->with(['translations', 'images', 'itineraries.translations', 'departureDestination.translations', 'pricingTiers'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $pdf = Pdf::loadView('frontend.tours.pdf', [
            'tour' => $tour,
            'translation' => $tour->translate($locale),
            'locale' => $locale,
            'settings' => site_cache()->settings(),
        ]);

        return $pdf->download($tour->slug.'-itinerary.pdf');
    }
}
