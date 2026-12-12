<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SavesSeoMeta;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourImage;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TourController extends Controller
{
    use SavesSeoMeta;

    public function index(): View
    {
        $tours = Tour::query()
            ->with(['translations', 'category.translations', 'departureDestination.translations', 'images'])
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.tours.index', ['tours' => $tours]);
    }

    public function create(): View
    {
        return view('admin.tours.form', [
            'tour' => new Tour(),
            'categories' => Category::query()->with('translations')->orderBy('sort_order')->get(),
            'destinations' => Destination::query()->with('translations')->orderBy('sort_order')->get(),
            'languages' => site_cache()->languages(),
        ]);
    }

    public function store(Request $request, ImageOptimizationService $imageService): RedirectResponse
    {
        $tour = $this->persist(new Tour(), $request, $imageService);

        return redirect()->route('admin.tours.edit', $tour)->with('success', 'Tour created and all images converted to WebP.');
    }

    public function edit(Tour $tour): View
    {
        $tour->load([
            'translations',
            'images',
            'destinations',
            'itineraries.translations',
            'faqs.translations',
            'routePoints',
            'pricingTiers',
            'seoMetas',
        ]);

        return view('admin.tours.form', [
            'tour' => $tour,
            'categories' => Category::query()->with('translations')->orderBy('sort_order')->get(),
            'destinations' => Destination::query()->with('translations')->orderBy('sort_order')->get(),
            'languages' => site_cache()->languages(),
        ]);
    }

    public function update(Request $request, Tour $tour, ImageOptimizationService $imageService): RedirectResponse
    {
        $this->persist($tour, $request, $imageService);

        return redirect()->route('admin.tours.edit', $tour)->with('success', 'Tour updated successfully.');
    }

    public function destroy(Tour $tour, ImageOptimizationService $imageService): RedirectResponse
    {
        foreach ($tour->images as $img) {
            $imageService->deleteImage($img->image_path);
        }
        foreach ($tour->itineraries as $itin) {
            $imageService->deleteImage($itin->image_path);
        }
        $tour->delete();

        return redirect()->route('admin.tours.index')->with('success', 'Tour deleted.');
    }

    public function destroyImage(TourImage $tourImage, ImageOptimizationService $imageService): RedirectResponse
    {
        $imageService->deleteImage($tourImage->image_path);
        $tourImage->delete();

        return back()->with('success', 'Gallery image removed.');
    }

    private function persist(Tour $tour, Request $request, ImageOptimizationService $imageService): Tour
    {
        $enTitle = $request->input('translations.en.title') ?: 'morocco-tour';
        $slugInput = trim((string) $request->input('slug', ''));
        $slug = Str::slug($slugInput !== '' ? $slugInput : $enTitle);

        $request->validate([
            'duration_days' => ['required', 'integer', 'min:1', 'max:60'],
            'duration_nights' => ['required', 'integer', 'min:0', 'max:60'],
            'max_group_size' => ['required', 'integer', 'min:1', 'max:100'],
            'base_price_usd' => ['required', 'numeric', 'min:0'],
            'booking_mode' => ['required', 'in:inquiry,inquiry_only,payment,online_payment,both'],
            'gallery.*' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:8192'],
        ]);

        $rawBookingMode = (string) $request->input('booking_mode', 'both');
        $normalizedBookingMode = match ($rawBookingMode) {
            'inquiry', 'inquiry_only' => 'inquiry_only',
            'payment', 'online_payment' => 'online_payment',
            default => 'both',
        };

        $tour->fill([
            'slug' => $slug,
            'category_id' => $request->input('category_id') ?: null,
            'departure_destination_id' => $request->input('departure_destination_id') ?: null,
            'duration_days' => (int) $request->input('duration_days', 1),
            'duration_nights' => (int) $request->input('duration_nights', 0),
            'travel_styles' => $request->input('travel_styles', []),
            'group_types' => $request->input('group_types', []),
            'max_group_size' => (int) $request->input('max_group_size', 12),
            'base_price_usd' => (float) $request->input('base_price_usd', 0),
            'booking_mode' => $normalizedBookingMode,
            'is_featured' => $request->boolean('is_featured'),
            'is_popular' => $request->boolean('is_popular'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) $request->input('sort_order', 0),
        ]);
        $tour->save();

        $tour->destinations()->sync($request->input('visited_destinations', []));

        // Translations
        $languages = site_cache()->languages();
        $translations = $request->input('translations', []);
        foreach ($languages as $lang) {
            $data = $translations[$lang->code] ?? [];
            $toLines = fn (?string $val): array => array_values(array_filter(array_map('trim', explode("\n", (string) $val))));

            $tour->translations()->updateOrCreate(
                ['locale' => $lang->code],
                [
                    'title' => (string) ($data['title'] ?? $enTitle),
                    'subtitle' => $data['subtitle'] ?? null,
                    'overview' => $data['overview'] ?? null,
                    'highlights' => $toLines($data['highlights_text'] ?? ''),
                    'included' => $toLines($data['included_text'] ?? ''),
                    'excluded' => $toLines($data['excluded_text'] ?? ''),
                    'best_time_to_visit' => $data['best_time_to_visit'] ?? null,
                    'expected_temperature' => $data['expected_temperature'] ?? null,
                    'quick_packing_tip' => $data['quick_packing_tip'] ?? null,
                    'departure_info' => $data['departure_info'] ?? null,
                ],
            );
        }

        // Gallery uploads
        if ($request->hasFile('gallery')) {
            $hasPrimary = $tour->images()->where('is_primary', true)->exists();
            $maxOrder = (int) ($tour->images()->max('sort_order') ?? 0);
            $depCity = $tour->departureDestination?->tField('name', '', 'en');
            if (! $depCity) {
                $depCity = $tour->destinations()->first()?->tField('name', '', 'en') ?: 'Morocco';
            }

            foreach ($request->file('gallery') as $idx => $file) {
                $index = $maxOrder + $idx + 1;
                $seoFilename = Str::slug($tour->slug ?: $enTitle)."-{$index}";
                $processed = $imageService->processUpload(
                    $file,
                    'tours',
                    ImageOptimizationService::TOUR_WIDTH,
                    true,
                    $seoFilename,
                    ImageOptimizationService::TOUR_QUALITY,
                );
                $altText = "{$enTitle} - {$depCity} Morocco Tour (Photo {$index})";

                $tour->images()->create([
                    'image_path' => $processed['path'],
                    'image_width' => $processed['width'],
                    'image_height' => $processed['height'],
                    'alt_text' => $altText,
                    'sort_order' => $index,
                    'is_primary' => ! $hasPrimary && $idx === 0,
                ]);
            }
        }

        if ($primaryId = $request->input('primary_image_id')) {
            $tour->images()->update(['is_primary' => false]);
            $tour->images()->where('id', $primaryId)->update(['is_primary' => true]);
        }

        // Dynamic Itineraries
        $itinerariesInput = $request->input('itineraries', []);
        $tour->itineraries()->delete();
        foreach (array_values($itinerariesInput) as $idx => $item) {
            $isRemoved = ($item['remove_image'] ?? '0') === '1' || empty($item['existing_image']);
            $imgPath = $isRemoved ? null : ($item['existing_image'] ?? null);
            $imgW = $isRemoved ? null : (isset($item['existing_width']) ? (int) $item['existing_width'] : null);
            $imgH = $isRemoved ? null : (isset($item['existing_height']) ? (int) $item['existing_height'] : null);

            if ($isRemoved && ! empty($item['existing_image'])) {
                $imageService->deleteImage($item['existing_image']);
            }

            if ($request->hasFile("itineraries.{$idx}.image")) {
                if (! empty($item['existing_image'])) {
                    $imageService->deleteImage($item['existing_image']);
                }
                $dayNum = (int) ($item['day_number'] ?? ($idx + 1));
                $dayTitle = $item['translations']['en']['title'] ?? ('day-'.$dayNum);
                $seoFilename = Str::slug($tour->slug ?: $enTitle)."-day-{$dayNum}-".Str::slug($dayTitle);
                $processed = $imageService->processUpload(
                    $request->file("itineraries.{$idx}.image"),
                    'itineraries',
                    1200,
                    true,
                    $seoFilename,
                    86,
                );
                $imgPath = $processed['path'];
                $imgW = $processed['width'];
                $imgH = $processed['height'];
            }

            $itin = $tour->itineraries()->create([
                'day_number' => (int) ($item['day_number'] ?? ($idx + 1)),
                'image_path' => $imgPath,
                'image_width' => $imgW,
                'image_height' => $imgH,
                'sort_order' => $idx + 1,
            ]);

            foreach ($languages as $lang) {
                $lt = $item['translations'][$lang->code] ?? [];
                $itin->translations()->create([
                    'locale' => $lang->code,
                    'title' => (string) ($lt['title'] ?? 'Day '.$itin->day_number),
                    'description' => $lt['description'] ?? null,
                    'overnight' => $lt['overnight'] ?? null,
                    'meals' => $lt['meals'] ?? null,
                ]);
            }
        }

        // Dynamic FAQs
        $faqsInput = $request->input('faqs', []);
        $tour->faqs()->delete();
        foreach (array_values($faqsInput) as $idx => $item) {
            $faq = $tour->faqs()->create(['sort_order' => $idx + 1]);
            foreach ($languages as $lang) {
                $lt = $item['translations'][$lang->code] ?? [];
                if (! empty($lt['question']) || ! empty($lt['answer'])) {
                    $faq->translations()->create([
                        'locale' => $lang->code,
                        'question' => (string) ($lt['question'] ?? ''),
                        'answer' => (string) ($lt['answer'] ?? ''),
                    ]);
                }
            }
        }

        // Dynamic Route Waypoints
        $routeInput = $request->input('route_points', []);
        $tour->routePoints()->delete();
        foreach (array_values($routeInput) as $idx => $point) {
            if (empty($point['stop_name']) || ! isset($point['latitude'], $point['longitude'])) {
                continue;
            }
            $tour->routePoints()->create([
                'stop_name' => $point['stop_name'],
                'latitude' => (float) $point['latitude'],
                'longitude' => (float) $point['longitude'],
                'description' => $point['description'] ?? null,
                'sort_order' => (int) ($point['sort_order'] ?? ($idx + 1)),
            ]);
        }

        // Dynamic Pricing Tiers
        $tiersInput = $request->input('pricing_tiers', []);
        $tour->pricingTiers()->delete();
        foreach (array_values($tiersInput) as $tier) {
            if (empty($tier['min_people']) || empty($tier['price_per_person_usd'])) {
                continue;
            }
            $tour->pricingTiers()->create([
                'min_people' => (int) $tier['min_people'],
                'max_people' => (int) ($tier['max_people'] ?? $tier['min_people']),
                'price_per_person_usd' => (float) $tier['price_per_person_usd'],
                'label' => $tier['label'] ?? null,
            ]);
        }

        $this->syncSeoMeta($tour, $request, $imageService);

        return $tour;
    }
}
