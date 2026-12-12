@extends('layouts.frontend')

@section('content')
    <section class="relative bg-slate-900 py-16 sm:py-20 overflow-hidden">
        @if($page->banner_image)
            <x-responsive-image :path="$page->banner_image" :width="$page->banner_width" :height="$page->banner_height" :alt="$translation?->banner_title ?? $page->slug" priority="true" sizes="100vw" class="absolute inset-0 w-full h-full object-cover opacity-40" />
        @endif
        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
            <x-breadcrumb :crumbs="$breadcrumbs" class="mb-4 text-white/80" />
            <h1 class="text-3xl sm:text-5xl font-extrabold mb-3">{{ $translation?->banner_title }}</h1>
            @if($translation?->banner_subtitle)
                <p class="text-base sm:text-lg text-slate-200 max-w-3xl leading-relaxed">{{ $translation->banner_subtitle }}</p>
            @endif
        </div>
    </section>

    <section class="py-14 sm:py-20 bg-slate-50/60">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-12 shadow-sm">
                <div class="cms-prose max-w-none">
                    {!! clean_html($translation?->content) !!}
                </div>

                <div class="mt-12 pt-8 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-500">
                    <div>
                        <span>{{ ui_label('last_updated', 'Last updated') }}: </span>
                        <span class="font-semibold text-slate-700">{{ $page->updated_at?->format('F Y') ?? date('F Y') }}</span>
                    </div>
                    <div>
                        <a href="{{ locale_route('pages.contact') }}" class="text-primary hover:underline font-semibold">
                            {{ ui_label('have_questions', 'Have questions? Contact our team') }} &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
