<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogPostController as AdminBlogPostController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CurrencyController as AdminCurrencyController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\HomepageSectionController as AdminHomepageSectionController;
use App\Http\Controllers\Admin\LanguageController as AdminLanguageController;
use App\Http\Controllers\Admin\MenuItemController as AdminMenuItemController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SocialLinkController as AdminSocialLinkController;
use App\Http\Controllers\Admin\TourController as AdminTourController;
use App\Http\Controllers\Admin\UiTranslationController as AdminUiTranslationController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\BookingController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\DestinationController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\SitemapController;
use App\Http\Controllers\Frontend\TourController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): RedirectResponse {
    $languages = site_cache()->languages();
    $defaultLocale = $languages->firstWhere('is_default', true)?->code ?? ($languages->first()?->code ?? 'en');

    return redirect()->route('home', ['locale' => $defaultLocale], 302);
});

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('throttle:5,1');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['admin'])->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/clear-cache', [DashboardController::class, 'clearCache'])->name('clear-cache');

        Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

        Route::resource('/social-links', AdminSocialLinkController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('/languages', AdminLanguageController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::get('/ui-translations', [AdminUiTranslationController::class, 'index'])->name('ui-translations.index');
        Route::post('/ui-translations', [AdminUiTranslationController::class, 'update'])->name('ui-translations.update');
        Route::post('/ui-translations/add', [AdminUiTranslationController::class, 'store'])->name('ui-translations.store');

        Route::resource('/currencies', AdminCurrencyController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('/hero-slides', AdminHeroSlideController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::get('/pages', [AdminPageController::class, 'index'])->name('pages.index');
        Route::get('/pages/{page}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');

        Route::resource('/homepage-sections', AdminHomepageSectionController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('/menu-items', AdminMenuItemController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
        Route::resource('/destinations', AdminDestinationController::class)->except(['show']);
        Route::resource('/categories', AdminCategoryController::class)->except(['show']);

        Route::delete('/tours/images/{tourImage}', [AdminTourController::class, 'destroyImage'])->name('tours.images.destroy');
        Route::resource('/tours', AdminTourController::class)->except(['show']);

        Route::resource('/reviews', AdminReviewController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('/blog', AdminBlogPostController::class)->parameters(['blog' => 'blogPost'])->except(['show']);
        Route::resource('/bookings', AdminBookingController::class)->only(['index', 'update', 'destroy']);
    });
});

// Localized Public Routes
Route::prefix('{locale}')
    ->where(['locale' => '[a-zA-Z]{2,5}'])
    ->middleware(['set.locale'])
    ->group(function (): void {
        Route::get('/', HomeController::class)->name('home');

        Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
        Route::get('/tours/{slug}', [TourController::class, 'show'])->name('tours.show');
        Route::get('/tours/{slug}/pdf', [TourController::class, 'downloadPdf'])->name('tours.pdf');

        Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
        Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
        Route::get('/tours-from-{slug}', [DestinationController::class, 'toursFrom'])->name('destinations.tours_from');

        Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('categories.show');

        Route::get('/about-us', [PageController::class, 'about'])->name('pages.about');
        Route::get('/tailor-made', [PageController::class, 'tailorMade'])->name('pages.tailor_made');
        Route::get('/contact-us', [PageController::class, 'contact'])->name('pages.contact');
        Route::get('/terms-of-use', [PageController::class, 'terms'])->name('pages.terms');
        Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('pages.privacy');

        Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
        Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

        Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store')->middleware('throttle:10,1');
    });
