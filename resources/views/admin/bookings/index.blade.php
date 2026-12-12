@extends('layouts.admin')

@section('title', 'Bookings & Inquiries')
@section('header', 'Tour Bookings, Inquiries & Tailor-Made Leads')

@section('content')
    <div class="space-y-4">
        @foreach($bookings as $booking)
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-mono text-xs font-bold px-2 py-0.5 rounded bg-slate-100">{{ $booking->reference }}</span>
                            <span class="text-xs font-bold uppercase px-2 py-0.5 rounded bg-amber-100 text-amber-800">{{ str_replace('_', ' ', $booking->type) }}</span>
                            <span class="text-xs text-slate-400">{{ $booking->created_at->format('M d, Y H:i') }}</span>
                        </div>
                        <h3 class="font-bold text-slate-900">{{ $booking->customer_name }} &bull; <span class="font-normal text-slate-600">{{ $booking->customer_email }}</span></h3>
                        <div class="text-xs text-slate-500 mt-1 space-x-3">
                            @if($booking->customer_phone) <span>Tel: {{ $booking->customer_phone }}</span> @endif
                            @if($booking->customer_country) <span>Country: {{ $booking->customer_country }}</span> @endif
                            @if($booking->travel_date) <span>Travel Date: {{ $booking->travel_date->format('Y-m-d') }}</span> @endif
                            <span>Party: {{ $booking->adults }}A / {{ $booking->children }}C</span>
                            @if($booking->total_amount) <span class="font-bold text-slate-800">Est. ${{ number_format($booking->total_amount, 0) }} USD</span> @endif
                        </div>
                        @if($booking->tour)
                            <div class="text-xs font-semibold text-amber-700 mt-1">Tour: {{ $booking->tour->tField('title', $booking->tour->slug, 'en') }}</div>
                        @endif
                        @if($booking->special_requests)
                            <p class="mt-2 text-xs text-slate-700 bg-slate-50 p-3 rounded-xl border border-slate-100">{{ $booking->special_requests }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <form action="{{ route('admin.bookings.update', $booking) }}" method="POST" class="flex items-center gap-2">
                            @csrf @method('PUT')
                            <select name="status" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                                @foreach(['new', 'contacted', 'confirmed', 'cancelled'] as $st)
                                    <option value="{{ $st }}" @selected($booking->status === $st)>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-bold cursor-pointer">Update</button>
                        </form>
                        <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete booking?')" class="text-xs text-rose-600 hover:underline cursor-pointer">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
        <div>{{ $bookings->links() }}</div>
    </div>
@endsection
