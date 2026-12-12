<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SavesSeoMeta;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use SavesSeoMeta;

    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::query()->with('translations')->withCount('tours')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new Category(),
            'languages' => site_cache()->languages(),
        ]);
    }

    public function store(Request $request, ImageOptimizationService $imageService): RedirectResponse
    {
        $this->persist(new Category(), $request, $imageService);

        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category): View
    {
        $category->load(['translations', 'seoMetas']);

        return view('admin.categories.form', [
            'category' => $category,
            'languages' => site_cache()->languages(),
        ]);
    }

    public function update(Request $request, Category $category, ImageOptimizationService $imageService): RedirectResponse
    {
        $this->persist($category, $request, $imageService);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category, ImageOptimizationService $imageService): RedirectResponse
    {
        $imageService->deleteImage($category->image_path);
        $category->delete();

        return back()->with('success', 'Category deleted.');
    }

    private function persist(Category $category, Request $request, ImageOptimizationService $imageService): void
    {
        $enName = $request->input('translations.en.name') ?: 'category';
        $slugInput = trim((string) $request->input('slug', ''));
        $slug = Str::slug($slugInput !== '' ? $slugInput : $enName);

        $request->validate([
            'image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:8192'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->boolean('remove_image')) {
            $imageService->deleteImage($category->image_path);
            $category->image_path = null;
            $category->image_width = null;
            $category->image_height = null;
        }

        if ($request->hasFile('image')) {
            $imageService->deleteImage($category->image_path);
            $seoFilename = "category-{$slug}-morocco";
            $processed = $imageService->processUpload($request->file('image'), 'categories', 1000, true, $seoFilename);
            $category->image_path = $processed['path'];
            $category->image_width = $processed['width'];
            $category->image_height = $processed['height'];
        }

        $category->fill([
            'slug' => $slug,
            'show_in_header' => $request->boolean('show_in_header'),
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active', true),
        ]);
        $category->save();

        $translations = $request->input('translations', []);
        foreach (site_cache()->languages() as $lang) {
            $data = $translations[$lang->code] ?? [];
            $category->translations()->updateOrCreate(
                ['locale' => $lang->code],
                [
                    'name' => (string) ($data['name'] ?? $enName),
                    'description' => $data['description'] ?? null,
                ],
            );
        }

        $this->syncSeoMeta($category, $request, $imageService);
    }
}
