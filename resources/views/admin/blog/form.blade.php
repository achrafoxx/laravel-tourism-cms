@extends('layouts.admin')

@section('title', $post->exists ? 'Edit Article' : 'Write Article')
@section('header', $post->exists ? 'Edit Blog Article' : 'Write New Blog Article')

@section('content')
    <form action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ lang: '{{ $languages->first()?->code ?? 'en' }}' }">
        @csrf
        @if($post->exists) @method('PUT') @endif

        <div class="bg-white rounded-2xl border border-slate-200 p-6 grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
            <div>
                <label class="block text-xs font-bold mb-1">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Author Name</label>
                <input type="text" name="author_name" value="{{ old('author_name', $post->author_name ?? 'Editorial Team') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div x-data="{ removed: false }">
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-bold text-slate-700">Cover Image (Auto-WebP)</label>
                    @if($post->image_path)
                        <button type="button" @click="removed = !removed" class="text-[11px] font-bold text-rose-600 hover:text-rose-800 underline cursor-pointer" x-text="removed ? 'Undo Remove' : 'Remove Image'"></button>
                    @endif
                </div>
                @if($post->image_path)
                    <div x-show="!removed" class="relative inline-block my-1.5 group">
                        <img src="{{ webp_url($post->image_path, 'thumb') }}" alt="Cover" class="h-16 rounded-lg border border-slate-200">
                        <button
                            type="button"
                            @click="removed = true"
                            class="absolute -top-2 -right-2 bg-rose-600 hover:bg-rose-700 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold shadow-md transition-transform hover:scale-110 cursor-pointer"
                            title="Remove Cover Image"
                        >
                            &times;
                        </button>
                    </div>
                    <div x-show="removed" x-cloak class="flex items-center gap-2 text-xs text-rose-600 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded-lg my-1">
                        <span>Cover image will be removed on save</span>
                        <button type="button" @click="removed = false" class="underline font-semibold cursor-pointer text-slate-700">Undo</button>
                    </div>
                    <input type="hidden" name="remove_image" :value="removed ? '1' : '0'">
                @endif
                <input type="file" name="image" accept="image/*" class="text-xs">
            </div>
            <div class="flex items-center gap-4 pt-3">
                <label class="flex items-center gap-1.5 text-sm font-semibold"><input type="checkbox" name="is_featured" value="1" @checked($post->is_featured)> Featured</label>
                <label class="flex items-center gap-1.5 text-sm font-semibold"><input type="checkbox" name="is_active" value="1" @checked($post->exists ? $post->is_active : true)> Published</label>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="flex gap-2 border-b border-slate-200 mb-5">
                @foreach($languages as $l)
                    <button type="button" @click="lang = '{{ $l->code }}'" :class="lang === '{{ $l->code }}' ? 'border-b-2 border-amber-600 text-amber-700 font-bold' : 'text-slate-500'" class="px-4 py-2 text-xs uppercase cursor-pointer">[{{ $l->code }}] {{ $l->name }}</button>
                @endforeach
            </div>

            @foreach($languages as $l)
                @php
                    $t = $post->translations->firstWhere('locale', $l->code);
                    $seo = $post->seoMetas->firstWhere('locale', $l->code);
                @endphp
                <div x-show="lang === '{{ $l->code }}'" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold mb-1">Article Title ({{ strtoupper($l->code) }})</label>
                            <input type="text" name="translations[{{ $l->code }}][title]" value="{{ $t?->title }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Category Label</label>
                            <input type="text" name="translations[{{ $l->code }}][category_name]" value="{{ $t?->category_name }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Excerpt</label>
                        <textarea name="translations[{{ $l->code }}][excerpt]" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ $t?->excerpt }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Article Body (HTML)</label>
                        <textarea name="translations[{{ $l->code }}][content]" rows="7" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">{{ $t?->content }}</textarea>
                    </div>
                    <x-seo-widget :locale="$l->code" :seoMeta="$seo" :defaultTitle="$t?->title" :defaultDesc="$t?->excerpt" :baseUrl="url('/'.$l->code.'/blog/'.($post->slug ?: 'slug'))" />
                </div>
            @endforeach
        </div>

        <button type="submit" class="px-8 py-3 rounded-xl bg-amber-600 text-white font-bold text-sm cursor-pointer">Save Article</button>
    </form>
@endsection
