<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    public function index(): View
    {
        return view('admin.menu_items.index', [
            'menuItems' => MenuItem::query()->with('translations')->orderBy('sort_order')->orderBy('id')->get(),
            'categories' => Category::query()->with('translations')->where('is_active', true)->orderBy('sort_order')->get(),
            'destinations' => Destination::query()->with('translations')->where('is_active', true)->orderBy('sort_order')->get(),
            'languages' => site_cache()->languages(),
            'builtInPages' => [
                'home' => 'Home',
                'tours.index' => 'All Tours',
                'pages.tailor_made' => 'Tailor-Made Tours',
                'pages.about' => 'About Us',
                'pages.contact' => 'Contact Us',
                'destinations.index' => 'Destinations Archive',
                'blog.index' => 'Travel Blog',
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'link_type' => ['required', 'in:route,category,destination,custom'],
            'route_name' => ['nullable', 'string', 'max:100'],
            'target_slug' => ['nullable', 'string', 'max:150'],
            'custom_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $item = MenuItem::query()->create([
            'link_type' => $request->input('link_type'),
            'route_name' => $request->input('link_type') === 'route' ? $request->input('route_name') : null,
            'target_slug' => in_array($request->input('link_type'), ['category', 'destination'], true) ? $request->input('target_slug') : null,
            'custom_url' => $request->input('link_type') === 'custom' ? $request->input('custom_url') : null,
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->syncTranslations($item, $request);

        return back()->with('success', 'Header menu item added.');
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $request->validate([
            'link_type' => ['required', 'in:route,category,destination,custom'],
            'route_name' => ['nullable', 'string', 'max:100'],
            'target_slug' => ['nullable', 'string', 'max:150'],
            'custom_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $menuItem->update([
            'link_type' => $request->input('link_type'),
            'route_name' => $request->input('link_type') === 'route' ? $request->input('route_name') : null,
            'target_slug' => in_array($request->input('link_type'), ['category', 'destination'], true) ? $request->input('target_slug') : null,
            'custom_url' => $request->input('link_type') === 'custom' ? $request->input('custom_url') : null,
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->syncTranslations($menuItem, $request);

        return back()->with('success', 'Header menu item updated.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->delete();

        return back()->with('success', 'Header menu item deleted.');
    }

    private function syncTranslations(MenuItem $item, Request $request): void
    {
        $labels = $request->input('labels', []);
        $fallback = trim((string) ($labels['en'] ?? 'Menu Link')) ?: 'Menu Link';

        foreach (site_cache()->languages() as $lang) {
            $label = trim((string) ($labels[$lang->code] ?? ''));
            $item->translations()->updateOrCreate(
                ['locale' => $lang->code],
                ['label' => $label !== '' ? $label : $fallback],
            );
        }
    }
}
