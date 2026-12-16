<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /**
     * GET /api/v1/settings?lang= — identity, contact and social data for any
     * headless frontend. Unset keys return null so the contract stays
     * forward-compatible as new fields are added in the admin.
     */
    public function show()
    {
        $s = Setting::allCached();
        $media = fn (?string $path) => $path ? url(Storage::disk('public')->url($path)) : null;
        $tr = fn (string $key) => Setting::tr($s, $key);

        return response()->json([
            'name' => $s['site_name'] ?? config('site.name'),
            'short_name' => config('site.short_name'),
            'tagline' => $tr('tagline') ?? config('site.tagline') ?: null,
            'founded_year' => $s['founded_year'] ?? null,
            'city' => $s['city'] ?? null,
            'logo_url' => $media($s['logo'] ?? null) ?? url('/images/logo.png'),
            'brand' => [
                'blue' => $s['brand_blue'] ?? null ?: config('site.brand.blue'),
                'accent' => $s['brand_accent'] ?? null ?: config('site.brand.accent'),
            ],
            'hero' => [
                'title' => $tr('hero_title'),
                'subtitle' => $tr('hero_subtitle'),
                'image_url' => $media($s['hero_image'] ?? null),
            ],
            'stats' => $s['stats'] ?? [],
            'contact' => [
                'email' => $s['email'] ?? null,
                'phone' => $s['phone'] ?? null,
                'address' => $s['address'] ?? null,
            ],
            'socials' => [
                'instagram' => $s['instagram'] ?? null,
                'tiktok' => $s['tiktok'] ?? null,
                'facebook' => $s['facebook'] ?? null,
                'youtube' => $s['youtube'] ?? null,
                'linkedin' => $s['linkedin'] ?? null,
            ],
            'maps_embed' => $s['map_embed'] ?? null,
            'seo' => [
                'title' => $tr('seo_title'),
                'description' => $tr('seo_description'),
            ],
        ]);
    }
}
