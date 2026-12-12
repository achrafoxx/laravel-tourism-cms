@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Agency CMS Overview')

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <span class="text-xs font-bold uppercase text-slate-400">Active Tours</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['tours'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <span class="text-xs font-bold uppercase text-slate-400">Destinations</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['destinations'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <span class="text-xs font-bold uppercase text-amber-600">New Inquiries</span>
            <div class="text-3xl font-extrabold text-amber-600 mt-1">{{ $stats['bookings_new'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <span class="text-xs font-bold uppercase text-slate-400">Total Bookings</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['bookings_total'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <span class="text-xs font-bold uppercase text-slate-400">Reviews</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['reviews'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <span class="text-xs font-bold uppercase text-slate-400">Blog Posts</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['blog_posts'] }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-slate-900">Recent Bookings &amp; Tailor-Made Requests</h2>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-amber-700 hover:underline">View All &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-slate-400 border-b border-slate-200">
                        <tr>
                            <th class="py-2.5">Ref</th>
                            <th class="py-2.5">Customer</th>
                            <th class="py-2.5">Type</th>
                            <th class="py-2.5">Status</th>
                            <th class="py-2.5">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentBookings as $b)
                            <tr>
                                <td class="py-3 font-mono text-xs font-bold">{{ $b->reference }}</td>
                                <td class="py-3">
                                    <div class="font-semibold text-slate-900">{{ $b->customer_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $b->customer_email }}</div>
                                </td>
                                <td class="py-3 text-xs uppercase font-semibold text-slate-600">{{ str_replace('_', ' ', $b->type) }}</td>
                                <td class="py-3">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">{{ ucfirst($b->status) }}</span>
                                </td>
                                <td class="py-3 text-xs text-slate-500">{{ $b->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-slate-400">No bookings yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
            <div>
                <h2 class="font-bold text-slate-900 mb-3">Active Modules Status</h2>
                <ul class="space-y-2 text-sm">
                    @foreach([
                        ['module_trip_finder', 'Trip Finder Quiz'],
                        ['module_destinations', 'Programmatic Destinations'],
                        ['module_blog', 'Travel Blog'],
                        ['module_tailor_made', 'Tailor-Made Page'],
                        ['module_reviews', 'Verified Reviews'],
                    ] as [$key, $label])
                        <li class="flex items-center justify-between py-1.5 border-b border-slate-100">
                            <span>{{ $label }}</span>
                            @if(($settings[$key] ?? '1') === '1')
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Enabled</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-500">Disabled</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('admin.settings.edit') }}" class="mt-4 inline-block text-xs font-bold text-amber-700 hover:underline">Manage Toggles &amp; Branding &rarr;</a>
            </div>

            <div class="pt-4 border-t border-slate-200">
                <h3 class="font-bold text-slate-900 mb-2 text-sm">Active Languages</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($activeLanguages as $lang)
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-xs font-bold text-slate-800">{{ strtoupper($lang->code) }} &bull; {{ $lang->native_name }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
