@extends('layouts.frontend')

@section('content')
    <article class="py-10 sm:py-14 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--theme-accent);">
                {{ $translation?->category_name }} &bull; {{ optional($post->published_at)->format('M d, Y') }} &bull; {{ ui_label('by_author', 'By') }} {{ $post->author_name }}
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-6">{{ $translation?->title }}</h1>

            @if($post->image_path)
                <div class="rounded-2xl overflow-hidden mb-8 shadow-md">
                    <x-responsive-image :path="$post->image_path" :width="$post->image_width" :height="$post->image_height" :alt="$translation?->title ?? $post->slug" priority="true" class="w-full h-auto object-cover" />
                </div>
            @endif

            <div class="cms-prose">
                {!! clean_html($translation?->content) !!}
            </div>
        </div>
    </article>

    @if($featuredTours->isNotEmpty())
        <section class="py-14 bg-slate-50 border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-extrabold text-slate-900 mb-6">{{ ui_label('explore_tours', 'Recommended Morocco Tours') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                    @foreach($featuredTours as $tour)
                        <x-tour-card :tour="$tour" :locale="$currentLocale" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
