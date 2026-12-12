@extends('layouts.frontend')

@section('content')
    @php
        $sec = $translation?->sections_data ?? [];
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
        $storyEyebrow = $sec['story_eyebrow'] ?? 'OUR STORY & PHILOSOPHY';
        $storyTitle = $sec['story_title'] ?? 'Rooted in Moroccan Heritage, Crafting Journeys Beyond Ordinary Travel';
        $storyBadge = $sec['story_badge'] ?? '10+ Years Crafting Private Morocco Expeditions';
        $founderQuote = $sec['founder_quote'] ?? 'Morocco is not just a destination to visit; it is a living tapestry of colors, sacred desert silence, and ancestral hospitality to experience with all your senses.';
        $founderName = $sec['founder_name'] ?? 'Hamza & The Founding Family, Moroccan Expeditions';
        $missionEyebrow = $sec['mission_eyebrow'] ?? 'OUR GUIDING MISSION';
        $missionTitle = $sec['mission_title'] ?? 'To Share the Timeless Magic of Morocco with Dignity, Elegance and Heart';
        $missionText = $sec['mission_text'] ?? 'We believe travel should be transformative. Every itinerary we curate is a deeply personal exchange between curious travelers and our cherished Moroccan homeland.';
        $ctaTitle = $sec['cta_title'] ?? 'Ready to Craft Your Bespoke Moroccan Expedition?';
        $ctaSubtitle = $sec['cta_subtitle'] ?? 'Tell our private travel designers your dreams, and we will tailor every day to your exact rhythm.';
        $ctaBtnText = $sec['cta_btn_text'] ?? 'Plan My Custom Trip';
        $ctaBtnUrl = $sec['cta_btn_url'] ?? locale_route('pages.tailor_made');
    @endphp

    <!-- 1. Immersive Hero Banner with Breadcrumbs & Editorial Headline -->
    <section class="relative bg-slate-950 py-20 md:py-28 overflow-hidden">
        @if($page->banner_image)
            <x-responsive-image
                :path="$page->banner_image"
                :width="$page->banner_width"
                :height="$page->banner_height"
                :alt="$translation?->banner_title ?? 'About Our Travel Atelier'"
                priority="true"
                sizes="100vw"
                class="absolute inset-0 w-full h-full object-cover opacity-35"
            />
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/70 to-slate-950/40"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
            <!-- Breadcrumbs -->
            <nav class="flex items-center justify-center sm:justify-start gap-2 text-xs font-semibold uppercase tracking-wider text-amber-400/90 mb-5">
                <a href="{{ locale_route('home') }}" class="hover:text-white transition-colors">{{ ui_label('home', 'Home') }}</a>
                <span class="text-white/40">/</span>
                <span class="text-slate-300">{{ $translation?->banner_title ?? 'About Us' }}</span>
            </nav>

            <span class="inline-block text-xs font-bold tracking-widest uppercase text-amber-300 bg-amber-950/50 backdrop-blur-md border border-amber-400/30 px-3.5 py-1.5 rounded-full mb-4">
                Boutique Luxury Travel Atelier
            </span>

            <h1 class="font-display text-4xl sm:text-6xl font-extrabold tracking-tight leading-[1.1] text-white max-w-4xl mb-6">
                {{ $translation?->banner_title ?? 'About Our Private Morocco Expeditions' }}
            </h1>

            @if($translation?->banner_subtitle)
                <p class="text-lg sm:text-xl text-slate-200 font-light max-w-3xl leading-relaxed">
                    {{ $translation->banner_subtitle }}
                </p>
            @endif
        </div>
    </section>

    <!-- 2. Our Story & Authentic Moroccan Heritage Split Section -->
    <section class="py-20 md:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <!-- Left Column: Story Narrative & Experience Badge & Quote -->
            <div class="lg:col-span-7 space-y-6">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-700 bg-amber-50 px-3 py-1 rounded-full border border-amber-200 inline-block">
                    {{ $storyEyebrow }}
                </span>

                <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    {{ $storyTitle }}
                </h2>

                <div class="cms-prose text-base text-slate-600 leading-relaxed space-y-4">
                    {!! clean_html($translation?->content) !!}
                </div>

                <!-- Experience Badge -->
                <div class="inline-flex items-center gap-3 px-4 py-2.5 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-900 text-sm font-bold">
                    <span class="w-8 h-8 rounded-xl bg-amber-600 text-white flex items-center justify-center font-extrabold text-xs shadow-sm">★</span>
                    <span>{{ $storyBadge }}</span>
                </div>

                <!-- Signature Founder Quote Card -->
                <div class="relative bg-gradient-to-br from-amber-50/70 to-orange-50/40 rounded-2xl p-6 sm:p-7 border-l-4 border-amber-600 shadow-xs">
                    <svg class="w-8 h-8 text-amber-500/30 mb-2" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    <p class="font-serif italic text-base sm:text-lg text-slate-800 leading-relaxed mb-3">
                        "{{ $founderQuote }}"
                    </p>
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-900">
                        — {{ $founderName }}
                    </p>
                </div>
            </div>

            <!-- Right Column: Dual-Image Overlapping Luxury Collage -->
            <div class="lg:col-span-5 relative">
                <div class="relative mx-auto max-w-md lg:max-w-none">
                    <!-- Main Story Image -->
                    <div class="rounded-3xl overflow-hidden shadow-2xl border-4 border-white aspect-[4/5] bg-slate-100">
                        @if($page->secondary_image)
                            <x-responsive-image
                                :path="$page->secondary_image"
                                :width="$page->secondary_width ?? 1200"
                                :height="$page->secondary_height ?? 900"
                                :alt="$storyTitle"
                                sizes="(max-width: 1024px) 100vw, 40vw"
                                class="w-full h-full object-cover"
                            />
                        @elseif($page->banner_image)
                            <x-responsive-image
                                :path="$page->banner_image"
                                :width="$page->banner_width ?? 1600"
                                :height="$page->banner_height ?? 600"
                                :alt="$storyTitle"
                                sizes="(max-width: 1024px) 100vw, 40vw"
                                class="w-full h-full object-cover"
                            />
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-amber-700 to-slate-900"></div>
                        @endif
                    </div>

                    <!-- Overlapping Secondary Accent Card -->
                    <div class="hidden sm:block absolute -bottom-8 -left-8 w-48 sm:w-56 rounded-2xl overflow-hidden shadow-2xl border-4 border-white bg-slate-900 text-white p-4">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400 block mb-1">Guaranteed Excellence</span>
                        <p class="font-display font-bold text-sm leading-snug">Private 4x4 Fleet &amp; Expert Berber Hosts</p>
                    </div>

                    <!-- Floating Gold Seal -->
                    <div class="absolute -top-5 -right-5 w-20 h-20 rounded-full bg-amber-600 text-white flex flex-col items-center justify-center text-center p-2 shadow-xl border-2 border-amber-300">
                        <span class="text-[10px] uppercase font-bold tracking-tighter">100%</span>
                        <span class="text-xs font-extrabold uppercase leading-none">Private</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Key Agency Stats Counter Bar -->
    <section class="py-16 bg-slate-900 text-white relative overflow-hidden border-y border-amber-500/20">
        <div class="absolute inset-0 bg-radial from-amber-950/20 via-transparent to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center divide-y lg:divide-y-0 lg:divide-x divide-white/10">
                @foreach($stats as $st)
                    <div class="pt-6 lg:pt-0 px-4">
                        <div class="font-display text-4xl sm:text-5xl font-extrabold text-amber-400 tracking-tight mb-2 drop-shadow-sm">
                            {{ $st['value'] ?? '10+' }}
                        </div>
                        <div class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-slate-300">
                            {{ $st['label'] ?? 'Morocco Tours' }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. Why Travel With Us / Core Values Grid -->
    <section class="py-20 md:py-28 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-700 bg-amber-100/70 px-3.5 py-1.5 rounded-full inline-block mb-3">
                    THE BOUTIQUE DIFFERENCE
                </span>
                <h2 class="font-display text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-4">
                    Why Discerning Travelers Choose Us
                </h2>
                <p class="text-slate-600 text-base sm:text-lg">
                    We bridge timeless Moroccan traditions with modern Western luxury, privacy, and peace of mind.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($values as $val)
                    <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-500 to-amber-700 text-white flex items-center justify-center mb-6 shadow-md shadow-amber-900/15 group-hover:scale-110 transition-transform">
                            @if(($val['icon'] ?? '') === 'compass')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                            @elseif(($val['icon'] ?? '') === 'castle')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 9h.01M15 9h.01M9 13h.01M15 13h.01"/></svg>
                            @elseif(($val['icon'] ?? '') === 'car')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9C2.1 11.1 2 11.5 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>
                            @elseif(($val['icon'] ?? '') === 'heart')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            @elseif(($val['icon'] ?? '') === 'globe')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                            @else
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            @endif
                        </div>

                        <h3 class="font-display text-xl font-bold text-slate-900 mb-3 tracking-tight">
                            {{ $val['title'] ?? 'Value Title' }}
                        </h3>

                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $val['desc'] ?? 'Value Description' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. Meet Our Team / Mission Callout & Bottom Tailor-Made CTA Banner -->
    <section class="py-20 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-700 bg-amber-50 px-3.5 py-1.5 rounded-full border border-amber-200 inline-block">
                {{ $missionEyebrow }}
            </span>

            <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight max-w-2xl mx-auto leading-tight">
                {{ $missionTitle }}
            </h2>

            <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-3xl mx-auto font-light">
                {{ $missionText }}
            </p>
        </div>

        <!-- High-Converting Bottom Tailor-Made CTA Banner -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
            <div class="rounded-3xl p-8 sm:p-14 text-center text-white relative overflow-hidden shadow-2xl" style="background: linear-gradient(135deg, var(--theme-secondary, #0F172A) 0%, #1e293b 100%);">
                <div class="absolute inset-0 bg-radial from-amber-500/10 via-transparent to-transparent pointer-events-none"></div>

                <div class="relative z-10 max-w-3xl mx-auto space-y-5">
                    <span class="inline-block text-xs font-bold uppercase tracking-widest text-amber-400 bg-amber-400/10 px-3 py-1 rounded-full border border-amber-400/20">
                        Tailor-Made Concierge
                    </span>

                    <h3 class="font-display text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                        {{ $ctaTitle }}
                    </h3>

                    <p class="text-base sm:text-lg text-slate-300 font-light leading-relaxed">
                        {{ $ctaSubtitle }}
                    </p>

                    <div class="pt-4 flex flex-wrap items-center justify-center gap-4">
                        <a
                            href="{{ $ctaBtnUrl }}"
                            class="group inline-flex items-center gap-3 px-8 py-4 rounded-full font-bold text-sm uppercase tracking-wider text-white shadow-xl shadow-amber-900/30 hover:shadow-2xl hover:shadow-amber-900/40 hover:-translate-y-0.5 hover:brightness-105 active:scale-95 transition-all duration-300 cursor-pointer"
                            style="background: linear-gradient(135deg, var(--theme-primary, #B45309) 0%, #D97706 100%);"
                        >
                            <span>{{ $ctaBtnText }}</span>
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>

                        @if(!empty($cmsSettings['whatsapp_number']))
                            <a
                                href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $cmsSettings['whatsapp_number']) }}?text={{ urlencode('Hello! I would like to inquire about a private tailor-made tour in Morocco.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 px-6 py-4 rounded-full text-sm font-semibold bg-white/10 hover:bg-white/20 text-white backdrop-blur-sm transition-all duration-200"
                            >
                                <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.584 1.961.949 2.796.949 3.178 0 5.766-2.587 5.766-5.768.001-3.181-2.586-5.768-5.766-5.768zm0 10.364c-.792 0-1.635-.246-2.434-.697l-.174-.103-1.802.472.481-1.758-.114-.181c-.56-.889-.856-1.782-.855-2.731.001-2.482 2.019-4.5 4.502-4.5 2.482 0 4.5 2.018 4.5 4.5 0 2.481-2.018 4.5-4.502 4.5z"/></svg>
                                <span>{{ ui_label('chat_whatsapp', 'Chat on WhatsApp') }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
