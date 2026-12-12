<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.reviews.index', [
            'reviews' => Review::query()->with('tour.translations')->latest()->paginate(20),
            'tours' => Tour::query()->with('translations')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tour_id' => ['nullable', 'exists:tours,id'],
            'reviewer_name' => ['required', 'string', 'max:120'],
            'country_name' => ['required', 'string', 'max:80'],
            'country_flag' => ['required', 'string', 'max:10'],
            'platform' => ['required', 'in:tripadvisor,google,trustpilot,direct'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:180'],
            'comment' => ['required', 'string', 'max:2000'],
            'travel_date' => ['nullable', 'date'],
        ]);

        Review::query()->create(array_merge($validated, [
            'is_verified' => $request->boolean('is_verified', true),
            'is_featured' => $request->boolean('is_featured', true),
            'is_active' => $request->boolean('is_active', true),
        ]));

        return back()->with('success', 'Verified review added.');
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $review->update([
            'is_verified' => $request->boolean('is_verified'),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Review status updated.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Review deleted.');
    }
}
