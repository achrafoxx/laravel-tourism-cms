@extends('layouts.admin')

@section('title', 'Languages Manager')
@section('header', 'Dynamic Languages Manager')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-bold text-slate-900 mb-4">+ Add Language</h2>
            <form action="{{ route('admin.languages.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">ISO Code (e.g. it, pt, nl)</label>
                    <input type="text" name="code" required maxlength="10" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">English Name</label>
                    <input type="text" name="name" required placeholder="Italian" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Native Name</label>
                    <input type="text" name="native_name" required placeholder="Italiano" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Flag Code</label>
                        <input type="text" name="flag_code" required placeholder="it" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Sort Order</label>
                        <input type="number" name="sort_order" value="5" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded text-amber-600"> Active immediately
                </label>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-bold text-sm cursor-pointer">Add Language</button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-3">
            @foreach($languages as $lang)
                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <form action="{{ route('admin.languages.update', $lang) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                        @csrf @method('PUT')
                        <div class="sm:col-span-2">
                            <span class="block text-[11px] font-bold text-slate-400">Code</span>
                            <span class="font-mono font-bold text-base uppercase">{{ $lang->code }}</span>
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Name</label>
                            <input type="text" name="name" value="{{ $lang->name }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Native Name</label>
                            <input type="text" name="native_name" value="{{ $lang->native_name }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm">
                        </div>
                        <input type="hidden" name="flag_code" value="{{ $lang->flag_code }}">
                        <div class="sm:col-span-1">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Order</label>
                            <input type="number" name="sort_order" value="{{ $lang->sort_order }}" class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                        </div>
                        <div class="sm:col-span-3 flex items-center gap-3">
                            <label class="flex items-center gap-1 text-xs font-semibold">
                                <input type="checkbox" name="is_active" value="1" @checked($lang->is_active)> Active
                            </label>
                            <label class="flex items-center gap-1 text-xs font-semibold">
                                <input type="checkbox" name="is_default" value="1" @checked($lang->is_default)> Default
                            </label>
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-bold cursor-pointer">Save</button>
                        </div>
                    </form>
                    @if(!$lang->is_default && $lang->code !== 'en')
                        <form action="{{ route('admin.languages.destroy', $lang) }}" method="POST" class="mt-2 text-right">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete language?')" class="text-xs text-rose-600 hover:underline cursor-pointer">Delete</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endsection
