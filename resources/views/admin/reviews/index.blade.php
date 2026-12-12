@extends('layouts.admin')

@section('title', 'Verified Reviews')
@section('header', 'Verified Reviews Manager')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-bold text-slate-900 mb-4">+ Add Verified Review</h2>
            <form action="{{ route('admin.reviews.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold mb-1">Tour (Optional)</label>
                    <select name="tour_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">General Agency Review</option>
                        @foreach($tours as $t)
                            <option value="{{ $t->id }}">{{ $t->tField('title', $t->slug, 'en') }}</option>
                        @endforeach
                    </select>
                </div>
                <input type="text" name="reviewer_name" required placeholder="Reviewer Name" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="country_name" required placeholder="Country (USA)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <input type="text" name="country_flag" required placeholder="us / ca / fr / gb" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <select name="platform" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="tripadvisor">TripAdvisor</option>
                        <option value="google">Google</option>
                        <option value="trustpilot">Trustpilot</option>
                        <option value="direct">Direct</option>
                    </select>
                    <select name="rating" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="5">5 Stars</option>
                        <option value="4">4 Stars</option>
                        <option value="3">3 Stars</option>
                    </select>
                </div>
                <input type="text" name="title" placeholder="Headline" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <textarea name="comment" required rows="3" placeholder="Review comment..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-bold text-sm cursor-pointer">Add Review</button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-3">
            @foreach($reviews as $rev)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 text-xs font-bold">
                            <span class="text-amber-500">{{ str_repeat('★', $rev->rating) }}</span>
                            <span class="uppercase px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">{{ $rev->platform }}</span>
                            <span class="text-slate-500">{{ $rev->reviewer_name }} ({{ $rev->country_name }})</span>
                        </div>
                        <h3 class="font-bold text-slate-900 mt-1">{{ $rev->title }}</h3>
                        <p class="text-xs text-slate-600 mt-1">{{ $rev->comment }}</p>
                    </div>
                    <form action="{{ route('admin.reviews.destroy', $rev) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete review?')" class="text-xs text-rose-600 hover:underline cursor-pointer">Delete</button>
                    </form>
                </div>
            @endforeach
            <div>{{ $reviews->links() }}</div>
        </div>
    </div>
@endsection
