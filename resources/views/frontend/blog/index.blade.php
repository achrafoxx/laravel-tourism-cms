@extends('layouts.frontend')

@section('content')
    @php $pt = $page?->translate($currentLocale); @endphp

    <section class="relative bg-slate-900 py-16 sm:py-20 overflow-hidden">
        @if($page?->banner_image)
            <x-responsive-image :path="$page->banner_image" :width="$page->banner_width" :height="$page->banner_height" :alt="$pt?->banner_title ?? 'Blog'" priority="true" sizes="100vw" class="absolute inset-0 w-full h-full object-cover opacity-45" />
        @endif
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
            <h1 class="text-3xl sm:text-5xl font-extrabold mb-3">{{ $pt?->banner_title ?? ui_label('blog', 'Travel Blog') }}</h1>
            @if($pt?->banner_subtitle)
                <p class="text-lg text-slate-200 max-w-2xl">{{ $pt->banner_subtitle }}</p>
            @endif
        </div>
    </section>

    <section class="py-14 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                @foreach($posts as $post)
                    @php $postT = $post->translate($currentLocale); @endphp
                    <article x-reveal class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:-translate-y-1.5 hover:shadow-xl transition-all duration-300 flex flex-col">
                        <a href="{{ locale_route('blog.show', ['slug' => $post->slug]) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden">
                            @if($post->image_path)
                                <x-responsive-image :path="$post->image_path" :width="$post->image_width" :height="$post->image_height" :alt="$postT?->title ?? $post->slug" variant="medium" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            @endif
                        </a>
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
                                <span class="font-bold uppercase" style="color: var(--theme-accent);">{{ $postT?->category_name }}</span>
                                <span>{{ optional($post->published_at)->format('M d, Y') }}</span>
                            </div>
                            <h2 class="text-xl font-bold text-slate-900 mb-2">
                                <a href="{{ locale_route('blog.show', ['slug' => $post->slug]) }}" class="hover:text-amber-700">{{ $postT?->title }}</a>
                            </h2>
                            <p class="text-sm text-slate-600 line-clamp-3 mb-4">{{ $postT?->excerpt }}</p>
                            <a href="{{ locale_route('blog.show', ['slug' => $post->slug]) }}" class="mt-auto text-sm font-bold hover:underline" style="color: var(--theme-primary);">
                                {{ ui_label('read_article', 'Read Article') }} &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-10">{{ $posts->links() }}</div>
        </div>
    </section>
@endsection
