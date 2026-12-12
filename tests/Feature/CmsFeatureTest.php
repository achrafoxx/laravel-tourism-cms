<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
        site_cache()->clearAll();
    }

    public function test_localized_homepages_seo_sitemap_and_robots_render_cleanly(): void
    {
        $enHome = $this->get('/en');
        $enHome->assertOk()
            ->assertSee('--theme-primary', false)
            ->assertSee('fetchpriority="high"', false)
            ->assertSee('hreflang="fr"', false)
            ->assertSee('trip-finder', false);

        $frHome = $this->get('/fr');
        $frHome->assertOk()
            ->assertSee('lang="fr"', false);

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('/en/tours/', false)
            ->assertSee('/en/tours-from-marrakech', false);

        $robots = $this->get('/robots.txt');
        $robots->assertOk()
            ->assertSee('Sitemap:', false);
    }

    public function test_all_public_tours_destinations_categories_pages_and_blog_routes_work(): void
    {
        $tour = Tour::query()->where('is_active', true)->firstOrFail();
        $destination = Destination::query()->where('is_active', true)->firstOrFail();
        $category = Category::query()->where('is_active', true)->firstOrFail();
        $post = BlogPost::query()->where('is_active', true)->firstOrFail();

        $this->get('/en/tours')->assertOk();
        $this->get('/en/tours?duration=4-7&style=desert')->assertOk();

        $this->get('/en/tours/'.$tour->slug)
            ->assertOk()
            ->assertSee('application/ld+json', false)
            ->assertSee('FAQPage', false)
            ->assertSee('TouristTrip', false)
            ->assertSee('initLazyTourRouteMap', false);

        $pdfResponse = $this->get('/en/tours/'.$tour->slug.'/pdf');
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        $this->get('/en/destinations')->assertOk();
        $this->get('/en/destinations/'.$destination->slug)->assertOk();
        $this->get('/en/tours-from-marrakech')->assertOk();
        $this->get('/en/category/'.$category->slug)->assertOk();

        $this->get('/en/about-us')->assertOk();
        $this->get('/en/tailor-made')->assertOk();
        $this->get('/en/contact-us')->assertOk();

        $this->get('/en/blog')->assertOk();
        $this->get('/en/blog/'.$post->slug)->assertOk();
    }

    public function test_booking_and_inquiry_submission_stores_booking(): void
    {
        $tour = Tour::query()->where('is_active', true)->firstOrFail();

        $response = $this->from('/en/tours/'.$tour->slug)->post('/en/bookings', [
            'type' => 'tour_booking',
            'tour_id' => $tour->id,
            'customer_name' => 'Sarah Jenkins',
            'customer_email' => 'sarah.jenkins@example.com',
            'customer_phone' => '+1 415 555 0199',
            'customer_country' => 'United States',
            'travel_date' => '2026-10-15',
            'adults' => 2,
            'children' => 1,
            'currency_code' => 'USD',
            'payment_method' => 'inquiry',
            'special_requests' => 'Vegetarian meals please.',
        ]);

        $response->assertRedirect('/en/tours/'.$tour->slug);
        $response->assertSessionHas('booking_success');

        $booking = Booking::query()->where('customer_email', 'sarah.jenkins@example.com')->first();
        $this->assertNotNull($booking);
        $this->assertSame('tour_booking', $booking->type);
        $this->assertGreaterThan(0, (float) $booking->total_amount);
    }

    public function test_global_feature_toggles_control_module_visibility_and_routes(): void
    {
        Setting::query()->where('key', 'module_destinations')->update(['value' => '0']);
        Setting::query()->where('key', 'module_blog')->update(['value' => '0']);
        Setting::query()->where('key', 'module_tailor_made')->update(['value' => '0']);
        Setting::query()->where('key', 'module_trip_finder')->update(['value' => '0']);
        site_cache()->clearAll();

        $this->get('/en/destinations')->assertNotFound();
        $this->get('/en/tours-from-marrakech')->assertNotFound();
        $this->get('/en/blog')->assertNotFound();
        $this->get('/en/tailor-made')->assertNotFound();

        $home = $this->get('/en');
        $home->assertOk()->assertDontSee('id="trip-finder"', false);
    }

    public function test_admin_authentication_and_all_admin_views_load_with_zero_errors(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $login = $this->post('/admin/login', [
            'login' => 'admin',
            'password' => 'admin',
        ]);
        $login->assertRedirect('/admin');

        $tour = Tour::query()->firstOrFail();
        $destination = Destination::query()->firstOrFail();
        $category = Category::query()->firstOrFail();
        $post = BlogPost::query()->firstOrFail();
        $page = Page::query()->firstOrFail();

        $adminGetRoutes = [
            '/admin',
            '/admin/settings',
            '/admin/social-links',
            '/admin/languages',
            '/admin/ui-translations',
            '/admin/currencies',
            '/admin/hero-slides',
            '/admin/homepage-sections',
            '/admin/menu-items',
            '/admin/profile',
            '/admin/pages',
            '/admin/pages/'.$page->id.'/edit',
            '/admin/homepage-sections',
            '/admin/destinations',
            '/admin/destinations/create',
            '/admin/destinations/'.$destination->id.'/edit',
            '/admin/categories',
            '/admin/categories/create',
            '/admin/categories/'.$category->id.'/edit',
            '/admin/tours',
            '/admin/tours/create',
            '/admin/tours/'.$tour->id.'/edit',
            '/admin/reviews',
            '/admin/blog',
            '/admin/blog/create',
            '/admin/blog/'.$post->id.'/edit',
            '/admin/bookings',
        ];

        foreach ($adminGetRoutes as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_admin_can_create_tour_with_automatic_webp_variants_itinerary_faqs_and_route(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();
        $category = Category::query()->firstOrFail();
        $destination = Destination::query()->firstOrFail();

        $fakePhoto = UploadedFile::fake()->image('sahara-test.jpg', 1400, 900);

        $response = $this->actingAs($admin)->post('/admin/tours', [
            'slug' => 'atlas-to-erg-chebbi-expedition',
            'category_id' => $category->id,
            'departure_destination_id' => $destination->id,
            'duration_days' => 5,
            'duration_nights' => 4,
            'travel_styles' => ['desert', 'mix'],
            'group_types' => ['couple', 'friends'],
            'max_group_size' => 10,
            'base_price_usd' => 790,
            'booking_mode' => 'both',
            'is_featured' => 1,
            'is_popular' => 1,
            'is_active' => 1,
            'sort_order' => 10,
            'visited_destinations' => [$destination->id],
            'gallery' => [$fakePhoto],
            'translations' => [
                'en' => [
                    'title' => 'Atlas to Erg Chebbi 5-Day Expedition',
                    'subtitle' => 'Private 4x4 journey across the High Atlas',
                    'overview' => 'An unforgettable expedition from Marrakech into the deep desert.',
                    'highlights_text' => "Private 4x4 transport\nLuxury desert camp",
                    'included_text' => "4x4 vehicle\nLocal Berber guide",
                    'excluded_text' => 'International flights',
                    'best_time_to_visit' => 'March - May',
                    'expected_temperature' => '24°C / 75°F',
                    'quick_packing_tip' => 'Bring sunglasses and layers.',
                ],
                'fr' => [
                    'title' => 'Expédition Atlas et Erg Chebbi 5 Jours',
                    'subtitle' => 'Voyage privé en 4x4',
                    'overview' => 'Une expédition inoubliable.',
                ],
            ],
            'itineraries' => [
                [
                    'day_number' => 1,
                    'translations' => [
                        'en' => [
                            'title' => 'Marrakech to Dades Gorge',
                            'description' => 'Cross the Tizi n\'Tichka pass.',
                            'meals' => 'Dinner',
                            'accommodation' => 'Riad Dades',
                        ],
                    ],
                ],
            ],
            'faqs' => [
                [
                    'translations' => [
                        'en' => [
                            'question' => 'Is 4x4 AC included?',
                            'answer' => 'Yes, every vehicle has climate control.',
                        ],
                    ],
                ],
            ],
            'route_points' => [
                ['stop_name' => 'Marrakech', 'latitude' => 31.6295, 'longitude' => -7.9811, 'description' => 'Start'],
                ['stop_name' => 'Merzouga', 'latitude' => 31.0802, 'longitude' => -4.0134, 'description' => 'Desert Camp'],
            ],
            'pricing_tiers' => [
                ['label' => '2 Guests', 'min_people' => 2, 'max_people' => 2, 'price_per_person_usd' => 790],
                ['label' => '4+ Guests', 'min_people' => 4, 'max_people' => 10, 'price_per_person_usd' => 640],
            ],
            'seo' => [
                'en' => [
                    'meta_title' => 'Atlas to Erg Chebbi 5-Day Expedition',
                    'meta_description' => 'Explore the Atlas and Sahara in 5 days.',
                    'focus_keyphrase' => 'Atlas to Erg Chebbi',
                ],
            ],
        ]);

        $response->assertRedirect();

        $created = Tour::query()->where('slug', 'atlas-to-erg-chebbi-expedition')->with('images', 'itineraries', 'faqs', 'routePoints', 'pricingTiers')->firstOrFail();
        $this->assertCount(1, $created->images);
        $this->assertCount(1, $created->itineraries);
        $this->assertCount(1, $created->faqs);
        $this->assertCount(2, $created->routePoints);
        $this->assertCount(2, $created->pricingTiers);

        $imagePath = $created->images->first()->image_path;
        $this->assertStringEndsWith('.webp', $imagePath);
        Storage::disk('public')->assertExists($imagePath);
        Storage::disk('public')->assertExists(substr($imagePath, 0, -5).'_medium.webp');
        Storage::disk('public')->assertExists(substr($imagePath, 0, -5).'_thumb.webp');

        $this->get('/en/tours/atlas-to-erg-chebbi-expedition')
            ->assertOk()
            ->assertSee('Atlas to Erg Chebbi 5-Day Expedition')
            ->assertSee('Is 4x4 AC included?')
            ->assertSee('Marrakech')
            ->assertSee('Merzouga');
    }

    public function test_admin_can_update_settings_and_ui_translations(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        $this->actingAs($admin)->post('/admin/settings', [
            'site_name' => 'Atlas Horizon Tours',
            'color_primary' => '#123456',
            'color_secondary' => '#0f172a',
            'color_accent' => '#22c55e',
            'logo_main_width' => 190,
            'logo_main_height' => 48,
            'logo_mobile_width' => 140,
            'logo_mobile_height' => 36,
            'logo_footer_width' => 180,
            'logo_footer_height' => 44,
            'module_trip_finder' => 1,
            'module_destinations' => 1,
            'module_blog' => 1,
            'module_tailor_made' => 1,
            'module_reviews' => 1,
        ])->assertRedirect();

        $this->actingAs($admin)->post('/admin/ui-translations/add', [
            'key' => 'custom_badge_label',
            'group' => 'general',
            'values' => [
                'en' => 'Top Rated Operator',
                'fr' => 'Meilleur Opérateur',
            ],
        ])->assertRedirect();

        $this->actingAs($admin)->post('/admin/clear-cache')->assertRedirect();

        $this->get('/en')->assertOk()->assertSee('Atlas Horizon Tours')->assertSee('#123456');
        $this->assertSame('Top Rated Operator', ui_label('custom_badge_label', null, 'en'));
        $this->assertSame('Meilleur Opérateur', ui_label('custom_badge_label', null, 'fr'));
    }

    public function test_database_cache_safely_hydrates_collections_and_recovers_from_corrupted_entries(): void
    {
        config(['cache.default' => 'database', 'cache.serializable_classes' => false]);
        \Illuminate\Support\Facades\Cache::setDefaultDriver('database');

        site_cache()->clearAll();

        // Warm database cache on first request, then read serialized entries back on second request
        $this->get('/en')->assertOk();
        $this->get('/fr')->assertOk();

        $this->assertGreaterThan(0, site_cache()->languages()->count());
        $this->assertGreaterThan(0, site_cache()->currencies()->count());
        $this->assertGreaterThan(0, site_cache()->destinations()->count());
        $this->assertGreaterThan(0, site_cache()->heroSlides()->count());
        $this->assertGreaterThan(0, site_cache()->pages()->count());

        // Simulate stale/corrupted __PHP_Incomplete_Class entry in database cache
        $incomplete = unserialize('O:22:"NonExistentLegacyModel":0:{}', ['allowed_classes' => false]);
        \Illuminate\Support\Facades\Cache::forever('cms.languages.active', $incomplete);
        \Illuminate\Support\Facades\Cache::forever('cms.settings', $incomplete);

        $this->get('/en')->assertOk();
        $this->assertGreaterThan(0, site_cache()->languages()->count());
        $this->assertIsArray(site_cache()->settings());
    }

    public function test_clean_default_header_and_dashboard_menu_builder_crud(): void
    {
        $home = $this->get('/en')->assertOk();
        $html = $home->getContent();
        preg_match('/<header.*?<\/header>/s', $html, $headerMatch);
        $headerHtml = $headerMatch[0] ?? '';

        $this->assertStringContainsString('Home', $headerHtml);
        $this->assertStringContainsString('Tours', $headerHtml);
        $this->assertStringContainsString('Tailor-Made', $headerHtml);
        $this->assertStringContainsString('About Us', $headerHtml);
        $this->assertStringContainsString('Contact Us', $headerHtml);
        $this->assertStringContainsString('Plan My Trip', $headerHtml);
        $this->assertStringNotContainsString('Extended Tours', $headerHtml);
        $this->assertStringNotContainsString('Day Trips', $headerHtml);

        $admin = User::query()->where('is_admin', true)->firstOrFail();
        $this->actingAs($admin)->post('/admin/menu-items', [
            'link_type' => 'custom',
            'custom_url' => '/{locale}/tours?style=desert',
            'labels' => [
                'en' => 'Desert Specials',
                'fr' => 'Spécial Désert',
            ],
            'sort_order' => 6,
            'is_active' => 1,
        ])->assertRedirect();

        $this->get('/en')->assertOk()->assertSee('Desert Specials');
        $this->get('/fr')->assertOk()->assertSee('Spécial Désert');
    }

    public function test_admin_can_login_with_email_and_update_profile_and_password(): void
    {
        $this->post('/admin/login', [
            'login' => 'admin@moroccotours.com',
            'password' => 'admin',
        ])->assertRedirect('/admin');

        $this->put('/admin/profile', [
            'name' => 'Lead Director',
            'username' => 'director',
            'email' => 'director@moroccotours.com',
        ])->assertRedirect();

        $this->put('/admin/profile/password', [
            'current_password' => 'admin',
            'password' => 'newsecret99',
            'password_confirmation' => 'newsecret99',
        ])->assertRedirect();

        $this->post('/admin/logout')->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'login' => 'director',
            'password' => 'newsecret99',
        ])->assertRedirect('/admin');
    }

    public function test_six_global_languages_are_active_and_render_localized_routes(): void
    {
        $locales = ['en', 'fr', 'es', 'de', 'it', 'pt'];
        $activeLanguages = site_cache()->languages();

        $this->assertCount(6, $activeLanguages);
        $this->assertEqualsCanonicalizing($locales, $activeLanguages->pluck('code')->all());

        $tour = Tour::query()->where('is_active', true)->firstOrFail();

        foreach ($locales as $locale) {
            $home = $this->get('/'.$locale);
            $home->assertOk()
                ->assertSee('lang="'.$locale.'"', false)
                ->assertSee('hreflang="en"', false)
                ->assertSee('hreflang="fr"', false)
                ->assertSee('hreflang="es"', false)
                ->assertSee('hreflang="de"', false)
                ->assertSee('hreflang="it"', false)
                ->assertSee('hreflang="pt"', false);

            $tourPage = $this->get('/'.$locale.'/tours/'.$tour->slug);
            $tourPage->assertOk()
                ->assertSee('lang="'.$locale.'"', false)
                ->assertSee('initLazyTourRouteMap', false)
                ->assertSee('data-map-toggle', false);
        }
    }

    public function test_tour_route_map_includes_localized_start_end_and_playback_labels(): void
    {
        $tour = Tour::query()->where('is_active', true)->firstOrFail();

        // English check
        $enPage = $this->get('/en/tours/'.$tour->slug);
        $enPage->assertOk()
            ->assertSee('"start":"START"', false)
            ->assertSee('"end":"END"', false)
            ->assertSee('data-map-toggle', false);

        // Spanish check
        $esPage = $this->get('/es/tours/'.$tour->slug);
        $esPage->assertOk()
            ->assertSee('"start":"INICIO"', false)
            ->assertSee('"end":"FIN"', false)
            ->assertSee('data-map-toggle', false);

        // French check
        $frPage = $this->get('/fr/tours/'.$tour->slug);
        $frPage->assertOk()
            ->assertSee('"start":"D\u00c9PART"', false)
            ->assertSee('"end":"ARRIV\u00c9E"', false)
            ->assertSee('data-map-toggle', false);
    }

    public function test_admin_tour_form_displays_all_six_language_tabs(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();
        $tour = Tour::query()->firstOrFail();

        $response = $this->actingAs($admin)->get('/admin/tours/'.$tour->id.'/edit');
        $response->assertOk()
            ->assertSee("lang === 'en'", false)
            ->assertSee("lang === 'fr'", false)
            ->assertSee("lang === 'es'", false)
            ->assertSee("lang === 'de'", false)
            ->assertSee("lang === 'it'", false)
            ->assertSee("lang === 'pt'", false)
            ->assertSee('[en] English', false)
            ->assertSee('[fr] French', false)
            ->assertSee('[es] Spanish', false)
            ->assertSee('[de] German', false)
            ->assertSee('[it] Italian', false)
            ->assertSee('[pt] Portuguese', false);
    }

    public function test_image_optimization_generates_seo_friendly_filenames_and_dynamic_alt_and_title(): void
    {
        $imageService = app(\App\Services\ImageOptimizationService::class);
        $baseName = $imageService->resolveBaseFilename('tours', '3-day-sahara-desert-tour-marrakech-to-merzouga-1');
        $this->assertEquals('tours/3-day-sahara-desert-tour-marrakech-to-merzouga-1', $baseName);

        $tour = Tour::query()->where('is_active', true)->firstOrFail();
        $coverAlt = $tour->coverImageAlt('en', 1);
        $this->assertStringContainsString('Morocco Tour (Photo 1)', $coverAlt);

        $itinerary = $tour->itineraries()->firstOrFail();
        $itinAlt = $itinerary->dynamicAlt('en');
        $this->assertStringContainsString('Day 1:', $itinAlt);

        $response = $this->get('/en/tours/'.$tour->slug);
        $response->assertOk()
            ->assertSee('alt="'.$coverAlt.'"', false)
            ->assertSee('title="'.$coverAlt.'"', false)
            ->assertSee('alt="'.$itinAlt.'"', false)
            ->assertSee('title="'.$itinAlt.'"', false);
    }

    public function test_itinerary_and_faq_accordions_use_500ms_css_grid_transitions(): void
    {
        $tour = Tour::query()->where('is_active', true)->firstOrFail();

        $response = $this->get('/en/tours/'.$tour->slug);
        $response->assertOk()
            ->assertSee('grid transition-all duration-500 ease-in-out', false)
            ->assertSee("grid-rows-[1fr] opacity-100", false)
            ->assertSee("grid-rows-[0fr] opacity-0", false)
            ->assertSee("rotate-180 text-[var(--color-primary)]", false);
    }

    public function test_strict_booking_mode_enforcement_and_honeypot(): void
    {
        $tour = Tour::query()->where('is_active', true)->firstOrFail();

        // 1. Test inquiry_only mode
        $tour->update(['booking_mode' => 'inquiry_only']);
        site_cache()->clearAll();

        $inquiryView = $this->get('/en/tours/'.$tour->slug);
        $inquiryView->assertOk()
            ->assertSee('Custom Quote / Inquiry Mode', false)
            ->assertSee('Send Free Inquiry', false)
            ->assertDontSee('Instant Online Booking', false)
            ->assertDontSee('Book &amp; Pay Online', false);

        // Attempting online payment on inquiry_only tour must fail
        $forbiddenPayment = $this->post('/en/bookings', [
            'type' => 'tour_booking',
            'tour_id' => $tour->id,
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'travel_date' => now()->addDays(14)->toDateString(),
            'payment_method' => 'stripe',
        ]);
        $forbiddenPayment->assertSessionHasErrors('payment_method');

        // Legitimate inquiry submission must succeed
        $validInquiry = $this->post('/en/bookings', [
            'type' => 'tour_inquiry',
            'tour_id' => $tour->id,
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'travel_date' => now()->addDays(14)->toDateString(),
            'payment_method' => 'inquiry',
        ]);
        $validInquiry->assertSessionHasNoErrors();
        $this->assertDatabaseHas('bookings', [
            'tour_id' => $tour->id,
            'customer_email' => 'john@example.com',
            'payment_method' => 'inquiry',
        ]);

        // 2. Test online_payment mode
        $tour->update(['booking_mode' => 'online_payment']);
        site_cache()->clearAll();

        $paymentView = $this->get('/en/tours/'.$tour->slug);
        $paymentView->assertOk()
            ->assertSee('Instant Online Booking', false)
            ->assertSee('Book &amp; Pay Online', false)
            ->assertSee('256-Bit SSL Encrypted &amp; Secure Checkout', false)
            ->assertDontSee('Custom Quote / Inquiry Mode', false)
            ->assertDontSee('Send Free Inquiry', false);

        // Attempting quote inquiry on online_payment tour must fail
        $forbiddenInquiry = $this->post('/en/bookings', [
            'type' => 'tour_inquiry',
            'tour_id' => $tour->id,
            'customer_name' => 'Jane Smith',
            'customer_email' => 'jane@example.com',
            'travel_date' => now()->addDays(20)->toDateString(),
            'payment_method' => 'inquiry',
        ]);
        $forbiddenInquiry->assertSessionHasErrors('payment_method');

        // 3. Test Honeypot Bot Trap
        $botSubmission = $this->post('/en/bookings', [
            'type' => 'tour_inquiry',
            'tour_id' => $tour->id,
            'customer_name' => 'Spam Bot',
            'customer_email' => 'bot@spammer.com',
            'website_hp' => 'http://spam-link.ru',
        ]);
        $botSubmission->assertSessionHas('booking_success');
        $this->assertDatabaseMissing('bookings', [
            'customer_email' => 'bot@spammer.com',
        ]);
    }

    public function test_dynamic_legal_pages_terms_and_privacy_render_in_six_languages_and_auto_show_in_footer(): void
    {
        // Check Terms of Use across all 6 locales
        $this->get('/en/terms-of-use')->assertOk()->assertSee('Terms of Use & Booking Conditions');
        $this->get('/fr/terms-of-use')->assertOk()->assertSee('Conditions Générales');
        $this->get('/es/terms-of-use')->assertOk()->assertSee('Términos de Uso');
        $this->get('/de/terms-of-use')->assertOk()->assertSee('Nutzungsbedingungen');
        $this->get('/it/terms-of-use')->assertOk()->assertSee("Termini d'Uso");
        $this->get('/pt/terms-of-use')->assertOk()->assertSee('Termos de Uso');

        // Check Privacy Policy across all 6 locales
        $this->get('/en/privacy-policy')->assertOk()->assertSee('Privacy Policy');
        $this->get('/fr/privacy-policy')->assertOk()->assertSee('Politique de Confidentialité');
        $this->get('/es/privacy-policy')->assertOk()->assertSee('Política de Privacidad');
        $this->get('/de/privacy-policy')->assertOk()->assertSee('Datenschutzerklärung');
        $this->get('/it/privacy-policy')->assertOk()->assertSee('Informativa sulla Privacy');
        $this->get('/pt/privacy-policy')->assertOk()->assertSee('Política de Privacidade');

        // Verify public footer has links when pages are populated and active
        $footerResponse = $this->get('/en');
        $footerResponse->assertOk()
            ->assertSee('/en/terms-of-use', false)
            ->assertSee('/en/privacy-policy', false);

        // Deactivate terms-of-use: footer should auto-hide the link
        Page::query()->where('slug', 'terms-of-use')->update(['is_active' => false]);
        site_cache()->clearAll();

        $footerWithoutTerms = $this->get('/en');
        $footerWithoutTerms->assertOk()
            ->assertDontSee('/en/terms-of-use', false)
            ->assertSee('/en/privacy-policy', false);
    }

    public function test_security_headers_and_xss_sanitization_and_rate_limiting(): void
    {
        // 1. Verify Security Headers on HTTP response
        $response = $this->get('/en');
        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        // 2. Verify HTML Sanitizer cleans XSS vectors
        $maliciousHtml = '<p>Safe intro</p><script>alert("xss")</script><a href="javascript:stealCookie()">Click</a><img src="x" onerror="alert(1)"><iframe src="//evil.com"></iframe><h2>Safe Heading</h2>';
        $cleaned = clean_html($maliciousHtml);

        $this->assertStringNotContainsString('<script', $cleaned);
        $this->assertStringNotContainsString('alert(', $cleaned);
        $this->assertStringNotContainsString('javascript:', $cleaned);
        $this->assertStringNotContainsString('onerror', $cleaned);
        $this->assertStringNotContainsString('<iframe', $cleaned);
        $this->assertStringContainsString('<p>Safe intro</p>', $cleaned);
        $this->assertStringContainsString('<h2>Safe Heading</h2>', $cleaned);

        // 3. Rate limiting on admin login
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'username' => 'wrong-user',
                'password' => 'wrong-pass',
            ]);
        }
        $rateLimited = $this->post('/admin/login', [
            'username' => 'wrong-user',
            'password' => 'wrong-pass',
        ]);
        $rateLimited->assertStatus(429);
    }

    public function test_schema_markup_and_google_star_ratings_dashboard_and_frontend(): void
    {
        $admin = User::first();
        $tour = Tour::first();

        // 1. Admin saves global schema & custom head scripts in Settings
        $settingsResponse = $this->actingAs($admin)->from('/admin/settings')->post('/admin/settings', [
            'site_name' => 'Sahara Magic Tours',
            'schema_agency_name' => 'Sahara Magic Expeditions',
            'schema_type' => 'TravelAgency',
            'schema_rating_value' => '4.9',
            'schema_rating_count' => '98',
            'schema_price_range' => '$$$',
            'custom_head_scripts' => "<meta name=\"custom-brand\" content=\"{site_name}\">\n<meta name=\"custom-stars\" content=\"{rating_value} stars with {rating_count} reviews\">\n<meta name=\"current-path\" content=\"{current_url}\">",
        ]);
        $settingsResponse->assertRedirect('/admin/settings');
        site_cache()->clearAll();

        // 2. Frontend Homepage should inject interpolated global head scripts
        $homeResponse = $this->get('/en');
        $homeResponse->assertOk()
            ->assertSee('<meta name="custom-brand" content="Sahara Magic Expeditions">', false)
            ->assertSee('<meta name="custom-stars" content="4.9 stars with 98 reviews">', false);

        // 3. Tour page shows default schema with AggregateRating and visible rating badge
        $tourResponse = $this->get('/en/tours/' . $tour->slug);
        $tourResponse->assertOk()
            ->assertSee('"@type":"AggregateRating"', false)
            ->assertSee('"ratingValue"', false)
            ->assertSee('"reviewCount"', false)
            ->assertSee('Reviews', false); // Visible star badge

        // 4. Update Tour SEO with Custom JSON-LD override and custom rating values
        $customSchema = '<script type="application/ld+json">{"@context":"https://schema.org","@type":"Product","name":"VIP {page_title}","aggregateRating":{"@type":"AggregateRating","ratingValue":"4.85","reviewCount":"150"}}</script>';

        $tourUpdateResponse = $this->actingAs($admin)->put('/admin/tours/' . $tour->id, [
            'slug' => $tour->slug,
            'category_id' => $tour->category_id,
            'departure_destination_id' => $tour->departure_destination_id,
            'duration_days' => $tour->duration_days,
            'duration_nights' => $tour->duration_nights,
            'max_group_size' => $tour->max_group_size ?: 12,
            'base_price_usd' => $tour->base_price_usd,
            'booking_mode' => 'both',
            'is_active' => '1',
            'translations' => [
                'en' => [
                    'title' => $tour->translate('en')?->title ?? 'Sahara Tour',
                    'subtitle' => 'Unforgettable desert journey',
                    'overview' => 'Detailed overview text',
                ],
            ],
            'seo' => [
                'en' => [
                    'meta_title' => 'Sahara Tour SEO Title',
                    'meta_description' => 'Sahara Tour SEO Description',
                    'enable_rating_snippet' => '1',
                    'rating_value' => '4.85',
                    'rating_count' => '150',
                    'custom_schema_json' => $customSchema,
                ],
            ],
        ]);
        $tourUpdateResponse->assertRedirect('/admin/tours/' . $tour->id . '/edit');
        site_cache()->clearAll();

        // 5. Tour page should render the custom schema with placeholders resolved
        $customTourResponse = $this->get('/en/tours/' . $tour->slug);
        $customTourResponse->assertOk()
            ->assertSee('VIP Sahara Tour SEO Title', false)
            ->assertSee('"ratingValue":"4.85"', false)
            ->assertSee('"reviewCount":"150"', false)
            ->assertSee('4.9', false); // Visible badge
    }

    public function test_universal_image_removal_and_luxury_typography_rendering(): void
    {
        $admin = User::first();

        // 1. Settings logo & favicon removal and frontend text fallback
        Setting::query()->updateOrCreate(['key' => 'logo_main'], ['value' => 'settings/fake-logo.webp', 'group' => 'branding']);
        Setting::query()->updateOrCreate(['key' => 'favicon'], ['value' => 'settings/fake-favicon.ico', 'group' => 'branding']);
        site_cache()->clearAll();

        $this->actingAs($admin)->from('/admin/settings')->post('/admin/settings', [
            'site_name' => 'Morocco Luxury Expeditions',
            'remove_logo_main' => '1',
            'remove_favicon' => '1',
        ])->assertRedirect('/admin/settings');

        site_cache()->clearAll();
        $this->assertEquals('', Setting::query()->where('key', 'logo_main')->value('value'));
        $this->assertEquals('', Setting::query()->where('key', 'favicon')->value('value'));

        // Frontend home should render stylized text brand fallback instead of logo image
        $home = $this->get('/en');
        $home->assertOk()
            ->assertSee('Morocco Luxury Expeditions', false)
            ->assertDontSee('src="/storage/settings/fake-logo.webp"', false)
            ->assertSee('Playfair+Display', false)
            ->assertSee('Plus+Jakarta+Sans', false)
            ->assertSee('font-display', false)
            ->assertSee('rounded-full', false)
            ->assertSee('linear-gradient(135deg, var(--theme-primary) 0%, #D97706 100%)', false);

        // 2. Page banner removal and fallback without broken img tag
        $page = Page::where('slug', 'about-us')->firstOrFail();
        $page->update(['banner_image' => 'banners/test-about.webp', 'banner_width' => 1600, 'banner_height' => 600]);

        $this->actingAs($admin)->put('/admin/pages/' . $page->id, [
            'slug' => $page->slug,
            'remove_banner_image' => '1',
            'is_active' => '1',
            'translations' => [
                'en' => [
                    'title' => 'About Our Agency',
                    'content' => 'Story of our agency.',
                ],
            ],
        ])->assertRedirect('/admin/pages');

        $page->refresh();
        $this->assertNull($page->banner_image);
        $aboutResponse = $this->get('/en/about-us');
        $aboutResponse->assertOk()
            ->assertDontSee('test-about.webp', false);

        // 3. Destination image removal
        $destination = Destination::firstOrFail();
        $destination->update(['image_path' => 'destinations/marrakech.webp']);

        $this->actingAs($admin)->put('/admin/destinations/' . $destination->id, [
            'slug' => $destination->slug,
            'remove_image' => '1',
            'is_active' => '1',
            'translations' => [
                'en' => ['name' => 'Marrakech', 'description' => 'Red City'],
            ],
        ])->assertRedirect('/admin/destinations');

        $destination->refresh();
        $this->assertNull($destination->image_path);

        // 4. Category image removal
        $category = Category::firstOrFail();
        $category->update(['image_path' => 'categories/desert.webp']);

        $this->actingAs($admin)->put('/admin/categories/' . $category->id, [
            'slug' => $category->slug,
            'remove_image' => '1',
            'is_active' => '1',
            'translations' => [
                'en' => ['name' => 'Desert Tours', 'description' => 'Sahara excursions'],
            ],
        ])->assertRedirect('/admin/categories');

        $category->refresh();
        $this->assertNull($category->image_path);

        // 5. Blog post cover removal
        $post = BlogPost::firstOrFail();
        $post->update(['image_path' => 'blog/packing.webp']);

        $this->actingAs($admin)->put('/admin/blog/' . $post->id, [
            'slug' => $post->slug,
            'author_name' => 'Hamza',
            'remove_image' => '1',
            'is_active' => '1',
            'translations' => [
                'en' => ['title' => 'What to Pack for Sahara', 'content' => 'Packing guide.'],
            ],
        ])->assertRedirect('/admin/blog');

        $post->refresh();
        $this->assertNull($post->image_path);

        // 6. Tour itinerary day image removal
        $tour = Tour::firstOrFail();
        $itinerary = $tour->itineraries()->create([
            'day_number' => 1,
            'image_path' => 'tours/itineraries/day1-photo.webp',
            'sort_order' => 1,
        ]);

        $this->actingAs($admin)->put('/admin/tours/' . $tour->id, [
            'slug' => $tour->slug,
            'category_id' => $tour->category_id,
            'departure_destination_id' => $tour->departure_destination_id,
            'duration_days' => $tour->duration_days,
            'duration_nights' => $tour->duration_nights,
            'max_group_size' => $tour->max_group_size ?: 12,
            'base_price_usd' => $tour->base_price_usd,
            'booking_mode' => 'both',
            'is_active' => '1',
            'translations' => [
                'en' => [
                    'title' => $tour->translate('en')?->title ?? 'Sahara Tour',
                    'subtitle' => 'Unforgettable desert journey',
                    'overview' => 'Detailed overview text',
                ],
            ],
            'itineraries' => [
                [
                    'day_number' => 1,
                    'existing_image' => 'tours/itineraries/day1-photo.webp',
                    'remove_image' => '1',
                    'translations' => [
                        'en' => ['title' => 'Day 1 Arrival', 'description' => 'Welcome to Marrakech'],
                    ],
                ],
            ],
        ])->assertRedirect('/admin/tours/' . $tour->id . '/edit');

        $updatedItinerary = $tour->itineraries()->where('day_number', 1)->first();
        $this->assertNotNull($updatedItinerary);
        $this->assertNull($updatedItinerary->image_path);
    }

    public function test_hero_slide_image_removal_about_us_redesign_and_contact_us_hub(): void
    {
        $admin = User::first();

        // 1. HeroSlideController store & update with Str::slug and remove_image
        $fakeImg = UploadedFile::fake()->image('hero-slide-marrakech.jpg', 1600, 900);
        $storeResponse = $this->actingAs($admin)->post('/admin/hero-slides', [
            'image' => $fakeImg,
            'sort_order' => 99,
            'is_active' => '1',
            'translations' => [
                'en' => [
                    'title' => 'Imperial Cities & Secret Sahara Dunes',
                    'subtitle' => 'An unforgettable voyage into the soul of Morocco',
                    'cta_text' => 'Explore Circuits',
                    'cta_url' => '/en/tours',
                ],
            ],
        ]);
        $storeResponse->assertRedirect();
        $newSlide = \App\Models\HeroSlide::where('sort_order', 99)->firstOrFail();
        $this->assertNotNull($newSlide->image_path);
        $this->assertStringContainsString('hero-slide-imperial-cities', $newSlide->image_path);

        // Update hero slide with title change (tests Str::slug on update)
        $updateResponse = $this->actingAs($admin)->put('/admin/hero-slides/' . $newSlide->id, [
            'sort_order' => 99,
            'is_active' => '1',
            'remove_image' => '1',
            'translations' => [
                'en' => [
                    'title' => 'Updated Imperial Morocco Voyage',
                    'subtitle' => 'Refined subtitle',
                ],
            ],
        ]);
        $updateResponse->assertRedirect();
        $newSlide->refresh();
        $this->assertNull($newSlide->image_path);

        // Frontend home should render smoothly even with an image-less hero slide
        $home = $this->get('/en');
        $home->assertOk()
            ->assertSee('Updated Imperial Morocco Voyage', false);

        // 2. About Us Luxury Page & Dashboard
        $aboutPage = Page::where('slug', 'about-us')->firstOrFail();
        $aboutResponse = $this->get('/en/about-us');
        $aboutResponse->assertOk()
            ->assertSee('OUR STORY &amp; PHILOSOPHY', false)
            ->assertSee('10+ Years Crafting Private Morocco Expeditions', false)
            ->assertSee('Discerning Travelers Hosted', false)
            ->assertSee('Authentic Local Connection', false)
            ->assertSee('OUR GUIDING MISSION', false)
            ->assertSee('Ready to Craft Your Bespoke Moroccan Expedition?', false);

        // Admin updates About Us page sections_data and secondary_image
        $fakeStoryImg = UploadedFile::fake()->image('story-nomadic.jpg', 1200, 900);
        $aboutUpdateResponse = $this->actingAs($admin)->put('/admin/pages/' . $aboutPage->id, [
            'slug' => 'about-us',
            'is_active' => '1',
            'secondary_image' => $fakeStoryImg,
            'translations' => [
                'en' => [
                    'banner_title' => 'Bespoke Morocco Travel Designers',
                    'banner_subtitle' => 'Privately owned and deeply rooted in Moroccan culture.',
                    'content' => '<p>Updated narrative about our Amazigh heritage.</p>',
                    'sections_data' => [
                        'story_eyebrow' => 'PHILOSOPHY OF EXCELLENCE',
                        'story_title' => 'Curating Timeless Morocco Journeys',
                        'story_badge' => '12+ Years of Boutique Excellence',
                        'founder_quote' => 'Every traveler leaves a piece of their heart in the dunes.',
                        'founder_name' => 'The Atlas Founders',
                        'stats' => [
                            ['value' => '18+', 'label' => 'Years Heritage'],
                            ['value' => '15,000+', 'label' => 'VIP Guests'],
                            ['value' => '100%', 'label' => 'Private Tailor-Made'],
                            ['value' => '5.0 ★', 'label' => 'Excellence Rating'],
                        ],
                    ],
                ],
            ],
            'seo' => [
                'en' => [
                    'meta_title' => 'About Our Agency | Luxury Morocco Expeditions',
                    'meta_description' => 'Discover our Moroccan heritage and private bespoke journeys.',
                    'schema_mode' => 'auto',
                    'enable_rating_snippet' => '1',
                    'rating_value' => '4.95',
                    'rating_count' => '210',
                ],
            ],
        ]);
        $aboutUpdateResponse->assertRedirect('/admin/pages');
        $aboutPage->refresh();
        $this->assertNotNull($aboutPage->secondary_image);
        $aboutT = $aboutPage->translate('en');
        $this->assertEquals('PHILOSOPHY OF EXCELLENCE', $aboutT->section('story_eyebrow'));
        $this->assertEquals('15,000+', $aboutT->section('stats.1.value'));

        // Public About Us page renders updated sections
        $updatedAbout = $this->get('/en/about-us');
        $updatedAbout->assertOk()
            ->assertSee('PHILOSOPHY OF EXCELLENCE', false)
            ->assertSee('15,000+', false)
            ->assertSee('VIP Guests', false);

        // 3. Contact Us Page with Social Hub and Marrakech Map
        $contactResponse = $this->get('/en/contact-us');
        $contactResponse->assertOk()
            ->assertSee('Marrakech Headquarters', false)
            ->assertSee('Direct Phone &amp; WhatsApp', false)
            ->assertSee('Email Inquiries', false)
            ->assertSee('Follow &amp; Connect With Us', false)
            ->assertSee('MARRAKECH HEADQUARTERS', false);
    }
}
