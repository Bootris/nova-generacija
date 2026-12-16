<?php

use Illuminate\Support\Facades\Route;

if (! function_exists('site_locales')) {
    /** @return list<string> */
    function site_locales(): array
    {
        return array_keys(config('site.locales'));
    }
}

if (! function_exists('lroute')) {
    /**
     * Localized route: every public page is registered once per language
     * (sr.about → /sr/o-nama, en.about → /en/about).
     */
    function lroute(string $name, array $parameters = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        // The admin runs as sr_Latn (and App::setLocale() rewrites app.locale), so fall back to the site's primary language.
        if (! in_array($locale, site_locales(), true)) {
            $locale = site_locales()[0];
        }

        return route("{$locale}.{$name}", $parameters);
    }
}

if (! function_exists('switch_locale_url')) {
    /** The current page in another language (falls back to that language's home). */
    function switch_locale_url(string $locale): string
    {
        $route = Route::current();
        $name = $route?->getName();

        if ($name && preg_match('/^(' . implode('|', site_locales()) . ')\.(.+)$/', $name, $m)) {
            $target = "{$locale}.{$m[2]}";

            if (Route::has($target)) {
                return route($target, $route->parameters()) . (request()->getQueryString() ? '?' . request()->getQueryString() : '');
            }
        }

        return route("{$locale}.home");
    }
}

if (! function_exists('video_embed_url')) {
    /** YouTube/Vimeo URL → privacy-friendly embeddable iframe src, or null. */
    function video_embed_url(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?v=|shorts/|embed/|live/)|youtu\.be/)([\w-]{11})~', $url, $m)) {
            return "https://www.youtube-nocookie.com/embed/{$m[1]}";
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $m)) {
            return "https://player.vimeo.com/video/{$m[1]}?dnt=1";
        }

        return null;
    }
}

if (! function_exists('format_date')) {
    /** Dates in the visitor's language: "16. decembar 2026." / "16 December 2026". */
    function format_date(?\DateTimeInterface $date, bool $withYear = true): string
    {
        if (! $date) {
            return '';
        }

        $date = \Illuminate\Support\Carbon::instance($date)->locale(app()->getLocale() === 'en' ? 'en' : 'sr_Latn');

        if (app()->getLocale() === 'en') {
            return $date->translatedFormat($withYear ? 'j F Y' : 'j F');
        }

        return $date->translatedFormat($withYear ? 'j. F Y.' : 'j. F');
    }
}
