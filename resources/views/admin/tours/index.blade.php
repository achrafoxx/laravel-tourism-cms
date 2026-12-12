@extends('layouts.admin')

@section('title', 'Tours & Circuits')
@section('header', 'Tours & Circuits Engine')

@section('content')
    <div class="flex justify-end mb-5">
        <a href="{{ route('admin.tours.create') }}" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-bold">+ Create New Tour</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3">Tour</th>
                    <th class="px-5 py-3">Category</th>
                    <th class="px-5 py-3">Duration</th>
                    <th class="px-5 py-3">Base Price</th>
                    <th class="px-5 py-3">Mode</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($tours as $tour)
                    @php $img = $tour->primaryImage(); @endphp
                    <tr>
                        <td class="px-5 py-3 flex items-center gap-3">
                            @if($img)
                                <img src="{{ webp_url($img->image_path, 'thumb') }}" alt="{{ $tour->slug }}" class="w-14 h-10 rounded-lg object-cover shrink-0">
                            @endif
                            <div>
                                <div class="font-bold text-slate-900">{{ $tour->tField('title', $tour->slug, 'en') }}</div>
                                <div class="text-xs text-slate-400">From {{ $tour->departureDestination?->tField('name', '—', 'en') }}</div>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-xs">{{ $tour->category?->tField('name', '—', 'en') }}</td>
                        <td class="px-5 py-3 font-semibold">{{ $tour->duration_days }}D / {{ $tour->duration_nights }}N</td>
                        <td class="px-5 py-3 font-bold">${{ number_format($tour->base_price_usd, 0) }}</td>
                        <td class="px-5 py-3 text-xs uppercase font-bold">{{ $tour->booking_mode }}</td>
                        <td class="px-5 py-3 text-right space-x-3">
                            <a href="{{ route('tours.show', ['locale' => 'en', 'slug' => $tour->slug]) }}" target="_blank" class="text-slate-500 hover:text-slate-900 text-xs">View</a>
                            <a href="{{ route('admin.tours.edit', $tour) }}" class="text-amber-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.tours.destroy', $tour) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete tour?')" class="text-rose-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $tours->links() }}</div>
@endsection
