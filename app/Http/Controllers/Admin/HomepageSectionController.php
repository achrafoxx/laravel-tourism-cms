<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomepageSectionController extends Controller
{
    public function index(): View
    {
        return view('admin.homepage_sections.index', [
            'sections' => HomepageSection::query()->with('translations')->orderBy('sort_order')->orderBy('id')->get(),
            'languages' => site_cache()->languages(),
        ]);
    }

    public function store(Request $request, ImageOptimizationService $imageService): RedirectResponse
    {
        $request->validate([
            'background_style' => ['required', 'in:white,sand,dark,primary'],
            'image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:8192'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imgData = ['image_path' => null, 'image_width' => null, 'image_height' => null];
        if ($request->hasFile('image')) {
            $seoFilename = 'section-custom-'.Str::random(6);
            $processed = $imageService->processUpload($request->file('image'), 'sections', 1200, true, $seoFilename);
            $imgData = [
                'image_path' => $processed['path'],
                'image_width' => $processed['width'],
                'image_height' => $processed['height'],
            ];
        }

        $section = HomepageSection::query()->create(array_merge($imgData, [
            'section_key' => 'custom_'.Str::lower(Str::random(6)),
            'type' => 'custom',
            'background_style' => $request->input('background_style', 'white'),
            'sort_order' => (int) $request->input('sort_order', 20),
            'is_active' => $request->boolean('is_active', true),
        ]));

        $this->syncTranslations($section, $request);

        return back()->with('success', 'Custom homepage section created.');
    }

    public function update(Request $request, HomepageSection $homepageSection, ImageOptimizationService $imageService): RedirectResponse
    {
        $request->validate([
            'background_style' => ['required', 'in:white,sand,dark,primary'],
            'image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:8192'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imgData = [
            'image_path' => $homepageSection->image_path,
            'image_width' => $homepageSection->image_width,
            'image_height' => $homepageSection->image_height,
        ];

        if ($request->boolean('remove_image')) {
            $imageService->deleteImage($homepageSection->image_path);
            $imgData = [
                'image_path' => null,
                'image_width' => null,
                'image_height' => null,
            ];
        }

        if ($request->hasFile('image')) {
            $imageService->deleteImage($homepageSection->image_path);
            $seoFilename = "section-{$homepageSection->section_key}";
            $processed = $imageService->processUpload($request->file('image'), 'sections', 1200, true, $seoFilename);
            $imgData = [
                'image_path' => $processed['path'],
                'image_width' => $processed['width'],
                'image_height' => $processed['height'],
            ];
        }

        $homepageSection->update(array_merge($imgData, [
            'background_style' => $request->input('background_style', $homepageSection->background_style),
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
        ]));

        $this->syncTranslations($homepageSection, $request);

        return back()->with('success', 'Homepage section updated.');
    }

    public function destroy(HomepageSection $homepageSection, ImageOptimizationService $imageService): RedirectResponse
    {
        if ($homepageSection->type !== 'custom') {
            return back()->withErrors(['section' => 'Built-in sections can be disabled instead of deleted.']);
        }

        $imageService->deleteImage($homepageSection->image_path);
        $homepageSection->delete();

        return back()->with('success', 'Custom section deleted.');
    }

    private function syncTranslations(HomepageSection $section, Request $request): void
    {
        $translations = $request->input('translations', []);
        foreach (site_cache()->languages() as $lang) {
            $data = $translations[$lang->code] ?? [];
            $section->translations()->updateOrCreate(
                ['locale' => $lang->code],
                [
                    'title' => $data['title'] ?? null,
                    'subtitle' => $data['subtitle'] ?? null,
                    'content' => $data['content'] ?? null,
                    'cta_text' => $data['cta_text'] ?? null,
                    'cta_url' => $data['cta_url'] ?? null,
                ],
            );
        }
    }
}
