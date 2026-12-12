@extends('layouts.admin')

@section('title', 'Edit Page: /' . $page->slug)
@section('header', 'Edit Page & Banner: /' . $page->slug)

@section('content')
    <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data" class="space-y-8 pb-20" x-data="{ lang: '{{ $languages->first()?->code ?? 'en' }}', aboutTab: 'story' }">
        @csrf @method('PUT')

        <!-- Step 1: Photography & Page Visibility -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-6 shadow-xs" x-data="{ removedBanner: false, removedSecondary: false }">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600 block">Step 1</span>
                    <h2 class="font-extrabold text-base text-slate-900">Photography &amp; Page Visibility</h2>
                </div>
                <label class="flex items-center gap-2 text-sm font-semibold text-slate-800 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked($page->is_active) class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                    <span>Page Active (Published)</span>
                </label>
            </div>

            <div class="grid grid-cols-1 {{ $page->slug === 'about-us' ? 'md:grid-cols-2' : '' }} gap-6">
                <!-- Top Hero Banner Image -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-700">Top Hero Banner (Auto-WebP 1600px)</label>
                        @if($page->banner_image)
                            <button type="button" @click="removedBanner = !removedBanner" class="text-xs font-bold text-rose-600 hover:text-rose-800 underline cursor-pointer" x-text="removedBanner ? 'Undo Remove' : 'Remove Banner'"></button>
                        @endif
                    </div>

                    @if($page->banner_image)
                        <div x-show="!removedBanner" class="relative inline-block group">
                            <img src="{{ webp_url($page->banner_image, 'medium') }}" alt="Banner" class="h-36 w-full object-cover rounded-xl border border-slate-200">
                            <button
                                type="button"
                                @click="removedBanner = true"
                                class="absolute -top-2 -right-2 bg-rose-600 hover:bg-rose-700 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shadow-md transition-transform hover:scale-110 cursor-pointer"
                                title="Remove Banner Image"
                            >
                                &times;
                            </button>
                        </div>
                        <div x-show="removedBanner" x-cloak class="flex items-center gap-2 text-xs text-rose-600 bg-rose-50 border border-rose-200 px-3 py-2 rounded-xl">
                            <span>Banner image marked for removal on save</span>
                            <button type="button" @click="removedBanner = false" class="underline font-semibold cursor-pointer text-slate-700">Undo</button>
                        </div>
                        <input type="hidden" name="remove_banner_image" :value="removedBanner ? '1' : '0'">
                    @endif

                    <input type="file" name="banner_image" accept="image/*" class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-slate-100 file:text-slate-800 file:font-semibold">
                </div>

                @if($page->slug === 'about-us')
                    <!-- Secondary Story Collage Image -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold text-slate-700">Secondary Story Collage Image (Auto-WebP 1200px)</label>
                            @if($page->secondary_image)
                                <button type="button" @click="removedSecondary = !removedSecondary" class="text-xs font-bold text-rose-600 hover:text-rose-800 underline cursor-pointer" x-text="removedSecondary ? 'Undo Remove' : 'Remove Image'"></button>
                            @endif
                        </div>

                        @if($page->secondary_image)
                            <div x-show="!removedSecondary" class="relative inline-block group">
                                <img src="{{ webp_url($page->secondary_image, 'medium') }}" alt="Story Photo" class="h-36 w-full object-cover rounded-xl border border-slate-200">
                                <button
                                    type="button"
                                    @click="removedSecondary = true"
                                    class="absolute -top-2 -right-2 bg-rose-600 hover:bg-rose-700 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shadow-md transition-transform hover:scale-110 cursor-pointer"
                                    title="Remove Story Image"
                                >
                                    &times;
                                </button>
                            </div>
                            <div x-show="removedSecondary" x-cloak class="flex items-center gap-2 text-xs text-rose-600 bg-rose-50 border border-rose-200 px-3 py-2 rounded-xl">
                                <span>Story photo marked for removal on save</span>
                                <button type="button" @click="removedSecondary = false" class="underline font-semibold cursor-pointer text-slate-700">Undo</button>
                            </div>
                            <input type="hidden" name="remove_secondary_image" :value="removedSecondary ? '1' : '0'">
                        @endif

                        <input type="file" name="secondary_image" accept="image/*" class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-slate-100 file:text-slate-800 file:font-semibold">
                    </div>
                @endif
            </div>
        </div>

        @if($page->slug === 'contact-us')
            <!-- Contact Page Interactive Map & Location Settings -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-6 shadow-xs">
                <div class="border-b border-slate-100 pb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600 block">Interactive Map &amp; Office Coordinates</span>
                    <h2 class="font-extrabold text-base text-slate-900">Contact Us Map Settings</h2>
                    <p class="text-xs text-slate-500 mt-1">Configure coordinates and styling for the full-width interactive Marrakech headquarters map.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Map Latitude</label>
                        <input type="text" name="map_lat" value="{{ cms_setting('map_lat', '31.6295') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Map Longitude</label>
                        <input type="text" name="map_lng" value="{{ cms_setting('map_lng', '-7.9811') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Map Zoom Level (5–18)</label>
                        <input type="number" name="map_zoom" value="{{ cms_setting('map_zoom', '14') }}" min="5" max="20" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Map Pin Title &amp; Agency Name Popup</label>
                        <input type="text" name="map_pin_title" value="{{ cms_setting('map_pin_title') }}" placeholder="Morocco Tours Marrakech Atelier" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Optional Google Maps Embed URL (Iframe src)</label>
                        <input type="text" name="map_embed_url" value="{{ cms_setting('map_embed_url') }}" placeholder="https://www.google.com/maps/embed?pb=..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono">
                        <p class="text-[11px] text-slate-500 mt-1">If provided, this iframe embed takes priority over the Leaflet map.</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Step 2: Multilingual Content & Storytelling -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-6 shadow-xs">
            <div class="border-b border-slate-100 pb-3 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600 block">Step 2</span>
                    <h2 class="font-extrabold text-base text-slate-900">
                        {{ $page->slug === 'about-us' ? 'Luxury Storytelling & Page Sections (6 Languages)' : 'Page Content & Translations' }}
                    </h2>
                </div>

                <!-- Language Tabs -->
                <div class="flex flex-wrap gap-1.5 p-1 bg-slate-100 rounded-xl">
                    @foreach($languages as $l)
                        <button
                            type="button"
                            @click="lang = '{{ $l->code }}'"
                            :class="lang === '{{ $l->code }}' ? 'bg-white text-slate-900 shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900'"
                            class="px-3 py-1.5 rounded-lg text-xs uppercase cursor-pointer transition-all"
                        >
                            [{{ $l->code }}] {{ $l->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            @foreach($languages as $l)
                @php
                    $t = $page->translations->firstWhere('locale', $l->code);
                    $seo = $page->seoMetas->firstWhere('locale', $l->code);
                    $sec = $t?->sections_data ?? [];
                    $stats = $sec['stats'] ?? [
                        ['value' => '15+', 'label' => 'Years Moroccan Heritage'],
                        ['value' => '12,000+', 'label' => 'Discerning Travelers Hosted'],
                        ['value' => '100%', 'label' => 'Private & Tailor-Made Circuits'],
                        ['value' => '4.9 ★', 'label' => 'Average Rating (800+ Reviews)'],
                    ];
                    $values = $sec['values'] ?? [
                        ['icon' => 'compass', 'title' => 'Authentic Local Connection', 'desc' => 'Native Berber chauffeurs and private scholars unlocking hidden mountain villages, private palaces, and secret Sahara dunes.'],
                        ['icon' => 'castle', 'title' => 'Handpicked Boutique Riads & Desert Camps', 'desc' => 'Exquisite boutique riads in imperial medinas and ultra-luxury private desert glamping suites under a million stars.'],
                        ['icon' => 'car', 'title' => 'Private Modern 4x4 Fleet', 'desc' => 'Top-tier air-conditioned Toyota Land Cruisers and executive Mercedes vans serviced to the highest safety standards.'],
                        ['icon' => 'heart', 'title' => '24/7 Dedicated Concierge Care', 'desc' => 'A personal travel specialist on WhatsApp from your first inquiry until your safe flight home.'],
                        ['icon' => 'globe', 'title' => 'Sustainable & Community-First', 'desc' => 'Directly empowering local Amazigh artisans, women\'s argan cooperatives, and nomadic desert families.'],
                        ['icon' => 'shield', 'title' => '100% Transparent & Flexible', 'desc' => 'Clear transparent luxury pricing with zero hidden surcharges and fully customizable daily pacing.'],
                    ];
                @endphp

                <div x-show="lang === '{{ $l->code }}'" class="space-y-6">
                    @if($page->slug === 'about-us')
                        <!-- Inner Sub-Tabs for About Us Sections -->
                        <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-2">
                            <button type="button" @click="aboutTab = 'story'" :class="aboutTab === 'story' ? 'border-b-2 border-amber-600 text-amber-700 font-bold' : 'text-slate-500 hover:text-slate-800'" class="px-3 py-1.5 text-xs font-semibold cursor-pointer">
                                1. Story &amp; Heritage
                            </button>
                            <button type="button" @click="aboutTab = 'stats'" :class="aboutTab === 'stats' ? 'border-b-2 border-amber-600 text-amber-700 font-bold' : 'text-slate-500 hover:text-slate-800'" class="px-3 py-1.5 text-xs font-semibold cursor-pointer">
                                2. Agency Stats (4 Blocks)
                            </button>
                            <button type="button" @click="aboutTab = 'values'" :class="aboutTab === 'values' ? 'border-b-2 border-amber-600 text-amber-700 font-bold' : 'text-slate-500 hover:text-slate-800'" class="px-3 py-1.5 text-xs font-semibold cursor-pointer">
                                3. Core Values (6 Cards)
                            </button>
                            <button type="button" @click="aboutTab = 'cta'" :class="aboutTab === 'cta' ? 'border-b-2 border-amber-600 text-amber-700 font-bold' : 'text-slate-500 hover:text-slate-800'" class="px-3 py-1.5 text-xs font-semibold cursor-pointer">
                                4. Mission &amp; Tailor-Made CTA
                            </button>
                            <button type="button" @click="aboutTab = 'seo'" :class="aboutTab === 'seo' ? 'border-b-2 border-amber-600 text-amber-700 font-bold' : 'text-slate-500 hover:text-slate-800'" class="px-3 py-1.5 text-xs font-semibold cursor-pointer">
                                5. SEO &amp; Schema
                            </button>
                        </div>

                        <!-- 1. Story & Heritage -->
                        <div x-show="aboutTab === 'story'" class="space-y-4 pt-2">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Banner Title ({{ strtoupper($l->code) }}) *</label>
                                    <input type="text" name="translations[{{ $l->code }}][banner_title]" value="{{ $t?->banner_title }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Banner Subtitle / Intro</label>
                                    <input type="text" name="translations[{{ $l->code }}][banner_subtitle]" value="{{ $t?->banner_subtitle }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Story Section Eyebrow (e.g. OUR STORY &amp; PHILOSOPHY)</label>
                                    <input type="text" name="translations[{{ $l->code }}][sections_data][story_eyebrow]" value="{{ $sec['story_eyebrow'] ?? 'OUR STORY & PHILOSOPHY' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Experience Badge Text</label>
                                    <input type="text" name="translations[{{ $l->code }}][sections_data][story_badge]" value="{{ $sec['story_badge'] ?? '10+ Years Crafting Private Morocco Expeditions' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Main Story Heading (Editorial Serif)</label>
                                <input type="text" name="translations[{{ $l->code }}][sections_data][story_title]" value="{{ $sec['story_title'] ?? 'Rooted in Moroccan Heritage, Crafting Journeys Beyond Ordinary Travel' }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Our Story Narrative (HTML paragraphs supported)</label>
                                <textarea name="translations[{{ $l->code }}][content]" rows="6" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm leading-relaxed font-sans">{{ $t?->content }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-amber-50/50 p-4 rounded-xl border border-amber-200">
                                <div>
                                    <label class="block text-xs font-bold text-amber-900 mb-1">Founder / Signature Quote</label>
                                    <textarea name="translations[{{ $l->code }}][sections_data][founder_quote]" rows="3" class="w-full rounded-xl border border-amber-300 bg-white px-3.5 py-2 text-sm">{{ $sec['founder_quote'] ?? 'Morocco is not just a destination to visit; it is a living tapestry of colors, sacred desert silence, and ancestral hospitality to experience with all your senses.' }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-amber-900 mb-1">Founder Name &amp; Signature Title</label>
                                    <input type="text" name="translations[{{ $l->code }}][sections_data][founder_name]" value="{{ $sec['founder_name'] ?? 'Hamza & The Founding Family, Moroccan Expeditions' }}" class="w-full rounded-xl border border-amber-300 bg-white px-3.5 py-2 text-sm">
                                </div>
                            </div>
                        </div>

                        <!-- 2. Agency Stats -->
                        <div x-show="aboutTab === 'stats'" class="space-y-4 pt-2">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">4 Key Agency Counter Stat Blocks</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                @for($i = 0; $i < 4; $i++)
                                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                                        <span class="text-[10px] font-bold uppercase text-amber-700">Stat #{{ $i + 1 }}</span>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Value (e.g. 15+, 100%)</label>
                                            <input type="text" name="translations[{{ $l->code }}][sections_data][stats][{{ $i }}][value]" value="{{ $stats[$i]['value'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-bold text-amber-600 bg-white">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Label (e.g. Years Heritage)</label>
                                            <input type="text" name="translations[{{ $l->code }}][sections_data][stats][{{ $i }}][label]" value="{{ $stats[$i]['label'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs bg-white">
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <!-- 3. Core Values -->
                        <div x-show="aboutTab === 'values'" class="space-y-4 pt-2">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Why Discerning Travelers Choose Us (6 Luxury Value Cards)</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @for($i = 0; $i < 6; $i++)
                                    @php $v = $values[$i] ?? []; @endphp
                                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[10px] font-bold uppercase text-amber-700">Card #{{ $i + 1 }}</span>
                                            <select name="translations[{{ $l->code }}][sections_data][values][{{ $i }}][icon]" class="text-xs rounded-md border border-slate-300 bg-white px-2 py-0.5 font-semibold">
                                                <option value="compass" @selected(($v['icon'] ?? '') === 'compass')>Icon: Compass (Local Connection)</option>
                                                <option value="castle" @selected(($v['icon'] ?? '') === 'castle')>Icon: Castle (Boutique Riads)</option>
                                                <option value="car" @selected(($v['icon'] ?? '') === 'car')>Icon: Car (Modern 4x4 Fleet)</option>
                                                <option value="heart" @selected(($v['icon'] ?? '') === 'heart')>Icon: Heart (24/7 Concierge)</option>
                                                <option value="globe" @selected(($v['icon'] ?? '') === 'globe')>Icon: Globe (Sustainable Tourism)</option>
                                                <option value="shield" @selected(($v['icon'] ?? '') === 'shield')>Icon: Shield (Transparent Pricing)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Card Title</label>
                                            <input type="text" name="translations[{{ $l->code }}][sections_data][values][{{ $i }}][title]" value="{{ $v['title'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-semibold bg-white">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Card Description</label>
                                            <textarea name="translations[{{ $l->code }}][sections_data][values][{{ $i }}][desc]" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs bg-white">{{ $v['desc'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <!-- 4. Mission & Tailor-Made CTA -->
                        <div x-show="aboutTab === 'cta'" class="space-y-4 pt-2">
                            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800">Mission Statement Callout</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Mission Eyebrow</label>
                                        <input type="text" name="translations[{{ $l->code }}][sections_data][mission_eyebrow]" value="{{ $sec['mission_eyebrow'] ?? 'OUR GUIDING MISSION' }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Mission Headline</label>
                                        <input type="text" name="translations[{{ $l->code }}][sections_data][mission_title]" value="{{ $sec['mission_title'] ?? 'To Share the Timeless Magic of Morocco with Dignity, Elegance and Heart' }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs bg-white">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-0.5">Mission Narrative Text</label>
                                    <textarea name="translations[{{ $l->code }}][sections_data][mission_text]" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs bg-white">{{ $sec['mission_text'] ?? 'We believe travel should be transformative. Every itinerary we curate is a deeply personal exchange between curious travelers and our cherished Moroccan homeland.' }}</textarea>
                                </div>
                            </div>

                            <div class="p-4 bg-amber-50/60 rounded-xl border border-amber-200 space-y-3">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-amber-900">Bottom Tailor-Made CTA Banner</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-amber-900 mb-0.5">CTA Headline</label>
                                        <input type="text" name="translations[{{ $l->code }}][sections_data][cta_title]" value="{{ $sec['cta_title'] ?? 'Ready to Craft Your Bespoke Moroccan Expedition?' }}" class="w-full rounded-lg border border-amber-300 px-3 py-1.5 text-xs bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-amber-900 mb-0.5">CTA Subtitle</label>
                                        <input type="text" name="translations[{{ $l->code }}][sections_data][cta_subtitle]" value="{{ $sec['cta_subtitle'] ?? 'Tell our private travel designers your dreams, and we will tailor every day to your exact rhythm.' }}" class="w-full rounded-lg border border-amber-300 px-3 py-1.5 text-xs bg-white">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-amber-900 mb-0.5">CTA Button Label</label>
                                        <input type="text" name="translations[{{ $l->code }}][sections_data][cta_btn_text]" value="{{ $sec['cta_btn_text'] ?? 'Plan My Custom Trip' }}" class="w-full rounded-lg border border-amber-300 px-3 py-1.5 text-xs bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-amber-900 mb-0.5">CTA Button URL</label>
                                        <input type="text" name="translations[{{ $l->code }}][sections_data][cta_btn_url]" value="{{ $sec['cta_btn_url'] ?? '/tailor-made' }}" class="w-full rounded-lg border border-amber-300 px-3 py-1.5 text-xs bg-white">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 5. SEO & Schema Widget -->
                        <div x-show="aboutTab === 'seo'" class="pt-2">
                            <x-seo-widget :locale="$l->code" :seoMeta="$seo" :defaultTitle="$t?->banner_title" :defaultDesc="$t?->banner_subtitle" :baseUrl="url('/'.$l->code.'/'.$page->slug)" />
                        </div>
                    @else
                        <!-- Standard Generic Page Form -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Banner Title ({{ strtoupper($l->code) }}) *</label>
                                <input type="text" name="translations[{{ $l->code }}][banner_title]" value="{{ $t?->banner_title }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-semibold">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Banner Subtitle / Intro Text ({{ strtoupper($l->code) }})</label>
                                <textarea name="translations[{{ $l->code }}][banner_subtitle]" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ $t?->banner_subtitle }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Main Page Content (HTML supported)</label>
                                <textarea name="translations[{{ $l->code }}][content]" rows="9" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono leading-relaxed">{{ $t?->content }}</textarea>
                            </div>

                            <x-seo-widget :locale="$l->code" :seoMeta="$seo" :defaultTitle="$t?->banner_title" :defaultDesc="$t?->banner_subtitle" :baseUrl="url('/'.$l->code.'/'.$page->slug)" />
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Sticky Floating Save Changes Bar -->
        <div class="fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur-md border-t border-slate-200 py-3.5 px-4 sm:px-8 z-30 shadow-lg">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
                <div class="text-xs text-slate-500 hidden sm:block">
                    Editing <strong class="text-slate-800">/{{ $page->slug }}</strong> across all active languages.
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.pages.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-100 text-slate-700 font-semibold text-xs transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-8 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 active:scale-95 text-white font-bold text-sm shadow-md transition-all cursor-pointer">
                        Save Page &amp; SEO Changes
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
