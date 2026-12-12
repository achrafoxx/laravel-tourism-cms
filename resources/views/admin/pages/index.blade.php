@extends('layouts.admin')

@section('title', 'Pages & Banners Manager')
@section('header', 'Pages & Hero Banners Manager')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($pages as $page)
            @php $t = $page->translate('en'); @endphp
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
                @if($page->banner_image)
                    <img src="{{ webp_url($page->banner_image, 'medium') }}" alt="{{ $page->slug }}" class="h-36 w-full object-cover">
                @endif
                <div class="p-5 flex-1 flex flex-col">
                    <span class="text-[11px] font-mono font-bold uppercase text-amber-700">/{{ $page->slug }}</span>
                    <h2 class="text-lg font-bold text-slate-900 mt-1">{{ $t?->banner_title ?? $page->slug }}</h2>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2 flex-1">{{ $t?->banner_subtitle }}</p>
                    <a href="{{ route('admin.pages.edit', $page) }}" class="mt-4 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800">
                        Edit Banner, Content &amp; SEO
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
