<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UiTranslation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UiTranslationController extends Controller
{
    public function index(Request $request): View
    {
        $languages = site_cache()->languages();
        $groupFilter = $request->string('group')->toString();
        $search = trim($request->string('q')->toString());

        $keysQuery = UiTranslation::query()->select('key', 'group')->distinct()->orderBy('group')->orderBy('key');
        if ($groupFilter !== '') {
            $keysQuery->where('group', $groupFilter);
        }
        if ($search !== '') {
            $keysQuery->where(function ($q) use ($search): void {
                $q->where('key', 'like', "%{$search}%")
                    ->orWhere('value', 'like', "%{$search}%");
            });
        }

        $keys = $keysQuery->get();
        $allValues = UiTranslation::query()->get()->groupBy('key')->map(
            fn ($items) => $items->pluck('value', 'locale'),
        );

        $groups = UiTranslation::query()->select('group')->distinct()->orderBy('group')->pluck('group');

        return view('admin.ui_translations.index', [
            'languages' => $languages,
            'keys' => $keys,
            'values' => $allValues,
            'groups' => $groups,
            'selectedGroup' => $groupFilter,
            'search' => $search,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $entries = $request->input('translations', []);

        foreach ($entries as $key => $locales) {
            $group = $locales['_group'] ?? 'general';
            foreach ($locales as $locale => $value) {
                if ($locale === '_group') {
                    continue;
                }
                UiTranslation::query()->updateOrCreate(
                    ['key' => $key, 'locale' => $locale],
                    ['group' => $group, 'value' => (string) ($value ?? '')],
                );
            }
        }

        site_cache()->forgetUiTranslations();

        return back()->with('success', 'UI translations updated and cached.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'group' => ['required', 'string', 'max:50'],
            'key' => ['required', 'string', 'max:100', 'alpha_dash'],
            'values' => ['required', 'array'],
        ]);

        foreach ($validated['values'] as $locale => $value) {
            UiTranslation::query()->updateOrCreate(
                ['key' => strtolower($validated['key']), 'locale' => $locale],
                ['group' => strtolower($validated['group']), 'value' => (string) ($value ?? '')],
            );
        }

        site_cache()->forgetUiTranslations();

        return back()->with('success', 'New UI label added.');
    }
}
