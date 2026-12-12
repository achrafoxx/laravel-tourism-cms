@extends('layouts.admin')

@section('title', 'UI Translations & Labels')
@section('header', 'Translations / UI Labels Manager (Zero Hardcoded Text)')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.ui-translations.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="text" name="q" value="{{ $search }}" placeholder="Search key or text..." class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <select name="group" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white">
                <option value="">All Groups</option>
                @foreach($groups as $grp)
                    <option value="{{ $grp }}" @selected($selectedGroup === $grp)>{{ ucfirst($grp) }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-bold cursor-pointer">Filter</button>
        </form>

        <div x-data="{ open: false }">
            <button type="button" @click="open = !open" class="px-4 py-2 rounded-xl bg-amber-600 text-white text-sm font-bold cursor-pointer">+ Add Custom UI Label</button>
            <div x-show="open" x-cloak class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                <form action="{{ route('admin.ui-translations.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold mb-1">Group</label>
                        <input type="text" name="group" value="general" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Key (snake_case)</label>
                        <input type="text" name="key" required placeholder="custom_label_key" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    </div>
                    @foreach($languages as $lang)
                        <div>
                            <label class="block text-xs font-bold mb-1">{{ strtoupper($lang->code) }} Value</label>
                            <input type="text" name="values[{{ $lang->code }}]" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        </div>
                    @endforeach
                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-bold cursor-pointer">Create Label</button>
                </form>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.ui-translations.update') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        @csrf
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Group / Key</th>
                        @foreach($languages as $lang)
                            <th class="px-4 py-3">{{ $lang->name }} ({{ strtoupper($lang->code) }})</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($keys as $item)
                        <tr>
                            <td class="px-4 py-3 align-top w-56">
                                <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-[10px] font-bold uppercase text-slate-600 mb-1">{{ $item->group }}</span>
                                <div class="font-mono text-xs text-slate-800">{{ $item->key }}</div>
                                <input type="hidden" name="translations[{{ $item->key }}][_group]" value="{{ $item->group }}">
                            </td>
                            @foreach($languages as $lang)
                                <td class="px-4 py-3">
                                    <input
                                        type="text"
                                        name="translations[{{ $item->key }}][{{ $lang->code }}]"
                                        value="{{ $values[$item->key][$lang->code] ?? '' }}"
                                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm"
                                    >
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 bg-slate-50 border-t border-slate-200 flex justify-end">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm cursor-pointer">
                Save All Translations &amp; Refresh Cache
            </button>
        </div>
    </form>
@endsection
