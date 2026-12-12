<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SavesSeoMeta;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    use SavesSeoMeta;

    public function index(): View
    {
        return view('admin.blog.index', [
            'posts' => BlogPost::query()->with('translations')->orderByDesc('published_at')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.blog.form', [
            'post' => new BlogPost(),
            'languages' => site_cache()->languages(),
        ]);
    }

    public function store(Request $request, ImageOptimizationService $imageService): RedirectResponse
    {
        $this->persist(new BlogPost(), $request, $imageService);

        return redirect()->route('admin.blog.index')->with('success', 'Blog post created.');
    }

    public function edit(BlogPost $blogPost): View
    {
        $blogPost->load(['translations', 'seoMetas']);

        return view('admin.blog.form', [
            'post' => $blogPost,
            'languages' => site_cache()->languages(),
        ]);
    }

    public function update(Request $request, BlogPost $blogPost, ImageOptimizationService $imageService): RedirectResponse
    {
        $this->persist($blogPost, $request, $imageService);

        return redirect()->route('admin.blog.index')->with('success', 'Blog post updated.');
    }

    public function destroy(BlogPost $blogPost, ImageOptimizationService $imageService): RedirectResponse
    {
        $imageService->deleteImage($blogPost->image_path);
        $blogPost->delete();

        return back()->with('success', 'Blog post deleted.');
    }

    private function persist(BlogPost $post, Request $request, ImageOptimizationService $imageService): void
    {
        $enTitle = $request->input('translations.en.title') ?: 'blog-post';
        $slugInput = trim((string) $request->input('slug', ''));
        $slug = Str::slug($slugInput !== '' ? $slugInput : $enTitle);

        $request->validate([
            'author_name' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:8192'],
            'published_at' => ['nullable', 'date'],
        ]);

        if ($request->boolean('remove_image')) {
            $imageService->deleteImage($post->image_path);
            $post->image_path = null;
            $post->image_width = null;
            $post->image_height = null;
        }

        if ($request->hasFile('image')) {
            $imageService->deleteImage($post->image_path);
            $seoFilename = "blog-{$slug}";
            $processed = $imageService->processUpload($request->file('image'), 'blog', 1400, true, $seoFilename);
            $post->image_path = $processed['path'];
            $post->image_width = $processed['width'];
            $post->image_height = $processed['height'];
        }

        $post->fill([
            'slug' => $slug,
            'author_name' => $request->input('author_name', 'Editorial Team'),
            'published_at' => $request->input('published_at') ?: now(),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
        ]);
        $post->save();

        $translations = $request->input('translations', []);
        foreach (site_cache()->languages() as $lang) {
            $data = $translations[$lang->code] ?? [];
            $post->translations()->updateOrCreate(
                ['locale' => $lang->code],
                [
                    'title' => (string) ($data['title'] ?? $enTitle),
                    'excerpt' => $data['excerpt'] ?? null,
                    'content' => $data['content'] ?? null,
                    'category_name' => $data['category_name'] ?? null,
                ],
            );
        }

        $this->syncSeoMeta($post, $request, $imageService);
    }
}
