<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Page;
use App\Models\Tour;
use App\Services\SeoService;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function index(string $locale, SeoService $seoService): View
    {
        abort_unless(cms_feature('module_destinations'), 404);

        $destinations = Destination::query()
            ->with('translations')
            ->withCount(['tours' => fn ($q) => $q->where('is_active', true)])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $page = Page::query()->with(['translations', 'seoMetas'])->where('slug', 'destinations')->first();
        $seo = $page?->seoForLocale($locale);
        $hreflangs = $seoService->hreflangLinks(fn (string $code): string => route('destinations.index', ['locale' => $code]));
        $breadcrumbs = [
            ['name' => ui_label('home', 'Home', $locale), 'url' => route('home', ['locale' => $locale])],
            ['name' => ui_label('destinations', 'Destinations', $locale), 'url' => route('destinations.index', ['locale' => $locale])],
        ];

        return view('frontend.destinations.index', [
            'destinations' => $destinations,
            'page' => $page,
            'hreflangs' => $hreflangs,
            'schemas' => [$seoService->breadcrumbSchema($breadcrumbs)],
            'metaTitle' => $seo?->meta_title ?: ($page?->tField('banner_title', 'Destinations', $locale)),
            'metaDescription' => $seo?->meta_description ?: ($page?->tField('banner_subtitle', '', $locale)),
            'ogImage' => $seo?->og_image ?: $page?->banner_image,
        ]);
    }

    public function show(string $locale, string $slug, SeoService $seoService): View
    {
        return $this->renderDestination($locale, $slug, $seoService, false);
    }

    public function toursFrom(string $locale, string $slug, SeoService $seoService): View
    {
        return $this->renderDestination($locale, $slug, $seoService, true);
    }

    private function renderDestination(string $locale, string $slug, SeoService $seoService, bool $isToursFromRoute): View
    {
        abort_unless(cms_feature('module_destinations'), 404);

        $destination = Destination::query()
            ->with(['translations', 'seoMetas'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $tours = Tour::query()
            ->with(['translations', 'images', 'category.translations', 'departureDestination.translations'])
            ->where('is_active', true)
            ->where(function ($q) use ($destination): void {
                $q->where('departure_destination_id', $destination->id)
                    ->orWhereHas('destinations', fn ($dq) => $dq->where('destinations.id', $destination->id));
            })
            ->orderBy('sort_order')
            ->get();

        $t = $destination->translate($locale);
        $seo = $destination->seoForLocale($locale);
        $routeName = $isToursFromRoute ? 'destinations.tours_from' : 'destinations.show';

        $breadcrumbs = [
            ['name' => ui_label('home', 'Home', $locale), 'url' => route('home', ['locale' => $locale])],
            ['name' => ui_label('destinations', 'Destinations', $locale), 'url' => route('destinations.index', ['locale' => $locale])],
            ['name' => $t?->name ?? $destination->slug, 'url' => route($routeName, ['locale' => $locale, 'slug' => $destination->slug])],
        ];

        $hreflangs = $seoService->hreflangLinks(
            fn (string $code): string => route($routeName, ['locale' => $code, 'slug' => $destination->slug]),
        );

        $titlePrefix = $isToursFromRoute
            ? ui_label('departure_from', 'Tours from', $locale).' '.($t?->name ?? $destination->slug)
            : ($t?->name ?? $destination->slug);

        return view('frontend.destinations.show', [
            'destination' => $destination,
            'seo' => $seo,
            'translation' => $t,
            'tours' => $tours,
            'isToursFromRoute' => $isToursFromRoute,
            'breadcrumbs' => $breadcrumbs,
            'hreflangs' => $hreflangs,
            'schemas' => [
                $seoService->destinationSchema($destination, $locale, $tours),
                $seoService->breadcrumbSchema($breadcrumbs),
            ],
            'metaTitle' => $seo?->meta_title ?: $titlePrefix,
            'metaDescription' => $seo?->meta_description ?: ($t?->tagline ?? ''),
            'ogImage' => $seo?->og_image ?: $destination->image_path,
        ]);
    }
}
