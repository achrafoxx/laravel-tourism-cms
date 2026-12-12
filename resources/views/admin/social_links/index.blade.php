@extends('layouts.admin')

@section('title', 'Social Media Links')
@section('header', 'Dynamic Social Media Links Manager')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Add New Social Link -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-bold text-slate-900 mb-4">+ Add Social Profile</h2>
            <form action="{{ route('admin.social-links.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Platform Name</label>
                    <input type="text" name="platform_name" required placeholder="e.g. TripAdvisor" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Profile URL</label>
                    <input type="url" name="url" required placeholder="https://..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Icon Source</label>
                    <select name="icon_type" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white">
                        <option value="builtin">Built-in Crisp SVG Icon</option>
                        <option value="custom">Custom Uploaded Icon (WebP / SVG)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Built-in Icon</label>
                    <select name="builtin_icon" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white">
                        @foreach(['instagram', 'facebook', 'tiktok', 'tripadvisor', 'youtube', 'pinterest', 'x', 'website'] as $icon)
                            <option value="{{ $icon }}">{{ ucfirst($icon) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Custom Icon Upload (optional)</label>
                    <input type="file" name="custom_icon" accept="image/*,.svg" class="w-full text-xs">
                </div>
                <div class="grid grid-cols-2 gap-3 items-center">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Sort Order</label>
                        <input type="number" name="sort_order" value="0" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <label class="flex items-center gap-2 text-sm font-semibold pt-4">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded text-amber-600"> Active
                    </label>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-bold text-sm cursor-pointer">Add Social Link</button>
            </form>
        </div>

        <!-- Existing Links -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($socialLinks as $link)
                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <form action="{{ route('admin.social-links.update', $link) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                        @csrf @method('PUT')
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Platform</label>
                            <input type="text" name="platform_name" value="{{ $link->platform_name }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        </div>
                        <div class="sm:col-span-4">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">URL</label>
                            <input type="url" name="url" value="{{ $link->url }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        </div>
                        <div class="sm:col-span-2" x-data="{ removedIcon: false }">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Icon</label>
                            @if($link->custom_icon_path)
                                <div x-show="!removedIcon" class="relative inline-flex items-center gap-1.5 mb-1 bg-slate-50 p-1 rounded border border-slate-200">
                                    <img src="{{ webp_url($link->custom_icon_path) }}" alt="Icon" class="w-5 h-5 object-contain">
                                    <button type="button" @click="removedIcon = true" class="text-rose-600 font-bold text-xs hover:text-rose-800" title="Remove custom icon">&times;</button>
                                </div>
                                <div x-show="removedIcon" x-cloak class="text-[10px] text-rose-600 mb-1">
                                    <span>Icon removed</span>
                                    <button type="button" @click="removedIcon = false" class="underline ml-1">Undo</button>
                                </div>
                                <input type="hidden" name="remove_custom_icon" :value="removedIcon ? '1' : '0'">
                            @endif
                            <select name="builtin_icon" class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs bg-white">
                                @foreach(['instagram', 'facebook', 'tiktok', 'tripadvisor', 'youtube', 'pinterest', 'x', 'website'] as $icon)
                                    <option value="{{ $icon }}" @selected($link->builtin_icon === $icon)>{{ ucfirst($icon) }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="icon_type" value="{{ $link->icon_type }}">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Order</label>
                            <input type="number" name="sort_order" value="{{ $link->sort_order }}" class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                        </div>
                        <div class="sm:col-span-2 flex items-center gap-2">
                            <label class="flex items-center gap-1 text-xs font-semibold">
                                <input type="checkbox" name="is_active" value="1" @checked($link->is_active)> On
                            </label>
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-bold cursor-pointer">Save</button>
                        </div>
                    </form>
                    <form action="{{ route('admin.social-links.destroy', $link) }}" method="POST" class="mt-2 text-right">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete link?')" class="text-xs text-rose-600 hover:underline cursor-pointer">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endsection
