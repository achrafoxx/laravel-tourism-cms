<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LanguageController extends Controller
{
    public function index(): View
    {
        return view('admin.languages.index', [
            'languages' => Language::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', 'alpha_dash', 'unique:languages,code'],
            'name' => ['required', 'string', 'max:80'],
            'native_name' => ['required', 'string', 'max:80'],
            'flag_code' => ['required', 'string', 'max:10'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Language::query()->create([
            'code' => strtolower($validated['code']),
            'name' => $validated['name'],
            'native_name' => $validated['native_name'],
            'flag_code' => strtolower($validated['flag_code']),
            'is_rtl' => $request->boolean('is_rtl'),
            'is_default' => false,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 10),
        ]);

        return back()->with('success', 'Language added. Translation tabs are now active across the CMS.');
    }

    public function update(Request $request, Language $language): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'native_name' => ['required', 'string', 'max:80'],
            'flag_code' => ['required', 'string', 'max:10'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->boolean('is_default')) {
            Language::query()->update(['is_default' => false]);
        }

        $language->update([
            'name' => $validated['name'],
            'native_name' => $validated['native_name'],
            'flag_code' => strtolower($validated['flag_code']),
            'is_rtl' => $request->boolean('is_rtl'),
            'is_default' => $request->boolean('is_default') || $language->is_default,
            'is_active' => $request->boolean('is_default') ? true : $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        site_cache()->forgetLanguages();

        return back()->with('success', 'Language updated.');
    }

    public function destroy(Language $language): RedirectResponse
    {
        if ($language->is_default || $language->code === 'en') {
            return back()->withErrors(['language' => 'Cannot delete the default or English fallback language.']);
        }

        $language->delete();

        return back()->with('success', 'Language deleted.');
    }
}
