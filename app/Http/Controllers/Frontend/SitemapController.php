<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $languages = site_cache()->languages();
        $tours = Tour::query()->where('is_active', true)->get(['slug', 'updated_at']);
        $destinations = cms_feature('module_destinations')
            ? Destination::query()->where('is_active', true)->get(['slug', 'updated_at'])
            : collect();
        $categories = Category::query()->where('is_active', true)->get(['slug', 'updated_at']);
        $posts = cms_feature('module_blog')
            ? BlogPost::query()->where('is_active', true)->get(['slug', 'updated_at'])
            : collect();

        $xml = view('frontend.sitemap', [
            'languages' => $languages,
            'tours' => $tours,
            'destinations' => $destinations,
            'categories' => $categories,
            'posts' => $posts,
        ])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /admin\n\nSitemap: ".url('/sitemap.xml')."\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
