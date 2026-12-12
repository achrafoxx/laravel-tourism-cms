<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $currentLocale ?? app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteName = $cmsSettings['site_name'] ?? 'Morocco Tours';
        $primaryColor = $cmsSettings['color_primary'] ?? '#B45309';
        $secondaryColor = $cmsSettings['color_secondary'] ?? '#0F172A';
        $accentColor = $cmsSettings['color_accent'] ?? '#0D9488';
        $resolvedTitle = $metaTitle ?? $siteName;
        $resolvedDesc = $metaDescription ?? ($cmsSettings['site_tagline'] ?? '');
        $resolvedOg = !empty($ogImage)
            ? webp_url($ogImage)
            : (!empty($cmsSettings['default_og_image']) ? webp_url($cmsSettings['default_og_image']) : '');
        $faviconUrl = !empty($cmsSettings['favicon']) ? webp_url($cmsSettings['favicon']) : '';
        $whatsappClean = preg_replace('/[^0-9]/', '', (string) ($cmsSettings['whatsapp_number'] ?? ''));
    @endphp

    <title>{{ $resolvedTitle }}</title>
    @if($resolvedDesc)
        <meta name="description" content="{{ $resolvedDesc }}">
    @endif
    <meta name="robots" content="{{ $robotsMeta ?? 'index,follow' }}">
    <link rel="canonical" href="{{ $canonicalUrl ?? url()->current() }}">

    @if($faviconUrl)
        <link rel="icon" type="image/webp" href="{{ $faviconUrl }}">
    @endif

    <!-- Luxury Typography: Editorial Serif (Playfair Display) + Geometric Sans (Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @foreach($hreflangs ?? [] as $hl)
        <link rel="alternate" hreflang="{{ $hl['locale'] }}" href="{{ $hl['url'] }}">
    @endforeach
    @if(!empty($hreflangs))
        <link rel="alternate" hreflang="x-default" href="{{ $hreflangs[0]['url'] }}">
    @endif

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $resolvedTitle }}">
    <meta property="og:description" content="{{ $resolvedDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($resolvedOg)
        <meta property="og:image" content="{{ $resolvedOg }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $resolvedTitle }}">
    <meta name="twitter:description" content="{{ $resolvedDesc }}">

    <style>
        :root {
            --theme-primary: {{ $primaryColor }};
            --theme-secondary: {{ $secondaryColor }};
            --theme-accent: {{ $accentColor }};
        }
    </style>

    @php
        $currencyPayload = $activeCurrencies->map(fn ($c) => [
            'code' => $c->code,
            'symbol' => $c->symbol,
            'exchange_rate' => (float) $c->exchange_rate,
            'is_default' => (bool) $c->is_default,
        ])->values()->all();
    @endphp
    <script>
        window.__CMS_CURRENCIES__ = @json($currencyPayload);
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $seoService = app(\App\Services\SeoService::class);
        $seoMetaObj = $seo ?? null;
        $ratingVal = $seoMetaObj ? $seoMetaObj->resolvedRatingValue($tour ?? null) : (float) ($cmsSettings['schema_rating_value'] ?? 4.9);
        $ratingCnt = $seoMetaObj ? $seoMetaObj->resolvedRatingCount($tour ?? null) : (int) ($cmsSettings['schema_rating_count'] ?? 64);
        $pageContext = [
            'site_name' => $cmsSettings['schema_agency_name'] ?? ($cmsSettings['site_name'] ?? 'Atlas & Sahara Expeditions'),
            'page_title' => $metaTitle ?? ($cmsSettings['site_name'] ?? 'Morocco Tours'),
            'page_description' => $metaDescription ?? '',
            'current_url' => url()->current(),
            'rating_value' => $ratingVal,
            'rating_count' => $ratingCnt,
        ];
        $customPageSchema = !empty($seoMetaObj?->custom_schema_json) ? trim($seoMetaObj->custom_schema_json) : null;
        $globalHeadScripts = !empty($cmsSettings['custom_head_scripts']) ? trim($cmsSettings['custom_head_scripts']) : null;
    @endphp

    @if($customPageSchema)
        {!! $seoService->formatCustomSchemaScript($customPageSchema, $pageContext) !!}
    @else
        @foreach($schemas ?? [] as $schema)
            <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endforeach
    @endif

    @if($globalHeadScripts)
        {!! $seoService->interpolatePlaceholders($globalHeadScripts, $pageContext) !!}
    @endif
    @stack('head')
