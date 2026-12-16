<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

/**
 * Free-form pages edited in the admin. The privacy and cookie policies are
 * pages with fixed slugs (see config('site.pages')); any other page is served
 * at /{locale}/{stranica|page}/{slug}.
 */
class Page extends Model
{
    use HasSlug, HasTranslations;

    protected $fillable = ['title', 'title_en', 'slug', 'body', 'body_en'];

    /** Privacy and cookie policy: every form links to them, so they keep their address and cannot be deleted. */
    public function isFixed(): bool
    {
        return in_array($this->slug, config('site.pages'), true);
    }

    public function url(?string $locale = null): string
    {
        return match ($this->slug) {
            config('site.pages.privacy') => lroute('privacy', [], $locale),
            config('site.pages.cookies') => lroute('cookies', [], $locale),
            default => lroute('page', ['slug' => $this->slug], $locale),
        };
    }
}
