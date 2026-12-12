<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tour;
use App\Services\SeoService;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(string $locale, string $slug, SeoService $seoService): View
    {
        $category = Category::query()
            ->with(['translations', 'seoMetas'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $tours = Tour::query()
            ->with(['translations', 'images', 'category.translations', 'departureDestination.translations'])
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->paginate(12);

        $t = $category->translate($locale);
        $seo = $category->seoForLocale($locale);
        $hreflangs = $seoService->hreflangLinks(fn (string $code): string => route('categories.show', ['locale' => $code, 'slug' => $category->slug]));
        $breadcrumbs = [
            ['name' => ui_label('home', 'Home', $locale), 'url' => route('home', ['locale' => $locale])],
            ['name' => $t?->name ?? $category->slug, 'url' => route('categories.show', ['locale' => $locale, 'slug' => $category->slug])],
        ];

        return view('frontend.categories.show', [
            'category' => $category,
            'translation' => $t,
            'tours' => $tours,
            'breadcrumbs' => $breadcrumbs,
            'hreflangs' => $hreflangs,
            'schemas' => [$seoService->breadcrumbSchema($breadcrumbs)],
            'metaTitle' => $seo?->meta_title ?: ($t?->name ?? $category->slug),
            'metaDescription' => $seo?->meta_description ?: ($t?->description ?? ''),
            'ogImage' => $seo?->og_image ?: $category->image_path,
        ]);
    }
}
