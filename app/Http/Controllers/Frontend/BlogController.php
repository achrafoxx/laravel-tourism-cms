<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Page;
use App\Models\Tour;
use App\Services\SeoService;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(string $locale, SeoService $seoService): View
    {
        abort_unless(cms_feature('module_blog'), 404);

        $posts = BlogPost::query()
            ->with('translations')
            ->where('is_active', true)
            ->orderByDesc('published_at')
            ->paginate(9);

        $page = Page::query()->with(['translations', 'seoMetas'])->where('slug', 'blog')->first();
        $seo = $page?->seoForLocale($locale);
        $hreflangs = $seoService->hreflangLinks(fn (string $code): string => route('blog.index', ['locale' => $code]));
        $breadcrumbs = [
            ['name' => ui_label('home', 'Home', $locale), 'url' => route('home', ['locale' => $locale])],
            ['name' => ui_label('blog', 'Travel Blog', $locale), 'url' => route('blog.index', ['locale' => $locale])],
        ];

        return view('frontend.blog.index', [
            'posts' => $posts,
            'page' => $page,
            'hreflangs' => $hreflangs,
            'schemas' => [$seoService->breadcrumbSchema($breadcrumbs)],
            'metaTitle' => $seo?->meta_title ?: ($page?->tField('banner_title', 'Travel Blog', $locale)),
            'metaDescription' => $seo?->meta_description ?: ($page?->tField('banner_subtitle', '', $locale)),
            'ogImage' => $seo?->og_image ?: $page?->banner_image,
        ]);
    }

    public function show(string $locale, string $slug, SeoService $seoService): View
    {
        abort_unless(cms_feature('module_blog'), 404);

        $post = BlogPost::query()
            ->with(['translations', 'seoMetas'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $t = $post->translate($locale);
        $seo = $post->seoForLocale($locale);

        $featuredTours = Tour::query()
            ->with(['translations', 'images', 'departureDestination.translations'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->take(3)
            ->get();

        $breadcrumbs = [
            ['name' => ui_label('home', 'Home', $locale), 'url' => route('home', ['locale' => $locale])],
            ['name' => ui_label('blog', 'Travel Blog', $locale), 'url' => route('blog.index', ['locale' => $locale])],
            ['name' => $t?->title ?? $post->slug, 'url' => route('blog.show', ['locale' => $locale, 'slug' => $post->slug])],
        ];

        $hreflangs = $seoService->hreflangLinks(fn (string $code): string => route('blog.show', ['locale' => $code, 'slug' => $post->slug]));

        return view('frontend.blog.show', [
            'post' => $post,
            'seo' => $seo,
            'translation' => $t,
            'featuredTours' => $featuredTours,
            'breadcrumbs' => $breadcrumbs,
            'hreflangs' => $hreflangs,
            'schemas' => [
                $seoService->blogPostingSchema($post, $locale),
                $seoService->breadcrumbSchema($breadcrumbs),
            ],
            'metaTitle' => $seo?->meta_title ?: ($t?->title ?? $post->slug),
            'metaDescription' => $seo?->meta_description ?: ($t?->excerpt ?? ''),
            'ogImage' => $seo?->og_image ?: $post->image_path,
        ]);
    }
}
