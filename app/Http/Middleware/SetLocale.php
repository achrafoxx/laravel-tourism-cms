<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $languages = site_cache()->languages();
        $activeCodes = $languages->pluck('code')->all();
        $defaultLocale = $languages->firstWhere('is_default', true)?->code ?? ($activeCodes[0] ?? 'en');

        $routeLocale = $request->route('locale');

        if ($routeLocale && in_array($routeLocale, $activeCodes, true)) {
            $locale = $routeLocale;
        } elseif ($routeLocale && ! in_array($routeLocale, $activeCodes, true)) {
            abort(404);
        } else {
            $locale = $defaultLocale;
        }

        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);
        session(['locale' => $locale]);

        return $next($request);
    }
}
