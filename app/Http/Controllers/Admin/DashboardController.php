<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Booking;
use App\Models\Destination;
use App\Models\Review;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'tours' => Tour::query()->count(),
                'destinations' => Destination::query()->count(),
                'bookings_new' => Booking::query()->where('status', 'new')->count(),
                'bookings_total' => Booking::query()->count(),
                'reviews' => Review::query()->count(),
                'blog_posts' => BlogPost::query()->count(),
            ],
            'recentBookings' => Booking::query()->with('tour.translations')->latest()->take(8)->get(),
            'settings' => site_cache()->settings(),
            'activeLanguages' => site_cache()->languages(),
        ]);
    }

    public function clearCache(): RedirectResponse
    {
        site_cache()->clearAll();

        return back()->with('success', 'All CMS caches cleared and refreshed successfully.');
    }
}
