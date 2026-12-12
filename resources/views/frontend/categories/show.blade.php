@extends('layouts.frontend')

@section('content')
    <section class="relative bg-slate-900 py-16 sm:py-20 overflow-hidden">
        @if($category->image_path)
            <x-responsive-image :path="$category->image_path" :width="$category->image_width" :height="$category->image_height" :alt="$translation?->name ?? $category->slug" priority="true" sizes="100vw" class="absolute inset-0 w-full h-full object-cover opacity-45" />
        @endif
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
            <h1 class="text-3xl sm:text-5xl font-extrabold mb-3">{{ $translation?->name ?? $category->slug }}</h1>
            @if($translation?->description)
                <p class="text-lg text-slate-200 max-w-2xl">{{ $translation->description }}</p>
            @endif
        </div>
    </section>

    <section class="py-14 bg-slate-50" x-reveal>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($tours as $tour)
                    <x-tour-card :tour="$tour" :locale="$currentLocale" />
                @endforeach
            </div>
            <div class="mt-10">{{ $tours->links() }}</div>
        </div>
    </section>
@endsection
