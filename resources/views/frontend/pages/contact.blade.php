@extends('layouts.frontend')

@section('content')
    @php
        $siteName = cms_setting('site_name', 'Morocco Tours');
        $officeAddress = cms_setting('office_address', 'Boulevard Mohamed VI, Hivernage, 40000 Marrakech, Morocco');
        $contactPhone = cms_setting('contact_phone', '+212 661 000 000');
        $whatsappNumber = cms_setting('whatsapp_number', '+212 661 000 000');
        $contactEmail = cms_setting('contact_email', 'contact@moroccotours.com');
        $mapLat = cms_setting('map_lat', '31.6295');
        $mapLng = cms_setting('map_lng', '-7.9811');
        $mapZoom = cms_setting('map_zoom', '14');
        $mapPinTitle = cms_setting('map_pin_title');
        $mapEmbed = cms_setting('map_embed_url');
    @endphp

    <!-- 1. Immersive Hero Banner -->
    <section class="relative bg-slate-950 py-20 md:py-28 overflow-hidden">
        @if($page->banner_image)
            <x-responsive-image
                :path="$page->banner_image"
                :width="$page->banner_width ?: 2560"
                :height="$page->banner_height ?: 700"
                :alt="$translation?->banner_title ?? 'Contact Us'"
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
                <span class="text-slate-300">{{ $translation?->banner_title ?? 'Contact Us' }}</span>
            </nav>

            <span class="inline-block text-xs font-bold tracking-widest uppercase text-amber-300 bg-amber-950/50 backdrop-blur-md border border-amber-400/30 px-3.5 py-1.5 rounded-full mb-4">
                VIP Concierge &amp; Private Inquiries
            </span>

            <h1 class="font-display text-4xl sm:text-6xl font-extrabold tracking-tight leading-[1.1] text-white max-w-4xl mb-6">
                {{ $translation?->banner_title ?? 'Connect With Our Marrakech Specialists' }}
            </h1>

            @if($translation?->banner_subtitle)
                <p class="text-lg sm:text-xl text-slate-200 font-light max-w-3xl leading-relaxed">
                    {{ $translation->banner_subtitle }}
                </p>
            @endif
        </div>
    </section>

    <!-- 2. Main Grid: Contact Cards & Social Hub (Left) + Interactive Form (Right) -->
    <section class="py-16 md:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14">
            <!-- Left Column: Structured Info & Social Hub -->
            <div class="lg:col-span-5 space-y-6">
                <div class="space-y-4">
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-700 bg-amber-100/70 px-3 py-1 rounded-full inline-block">
                        Direct Lines &amp; Agency Office
                    </span>
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        We Are Here For Every Step of Your Journey
                    </h2>
                    @if($translation?->content)
                        <div class="text-sm text-slate-600 leading-relaxed cms-prose">
                            {!! clean_html($translation->content) !!}
                        </div>
                    @endif
                </div>

                <!-- Structured Contact Cards -->
                <div class="space-y-4 pt-2">
                    <!-- Marrakech Office Address -->
                    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex items-start gap-4">
                        <div class="w-11 h-11 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div class="space-y-1 text-sm">
                            <strong class="block text-slate-900 font-bold">Marrakech Headquarters</strong>
                            <p class="text-slate-600 leading-relaxed">{{ $officeAddress }}</p>
                            <a href="https://maps.google.com/?q={{ urlencode($officeAddress) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-bold text-amber-700 hover:text-amber-800 pt-1">
                                <span>Get Directions on Google Maps</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Direct Phone & WhatsApp Concierge -->
                    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex items-start gap-4">
                        <div class="w-11 h-11 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </div>
                        <div class="space-y-2 text-sm flex-1">
                            <div>
                                <strong class="block text-slate-900 font-bold">Direct Phone &amp; WhatsApp</strong>
                                <a href="tel:{{ $contactPhone }}" class="text-slate-600 hover:text-slate-900 font-medium">{{ $contactPhone }}</a>
                            </div>
                            @if(!empty($whatsappNumber))
                                <div>
                                    <a
                                        href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsappNumber) }}?text={{ urlencode('Hello! I would like to inquire about a tour with ' . $siteName) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition-colors"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.584 1.961.949 2.796.949 3.178 0 5.766-2.587 5.766-5.768.001-3.181-2.586-5.768-5.766-5.768zm0 10.364c-.792 0-1.635-.246-2.434-.697l-.174-.103-1.802.472.481-1.758-.114-.181c-.56-.889-.856-1.782-.855-2.731.001-2.482 2.019-4.5 4.502-4.5 2.482 0 4.5 2.018 4.5 4.5 0 2.481-2.018 4.5-4.502 4.5z"/></svg>
                                        <span>Chat with Concierge</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Email Inquiries with Response Guarantee -->
                    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex items-start gap-4">
                        <div class="w-11 h-11 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <div class="space-y-1 text-sm">
                            <strong class="block text-slate-900 font-bold">Email Inquiries</strong>
                            <a href="mailto:{{ $contactEmail }}" class="text-amber-800 hover:underline font-semibold">{{ $contactEmail }}</a>
                            <p class="text-xs text-emerald-700 font-medium">Guaranteed personal response within 2–4 hours</p>
                        </div>
                    </div>

                    <!-- Hours of Operation -->
                    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex items-start gap-4">
                        <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div class="space-y-1 text-sm">
                            <strong class="block text-slate-900 font-bold">Concierge Operating Hours</strong>
                            <p class="text-slate-600">Monday – Sunday: 08:00 – 22:00 (GMT+1)</p>
                            <p class="text-xs text-slate-400">On-tour guests enjoy 24/7 emergency dispatch coverage</p>
                        </div>
                    </div>
                </div>

                <!-- Dedicated Social Media Hub -->
                @if($socialLinks->isNotEmpty())
                    <div class="bg-gradient-to-br from-slate-900 to-slate-950 text-white rounded-3xl p-6 shadow-xl border border-white/10 space-y-4">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-400 block mb-1">Stay Inspired</span>
                            <h3 class="font-display text-lg font-bold">Follow &amp; Connect With Us</h3>
                            <p class="text-xs text-slate-300">Discover live desert stories, luxury riad reveals, and daily Morocco travel inspiration.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            @foreach($socialLinks as $sLink)
                                <a
                                    href="{{ $sLink->url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="{{ $sLink->platform_name }}"
                                    title="{{ $sLink->platform_name }}"
                                    class="w-11 h-11 rounded-full bg-white/10 hover:bg-amber-600 flex items-center justify-center text-white transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-amber-600/30"
                                >
                                    <x-social-icon :link="$sLink" class="w-4 h-4" />
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column: Interactive Inquiry Form -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-3xl border border-slate-200/80 p-7 sm:p-10 shadow-sm space-y-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-700 bg-amber-50 px-3 py-1 rounded-full border border-amber-200 inline-block mb-2">
                            Quick Inquiry / Quote Request
                        </span>
                        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Send Us a Message
                        </h2>
                        <p class="text-sm text-slate-500 mt-1">
                            Tell us what you have in mind. We will craft the proposal, check availability, and get back to you promptly.
                        </p>
                    </div>

                    @if(session('success'))
                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ locale_route('bookings.store') }}" method="POST" class="space-y-5">
                        @csrf
                        {{-- Honeypot field for anti-spam --}}
                        <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true" style="display:none !important;">
                        <input type="hidden" name="type" value="contact">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">{{ ui_label('full_name', 'Full Name') }} *</label>
                                <input type="text" name="customer_name" required placeholder="e.g. Eleanor Vance" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">{{ ui_label('email_address', 'Email Address') }} *</label>
                                <input type="email" name="customer_email" required placeholder="eleanor@example.com" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 transition-all">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">{{ ui_label('phone_whatsapp', 'Phone / WhatsApp') }}</label>
                                <input type="text" name="customer_phone" placeholder="+1 (555) 000-0000" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">{{ ui_label('country', 'Country of Residence') }}</label>
                                <input type="text" name="customer_country" placeholder="United States, Canada, UK, etc." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 transition-all">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Estimated Travel Date / Month</label>
                                <input type="date" name="travel_date" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Number of Guests</label>
                                <select name="adults" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 transition-all">
                                    <option value="1">1 Solo Traveler</option>
                                    <option value="2" selected>2 Travelers (Couple / Friends)</option>
                                    <option value="3">3 Travelers</option>
                                    <option value="4">4 Travelers (Family / Small Group)</option>
                                    <option value="5">5+ Travelers</option>
                                    <option value="8">8+ Large Private Group</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">{{ ui_label('special_requests', 'Message & Route Details') }} *</label>
                            <textarea
                                name="special_requests"
                                rows="5"
                                required
                                placeholder="Tell us about your dream trip (e.g. duration, preferred cities, luxury Sahara glamping, special celebrations, dietary needs, or questions)..."
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm leading-relaxed focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 transition-all"
                            ></textarea>
                        </div>

                        <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <p class="text-xs text-slate-400">
                                🔒 Your information is private and never shared with third parties.
                            </p>
                            <button
                                type="submit"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-full font-bold text-sm uppercase tracking-wider text-white shadow-xl shadow-amber-900/25 hover:shadow-2xl hover:shadow-amber-900/35 hover:-translate-y-0.5 hover:brightness-105 active:scale-95 transition-all cursor-pointer whitespace-nowrap"
                                style="background: linear-gradient(135deg, var(--theme-primary, #B45309) 0%, #D97706 100%);"
                            >
                                {{ ui_label('send_inquiry', 'Send Inquiry Message') }} &rarr;
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Full-Width Interactive Marrakech Map Section -->
    <section class="py-16 bg-white border-t border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="text-center max-w-2xl mx-auto">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-700 bg-amber-50 px-3 py-1 rounded-full border border-amber-200 inline-block mb-2">
                    MARRAKECH HEADQUARTERS
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Find Us in the Heart of the Red City
                </h2>
                <p class="text-sm sm:text-base text-slate-500 mt-2">
                    Conveniently situated in Marrakech, our central operations dispatch drivers and coordinate private luxury itineraries across the entire Kingdom.
                </p>
            </div>

            <!-- Map Container -->
            <div class="rounded-3xl overflow-hidden border border-slate-200/90 shadow-lg bg-slate-100">
                @if(!empty($mapEmbed))
                    <div class="aspect-[21/9] min-h-[380px] w-full">
                        <iframe
                            src="{{ $mapEmbed }}"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Office Map Location"
                            class="w-full h-full min-h-[380px]"
                        ></iframe>
                    </div>
                @else
                    <div
                        id="marrakech-office-map"
                        class="w-full h-[420px] bg-slate-100 relative z-0"
                        x-data
                        x-init="window.initMarrakechOfficeMap('marrakech-office-map', '{{ $mapLat }}', '{{ $mapLng }}', '{{ $mapZoom }}', '{{ addslashes($mapPinTitle ?: $siteName) }}', '{{ addslashes($officeAddress) }}')"
                    >
                        <div data-office-map-canvas class="w-full h-full min-h-[420px]"></div>
                        <div data-office-map-loader class="absolute inset-0 flex items-center justify-center text-xs font-semibold text-slate-400 bg-slate-100/90 z-10">
                            Loading interactive Marrakech map...
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
