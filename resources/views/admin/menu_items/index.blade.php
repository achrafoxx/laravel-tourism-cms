@extends('layouts.admin')

@section('header', 'Header Menu Builder')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Add New Header Link -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-1">Add Menu Item</h2>
            <p class="text-xs text-slate-500 mb-5">Link to built-in pages, tour categories, destinations, or any custom URL across active languages.</p>

            <form method="POST" action="{{ route('admin.menu-items.store') }}" x-data="{ linkType: 'route' }" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Destination Type</label>
                    <select name="link_type" x-model="linkType" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="route">Built-in Page</option>
                        <option value="category">Tour Category</option>
                        <option value="destination">Destination Landing Page</option>
                        <option value="custom">Custom URL</option>
                    </select>
                </div>

                <div x-show="linkType === 'route'">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Select Page</label>
                    <select name="route_name" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        @foreach($builtInPages as $routeKey => $pageLabel)
                            <option value="{{ $routeKey }}">{{ $pageLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="linkType === 'category'" x-cloak>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Select Category</label>
                    <select name="target_slug" :disabled="linkType !== 'category'" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}">{{ $cat->tField('name') }}</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="linkType === 'destination'" x-cloak>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Select Destination</label>
                    <select name="target_slug" :disabled="linkType !== 'destination'" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        @foreach($destinations as $dest)
                            <option value="{{ $dest->slug }}">Tours from {{ $dest->tField('name') }}</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="linkType === 'custom'" x-cloak>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Custom URL</label>
                    <input type="text" name="custom_url" placeholder="/{locale}/special-offers or https://..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div class="space-y-3 pt-2 border-t border-slate-100">
                    <div class="text-xs font-bold text-slate-700 uppercase tracking-wider">Labels per Language</div>
                    @foreach($languages as $lang)
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">[{{ strtoupper($lang->code) }}] {{ $lang->name }}</label>
                            <input type="text" name="labels[{{ $lang->code }}]" required="{{ $lang->code === 'en' ? 'required' : '' }}" placeholder="e.g. Desert Tours" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ $menuItems->count() + 1 }}" min="0" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div class="flex flex-col justify-end gap-1.5 text-xs">
                        <label class="flex items-center gap-2 font-medium text-slate-700">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded text-amber-600">
                            <span>Visible</span>
                        </label>
                        <label class="flex items-center gap-2 font-medium text-slate-700">
                            <input type="checkbox" name="open_in_new_tab" value="1" class="rounded text-amber-600">
                            <span>New Tab</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm cursor-pointer transition-colors">
                    + Add to Header Menu
                </button>
            </form>
        </div>

        <!-- Existing Header Menu Items -->
        <div class="lg:col-span-7 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <h2 class="text-base font-bold text-slate-900">Active Header Navigation Items</h2>
                <p class="text-xs text-slate-500 mt-0.5">Edit link labels, targets, sort order, visibility, or remove links to keep your header single-line and uncluttered.</p>
            </div>

            @forelse($menuItems as $item)
                <div x-data="{ linkType: '{{ $item->link_type }}' }" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
                    <form method="POST" action="{{ route('admin.menu-items.update', $item) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $item->is_active ? 'Visible' : 'Hidden' }}
                                </span>
                                <span class="text-sm font-bold text-slate-900">{{ $item->tField('label') }}</span>
                                <span class="text-xs text-slate-400">({{ $item->resolveUrl('en') }})</span>
                            </div>
                            <span class="text-xs font-semibold text-slate-400">Order #{{ $item->sort_order }}</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Type</label>
                                <select name="link_type" x-model="linkType" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                                    <option value="route">Built-in Page</option>
                                    <option value="category">Tour Category</option>
                                    <option value="destination">Destination</option>
                                    <option value="custom">Custom URL</option>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <div x-show="linkType === 'route'">
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Page</label>
                                    <select name="route_name" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                                        @foreach($builtInPages as $routeKey => $pageLabel)
                                            <option value="{{ $routeKey }}" @selected($item->route_name === $routeKey)>{{ $pageLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div x-show="linkType === 'category'" x-cloak>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Category</label>
                                    <select name="target_slug" :disabled="linkType !== 'category'" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->slug }}" @selected($item->target_slug === $cat->slug)>{{ $cat->tField('name') }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div x-show="linkType === 'destination'" x-cloak>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Destination</label>
                                    <select name="target_slug" :disabled="linkType !== 'destination'" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                                        @foreach($destinations as $dest)
                                            <option value="{{ $dest->slug }}" @selected($item->target_slug === $dest->slug)>Tours from {{ $dest->tField('name') }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div x-show="linkType === 'custom'" x-cloak>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Custom URL</label>
                                    <input type="text" name="custom_url" value="{{ $item->custom_url }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($languages as $lang)
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Label [{{ strtoupper($lang->code) }}]</label>
                                    <input type="text" name="labels[{{ $lang->code }}]" value="{{ $item->translate($lang->code)?->label }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                                </div>
                            @endforeach
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                            <div class="flex flex-wrap items-center gap-4 text-xs">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-bold text-slate-600">Sort:</span>
                                    <input type="number" name="sort_order" value="{{ $item->sort_order }}" min="0" class="w-16 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                </div>
                                <label class="flex items-center gap-1.5 font-medium text-slate-700">
                                    <input type="checkbox" name="is_active" value="1" @checked($item->is_active) class="rounded text-amber-600">
                                    <span>Visible</span>
                                </label>
                                <label class="flex items-center gap-1.5 font-medium text-slate-700">
                                    <input type="checkbox" name="open_in_new_tab" value="1" @checked($item->open_in_new_tab) class="rounded text-amber-600">
                                    <span>New Tab</span>
                                </label>
                            </div>
                            <button type="submit" class="px-4 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs cursor-pointer transition-colors">
                                Save Changes
                            </button>
                        </div>
                    </form>

                    <div class="flex justify-end">
                        <form method="POST" action="{{ route('admin.menu-items.destroy', $item) }}" onsubmit="return confirm('Delete this menu item?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Delete Link</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                    No header menu items found. Add your first link on the left.
                </div>
            @endforelse
        </div>
    </div>
@endsection
