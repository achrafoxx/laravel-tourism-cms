@extends('layouts.frontend')

@section('content')
    @foreach($sections as $section)
        @php
            $st = $section->translate($currentLocale);
            $bgClass = match($section->background_style) {
                'sand' => 'bg-amber-50/50',
                'dark' => 'bg-slate-900 text-white',
                'primary' => 'text-white',
                default => 'bg-white',
            };
            $bgStyle = $section->background_style === 'primary' ? 'background-color: var(--theme-primary);' : '';
        @endphp

        @if($section->type === 'custom')
            <section class="py-16 md:py-24 {{ $bgClass }}" @if($bgStyle) style="{{ $bgStyle }}" @endif>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div>
                        @if($st?->title)
                            <span class="luxury-eyebrow mb-2">Exclusive Experience</span>
                            <h2 class="font-display text-3xl sm:text-5xl font-extrabold tracking-tight mb-4 {{ $section->background_style === 'dark' || $section->background_style === 'primary' ? 'text-white' : 'text-slate-900' }} leading-tight">{{ $st->title }}</h2>
                        @endif
                        @if($st?->subtitle)
                            <p class="text-base sm:text-lg mb-6 leading-relaxed opacity-90">{{ $st->subtitle }}</p>
                        @endif
                        @if($st?->content)
                            <div class="cms-prose mb-8 leading-relaxed {{ $section->background_style === 'dark' || $section->background_style === 'primary' ? 'text-slate-200' : '' }}">{!! clean_html($st->content) !!}</div>
                        @endif
                        @if($st?->cta_text && $st?->cta_url)
                            <a href="{{ $st->cta_url }}" class="group inline-flex items-center gap-2 px-8 py-4 rounded-full font-bold text-sm uppercase tracking-wider bg-white text-slate-900 shadow-lg hover:shadow-xl hover:-translate-y-0.5 active:scale-95 transition-all duration-300">
                                <span>{{ $st->cta_text }}</span>
                                <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        @endif
                    </div>
                    @if($section->image_path)
                        <div class="rounded-3xl overflow-hidden shadow-2xl border border-black/5">
                            <x-responsive-image :path="$section->image_path" :width="$section->image_width ?: 1200" :height="$section->image_height ?: 800" :alt="$st?->title ?? 'Section image'" class="w-full h-auto object-cover hover:scale-105 transition-transform duration-700" />
                        </div>
                    @endif
                </div>
            </section>
        @else
            @switch($section->section_key)
                @case('hero_slider')
                    @if($heroSlides->isNotEmpty())
                        <section
                            x-data="{
                                active: 0,
                                total: {{ $heroSlides->count() }},
                                next() { this.active = (this.active + 1) % this.total; },
                                prev() { this.active = (this.active - 1 + this.total) % this.total; },
                                init() {
                                    if (this.total > 1) {
                                        setInterval(() => this.next(), 6500);
                                    }
                                }
                            }"
                            class="relative overflow-hidden bg-slate-900 h-[520px] sm:h-[580px] lg:h-[620px]"
                        >
                            @foreach($heroSlides as $idx => $slide)
                                @php $slideT = $slide->translate($currentLocale); @endphp
                                <div
                                    x-show="active === {{ $idx }}"
                                    x-transition:enter="transition ease-out duration-700"
                                    x-transition:enter-start="opacity-0"
                                    x-transition:enter-end="opacity-100"
                                    class="absolute inset-0"
                                >
                                    @if($slide->image_path)
                                        <x-responsive-image
                                            :path="$slide->image_path"
                                            :width="$slide->image_width ?: 2560"
                                            :height="$slide->image_height ?: 1080"
                                            :alt="$slideT?->title ?? 'Morocco Tours'"
                                            sizes="100vw"
                                            :priority="$idx === 0"
                                            class="w-full h-full object-cover"
                                        />
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-slate-950/35 to-transparent"></div>
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                                    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
                                        <div class="max-w-2xl text-white">
                                            <span class="inline-block text-xs font-bold tracking-widest uppercase text-amber-300 mb-3 bg-amber-950/40 backdrop-blur-sm border border-amber-400/30 px-3 py-1 rounded-full">Bespoke Morocco Expeditions</span>
                                            <h1 class="font-display text-4xl sm:text-6xl font-extrabold tracking-tight leading-[1.1] mb-5 text-white drop-shadow-sm">{{ $slideT?->title }}</h1>
                                            @if($slideT?->subtitle)
                                                <p class="text-base sm:text-xl text-slate-100 mb-8 leading-relaxed font-light drop-shadow">{{ $slideT->subtitle }}</p>
                                            @endif
                                            @if($slideT?->cta_text)
                                                <a href="{{ $slideT->cta_url ?: locale_route('tours.index') }}" class="group inline-flex items-center gap-2.5 px-8 py-4 rounded-full font-bold text-sm uppercase tracking-wider text-white shadow-xl shadow-amber-900/30 hover:shadow-2xl hover:shadow-amber-900/40 hover:-translate-y-0.5 hover:brightness-105 active:scale-95 transition-all duration-300 cursor-pointer" style="background: linear-gradient(135deg, var(--theme-primary) 0%, #D97706 100%);">
                                                    <span>{{ $slideT->cta_text }}</span>
                                                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            @if($heroSlides->count() > 1)
                                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-950/35 backdrop-blur-md border border-white/15">
                                    @foreach($heroSlides as $idx => $slide)
                                        <button type="button" @click="active = {{ $idx }}" aria-label="Slide {{ $idx + 1 }}" class="h-2.5 rounded-full transition-all duration-300 cursor-pointer active:scale-90" :class="active === {{ $idx }} ? 'w-8 bg-white' : 'w-2.5 bg-white/50 hover:bg-white/80'"></button>
                                    @endforeach
                                </div>
                            @endif
                        </section>
                    @endif
                    @break

                @case('quick_search')
                    <section class="relative z-20 -mt-12 pb-8 px-4 sm:px-6 lg:px-8">
                        <div class="max-w-5xl mx-auto bg-white/95 backdrop-blur-md rounded-3xl shadow-2xl border border-slate-200/80 p-5 sm:p-7">
                            <form action="{{ locale_route('tours.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                                <input type="text" name="q" placeholder="{{ ui_label('search_placeholder', 'Where do you want to go in Morocco?') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-amber-600 focus:outline-none transition-colors">
                                <select name="destination" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm bg-white focus:border-amber-600 focus:outline-none transition-colors">
                                    <option value="">{{ ui_label('all_destinations', 'All Destinations') }}</option>
                                    @foreach($allDestinations as $dest)
                                        <option value="{{ $dest->slug }}">{{ $dest->tField('name') }}</option>
                                    @endforeach
                                </select>
                                <select name="duration" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm bg-white focus:border-amber-600 focus:outline-none transition-colors">
                                    <option value="">{{ ui_label('days', 'Days') }} (Any)</option>
                                    <option value="1-3">{{ ui_label('quiz_dur_1_3', '1–3 Days') }}</option>
                                    <option value="4-7">{{ ui_label('quiz_dur_4_7', '4–7 Days') }}</option>
                                    <option value="8+">{{ ui_label('quiz_dur_8_plus', '8+ Days') }}</option>
                                </select>
                                <button type="submit" class="group w-full rounded-2xl px-6 py-3 text-sm font-bold uppercase tracking-wider text-white cursor-pointer shadow-lg shadow-amber-900/20 hover:shadow-xl hover:-translate-y-0.5 active:scale-95 transition-all duration-300 flex items-center justify-center gap-2" style="background: linear-gradient(135deg, var(--theme-primary) 0%, #D97706 100%);">
                                    <span>{{ $st?->cta_text ?: ui_label('search_button', 'Search Tours') }}</span>
                                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </button>
                            </form>
                        </div>
                    </section>
                    @break

                @case('trip_finder_quiz')
                    @if(cms_feature('module_trip_finder'))
                        <section
                            id="trip-finder-quiz"
                            class="py-20 relative overflow-hidden bg-gradient-to-b from-stone-50 via-amber-50/30 to-stone-50"
                            x-data="{
                                step: 1,
                                duration: '',
                                style: '',
                                group: '',
                                tours: @js($quizTours),
                                get matches() {
                                    return this.tours.filter((t) => {
                                        const durOk = !this.duration || t.duration_bucket === this.duration;
                                        const styleOk = !this.style || this.style === 'mix' || (t.travel_styles || []).includes(this.style) || (t.travel_styles || []).includes('mix');
                                        const groupOk = !this.group || (t.group_types || []).includes(this.group);
                                        return durOk && styleOk && groupOk;
                                    }).slice(0, 3);
                                },
                                get fallbackMatches() {
                                    return this.matches.length ? this.matches : this.tours.slice(0, 3);
                                },
                                reset() {
                                    this.step = 1;
                                    this.duration = '';
                                    this.style = '';
                                    this.group = '';
                                }
                            }"
                        >
                            {{-- Subtle Moroccan arch watermark accent --}}
                            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-amber-400/10 blur-3xl pointer-events-none"></div>
                            <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-amber-600/10 blur-3xl pointer-events-none"></div>

                            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                                <div class="text-center max-w-2xl mx-auto mb-12">
                                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest bg-amber-100/90 text-amber-900 border border-amber-300/60 shadow-sm mb-4">
                                        <svg class="w-3.5 h-3.5 text-amber-600 animate-pulse" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zm1 11H9v-2h2v2zm0-4H9V5h2v4z"/></svg>
                                        {{ ui_label('quiz_badge', '30-Second Trip Finder') }}
                                    </span>
                                    <h2 class="font-display text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-4 leading-tight">
                                        {{ $st?->title ?: 'Find Your Perfect Morocco Tour in 30 Seconds' }}
                                    </h2>
                                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
                                        {{ $st?->subtitle ?: 'Select your duration, travel vibe, and group style to discover personalized private itineraries.' }}
                                    </p>
                                </div>

                                <div class="bg-white/95 backdrop-blur-md rounded-3xl sm:rounded-[2.5rem] border border-stone-200/90 shadow-2xl p-6 sm:p-12 transition-all">
                                    {{-- Luxury Step Indicator with Gold Connectors --}}
                                    <div class="max-w-2xl mx-auto mb-10">
                                        <div class="relative flex items-center justify-between">
                                            {{-- Connecting background track --}}
                                            <div class="absolute top-1/2 left-0 w-full -translate-y-1/2 h-1 bg-stone-200 z-0"></div>
                                            {{-- Connecting active progress bar --}}
                                            <div
                                                class="absolute top-1/2 left-0 -translate-y-1/2 h-1 bg-gradient-to-r from-amber-500 to-amber-600 transition-all duration-500 z-0"
                                                :style="'width: ' + ((step - 1) / 3 * 100) + '%'"
                                            ></div>

                                            {{-- Step 1 --}}
                                            <div class="relative z-10 flex flex-col items-center">
                                                <button
                                                    type="button"
                                                    @click="if (step > 1) step = 1"
                                                    :class="step >= 1 ? 'bg-amber-600 text-white ring-4 ring-amber-500/20 shadow-md' : 'bg-stone-100 text-stone-400'"
                                                    class="w-10 h-10 rounded-full font-bold text-sm flex items-center justify-center transition-all cursor-pointer"
                                                >
                                                    <template x-if="step > 1">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                    </template>
                                                    <template x-if="step <= 1"><span>1</span></template>
                                                </button>
                                                <span class="text-xs font-bold uppercase tracking-wider mt-2" :class="step >= 1 ? 'text-amber-800' : 'text-stone-400'">
                                                    {{ ui_label('days', 'Duration') }}
                                                </span>
                                            </div>

                                            {{-- Step 2 --}}
                                            <div class="relative z-10 flex flex-col items-center">
                                                <button
                                                    type="button"
                                                    @click="if (step > 2) step = 2"
                                                    :class="step >= 2 ? 'bg-amber-600 text-white ring-4 ring-amber-500/20 shadow-md' : 'bg-stone-100 text-stone-400'"
                                                    class="w-10 h-10 rounded-full font-bold text-sm flex items-center justify-center transition-all cursor-pointer"
                                                >
                                                    <template x-if="step > 2">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                    </template>
                                                    <template x-if="step <= 2"><span>2</span></template>
                                                </button>
                                                <span class="text-xs font-bold uppercase tracking-wider mt-2" :class="step >= 2 ? 'text-amber-800' : 'text-stone-400'">
                                                    Style
                                                </span>
                                            </div>

                                            {{-- Step 3 --}}
                                            <div class="relative z-10 flex flex-col items-center">
                                                <button
                                                    type="button"
                                                    @click="if (step > 3) step = 3"
                                                    :class="step >= 3 ? 'bg-amber-600 text-white ring-4 ring-amber-500/20 shadow-md' : 'bg-stone-100 text-stone-400'"
                                                    class="w-10 h-10 rounded-full font-bold text-sm flex items-center justify-center transition-all cursor-pointer"
                                                >
                                                    <template x-if="step > 3">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                    </template>
                                                    <template x-if="step <= 3"><span>3</span></template>
                                                </button>
                                                <span class="text-xs font-bold uppercase tracking-wider mt-2" :class="step >= 3 ? 'text-amber-800' : 'text-stone-400'">
                                                    Group
                                                </span>
                                            </div>

                                            {{-- Step 4 --}}
                                            <div class="relative z-10 flex flex-col items-center">
                                                <div
                                                    :class="step === 4 ? 'bg-emerald-600 text-white ring-4 ring-emerald-500/20 shadow-md scale-105' : 'bg-stone-100 text-stone-400'"
                                                    class="w-10 h-10 rounded-full font-bold text-sm flex items-center justify-center transition-all"
                                                >
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                                </div>
                                                <span class="text-xs font-bold uppercase tracking-wider mt-2" :class="step === 4 ? 'text-emerald-700' : 'text-stone-400'">
                                                    Matches
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- STEP 1: DURATION --}}
                                    <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
                                        <div class="text-center max-w-xl mx-auto mb-8">
                                            <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900 mb-2">
                                                {{ ui_label('quiz_step_1', 'How long would you like to travel in Morocco?') }}
                                            </h3>
                                            <p class="text-sm text-slate-500">Select your preferred journey timeframe for tailored pace and routing.</p>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                            {{-- 1-3 Days Card --}}
                                            <button
                                                type="button"
                                                @click="duration = '1-3'; step = 2"
                                                :class="duration === '1-3' ? 'border-amber-500 bg-amber-500/10 ring-4 ring-amber-500/20 shadow-xl' : 'border-stone-200 bg-stone-50/60 hover:border-amber-400 hover:bg-white hover:shadow-xl hover:-translate-y-1'"
                                                class="group relative text-left p-6 sm:p-7 rounded-3xl border-2 transition-all duration-300 cursor-pointer overflow-hidden flex flex-col"
                                            >
                                                <div class="w-14 h-14 rounded-2xl bg-amber-100/80 group-hover:bg-amber-600 group-hover:text-white text-amber-700 flex items-center justify-center transition-colors duration-300 mb-5">
                                                    {{-- Sun & Dunes Icon --}}
                                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <circle cx="12" cy="7" r="4" stroke="currentColor"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 1v2M12 11v2M4.22 4.22l1.42 1.42M18.36 4.22l-1.42 1.42"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 19c3-3 7-3 10 0s7 3 10 0"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 22c2.5-2 5.5-2 8 0"/>
                                                    </svg>
                                                </div>
                                                <div class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider text-amber-800 bg-amber-100/70 mb-2 w-max">
                                                    Quick Escapes
                                                </div>
                                                <h4 class="font-display text-xl font-bold text-slate-900 group-hover:text-amber-800 transition-colors">
                                                    {{ ui_label('quiz_dur_1_3', '1–3 Days') }}
                                                </h4>
                                                <p class="text-sm text-slate-500 mt-1 leading-relaxed">
                                                    Fast-paced Sahara desert gateway or scenic High Atlas day excursions.
                                                </p>
                                                <div class="mt-4 pt-4 border-t border-stone-200/60 flex items-center text-xs font-bold text-amber-700 group-hover:translate-x-1 transition-transform">
                                                    <span>Select duration</span>
                                                    <span class="ml-1.5">&rarr;</span>
                                                </div>
                                            </button>

                                            {{-- 4-7 Days Card (Most Popular) --}}
                                            <button
                                                type="button"
                                                @click="duration = '4-7'; step = 2"
                                                :class="duration === '4-7' ? 'border-amber-500 bg-amber-500/10 ring-4 ring-amber-500/20 shadow-xl' : 'border-amber-300/80 bg-amber-50/40 hover:border-amber-500 hover:bg-white hover:shadow-xl hover:-translate-y-1'"
                                                class="group relative text-left p-6 sm:p-7 rounded-3xl border-2 transition-all duration-300 cursor-pointer overflow-hidden flex flex-col"
                                            >
                                                <div class="absolute top-4 right-4 bg-gradient-to-r from-amber-600 to-amber-700 text-white text-[10px] font-extrabold uppercase tracking-widest px-3 py-1 rounded-full shadow-md">
                                                    ★ Most Popular
                                                </div>
                                                <div class="w-14 h-14 rounded-2xl bg-amber-200/80 group-hover:bg-amber-600 group-hover:text-white text-amber-800 flex items-center justify-center transition-colors duration-300 mb-5">
                                                    {{-- Camel Caravan & Dunes Icon --}}
                                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 19c-3 0-5-3-9-3s-5 3-8 3"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 14c1-2 2-3 4-2 2 1 3 0 4-2 1-1 3-1 4 1l2 5"/>
                                                        <circle cx="17" cy="6" r="3"/>
                                                    </svg>
                                                </div>
                                                <div class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider text-amber-900 bg-amber-200/80 mb-2 w-max">
                                                    Signature Sweet Spot
                                                </div>
                                                <h4 class="font-display text-xl font-bold text-slate-900 group-hover:text-amber-800 transition-colors">
                                                    {{ ui_label('quiz_dur_4_7', '4–7 Days') }}
                                                </h4>
                                                <p class="text-sm text-slate-600 mt-1 leading-relaxed">
                                                    Classic Desert dunes, Erg Chebbi glamping, and ancient Imperial medinas.
                                                </p>
                                                <div class="mt-4 pt-4 border-t border-amber-200/60 flex items-center text-xs font-bold text-amber-800 group-hover:translate-x-1 transition-transform">
                                                    <span>Select duration</span>
                                                    <span class="ml-1.5">&rarr;</span>
                                                </div>
                                            </button>

                                            {{-- 8+ Days Card (Full Immersion) --}}
                                            <button
                                                type="button"
                                                @click="duration = '8+'; step = 2"
                                                :class="duration === '8+' ? 'border-amber-500 bg-amber-500/10 ring-4 ring-amber-500/20 shadow-xl' : 'border-stone-200 bg-stone-50/60 hover:border-amber-400 hover:bg-white hover:shadow-xl hover:-translate-y-1'"
                                                class="group relative text-left p-6 sm:p-7 rounded-3xl border-2 transition-all duration-300 cursor-pointer overflow-hidden flex flex-col"
                                            >
                                                <div class="absolute top-4 right-4 bg-emerald-700 text-white text-[10px] font-extrabold uppercase tracking-widest px-3 py-1 rounded-full shadow-md">
                                                    Full Immersion
                                                </div>
                                                <div class="w-14 h-14 rounded-2xl bg-amber-100/80 group-hover:bg-amber-600 group-hover:text-white text-amber-700 flex items-center justify-center transition-colors duration-300 mb-5">
                                                    {{-- Crown & Compass Icon --}}
                                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 2l3 6 6-1-4 6 1 7-6-3-6 3 1-7-4-6 6 1 3-6z"/>
                                                    </svg>
                                                </div>
                                                <div class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider text-emerald-800 bg-emerald-100 mb-2 w-max">
                                                    Grand Journey
                                                </div>
                                                <h4 class="font-display text-xl font-bold text-slate-900 group-hover:text-amber-800 transition-colors">
                                                    {{ ui_label('quiz_dur_8_plus', '8+ Days') }}
                                                </h4>
                                                <p class="text-sm text-slate-500 mt-1 leading-relaxed">
                                                    Grand cross-country expedition from North to South, Atlantic coast to Sahara.
                                                </p>
                                                <div class="mt-4 pt-4 border-t border-stone-200/60 flex items-center text-xs font-bold text-amber-700 group-hover:translate-x-1 transition-transform">
                                                    <span>Select duration</span>
                                                    <span class="ml-1.5">&rarr;</span>
                                                </div>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- STEP 2: TRAVEL STYLE --}}
                                    <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
                                        <div class="text-center max-w-xl mx-auto mb-8">
                                            <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900 mb-2">
                                                {{ ui_label('quiz_step_2', 'What is your preferred travel style?') }}
                                            </h3>
                                            <p class="text-sm text-slate-500">Pick the primary vibe and landscape you wish to experience.</p>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                                            {{-- Desert & Glamping --}}
                                            <button
                                                type="button"
                                                @click="style = 'desert'; step = 3"
                                                :class="style === 'desert' ? 'border-amber-500 bg-amber-500/10 ring-4 ring-amber-500/20 shadow-xl' : 'border-stone-200 bg-stone-50/60 hover:border-amber-400 hover:bg-white hover:shadow-xl hover:-translate-y-1'"
                                                class="group text-left p-6 rounded-3xl border-2 transition-all duration-300 cursor-pointer flex flex-col justify-between"
                                            >
                                                <div>
                                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 group-hover:bg-amber-600 group-hover:text-white flex items-center justify-center transition-colors mb-4">
                                                        {{-- Tent & Stars --}}
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21l9-18 9 18H3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18"/></svg>
                                                    </div>
                                                    <h4 class="font-bold text-slate-900 text-base group-hover:text-amber-800 transition-colors">Sahara Desert &amp; Luxury Camps</h4>
                                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Erg Chebbi dunes, camel trekking &amp; starry luxury bivouacs.</p>
                                                </div>
                                                <div class="mt-4 pt-3 border-t border-stone-200/50 text-xs font-semibold text-amber-700">Select &rarr;</div>
                                            </button>

                                            {{-- Imperial Cities & Culture --}}
                                            <button
                                                type="button"
                                                @click="style = 'imperial_cities'; step = 3"
                                                :class="style === 'imperial_cities' ? 'border-amber-500 bg-amber-500/10 ring-4 ring-amber-500/20 shadow-xl' : 'border-stone-200 bg-stone-50/60 hover:border-amber-400 hover:bg-white hover:shadow-xl hover:-translate-y-1'"
                                                class="group text-left p-6 rounded-3xl border-2 transition-all duration-300 cursor-pointer flex flex-col justify-between"
                                            >
                                                <div>
                                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 group-hover:bg-amber-600 group-hover:text-white flex items-center justify-center transition-colors mb-4">
                                                        {{-- Moroccan Arch / Fortress --}}
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m4 0h1m-5 4h1m4 0h1m-5 4h1m4 0h1"/></svg>
                                                    </div>
                                                    <h4 class="font-bold text-slate-900 text-base group-hover:text-amber-800 transition-colors">Imperial Cities &amp; Heritage</h4>
                                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Fes medinas, Marrakech palaces &amp; UNESCO Kasbahs.</p>
                                                </div>
                                                <div class="mt-4 pt-3 border-t border-stone-200/50 text-xs font-semibold text-amber-700">Select &rarr;</div>
                                            </button>

                                            {{-- Atlas Mountains & Coast --}}
                                            <button
                                                type="button"
                                                @click="style = 'mountains'; step = 3"
                                                :class="style === 'mountains' ? 'border-amber-500 bg-amber-500/10 ring-4 ring-amber-500/20 shadow-xl' : 'border-stone-200 bg-stone-50/60 hover:border-amber-400 hover:bg-white hover:shadow-xl hover:-translate-y-1'"
                                                class="group text-left p-6 rounded-3xl border-2 transition-all duration-300 cursor-pointer flex flex-col justify-between"
                                            >
                                                <div>
                                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 group-hover:bg-amber-600 group-hover:text-white flex items-center justify-center transition-colors mb-4">
                                                        {{-- Mountain Peaks & Sea --}}
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L15 6l-4 6-2-3-6 11z"/></svg>
                                                    </div>
                                                    <h4 class="font-bold text-slate-900 text-base group-hover:text-amber-800 transition-colors">Atlas Mountains &amp; Coast</h4>
                                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">High Atlas valleys, Berber villages &amp; Essaouira coast.</p>
                                                </div>
                                                <div class="mt-4 pt-3 border-t border-stone-200/50 text-xs font-semibold text-amber-700">Select &rarr;</div>
                                            </button>

                                            {{-- Grand Signature Mix --}}
                                            <button
                                                type="button"
                                                @click="style = 'mix'; step = 3"
                                                :class="style === 'mix' ? 'border-amber-500 bg-amber-500/10 ring-4 ring-amber-500/20 shadow-xl' : 'border-stone-200 bg-stone-50/60 hover:border-amber-400 hover:bg-white hover:shadow-xl hover:-translate-y-1'"
                                                class="group text-left p-6 rounded-3xl border-2 transition-all duration-300 cursor-pointer flex flex-col justify-between"
                                            >
                                                <div>
                                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 group-hover:bg-amber-600 group-hover:text-white flex items-center justify-center transition-colors mb-4">
                                                        {{-- Compass & Sparkles --}}
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6l2 4 4 2-4 2-2 4-2-4-4-2 4-2 2-4z"/></svg>
                                                    </div>
                                                    <h4 class="font-bold text-slate-900 text-base group-hover:text-amber-800 transition-colors">Grand Signature Mix</h4>
                                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">The ultimate Moroccan combination of desert, culture &amp; nature.</p>
                                                </div>
                                                <div class="mt-4 pt-3 border-t border-stone-200/50 text-xs font-semibold text-amber-700">Select &rarr;</div>
                                            </button>
                                        </div>

                                        <div class="mt-8 text-center">
                                            <button type="button" @click="step = 1" class="inline-flex items-center gap-1.5 text-sm font-bold text-stone-500 hover:text-stone-900 transition-colors cursor-pointer">
                                                <span>&larr;</span>
                                                <span>Back to Duration</span>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- STEP 3: GROUP TYPE --}}
                                    <div x-show="step === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
                                        <div class="text-center max-w-xl mx-auto mb-8">
                                            <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900 mb-2">
                                                {{ ui_label('quiz_step_3', 'Who are you traveling with?') }}
                                            </h3>
                                            <p class="text-sm text-slate-500">We optimize vehicle seating, riad suite configurations, and privacy.</p>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                                            {{-- Couple --}}
                                            <button
                                                type="button"
                                                @click="group = 'couple'; step = 4"
                                                :class="group === 'couple' ? 'border-amber-500 bg-amber-500/10 ring-4 ring-amber-500/20 shadow-xl' : 'border-stone-200 bg-stone-50/60 hover:border-amber-400 hover:bg-white hover:shadow-xl hover:-translate-y-1'"
                                                class="group text-left p-6 rounded-3xl border-2 transition-all duration-300 cursor-pointer flex flex-col justify-between"
                                            >
                                                <div>
                                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 group-hover:bg-amber-600 group-hover:text-white flex items-center justify-center transition-colors mb-4">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                                    </div>
                                                    <h4 class="font-bold text-slate-900 text-base group-hover:text-amber-800 transition-colors">Romantic Couple</h4>
                                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Honeymoons, anniversaries &amp; candlelit riads.</p>
                                                </div>
                                                <div class="mt-4 pt-3 border-t border-stone-200/50 text-xs font-semibold text-amber-700">Find Matches &rarr;</div>
                                            </button>

                                            {{-- Family --}}
                                            <button
                                                type="button"
                                                @click="group = 'family'; step = 4"
                                                :class="group === 'family' ? 'border-amber-500 bg-amber-500/10 ring-4 ring-amber-500/20 shadow-xl' : 'border-stone-200 bg-stone-50/60 hover:border-amber-400 hover:bg-white hover:shadow-xl hover:-translate-y-1'"
                                                class="group text-left p-6 rounded-3xl border-2 transition-all duration-300 cursor-pointer flex flex-col justify-between"
                                            >
                                                <div>
                                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 group-hover:bg-amber-600 group-hover:text-white flex items-center justify-center transition-colors mb-4">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                                    </div>
                                                    <h4 class="font-bold text-slate-900 text-base group-hover:text-amber-800 transition-colors">Family Adventure</h4>
                                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Relaxed driving pace, pools &amp; engaging kids activities.</p>
                                                </div>
                                                <div class="mt-4 pt-3 border-t border-stone-200/50 text-xs font-semibold text-amber-700">Find Matches &rarr;</div>
                                            </button>

                                            {{-- Friends --}}
                                            <button
                                                type="button"
                                                @click="group = 'friends'; step = 4"
                                                :class="group === 'friends' ? 'border-amber-500 bg-amber-500/10 ring-4 ring-amber-500/20 shadow-xl' : 'border-stone-200 bg-stone-50/60 hover:border-amber-400 hover:bg-white hover:shadow-xl hover:-translate-y-1'"
                                                class="group text-left p-6 rounded-3xl border-2 transition-all duration-300 cursor-pointer flex flex-col justify-between"
                                            >
                                                <div>
                                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 group-hover:bg-amber-600 group-hover:text-white flex items-center justify-center transition-colors mb-4">
                                                        {{-- 4x4 Vehicle --}}
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10M13 16h2m4 0h2v-5l-3-4h-5v9"/></svg>
                                                    </div>
                                                    <h4 class="font-bold text-slate-900 text-base group-hover:text-amber-800 transition-colors">Private Friends Group</h4>
                                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Spacious private 4x4 convoy &amp; campfire evenings.</p>
                                                </div>
                                                <div class="mt-4 pt-3 border-t border-stone-200/50 text-xs font-semibold text-amber-700">Find Matches &rarr;</div>
                                            </button>

                                            {{-- Solo --}}
                                            <button
                                                type="button"
                                                @click="group = 'solo'; step = 4"
                                                :class="group === 'solo' ? 'border-amber-500 bg-amber-500/10 ring-4 ring-amber-500/20 shadow-xl' : 'border-stone-200 bg-stone-50/60 hover:border-amber-400 hover:bg-white hover:shadow-xl hover:-translate-y-1'"
                                                class="group text-left p-6 rounded-3xl border-2 transition-all duration-300 cursor-pointer flex flex-col justify-between"
                                            >
                                                <div>
                                                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 group-hover:bg-amber-600 group-hover:text-white flex items-center justify-center transition-colors mb-4">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                    </div>
                                                    <h4 class="font-bold text-slate-900 text-base group-hover:text-amber-800 transition-colors">Solo Explorer</h4>
                                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Dedicated private driver-guide &amp; 100% peace of mind.</p>
                                                </div>
                                                <div class="mt-4 pt-3 border-t border-stone-200/50 text-xs font-semibold text-amber-700">Find Matches &rarr;</div>
                                            </button>
                                        </div>

                                        <div class="mt-8 text-center">
                                            <button type="button" @click="step = 2" class="inline-flex items-center gap-1.5 text-sm font-bold text-stone-500 hover:text-stone-900 transition-colors cursor-pointer">
                                                <span>&larr;</span>
                                                <span>Back to Travel Style</span>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- STEP 4: MATCHES RESULTS --}}
                                    <div x-show="step === 4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-6 border-b border-stone-200">
                                            <div>
                                                <span class="text-xs font-bold uppercase tracking-widest text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">
                                                    Matched For You
                                                </span>
                                                <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                                                    {{ ui_label('quiz_results_title', 'Your Top Matching Morocco Expeditions') }}
                                                </h3>
                                            </div>
                                            <button
                                                type="button"
                                                @click="reset()"
                                                class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider text-amber-800 bg-amber-100/80 hover:bg-amber-200 transition-colors cursor-pointer self-start sm:self-auto"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                <span>{{ ui_label('quiz_restart', 'Retake Quiz') }}</span>
                                            </button>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                            <template x-for="tour in fallbackMatches" :key="tour.id">
                                                <div class="group rounded-3xl border border-stone-200 bg-white overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col hover:-translate-y-1">
                                                    <a :href="tour.url" class="relative block aspect-[16/10] bg-stone-100 overflow-hidden">
                                                        <img :src="tour.image" :alt="tour.title" :title="tour.title" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy">
                                                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                                                        <div class="absolute top-3 left-3 bg-slate-900/85 backdrop-blur-md text-white text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full border border-white/10">
                                                            <span x-text="tour.duration_days + ' Days'"></span>
                                                        </div>
                                                        <div class="absolute bottom-3 left-3 text-white flex items-center gap-1.5 text-xs font-bold drop-shadow">
                                                            <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                                                            <span x-text="'Departs ' + (tour.departure || 'Morocco')"></span>
                                                        </div>
                                                    </a>
                                                    <div class="p-6 flex-1 flex flex-col justify-between">
                                                        <div>
                                                            <div class="flex items-center gap-2 mb-2">
                                                                <span class="text-amber-500 text-xs font-bold tracking-tight">★★★★★</span>
                                                                <span class="text-xs font-bold text-slate-700" x-text="tour.rating_avg.toFixed(1)"></span>
                                                                <span class="text-xs text-slate-400" x-text="'(' + tour.review_count + ')'"></span>
                                                            </div>
                                                            <a :href="tour.url" class="font-display text-lg font-bold text-slate-900 group-hover:text-amber-700 line-clamp-2 leading-snug transition-colors" x-text="tour.title"></a>
                                                            <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed" x-text="tour.subtitle"></p>
                                                        </div>

                                                        <div class="mt-6 pt-4 border-t border-stone-100 flex items-center justify-between">
                                                            <div>
                                                                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">From</span>
                                                                <span class="text-xl font-extrabold text-slate-900" x-text="$store.currency.format(tour.base_price_usd)"></span>
                                                            </div>
                                                            <a
                                                                :href="tour.url"
                                                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-amber-900/20 hover:shadow-lg hover:brightness-105 active:scale-95 transition-all"
                                                                style="background: linear-gradient(135deg, var(--theme-primary) 0%, #D97706 100%);"
                                                            >
                                                                <span>View Itinerary</span>
                                                                <span class="text-sm leading-none">&rarr;</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>

                                        {{-- Bespoke alternative banner --}}
                                        <div class="mt-8 p-6 rounded-2xl bg-amber-50/70 border border-amber-200/70 flex flex-col sm:flex-row items-center justify-between gap-4">
                                            <div class="text-center sm:text-left">
                                                <h4 class="font-bold text-slate-900 text-sm">Want a 100% custom itinerary tailored to your exact dates?</h4>
                                                <p class="text-xs text-slate-600 mt-0.5">Our Marrakech travel designers will craft a private bespoke journey within 24 hours.</p>
                                            </div>
                                            <a href="{{ locale_route('pages.tailor_made') }}" class="whitespace-nowrap px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider bg-slate-900 text-white hover:bg-slate-800 transition-colors shadow-sm">
                                                Request Tailor-Made &rarr;
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    @endif
                    @break

                @case('featured_destinations')
                    @if(cms_feature('module_destinations') && $featuredDestinations->isNotEmpty())
                        <section class="py-16 md:py-24 {{ $bgClass }}">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                                    <div>
                                        <span class="luxury-eyebrow mb-2">Curated Moroccan Stops</span>
                                        <h2 class="font-display text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">{{ $st?->title }}</h2>
                                        <p class="text-slate-600 mt-2 text-base sm:text-lg max-w-2xl leading-relaxed">{{ $st?->subtitle }}</p>
                                    </div>
                                    <a href="{{ locale_route('destinations.index') }}" class="group text-sm font-bold inline-flex items-center gap-1.5 hover:underline" style="color: var(--theme-primary);">
                                        <span>{{ $st?->cta_text ?: ui_label('destinations', 'All Destinations') }}</span>
                                        <span class="transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                                    </a>
                                </div>
                                <div x-reveal class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                                    @foreach($featuredDestinations as $dest)
                                        @php $dt = $dest->translate($currentLocale); @endphp
                                        <a href="{{ locale_route('destinations.tours_from', ['slug' => $dest->slug]) }}" class="group relative rounded-3xl overflow-hidden aspect-[4/3] bg-slate-900 shadow-md hover:-translate-y-2 hover:shadow-2xl transition-all duration-500">
                                            @if($dest->image_path)
                                                <x-responsive-image :path="$dest->image_path" :width="$dest->image_width" :height="$dest->image_height" :alt="$dt?->name ?? $dest->slug" variant="medium" sizes="(max-width: 768px) 100vw, 33vw" class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 opacity-90" />
                                            @endif
                                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/25 to-transparent"></div>
                                            <div class="absolute bottom-6 left-6 right-6 text-white">
                                                <span class="text-[11px] font-bold uppercase tracking-widest text-amber-300 block mb-1">Departure City</span>
                                                <h3 class="font-display text-2xl sm:text-3xl font-extrabold leading-snug">{{ $dt?->name ?? $dest->slug }}</h3>
                                                @if($dt?->tagline)
                                                    <p class="text-xs sm:text-sm text-slate-200 mt-1 line-clamp-1 font-light">{{ $dt->tagline }}</p>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @endif
                    @break

                @case('featured_categories')
                    @if($categories->isNotEmpty())
                        <section class="py-16 md:py-24 {{ $bgClass }}">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                                <div class="text-center max-w-2xl mx-auto mb-12">
                                    <span class="luxury-eyebrow mb-2">Tailored Circuit Types</span>
                                    <h2 class="font-display text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">{{ $st?->title }}</h2>
                                    <p class="text-slate-600 mt-2 text-base sm:text-lg leading-relaxed">{{ $st?->subtitle }}</p>
                                </div>
                                <div x-reveal class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                                    @foreach($categories as $cat)
                                        @php $ct = $cat->translate($currentLocale); @endphp
                                        <a href="{{ locale_route('categories.show', ['slug' => $cat->slug]) }}" class="group bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs hover:-translate-y-2 hover:shadow-xl transition-all duration-300 flex flex-col">
                                            <div class="aspect-[16/10] bg-slate-100 overflow-hidden relative">
                                                @if($cat->image_path)
                                                    <x-responsive-image :path="$cat->image_path" :width="$cat->image_width" :height="$cat->image_height" :alt="$ct?->name ?? $cat->slug" variant="medium" class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700" />
                                                @endif
                                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/40 via-transparent to-transparent"></div>
                                            </div>
                                            <div class="p-5 flex-1 flex flex-col">
                                                <h3 class="font-display text-lg font-bold text-slate-900 group-hover:text-amber-700 transition-colors">{{ $ct?->name ?? $cat->slug }}</h3>
                                                <p class="text-xs text-slate-500 mt-1.5 line-clamp-2 leading-relaxed">{{ $ct?->description }}</p>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @endif
                    @break

                @case('popular_tours')
                    @if($popularTours->isNotEmpty())
                        <section class="py-16 md:py-24 {{ $bgClass }}">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                                    <div>
                                        <span class="luxury-eyebrow mb-2">Signature Journeys</span>
                                        <h2 class="font-display text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">{{ $st?->title }}</h2>
                                        <p class="text-slate-600 mt-2 text-base sm:text-lg max-w-2xl leading-relaxed">{{ $st?->subtitle }}</p>
                                    </div>
                                    <a href="{{ locale_route('tours.index') }}" class="group text-sm font-bold inline-flex items-center gap-1.5 hover:underline" style="color: var(--theme-primary);">
                                        <span>{{ $st?->cta_text ?: ui_label('explore_tours', 'Explore Tours') }}</span>
                                        <span class="transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                                    </a>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                                    @foreach($popularTours as $tour)
                                        <x-tour-card :tour="$tour" :locale="$currentLocale" />
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @endif
                    @break

                @case('why_choose_us')
                    <section class="py-16 md:py-24 {{ $bgClass }}" @if($bgStyle) style="{{ $bgStyle }}" @endif>
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">
                            <div>
                                <span class="luxury-eyebrow mb-2 text-amber-400">The Boutique Difference</span>
                                <h2 class="font-display text-3xl sm:text-5xl font-extrabold mb-5 tracking-tight leading-tight">{{ $st?->title }}</h2>
                                <p class="text-slate-300 mb-7 text-base sm:text-lg leading-relaxed font-light">{{ $st?->subtitle }}</p>
                                @if($st?->content)
                                    <ul class="space-y-3.5 mb-9">
                                        @foreach(explode('|', $st->content) as $bullet)
                                            <li class="flex items-start gap-3">
                                                <span class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5 text-white text-xs font-bold shadow-sm" style="background-color: var(--theme-accent);">&check;</span>
                                                <span class="text-slate-200 text-sm leading-relaxed">{{ trim($bullet) }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                                <a href="{{ locale_route('pages.about') }}" class="group inline-flex items-center gap-2 px-8 py-3.5 rounded-full font-bold text-xs uppercase tracking-wider text-white shadow-lg hover:shadow-xl hover:-translate-y-0.5 active:scale-95 transition-all duration-300" style="background: linear-gradient(135deg, var(--theme-primary) 0%, #D97706 100%);">
                                    <span>{{ $st?->cta_text ?: ui_label('about', 'About Us') }}</span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                            @if($section->image_path)
                                <div class="rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                                    <x-responsive-image :path="$section->image_path" :width="$section->image_width ?: 1200" :height="$section->image_height ?: 800" :alt="$st?->title ?? 'Why Choose Us'" variant="medium" class="w-full h-auto object-cover hover:scale-105 transition-transform duration-700" />
                                </div>
                            @endif
                        </div>
                    </section>
                    @break

                @case('verified_reviews')
                    @if(cms_feature('module_reviews') && $reviews->isNotEmpty())
                        <section class="py-16 md:py-24 {{ $bgClass }}">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                                <div class="text-center max-w-2xl mx-auto mb-12">
                                    <span class="luxury-eyebrow mb-2">Google &amp; TripAdvisor Verified</span>
                                    <h2 class="font-display text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">{{ $st?->title }}</h2>
                                    <p class="text-slate-600 mt-2 text-base sm:text-lg leading-relaxed">{{ $st?->subtitle }}</p>
                                </div>
                                <div x-reveal class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                                    @foreach($reviews->take(4) as $review)
                                        <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs hover:-translate-y-1.5 hover:shadow-xl transition-all duration-300 flex flex-col">
                                            <div class="flex items-center justify-between mb-4">
                                                <div class="flex text-amber-400 text-sm tracking-wider">
                                                    @for($i = 0; $i < $review->rating; $i++) &#9733; @endfor
                                                </div>
                                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                    {{ ucfirst($review->platform) }}
                                                </span>
                                            </div>
                                            @if($review->title)
                                                <h3 class="font-display font-bold text-slate-900 text-base mb-2 leading-snug">{{ $review->title }}</h3>
                                            @endif
                                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed flex-1 italic">"{{ $review->comment }}"</p>
                                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                                <span class="font-bold text-slate-900">{{ $review->reviewer_name }}</span>
                                                <span class="text-slate-500 uppercase tracking-wider text-[11px]">{{ $review->country_flag }} &bull; {{ $review->country_name }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @endif
                    @break

                @case('latest_blog')
                    @if(cms_feature('module_blog') && $blogPosts->isNotEmpty())
                        <section class="py-16 md:py-24 {{ $bgClass }}">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                                    <div>
                                        <span class="luxury-eyebrow mb-2">Insider Travel Dispatches</span>
                                        <h2 class="font-display text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">{{ $st?->title }}</h2>
                                        <p class="text-slate-600 mt-2 text-base sm:text-lg max-w-2xl leading-relaxed">{{ $st?->subtitle }}</p>
                                    </div>
                                    <a href="{{ locale_route('blog.index') }}" class="group text-sm font-bold inline-flex items-center gap-1.5 hover:underline" style="color: var(--theme-primary);">
                                        <span>{{ $st?->cta_text ?: ui_label('blog', 'Travel Blog') }}</span>
                                        <span class="transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                                    </a>
                                </div>
                                <div x-reveal class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                    @foreach($blogPosts as $post)
                                        @php $pt = $post->translate($currentLocale); @endphp
                                        <article class="group bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-xs hover:-translate-y-2 hover:shadow-2xl transition-all duration-300 flex flex-col">
                                            <a href="{{ locale_route('blog.show', ['slug' => $post->slug]) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden relative">
                                                @if($post->image_path)
                                                    <x-responsive-image :path="$post->image_path" :width="$post->image_width" :height="$post->image_height" :alt="$pt?->title ?? $post->slug" variant="medium" class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700" />
                                                @endif
                                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/40 via-transparent to-transparent"></div>
                                            </a>
                                            <div class="p-6 flex-1 flex flex-col">
                                                <span class="text-[11px] font-bold uppercase tracking-widest block mb-1" style="color: var(--theme-accent);">{{ $pt?->category_name }}</span>
                                                <h3 class="font-display text-xl font-bold text-slate-900 mt-1 mb-2.5 line-clamp-2 leading-snug group-hover:text-amber-800 transition-colors">
                                                    <a href="{{ locale_route('blog.show', ['slug' => $post->slug]) }}">{{ $pt?->title }}</a>
                                                </h3>
                                                <p class="text-sm text-slate-600 line-clamp-2 mb-4 leading-relaxed">{{ $pt?->excerpt }}</p>
                                                <a href="{{ locale_route('blog.show', ['slug' => $post->slug]) }}" class="mt-auto group inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider hover:underline" style="color: var(--theme-primary);">
                                                    <span>{{ ui_label('read_article', 'Read Story') }}</span>
                                                    <span class="transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                                                </a>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @endif
                    @break

                @case('cta_banner')
                    @if(cms_feature('module_tailor_made'))
                        <section class="py-20 md:py-28 text-white relative overflow-hidden" style="background: linear-gradient(135deg, var(--theme-secondary, #0F172A) 0%, #1e293b 50%, var(--theme-primary, #B45309) 100%);">
                            <div class="absolute inset-0 bg-radial from-white/5 to-transparent pointer-events-none"></div>
                            <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                                <span class="inline-block text-xs font-bold tracking-widest uppercase text-amber-300 mb-3 bg-white/10 backdrop-blur-sm border border-white/15 px-3.5 py-1 rounded-full">Tailor-Made Concierge</span>
                                <h2 class="font-display text-3xl sm:text-6xl font-extrabold mb-4 tracking-tight leading-tight">{{ $st?->title }}</h2>
                                <p class="text-slate-200 text-base sm:text-xl mb-9 max-w-2xl mx-auto leading-relaxed font-light">{{ $st?->subtitle }}</p>
                                <a href="{{ locale_route('pages.tailor_made') }}" class="group inline-flex items-center gap-2.5 px-9 py-4 rounded-full font-bold text-sm uppercase tracking-wider bg-white text-slate-900 shadow-2xl hover:shadow-white/20 hover:-translate-y-1 hover:brightness-105 active:scale-95 transition-all duration-300">
                                    <span>{{ $st?->cta_text ?: ui_label('plan_my_trip', 'Plan My Trip') }}</span>
                                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </section>
                    @endif
                    @break
            @endswitch
        @endif
    @endforeach
@endsection
