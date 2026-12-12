@extends('layouts.admin')

@section('title', 'Hero Slider Manager')
@section('header', 'Home Hero Slider Manager (Auto-WebP)')

@section('content')
    <!-- Add New Hero Slide -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8" x-data="{ lang: '{{ $languages->first()?->code ?? 'en' }}' }">
        <h2 class="font-bold text-slate-900 mb-4">+ Add New Hero Slide</h2>
        <form action="{{ route('admin.hero-slides.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-xs font-bold mb-1">Background Image (auto-WebP 1600px)</label>
                    <input type="file" name="image" required accept="image/*" class="w-full text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $slides->count() + 1 }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <label class="flex items-center gap-2 text-sm font-semibold pb-2">
                    <input type="checkbox" name="is_active" value="1" checked> Active
                </label>
            </div>

            <div class="flex gap-2 border-b border-slate-200 pt-2">
                @foreach($languages as $l)
                    <button type="button" @click="lang = '{{ $l->code }}'" :class="lang === '{{ $l->code }}' ? 'border-b-2 border-amber-600 text-amber-700 font-bold' : 'text-slate-500'" class="px-3 py-2 text-xs uppercase cursor-pointer">
                        [{{ $l->code }}] {{ $l->name }}
                    </button>
                @endforeach
            </div>

            @foreach($languages as $l)
                <div x-show="lang === '{{ $l->code }}'" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <input type="text" name="translations[{{ $l->code }}][title]" placeholder="Slide Title ({{ strtoupper($l->code) }})" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <input type="text" name="translations[{{ $l->code }}][subtitle]" placeholder="Slide Subtitle ({{ strtoupper($l->code) }})" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <input type="text" name="translations[{{ $l->code }}][cta_text]" placeholder="CTA Button Text" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <input type="text" name="translations[{{ $l->code }}][cta_url]" placeholder="CTA URL (e.g. /{{ $l->code }}/tours)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            @endforeach

            <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 text-white font-bold text-sm cursor-pointer">Add Slide</button>
        </form>
    </div>

    <!-- Existing Slides -->
    <div class="space-y-5">
        @foreach($slides as $slide)
            <div class="bg-white rounded-2xl border border-slate-200 p-6" x-data="{ lang: '{{ $languages->first()?->code ?? 'en' }}', removed: false }">
                <form action="{{ route('admin.hero-slides.update', $slide) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf @method('PUT')
                    <div class="flex flex-wrap items-center gap-5">
                        @if($slide->image_path)
                            <div class="relative group" x-show="!removed">
                                <img src="{{ webp_url($slide->image_path, 'thumb') }}" alt="Slide" class="w-40 h-24 object-cover rounded-xl border border-slate-200">
                                <button
                                    type="button"
                                    @click="removed = true"
                                    class="absolute -top-2 -right-2 bg-rose-600 hover:bg-rose-700 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shadow-md transition-transform hover:scale-110 cursor-pointer"
                                    title="Remove Slide Image"
                                >
                                    &times;
                                </button>
                                <button
                                    type="button"
                                    @click="removed = true"
                                    class="mt-1 block text-[11px] font-bold text-rose-600 hover:text-rose-800 underline cursor-pointer"
                                >
                                    Remove Image
                                </button>
                            </div>
                            <div x-show="removed" x-cloak class="flex items-center gap-2 text-xs text-rose-600 bg-rose-50 border border-rose-200 px-3 py-2 rounded-xl">
                                <span>Image marked for removal on save</span>
                                <button type="button" @click="removed = false" class="underline font-semibold text-slate-800 cursor-pointer">Undo</button>
                            </div>
                            <input type="hidden" name="remove_image" :value="removed ? '1' : '0'">
                        @else
                            <div class="w-40 h-24 rounded-xl border-2 border-dashed border-slate-200 flex items-center justify-center text-xs text-slate-400 font-medium">
                                No image
                            </div>
                        @endif

                        <div class="space-y-2 flex-1">
                            <label class="block text-xs font-bold text-slate-600">{{ $slide->image_path ? 'Replace Image (auto-WebP)' : 'Upload Slide Image (auto-WebP)' }}</label>
                            <input type="file" name="image" accept="image/*" class="text-xs">
                        </div>
                        <div class="w-24">
                            <label class="block text-xs font-bold text-slate-600 mb-1">Order</label>
                            <input type="number" name="sort_order" value="{{ $slide->sort_order }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        </div>
                        <label class="flex items-center gap-2 text-sm font-semibold">
                            <input type="checkbox" name="is_active" value="1" @checked($slide->is_active)> Active
                        </label>
                    </div>

                    <div class="flex gap-2 border-b border-slate-200">
                        @foreach($languages as $l)
                            <button type="button" @click="lang = '{{ $l->code }}'" :class="lang === '{{ $l->code }}' ? 'border-b-2 border-amber-600 text-amber-700 font-bold' : 'text-slate-500'" class="px-3 py-1.5 text-xs uppercase cursor-pointer">
                                [{{ $l->code }}]
                            </button>
                        @endforeach
                    </div>

                    @foreach($languages as $l)
                        @php $t = $slide->translations->firstWhere('locale', $l->code); @endphp
                        <div x-show="lang === '{{ $l->code }}'" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <input type="text" name="translations[{{ $l->code }}][title]" value="{{ $t?->title }}" placeholder="Title" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            <input type="text" name="translations[{{ $l->code }}][subtitle]" value="{{ $t?->subtitle }}" placeholder="Subtitle" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            <input type="text" name="translations[{{ $l->code }}][cta_text]" value="{{ $t?->cta_text }}" placeholder="CTA Text" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            <input type="text" name="translations[{{ $l->code }}][cta_url]" value="{{ $t?->cta_url }}" placeholder="CTA URL" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                    @endforeach

                    <div class="flex items-center justify-between pt-2">
                        <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold cursor-pointer">Update Slide</button>
                </form>
                        <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete slide?')" class="text-xs text-rose-600 hover:underline cursor-pointer">Delete Slide</button>
                        </form>
                    </div>
            </div>
        @endforeach
    </div>
@endsection
