<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(): View
    {
        return view('admin.hero_slides.index', [
            'slides' => HeroSlide::query()->with('translations')->orderBy('sort_order')->orderBy('id')->get(),
            'languages' => site_cache()->languages(),
        ]);
    }

    public function store(Request $request, ImageOptimizationService $imageService): RedirectResponse
    {
        $request->validate([
            'image' => ['required', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:8192'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $enTitle = $request->input('translations.en.title');
        $sort = (int) $request->input('sort_order', 0);
        $seoFilename = 'hero-slide-'.Str::slug($enTitle ?: 'morocco-tours-'.($sort ?: '1'));
        $processed = $imageService->processUpload(
            $request->file('image'),
            'hero',
            ImageOptimizationService::HERO_WIDTH,
            true,
            $seoFilename,
            ImageOptimizationService::HERO_QUALITY,
        );

        $slide = HeroSlide::query()->create([
            'image_path' => $processed['path'],
            'image_width' => $processed['width'],
            'image_height' => $processed['height'],
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->syncTranslations($slide, $request);

        return back()->with('success', 'Hero slide added and converted to WebP.');
    }

    public function update(Request $request, HeroSlide $heroSlide, ImageOptimizationService $imageService): RedirectResponse
    {
        $request->validate([
            'image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:8192'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imageData = [
            'image_path' => $heroSlide->image_path,
            'image_width' => $heroSlide->image_width,
            'image_height' => $heroSlide->image_height,
        ];

        if ($request->boolean('remove_image')) {
            $imageService->deleteImage($heroSlide->image_path);
            $imageData = [
                'image_path' => null,
                'image_width' => null,
                'image_height' => null,
            ];
        }

        if ($request->hasFile('image')) {
            $imageService->deleteImage($heroSlide->image_path);
            $enTitle = $request->input('translations.en.title');
            $sort = (int) $request->input('sort_order', 0);
            $seoFilename = 'hero-slide-'.Str::slug($enTitle ?: 'morocco-tours-'.($sort ?: '1'));
            $processed = $imageService->processUpload(
                $request->file('image'),
                'hero',
                ImageOptimizationService::HERO_WIDTH,
                true,
                $seoFilename,
                ImageOptimizationService::HERO_QUALITY,
            );
            $imageData = [
                'image_path' => $processed['path'],
                'image_width' => $processed['width'],
                'image_height' => $processed['height'],
            ];
        }

        $heroSlide->update(array_merge($imageData, [
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
        ]));

        $this->syncTranslations($heroSlide, $request);

        return back()->with('success', 'Hero slide updated.');
    }

    public function destroy(HeroSlide $heroSlide, ImageOptimizationService $imageService): RedirectResponse
    {
        $imageService->deleteImage($heroSlide->image_path);
        $heroSlide->delete();

        return back()->with('success', 'Hero slide deleted.');
    }

    private function syncTranslations(HeroSlide $slide, Request $request): void
    {
        $translations = $request->input('translations', []);
        foreach (site_cache()->languages() as $lang) {
            $data = $translations[$lang->code] ?? [];
            $slide->translations()->updateOrCreate(
                ['locale' => $lang->code],
                [
                    'title' => (string) ($data['title'] ?? ''),
                    'subtitle' => $data['subtitle'] ?? null,
                    'cta_text' => $data['cta_text'] ?? null,
                    'cta_url' => $data['cta_url'] ?? null,
                ],
            );
        }
    }
}
