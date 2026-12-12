@extends('layouts.admin')

@section('title', 'Homepage Section Builder')
@section('header', 'Dynamic Homepage Section Builder')

@section('content')
    <!-- Add Custom Section -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8" x-data="{ open: false, lang: '{{ $languages->first()?->code ?? 'en' }}' }">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-slate-900">Homepage Sections ({{ $sections->count() }})</h2>
                <p class="text-xs text-slate-500">Reorder, toggle visibility, edit copy, or add unlimited custom sections.</p>
            </div>
            <button type="button" @click="open = !open" class="px-4 py-2 rounded-xl bg-amber-600 text-white text-sm font-bold cursor-pointer">
                + Add New Custom Section
            </button>
        </div>

        <form x-show="open" x-cloak action="{{ route('admin.homepage-sections.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 pt-6 border-t border-slate-200 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Background Style</label>
                    <select name="background_style" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="white">White</option>
                        <option value="sand">Warm Sand</option>
                        <option value="dark">Dark Slate</option>
                        <option value="primary">Brand Primary</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Section Image (auto-WebP)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs pt-1">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $sections->count() + 1 }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="flex gap-2 border-b border-slate-200">
                @foreach($languages as $l)
                    <button type="button" @click="lang = '{{ $l->code }}'" :class="lang === '{{ $l->code }}' ? 'border-b-2 border-amber-600 text-amber-700 font-bold' : 'text-slate-500'" class="px-3 py-1.5 text-xs uppercase cursor-pointer">
                        [{{ $l->code }}]
                    </button>
                @endforeach
            </div>

            @foreach($languages as $l)
                <div x-show="lang === '{{ $l->code }}'" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <input type="text" name="translations[{{ $l->code }}][title]" placeholder="Section Title ({{ strtoupper($l->code) }})" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <input type="text" name="translations[{{ $l->code }}][subtitle]" placeholder="Subtitle" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <textarea name="translations[{{ $l->code }}][content]" rows="3" placeholder="Rich HTML Content..." class="md:col-span-2 rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                    <input type="text" name="translations[{{ $l->code }}][cta_text]" placeholder="CTA Button Text" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <input type="text" name="translations[{{ $l->code }}][cta_url]" placeholder="CTA URL" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            @endforeach

            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-sm cursor-pointer">Create Custom Section</button>
        </form>
    </div>

    <div class="space-y-4">
        @foreach($sections as $section)
            <div class="bg-white rounded-2xl border border-slate-200 p-5" x-data="{ expanded: false, lang: '{{ $languages->first()?->code ?? 'en' }}' }">
                <form action="{{ route('admin.homepage-sections.update', $section) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 font-mono text-xs font-bold">{{ $section->sort_order }}</span>
                            <div>
                                <div class="font-bold text-slate-900">{{ $section->tField('title', $section->section_key, 'en') }}</div>
                                <span class="text-[11px] uppercase font-semibold text-slate-400">{{ $section->type }} &bull; {{ $section->section_key }}</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <input type="number" name="sort_order" value="{{ $section->sort_order }}" class="w-20 rounded-lg border border-slate-300 px-2.5 py-1 text-sm" title="Sort Order">
                            <select name="background_style" class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs bg-white">
                                @foreach(['white', 'sand', 'dark', 'primary'] as $bg)
                                    <option value="{{ $bg }}" @selected($section->background_style === $bg)>{{ ucfirst($bg) }}</option>
                                @endforeach
                            </select>
                            <label class="flex items-center gap-1.5 text-xs font-semibold">
                                <input type="checkbox" name="is_active" value="1" @checked($section->is_active)> Visible
                            </label>
                            <button type="button" @click="expanded = !expanded" class="px-3 py-1.5 rounded-lg bg-slate-100 text-xs font-bold cursor-pointer">Edit Content</button>
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-bold cursor-pointer">Save</button>
                        </div>
                    </div>

                    <div x-show="expanded" x-cloak class="mt-4 pt-4 border-t border-slate-200 space-y-4">
                        <div class="flex gap-2 border-b border-slate-200">
                            @foreach($languages as $l)
                                <button type="button" @click="lang = '{{ $l->code }}'" :class="lang === '{{ $l->code }}' ? 'border-b-2 border-amber-600 text-amber-700 font-bold' : 'text-slate-500'" class="px-3 py-1.5 text-xs uppercase cursor-pointer">
                                    [{{ $l->code }}]
                                </button>
                            @endforeach
                        </div>
                        @foreach($languages as $l)
                            @php $t = $section->translations->firstWhere('locale', $l->code); @endphp
                            <div x-show="lang === '{{ $l->code }}'" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <input type="text" name="translations[{{ $l->code }}][title]" value="{{ $t?->title }}" placeholder="Title" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                <input type="text" name="translations[{{ $l->code }}][subtitle]" value="{{ $t?->subtitle }}" placeholder="Subtitle" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                <textarea name="translations[{{ $l->code }}][content]" rows="3" placeholder="Content" class="md:col-span-2 rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ $t?->content }}</textarea>
                                <input type="text" name="translations[{{ $l->code }}][cta_text]" value="{{ $t?->cta_text }}" placeholder="CTA Text" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                <input type="text" name="translations[{{ $l->code }}][cta_url]" value="{{ $t?->cta_url }}" placeholder="CTA URL" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        @endforeach
                        <div x-data="{ removed: false }" class="pt-2 border-t border-slate-100">
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-xs font-bold text-slate-700">Section Image (auto-WebP)</label>
                                @if($section->image_path)
                                    <button type="button" @click="removed = !removed" class="text-[11px] font-bold text-rose-600 hover:text-rose-800 underline cursor-pointer" x-text="removed ? 'Undo Remove' : 'Remove Image'"></button>
                                @endif
                            </div>
                            @if($section->image_path)
                                <div x-show="!removed" class="relative inline-block my-1.5 group">
                                    <img src="{{ webp_url($section->image_path, 'thumb') }}" alt="Section" class="h-20 rounded-lg border border-slate-200">
                                    <button
                                        type="button"
                                        @click="removed = true"
                                        class="absolute -top-2 -right-2 bg-rose-600 hover:bg-rose-700 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-bold shadow-md transition-transform hover:scale-110 cursor-pointer"
                                        title="Remove Section Image"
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
                    </div>
                </form>
                @if($section->type === 'custom')
                    <form action="{{ route('admin.homepage-sections.destroy', $section) }}" method="POST" class="mt-2 text-right">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete custom section?')" class="text-xs text-rose-600 hover:underline cursor-pointer">Delete Custom Section</button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
@endsection
