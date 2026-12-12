<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Currency;
use App\Models\Destination;
use App\Models\HeroSlide;
use App\Models\HomepageSection;
use App\Models\Language;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Review;
use App\Models\Setting;
use App\Models\SocialLink;
use App\Models\Tour;
use App\Models\UiTranslation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(SampleImageGenerator $imgGen): void
    {
        $this->seedAdminUser();
        $this->seedLanguagesAndCurrencies();
        $this->seedSettings($imgGen);
        $this->seedSocialLinks();
        $this->seedUiTranslations();
        $this->seedHeroSlides($imgGen);
        $this->seedPages($imgGen);
        $this->seedMenuItems();
        $this->seedHomepageSections($imgGen);
        $destinations = $this->seedDestinations($imgGen);
        $categories = $this->seedCategories($imgGen);
        $tours = $this->seedTours($imgGen, $destinations, $categories);
        $this->seedReviews($tours);
        $this->seedBlogPosts($imgGen);
        $this->seedSampleBookings($tours);

        site_cache()->clearAll();
    }

    private function seedAdminUser(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@moroccotours.com'],
            [
                'name' => 'Agency Administrator',
                'username' => 'admin',
                'password' => Hash::make('admin'),
                'is_admin' => true,
            ],
        );
    }

    private function seedMenuItems(): void
    {
        foreach (TranslationsData::menuItems() as $row) {
            $item = MenuItem::query()->firstOrCreate(
                [
                    'link_type' => 'route',
                    'route_name' => $row['route_name'],
                ],
                [
                    'sort_order' => $row['sort_order'],
                    'is_active' => true,
                    'open_in_new_tab' => false,
                ],
            );

            foreach ($row['labels'] as $loc => $label) {
                $item->translations()->updateOrCreate(
                    ['locale' => $loc],
                    ['label' => $label],
                );
            }
        }
    }

    private function seedLanguagesAndCurrencies(): void
    {
        $languages = [
            ['code' => 'en', 'name' => 'English', 'native_name' => 'English', 'flag_code' => 'us', 'is_rtl' => false, 'is_default' => true, 'is_active' => true, 'sort_order' => 1],
            ['code' => 'fr', 'name' => 'French', 'native_name' => 'Français', 'flag_code' => 'fr', 'is_rtl' => false, 'is_default' => false, 'is_active' => true, 'sort_order' => 2],
            ['code' => 'es', 'name' => 'Spanish', 'native_name' => 'Español', 'flag_code' => 'es', 'is_rtl' => false, 'is_default' => false, 'is_active' => true, 'sort_order' => 3],
            ['code' => 'de', 'name' => 'German', 'native_name' => 'Deutsch', 'flag_code' => 'de', 'is_rtl' => false, 'is_default' => false, 'is_active' => true, 'sort_order' => 4],
            ['code' => 'it', 'name' => 'Italian', 'native_name' => 'Italiano', 'flag_code' => 'it', 'is_rtl' => false, 'is_default' => false, 'is_active' => true, 'sort_order' => 5],
            ['code' => 'pt', 'name' => 'Portuguese', 'native_name' => 'Português', 'flag_code' => 'pt', 'is_rtl' => false, 'is_default' => false, 'is_active' => true, 'sort_order' => 6],
        ];

        foreach ($languages as $lang) {
            Language::query()->updateOrCreate(['code' => $lang['code']], $lang);
        }

        $currencies = [
            ['code' => 'USD', 'symbol' => '$', 'name' => 'US Dollar', 'exchange_rate' => 1.000000, 'is_default' => true, 'is_active' => true, 'sort_order' => 1],
            ['code' => 'EUR', 'symbol' => '€', 'name' => 'Euro', 'exchange_rate' => 0.920000, 'is_default' => false, 'is_active' => true, 'sort_order' => 2],
            ['code' => 'CAD', 'symbol' => 'CA$', 'name' => 'Canadian Dollar', 'exchange_rate' => 1.380000, 'is_default' => false, 'is_active' => true, 'sort_order' => 3],
            ['code' => 'GBP', 'symbol' => '£', 'name' => 'British Pound', 'exchange_rate' => 0.790000, 'is_default' => false, 'is_active' => true, 'sort_order' => 4],
        ];

        foreach ($currencies as $curr) {
            Currency::query()->updateOrCreate(['code' => $curr['code']], $curr);
        }
    }

    private function seedSettings(SampleImageGenerator $imgGen): void
    {
        $logoMain = $imgGen->createLogoWebp('branding', false, false);
        $logoFooter = $imgGen->createLogoWebp('branding', true, false);
        $favicon = $imgGen->createLogoWebp('branding', false, true);
        $ogDefault = $imgGen->createScenicWebp('seo', [20, 45, 78], [234, 138, 62], [112, 66, 48], [210, 128, 56], 1200, 630, false, 7);

        $settings = [
            ['key' => 'site_name', 'value' => 'Atlas & Sahara Expeditions', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Bespoke Private Morocco Tours & Luxury Desert Camps', 'group' => 'general'],
            ['key' => 'color_primary', 'value' => '#B45309', 'group' => 'theme'],
            ['key' => 'color_secondary', 'value' => '#0F172A', 'group' => 'theme'],
            ['key' => 'color_accent', 'value' => '#0D9488', 'group' => 'theme'],
            ['key' => 'logo_main', 'value' => $logoMain['path'], 'group' => 'branding'],
            ['key' => 'logo_main_width', 'value' => '180', 'group' => 'branding'],
            ['key' => 'logo_main_height', 'value' => '48', 'group' => 'branding'],
            ['key' => 'logo_mobile_width', 'value' => '140', 'group' => 'branding'],
            ['key' => 'logo_mobile_height', 'value' => '38', 'group' => 'branding'],
            ['key' => 'logo_footer', 'value' => $logoFooter['path'], 'group' => 'branding'],
            ['key' => 'logo_footer_width', 'value' => '180', 'group' => 'branding'],
            ['key' => 'logo_footer_height', 'value' => '48', 'group' => 'branding'],
            ['key' => 'favicon', 'value' => $favicon['path'], 'group' => 'branding'],
            ['key' => 'module_trip_finder', 'value' => '1', 'group' => 'features'],
            ['key' => 'module_destinations', 'value' => '1', 'group' => 'features'],
            ['key' => 'module_blog', 'value' => '1', 'group' => 'features'],
            ['key' => 'module_tailor_made', 'value' => '1', 'group' => 'features'],
            ['key' => 'module_reviews', 'value' => '1', 'group' => 'features'],
            ['key' => 'whatsapp_number', 'value' => '+212600112233', 'group' => 'contact'],
            ['key' => 'contact_email', 'value' => 'hello@atlasdeserttours.com', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+212 524 000 111', 'group' => 'contact'],
            ['key' => 'office_address', 'value' => '24 Avenue Mohammed V, Gueliz, Marrakech 40000, Morocco', 'group' => 'contact'],
            ['key' => 'map_lat', 'value' => '31.6340', 'group' => 'contact'],
            ['key' => 'map_lng', 'value' => '-8.0102', 'group' => 'contact'],
            ['key' => 'footer_about', 'value' => 'Licensed Moroccan tour operator crafting authentic private desert expeditions, cultural circuits, and luxury riad stays for travelers from North America and Europe.', 'group' => 'footer'],
            ['key' => 'footer_copyright', 'value' => '© 2026 Atlas & Sahara Expeditions. All rights reserved.', 'group' => 'footer'],
            ['key' => 'stripe_public_key', 'value' => '', 'group' => 'payments'],
            ['key' => 'stripe_secret_key', 'value' => '', 'group' => 'payments'],
            ['key' => 'paypal_client_id', 'value' => '', 'group' => 'payments'],
            ['key' => 'paypal_secret', 'value' => '', 'group' => 'payments'],
            ['key' => 'paypal_mode', 'value' => 'sandbox', 'group' => 'payments'],
            ['key' => 'default_og_image', 'value' => $ogDefault['path'], 'group' => 'seo'],
            ['key' => 'schema_agency_name', 'value' => 'Atlas & Sahara Expeditions', 'group' => 'seo'],
            ['key' => 'schema_type', 'value' => 'TravelAgency', 'group' => 'seo'],
            ['key' => 'schema_rating_value', 'value' => '4.9', 'group' => 'seo'],
            ['key' => 'schema_rating_count', 'value' => '64', 'group' => 'seo'],
            ['key' => 'schema_price_range', 'value' => '$$', 'group' => 'seo'],
            ['key' => 'custom_head_scripts', 'value' => "<!-- Global Verification & Schema Bridge -->\n<meta name=\"agency-schema-id\" content=\"{site_name}\">\n<meta name=\"page-url\" content=\"{current_url}\">", 'group' => 'seo'],
        ];

        foreach ($settings as $item) {
            Setting::query()->updateOrCreate(['key' => $item['key']], $item);
        }
    }

    private function seedSocialLinks(): void
    {
        $links = [
            ['platform_name' => 'Instagram', 'url' => 'https://instagram.com/atlasdeserttours', 'icon_type' => 'builtin', 'builtin_icon' => 'instagram', 'sort_order' => 1, 'is_active' => true],
            ['platform_name' => 'Facebook', 'url' => 'https://facebook.com/atlasdeserttours', 'icon_type' => 'builtin', 'builtin_icon' => 'facebook', 'sort_order' => 2, 'is_active' => true],
            ['platform_name' => 'TripAdvisor', 'url' => 'https://tripadvisor.com', 'icon_type' => 'builtin', 'builtin_icon' => 'tripadvisor', 'sort_order' => 3, 'is_active' => true],
            ['platform_name' => 'TikTok', 'url' => 'https://tiktok.com/@atlasdeserttours', 'icon_type' => 'builtin', 'builtin_icon' => 'tiktok', 'sort_order' => 4, 'is_active' => true],
            ['platform_name' => 'YouTube', 'url' => 'https://youtube.com/@atlasdeserttours', 'icon_type' => 'builtin', 'builtin_icon' => 'youtube', 'sort_order' => 5, 'is_active' => true],
        ];

        foreach ($links as $link) {
            SocialLink::query()->updateOrCreate(['platform_name' => $link['platform_name']], $link);
        }
    }

    private function seedUiTranslations(): void
    {
        foreach (TranslationsData::uiTranslations() as [$group, $key, $locales]) {
            foreach ($locales as $loc => $value) {
                UiTranslation::query()->updateOrCreate(
                    ['key' => $key, 'locale' => $loc],
                    ['group' => $group, 'value' => $value],
                );
            }
        }
    }

    private function seedHeroSlides(SampleImageGenerator $imgGen): void
    {
        $existingSlides = HeroSlide::query()->orderBy('sort_order')->get();
        $extraLocales = TranslationsData::heroSlideExtraLocales();

        $slides = [
            [
                'img' => $existingSlides->has(0) ? null : $imgGen->createScenicWebp('hero', [25, 38, 72], [234, 128, 52], [128, 64, 34], [217, 134, 58], 2560, 1080, true, 1, 'morocco-luxury-sahara-hero-1', 92),
                'en' => [
                    'title' => 'Experience the Magic of the Sahara & Imperial Morocco',
                    'subtitle' => 'Private luxury 4x4 tours, starry Erg Chebbi desert camps, and handpicked riads crafted by local Moroccan experts.',
                    'cta_text' => 'Explore Private Tours',
                    'cta_url' => '/en/tours',
                ],
                'fr' => [
                    'title' => 'Vivez la Magie du Sahara et des Villes Impériales',
                    'subtitle' => 'Circuits privés en 4x4 de luxe, bivouacs étoilés à Erg Chebbi et riads de charme sélectionnés par nos experts locaux.',
                    'cta_text' => 'Découvrir nos Circuits',
                    'cta_url' => '/fr/tours',
                ],
            ],
            [
                'img' => $existingSlides->has(1) ? null : $imgGen->createScenicWebp('hero', [15, 76, 92], [245, 180, 95], [90, 82, 108], [186, 114, 54], 2560, 1080, true, 3, 'morocco-luxury-atlas-hero-2', 92),
                'en' => [
                    'title' => 'From Marrakech to Fes Across the High Atlas',
                    'subtitle' => 'Cross ancient caravan passes, visit UNESCO Ait Benhaddou, and sleep under a million desert stars.',
                    'cta_text' => 'Plan a Tailor-Made Trip',
                    'cta_url' => '/en/tailor-made',
                ],
                'fr' => [
                    'title' => 'De Marrakech à Fès à Travers le Haut Atlas',
                    'subtitle' => 'Franchissez les cols caravaniers, visitez Aït Benhaddou et dormez sous un million d’étoiles dans le désert.',
                    'cta_text' => 'Créer Mon Voyage Sur Mesure',
                    'cta_url' => '/fr/tailor-made',
                ],
            ],
            [
                'img' => $existingSlides->has(2) ? null : $imgGen->createScenicWebp('hero', [30, 58, 138], [147, 197, 253], [67, 86, 125], [140, 105, 78], 2560, 1080, true, 5, 'morocco-luxury-chefchaouen-hero-3', 92),
                'en' => [
                    'title' => 'Blue Pearl Chefchaouen & Ancient Medinas',
                    'subtitle' => 'Seamless door-to-door concierge service tailored for travelers from the USA, Canada & Europe.',
                    'cta_text' => 'Browse Destinations',
                    'cta_url' => '/en/destinations',
                ],
                'fr' => [
                    'title' => 'Chefchaouen la Perle Bleue & Médinas Millénaires',
                    'subtitle' => 'Un accompagnement privé clé en main pensé pour les voyageurs d’Europe et d’Amérique du Nord.',
                    'cta_text' => 'Voir les Destinations',
                    'cta_url' => '/fr/destinations',
                ],
            ],
        ];

        foreach ($slides as $idx => $s) {
            $slide = $existingSlides[$idx] ?? HeroSlide::query()->create([
                'image_path' => $s['img']['path'],
                'image_width' => $s['img']['width'],
                'image_height' => $s['img']['height'],
                'sort_order' => $idx + 1,
                'is_active' => true,
            ]);

            foreach (['en', 'fr', 'es', 'de', 'it', 'pt'] as $loc) {
                $payload = $s[$loc] ?? $extraLocales[$idx][$loc] ?? null;
                if ($payload !== null) {
                    $slide->translations()->updateOrCreate(['locale' => $loc], $payload);
                }
            }
        }
    }

    private function seedPages(SampleImageGenerator $imgGen): void
    {
        $pages = [
            [
                'slug' => 'tours',
                'template' => 'tours_archive',
                'seed' => 11,
                'en' => ['banner_title' => 'Handcrafted Morocco Tours & Circuits', 'banner_subtitle' => 'Filter by duration, departure city, or travel style to find your ideal private expedition.', 'content' => '<p>Every itinerary is 100% private and customizable with licensed English and French speaking driver-guides, modern air-conditioned 4x4 vehicles, and curated boutique riads.</p>'],
                'fr' => ['banner_title' => 'Circuits & Excursions Privés au Maroc', 'banner_subtitle' => 'Filtrez par durée, ville de départ ou style de voyage pour trouver votre itinéraire idéal.', 'content' => '<p>Chaque circuit est 100% privé et personnalisable avec chauffeur-guide francophone/anglophone agréé, 4x4 climatisé et riads de charme.</p>'],
            ],
            [
                'slug' => 'destinations',
                'template' => 'destinations_archive',
                'seed' => 12,
                'en' => ['banner_title' => 'Explore Morocco’s Iconic Destinations', 'banner_subtitle' => 'From the red ramparts of Marrakech to the golden dunes of Merzouga and the blue alleys of Chefchaouen.', 'content' => '<p>Select any destination or departure hub below to discover curated circuits, seasonal tips, and regional highlights.</p>'],
                'fr' => ['banner_title' => 'Explorez les Destinations Phares du Maroc', 'banner_subtitle' => 'Des remparts ocre de Marrakech aux dunes dorées de Merzouga et aux ruelles bleues de Chefchaouen.', 'content' => '<p>Sélectionnez une destination ou ville de départ ci-dessous pour découvrir nos circuits dédiés.</p>'],
            ],
            [
                'slug' => 'tailor-made',
                'template' => 'tailor_made',
                'seed' => 13,
                'en' => ['banner_title' => 'Design Your Tailor-Made Morocco Journey', 'banner_subtitle' => 'Tell us your travel dates, pace, and wishlist—our Marrakech specialists will craft a custom proposal within 24 hours.', 'content' => '<p>Whether you are dreaming of a luxury honeymoon in the Sahara, a family adventure through the Atlas Mountains, or a photography expedition across ancient kasbahs, we build every day around you.</p>'],
                'fr' => ['banner_title' => 'Créez Votre Voyage Sur Mesure au Maroc', 'banner_subtitle' => 'Partagez vos dates, envies et rythme : nos experts à Marrakech vous préparent un programme personnalisé sous 24h.', 'content' => '<p>Voyage de noces dans le Sahara, aventure en famille dans l’Atlas ou circuit culturel dans les villes impériales, nous façonnons chaque étape selon vos souhaits.</p>'],
            ],
            [
                'slug' => 'about-us',
                'template' => 'about',
                'seed' => 14,
                'en' => [
                    'banner_title' => 'About Atlas & Sahara Expeditions',
                    'banner_subtitle' => 'Locally owned boutique luxury travel atelier in Marrakech, trusted by travelers from the USA, Canada, and Europe since 2014.',
                    'content' => '<p>Born in the high mountain valleys of the High Atlas and raised with centuries-old nomadic Berber hospitality, our story began with a simple passion: to share the raw beauty, cultural poetry, and soul of Morocco without compromises.</p><p>Over the past decade, we have remained intentionally boutique. We do not operate generic group bus tours. Instead, we craft intimate, bespoke private journeys tailored to the distinct rhythm, curiosities, and comforts of each guest.</p><p>From navigating centuries-old medinas alongside scholar guides to sleeping in hand-stitched nomadic desert suites beneath the Sahara stars, our private expeditions reveal an authentic, majestic Morocco that few ever see.</p>',
                    'sections_data' => [
                        'story_eyebrow' => 'OUR STORY & PHILOSOPHY',
                        'story_title' => 'Rooted in Moroccan Heritage, Crafting Journeys Beyond Ordinary Travel',
                        'story_badge' => '10+ Years Crafting Private Morocco Expeditions',
                        'founder_quote' => 'Morocco is not just a destination to visit; it is a living tapestry of colors, sacred desert silence, and ancestral hospitality to experience with all your senses.',
                        'founder_name' => 'Hamza & The Founding Family, Moroccan Expeditions',
                        'stats' => [
                            ['value' => '15+', 'label' => 'Years Moroccan Heritage'],
                            ['value' => '12,000+', 'label' => 'Discerning Travelers Hosted'],
                            ['value' => '100%', 'label' => 'Private & Tailor-Made Circuits'],
                            ['value' => '4.9 ★', 'label' => 'Average Rating (800+ Reviews)'],
                        ],
                        'values' => [
                            ['icon' => 'compass', 'title' => 'Authentic Local Connection', 'desc' => 'Native Berber chauffeurs and private scholars unlocking hidden mountain villages, private palaces, and secret Sahara dunes.'],
                            ['icon' => 'castle', 'title' => 'Handpicked Boutique Riads & Desert Camps', 'desc' => 'Exquisite boutique riads in imperial medinas and ultra-luxury private desert glamping suites under a million stars.'],
                            ['icon' => 'car', 'title' => 'Private Modern 4x4 Fleet', 'desc' => 'Top-tier air-conditioned Toyota Land Cruisers and executive Mercedes vans serviced to the highest safety standards.'],
                            ['icon' => 'heart', 'title' => '24/7 Dedicated Concierge Care', 'desc' => 'A personal travel specialist on WhatsApp from your first inquiry until your safe flight home.'],
                            ['icon' => 'globe', 'title' => 'Sustainable & Community-First', 'desc' => 'Directly empowering local Amazigh artisans, women\'s argan cooperatives, and nomadic desert families.'],
                            ['icon' => 'shield', 'title' => '100% Transparent & Flexible', 'desc' => 'Clear transparent luxury pricing with zero hidden surcharges and fully customizable daily pacing.'],
                        ],
                        'mission_eyebrow' => 'OUR GUIDING MISSION',
                        'mission_title' => 'To Share the Timeless Magic of Morocco with Dignity, Elegance and Heart',
                        'mission_text' => 'We believe travel should be transformative. Every itinerary we curate is a deeply personal exchange between curious travelers and our cherished Moroccan homeland.',
                        'cta_title' => 'Ready to Craft Your Bespoke Moroccan Expedition?',
                        'cta_subtitle' => 'Tell our private travel designers your dreams, and we will tailor every day to your exact rhythm.',
                        'cta_btn_text' => 'Plan My Custom Trip',
                        'cta_btn_url' => '/tailor-made',
                    ],
                ],
                'fr' => [
                    'banner_title' => 'À Propos d’Atlas & Sahara Expeditions',
                    'banner_subtitle' => 'Maison de voyage de luxe sur mesure basée à Marrakech, recommandée par les voyageurs exigeants depuis 2014.',
                    'content' => '<p>Nés au cœur des vallées du Haut Atlas et bercés par la légendaire hospitalité des nomades du désert, notre histoire est née d’une passion sincère : dévoiler l’âme, la poésie et la grandeur du Maroc en toute intimité.</p><p>Depuis plus de dix ans, nous avons choisi de rester un atelier à taille humaine. Nous refusons les circuits de masse pour concevoir exclusivement des expéditions privées et sur mesure, adaptées au rythme et aux aspirations de chaque hôte.</p><p>Des ruelles secrètes des médinas impériales aux bivouacs de grand luxe lovés sous la voûte céleste du Sahara, nous vous ouvrons les portes d’un Maroc authentique et envoûtant.</p>',
                    'sections_data' => [
                        'story_eyebrow' => 'NOTRE HISTOIRE & PHILOSOPHIE',
                        'story_title' => 'Enracinés dans la Culture Marocaine, Créateurs d’Expéditions d’Exception',
                        'story_badge' => 'Plus de 10 Ans d’Excellence dans les Circuits Privés',
                        'founder_quote' => 'Le Maroc ne se visite pas simplement ; c’est une symphonie de parfums, de lumières et d’hospitalité millénaire qui se vit au plus profond du cœur.',
                        'founder_name' => 'Hamza & l’Équipe des Fondateurs',
                        'stats' => [
                            ['value' => '15+', 'label' => 'Années d’Expérience au Maroc'],
                            ['value' => '12 000+', 'label' => 'Voyageurs Comblés Accompagnés'],
                            ['value' => '100%', 'label' => 'Circuits Privés et Sur Mesure'],
                            ['value' => '4.9 ★', 'label' => 'Note Moyenne (Plus de 800 Avis)'],
                        ],
                        'values' => [
                            ['icon' => 'compass', 'title' => 'Connexion Locale Authentique', 'desc' => 'Chauffeurs-guides berbères natifs ouvrant les portes de douars secrets, palais privés et dunes préservées.'],
                            ['icon' => 'castle', 'title' => 'Riads de Charme & Bivouacs de Luxe', 'desc' => 'Adresses confidentielles au cœur des médinas et camps sahariens d’exception sous la voûte céleste.'],
                            ['icon' => 'car', 'title' => 'Flotte Privée Moderne 4x4', 'desc' => 'Toyota Prado TX récents et minivans Mercedes haut de gamme garantissant confort absolu et sérénité.'],
                            ['icon' => 'heart', 'title' => 'Conciergerie Privée 24/7', 'desc' => 'Un conseiller dédié joignable à tout instant sur WhatsApp, de votre premier échange à votre retour.'],
                            ['icon' => 'globe', 'title' => 'Tourisme Durable & Solidaire', 'desc' => 'Soutien direct aux artisans locaux, coopératives féminines d’argan et familles nomades du Sud.'],
                            ['icon' => 'shield', 'title' => 'Transparence & Flexibilité Totale', 'desc' => 'Tarifs clairs sans frais cachés et liberté totale d’adapter le rythme de chaque journée.'],
                        ],
                        'mission_eyebrow' => 'NOTRE MISSION',
                        'mission_title' => 'Partager la Magie Éternelle du Maroc avec Authenticité et Raffinement',
                        'mission_text' => 'Chaque voyage que nous concevons est une rencontre privilégiée entre vous et notre terre d’origine.',
                        'cta_title' => 'Envie de Concevoir Votre Voyage Sur Mesure ?',
                        'cta_subtitle' => 'Partagez vos envies avec nos concepteurs à Marrakech et recevez une proposition unique sous 24h.',
                        'cta_btn_text' => 'Créer Mon Voyage Sur Mesure',
                        'cta_btn_url' => '/tailor-made',
                    ],
                ],
            ],
            [
                'slug' => 'contact-us',
                'template' => 'contact',
                'seed' => 15,
                'en' => ['banner_title' => 'Contact Our Marrakech Travel Team', 'banner_subtitle' => 'Have questions about visas, best seasons, or custom routes? We reply within 2 hours.', 'content' => '<p>Reach out via the contact form, email, or WhatsApp anytime. Our team is available 7 days a week.</p>'],
                'fr' => ['banner_title' => 'Contactez Notre Équipe à Marrakech', 'banner_subtitle' => 'Des questions sur la meilleure saison, les vols ou un itinéraire privé ? Réponse sous 2 heures.', 'content' => '<p>Écrivez-nous via le formulaire, par email ou sur WhatsApp. Notre équipe est disponible 7j/7.</p>'],
            ],
            [
                'slug' => 'blog',
                'template' => 'blog_archive',
                'seed' => 16,
                'en' => ['banner_title' => 'Morocco Travel Journal & Insider Guides', 'banner_subtitle' => 'Packing lists, seasonal weather insights, cultural etiquette, and hidden gems from our local guides.', 'content' => '<p>Practical advice written for travelers preparing their dream trip to Morocco.</p>'],
                'fr' => ['banner_title' => 'Blog Voyage & Guides Pratiques du Maroc', 'banner_subtitle' => 'Conseils météo, valise idéale, traditions locales et pépites hors des sentiers battus.', 'content' => '<p>Des guides rédigés par nos spécialistes locaux pour bien préparer votre séjour.</p>'],
            ],
            [
                'slug' => 'terms-of-use',
                'template' => 'legal',
                'seed' => 17,
                'en' => [
                    'banner_title' => 'Terms of Use & Booking Conditions',
                    'banner_subtitle' => 'Clear, transparent booking policies, payment terms, and cancellation rules for your private Morocco journey.',
                    'content' => '<h2>1. Agreement to Terms</h2><p>By browsing this website, requesting a quote, or booking a private tour or travel service with Morocco Tours, you agree to comply with and be bound by these Terms of Use and Booking Conditions. If you do not agree to these terms, please do not use our services.</p><h2>2. Booking Process & Confirmation</h2><p>All tour reservations are subject to availability. A booking is confirmed once we issue an official written confirmation (or booking voucher) with a unique reference number following receipt of your deposit or agreed payment.</p><h2>3. Payments & Currency</h2><p>All tour prices are quoted in US Dollars (USD) unless explicitly stated otherwise. Online credit card transactions are processed securely through certified payment gateways (Stripe / PayPal) with 256-bit SSL encryption. Local currency conversions on our website are estimated for convenience based on live market rates.</p><h2>4. Cancellation & Refund Policy</h2><p>We understand that travel plans can change. Our cancellation terms are designed to be fair and transparent:</p><ul><li><strong>More than 30 days before departure:</strong> 100% full refund minus any non-refundable supplier pre-payments (such as specialized desert luxury camp deposits).</li><li><strong>15 to 30 days before departure:</strong> 50% refund of the total booking value.</li><li><strong>Less than 15 days before departure:</strong> Non-refundable due to vehicle, driver, and hotel commitments.</li><li><strong>Force Majeure:</strong> In the event of unforeseen natural events or flight cancellations, we offer free date rescheduling within 12 months.</li></ul><h2>5. Travel Insurance & Health Requirements</h2><p>Comprehensive international travel and medical insurance (covering emergency evacuation, trip cancellation, and baggage loss) is strongly recommended for all travelers. Guests are responsible for verifying passport validity (at least 6 months beyond travel dates) and tourist visa requirements for the Kingdom of Morocco.</p><h2>6. Limitation of Liability</h2><p>While Morocco Tours partners only with licensed professional driver-guides and verified accommodations, we are not liable for personal injury, property loss, or disruptions beyond our reasonable control.</p>',
                ],
                'fr' => [
                    'banner_title' => 'Conditions Générales d\'Utilisation et de Réservation',
                    'banner_subtitle' => 'Politiques de réservation transparentes, modalités de paiement et conditions d\'annulation de vos circuits privés au Maroc.',
                    'content' => '<h2>1. Acceptation des Conditions</h2><p>En naviguant sur ce site ou en réservant un circuit privé avec Morocco Tours, vous acceptez d\'être lié par les présentes conditions générales de vente et d\'utilisation.</p><h2>2. Réservations et Confirmations</h2><p>Toute réservation est confirmée dès l\'émission d\'un bon de commande officiel et de la réception de l\'acompte convenu.</p><h2>3. Tarifs et Paiements</h2><p>Les tarifs sont affichés en Dollars Américains (USD) ou dans la devise sélectionnée. Les transactions en ligne sont sécurisées par cryptage SSL 256 bits via Stripe ou PayPal.</p><h2>4. Politique d\'Annulation et de Remboursement</h2><ul><li><strong>Plus de 30 jours avant le départ :</strong> Remboursement intégral à 100% (hors acomptes d\'hôtels non remboursables).</li><li><strong>Entre 15 et 30 jours :</strong> Remboursement de 50% du montant total.</li><li><strong>Moins de 15 jours :</strong> Aucun remboursement en raison des engagements fermes avec nos chauffeurs et riads partenaires.</li><li><strong>Report Gratuit :</strong> En cas de force majeure, votre circuit peut être reporté sans frais sous 12 mois.</li></ul><h2>5. Assurance Voyage</h2><p>Une assurance multirisque voyage et rapatriement est vivement recommandée pour tous nos clients.</p>',
                ],
            ],
            [
                'slug' => 'privacy-policy',
                'template' => 'legal',
                'seed' => 18,
                'en' => [
                    'banner_title' => 'Privacy Policy',
                    'banner_subtitle' => 'How Morocco Tours protects your personal information and respects your privacy rights under GDPR and international standards.',
                    'content' => '<h2>1. Information We Collect</h2><p>When you contact us, request a tailor-made proposal, or book a tour, we collect necessary personal details such as your name, email address, phone/WhatsApp number, country of residence, and travel preferences. We do not store sensitive payment card details on our servers; all payment processing is handled directly by PCI-DSS compliant providers (Stripe / PayPal).</p><h2>2. How We Use Your Data</h2><p>Your information is used strictly to communicate with you regarding your tour, coordinate private transport and boutique accommodations, process your booking confirmations, and provide 24/7 on-the-ground support while traveling in Morocco.</p><h2>3. Data Sharing & Third Parties</h2><p>We do not sell, rent, or trade your personal data to advertisers. We share only necessary details (such as names and dietary preferences) with local Moroccan service partners (hotels, licensed driver-guides, and local excursion operators) solely to deliver your contracted itinerary.</p><h2>4. Data Retention & Security</h2><p>We implement industry-standard encryption, SSL transmission, and strict access controls to safeguard your data against unauthorized access, loss, or alteration.</p><h2>5. Your Rights (GDPR & Privacy)</h2><p>You have the right to request access to the personal data we hold about you, request corrections, or ask for complete deletion of your records. To exercise these rights, simply email our data protection team via our contact page.</p>',
                ],
                'fr' => [
                    'banner_title' => 'Politique de Confidentialité',
                    'banner_subtitle' => 'Comment nous protégeons vos données personnelles dans le respect des normes RGPD et des standards internationaux.',
                    'content' => '<h2>1. Données Collectées</h2><p>Nous collectons uniquement les informations nécessaires au traitement de vos demandes de devis et réservations de circuits (nom, email, téléphone, préférences de voyage). Les paiements sont sécurisés par Stripe et PayPal sans stockage de vos coordonnées bancaires sur nos serveurs.</p><h2>2. Utilisation des Données</h2><p>Vos données sont exclusivement utilisées pour organiser vos prestations de voyage au Maroc et assurer votre assistance 24/7.</p><h2>3. Partage d\'Informations</h2><p>Nous ne vendons aucune donnée personnelle. Seules les informations strictement nécessaires sont transmises à nos prestataires locaux (riads, chauffeurs agréés).</p><h2>4. Vos Droits</h2><p>Conformément au RGPD, vous disposez d\'un droit d\'accès, de rectification et de suppression de vos données sur simple demande.</p>',
                ],
            ],
        ];

        foreach ($pages as $p) {
            $banner = $imgGen->createScenicWebp('banners', [22, 42, 74], [228, 128, 60], [105, 62, 44], [198, 118, 52], 2560, 700, true, $p['seed'], 'morocco-travel-page-'.$p['slug'], 92);
            $secondaryImg = null;
            if ($p['slug'] === 'about-us') {
                $secondaryImg = $imgGen->createScenicWebp('banners', [35, 60, 95], [240, 155, 75], [115, 70, 50], [210, 130, 60], 1200, 900, true, 88, 'morocco-travel-page-about-us-story');
            }

            $page = Page::query()->updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'template' => $p['template'],
                    'banner_image' => $banner['path'],
                    'banner_width' => $banner['width'],
                    'banner_height' => $banner['height'],
                    'secondary_image' => $secondaryImg['path'] ?? null,
                    'secondary_width' => $secondaryImg['width'] ?? null,
                    'secondary_height' => $secondaryImg['height'] ?? null,
                    'is_active' => true,
                ],
            );

            $pageExtra = TranslationsData::pageExtraLocales()[$p['slug']] ?? [];
            foreach (['en', 'fr', 'es', 'de', 'it', 'pt'] as $loc) {
                $payload = $p[$loc] ?? $pageExtra[$loc] ?? null;
                if ($payload === null) {
                    continue;
                }
                $page->translations()->updateOrCreate(
                    ['locale' => $loc],
                    $payload,
                );
                $page->seoMetas()->updateOrCreate(
                    ['locale' => $loc],
                    [
                        'focus_keyphrase' => $p['slug'] === 'tours' ? 'Morocco Tours' : $payload['banner_title'],
                        'meta_title' => mb_substr($payload['banner_title'].' | Atlas & Sahara', 0, 60),
                        'meta_description' => mb_substr($payload['banner_subtitle'], 0, 155),
                        'og_image' => $banner['path'],
                        'og_image_width' => $banner['width'],
                        'og_image_height' => $banner['height'],
                    ],
                );
            }
        }
    }

    private function seedHomepageSections(SampleImageGenerator $imgGen): void
    {
        $customImg = $imgGen->createScenicWebp('sections', [28, 52, 84], [240, 165, 86], [116, 72, 46], [206, 134, 62], 1200, 800, true, 21);

        $sections = [
            ['hero_slider', 'builtin', 'dark', null, 1, ['title' => 'Hero Slider', 'subtitle' => '', 'content' => '', 'cta_text' => '', 'cta_url' => ''], ['title' => 'Hero Slider', 'subtitle' => '', 'content' => '', 'cta_text' => '', 'cta_url' => '']],
            ['quick_search', 'builtin', 'white', null, 2, ['title' => 'Find Your Morocco Adventure', 'subtitle' => 'Search private tours by destination, duration, or travel style', 'content' => '', 'cta_text' => 'Search Tours', 'cta_url' => '/en/tours'], ['title' => 'Trouvez Votre Aventure au Maroc', 'subtitle' => 'Recherchez par destination, durée ou style de voyage', 'content' => '', 'cta_text' => 'Rechercher', 'cta_url' => '/fr/tours']],
            ['trip_finder_quiz', 'builtin', 'sand', null, 3, ['title' => 'Not Sure Where to Start? Take Our 30-Second Trip Finder', 'subtitle' => 'Answer 3 quick questions and get matched with your ideal Morocco itineraries.', 'content' => '', 'cta_text' => '', 'cta_url' => ''], ['title' => 'Indécis ? Faites Notre Quiz Voyage en 30 Secondes', 'subtitle' => 'Répondez à 3 questions rapides pour découvrir les circuits faits pour vous.', 'content' => '', 'cta_text' => '', 'cta_url' => '']],
            ['featured_destinations', 'builtin', 'white', null, 4, ['title' => 'Iconic Destinations & Departure Hubs', 'subtitle' => 'Start your private expedition from Marrakech, Fes, Casablanca, or Tangier.', 'content' => '', 'cta_text' => 'View All Destinations', 'cta_url' => '/en/destinations'], ['title' => 'Destinations Emblématiques & Villes de Départ', 'subtitle' => 'Démarrez votre circuit privé depuis Marrakech, Fès, Casablanca ou Tanger.', 'content' => '', 'cta_text' => 'Toutes les Destinations', 'cta_url' => '/fr/destinations']],
            ['featured_categories', 'builtin', 'sand', null, 5, ['title' => 'Browse by Travel Experience', 'subtitle' => 'Whether you have 1 day or 14 days, explore curated styles across Morocco.', 'content' => '', 'cta_text' => '', 'cta_url' => ''], ['title' => 'Explorer par Style de Voyage', 'subtitle' => 'Que vous ayez 1 jour ou 14 jours, découvrez nos thématiques phares.', 'content' => '', 'cta_text' => '', 'cta_url' => '']],
            ['popular_tours', 'builtin', 'white', null, 6, ['title' => 'Most Popular Private Morocco Tours', 'subtitle' => 'Handpicked itineraries loved by travelers from the USA, Canada, and Europe.', 'content' => '', 'cta_text' => 'Explore All Tours', 'cta_url' => '/en/tours'], ['title' => 'Circuits Privés les Plus Populaires', 'subtitle' => 'Nos itinéraires favoris plébiscités par nos voyageurs internationaux.', 'content' => '', 'cta_text' => 'Voir Tous les Circuits', 'cta_url' => '/fr/tours']],
            ['why_choose_us', 'builtin', 'dark', $customImg, 7, ['title' => 'Why Book With Local Moroccan Specialists?', 'subtitle' => 'Direct agency rates, 24/7 concierge care, and authentic cultural immersion.', 'content' => '100% Private Air-Conditioned 4x4 & Luxury Vans|Licensed Multilingual Driver-Guides|Handpicked Boutique Riads & Ensuite Desert Camps|Flexible Free Cancellation & Zero Middleman Fees', 'cta_text' => 'About Our Agency', 'cta_url' => '/en/about-us'], ['title' => 'Pourquoi Voyager Avec Nos Experts Locaux ?', 'subtitle' => 'Tarifs directs sans intermédiaire, assistance 24/7 et immersion authentique.', 'content' => '4x4 Climatisés & Vans Privés Récents|Chauffeurs-Guides Agréés Multilingues|Riads de Charme & Bivouacs de Luxe Sélectionnés|Annulation Flexible & Zéro Frais Cachés', 'cta_text' => 'Découvrir l’Agence', 'cta_url' => '/fr/about-us']],
            ['verified_reviews', 'builtin', 'sand', null, 8, ['title' => 'Verified Reviews from Fellow Travelers', 'subtitle' => 'Rated 4.9/5 across TripAdvisor & Google by guests worldwide.', 'content' => '', 'cta_text' => '', 'cta_url' => ''], ['title' => 'Avis Vérifiés de Nos Voyageurs', 'subtitle' => 'Noté 4.9/5 sur TripAdvisor et Google par nos clients du monde entier.', 'content' => '', 'cta_text' => '', 'cta_url' => '']],
            ['latest_blog', 'builtin', 'white', null, 9, ['title' => 'Morocco Travel Journal & Planning Tips', 'subtitle' => 'Insider stories, packing advice, and seasonal recommendations.', 'content' => '', 'cta_text' => 'Read Travel Blog', 'cta_url' => '/en/blog'], ['title' => 'Journal de Voyage & Conseils Maroc', 'subtitle' => 'Récits, conseils pratiques et recommandations saisonnières.', 'content' => '', 'cta_text' => 'Lire le Blog', 'cta_url' => '/fr/blog']],
            ['cta_banner', 'builtin', 'primary', null, 10, ['title' => 'Ready for Your Custom Moroccan Expedition?', 'subtitle' => 'Tell us your dream itinerary and receive a personalized quote within 24 hours.', 'content' => '', 'cta_text' => 'Design My Tailor-Made Trip', 'cta_url' => '/en/tailor-made'], ['title' => 'Prêt Pour Votre Expédition Sur Mesure au Maroc ?', 'subtitle' => 'Partagez vos envies et recevez un devis personnalisé sous 24 heures.', 'content' => '', 'cta_text' => 'Créer Mon Voyage', 'cta_url' => '/fr/tailor-made']],
        ];

        $sectionsExtra = TranslationsData::homepageSectionExtraLocales();
        foreach ($sections as [$key, $type, $bg, $img, $order, $en, $fr]) {
            $section = HomepageSection::query()->updateOrCreate(
                ['section_key' => $key],
                [
                    'type' => $type,
                    'background_style' => $bg,
                    'image_path' => $img['path'] ?? null,
                    'image_width' => $img['width'] ?? null,
                    'image_height' => $img['height'] ?? null,
                    'sort_order' => $order,
                    'is_active' => true,
                ],
            );
            $section->translations()->updateOrCreate(['locale' => 'en'], $en);
            $section->translations()->updateOrCreate(['locale' => 'fr'], $fr);
            foreach (['es', 'de', 'it', 'pt'] as $loc) {
                if (isset($sectionsExtra[$key][$loc])) {
                    $section->translations()->updateOrCreate(['locale' => $loc], $sectionsExtra[$key][$loc]);
                }
            }
        }
    }

    /**
     * @return array<string, Destination>
     */
    private function seedDestinations(SampleImageGenerator $imgGen): array
    {
        $items = [
            'marrakech' => [
                'lat' => 31.6295, 'lng' => -7.9811, 'styles' => ['imperial_cities', 'mix', 'desert'], 'seed' => 31,
                'en' => ['name' => 'Marrakech', 'tagline' => 'The Red City of Palaces, Souks & Desert Gateways', 'description' => '<p>Marrakech blends centuries-old medina energy with serene courtyard riads, ornate Bahia Palace, Jemaa el-Fnaa square, and direct routes across the High Atlas to the Sahara.</p>', 'highlights' => ['Jemaa el-Fnaa Sunset & Street Food', 'Majorelle Garden & YSL Museum', 'Gateway to High Atlas & Erg Chebbi'], 'best_time' => 'March–May & September–November'],
                'fr' => ['name' => 'Marrakech', 'tagline' => 'La Ville Ocre des Palais, Souks et Portes du Désert', 'description' => '<p>Marrakech mêle l’effervescence de sa médina millénaire au calme de ses riads, le palais de la Bahia, la place Jemaa el-Fna et les routes du Haut Atlas vers le Sahara.</p>', 'highlights' => ['Coucher de soleil à Jemaa el-Fna', 'Jardin Majorelle & Musée YSL', 'Porte d’entrée vers le Haut Atlas et le Sahara'], 'best_time' => 'Mars–Mai & Septembre–Novembre'],
            ],
            'fes' => [
                'lat' => 34.0181, 'lng' => -5.0078, 'styles' => ['imperial_cities', 'mix'], 'seed' => 32,
                'en' => ['name' => 'Fes', 'tagline' => 'Morocco’s Spiritual Capital & Living Medieval Medina', 'description' => '<p>Step back a thousand years inside UNESCO-listed Fes el-Bali, home to the world’s oldest university, iconic Chouara tanneries, and exquisite zellij craftsmanship.</p>', 'highlights' => ['Chouara Leather Tanneries', 'Al Quaraouiyine & Bou Inania Madrasa', 'Artisan Pottery & Medina Labyrinth'], 'best_time' => 'April–June & September–November'],
                'fr' => ['name' => 'Fès', 'tagline' => 'Capitale Spirituelle & Médina Médiévale Vivante', 'description' => '<p>Remontez le temps à Fès el-Bali, classée à l’UNESCO, célèbre pour sa plus ancienne université au monde, les tanneries Chouara et son artisanat d’art.</p>', 'highlights' => ['Tanneries de cuir Chouara', 'Médersa Bou Inania & Al Quaraouiyine', 'Artisanat de céramique et zellige'], 'best_time' => 'Avril–Juin & Septembre–Novembre'],
            ],
            'merzouga' => [
                'lat' => 31.0802, 'lng' => -4.0134, 'styles' => ['desert', 'mix'], 'seed' => 33,
                'en' => ['name' => 'Merzouga', 'tagline' => 'Golden Erg Chebbi Dunes & Luxury Sahara Camps', 'description' => '<p>Merzouga sits beside the towering 150-meter amber dunes of Erg Chebbi. Ride camels at golden hour, sandboard down soft ridges, and dine under Milky Way skies.</p>', 'highlights' => ['Sunset Camel Trek on Erg Chebbi', 'Luxury Private Desert Camp', 'Gnawa Music in Khamlia Village'], 'best_time' => 'October–April'],
                'fr' => ['name' => 'Merzouga', 'tagline' => 'Dunes Dorées d’Erg Chebbi & Camps de Luxe', 'description' => '<p>Merzouga borde les dunes géantes d’Erg Chebbi. Profitez d’une balade à dos de dromadaire au coucher du soleil et d’une nuit en bivouac de luxe sous la Voie lactée.</p>', 'highlights' => ['Méharée au coucher du soleil', 'Bivouac privé tout confort', 'Musique Gnawa à Khamlia'], 'best_time' => 'Octobre–Avril'],
            ],
            'casablanca' => [
                'lat' => 33.5731, 'lng' => -7.5898, 'styles' => ['imperial_cities', 'mix'], 'seed' => 34,
                'en' => ['name' => 'Casablanca', 'tagline' => 'Atlantic Gateway & Architectural Marvel Hassan II Mosque', 'description' => '<p>Morocco’s premier international arrival hub blends Art Deco boulevards with the dramatic oceanfront Hassan II Mosque, making it the ideal start for grand circuits.</p>', 'highlights' => ['Hassan II Mosque Overlooking the Atlantic', 'Habous Quarter & Corniche', 'Seamless Airport VIP Transfers'], 'best_time' => 'Year-Round'],
                'fr' => ['name' => 'Casablanca', 'tagline' => 'Porte Atlantique & Grande Mosquée Hassan II', 'description' => '<p>Principal hub aérien international, Casablanca séduit par ses avenues Art déco et l’impressionnante Mosquée Hassan II bâtie face à l’océan Atlantique.</p>', 'highlights' => ['Mosquée Hassan II face à l’océan', 'Quartier des Habous & Corniche', 'Accueil VIP aéroport'], 'best_time' => 'Toute l’année'],
            ],
            'chefchaouen' => [
                'lat' => 35.1688, 'lng' => -5.2636, 'styles' => ['mountains', 'imperial_cities', 'mix'], 'seed' => 35,
                'en' => ['name' => 'Chefchaouen', 'tagline' => 'The Enchanting Blue Pearl of the Rif Mountains', 'description' => '<p>Tucked high in the Rif Mountains, Chefchaouen’s powdery-blue alleys, artisan weaving studios, and panoramic Spanish Mosque sunset viewpoints captivate every traveler.</p>', 'highlights' => ['Blue-Washed Medina Alleyways', 'Spanish Mosque Sunset Panorama', 'Ras El Maa & Akchour Waterfalls'], 'best_time' => 'March–June & September–October'],
                'fr' => ['name' => 'Chefchaouen', 'tagline' => 'La Perle Bleue des Montagnes du Rif', 'description' => '<p>Nichée dans le Rif, Chefchaouen charme par ses ruelles bleu azur, ses ateliers de tissage et son panorama au coucher du soleil depuis la mosquée espagnole.</p>', 'highlights' => ['Ruelles bleues photogéniques', 'Panorama Mosquée Espagnole', 'Sources Ras El Maa & Akchour'], 'best_time' => 'Mars–Juin & Septembre–Octobre'],
            ],
            'tangier' => [
                'lat' => 35.7595, 'lng' => -5.8340, 'styles' => ['imperial_cities', 'mix'], 'seed' => 36,
                'en' => ['name' => 'Tangier', 'tagline' => 'Where the Mediterranean Meets the Atlantic', 'description' => '<p>Just a short ferry across from Spain, Tangier offers sunlit Kasbah viewpoints, Caves of Hercules, Cap Spartel, and effortless access to Chefchaouen and Fes.</p>', 'highlights' => ['Cap Spartel & Caves of Hercules', 'Kasbah Museum & Medina', 'Direct Ferry Pickups from Tarifa'], 'best_time' => 'April–October'],
                'fr' => ['name' => 'Tanger', 'tagline' => 'Là où la Méditerranée Rencontre l’Atlantique', 'description' => '<p>À deux pas de l’Espagne, Tanger séduit par sa Kasbah panoramique, les Grottes d’Hercule, le Cap Spartel et l’accès direct vers Chefchaouen et Fès.</p>', 'highlights' => ['Cap Spartel & Grottes d’Hercule', 'Musée de la Kasbah', 'Accueil direct port et ferry'], 'best_time' => 'Avril–Octobre'],
            ],
        ];

        $result = [];
        $order = 1;
        foreach ($items as $slug => $data) {
            $img = $imgGen->createScenicWebp('destinations', [20 + $order * 4, 54, 96], [236, 146, 74], [98, 66, 52], [198, 124, 58], 1200, 800, true, $data['seed'], 'destination-morocco-'.$slug);
            $dest = Destination::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'image_path' => $img['path'],
                    'image_width' => $img['width'],
                    'image_height' => $img['height'],
                    'travel_styles' => $data['styles'],
                    'latitude' => $data['lat'],
                    'longitude' => $data['lng'],
                    'is_featured' => true,
                    'is_active' => true,
                    'sort_order' => $order++,
                ],
            );

            $destExtra = TranslationsData::destinationExtraLocales()[$slug] ?? [];
            foreach (['en', 'fr', 'es', 'de', 'it', 'pt'] as $loc) {
                $payload = $data[$loc] ?? $destExtra[$loc] ?? null;
                if ($payload === null) {
                    continue;
                }
                $dest->translations()->updateOrCreate(['locale' => $loc], $payload);
                $dest->seoMetas()->updateOrCreate(
                    ['locale' => $loc],
                    [
                        'focus_keyphrase' => mb_substr($payload['name'], 0, 58),
                        'meta_title' => mb_substr($payload['name'].' Tours & Guide | Atlas & Sahara', 0, 60),
                        'meta_description' => mb_substr($payload['tagline'], 0, 155),
                        'og_image' => $img['path'],
                        'og_image_width' => $img['width'],
                        'og_image_height' => $img['height'],
                    ],
                );
            }

            $result[$slug] = $dest;
        }

        return $result;
    }

    /**
     * @return array<string, Category>
     */
    private function seedCategories(SampleImageGenerator $imgGen): array
    {
        $cats = [
            'desert-tours' => [
                'seed' => 41,
                'en' => ['name' => 'Desert Tours', 'description' => 'Multi-day 4x4 journeys to Erg Chebbi and Zagora with luxury camp stays.'],
                'fr' => ['name' => 'Circuits Désert', 'description' => 'Expéditions en 4x4 vers Erg Chebbi et Zagora avec nuits en bivouac de luxe.'],
            ],
            'extended-tours' => [
                'seed' => 42,
                'en' => ['name' => 'Extended Tours', 'description' => 'Comprehensive 7 to 14-day grand Morocco circuits across mountains, coast, and desert.'],
                'fr' => ['name' => 'Grands Circuits', 'description' => 'Itinéraires complets de 7 à 14 jours à travers montagnes, océan et désert.'],
            ],
            'imperial-cities' => [
                'seed' => 43,
                'en' => ['name' => 'Imperial Cities', 'description' => 'Deep cultural immersion in Marrakech, Fes, Meknes, and Rabat with expert historians.'],
                'fr' => ['name' => 'Villes Impériales', 'description' => 'Immersion culturelle à Marrakech, Fès, Meknès et Rabat avec guides conférenciers.'],
            ],
            'day-trips' => [
                'seed' => 44,
                'en' => ['name' => 'Day Trips', 'description' => 'Full-day private escapes to the High Atlas, Essaouira, Ouzoud Falls, and Agafay.'],
                'fr' => ['name' => 'Excursions Journée', 'description' => 'Évasions privées d’une journée dans le Haut Atlas, Essaouira, Ouzoud et Agafay.'],
            ],
        ];

        $result = [];
        $order = 1;
        foreach ($cats as $slug => $data) {
            $img = $imgGen->createScenicWebp('categories', [35, 62, 102], [244, 158, 76], [110, 74, 48], [208, 130, 62], 800, 600, true, $data['seed'], 'category-morocco-'.$slug);
            $cat = Category::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'image_path' => $img['path'],
                    'image_width' => $img['width'],
                    'image_height' => $img['height'],
                    'show_in_header' => false,
                    'sort_order' => $order++,
                    'is_active' => true,
                ],
            );

            $catExtra = TranslationsData::categoryExtraLocales()[$slug] ?? [];
            foreach (['en', 'fr', 'es', 'de', 'it', 'pt'] as $loc) {
                $payload = $data[$loc] ?? $catExtra[$loc] ?? null;
                if ($payload !== null) {
                    $cat->translations()->updateOrCreate(['locale' => $loc], $payload);
                }
            }
            $result[$slug] = $cat;
        }

        return $result;
    }

    /**
     * @param  array<string, Destination>  $destinations
     * @param  array<string, Category>  $categories
     * @return array<int, Tour>
     */
    private function seedTours(SampleImageGenerator $imgGen, array $destinations, array $categories): array
    {
        $toursData = [
            [
                'slug' => '3-day-marrakech-to-merzouga-sahara-desert-tour',
                'category' => 'desert-tours',
                'departure' => 'marrakech',
                'visited' => ['marrakech', 'merzouga'],
                'duration_days' => 3,
                'duration_nights' => 2,
                'travel_styles' => ['desert', 'mix'],
                'group_types' => ['couple', 'family', 'friends', 'solo'],
                'max_group_size' => 12,
                'base_price_usd' => 390.00,
                'booking_mode' => 'both',
                'is_featured' => true,
                'is_popular' => true,
                'rating_avg' => 4.95,
                'review_count' => 128,
                'seed' => 51,
                'en' => [
                    'title' => '3-Day Marrakech to Merzouga Sahara Desert Luxury Tour',
                    'subtitle' => 'Cross the High Atlas, explore Ait Benhaddou, Dades Valley & ride camels into Erg Chebbi dunes.',
                    'overview' => '<p>Our signature 3-day private Sahara tour takes you from vibrant Marrakech over the dramatic Tizi n’Tichka pass to UNESCO-protected Ait Benhaddou Kasbah, through lush Dades & Todra Gorges, and deep into the golden dunes of Erg Chebbi in Merzouga.</p>',
                    'highlights' => ['Private 4x4 Toyota Prado with English-speaking driver', 'UNESCO Ait Benhaddou & Ouarzazate Atlas Studios', 'Sunset camel trek & luxury ensuite desert camp', 'Spectacular Todra Gorge & Dades Valley canyons'],
                    'included' => ['Private air-conditioned 4x4 vehicle & fuel', 'English/French speaking local driver-guide', '1 night boutique Dades Valley Kasbah (dinner & breakfast)', '1 night Luxury Sahara Camp with private bathroom', 'Camel trek at sunset & sunrise', 'Sandboarding in Erg Chebbi'],
                    'excluded' => ['Lunches & beverages', 'Local monument entrance fees (~$15)', 'Tips & personal expenses'],
                    'best_time_to_visit' => 'March–May & September–November (Mild desert days, clear starry nights)',
                    'expected_temperature' => '22°C – 28°C (72°F – 82°F) daytime / 8°C – 14°C nights',
                    'quick_packing_tip' => 'Bring a light scarf for desert winds, sunglasses, comfortable walking shoes, and a warm fleece layer for starry Sahara evenings.',
                    'departure_info' => 'Daily private departure at 8:00 AM from your Marrakech riad or airport.',
                ],
                'fr' => [
                    'title' => 'Circuit Désert 3 Jours Marrakech à Merzouga en Bivouac de Luxe',
                    'subtitle' => 'Traversez le Haut Atlas, visitez Aït Benhaddou, la vallée du Dadès et les dunes d’Erg Chebbi.',
                    'overview' => '<p>Notre circuit privé emblématique de 3 jours vous mène de Marrakech à travers le col du Tizi n’Tichka jusqu’à la kasbah UNESCO d’Aït Benhaddou, les gorges du Dadès et Todra, puis au cœur des dunes dorées de Merzouga.</p>',
                    'highlights' => ['4x4 Toyota Prado privé avec chauffeur francophone', 'Kasbah d’Aït Benhaddou classée UNESCO', 'Méharée à dos de dromadaire & bivouac de luxe', 'Gorges spectaculaires du Todra et du Dadès'],
                    'included' => ['Véhicule 4x4 privé climatisé et carburant', 'Chauffeur-guide local francophone/anglophone', '1 nuit en kasbah de charme (dîner & petit-déjeuner)', '1 nuit en bivouac de luxe avec salle de bain privée', 'Balade à dromadaire au coucher & lever du soleil'],
                    'excluded' => ['Déjeuners et boissons', 'Droits d’entrée aux monuments', 'Pourboires et dépenses personnelles'],
                    'best_time_to_visit' => 'Mars–Mai & Septembre–Novembre (Journées douces, nuits étoilées)',
                    'expected_temperature' => '22°C – 28°C le jour / 8°C – 14°C la nuit',
                    'quick_packing_tip' => 'Prévoyez un chèche ou foulard, des lunettes de soleil, des chaussures confortables et une polaire pour les soirées fraîches dans le désert.',
                    'departure_info' => 'Départ privé quotidien à 8h00 depuis votre riad ou hôtel à Marrakech.',
                ],
                'itineraries' => [
                    ['day' => 1, 'en' => ['title' => 'Marrakech – High Atlas – Ait Benhaddou – Dades Valley', 'description' => 'Depart Marrakech at 8:00 AM, ascending the Tizi n’Tichka pass (2,260m). Stop for guided exploration of the fortified clay village of Ait Benhaddou before continuing through Ouarzazate and the Valley of Roses to Dades Gorge.', 'overnight' => 'Boutique Kasbah in Dades Valley', 'meals' => 'Dinner & Breakfast'], 'fr' => ['title' => 'Marrakech – Haut Atlas – Aït Benhaddou – Vallée du Dadès', 'description' => 'Départ à 8h00 par le col du Tizi n’Tichka (2260m). Visite guidée du ksar d’Aït Benhaddou puis route via Ouarzazate et la vallée des Roses jusqu’aux gorges du Dadès.', 'overnight' => 'Kasbah de charme dans le Dadès', 'meals' => 'Dîner & Petit-déjeuner']],
                    ['day' => 2, 'en' => ['title' => 'Dades Valley – Todra Gorge – Merzouga Erg Chebbi Dunes', 'description' => 'Walk beneath 300-meter limestone cliffs in Todra Gorge, pass ancient desert oases, and reach Merzouga by afternoon. Mount your camel for a sunset caravan across Erg Chebbi to your luxury desert camp with Berber drumming around the campfire.', 'overnight' => 'Luxury Ensuite Desert Camp', 'meals' => 'Breakfast & Dinner'], 'fr' => ['title' => 'Vallée du Dadès – Gorges du Todra – Dunes de Merzouga', 'description' => 'Balade au pied des falaises de 300m des gorges du Todra puis route vers Merzouga. Randonnée à dromadaire au coucher du soleil jusqu’à votre camp de luxe avec musique berbère autour du feu.', 'overnight' => 'Bivouac de luxe tout confort', 'meals' => 'Petit-déjeuner & Dîner']],
                    ['day' => 3, 'en' => ['title' => 'Merzouga Sunrise – Draa Valley – Marrakech', 'description' => 'Wake early for a golden Sahara sunrise over the dunes. Enjoy breakfast at camp before returning via Alnif, N’Kob oasis, and the Anti-Atlas Mountains back to Marrakech by evening.', 'overnight' => 'Drop-off at your Marrakech Riad', 'meals' => 'Breakfast'], 'fr' => ['title' => 'Lever de Soleil à Merzouga – Vallée du Drâa – Marrakech', 'description' => 'Réveil matinal pour admirer le lever du soleil sur les dunes. Petit-déjeuner au camp puis retour via Alnif, N’Kob et l’Anti-Atlas jusqu’à Marrakech en soirée.', 'overnight' => 'Retour à votre Riad à Marrakech', 'meals' => 'Petit-déjeuner']],
                ],
                'route' => [
                    ['Marrakech', 31.6295, -7.9811, 'Departure from your Marrakech Riad'],
                    ['Tizi n’Tichka Pass', 31.2875, -7.3789, 'High Atlas mountain pass (2,260m)'],
                    ['Ait Benhaddou', 31.0470, -7.1319, 'UNESCO fortified earthen Kasbah'],
                    ['Dades Valley', 31.4525, -5.9756, 'Overnight stop among red rock canyons'],
                    ['Todra Gorge', 31.5892, -5.5964, '300m sheer canyon walls & oasis walk'],
                    ['Merzouga (Erg Chebbi)', 31.0802, -4.0134, 'Sunset camel trek & luxury Sahara camp'],
                ],
                'faqs' => [
                    ['en' => ['question' => 'Is the Sahara desert camp private with an ensuite bathroom?', 'answer' => 'Yes! Our luxury desert tents feature real king or twin beds, private en-suite hot showers, flush toilets, electricity, and warm Moroccan hospitality.'], 'fr' => ['question' => 'Les tentes du bivouac disposent-elles d’une salle de bain privée ?', 'answer' => 'Oui ! Nos tentes de luxe sont équipées de vrais lits, douche chaude privée, toilettes, électricité et linge de maison de qualité.']],
                    ['en' => ['question' => 'Can we take a 4x4 instead of riding camels to the camp?', 'answer' => 'Absolutely. If anyone in your group prefers not to ride a camel, our 4x4 transfers you directly to the camp at no extra cost.'], 'fr' => ['question' => 'Peut-on rejoindre le camp en 4x4 plutôt qu’à dromadaire ?', 'answer' => 'Tout à fait, notre 4x4 peut vous transférer directement au camp sans aucun supplément.']],
                ],
                'tiers' => [
                    [1, 1, 650, 'Solo Private'],
                    [2, 3, 420, '2–3 Travelers'],
                    [4, 6, 360, '4–6 Travelers'],
                    [7, 12, 310, '7+ Group'],
                ],
            ],
            [
                'slug' => '4-day-marrakech-to-fes-desert-expedition',
                'category' => 'desert-tours',
                'departure' => 'marrakech',
                'visited' => ['marrakech', 'merzouga', 'fes'],
                'duration_days' => 4,
                'duration_nights' => 3,
                'travel_styles' => ['desert', 'imperial_cities', 'mix'],
                'group_types' => ['couple', 'family', 'friends'],
                'max_group_size' => 10,
                'base_price_usd' => 540.00,
                'booking_mode' => 'both',
                'is_featured' => true,
                'is_popular' => true,
                'rating_avg' => 4.98,
                'review_count' => 94,
                'seed' => 52,
                'en' => [
                    'title' => '4-Day Marrakech to Fes Sahara Desert & Ziz Valley Expedition',
                    'subtitle' => 'Seamless one-way journey connecting two imperial cities via Dades, Merzouga & Cedar Forests.',
                    'overview' => '<p>Travel at a relaxed pace from Marrakech to Fes with two nights in the scenic southern valleys and Sahara desert—eliminating long backtracking drives while experiencing Morocco’s most dramatic landscapes.</p>',
                    'highlights' => ['No backtracking: end directly in Fes Medina', 'Unforgettable night in Erg Chebbi luxury dunes camp', 'Midelt Cedar Forest & Barbary Macaques', 'Ifrane ("Little Switzerland") & Ziz Palm Oasis'],
                    'included' => ['Private 4x4 transport & fuel', 'Dedicated driver-guide', '3 nights accommodation (Dades, Sahara Camp, Midelt/Merzouga)', 'Daily breakfast & 3 dinners', 'Sunset camel ride'],
                    'excluded' => ['Lunches & drinks', 'Monument tickets', 'Gratuities'],
                    'best_time_to_visit' => 'February–May & September–December',
                    'expected_temperature' => '18°C – 26°C (64°F – 79°F)',
                    'quick_packing_tip' => 'Pack layers: the Middle Atlas cedar forest in Azrou can be crisp even when Marrakech and the desert are sunny.',
                    'departure_info' => 'Pick-up at 8:00 AM in Marrakech, drop-off at your Fes riad around 5:00 PM on Day 4.',
                ],
                'fr' => [
                    'title' => 'Expédition 4 Jours Marrakech à Fès via le Désert de Merzouga',
                    'subtitle' => 'Reliez deux villes impériales sans demi-tour en passant par le Dadès, le Sahara et la forêt de cèdres.',
                    'overview' => '<p>Voyagez à un rythme confortable entre Marrakech et Fès en passant par Aït Benhaddou, les gorges du Todra, les dunes d’Erg Chebbi et la vallée du Ziz.</p>',
                    'highlights' => ['Itinéraire fluide sans retour en arrière', 'Nuit magique sous les étoiles à Erg Chebbi', 'Forêt de cèdres d’Azrou et singes magots', 'Vallée du Ziz et Ifrane'],
                    'included' => ['4x4 privé et carburant', 'Chauffeur-guide francophone', '3 nuits en demi-pension (Dadès, Bivouac, Midelt)', 'Méharée à dromadaire'],
                    'excluded' => ['Déjeuners et boissons', 'Entrées monuments'],
                    'best_time_to_visit' => 'Février–Mai & Septembre–Décembre',
                    'expected_temperature' => '18°C – 26°C',
                    'quick_packing_tip' => 'Prévoyez une veste chaude pour la traversée du Moyen Atlas à Azrou et Ifrane.',
                    'departure_info' => 'Prise en charge à 8h00 à Marrakech, arrivée à votre riad à Fès vers 17h00.',
                ],
                'itineraries' => [
                    ['day' => 1, 'en' => ['title' => 'Marrakech – Ait Benhaddou – Ouarzazate – Dades Valley', 'description' => 'Cross the High Atlas Mountains with panoramic photo stops before exploring Ait Benhaddou and arriving at Dades Valley.', 'overnight' => 'Dades Gorge Riad', 'meals' => 'Dinner & Breakfast'], 'fr' => ['title' => 'Marrakech – Aït Benhaddou – Vallée du Dadès', 'description' => 'Traversée du Haut Atlas, visite d’Aït Benhaddou et nuit dans les gorges du Dadès.', 'overnight' => 'Riad Dadès', 'meals' => 'Dîner & Petit-déjeuner']],
                    ['day' => 2, 'en' => ['title' => 'Dades – Todra Gorge – Merzouga Dunes', 'description' => 'Explore Todra Canyon and continue to Merzouga for a sunset camel trek into Erg Chebbi.', 'overnight' => 'Luxury Sahara Camp', 'meals' => 'Breakfast & Dinner'], 'fr' => ['title' => 'Dadès – Gorges du Todra – Dunes de Merzouga', 'description' => 'Balade dans les gorges du Todra puis arrivée à Merzouga pour le coucher de soleil en dromadaire.', 'overnight' => 'Bivouac de luxe', 'meals' => 'Petit-déjeuner & Dîner']],
                    ['day' => 3, 'en' => ['title' => 'Merzouga – Khamlia – Ziz Valley – Midelt', 'description' => 'Watch the Sahara sunrise, visit Gnawa musicians and nomadic families, then drive north along the palm-lined Ziz Valley to Midelt.', 'overnight' => 'Kasbah Hotel Midelt', 'meals' => 'Breakfast & Dinner'], 'fr' => ['title' => 'Merzouga – Khamlia – Vallée du Ziz – Midelt', 'description' => 'Lever du soleil sur les dunes, musique Gnawa et remontée de la vallée du Ziz vers Midelt.', 'overnight' => 'Hôtel Kasbah Midelt', 'meals' => 'Petit-déjeuner & Dîner']],
                    ['day' => 4, 'en' => ['title' => 'Midelt – Azrou Cedar Forest – Ifrane – Fes', 'description' => 'Spot wild Barbary macaques in the ancient cedar forests of Azrou, stroll through alpine Ifrane, and arrive at your riad in Fes.', 'overnight' => 'Fes Riad Drop-off', 'meals' => 'Breakfast'], 'fr' => ['title' => 'Midelt – Forêt de Cèdres d’Azrou – Ifrane – Fès', 'description' => 'Rencontre avec les macaques de Barbarie dans la cédraie d’Azrou, pause à Ifrane et arrivée à Fès.', 'overnight' => 'Arrivée à Fès', 'meals' => 'Petit-déjeuner']],
                ],
                'route' => [
                    ['Marrakech', 31.6295, -7.9811, 'Start in Marrakech'],
                    ['Ait Benhaddou', 31.0470, -7.1319, 'UNESCO Kasbah visit'],
                    ['Todra Gorge', 31.5892, -5.5964, 'Canyon Oasis Walk'],
                    ['Merzouga', 31.0802, -4.0134, 'Erg Chebbi Luxury Camp'],
                    ['Ziz Valley', 31.9314, -4.4288, 'Panoramic Palm Gorge'],
                    ['Fes', 34.0181, -5.0078, 'Arrival in Fes Medina'],
                ],
                'faqs' => [
                    ['en' => ['question' => 'Can we do this tour in reverse from Fes to Marrakech?', 'answer' => 'Yes! We run this exact 4-day itinerary in both directions with identical luxury accommodations.'], 'fr' => ['question' => 'Ce circuit est-il disponible de Fès vers Marrakech ?', 'answer' => 'Oui, nous proposons exactement le même itinéraire dans le sens Fès – Marrakech.']],
                ],
                'tiers' => [
                    [1, 1, 880, 'Solo Private'],
                    [2, 3, 560, '2–3 Travelers'],
                    [4, 6, 480, '4–6 Travelers'],
                ],
            ],
            [
                'slug' => '8-day-imperial-cities-chefchaouen-sahara-grand-circuit',
                'category' => 'extended-tours',
                'departure' => 'casablanca',
                'visited' => ['casablanca', 'chefchaouen', 'fes', 'merzouga', 'marrakech'],
                'duration_days' => 8,
                'duration_nights' => 7,
                'travel_styles' => ['mix', 'imperial_cities', 'desert'],
                'group_types' => ['couple', 'family', 'friends'],
                'max_group_size' => 12,
                'base_price_usd' => 1290.00,
                'booking_mode' => 'both',
                'is_featured' => true,
                'is_popular' => true,
                'rating_avg' => 5.00,
                'review_count' => 76,
                'seed' => 53,
                'en' => [
                    'title' => '8-Day Best of Morocco: Casablanca, Chefchaouen, Fes & Sahara',
                    'subtitle' => 'The ultimate first-timer’s itinerary covering blue Chefchaouen, imperial medinas & Sahara dunes.',
                    'overview' => '<p>Designed specifically for travelers arriving from North America and Europe, this 8-day private grand circuit seamlessly links Casablanca, Rabat, Chefchaouen, Roman Volubilis, Fes, the Sahara Desert, and Marrakech.</p>',
                    'highlights' => ['Hassan II Mosque in Casablanca & Rabat Oudayas', 'Blue Pearl Chefchaouen overnight stay', 'Guided historical walks in Fes & Marrakech', 'Sunset camel trek & luxury Erg Chebbi tent'],
                    'included' => ['Airport arrival & departure transfers', 'Private luxury vehicle & multilingual driver', '7 nights handpicked 4*/5* riads & desert camp', 'Official local city guides in Fes & Marrakech', 'Daily breakfasts & desert/valley dinners'],
                    'excluded' => ['International flights', 'Lunches & drinks', 'Monument admission fees'],
                    'best_time_to_visit' => 'March–June & September–November',
                    'expected_temperature' => '20°C – 29°C (68°F – 84°F)',
                    'quick_packing_tip' => 'Comfortable slip-on walking shoes are great for medinas, mosque visits, and desert camps.',
                    'departure_info' => 'Seamless pick-up from Casablanca CMN Airport or your Casablanca hotel.',
                ],
                'fr' => [
                    'title' => 'Grand Circuit Maroc 8 Jours : Casablanca, Chefchaouen, Fès & Sahara',
                    'subtitle' => 'L’itinéraire complet idéal : perle bleue du Rif, villes impériales et dunes du Sahara.',
                    'overview' => '<p>Conçu pour découvrir toutes les facettes du Maroc en une semaine : Casablanca, Rabat, Chefchaouen, Volubilis, Fès, le désert de Merzouga et Marrakech.</p>',
                    'highlights' => ['Mosquée Hassan II & Kasbah des Oudayas', 'Nuit à Chefchaouen la ville bleue', 'Visites guidées de Fès et Marrakech', 'Nuit étoilée dans le Sahara'],
                    'included' => ['Transferts aéroport inclus', 'Véhicule privé grand confort', '7 nuits en riads sélectionnés et bivouac de luxe', 'Guides locaux officiels à Fès et Marrakech'],
                    'excluded' => ['Vols internationaux', 'Déjeuners et boissons'],
                    'best_time_to_visit' => 'Mars–Juin & Septembre–Novembre',
                    'expected_temperature' => '20°C – 29°C',
                    'quick_packing_tip' => 'Prévoyez des chaussures confortables pour arpenter les ruelles des médinas.',
                    'departure_info' => 'Accueil personnalisé à l’aéroport Mohammed V de Casablanca.',
                ],
                'itineraries' => [
                    ['day' => 1, 'en' => ['title' => 'Casablanca Arrival – Rabat', 'description' => 'Airport greeting, Hassan II Mosque visit, and coastal drive to Rabat.', 'overnight' => 'Rabat Boutique Riad', 'meals' => 'Breakfast'], 'fr' => ['title' => 'Arrivée Casablanca – Rabat', 'description' => 'Accueil aéroport, visite de la Mosquée Hassan II et route vers Rabat.', 'overnight' => 'Riad Rabat', 'meals' => 'Petit-déjeuner']],
                    ['day' => 2, 'en' => ['title' => 'Rabat – Chefchaouen Blue Medina', 'description' => 'Drive into the Rif Mountains and wander the cobalt-blue alleys of Chefchaouen.', 'overnight' => 'Chefchaouen Riad', 'meals' => 'Breakfast'], 'fr' => ['title' => 'Rabat – Chefchaouen', 'description' => 'Route vers le Rif et découverte libre de la médina bleue.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Petit-déjeuner']],
                    ['day' => 3, 'en' => ['title' => 'Chefchaouen – Volubilis – Meknes – Fes', 'description' => 'Explore UNESCO Roman ruins of Volubilis and imperial Meknes en route to Fes.', 'overnight' => 'Fes Palace Riad', 'meals' => 'Breakfast'], 'fr' => ['title' => 'Chefchaouen – Volubilis – Meknès – Fès', 'description' => 'Visite des ruines romaines de Volubilis et de Meknès avant d’atteindre Fès.', 'overnight' => 'Riad Fès', 'meals' => 'Petit-déjeuner']],
                    ['day' => 4, 'en' => ['title' => 'Fes Guided Cultural Immersion', 'description' => 'Full-day private tour with a licensed historian through Fes el-Bali tanneries, madrasas, and artisan souks.', 'overnight' => 'Fes Palace Riad', 'meals' => 'Breakfast'], 'fr' => ['title' => 'Visite Guidée Complète de Fès', 'description' => 'Journée avec guide officiel au cœur des tanneries, médersas et souks de Fès.', 'overnight' => 'Riad Fès', 'meals' => 'Petit-déjeuner']],
                ],
                'route' => [
                    ['Casablanca', 33.5731, -7.5898, 'Airport welcome & Hassan II Mosque'],
                    ['Chefchaouen', 35.1688, -5.2636, 'The Blue Pearl of the Rif'],
                    ['Fes', 34.0181, -5.0078, 'Medieval Imperial Medina'],
                    ['Merzouga', 31.0802, -4.0134, 'Sahara Erg Chebbi Dunes'],
                    ['Marrakech', 31.6295, -7.9811, 'Final Imperial City & Departure'],
                ],
                'faqs' => [
                    ['en' => ['question' => 'Can this 8-day tour end back in Casablanca for our return flight?', 'answer' => 'Yes! On Day 8 we gladly transfer you from Marrakech straight to Casablanca CMN airport (2.5h highway) or Marrakech RAK airport.'], 'fr' => ['question' => 'Peut-on repartir depuis l’aéroport de Casablanca le 8ème jour ?', 'answer' => 'Oui, nous assurons le transfert autoroutier vers l’aéroport de Casablanca ou de Marrakech selon votre vol.']],
                ],
                'tiers' => [
                    [2, 3, 1290, '2–3 Travelers'],
                    [4, 6, 1090, '4–6 Travelers'],
                ],
            ],
            [
                'slug' => '1-day-high-atlas-mountains-imlil-and-berber-villages',
                'category' => 'day-trips',
                'departure' => 'marrakech',
                'visited' => ['marrakech'],
                'duration_days' => 1,
                'duration_nights' => 0,
                'travel_styles' => ['mountains', 'mix'],
                'group_types' => ['couple', 'family', 'friends', 'solo'],
                'max_group_size' => 14,
                'base_price_usd' => 95.00,
                'booking_mode' => 'both',
                'is_featured' => false,
                'is_popular' => true,
                'rating_avg' => 4.92,
                'review_count' => 142,
                'seed' => 54,
                'en' => [
                    'title' => 'High Atlas Mountains, Imlil Valley & Berber Village Day Trip',
                    'subtitle' => 'Escape the city for waterfalls, terraced walnut valleys, and a home-cooked Berber tagine.',
                    'overview' => '<p>Just 90 minutes south of Marrakech, climb into the Toubkal National Park foothills. Enjoy a gentle guided walk through scenic Berber villages, visit a local women’s argan cooperative, and savor lunch on a panoramic mountain terrace.</p>',
                    'highlights' => ['Guided hike in Imlil & Aroumd villages', 'Authentic rooftop Berber tagine lunch', 'Women’s Argan Oil Cooperative visit', 'Kik Plateau & Agafay views'],
                    'included' => ['Private roundtrip A/C transport', 'Local mountain guide in Imlil', 'Traditional Berber lunch & mint tea'],
                    'excluded' => ['Extra drinks', 'Tips'],
                    'best_time_to_visit' => 'Year-Round (Cool breeze in summer, snow-dusted peaks in winter)',
                    'expected_temperature' => '16°C – 24°C (61°F – 75°F)',
                    'quick_packing_tip' => 'Wear sneakers or trail shoes with good grip for stone mountain paths.',
                    'departure_info' => '9:00 AM pick-up from Marrakech, return around 5:00 PM.',
                ],
                'fr' => [
                    'title' => 'Excursion Journée Haut Atlas, Vallée d’Imlil & Villages Berbères',
                    'subtitle' => 'Évadez-vous face au Mont Toubkal : cascades, vallées verdoyantes et déjeuner berbère.',
                    'overview' => '<p>À seulement 1h30 de Marrakech, découvrez la vallée d’Imlil au pied du Toubkal, marchez jusqu’aux cascades avec un guide local et savourez un tajine face aux sommets.</p>',
                    'highlights' => ['Randonnée douce à Imlil et Aroumd', 'Déjeuner traditionnel chez l’habitant', 'Coopérative féminine d’huile d’argan'],
                    'included' => ['Transport privé aller-retour', 'Guide de montagne local', 'Déjeuner berbère et thé à la menthe'],
                    'excluded' => ['Boissons supplémentaires'],
                    'best_time_to_visit' => 'Toute l’année',
                    'expected_temperature' => '16°C – 24°C',
                    'quick_packing_tip' => 'Portez des baskets confortables pour les sentiers de montagne.',
                    'departure_info' => 'Départ 9h00 de Marrakech, retour vers 17h00.',
                ],
                'itineraries' => [
                    ['day' => 1, 'en' => ['title' => 'Marrakech – Tahanaout – Imlil Valley – Marrakech', 'description' => 'Scenic drive through Asni valley, guided village walk to Imlil waterfalls, rooftop Berber lunch, and return via Kik Plateau.', 'overnight' => 'Return to Marrakech', 'meals' => 'Lunch'], 'fr' => ['title' => 'Marrakech – Asni – Vallée d’Imlil – Marrakech', 'description' => 'Route panoramique par la vallée d’Asni, balade guidée jusqu’aux cascades d’Imlil, déjeuner berbère et retour par le plateau du Kik.', 'overnight' => 'Retour à Marrakech', 'meals' => 'Déjeuner']],
                ],
                'route' => [
                    ['Marrakech', 31.6295, -7.9811, 'Morning Riad pick-up'],
                    ['Asni Valley', 31.2504, -7.9830, 'Market & orchard valley'],
                    ['Imlil (Toubkal Foothills)', 31.1369, -7.9195, 'Mountain hike & Berber lunch'],
                ],
                'faqs' => [
                    ['en' => ['question' => 'Is the walk suitable for children and seniors?', 'answer' => 'Yes, the walk is 100% tailored to your pace and can be as gentle or adventurous as you wish.'], 'fr' => ['question' => 'La marche est-elle adaptée aux enfants ?', 'answer' => 'Oui, le rythme et la durée de la balade sont entièrement adaptés à votre famille.']],
                ],
                'tiers' => [
                    [1, 1, 145, 'Solo Private'],
                    [2, 4, 95, '2–4 Travelers'],
                    [5, 14, 75, '5+ Group'],
                ],
            ],
            [
                'slug' => '5-day-tangier-chefchaouen-fes-cultural-discovery',
                'category' => 'imperial-cities',
                'departure' => 'tangier',
                'visited' => ['tangier', 'chefchaouen', 'fes'],
                'duration_days' => 5,
                'duration_nights' => 4,
                'travel_styles' => ['imperial_cities', 'mountains'],
                'group_types' => ['couple', 'family', 'friends', 'solo'],
                'max_group_size' => 10,
                'base_price_usd' => 680.00,
                'booking_mode' => 'inquiry',
                'is_featured' => true,
                'is_popular' => false,
                'rating_avg' => 4.90,
                'review_count' => 48,
                'seed' => 55,
                'en' => [
                    'title' => '5-Day Northern Morocco: Tangier, Chefchaouen & Imperial Fes',
                    'subtitle' => 'Ideal for travelers arriving by ferry from Spain—discover northern coastal charm, blue alleys & Fes.',
                    'overview' => '<p>Start directly from Tangier Port or Airport and journey through the Rif Mountains to photogenic Chefchaouen, ancient Roman Volubilis, and the medieval artisan guilds of Fes.</p>',
                    'highlights' => ['Tangier Cap Spartel & Hercules Caves', '2 nights in Chefchaouen Blue Pearl', 'Guided Fes el-Bali heritage walk'],
                    'included' => ['Private luxury minivan & driver', '4 nights boutique riads with breakfast', 'Licensed Fes city guide'],
                    'excluded' => ['Lunches, dinners & flights'],
                    'best_time_to_visit' => 'April–June & September–October',
                    'expected_temperature' => '19°C – 26°C (66°F – 79°F)',
                    'quick_packing_tip' => 'Bring a camera with plenty of storage—Chefchaouen’s blue doorways are endlessly photogenic!',
                    'departure_info' => 'Direct meet & greet at Tangier Ville Port or Ibn Battouta Airport.',
                ],
                'fr' => [
                    'title' => 'Nord Marocain 5 Jours : Tanger, Chefchaouen & Fès Impériale',
                    'subtitle' => 'Idéal à l’arrivée du ferry ou de l’aéroport de Tanger : Rif bleu, Volubilis et Fès.',
                    'overview' => '<p>Un concentré de culture et de paysages du Nord entre le détroit de Gibraltar, les ruelles azur de Chefchaouen et la médina de Fès.</p>',
                    'highlights' => ['Cap Spartel & Grottes d’Hercule', 'Séjour à Chefchaouen la ville bleue', 'Visite guidée de Fès'],
                    'included' => ['Minivan privé climatisé', '4 nuits en riads avec petit-déjeuner', 'Guide officiel à Fès'],
                    'excluded' => ['Repas du midi et soir'],
                    'best_time_to_visit' => 'Avril–Juin & Septembre–Octobre',
                    'expected_temperature' => '19°C – 26°C',
                    'quick_packing_tip' => 'Prévoyez de bonnes chaussures pour les ruelles pavées de Chefchaouen.',
                    'departure_info' => 'Accueil au port de Tanger ou à l’aéroport Ibn Battouta.',
                ],
                'itineraries' => [
                    ['day' => 1, 'en' => ['title' => 'Tangier – Cap Spartel – Chefchaouen', 'description' => 'Explore Tangier’s Atlantic cape before ascending to Chefchaouen.', 'overnight' => 'Chefchaouen Riad', 'meals' => 'Breakfast'], 'fr' => ['title' => 'Tanger – Cap Spartel – Chefchaouen', 'description' => 'Découverte de Tanger puis route vers Chefchaouen.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Petit-déjeuner']],
                    ['day' => 2, 'en' => ['title' => 'Chefchaouen Discovery & Akchour', 'description' => 'Morning stroll through blue alleys and optional Akchour waterfall excursion.', 'overnight' => 'Chefchaouen Riad', 'meals' => 'Breakfast'], 'fr' => ['title' => 'Chefchaouen & Cascades d’Akchour', 'description' => 'Matinée photo dans la médina bleue et balade vers Akchour.', 'overnight' => 'Riad Chefchaouen', 'meals' => 'Petit-déjeuner']],
                    ['day' => 3, 'en' => ['title' => 'Chefchaouen – Volubilis – Fes', 'description' => 'Tour the UNESCO mosaics of Volubilis before arriving in Fes.', 'overnight' => 'Fes Riad', 'meals' => 'Breakfast'], 'fr' => ['title' => 'Chefchaouen – Volubilis – Fès', 'description' => 'Visite du site antique de Volubilis puis arrivée à Fès.', 'overnight' => 'Riad Fès', 'meals' => 'Petit-déjeuner']],
                ],
                'route' => [
                    ['Tangier', 35.7595, -5.8340, 'Port / Airport Arrival'],
                    ['Chefchaouen', 35.1688, -5.2636, 'Blue Pearl Stay'],
                    ['Volubilis', 34.0739, -5.5546, 'Roman Archaeological Site'],
                    ['Fes', 34.0181, -5.0078, 'Imperial Medina Finish'],
                ],
                'faqs' => [
                    ['en' => ['question' => 'Can you pick us up directly from the ferry from Tarifa?', 'answer' => 'Yes, our driver meets you right outside Tangier Ville Port terminal with a personalized sign.'], 'fr' => ['question' => 'Assurez-vous la prise en charge au port de Tanger Ville ?', 'answer' => 'Oui, notre chauffeur vous accueille directement à la sortie du ferry.']],
                ],
                'tiers' => [
                    [2, 4, 680, '2–4 Travelers'],
                    [5, 10, 560, '5+ Group'],
                ],
            ],
        ];

        $created = [];
        $order = 1;
        foreach ($toursData as $tData) {
            $tour = Tour::query()->updateOrCreate(
                ['slug' => $tData['slug']],
                [
                    'category_id' => $categories[$tData['category']]->id,
                    'departure_destination_id' => $destinations[$tData['departure']]->id,
                    'duration_days' => $tData['duration_days'],
                    'duration_nights' => $tData['duration_nights'],
                    'travel_styles' => $tData['travel_styles'],
                    'group_types' => $tData['group_types'],
                    'max_group_size' => $tData['max_group_size'],
                    'base_price_usd' => $tData['base_price_usd'],
                    'booking_mode' => $tData['booking_mode'],
                    'is_featured' => $tData['is_featured'],
                    'is_popular' => $tData['is_popular'],
                    'is_active' => true,
                    'sort_order' => $order++,
                    'rating_avg' => $tData['rating_avg'],
                    'review_count' => $tData['review_count'],
                ],
            );

            $visitedIds = collect($tData['visited'])->map(fn (string $s): int => $destinations[$s]->id)->all();
            $tour->destinations()->sync($visitedIds);

            $tourExtra = TranslationsData::tourExtraLocales()[$tData['slug']] ?? [];
            foreach (['en', 'fr', 'es', 'de', 'it', 'pt'] as $loc) {
                $payload = $tData[$loc] ?? $tourExtra['translations'][$loc] ?? null;
                if ($payload !== null) {
                    $tour->translations()->updateOrCreate(['locale' => $loc], $payload);
                }
            }

            if ($tour->images()->count() === 0) {
                for ($i = 0; $i < 3; $i++) {
                    $img = $imgGen->createScenicWebp(
                        'tours',
                        [24 + $i * 8, 50 + $i * 6, 92],
                        [235 - $i * 10, 140 + $i * 12, 65],
                        [112, 68, 48],
                        [204, 126, 56],
                        1920,
                        1080,
                        true,
                        $tData['seed'] + $i,
                        $tData['slug'].'-'.($i + 1),
                        88,
                    );
                    $tour->images()->create([
                        'image_path' => $img['path'],
                        'image_width' => $img['width'],
                        'image_height' => $img['height'],
                        'alt_text' => $tour->coverImageAlt('en', $i + 1),
                        'sort_order' => $i + 1,
                        'is_primary' => $i === 0,
                    ]);
                }
            } else {
                foreach ($tour->images()->orderBy('sort_order')->get() as $imgIdx => $tImg) {
                    $tImg->update(['alt_text' => $tour->coverImageAlt('en', $imgIdx + 1)]);
                }
            }

            if ($tour->itineraries()->count() === 0) {
                foreach ($tData['itineraries'] as $idx => $dayItem) {
                    $daySlug = Str::slug($dayItem['en']['title'] ?? '');
                    $dayImg = $imgGen->createScenicWebp(
                        'itineraries',
                        [30, 60, 100],
                        [230, 150, 80],
                        [95, 65, 50],
                        [190, 120, 60],
                        800,
                        500,
                        true,
                        $tData['seed'] + 20 + $idx,
                        $tData['slug'].'-day-'.$dayItem['day'].($daySlug ? '-'.$daySlug : ''),
                    );
                    $tour->itineraries()->create([
                        'day_number' => $dayItem['day'],
                        'image_path' => $dayImg['path'],
                        'image_width' => $dayImg['width'],
                        'image_height' => $dayImg['height'],
                        'sort_order' => $idx + 1,
                    ]);
                }
            }

            $dayMap = collect($tData['itineraries'])->keyBy('day');
            foreach ($tour->itineraries()->orderBy('day_number')->get() as $itin) {
                $dayItem = $dayMap->get($itin->day_number);
                foreach (['en', 'fr', 'es', 'de', 'it', 'pt'] as $loc) {
                    $payload = ($dayItem !== null && isset($dayItem[$loc]))
                        ? $dayItem[$loc]
                        : ($tourExtra['itineraries'][$itin->day_number][$loc] ?? null);
                    if ($payload !== null) {
                        $itin->translations()->updateOrCreate(['locale' => $loc], $payload);
                    }
                }
            }

            if ($tour->routePoints()->count() === 0) {
                foreach ($tData['route'] as $idx => [$stopName, $lat, $lng, $desc]) {
                    $tour->routePoints()->create([
                        'stop_name' => $stopName,
                        'latitude' => $lat,
                        'longitude' => $lng,
                        'description' => $desc,
                        'sort_order' => $idx + 1,
                    ]);
                }
            }

            if ($tour->faqs()->count() === 0) {
                foreach ($tData['faqs'] as $idx => $faqItem) {
                    $tour->faqs()->create(['sort_order' => $idx + 1]);
                }
            }

            foreach ($tour->faqs()->orderBy('sort_order')->orderBy('id')->get()->values() as $idx => $faq) {
                $faqItem = $tData['faqs'][$idx] ?? null;
                foreach (['en', 'fr', 'es', 'de', 'it', 'pt'] as $loc) {
                    $payload = ($faqItem !== null && isset($faqItem[$loc]))
                        ? $faqItem[$loc]
                        : ($tourExtra['faqs'][$idx][$loc] ?? null);
                    if ($payload !== null) {
                        $faq->translations()->updateOrCreate(['locale' => $loc], $payload);
                    }
                }
            }

            if ($tour->pricingTiers()->count() === 0) {
                foreach ($tData['tiers'] as [$min, $max, $price, $label]) {
                    $tour->pricingTiers()->create([
                        'min_people' => $min,
                        'max_people' => $max,
                        'price_per_person_usd' => $price,
                        'label' => $label,
                    ]);
                }
            }

            $primary = $tour->primaryImage();
            foreach (['en', 'fr', 'es', 'de', 'it', 'pt'] as $loc) {
                $payload = $tData[$loc] ?? $tourExtra['translations'][$loc] ?? null;
                if ($payload !== null) {
                    $tour->seoMetas()->updateOrCreate(
                        ['locale' => $loc],
                        [
                            'focus_keyphrase' => mb_substr($payload['title'], 0, 58),
                            'meta_title' => mb_substr($payload['title'], 0, 58),
                            'meta_description' => mb_substr($payload['subtitle'], 0, 155),
                            'og_image' => $primary?->image_path,
                            'og_image_width' => $primary?->image_width,
                            'og_image_height' => $primary?->image_height,
                            'enable_rating_snippet' => true,
                            'rating_value' => (float) ($tData['rating_avg'] ?? 4.9),
                            'rating_count' => (int) ($tData['review_count'] ?? 64),
                        ],
                    );
                }
            }

            $created[] = $tour;
        }

        return $created;
    }

    /**
     * @param  array<int, Tour>  $tours
     */
    private function seedReviews(array $tours): void
    {
        $reviews = [
            ['reviewer_name' => 'Sarah & Michael Bennett', 'country_name' => 'United States', 'country_flag' => 'us', 'platform' => 'tripadvisor', 'rating' => 5, 'title' => 'Once-in-a-lifetime Sahara experience!', 'comment' => 'From our Marrakech riad pick-up to stargazing in Erg Chebbi, Hassan made every detail effortless. Our luxury desert tent was spotless and the Berber music night unforgettable.', 'travel_date' => '2026-09-18'],
            ['reviewer_name' => 'Claire & Marc Tremblay', 'country_name' => 'Canada', 'country_flag' => 'ca', 'platform' => 'google', 'rating' => 5, 'title' => 'Meilleure agence locale au Maroc', 'comment' => 'Voyage sur mesure de 8 jours avec nos deux enfants. Véhicule impeccable, chauffeur attentif et riads magnifiques à Fès et Chefchaouen.', 'travel_date' => '2026-10-04'],
            ['reviewer_name' => 'Oliver & Emma Davies', 'country_name' => 'United Kingdom', 'country_flag' => 'gb', 'platform' => 'tripadvisor', 'rating' => 5, 'title' => 'Seamless Marrakech to Fes expedition', 'comment' => 'Crossing the High Atlas and waking up in Merzouga dunes was pure magic. Zero tourist traps, authentic family stops, and top-tier communication.', 'travel_date' => '2026-08-22'],
            ['reviewer_name' => 'Sophie Laurent', 'country_name' => 'France', 'country_flag' => 'fr', 'platform' => 'google', 'rating' => 5, 'title' => 'Organisation parfaite de bout en bout', 'comment' => 'Excellente communication sur WhatsApp avant le départ, guide passionné et bivouac très confortable. Je recommande à 100%.', 'travel_date' => '2026-10-12'],
        ];

        if (Review::query()->count() === 0) {
            foreach ($reviews as $idx => $r) {
                Review::query()->create(array_merge($r, [
                    'tour_id' => $tours[$idx % count($tours)]->id ?? null,
                    'is_verified' => true,
                    'is_featured' => true,
                    'is_active' => true,
                ]));
            }
        }
    }

    private function seedBlogPosts(SampleImageGenerator $imgGen): void
    {
        $posts = [
            [
                'slug' => 'best-time-to-visit-morocco-and-sahara-desert',
                'author_name' => 'Youssef El Amrani',
                'seed' => 61,
                'en' => [
                    'title' => 'Best Time to Visit Morocco & the Sahara Desert: Month-by-Month Guide',
                    'excerpt' => 'Wondering when to book your Sahara camel trek or Marrakech getaway? Here is our insider seasonal weather breakdown.',
                    'category_name' => 'Planning Guides',
                    'content' => '<p>Morocco enjoys diverse microclimates across its Atlantic coast, Atlas Mountains, and Sahara dunes. For most travelers from the USA, Canada, and Europe, <strong>spring (March–May)</strong> and <strong>autumn (September–November)</strong> deliver ideal daytime warmth without extreme summer desert heat.</p><h3>Winter in the Sahara (December–February)</h3><p>Days in Merzouga are crisp and sunny (around 18°C / 65°F), while evenings drop quickly after sunset—our luxury camp tents come with thick Berber blankets and heaters.</p>',
                ],
                'fr' => [
                    'title' => 'Quelle est la Meilleure Période pour Visiter le Maroc et le Sahara ?',
                    'excerpt' => 'Découvrez mois par mois le climat idéal entre Marrakech, l’Atlas et les dunes de Merzouga.',
                    'category_name' => 'Guides Pratiques',
                    'content' => '<p>Le Maroc offre des climats variés entre côte atlantique, montagnes de l’Atlas et désert du Sahara. Le <strong>printemps (mars à mai)</strong> et <strong>l’automne (septembre à novembre)</strong> restent les saisons reines pour profiter pleinement des circuits.</p>',
                ],
            ],
            [
                'slug' => 'what-to-pack-for-a-morocco-desert-tour',
                'author_name' => 'Nadia Benali',
                'seed' => 62,
                'en' => [
                    'title' => 'What to Pack for a Morocco Sahara Desert Tour (2026 Checklist)',
                    'excerpt' => 'Pack smart for both bustling medinas and cool desert nights with our essential Morocco packing checklist.',
                    'category_name' => 'Packing Tips',
                    'content' => '<p>Layering is the golden rule of Moroccan travel. Breathable cotton or linen keeps you comfortable under afternoon sun, while a windbreaker or fleece makes stargazing in Erg Chebbi cozy.</p><ul><li>Comfortable walking sneakers for medinas and kasbahs</li><li>Sunglasses, high-SPF sunscreen & lip balm</li><li>Light scarf (or buy a traditional Tuareg cheche in Merzouga!)</li></ul>',
                ],
                'fr' => [
                    'title' => 'Que Mettre dans sa Valise pour un Circuit dans le Désert Marocain ?',
                    'excerpt' => 'La check-list indispensable pour être à l’aise en médina comme dans les dunes du Sahara.',
                    'category_name' => 'Conseils Valise',
                    'content' => '<p>Privilégiez des vêtements légers en coton ou lin pour la journée et une polaire ou doudoune légère pour les nuits étoilées dans le désert.</p>',
                ],
            ],
            [
                'slug' => 'marrakech-vs-fes-which-imperial-city-should-you-start-from',
                'author_name' => 'Karim Tazi',
                'seed' => 63,
                'en' => [
                    'title' => 'Marrakech vs. Fes: Which Imperial City Should You Start Your Tour From?',
                    'excerpt' => 'Compare flight connections, medina vibes, and Sahara driving routes to pick the perfect starting hub.',
                    'category_name' => 'Destinations',
                    'content' => '<p>Whether you fly into Marrakech (RAK), Casablanca (CMN), or Fes (FEZ), you can connect seamlessly to the Sahara Desert. Marrakech offers chic riads and dramatic Atlas passes, while Fes immerses you in timeless medieval craftsmanship.</p>',
                ],
                'fr' => [
                    'title' => 'Marrakech ou Fès : Quelle Ville Choisir pour Démarrer Votre Circuit ?',
                    'excerpt' => 'Comparatif des vols, ambiances et temps de route vers le désert du Sahara.',
                    'category_name' => 'Destinations',
                    'content' => '<p>Marrakech séduit par ses riads élégants et l’accès rapide au Haut Atlas, tandis que Fès fascine par son authenticité médiévale intacte.</p>',
                ],
            ],
        ];

        foreach ($posts as $idx => $p) {
            $img = $imgGen->createScenicWebp('blog', [25 + $idx * 10, 55, 88], [238, 152, 74], [104, 68, 52], [198, 128, 60], 1200, 800, true, $p['seed'], 'blog-'.$p['slug']);
            $post = BlogPost::query()->updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'author_name' => $p['author_name'],
                    'image_path' => $img['path'],
                    'image_width' => $img['width'],
                    'image_height' => $img['height'],
                    'published_at' => now()->subDays(($idx + 1) * 5),
                    'is_featured' => true,
                    'is_active' => true,
                ],
            );

            $postExtra = TranslationsData::blogExtraLocales()[$p['slug']] ?? [];
            foreach (['en', 'fr', 'es', 'de', 'it', 'pt'] as $loc) {
                $payload = $p[$loc] ?? $postExtra[$loc] ?? null;
                if ($payload === null) {
                    continue;
                }
                $post->translations()->updateOrCreate(['locale' => $loc], $payload);
                $post->seoMetas()->updateOrCreate(
                    ['locale' => $loc],
                    [
                        'focus_keyphrase' => mb_substr($payload['title'], 0, 58),
                        'meta_title' => mb_substr($payload['title'], 0, 58),
                        'meta_description' => mb_substr($payload['excerpt'], 0, 155),
                        'og_image' => $img['path'],
                        'og_image_width' => $img['width'],
                        'og_image_height' => $img['height'],
                    ],
                );
            }
        }
    }

    /**
     * @param  array<int, Tour>  $tours
     */
    private function seedSampleBookings(array $tours): void
    {
        if (Booking::query()->count() === 0 && isset($tours[0])) {
            Booking::query()->create([
                'reference' => 'MT-2026-1001',
                'type' => 'tour_inquiry',
                'tour_id' => $tours[0]->id,
                'customer_name' => 'Emily Carter',
                'customer_email' => 'emily.carter@example.com',
                'customer_phone' => '+1 415 555 0198',
                'customer_country' => 'United States',
                'travel_date' => now()->addDays(45)->toDateString(),
                'adults' => 2,
                'children' => 0,
                'currency_code' => 'USD',
                'total_amount' => 840.00,
                'payment_method' => 'inquiry',
                'payment_status' => 'pending',
                'status' => 'new',
                'locale' => 'en',
                'special_requests' => 'Vegetarian dinner preference at the Sahara desert camp.',
            ]);
        }
    }
}
