@extends('layouts.admin')

@section('title', 'Destinations')
@section('header', 'Destinations & Departure Hubs')

@section('content')
    <div class="flex justify-end mb-5">
        <a href="{{ route('admin.destinations.create') }}" class="px-5 py-2.5 rounded-xl bg-amber-600 text-white text-sm font-bold">+ Add Destination</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3">Destination</th>
                    <th class="px-5 py-3">Programmatic URLs</th>
                    <th class="px-5 py-3">Featured</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($destinations as $dest)
                    <tr>
                        <td class="px-5 py-3 flex items-center gap-3">
                            @if($dest->image_path)
                                <img src="{{ webp_url($dest->image_path, 'thumb') }}" alt="{{ $dest->slug }}" class="w-12 h-9 rounded-lg object-cover">
                            @endif
                            <span class="font-bold text-slate-900">{{ $dest->tField('name', $dest->slug, 'en') }}</span>
                        </td>
                        <td class="px-5 py-3 font-mono text-xs text-slate-500">/en/tours-from-{{ $dest->slug }}</td>
                        <td class="px-5 py-3">{{ $dest->is_featured ? 'Yes' : 'No' }}</td>
                        <td class="px-5 py-3">{{ $dest->is_active ? 'Active' : 'Hidden' }}</td>
                        <td class="px-5 py-3 text-right space-x-3">
                            <a href="{{ route('admin.destinations.edit', $dest) }}" class="text-amber-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.destinations.destroy', $dest) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete destination?')" class="text-rose-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
