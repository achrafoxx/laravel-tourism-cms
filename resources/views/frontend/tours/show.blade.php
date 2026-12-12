@extends('layouts.frontend')

@section('content')
    @php
        $images = $tour->images;
        $whatsappClean = preg_replace('/[^0-9]/', '', (string) ($cmsSettings['whatsapp_number'] ?? ''));
        $waText = urlencode("Hello! I am interested in booking the tour: " . ($translation?->title ?? $tour->slug) . " (" . route('tours.show', ['locale' => $currentLocale, 'slug' => $tour->slug]) . ")");
        $tiersJson = $tour->pricingTiers->map(fn ($t) => ['min' => $t->min_people, 'max' => $t->max_people, 'price' => (float) $t->price_per_person_usd, 'label' => $t->label])->values();
    @endphp

    <!-- Breadcrumb Bar -->
    <div class="bg-slate-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 text-xs text-slate-500 flex flex-wrap items-center gap-2">
            @foreach($breadcrumbs as $idx => $bc)
                @if($idx > 0) <span>/</span> @endif
                @if($idx < count($breadcrumbs) - 1)
                    <a href="{{ $bc['url'] }}" class="hover:text-slate-900">{{ $bc['name'] }}</a>
                @else
                    <span class="text-slate-900 font-semibold truncate">{{ $bc['name'] }}</span>
                @endif
            @endforeach
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
        <!-- Title Header -->
        <div class="mb-6">
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="px-3 py-1 rounded-full text-xs font-bold text-white" style="background-color: var(--theme-primary);">
                    {{ $tour->duration_days }} {{ ui_label('days', 'Days') }} / {{ $tour->duration_nights }} {{ ui_label('nights', 'Nights') }}
                </span>
                @if($tour->category)
                    <a href="{{ locale_route('categories.show', ['slug' => $tour->category->slug]) }}" class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200">
                        {{ $tour->category->tField('name') }}
                    </a>
                @endif
                @php
                    $effectiveRating = $seo ? $seo->resolvedRatingValue($tour) : round((float) ($tour->rating_avg ?: 4.9), 1);
                    $effectiveReviewCount = $seo ? $seo->resolvedRatingCount($tour) : (int) ($tour->review_count ?: 64);
                    $showRatingSnippet = $seo ? (bool) $seo->enable_rating_snippet : true;
                @endphp
                @if($showRatingSnippet)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200 shadow-xs">
                        <span class="text-amber-500 font-bold">&#9733;</span>
                        <span class="font-extrabold">{{ number_format($effectiveRating, 1) }}</span>
                        <span class="text-amber-400">/ 5</span>
                        <span class="text-amber-300">•</span>
                        <span class="text-amber-700">({{ $effectiveReviewCount }} {{ ui_label('reviews', 'Reviews') }})</span>
                    </span>
                @endif
            </div>
            <h1 class="font-display text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight mb-3">{{ $translation?->title ?? $tour->slug }}</h1>
            @if($translation?->subtitle)
                <p class="text-base sm:text-xl text-slate-600 leading-relaxed font-light">{{ $translation->subtitle }}</p>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Main Content Column (8 cols) -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Lightweight Alpine.js Touch-Friendly Hero Slider Gallery -->
                @if($images->isNotEmpty())
                    <div
                        x-data="{
                            active: 0,
                            total: {{ $images->count() }},
                            next() { this.active = (this.active + 1) % this.total; },
                            prev() { this.active = (this.active - 1 + this.total) % this.total; }
                        }"
                        class="relative rounded-2xl overflow-hidden bg-slate-900 shadow-md"
                    >
                        <div class="relative aspect-[16/10]">
                            @foreach($images as $idx => $img)
                                <div x-show="active === {{ $idx }}" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="absolute inset-0">
                                    <x-responsive-image
                                        :path="$img->image_path"
                                        :width="$img->image_width"
                                        :height="$img->image_height"
                                        :alt="$img->dynamicAlt($currentLocale, $idx + 1)"
                                        :title="$img->dynamicAlt($currentLocale, $idx + 1)"
                                        :priority="$idx === 0"
                                        sizes="(max-width: 1024px) 100vw, 66vw"
                                        class="w-full h-full object-cover"
                                    />
                                </div>
                            @endforeach
                        </div>

                        @if($images->count() > 1)
                            <button type="button" @click="prev()" aria-label="Previous image" class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/85 backdrop-blur-md text-slate-900 shadow-lg flex items-center justify-center hover:bg-white active:scale-90 transition-all cursor-pointer">&lsaquo;</button>
                            <button type="button" @click="next()" aria-label="Next image" class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/85 backdrop-blur-md text-slate-900 shadow-lg flex items-center justify-center hover:bg-white active:scale-90 transition-all cursor-pointer">&rsaquo;</button>
                            <div class="flex gap-2 p-3 bg-slate-950/80 overflow-x-auto">
                                @foreach($images as $idx => $img)
                                    <button type="button" @click="active = {{ $idx }}" class="shrink-0 w-20 h-14 rounded-lg overflow-hidden border-2 transition-all cursor-pointer" :class="active === {{ $idx }} ? 'border-amber-400 opacity-100' : 'border-transparent opacity-60'">
                                        <x-responsive-image :path="$img->image_path" :width="$img->image_width" :height="$img->image_height" variant="thumb" :alt="$img->dynamicAlt($currentLocale, $idx + 1)" :title="$img->dynamicAlt($currentLocale, $idx + 1)" class="w-full h-full object-cover" />
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Quick Metadata Strip -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 bg-slate-50 rounded-2xl border border-slate-200 p-4 text-sm">
                    <div>
                        <span class="block text-xs text-slate-500">{{ ui_label('days', 'Duration') }}</span>
                        <span class="font-bold text-slate-900">{{ $tour->duration_days }} {{ ui_label('days', 'Days') }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-slate-500">{{ ui_label('departure_from', 'Departure') }}</span>
                        <span class="font-bold text-slate-900">{{ $tour->departureDestination?->tField('name', 'Morocco') }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-slate-500">{{ ui_label('max_group', 'Max Group') }}</span>
                        <span class="font-bold text-slate-900">{{ $tour->max_group_size }} {{ ui_label('people', 'People') }}</span>
                    </div>
                    <div>
                        <a href="{{ locale_route('tours.pdf', ['slug' => $tour->slug]) }}" class="inline-flex items-center gap-1.5 font-bold hover:underline" style="color: var(--theme-primary);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            <span>{{ ui_label('download_pdf', 'Download PDF') }}</span>
                        </a>
                    </div>
                </div>

                <!-- Overview & Highlights -->
                @if($translation?->overview)
                    <section>
                        <h2 class="text-2xl font-extrabold text-slate-900 mb-3">{{ ui_label('overview', 'Tour Overview') }}</h2>
                        <div class="cms-prose">{!! clean_html($translation->overview) !!}</div>
                    </section>
                @endif

                @if(!empty($translation?->highlights))
                    <section class="bg-amber-50/60 rounded-2xl border border-amber-200/70 p-6">
                        <h2 class="text-xl font-extrabold text-slate-900 mb-4">{{ ui_label('highlights', 'Tour Highlights') }}</h2>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                            @foreach($translation->highlights as $hl)
                                <li class="flex items-start gap-2.5 text-slate-800">
                                    <span class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 text-white text-xs font-bold mt-0.5" style="background-color: var(--theme-primary);">&check;</span>
                                    <span>{{ $hl }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                <!-- Day-by-Day Itinerary (Smooth 500ms Gliding Accordion) -->
                @if($tour->itineraries->isNotEmpty())
                    <section x-data="{ openDay: 1 }" x-reveal>
                        <h2 class="text-2xl font-extrabold text-slate-900 mb-4">{{ ui_label('itinerary', 'Day-by-Day Itinerary') }}</h2>
                        <div class="space-y-3">
                            @foreach($tour->itineraries as $day)
                                @php $dt = $day->translate($currentLocale); @endphp
                                <div
                                    x-data="{
                                        get open() { return openDay === {{ $day->day_number }}; },
                                        toggle() { openDay = openDay === {{ $day->day_number }} ? null : {{ $day->day_number }}; }
                                    }"
                                    class="rounded-2xl border bg-white overflow-hidden transition-all duration-500 ease-in-out"
                                    :class="open ? 'border-amber-500/70 ring-1 ring-amber-500/20 shadow-md' : 'border-slate-200 hover:border-slate-300'"
                                >
                                    <button
                                        type="button"
                                        @click="toggle()"
                                        :aria-expanded="open"
                                        class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 hover:bg-slate-50/80 transition-colors cursor-pointer"
                                    >
                                        <div class="flex items-center gap-3">
                                            <span class="px-3 py-1 rounded-lg text-xs font-bold text-white shrink-0 shadow-xs transition-colors duration-500" style="background-color: var(--theme-primary);">
                                                {{ ui_label('day', 'Day') }} {{ $day->day_number }}
                                            </span>
                                            <span class="font-bold text-slate-900">{{ $dt?->title ?? 'Day '.$day->day_number }}</span>
                                        </div>
                                        <svg class="w-5 h-5 text-slate-400 shrink-0 transition-transform duration-500 ease-in-out" :class="open ? 'rotate-180 text-[var(--color-primary)]' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M6 9l6 6 6-6"/>
                                        </svg>
                                    </button>
                                    <div
                                        class="grid transition-all duration-500 ease-in-out"
                                        :class="open ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                                    >
                                        <div class="overflow-hidden">
                                            <div class="px-5 pb-5 pt-3 border-t border-slate-100">
                                                <div class="grid grid-cols-1 {{ $day->image_path ? 'sm:grid-cols-3' : '' }} gap-4">
                                                    <div class="{{ $day->image_path ? 'sm:col-span-2' : '' }} text-sm text-slate-600 leading-relaxed space-y-3">
                                                        <div class="cms-prose">{!! clean_html($dt?->description) !!}</div>
                                                        <div class="flex flex-wrap gap-3 text-xs pt-2">
                                                            @if($dt?->overnight)
                                                                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700"><strong>{{ ui_label('overnight', 'Overnight') }}:</strong> {{ $dt->overnight }}</span>
                                                            @endif
                                                            @if($dt?->meals)
                                                                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700"><strong>{{ ui_label('meals', 'Meals') }}:</strong> {{ $dt->meals }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @if($day->image_path)
                                                        <div class="rounded-xl overflow-hidden aspect-[4/3] bg-slate-100">
                                                            <x-responsive-image :path="$day->image_path" :width="$day->image_width ?: 800" :height="$day->image_height ?: 500" :alt="$day->dynamicAlt($currentLocale)" :title="$day->dynamicAlt($currentLocale)" variant="medium" class="w-full h-full object-cover" />
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <!-- Included / Excluded -->
                <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/40 p-6">
                        <h2 class="text-lg font-extrabold text-emerald-900 mb-3">{{ ui_label('included', 'Included') }}</h2>
                        <ul class="space-y-2 text-sm text-slate-700">
                            @foreach($translation?->included ?? [] as $inc)
                                <li class="flex items-start gap-2">
                                    <span class="text-emerald-600 font-bold">&check;</span>
                                    <span>{{ $inc }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="rounded-2xl border border-rose-200 bg-rose-50/40 p-6">
                        <h2 class="text-lg font-extrabold text-rose-900 mb-3">{{ ui_label('excluded', 'Excluded') }}</h2>
                        <ul class="space-y-2 text-sm text-slate-700">
                            @foreach($translation?->excluded ?? [] as $exc)
                                <li class="flex items-start gap-2">
                                    <span class="text-rose-600 font-bold">&times;</span>
                                    <span>{{ $exc }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>

                <!-- Compact Animated Interactive Route Map with Moving 4x4 Vehicle (Directly Below Included / Excluded) -->
                @if($tour->routePoints->isNotEmpty())
                    <section x-reveal>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <h2 class="text-xl font-extrabold text-slate-900">{{ ui_label('route_map_title', 'Interactive Tour Route Map') }}</h2>
                            <span class="text-xs text-slate-500">{{ $tour->routePoints->pluck('stop_name')->implode(' → ') }}</span>
                        </div>
                        <div id="tour-route-map-widget" class="relative rounded-2xl border border-slate-200 overflow-hidden shadow-sm bg-slate-100">
                            <div data-map-canvas class="w-full h-[380px]"></div>
                            <div class="absolute bottom-3 left-3 right-3 z-[400] flex flex-wrap items-center justify-between gap-2 pointer-events-none">
                                <div class="bg-white/95 backdrop-blur-md border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-semibold text-slate-800 shadow-sm pointer-events-auto">
                                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                                    <span data-map-status>{{ $tour->routePoints->first()->stop_name }}</span>
                                </div>
                                <button
                                    type="button"
                                    data-map-toggle
                                    aria-pressed="true"
                                    class="pointer-events-auto inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold text-white shadow-md cursor-pointer bg-slate-900/85 backdrop-blur-md hover:bg-slate-900 active:scale-95 transition-all"
                                >
                                    <svg data-icon-pause class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4h3v12H5V4zm7 0h3v12h-3V4z"/></svg>
                                    <svg data-icon-play class="w-3.5 h-3.5 hidden" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4l12 6-12 6V4z"/></svg>
                                    <span data-map-toggle-label>{{ ui_label('pause_route', 'Pause') }}</span>
                                </button>
                            </div>
                        </div>
                    </section>
                @endif

                <!-- Tour-Specific FAQs (Smooth 500ms Gliding Accordion) -->
                @if($tour->faqs->isNotEmpty())
                    <section x-data="{ openFaq: 0 }" x-reveal>
                        <h2 class="text-2xl font-extrabold text-slate-900 mb-4">{{ ui_label('faqs_title', 'Frequently Asked Questions') }}</h2>
                        <div class="space-y-3">
                            @foreach($tour->faqs as $idx => $faq)
                                @php $ft = $faq->translate($currentLocale); @endphp
                                <div
                                    x-data="{
                                        get open() { return openFaq === {{ $idx }}; },
                                        toggle() { openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}; }
                                    }"
                                    class="rounded-2xl border bg-white overflow-hidden transition-all duration-500 ease-in-out"
                                    :class="open ? 'border-amber-500/70 ring-1 ring-amber-500/20 shadow-md' : 'border-slate-200 hover:border-slate-300'"
                                >
                                    <button
                                        type="button"
                                        @click="toggle()"
                                        :aria-expanded="open"
                                        class="w-full px-5 py-4 text-left font-bold text-slate-900 flex items-center justify-between gap-4 hover:bg-slate-50/80 transition-colors cursor-pointer"
                                    >
                                        <span>{{ $ft?->question }}</span>
                                        <svg class="w-5 h-5 text-slate-400 shrink-0 transition-transform duration-500 ease-in-out" :class="open ? 'rotate-180 text-[var(--color-primary)]' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M6 9l6 6 6-6"/>
                                        </svg>
                                    </button>
                                    <div
                                        class="grid transition-all duration-500 ease-in-out"
                                        :class="open ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                                    >
                                        <div class="overflow-hidden">
                                            <div class="px-5 pb-4 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                                                {{ $ft?->answer }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            <!-- Sticky Booking Sidebar + Seasonal Guide Card (4 cols) -->
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
                @php
                    $effectiveMode = $tour->effectiveBookingMode();
                    $allowsInquiry = $tour->allowsInquiry();
                    $allowsPayment = $tour->allowsOnlinePayment();
                    $initialTab = $effectiveMode === 'online_payment' ? 'payment' : ($effectiveMode === 'both' ? 'payment' : 'inquiry');
                @endphp
                <!-- Booking & Group Pricing Card -->
                <div
                    x-data="{
                        adults: 2,
                        children: 0,
                        tiers: @js($tiersJson),
                        basePrice: {{ (float) $tour->base_price_usd }},
                        bookingMode: '{{ $effectiveMode }}',
                        activeTab: '{{ $initialTab }}',
                        paymentMethod: 'stripe',
                        get unitPrice() {
                            const total = parseInt(this.adults || 0) + parseInt(this.children || 0);
                            const match = this.tiers.find((t) => total >= t.min && total <= t.max);
                            return match ? match.price : this.basePrice;
                        },
                        get totalUsd() {
                            return (this.unitPrice * parseInt(this.adults || 0)) + (this.unitPrice * 0.5 * parseInt(this.children || 0));
                        }
                    }"
                    class="rounded-2xl border border-slate-200 bg-white p-6 shadow-lg"
                >
                    <div class="pb-4 mb-4 border-b border-slate-100 flex items-baseline justify-between">
                        <div>
                            <span class="text-xs uppercase tracking-wider font-bold text-slate-400">{{ ui_label('from', 'From') }}</span>
                            <div class="text-3xl font-extrabold text-slate-900" x-text="$store.currency.format(unitPrice)">${{ number_format($tour->base_price_usd, 0) }}</div>
                        </div>
                        <span class="text-xs font-medium text-slate-500">{{ ui_label('per_person', 'Per Person') }}</span>
                    </div>

                    @if($effectiveMode === 'both')
                        <!-- Toggle Between Online Payment & Free Inquiry -->
                        <div class="mb-4 grid grid-cols-2 p-1 bg-slate-100 rounded-xl text-xs font-bold">
                            <button
                                type="button"
                                @click="activeTab = 'payment'"
                                :class="activeTab === 'payment' ? 'bg-white shadow-sm text-slate-900' : 'text-slate-500 hover:text-slate-900'"
                                class="py-2 px-2 rounded-lg transition-all text-center cursor-pointer"
                            >
                                {{ ui_label('book_pay_online_tab', 'Book & Pay Online') }}
                            </button>
                            <button
                                type="button"
                                @click="activeTab = 'inquiry'"
                                :class="activeTab === 'inquiry' ? 'bg-white shadow-sm text-slate-900' : 'text-slate-500 hover:text-slate-900'"
                                class="py-2 px-2 rounded-lg transition-all text-center cursor-pointer"
                            >
                                {{ ui_label('send_free_inquiry_tab', 'Send Free Inquiry') }}
                            </button>
                        </div>
                    @elseif($effectiveMode === 'inquiry_only')
                        <div class="mb-4 pb-2 border-b border-slate-100">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                {{ ui_label('booking_inquiry_badge', 'Custom Quote / Inquiry Mode') }}
                            </span>
                        </div>
                    @elseif($effectiveMode === 'online_payment')
                        <div class="mb-4 pb-2 border-b border-slate-100">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ ui_label('online_payment_badge', 'Instant Online Booking') }}
                            </span>
                        </div>
                    @endif

                    @if($tour->pricingTiers->isNotEmpty())
                        <div class="mb-4 bg-slate-50 rounded-xl p-3 text-xs space-y-1">
                            <div class="font-bold text-slate-700 mb-1.5">{{ ui_label('group_pricing', 'Group Pricing Calculator') }}</div>
                            @foreach($tour->pricingTiers as $tier)
                                <div class="flex justify-between text-slate-600">
                                    <span>{{ $tier->label ?: ($tier->min_people.'–'.$tier->max_people.' '.ui_label('people', 'People')) }}</span>
                                    <span class="font-bold text-slate-900" x-text="$store.currency.format({{ $tier->price_per_person_usd }})"></span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ locale_route('bookings.store') }}" method="POST" class="space-y-3">
                        @csrf
                        {{-- Honeypot field for bot protection --}}
                        <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true" style="display:none !important;">

                        <input type="hidden" name="type" :value="activeTab === 'payment' ? 'tour_booking' : 'tour_inquiry'">
                        <input type="hidden" name="payment_method" :value="activeTab === 'payment' ? paymentMethod : 'inquiry'">
                        <input type="hidden" name="tour_id" value="{{ $tour->id }}">
                        <input type="hidden" name="currency_code" :value="$store.currency.code">

                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ ui_label('adults', 'Adults') }}</label>
                                <input type="number" name="adults" x-model="adults" min="1" max="50" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ ui_label('children', 'Children') }}</label>
                                <input type="number" name="children" x-model="children" min="0" max="30" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div class="rounded-xl bg-amber-50 border border-amber-200 px-3.5 py-2.5 flex items-center justify-between text-sm">
                            <span class="font-semibold text-amber-900">{{ ui_label('estimated_total', 'Estimated Total') }}</span>
                            <span class="text-lg font-extrabold text-amber-900" x-text="$store.currency.format(totalUsd)"></span>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">{{ ui_label('travel_date', 'Travel Date') }}</label>
                            <input type="date" name="travel_date" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <input type="text" name="customer_name" required placeholder="{{ ui_label('full_name', 'Full Name') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <input type="email" name="customer_email" required placeholder="{{ ui_label('email_address', 'Email Address') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <input type="text" name="customer_phone" placeholder="{{ ui_label('phone_whatsapp', 'WhatsApp / Phone') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            <input type="text" name="customer_country" placeholder="{{ ui_label('country', 'Country') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <textarea name="special_requests" rows="2" placeholder="{{ ui_label('special_requests', 'Special requests or hotel pick-up...') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                        </div>

                        @if($allowsPayment)
                            <!-- Online Payment Options & Badges -->
                            <div x-show="activeTab === 'payment'" class="space-y-2 pt-1 pb-1">
                                <label class="block text-xs font-semibold text-slate-700">{{ ui_label('payment_method', 'Payment Method') }}</label>
                                <div class="grid grid-cols-2 gap-2 text-xs">
                                    <label :class="paymentMethod === 'stripe' ? 'border-primary ring-1 ring-primary bg-primary/5' : 'border-slate-200'" class="flex items-center gap-2 p-2.5 rounded-xl border cursor-pointer transition">
                                        <input type="radio" name="_pm_selector" value="stripe" x-model="paymentMethod" class="text-primary focus:ring-primary">
                                        <span class="font-medium text-slate-800">{{ ui_label('credit_card_stripe', 'Credit Card') }}</span>
                                    </label>
                                    <label :class="paymentMethod === 'paypal' ? 'border-primary ring-1 ring-primary bg-primary/5' : 'border-slate-200'" class="flex items-center gap-2 p-2.5 rounded-xl border cursor-pointer transition">
                                        <input type="radio" name="_pm_selector" value="paypal" x-model="paymentMethod" class="text-primary focus:ring-primary">
                                        <span class="font-medium text-slate-800">PayPal</span>
                                    </label>
                                </div>
                                <div class="flex items-center gap-1.5 text-[11px] text-slate-500 pt-1">
                                    <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    <span>{{ ui_label('ssl_secure_checkout', '256-Bit SSL Encrypted & Secure Checkout') }}</span>
                                </div>
                            </div>

                            <div x-show="activeTab === 'payment'">
                                <button type="submit" class="group w-full py-3.5 px-6 rounded-full font-bold text-sm text-white shadow-lg shadow-slate-900/20 hover:shadow-xl hover:-translate-y-0.5 hover:brightness-105 active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer" style="background: linear-gradient(135deg, var(--theme-secondary) 0%, #1e293b 100%);">
                                    <span>{{ ui_label('pay_online', 'Book & Pay Online') }}</span>
                                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        @endif

                        @if($allowsInquiry)
                            <div x-show="activeTab === 'inquiry'">
                                <button type="submit" class="group w-full py-3.5 px-6 rounded-full font-bold text-sm text-white shadow-lg shadow-amber-900/25 hover:shadow-xl hover:-translate-y-0.5 hover:brightness-105 active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer" style="background: linear-gradient(135deg, var(--theme-primary) 0%, #D97706 100%);">
                                    <span>{{ ui_label('send_inquiry', 'Send Free Inquiry / Request Quote') }}</span>
                                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        @endif

                        @if($whatsappClean)
                            <a href="https://wa.me/{{ $whatsappClean }}?text={{ $waText }}" target="_blank" rel="noopener noreferrer" class="w-full py-3 px-6 rounded-full font-bold text-sm text-white bg-emerald-600 hover:bg-emerald-500 shadow-md shadow-emerald-700/20 hover:shadow-lg hover:-translate-y-0.5 active:scale-95 flex items-center justify-center gap-2 transition-all duration-300">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2C6.51 2 2.02 6.49 2.02 12.011c0 1.98.577 3.829 1.572 5.385L2 22.011l4.801-1.545a9.96 9.96 0 0 0 5.23 1.545h.004c5.52 0 10.011-4.49 10.011-10.011 0-2.673-1.042-5.187-2.934-7.078A9.957 9.957 0 0 0 12.031 2z"/></svg>
                                <span>{{ ui_label('whatsapp_book', 'Chat & Book via WhatsApp') }}</span>
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Seasonal Guide & Weather Tip Card (Directly Below Booking Sidebar) -->
                @if($translation?->best_time_to_visit || $translation?->expected_temperature || $translation?->quick_packing_tip)
                    <div class="rounded-2xl border border-teal-200 bg-teal-50/50 p-5 space-y-3">
                        <div class="flex items-center gap-2">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-white" style="background-color: var(--theme-accent);">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/></svg>
                            </span>
                            <h3 class="font-extrabold text-slate-900 text-sm">{{ ui_label('seasonal_guide_title', 'Seasonal Guide & Weather Tip') }}</h3>
                        </div>

                        @if($translation?->best_time_to_visit)
                            <div class="text-xs">
                                <span class="font-bold text-slate-700 block">{{ ui_label('best_time_to_visit', 'Best Time to Visit') }}</span>
                                <span class="text-slate-600">{{ $translation->best_time_to_visit }}</span>
                            </div>
                        @endif
                        @if($translation?->expected_temperature)
                            <div class="text-xs">
                                <span class="font-bold text-slate-700 block">{{ ui_label('expected_temperature', 'Expected Temperature') }}</span>
                                <span class="text-slate-600">{{ $translation->expected_temperature }}</span>
                            </div>
                        @endif
                        @if($translation?->quick_packing_tip)
                            <div class="text-xs pt-2 border-t border-teal-200/70">
                                <span class="font-bold text-teal-900 block">{{ ui_label('quick_packing_tip', 'Quick Packing Tip') }}</span>
                                <span class="text-slate-700">{{ $translation->quick_packing_tip }}</span>
                            </div>
                        @endif
                    </div>
                @endif
            </aside>
        </div>

        <!-- Related Tours -->
        @if($relatedTours->isNotEmpty())
            <section class="mt-16 pt-12 border-t border-slate-200">
                <h2 class="text-2xl font-extrabold text-slate-900 mb-6">{{ ui_label('explore_tours', 'Explore More Tours') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                    @foreach($relatedTours as $rel)
                        <x-tour-card :tour="$rel" :locale="$currentLocale" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

@push('scripts')
    @if($tour->routePoints->isNotEmpty())
        @php
            $routePointsPayload = $tour->routePoints->map(fn ($p) => [
                'stop_name' => $p->stop_name,
                'latitude' => (float) $p->latitude,
                'longitude' => (float) $p->longitude,
                'description' => $p->description,
            ])->values()->all();
            $routeMapLabels = [
                'start' => ui_label('map_start', 'START'),
                'end' => ui_label('map_end', 'END'),
                'pause' => ui_label('pause_route', 'Pause'),
                'play' => ui_label('play_route', 'Play'),
            ];
        @endphp
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (typeof window.initLazyTourRouteMap === 'function') {
                    window.initLazyTourRouteMap('tour-route-map-widget', @json($routePointsPayload), @json($routeMapLabels));
                }
            });
        </script>
    @endif
@endpush
