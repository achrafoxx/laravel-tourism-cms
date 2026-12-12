@extends('layouts.frontend')

@section('content')
    @php
        $bannerImg = $page?->banner_image;
        $pt = $page?->translate($currentLocale);
    @endphp

    <!-- Page Banner -->
    <section class="relative bg-slate-900 py-16 sm:py-20 overflow-hidden">
        @if($bannerImg)
            <x-responsive-image :path="$bannerImg" :width="$page->banner_width" :height="$page->banner_height" :alt="$pt?->banner_title ?? 'Tours'" priority="true" sizes="100vw" class="absolute inset-0 w-full h-full object-cover opacity-45" />
        @endif
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
            <h1 class="text-3xl sm:text-5xl font-extrabold mb-3">{{ $pt?->banner_title ?? ui_label('tours', 'All Tours') }}</h1>
            @if($pt?->banner_subtitle)
                <p class="text-lg text-slate-200 max-w-2xl">{{ $pt->banner_subtitle }}</p>
            @endif
        </div>
    </section>

    <section class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Filter Bar with Smooth Mobile Filter Drawer -->
            <div x-data="{ filtersOpen: window.innerWidth >= 640 }" @resize.window="if (window.innerWidth >= 640) filtersOpen = true" class="mb-8">
                <div class="sm:hidden mb-3">
                    <button
                        type="button"
                        @click="filtersOpen = !filtersOpen"
                        :aria-expanded="filtersOpen"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-2xl bg-white border border-slate-200 text-sm font-bold text-slate-800 shadow-xs active:scale-[0.99] transition-all cursor-pointer"
                    >
                        <span>{{ ui_label('filter_tours', 'Filter Tours') }}</span>
                        <svg class="w-4 h-4 text-slate-500 transition-transform duration-500 ease-in-out" :class="filtersOpen ? 'rotate-180 text-[var(--color-primary)]' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                </div>

                <div
                    class="grid transition-all duration-500 ease-in-out sm:!grid-rows-[1fr] sm:!opacity-100"
                    :class="filtersOpen ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                >
                    <div class="overflow-hidden">
                        <form method="GET" action="{{ locale_route('tours.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 shadow-xs">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ ui_label('search_placeholder', 'Search tours...') }}" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-600 focus:outline-none transition-colors">
                            <select name="destination" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-amber-600 focus:outline-none transition-colors">
                                <option value="">{{ ui_label('all_destinations', 'All Destinations') }}</option>
                                @foreach($destinations as $dest)
                                    <option value="{{ $dest->slug }}" @selected(request('destination') === $dest->slug)>{{ $dest->tField('name') }}</option>
                                @endforeach
                            </select>
                            <select name="category" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-amber-600 focus:outline-none transition-colors">
                                <option value="">{{ ui_label('all_categories', 'All Categories') }}</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->tField('name') }}</option>
                                @endforeach
                            </select>
                            <select name="duration" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-amber-600 focus:outline-none transition-colors">
                                <option value="">{{ ui_label('days', 'Days') }}</option>
                                <option value="1-3" @selected(request('duration') === '1-3')>1–3 {{ ui_label('days', 'Days') }}</option>
                                <option value="4-7" @selected(request('duration') === '4-7')>4–7 {{ ui_label('days', 'Days') }}</option>
                                <option value="8+" @selected(request('duration') === '8+')>8+ {{ ui_label('days', 'Days') }}</option>
                            </select>
                            <button type="submit" class="rounded-xl px-4 py-2.5 text-sm font-bold text-white cursor-pointer hover:opacity-95 active:scale-[0.98] transition-all" style="background-color: var(--theme-primary);">
                                {{ ui_label('search_button', 'Search Tours') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            @if($pt?->content)
                <div class="cms-prose mb-8 bg-white rounded-2xl border border-slate-200 p-6">{!! clean_html($pt->content) !!}</div>
            @endif

            @if($tours->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
                    <p class="text-slate-600 mb-4">{{ ui_label('no_tours_found', 'No tours match your filters.') }}</p>
                    <a href="{{ locale_route('pages.tailor_made') }}" class="inline-flex px-5 py-2.5 rounded-xl text-sm font-bold text-white" style="background-color: var(--theme-primary);">
                        {{ ui_label('plan_my_trip', 'Plan My Trip') }}
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($tours as $tour)
                        <x-tour-card :tour="$tour" :locale="$currentLocale" />
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $tours->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
