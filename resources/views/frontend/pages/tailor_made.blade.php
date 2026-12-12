@extends('layouts.frontend')

@section('content')
    @php
        $siteName = cms_setting('site_name', 'Morocco Tours');
        $whatsappNumber = cms_setting('whatsapp_number', '+212 661 000 000');
        $contactPhone = cms_setting('contact_phone', '+212 661 000 000');
        $contactEmail = cms_setting('contact_email', 'contact@moroccotours.com');
        $whatsappUrl = clean_whatsapp_link($whatsappNumber, 'Hello! I would like to design a private tailor-made tour in Morocco.');
    @endphp

    <!-- 1. Unified Luxury Editorial Hero Banner -->
    <section class="relative bg-slate-950 py-20 md:py-28 overflow-hidden">
        @if($page->banner_image)
            <x-responsive-image
                :path="$page->banner_image"
                :width="$page->banner_width ?: 2560"
                :height="$page->banner_height ?: 700"
                :alt="$translation?->banner_title ?? 'Tailor-Made Morocco Tours'"
                priority="true"
                sizes="100vw"
                class="absolute inset-0 w-full h-full object-cover opacity-35"
            />
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/70 to-slate-950/40"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
            <nav class="flex items-center justify-center sm:justify-start gap-2 text-xs font-semibold uppercase tracking-wider text-amber-400/90 mb-5">
                <a href="{{ locale_route('home') }}" class="hover:text-white transition-colors">{{ ui_label('home', 'Home') }}</a>
                <span class="text-white/40">/</span>
                <span class="text-slate-300">{{ $translation?->banner_title ?? 'Tailor-Made' }}</span>
            </nav>

            <span class="inline-block text-xs font-bold tracking-widest uppercase text-amber-300 bg-amber-950/50 backdrop-blur-md border border-amber-400/30 px-3.5 py-1.5 rounded-full mb-4">
                100% Private Bespoke Expeditions
            </span>

            <h1 class="font-display text-4xl sm:text-6xl font-extrabold tracking-tight leading-[1.1] text-white max-w-4xl mb-6">
                {{ $translation?->banner_title ?? 'Design Your Tailor-Made Morocco Journey' }}
            </h1>

            @if($translation?->banner_subtitle)
                <p class="text-lg sm:text-xl text-slate-200 font-light max-w-3xl leading-relaxed">
                    {{ $translation->banner_subtitle }}
                </p>
            @endif
        </div>
    </section>

    <!-- 2. Three-Step Atelier Process Section -->
    <section class="py-14 bg-white border-b border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-800 bg-amber-100/70 px-3.5 py-1 rounded-full">
                    The Atelier Process
                </span>
                <h2 class="font-display text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 tracking-tight">
                    How Custom Planning Works
                </h2>
                <p class="text-sm sm:text-base text-slate-500 mt-2">
                    From your initial travel vision to meeting your private English-speaking chauffeur in Morocco.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Step 1 --}}
                <div class="p-8 rounded-3xl bg-stone-50/80 border border-stone-200/90 relative hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <span class="w-12 h-12 rounded-2xl bg-amber-600 text-white font-extrabold text-base flex items-center justify-center mb-6 shadow-md shadow-amber-600/30">
                        01
                    </span>
                    <h3 class="font-display text-xl font-bold text-slate-900 mb-2">1. Share Your Vision</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Tell us your travel dates, wish list, preferred pace, and group size. We listen to every detail to ensure the journey reflects your passions.
                    </p>
                </div>

                {{-- Step 2 --}}
                <div class="p-8 rounded-3xl bg-stone-50/80 border border-stone-200/90 relative hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <span class="w-12 h-12 rounded-2xl bg-amber-600 text-white font-extrabold text-base flex items-center justify-center mb-6 shadow-md shadow-amber-600/30">
                        02
                    </span>
                    <h3 class="font-display text-xl font-bold text-slate-900 mb-2">2. Handcrafted Proposal in 24h</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Our Marrakech travel designers build a custom day-by-day itinerary with handpicked luxury riads, private 4x4 transport, and clear transparent pricing.
                    </p>
                </div>

                {{-- Step 3 --}}
                <div class="p-8 rounded-3xl bg-stone-50/80 border border-stone-200/90 relative hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <span class="w-12 h-12 rounded-2xl bg-amber-600 text-white font-extrabold text-base flex items-center justify-center mb-6 shadow-md shadow-amber-600/30">
                        03
                    </span>
                    <h3 class="font-display text-xl font-bold text-slate-900 mb-2">3. Private Journey &amp; 24/7 Care</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Enjoy your trip with a dedicated private chauffeur, licensed medina scholar guides, and around-the-clock WhatsApp concierge support.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Main Two-Column Layout: Custom Form (Left) + Atelier Concierge Sidebar (Right) -->
    <section class="py-16 md:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <!-- Left: Rich Tailor-Made Request Form -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-stone-200/90 shadow-xl p-6 sm:p-10">
                <div class="mb-8">
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-800 bg-amber-100/70 px-3 py-1 rounded-full inline-block mb-2">
                        No Obligations &bull; Free Personalized Quote
                    </span>
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900">
                        Tell Us About Your Dream Trip
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Fill out the details below and our team will craft your complimentary custom itinerary.
                    </p>
                </div>

                @if($translation?->content)
                    <div class="cms-prose mb-8 p-4 rounded-2xl bg-stone-50 border border-stone-200/80 text-sm">
                        {!! clean_html($translation->content) !!}
                    </div>
                @endif

                <form action="{{ locale_route('bookings.store') }}" method="POST" class="space-y-6">
                    @csrf
                    {{-- Honeypot field for spam prevention --}}
                    <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true" style="display:none !important;">
                    <input type="hidden" name="type" value="tailor_made">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                {{ ui_label('full_name', 'Full Name') }} <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="customer_name"
                                required
                                placeholder="e.g. Eleanor Vance"
                                class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 focus:outline-none transition-all"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                {{ ui_label('email_address', 'Email Address') }} <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="email"
                                name="customer_email"
                                required
                                placeholder="name@domain.com"
                                class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 focus:outline-none transition-all"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                {{ ui_label('phone_whatsapp', 'Phone / WhatsApp') }}
                            </label>
                            <input
                                type="text"
                                name="customer_phone"
                                placeholder="+1 (555) 000-0000"
                                class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 focus:outline-none transition-all"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                {{ ui_label('country', 'Country of Residence') }}
                            </label>
                            <input
                                type="text"
                                name="customer_country"
                                placeholder="USA, Canada, UK, France..."
                                class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 focus:outline-none transition-all"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                {{ ui_label('travel_date', 'Preferred Arrival Date') }}
                            </label>
                            <input
                                type="date"
                                name="travel_date"
                                class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm bg-white focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 focus:outline-none transition-all"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                {{ ui_label('days', 'Duration (Days)') }}
                            </label>
                            <input
                                type="number"
                                name="duration_days"
                                value="7"
                                min="1"
                                max="45"
                                class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 focus:outline-none transition-all"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                {{ ui_label('adults', 'Adults') }}
                            </label>
                            <input
                                type="number"
                                name="adults"
                                value="2"
                                min="1"
                                max="50"
                                class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 focus:outline-none transition-all"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                Accommodation Tier
                            </label>
                            <select
                                name="budget_range"
                                class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm bg-white focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 focus:outline-none transition-all"
                            >
                                <option value="Boutique 4-Star ($1,500–$2,500 pp)">Boutique 4-Star ($1,500–$2,500 pp)</option>
                                <option value="Luxury 5-Star ($2,500–$4,500 pp)">Luxury 5-Star ($2,500–$4,500 pp)</option>
                                <option value="Ultra-Luxury VIP ($4,500+ pp)">Ultra-Luxury VIP ($4,500+ pp)</option>
                                <option value="Standard Comfort ($900–$1,500 pp)">Standard Comfort ($900–$1,500 pp)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Destinations pills --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">
                            {{ ui_label('destinations', 'Destinations You Wish to Include') }}
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach($destinations as $dest)
                                <label class="flex items-center gap-2.5 p-3 rounded-2xl border border-stone-200/90 text-sm cursor-pointer hover:bg-amber-50/60 hover:border-amber-300 transition-all select-none">
                                    <input type="checkbox" name="destinations_interest[]" value="{{ $dest->tField('name') }}" class="rounded text-amber-600 focus:ring-amber-500">
                                    <span class="font-medium text-slate-800 text-xs sm:text-sm">{{ $dest->tField('name') }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Special requests --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            {{ ui_label('special_requests', 'Tell Us About Your Ideal Journey') }}
                        </label>
                        <textarea
                            name="special_requests"
                            rows="4"
                            class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 focus:outline-none transition-all"
                            placeholder="Arrival airport (e.g. Casablanca, Marrakech), pacing preferences, romantic celebrations, dietary requirements, or specific bucket-list stops..."
                        ></textarea>
                    </div>

                    <button
                        type="submit"
                        class="group w-full py-4 rounded-full font-bold text-sm uppercase tracking-wider text-white shadow-xl shadow-amber-900/20 hover:shadow-2xl hover:brightness-105 active:scale-95 transition-all duration-300 cursor-pointer flex items-center justify-center gap-2"
                        style="background: linear-gradient(135deg, var(--theme-primary) 0%, #D97706 100%);"
                    >
                        <span>{{ ui_label('send_inquiry', 'Request Bespoke Proposal & Itinerary') }}</span>
                        <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                    </button>
                </form>
            </div>

            <!-- Right: Why Travel With Us & Direct WhatsApp Concierge Sidebar -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Why Travel With Us Card -->
                <div class="p-8 rounded-3xl bg-white border border-stone-200/90 shadow-xl">
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-800 bg-amber-100/70 px-3 py-1 rounded-full inline-block mb-3">
                        The Moroccan Guarantee
                    </span>
                    <h3 class="font-display text-2xl font-extrabold text-slate-900 mb-6">
                        Why Design With Our Marrakech Atelier
                    </h3>

                    <div class="space-y-5">
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">100% Private Fleet &amp; Chauffeur</h4>
                                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">No shared coaches. You travel exclusively in luxury air-conditioned Toyota Land Cruisers or Mercedes vans.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">Handpicked Historic Riads &amp; Glamping</h4>
                                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Stay in verified boutique riads and VIP desert camps with private en-suite bathrooms and luxury amenities.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">Flexible Pace &amp; Zero Hidden Costs</h4>
                                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Pause for photos, linger at viewpoints, and enjoy all-inclusive transparent quotes with zero unexpected surprises.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">24/7 Marrakech WhatsApp Concierge</h4>
                                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">A dedicated travel specialist stays on standby from your planning phase until your flight departs.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Direct WhatsApp Concierge Card -->
                <div class="p-8 rounded-3xl bg-gradient-to-br from-emerald-900 to-slate-950 text-white shadow-xl relative overflow-hidden">
                    <div class="relative z-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-800/80 text-emerald-200 border border-emerald-600/40 mb-3">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            Live Concierge Online
                        </span>
                        <h4 class="font-display text-2xl font-bold mb-2">Prefer Instant Answers?</h4>
                        <p class="text-xs sm:text-sm text-emerald-100/80 mb-6 leading-relaxed">
                            Chat directly on WhatsApp with our Marrakech trip designer for instant feedback, date availability, and bespoke ideas.
                        </p>
                        <a
                            href="{{ $whatsappUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2.5 w-full py-3.5 px-6 rounded-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-sm uppercase tracking-wider shadow-lg hover:shadow-xl transition-all cursor-pointer"
                        >
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            <span>WhatsApp Concierge</span>
                        </a>
                        <div class="mt-4 pt-4 border-t border-emerald-800/60 flex items-center justify-between text-xs text-emerald-200/80">
                            <span>Direct Line: {{ $contactPhone }}</span>
                            <span>{{ $contactEmail }}</span>
                        </div>
                    </div>
                </div>

                <!-- Traveler Ratings Card -->
                <div class="p-6 rounded-3xl bg-stone-100 border border-stone-200/80 text-center">
                    <div class="flex items-center justify-center gap-1 text-amber-500 text-sm mb-1">
                        ★★★★★
                    </div>
                    <div class="text-sm font-extrabold text-slate-900">
                        Rated 4.9 / 5.0 by Over 800+ Global Travelers
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Recommended on TripAdvisor &amp; Google Reviews by travelers from the USA, Canada, and Europe.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
