@extends('layouts.admin')

@section('title', 'Currencies')
@section('header', 'Dynamic Currencies & Exchange Rates')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-bold text-slate-900 mb-4">+ Add Currency (Base USD = 1.0)</h2>
            <form action="{{ route('admin.currencies.store') }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Code (e.g. MAD)</label>
                        <input type="text" name="code" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Symbol</label>
                        <input type="text" name="symbol" required placeholder="DH" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Currency Name</label>
                    <input type="text" name="name" required placeholder="Moroccan Dirham" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Exchange Rate vs 1 USD</label>
                    <input type="number" step="0.000001" name="exchange_rate" required placeholder="10.00" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-bold text-sm cursor-pointer">Add Currency</button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-3">
            @foreach($currencies as $curr)
                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <form action="{{ route('admin.currencies.update', $curr) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                        @csrf @method('PUT')
                        <div class="sm:col-span-2 font-mono font-bold text-base">{{ $curr->code }}</div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Symbol</label>
                            <input type="text" name="symbol" value="{{ $curr->symbol }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Name</label>
                            <input type="text" name="name" value="{{ $curr->name }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Rate (vs USD)</label>
                            <input type="number" step="0.000001" name="exchange_rate" value="{{ $curr->exchange_rate }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm">
                        </div>
                        <div class="sm:col-span-3 flex items-center gap-2">
                            <label class="flex items-center gap-1 text-xs font-semibold"><input type="checkbox" name="is_active" value="1" @checked($curr->is_active)> On</label>
                            <label class="flex items-center gap-1 text-xs font-semibold"><input type="checkbox" name="is_default" value="1" @checked($curr->is_default)> Def</label>
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-bold cursor-pointer">Save</button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endsection
