@extends('layouts.frontend')

@section('content')
    @php $pt = $page?->translate($currentLocale); @endphp

    <section class="relative bg-slate-900 py-16 sm:py-20 overflow-hidden">
        @if($page?->banner_image)
            <x-responsive-image :path="$page->banner_image" :width="$page->banner_width" :height="$page->banner_height" :alt="$pt?->banner_title ?? 'Destinations'" priority="true" sizes="100vw" class="absolute inset-0 w-full h-full object-cover opacity-45" />
        @endif
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
            <h1 class="text-3xl sm:text-5xl font-extrabold mb-3">{{ $pt?->banner_title ?? ui_label('destinations', 'Destinations') }}</h1>
            @if($pt?->banner_subtitle)
                <p class="text-lg text-slate-200 max-w-2xl">{{ $pt->banner_subtitle }}</p>
            @endif
        </div>
    </section>

    <section class="py-14 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($pt?->content)
                <div class="cms-prose mb-10 bg-white rounded-2xl border border-slate-200 p-6">{!! clean_html($pt->content) !!}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($destinations as $dest)
                    @php $dt = $dest->translate($currentLocale); @endphp
                    <div x-reveal class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:-translate-y-1.5 hover:shadow-xl transition-all duration-300 flex flex-col">
                        <a href="{{ locale_route('destinations.show', ['slug' => $dest->slug]) }}" class="relative block aspect-[16/10] bg-slate-900 overflow-hidden">
                            @if($dest->image_path)
                                <x-responsive-image :path="$dest->image_path" :width="$dest->image_width" :height="$dest->image_height" :alt="$dt?->name ?? $dest->slug" variant="medium" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            @endif
                        </a>
                        <div class="p-5 flex-1 flex flex-col">
                            <h2 class="text-2xl font-extrabold text-slate-900 mb-1">
                                <a href="{{ locale_route('destinations.show', ['slug' => $dest->slug]) }}" class="hover:text-amber-700">{{ $dt?->name ?? $dest->slug }}</a>
                            </h2>
                            <p class="text-sm text-slate-600 mb-4 flex-1">{{ $dt?->tagline }}</p>
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                                <a href="{{ locale_route('destinations.tours_from', ['slug' => $dest->slug]) }}" class="text-xs font-bold hover:underline" style="color: var(--theme-primary);">
                                    {{ ui_label('departure_from', 'Tours from') }} {{ $dt?->name }} &rarr;
                                </a>
                                <a href="{{ locale_route('destinations.show', ['slug' => $dest->slug]) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold text-white" style="background-color: var(--theme-secondary);">
                                    {{ ui_label('view_details', 'Explore') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
