<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\SeoService;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(string $locale, SeoService $seoService): View
    {
        return $this->renderPage('about-us', 'frontend.pages.about', 'pages.about', $locale, $seoService);
    }

    public function tailorMade(string $locale, SeoService $seoService): View
    {
        abort_unless(cms_feature('module_tailor_made'), 404);

        return $this->renderPage('tailor-made', 'frontend.pages.tailor_made', 'pages.tailor_made', $locale, $seoService, [
            'destinations' => site_cache()->destinations(),
        ]);
    }

    public function contact(string $locale, SeoService $seoService): View
    {
        return $this->renderPage('contact-us', 'frontend.pages.contact', 'pages.contact', $locale, $seoService);
    }

    public function terms(string $locale, SeoService $seoService): View
    {
        return $this->renderPage('terms-of-use', 'frontend.pages.legal', 'pages.terms', $locale, $seoService);
    }

    public function privacy(string $locale, SeoService $seoService): View
    {
        return $this->renderPage('privacy-policy', 'frontend.pages.legal', 'pages.privacy', $locale, $seoService);
    }

    private function renderPage(
        string $slug,
        string $viewName,
        string $routeName,
        string $locale,
        SeoService $seoService,
        array $extra = [],
    ): View {
        $page = Page::query()
            ->with(['translations', 'seoMetas'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $t = $page->translate($locale);
        $seo = $page->seoForLocale($locale);
        $hreflangs = $seoService->hreflangLinks(fn (string $code): string => route($routeName, ['locale' => $code]));
        $breadcrumbs = [
            ['name' => ui_label('home', 'Home', $locale), 'url' => route('home', ['locale' => $locale])],
            ['name' => $t?->banner_title ?? $page->slug, 'url' => route($routeName, ['locale' => $locale])],
        ];

        return view($viewName, array_merge([
            'page' => $page,
            'seo' => $seo,
            'translation' => $t,
            'breadcrumbs' => $breadcrumbs,
            'hreflangs' => $hreflangs,
            'schemas' => [$seoService->breadcrumbSchema($breadcrumbs)],
            'metaTitle' => $seo?->meta_title ?: ($t?->banner_title ?? $page->slug),
            'metaDescription' => $seo?->meta_description ?: ($t?->banner_subtitle ?? ''),
            'ogImage' => $seo?->og_image ?: $page->banner_image,
        ], $extra));
    }
}
