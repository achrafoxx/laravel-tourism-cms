<?php

namespace App\Providers;

use App\Services\ImageOptimizationService;
use App\Services\SeoService;
use App\Services\SiteCacheService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SiteCacheService::class);
        $this->app->singleton(ImageOptimizationService::class);
        $this->app->singleton(SeoService::class);
    }

    public function boot(): void
    {
        View::composer(['layouts.frontend', 'frontend.*'], function ($view): void {
            $cache = site_cache();

            $view->with([
                'cmsSettings' => $cache->settings(),
                'activeLanguages' => $cache->languages(),
                'activeCurrencies' => $cache->currencies(),
                'socialLinks' => $cache->socialLinks(),
                'headerCategories' => $cache->headerCategories(),
                'headerMenuItems' => $cache->menuItems(),
                'cmsPages' => $cache->pages(),
                'currentLocale' => app()->getLocale(),
            ]);
        });
    }
}