</head>
<body class="bg-white text-slate-900 antialiased selection:bg-amber-100 selection:text-amber-900">
    <!-- Top Utility Bar -->
    <div class="text-xs text-slate-200 border-b border-white/10" style="background-color: var(--theme-secondary);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4 truncate">
                @if(!empty($cmsSettings['contact_phone']))
                    <a href="tel:{{ $cmsSettings['contact_phone'] }}" class="hover:text-white flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span>{{ $cmsSettings['contact_phone'] }}</span>
                    </a>
                @endif
                @if(!empty($cmsSettings['contact_email']))
                    <a href="mailto:{{ $cmsSettings['contact_email'] }}" class="hidden sm:flex items-center gap-1.5 hover:text-white">
                        <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <span>{{ $cmsSettings['contact_email'] }}</span>
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <!-- Dynamic Social Links -->
                @if($socialLinks->isNotEmpty())
                    <div class="hidden md:flex items-center gap-2.5 pr-3 border-r border-white/15">
                        @foreach($socialLinks as $sLink)
                            <a href="{{ $sLink->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $sLink->platform_name }}" class="text-slate-300 hover:text-white transition-colors">
                                <x-social-icon :link="$sLink" class="w-3.5 h-3.5" />
                            </a>
                        @endforeach
                    </div>
                @endif

                <!-- Currency Switcher -->
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open" @click.outside="open = false" class="flex items-center gap-1 font-semibold hover:text-white active:scale-95 transition-all cursor-pointer">
                        <span x-text="$store.currency.code">USD</span>
                        <svg class="w-3 h-3 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <div
                        x-show="open"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                        x-cloak
                        class="absolute right-0 mt-1.5 w-32 bg-white text-slate-800 rounded-xl shadow-xl border border-slate-200 py-1.5 z-50"
                    >
                        @foreach($activeCurrencies as $curr)
                            <button type="button" @click="$store.currency.set('{{ $curr->code }}'); open = false" class="w-full px-3 py-1.5 text-left text-xs hover:bg-amber-50/70 flex items-center justify-between transition-colors cursor-pointer" :class="$store.currency.code === '{{ $curr->code }}' ? 'font-bold text-amber-700 bg-amber-50/60' : ''">
                                <span class="font-semibold">{{ $curr->code }}</span>
                                <span class="text-slate-500">{{ $curr->symbol }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Language Switcher -->
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open" @click.outside="open = false" class="flex items-center gap-1 font-semibold uppercase hover:text-white active:scale-95 transition-all cursor-pointer">
                        <span>{{ $currentLocale }}</span>
                        <svg class="w-3 h-3 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <div
                        x-show="open"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                        x-cloak
                        class="absolute right-0 mt-1.5 w-44 bg-white text-slate-800 rounded-xl shadow-xl border border-slate-200 py-1.5 z-50"
                    >
                        @foreach($activeLanguages as $lang)
                            @php
                                $targetUrl = collect($hreflangs ?? [])->firstWhere('locale', $lang->code)['url']
                                    ?? route('home', ['locale' => $lang->code]);
                            @endphp
                            <a href="{{ $targetUrl }}" class="flex items-center justify-between px-3.5 py-2 text-xs hover:bg-amber-50/70 transition-colors {{ $lang->code === $currentLocale ? 'font-bold text-amber-700 bg-amber-50/60' : '' }}">
                                <span>{{ $lang->native_name }}</span>
                                <span class="text-[10px] font-bold uppercase text-slate-400">{{ $lang->code }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Sticky Header -->
    <header x-data="{ mobileOpen: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-6">
            <!-- Dynamic Desktop & Mobile Logo -->
            <a href="{{ locale_route('home') }}" class="shrink-0 flex items-center gap-2 transition-transform duration-200 hover:opacity-90">
                @if(!empty($cmsSettings['logo_main']))
                    <img
                        src="{{ webp_url($cmsSettings['logo_main']) }}"
                        alt="{{ $siteName }}"
                        title="{{ $siteName }}"
                        width="{{ $cmsSettings['logo_main_width'] ?? 180 }}"
                        height="{{ $cmsSettings['logo_main_height'] ?? 48 }}"
                        class="hidden md:block object-contain"
                        style="width: {{ $cmsSettings['logo_main_width'] ?? 180 }}px; height: {{ $cmsSettings['logo_main_height'] ?? 48 }}px;"
                    >
                    <img
                        src="{{ webp_url($cmsSettings['logo_main']) }}"
                        alt="{{ $siteName }}"
                        title="{{ $siteName }}"
                        width="{{ $cmsSettings['logo_mobile_width'] ?? 140 }}"
                        height="{{ $cmsSettings['logo_mobile_height'] ?? 38 }}"
                        class="md:hidden object-contain"
                        style="width: {{ $cmsSettings['logo_mobile_width'] ?? 140 }}px; height: {{ $cmsSettings['logo_mobile_height'] ?? 38 }}px;"
                    >
                @else
                    <span class="font-display text-2xl font-extrabold tracking-tight whitespace-nowrap" style="color: var(--theme-secondary);">{{ $siteName }}</span>
                @endif
            </a>

            <!-- Desktop Dynamic Menu (Controlled from Dashboard -> Header Menu) -->
            <nav class="hidden lg:flex items-center justify-center gap-8 text-sm font-medium text-slate-700">
                @foreach($headerMenuItems as $menuItem)
                    @if($menuItem->isVisibleByFeature())
                        @php
                            $itemUrl = $menuItem->resolveUrl($currentLocale);
                            $isCurrent = $menuItem->isCurrentRoute($currentLocale);
                        @endphp
                        <a
                            href="{{ $itemUrl }}"
                            @if($menuItem->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                            class="group relative py-2 text-sm font-medium tracking-tight whitespace-nowrap shrink-0 transition-colors duration-200 {{ $isCurrent ? 'text-amber-800 font-bold' : 'text-slate-700 hover:text-amber-700' }}"
                        >
                            <span>{{ $menuItem->tField('label', 'Link', $currentLocale) }}</span>
                            <span class="absolute bottom-0 left-0 h-0.5 rounded-full transition-all duration-300 {{ $isCurrent ? 'w-full' : 'w-0 group-hover:w-full' }}" style="background: linear-gradient(90deg, var(--theme-primary), #D97706);"></span>
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="flex items-center gap-3 shrink-0">
                @if(cms_feature('module_tailor_made'))
                    <a href="{{ locale_route('pages.tailor_made') }}" class="group hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-amber-900/15 hover:shadow-xl hover:shadow-amber-900/25 hover:-translate-y-0.5 hover:brightness-105 active:scale-95 transition-all duration-300 whitespace-nowrap shrink-0" style="background: linear-gradient(135deg, var(--theme-primary) 0%, #D97706 100%);">
                        <span>{{ ui_label('plan_my_trip', 'Plan My Trip') }}</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                @endif

                <button type="button" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 active:scale-95 transition-all cursor-pointer" aria-label="Toggle Menu">
                    <svg class="w-6 h-6 transition-transform duration-500 ease-in-out" :class="mobileOpen ? 'rotate-90 text-[var(--color-primary)]' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path x-show="!mobileOpen" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileOpen" x-cloak d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Smooth 500ms Mobile Drawer -->
        <div
            class="lg:hidden grid transition-all duration-500 ease-in-out border-t border-slate-200/80 bg-white/95 backdrop-blur-md"
            :class="mobileOpen ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
        >
            <div class="overflow-hidden">
                <div class="px-4 py-4 space-y-1.5 text-sm font-semibold">
                    @foreach($headerMenuItems as $menuItem)
                        @if($menuItem->isVisibleByFeature())
                            @php
                                $itemUrl = $menuItem->resolveUrl($currentLocale);
                                $isCurrent = $menuItem->isCurrentRoute($currentLocale);
                            @endphp
                            <a
                                href="{{ $itemUrl }}"
                                @if($menuItem->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                                class="block px-3 py-2.5 rounded-xl transition-colors {{ $isCurrent ? 'bg-amber-50 text-amber-800 font-bold' : 'text-slate-800 hover:bg-slate-50' }}"
                            >
                                {{ $menuItem->tField('label', 'Link', $currentLocale) }}
                            </a>
                        @endif
                    @endforeach
                    @if(cms_feature('module_tailor_made'))
                        <a href="{{ locale_route('pages.tailor_made') }}" class="block mt-2 text-center px-4 py-2.5 rounded-xl font-bold text-white shadow-sm active:scale-95 transition-transform" style="background-color: var(--theme-primary);">
                            {{ ui_label('plan_my_trip', 'Plan My Trip') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    @if(session('booking_success'))
        <div class="bg-emerald-600 text-white text-sm font-medium py-3 px-4 text-center">
            {{ session('booking_success') }}
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-slate-300 pt-14 pb-8" style="background-color: var(--theme-secondary);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-white/10">
                <div>
                    @if(!empty($cmsSettings['logo_footer']))
                        <img
                            src="{{ webp_url($cmsSettings['logo_footer']) }}"
                            alt="{{ $siteName }}"
                            title="{{ $siteName }}"
                            width="{{ $cmsSettings['logo_footer_width'] ?? 180 }}"
                            height="{{ $cmsSettings['logo_footer_height'] ?? 48 }}"
                            loading="lazy"
                            class="mb-4 object-contain"
                            style="width: {{ $cmsSettings['logo_footer_width'] ?? 180 }}px; height: {{ $cmsSettings['logo_footer_height'] ?? 48 }}px;"
                        >
                    @else
                        <h3 class="text-xl font-bold text-white mb-4">{{ $siteName }}</h3>
                    @endif
                    <p class="text-sm text-slate-400 leading-relaxed mb-5">{{ $cmsSettings['footer_about'] ?? '' }}</p>
                    @if($socialLinks->isNotEmpty())
                        <div class="flex items-center gap-3">
                            @foreach($socialLinks as $sLink)
                                <a href="{{ $sLink->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $sLink->platform_name }}" class="w-9 h-9 rounded-full bg-white/10 hover:bg-amber-600 flex items-center justify-center text-white transition-colors">
                                    <x-social-icon :link="$sLink" class="w-4 h-4" />
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">{{ ui_label('quick_links', 'Quick Links') }}</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ locale_route('tours.index') }}" class="hover:text-white">{{ ui_label('tours', 'All Tours') }}</a></li>
                        @if(cms_feature('module_tailor_made'))
                            <li><a href="{{ locale_route('pages.tailor_made') }}" class="hover:text-white">{{ ui_label('tailor_made', 'Tailor-Made') }}</a></li>
                        @endif
                        @if(cms_feature('module_blog'))
                            <li><a href="{{ locale_route('blog.index') }}" class="hover:text-white">{{ ui_label('blog', 'Travel Blog') }}</a></li>
                        @endif
                        <li><a href="{{ locale_route('pages.about') }}" class="hover:text-white">{{ ui_label('about', 'About Us') }}</a></li>
                        <li><a href="{{ locale_route('pages.contact') }}" class="hover:text-white">{{ ui_label('contact', 'Contact') }}</a></li>
                    </ul>
                </div>

                @if(cms_feature('module_destinations'))
                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">{{ ui_label('top_destinations', 'Top Destinations') }}</h4>
                        <ul class="space-y-2.5 text-sm">
                            @foreach(site_cache()->destinations()->take(6) as $dest)
                                <li>
                                    <a href="{{ locale_route('destinations.tours_from', ['slug' => $dest->slug]) }}" class="hover:text-white">
                                        {{ ui_label('departure_from', 'Tours from') }} {{ $dest->tField('name') }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">{{ ui_label('contact_us', 'Contact Us') }}</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        @if(!empty($cmsSettings['office_address']))
                            <li>{{ $cmsSettings['office_address'] }}</li>
                        @endif
                        @if(!empty($cmsSettings['contact_phone']))
                            <li><a href="tel:{{ $cmsSettings['contact_phone'] }}" class="hover:text-white">{{ $cmsSettings['contact_phone'] }}</a></li>
                        @endif
                        @if(!empty($cmsSettings['contact_email']))
                            <li><a href="mailto:{{ $cmsSettings['contact_email'] }}" class="hover:text-white">{{ $cmsSettings['contact_email'] }}</a></li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <p>{{ $cmsSettings['footer_copyright'] ?? '' }}</p>
                @php
                    $termsPage = site_cache()->pages()->firstWhere('slug', 'terms-of-use');
                    $privacyPage = site_cache()->pages()->firstWhere('slug', 'privacy-policy');
                    $termsTrans = $termsPage?->translate($currentLocale);
                    $privacyTrans = $privacyPage?->translate($currentLocale);
                    $hasTerms = $termsPage && $termsPage->is_active && !empty(trim(strip_tags($termsTrans?->content ?? '')));
                    $hasPrivacy = $privacyPage && $privacyPage->is_active && !empty(trim(strip_tags($privacyTrans?->content ?? '')));
                @endphp
                <div class="flex flex-wrap items-center gap-4">
                    @if($hasTerms)
                        <a href="{{ locale_route('pages.terms') }}" class="hover:text-white transition-colors">
                            {{ $termsTrans?->banner_title ?: ui_label('terms_of_use', 'Terms of Use') }}
                        </a>
                    @endif
                    @if($hasPrivacy)
                        <a href="{{ locale_route('pages.privacy') }}" class="hover:text-white transition-colors">
                            {{ $privacyTrans?->banner_title ?: ui_label('privacy_policy', 'Privacy Policy') }}
                        </a>
                    @endif
                    <a href="{{ url('/sitemap.xml') }}" class="hover:text-white">Sitemap</a>
                    <a href="{{ route('admin.login') }}" class="hover:text-white">Agency Admin</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Concierge Button -->
    @if($whatsappClean)
        <a
            href="https://wa.me/{{ $whatsappClean }}?text={{ urlencode('Hello! I would like information about your Morocco tours.') }}"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="WhatsApp Concierge"
            class="fixed bottom-5 right-5 z-40 w-14 h-14 rounded-full bg-[#25D366] text-white shadow-xl hover:scale-105 transition-transform flex items-center justify-center"
        >
            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.031-1.313-5-4.375-5.156-4.578-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375h.578c.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.422-.469.563-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438z"/></svg>
        </a>
    @endif

    @stack('scripts')
</body>
</html>
