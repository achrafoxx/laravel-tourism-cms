@extends('layouts.frontend')

@section('content')
    @php
        $destName = $translation?->name ?? $destination->slug;
        $heading = $isToursFromRoute
            ? ui_label('departure_from', 'Tours from').' '.$destName
            : $destName;
    @endphp

    <section class="relative bg-slate-900 py-18 sm:py-24 overflow-hidden">
        @if($destination->image_path)
            <x-responsive-image :path="$destination->image_path" :width="$destination->image_width" :height="$destination->image_height" :alt="$heading" priority="true" sizes="100vw" class="absolute inset-0 w-full h-full object-cover opacity-50" />
        @endif
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white" x-reveal>
            <div class="text-xs uppercase tracking-widest font-bold text-amber-300 mb-2">{{ ui_label('destination_guide', 'Morocco Destination Guide') }}</div>
            <h1 class="text-3xl sm:text-5xl font-extrabold mb-3">{{ $heading }}</h1>
            @if($translation?->tagline)
                <p class="text-lg text-slate-200 max-w-2xl">{{ $translation->tagline }}</p>
            @endif
        </div>
    </section>

    <section class="py-12 bg-white border-b border-slate-200" x-reveal>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 cms-prose">
                {!! clean_html($translation?->description) !!}
            </div>
            <div class="bg-amber-50/70 rounded-2xl border border-amber-200/80 p-6 space-y-4">
                @if(!empty($translation?->highlights))
                    <div>
                        <h2 class="font-extrabold text-slate-900 mb-2">{{ ui_label('highlights_title', 'Top Experiences') }}</h2>
                        <ul class="space-y-1.5 text-sm text-slate-700">
                            @foreach($translation->highlights as $hl)
                                <li class="flex items-start gap-2"><span class="font-bold" style="color: var(--theme-primary);">&check;</span><span>{{ $hl }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if($translation?->best_time)
                    <div class="pt-3 border-t border-amber-200 text-sm">
                        <span class="font-bold text-slate-900 block">{{ ui_label('best_time_to_visit', 'Best Time to Visit') }}</span>
                        <span class="text-slate-700">{{ $translation->best_time }}</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="py-14 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-8">
                {{ ui_label('tours_in_destination', 'Tours Featuring') }} {{ $destName }}
            </h2>

            @if($tours->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center">
                    <p class="text-slate-600 mb-4">{{ ui_label('no_tours_found', 'No scheduled tours found for this destination.') }}</p>
                    <a href="{{ locale_route('pages.tailor_made') }}" class="inline-flex px-5 py-2.5 rounded-xl font-bold text-white" style="background-color: var(--theme-primary);">
                        {{ ui_label('plan_my_trip', 'Plan My Trip') }}
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($tours as $tour)
                        <x-tour-card :tour="$tour" :locale="$currentLocale" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
