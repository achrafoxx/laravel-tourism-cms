<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CurrencyController extends Controller
{
    public function index(): View
    {
        return view('admin.currencies.index', [
            'currencies' => Currency::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', 'unique:currencies,code'],
            'symbol' => ['required', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:80'],
            'exchange_rate' => ['required', 'numeric', 'min:0.0001'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Currency::query()->create([
            'code' => strtoupper($validated['code']),
            'symbol' => $validated['symbol'],
            'name' => $validated['name'],
            'exchange_rate' => $validated['exchange_rate'],
            'is_default' => false,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 10),
        ]);

        return back()->with('success', 'Currency added.');
    }

    public function update(Request $request, Currency $currency): RedirectResponse
    {
        $validated = $request->validate([
            'symbol' => ['required', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:80'],
            'exchange_rate' => ['required', 'numeric', 'min:0.0001'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->boolean('is_default')) {
            Currency::query()->update(['is_default' => false]);
        }

        $currency->update([
            'symbol' => $validated['symbol'],
            'name' => $validated['name'],
            'exchange_rate' => $validated['exchange_rate'],
            'is_default' => $request->boolean('is_default') || $currency->is_default,
            'is_active' => $request->boolean('is_default') ? true : $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        site_cache()->forgetCurrencies();

        return back()->with('success', 'Currency updated.');
    }

    public function destroy(Currency $currency): RedirectResponse
    {
        if ($currency->is_default || $currency->code === 'USD') {
            return back()->withErrors(['currency' => 'Cannot delete the default USD base currency.']);
        }

        $currency->delete();

        return back()->with('success', 'Currency deleted.');
    }
}
