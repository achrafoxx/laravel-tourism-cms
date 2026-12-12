<?php

use App\Services\ImageOptimizationService;
use App\Services\SiteCacheService;

if (! function_exists('site_cache')) {
    function site_cache(): SiteCacheService
    {
        return app(SiteCacheService::class);
    }
}

if (! function_exists('cms_setting')) {
    function cms_setting(string $key, mixed $default = null): mixed
    {
        return site_cache()->setting($key, $default);
    }
}

if (! function_exists('cms_feature')) {
    function cms_feature(string $key, bool $default = true): bool
    {
        return site_cache()->featureEnabled($key, $default);
    }
}

if (! function_exists('ui_label')) {
    function ui_label(string $key, ?string $default = null, ?string $locale = null): string
    {
        return site_cache()->ui($key, $default, $locale);
    }
}

if (! function_exists('webp_url')) {
    function webp_url(?string $path, string $variant = 'large'): string
    {
        return ImageOptimizationService::variantUrl($path, $variant);
    }
}

if (! function_exists('locale_route')) {
    function locale_route(string $name, array $parameters = [], ?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $parameters = array_merge(['locale' => $locale], $parameters);

        return route($name, $parameters);
    }
}

if (! function_exists('clean_html')) {
    function clean_html(?string $html): string
    {
        return \App\Services\HtmlSanitizer::clean($html);
    }
}

if (! function_exists('clean_whatsapp_link')) {
    function clean_whatsapp_link(?string $number, string $message = ''): string
    {
        $clean = preg_replace('/[^0-9]/', '', (string) $number);
        if (! $clean) {
            return '#';
        }
        $query = $message !== '' ? '?text='.urlencode($message) : '';

        return 'https://wa.me/'.$clean.$query;
    }
}
