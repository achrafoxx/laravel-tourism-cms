@extends('layouts.admin')

@section('title', 'Categories & Header Menu')
@section('header', 'Dynamic Categories & Header Menu Builder')

@section('content')
    <div class="flex justify-end mb-5">
        <a href="{{ route('admin.categories.create') }}" class="px-5 py-2.5 rounded-xl bg-amber-600 text-white text-sm font-bold">+ Add Category</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3">Order</th>
                    <th class="px-5 py-3">Category</th>
                    <th class="px-5 py-3">In Header Menu</th>
                    <th class="px-5 py-3">Tours</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($categories as $cat)
                    <tr>
                        <td class="px-5 py-3 font-mono">{{ $cat->sort_order }}</td>
                        <td class="px-5 py-3 font-bold text-slate-900">{{ $cat->tField('name', $cat->slug, 'en') }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $cat->show_in_header ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $cat->show_in_header ? 'Shown in Menu' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-5 py-3">{{ $cat->tours_count }}</td>
                        <td class="px-5 py-3 text-right space-x-3">
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="text-amber-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete category?')" class="text-rose-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
