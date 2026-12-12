<?php

namespace App\Services;

use App\Models\Category;
use App\Models\CategoryTranslation;
use App\Models\Currency;
use App\Models\Destination;
use App\Models\DestinationTranslation;
use App\Models\HeroSlide;
use App\Models\HeroSlideTranslation;
use App\Models\HomepageSection;
use App\Models\HomepageSectionTranslation;
use App\Models\Language;
use App\Models\MenuItem;
use App\Models\MenuItemTranslation;
use App\Models\Page;
use App\Models\PageTranslation;
use App\Models\Setting;
use App\Models\SocialLink;
use App\Models\UiTranslation;
use Closure;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class SiteCacheService
{
    /**
     * @return array<string, mixed>
     */
    public function settings(): array
    {
        return $this->rememberSafeArray('cms.settings', function (): array {
            return Setting::query()->pluck('value', 'key')->toArray();
        });
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        $settings = $this->settings();

        return $settings[$key] ?? $default;
    }

    public function featureEnabled(string $featureKey, bool $default = true): bool
    {
        $val = $this->setting($featureKey, $default ? '1' : '0');

        return filter_var($val, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * @return Collection<int, Language>
     */
    public function languages(): Collection
    {
        return $this->rememberHydratedCollection(
            'cms.languages.active',
            Language::class,
            static fn (): EloquentCollection => Language::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        );
    }

    /**
     * @return Collection<int, Currency>
     */
    public function currencies(): Collection
    {
        return $this->rememberHydratedCollection(
            'cms.currencies.active',
            Currency::class,
            static fn (): EloquentCollection => Currency::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        );
    }

    /**
     * @return Collection<int, SocialLink>
     */
    public function socialLinks(): Collection
    {
        return $this->rememberHydratedCollection(
            'cms.social_links.active',
            SocialLink::class,
            static fn (): EloquentCollection => SocialLink::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        );
    }

    /**
     * @return Collection<int, Category>
     */
    public function headerCategories(): Collection
    {
        return $this->rememberHydratedCollection(
            'cms.categories.header',
            Category::class,
            static fn (): EloquentCollection => Category::query()
                ->with('translations')
                ->where('is_active', true)
                ->where('show_in_header', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            CategoryTranslation::class,
        );
    }

    /**
     * @return Collection<int, Destination>
     */
    public function destinations(): Collection
    {
        return $this->rememberHydratedCollection(
            'cms.destinations.active',
            Destination::class,
            static fn (): EloquentCollection => Destination::query()
                ->with('translations')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            DestinationTranslation::class,
        );
    }

    /**
     * @return Collection<int, HomepageSection>
     */
    public function homepageSections(): Collection
    {
        return $this->rememberHydratedCollection(
            'cms.homepage_sections.active',
            HomepageSection::class,
            static fn (): EloquentCollection => HomepageSection::query()
                ->with('translations')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            HomepageSectionTranslation::class,
        );
    }

    /**
     * @return Collection<int, HeroSlide>
     */
    public function heroSlides(): Collection
    {
        return $this->rememberHydratedCollection(
            'cms.hero_slides.active',
            HeroSlide::class,
            static fn (): EloquentCollection => HeroSlide::query()
                ->with('translations')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            HeroSlideTranslation::class,
        );
    }

    /**
     * @return Collection<string, Page>
     */
    public function pages(): Collection
    {
        return $this->rememberHydratedCollection(
            'cms.pages.all',
            Page::class,
            static fn (): EloquentCollection => Page::query()
                ->with('translations')
                ->where('is_active', true)
                ->get(),
            PageTranslation::class,
        )->keyBy('slug');
    }

    /**
     * @return Collection<int, MenuItem>
     */
    public function menuItems(): Collection
    {
        return $this->rememberHydratedCollection(
            'cms.menu_items.active',
            MenuItem::class,
            static fn (): EloquentCollection => MenuItem::query()
                ->with('translations')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            MenuItemTranslation::class,
        );
    }

    /**
     * @return array<string, string>
     */
    public function uiTranslations(string $locale): array
    {
        return $this->rememberSafeArray("cms.ui_translations.{$locale}", function () use ($locale): array {
            return UiTranslation::query()
                ->where('locale', $locale)
                ->pluck('value', 'key')
                ->toArray();
        });
    }

    public function ui(string $key, ?string $default = null, ?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $translations = $this->uiTranslations($locale);

        if (isset($translations[$key]) && $translations[$key] !== '') {
            return $translations[$key];
        }

        if ($locale !== 'en') {
            $english = $this->uiTranslations('en');
            if (isset($english[$key]) && $english[$key] !== '') {
                return $english[$key];
            }
        }

        return $default ?? str_replace('_', ' ', ucfirst($key));
    }

    public function forgetSettings(): void
    {
        Cache::forget('cms.settings');
    }

    public function forgetLanguages(): void
    {
        Cache::forget('cms.languages.active');
    }

    public function forgetCurrencies(): void
    {
        Cache::forget('cms.currencies.active');
    }

    public function forgetSocialLinks(): void
    {
        Cache::forget('cms.social_links.active');
    }

    public function forgetCategories(): void
    {
        Cache::forget('cms.categories.header');
    }

    public function forgetDestinations(): void
    {
        Cache::forget('cms.destinations.active');
    }

    public function forgetHomepageSections(): void
    {
        Cache::forget('cms.homepage_sections.active');
    }

    public function forgetMenuItems(): void
    {
        Cache::forget('cms.menu_items.active');
    }

    public function forgetUiTranslations(?string $locale = null): void
    {
        if ($locale) {
            Cache::forget("cms.ui_translations.{$locale}");

            return;
        }

        foreach (Language::query()->pluck('code') as $code) {
            Cache::forget("cms.ui_translations.{$code}");
        }
        Cache::forget('cms.ui_translations.en');
    }

    public function clearAll(): void
    {
        $this->forgetSettings();
        $this->forgetLanguages();
        $this->forgetCurrencies();
        $this->forgetSocialLinks();
        $this->forgetCategories();
        $this->forgetDestinations();
        $this->forgetHomepageSections();
        $this->forgetMenuItems();
        $this->forgetUiTranslations();
        Cache::forget('cms.pages.all');
        Cache::forget('cms.hero_slides.active');
    }

    /**
     * Cache associative arrays safely, automatically evicting corrupted or incomplete-class entries.
     *
     * @param  Closure(): array<string, mixed>  $resolver
     * @return array<string, mixed>
     */
    private function rememberSafeArray(string $key, Closure $resolver): array
    {
        $cached = Cache::get($key);

        if (! is_array($cached) || $this->containsObject($cached)) {
            Cache::forget($key);
            $fresh = $resolver();
            Cache::forever($key, $fresh);

            return $fresh;
        }

        return $cached;
    }

    /**
     * Store Eloquent collections as plain attribute arrays so unserialize() never fails
     * when `cache.serializable_classes` is false, then re-hydrate models cleanly.
     *
     * @template TModel of Model
     *
     * @param  class-string<TModel>  $modelClass
     * @param  Closure(): EloquentCollection<int, TModel>  $resolver
     * @param  class-string<Model>|null  $translationClass
     * @return EloquentCollection<int, TModel>
     */
    private function rememberHydratedCollection(
        string $key,
        string $modelClass,
        Closure $resolver,
        ?string $translationClass = null,
    ): EloquentCollection {
        $cached = Cache::get($key);

        if (! $this->isValidHydratedPayload($cached)) {
            Cache::forget($key);
            $fresh = $resolver();

            $payload = $fresh->map(function (Model $model) use ($translationClass): array {
                $entry = ['attributes' => $model->getAttributes()];
                if ($translationClass !== null && $model->relationLoaded('translations')) {
                    $entry['translations'] = $model->getRelation('translations')
                        ->map(static fn (Model $translation): array => $translation->getAttributes())
                        ->values()
                        ->all();
                }

                return $entry;
            })->values()->all();

            Cache::forever($key, $payload);

            return $fresh;
        }

        /** @var EloquentCollection<int, TModel> $models */
        $models = $modelClass::hydrate(
            array_map(static fn (array $entry): array => $entry['attributes'], $cached),
        );

        if ($translationClass !== null) {
            foreach ($models->values() as $index => $model) {
                $translationRows = $cached[$index]['translations'] ?? [];
                $model->setRelation('translations', $translationClass::hydrate($translationRows));
            }
        }

        return $models;
    }

    private function isValidHydratedPayload(mixed $cached): bool
    {
        if (! is_array($cached) || $this->containsObject($cached)) {
            return false;
        }

        foreach ($cached as $entry) {
            if (! is_array($entry) || ! isset($entry['attributes']) || ! is_array($entry['attributes'])) {
                return false;
            }
            if (isset($entry['translations']) && ! is_array($entry['translations'])) {
                return false;
            }
        }

        return true;
    }

    private function containsObject(array $data): bool
    {
        foreach ($data as $value) {
            if (is_object($value)) {
                return true;
            }
            if (is_array($value) && $this->containsObject($value)) {
                return true;
            }
        }

        return false;
    }
}
