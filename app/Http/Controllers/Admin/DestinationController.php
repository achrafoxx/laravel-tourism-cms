<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SavesSeoMeta;
use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DestinationController extends Controller
{
    use SavesSeoMeta;

    public function index(): View
    {
        return view('admin.destinations.index', [
            'destinations' => Destination::query()->with('translations')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.destinations.form', [
            'destination' => new Destination(),
            'languages' => site_cache()->languages(),
        ]);
    }

    public function store(Request $request, ImageOptimizationService $imageService): RedirectResponse
    {
        $destination = $this->persist(new Destination(), $request, $imageService);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination created with WebP optimization.');
    }

    public function edit(Destination $destination): View
    {
        $destination->load(['translations', 'seoMetas']);

        return view('admin.destinations.form', [
            'destination' => $destination,
            'languages' => site_cache()->languages(),
        ]);
    }

    public function update(Request $request, Destination $destination, ImageOptimizationService $imageService): RedirectResponse
    {
        $this->persist($destination, $request, $imageService);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination updated.');
    }

    public function destroy(Destination $destination, ImageOptimizationService $imageService): RedirectResponse
    {
        $imageService->deleteImage($destination->image_path);
        $destination->delete();

        return back()->with('success', 'Destination deleted.');
    }

    private function persist(Destination $destination, Request $request, ImageOptimizationService $imageService): Destination
    {
        $enName = $request->input('translations.en.name') ?: 'destination';
        $slugInput = trim((string) $request->input('slug', ''));
        $slug = Str::slug($slugInput !== '' ? $slugInput : $enName);

        $request->validate([
            'image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:8192'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->boolean('remove_image')) {
            $imageService->deleteImage($destination->image_path);
            $destination->image_path = null;
            $destination->image_width = null;
            $destination->image_height = null;
        }

        if ($request->hasFile('image')) {
            $imageService->deleteImage($destination->image_path);
            $seoFilename = "destination-{$slug}-morocco";
            $processed = $imageService->processUpload($request->file('image'), 'destinations', 1400, true, $seoFilename);
            $destination->image_path = $processed['path'];
            $destination->image_width = $processed['width'];
            $destination->image_height = $processed['height'];
        }

        $destination->fill([
            'slug' => $slug,
            'travel_styles' => $request->input('travel_styles', []),
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude'),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) $request->input('sort_order', 0),
        ]);
        $destination->save();

        $translations = $request->input('translations', []);
        foreach (site_cache()->languages() as $lang) {
            $data = $translations[$lang->code] ?? [];
            $highlights = array_values(array_filter(array_map('trim', explode("\n", (string) ($data['highlights_text'] ?? '')))));

            $destination->translations()->updateOrCreate(
                ['locale' => $lang->code],
                [
                    'name' => (string) ($data['name'] ?? $enName),
                    'tagline' => $data['tagline'] ?? null,
                    'description' => $data['description'] ?? null,
                    'highlights' => $highlights,
                    'best_time' => $data['best_time'] ?? null,
                ],
            );
        }

        $this->syncSeoMeta($destination, $request, $imageService);

        return $destination;
    }
}
