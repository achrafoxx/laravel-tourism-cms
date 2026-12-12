<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SavesSeoMeta;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    use SavesSeoMeta;

    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::query()->with('translations')->orderBy('id')->get(),
        ]);
    }

    public function edit(Page $page): View
    {
        $page->load(['translations', 'seoMetas']);

        return view('admin.pages.edit', [
            'page' => $page,
            'languages' => site_cache()->languages(),
        ]);
    }

    public function update(Request $request, Page $page, ImageOptimizationService $imageService): RedirectResponse
    {
        $request->validate([
            'banner_image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:8192'],
            'secondary_image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:8192'],
        ]);

        $bannerData = [
            'banner_image' => $page->banner_image,
            'banner_width' => $page->banner_width,
            'banner_height' => $page->banner_height,
        ];

        if ($request->boolean('remove_banner_image')) {
            $imageService->deleteImage($page->banner_image);
            $bannerData = [
                'banner_image' => null,
                'banner_width' => null,
                'banner_height' => null,
            ];
        }

        if ($request->hasFile('banner_image')) {
            $imageService->deleteImage($page->banner_image);
            $seoFilename = "page-banner-{$page->slug}";
            $processed = $imageService->processUpload(
                $request->file('banner_image'),
                'banners',
                ImageOptimizationService::HERO_WIDTH,
                true,
                $seoFilename,
                ImageOptimizationService::HERO_QUALITY,
            );
            $bannerData = [
                'banner_image' => $processed['path'],
                'banner_width' => $processed['width'],
                'banner_height' => $processed['height'],
            ];
        }

        $extraImages = [
            'secondary_image' => $page->secondary_image,
            'secondary_width' => $page->secondary_width,
            'secondary_height' => $page->secondary_height,
        ];

        if ($request->boolean('remove_secondary_image')) {
            $imageService->deleteImage($page->secondary_image);
            $extraImages = [
                'secondary_image' => null,
                'secondary_width' => null,
                'secondary_height' => null,
            ];
        }

        if ($request->hasFile('secondary_image')) {
            $imageService->deleteImage($page->secondary_image);
            $seoFilename = "page-story-{$page->slug}";
            $processed = $imageService->processUpload(
                $request->file('secondary_image'),
                'banners',
                1600,
                true,
                $seoFilename,
                90,
            );
            $extraImages = [
                'secondary_image' => $processed['path'],
                'secondary_width' => $processed['width'],
                'secondary_height' => $processed['height'],
            ];
        }

        $page->update(array_merge($bannerData, $extraImages, [
            'is_active' => $request->boolean('is_active', true),
        ]));

        $translations = $request->input('translations', []);
        foreach (site_cache()->languages() as $lang) {
            $data = $translations[$lang->code] ?? [];
            $sectionsData = $data['sections_data'] ?? null;
            if (is_string($sectionsData)) {
                $decoded = json_decode($sectionsData, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $sectionsData = $decoded;
                }
            }

            $page->translations()->updateOrCreate(
                ['locale' => $lang->code],
                [
                    'banner_title' => (string) ($data['banner_title'] ?? ''),
                    'banner_subtitle' => $data['banner_subtitle'] ?? null,
                    'content' => $data['content'] ?? null,
                    'sections_data' => $sectionsData,
                ],
            );
        }

        $this->syncSeoMeta($page, $request, $imageService);

        if ($page->slug === 'contact-us') {
            $mapFields = ['map_lat', 'map_lng', 'map_zoom', 'map_pin_title', 'map_embed_url'];
            foreach ($mapFields as $mField) {
                if ($request->has($mField)) {
                    \App\Models\Setting::query()->updateOrCreate(
                        ['key' => $mField],
                        ['value' => (string) $request->input($mField, ''), 'group' => 'contact'],
                    );
                }
            }
            site_cache()->forgetSettings();
        }

        return redirect()->route('admin.pages.index')->with('success', 'Page banner, content & SEO updated.');
    }
}
