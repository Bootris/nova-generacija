<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Web: the locale comes from the route group (setlocale:sr / setlocale:en).
     * API: from the `?lang=` query parameter.
     */
    public function handle(Request $request, Closure $next, ?string $locale = null)
    {
        $locale ??= $request->query('lang');

        if (is_string($locale) && in_array($locale, site_locales(), true)) {
            App::setLocale($locale);

            if ($request->hasSession()) {
                $request->session()->put('locale', $locale);
            }
        }

        return $next($request);
    }
}
