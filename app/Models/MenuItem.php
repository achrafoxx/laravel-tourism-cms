<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    use HasTranslations;

    protected $fillable = [
        'link_type',
        'route_name',
        'target_slug',
        'custom_url',
        'open_in_new_tab',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'open_in_new_tab' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (): void {
            site_cache()->forgetMenuItems();
        });
        static::deleted(function (): void {
            site_cache()->forgetMenuItems();
        });
    }

    public function translations(): HasMany
    {
        return $this->hasMany(MenuItemTranslation::class);
    }

    /**
     * Resolve the localized public URL for this header menu item.
     */
    public function resolveUrl(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();

        return match ($this->link_type) {
            'route' => $this->resolveNamedRoute($this->route_name, $locale),
            'page' => $this->resolvePageUrl($this->target_slug, $locale),
            'category' => $this->target_slug
                ? locale_route('categories.show', ['slug' => $this->target_slug], $locale)
                : locale_route('tours.index', [], $locale),
            'destination' => $this->target_slug
                ? locale_route('destinations.tours_from', ['slug' => $this->target_slug], $locale)
                : locale_route('destinations.index', [], $locale),
            'custom' => $this->resolveCustomUrl($locale),
            default => locale_route('home', [], $locale),
        };
    }

    /**
     * Respect global CMS module toggles if a menu link targets a toggleable section.
     */
    public function isVisibleByFeature(): bool
    {
        $route = $this->route_name;
        $slug = $this->target_slug;

        if ($route === 'pages.tailor_made' || $slug === 'tailor-made') {
            return cms_feature('module_tailor_made');
        }

        if ($route === 'destinations.index' || $slug === 'destinations' || $this->link_type === 'destination') {
            return cms_feature('module_destinations');
        }

        if ($route === 'blog.index' || $slug === 'blog') {
            return cms_feature('module_blog');
        }

        return true;
    }

    /**
     * Determine whether the current request matches this menu item.
     */
    public function isCurrentRoute(?string $locale = null): bool
    {
        $locale = $locale ?: app()->getLocale();
        $resolved = $this->resolveUrl($locale);

        return rtrim(url()->current(), '/') === rtrim(url($resolved), '/');
    }

    private function resolveNamedRoute(?string $routeName, string $locale): string
    {
        $allowed = [
            'home',
            'tours.index',
            'destinations.index',
            'blog.index',
            'pages.tailor_made',
            'pages.about',
            'pages.contact',
        ];

        if ($routeName && in_array($routeName, $allowed, true)) {
            return locale_route($routeName, [], $locale);
        }

        return locale_route('home', [], $locale);
    }

    private function resolvePageUrl(?string $slug, string $locale): string
    {
        return match ($slug) {
            'home' => locale_route('home', [], $locale),
            'tours' => locale_route('tours.index', [], $locale),
            'destinations' => locale_route('destinations.index', [], $locale),
            'tailor-made' => locale_route('pages.tailor_made', [], $locale),
            'about-us' => locale_route('pages.about', [], $locale),
            'contact-us' => locale_route('pages.contact', [], $locale),
            'blog' => locale_route('blog.index', [], $locale),
            default => locale_route('home', [], $locale),
        };
    }

    private function resolveCustomUrl(string $locale): string
    {
        $url = trim((string) $this->custom_url);
        if ($url === '') {
            return locale_route('home', [], $locale);
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '#')) {
            return $url;
        }

        return url('/'.ltrim(str_replace('{locale}', $locale, $url), '/'));
    }
}
