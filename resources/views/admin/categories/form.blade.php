@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Category' : 'Create Category')
@section('header', $category->exists ? 'Edit Category' : 'Create Category')

@section('content')
    <form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ lang: '{{ $languages->first()?->code ?? 'en' }}' }">
        @csrf
        @if($category->exists) @method('PUT') @endif

        <div class="bg-white rounded-2xl border border-slate-200 p-6 grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
            <div>
                <label class="block text-xs font-bold mb-1">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div x-data="{ removed: false }">
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-bold">Image (Auto-WebP)</label>
                    @if($category->image_path)
                        <button type="button" @click="removed = !removed" class="text-[11px] font-bold text-rose-600 hover:text-rose-800 underline cursor-pointer" x-text="removed ? 'Undo Remove' : 'Remove Image'"></button>
                    @endif
                </div>
                @if($category->image_path)
                    <div x-show="!removed" class="relative inline-block my-1.5 group">
                        <img src="{{ webp_url($category->image_path, 'thumb') }}" alt="Category" class="h-16 rounded-lg border border-slate-200">
                        <button
                            type="button"
                            @click="removed = true"
                            class="absolute -top-2 -right-2 bg-rose-600 hover:bg-rose-700 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold shadow-md transition-transform hover:scale-110 cursor-pointer"
                            title="Remove Category Image"
                        >
                            &times;
                        </button>
                    </div>
                    <div x-show="removed" x-cloak class="flex items-center gap-2 text-xs text-rose-600 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded-lg my-1">
                        <span>Image will be removed on save</span>
                        <button type="button" @click="removed = false" class="underline font-semibold cursor-pointer text-slate-700">Undo</button>
                    </div>
                    <input type="hidden" name="remove_image" :value="removed ? '1' : '0'">
                @endif
                <input type="file" name="image" accept="image/*" class="text-xs">
            </div>
            <div class="space-y-2 pt-2">
                <label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="show_in_header" value="1" @checked($category->exists ? $category->show_in_header : true)> Show in Header Menu</label>
                <label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="is_active" value="1" @checked($category->exists ? $category->is_active : true)> Active</label>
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
                    $t = $category->translations->firstWhere('locale', $l->code);
                    $seo = $category->seoMetas->firstWhere('locale', $l->code);
                @endphp
                <div x-show="lang === '{{ $l->code }}'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold mb-1">Category Name ({{ strtoupper($l->code) }})</label>
                        <input type="text" name="translations[{{ $l->code }}][name]" value="{{ $t?->name }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Description</label>
                        <textarea name="translations[{{ $l->code }}][description]" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ $t?->description }}</textarea>
                    </div>
                    <x-seo-widget :locale="$l->code" :seoMeta="$seo" :defaultTitle="$t?->name" :defaultDesc="$t?->description" :baseUrl="url('/'.$l->code.'/category/'.($category->slug ?: 'slug'))" />
                </div>
            @endforeach
        </div>

        <button type="submit" class="px-8 py-3 rounded-xl bg-amber-600 text-white font-bold text-sm cursor-pointer">Save Category</button>
    </form>
@endsection
