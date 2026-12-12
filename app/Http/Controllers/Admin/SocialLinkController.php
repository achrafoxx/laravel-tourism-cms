<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SocialLinkController extends Controller
{
    public function index(): View
    {
        return view('admin.social_links.index', [
            'socialLinks' => SocialLink::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request, ImageOptimizationService $imageService): RedirectResponse
    {
        $validated = $request->validate([
            'platform_name' => ['required', 'string', 'max:80'],
            'url' => ['required', 'url', 'max:255'],
            'icon_type' => ['required', 'in:builtin,custom'],
            'builtin_icon' => ['nullable', 'string', 'max:50'],
            'custom_icon' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $customPath = null;
        if ($validated['icon_type'] === 'custom' && $request->hasFile('custom_icon')) {
            $processed = $imageService->processUpload($request->file('custom_icon'), 'social-icons', 128, false);
            $customPath = $processed['path'];
        }

        SocialLink::query()->create([
            'platform_name' => $validated['platform_name'],
            'url' => $validated['url'],
            'icon_type' => $validated['icon_type'],
            'builtin_icon' => $validated['builtin_icon'] ?: 'instagram',
            'custom_icon_path' => $customPath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Social media link added.');
    }

    public function update(Request $request, SocialLink $socialLink, ImageOptimizationService $imageService): RedirectResponse
    {
        $validated = $request->validate([
            'platform_name' => ['required', 'string', 'max:80'],
            'url' => ['required', 'url', 'max:255'],
            'icon_type' => ['required', 'in:builtin,custom'],
            'builtin_icon' => ['nullable', 'string', 'max:50'],
            'custom_icon' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $customPath = $socialLink->custom_icon_path;
        if ($request->boolean('remove_custom_icon')) {
            $imageService->deleteImage($customPath);
            $customPath = null;
            $validated['icon_type'] = 'builtin';
        }

        if ($validated['icon_type'] === 'custom' && $request->hasFile('custom_icon')) {
            $imageService->deleteImage($customPath);
            $processed = $imageService->processUpload($request->file('custom_icon'), 'social-icons', 128, false);
            $customPath = $processed['path'];
        }

        $socialLink->update([
            'platform_name' => $validated['platform_name'],
            'url' => $validated['url'],
            'icon_type' => $validated['icon_type'],
            'builtin_icon' => $validated['builtin_icon'] ?: $socialLink->builtin_icon,
            'custom_icon_path' => $customPath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Social media link updated.');
    }

    public function destroy(SocialLink $socialLink, ImageOptimizationService $imageService): RedirectResponse
    {
        $imageService->deleteImage($socialLink->custom_icon_path);
        $socialLink->delete();

        return back()->with('success', 'Social media link deleted.');
    }
}
