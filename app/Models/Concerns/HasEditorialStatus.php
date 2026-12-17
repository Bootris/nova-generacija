<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\URL;

/**
 * Editorial workflow shared by texts and activity reports: an author writes a
 * draft and sends it for review; only an editor or admin can publish.
 */
trait HasEditorialStatus
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_REVIEW = 'review';

    public const STATUS_PUBLISHED = 'published';

    /** @return array<string, string> */
    public static function statusOptions(): array
    {
        return [
            self::STATUS_DRAFT => 'Nacrt',
            self::STATUS_REVIEW => 'Čeka odobrenje',
            self::STATUS_PUBLISHED => 'Objavljeno',
        ];
    }

    public static function statusColor(?string $status): string
    {
        return match ($status) {
            self::STATUS_PUBLISHED => 'success',
            self::STATUS_REVIEW => 'warning',
            default => 'gray',
        };
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    /** Visible to visitors right now (a text can also be scheduled for later). */
    public function isLive(): bool
    {
        return $this->isPublished();
    }

    /** Route name (without the locale prefix) of the public page, e.g. blog.show. */
    abstract protected function showRoute(): string;

    /**
     * Signed link, valid 24 hours, that opens the public page whatever the status:
     * the admin's "Pregled" for drafts. Without a valid signature the page stays 404.
     */
    public function previewUrl(?string $locale = null): string
    {
        $locale ??= site_locales()[0];

        return URL::temporarySignedRoute("{$locale}." . $this->showRoute(), now()->addDay(), [
            'slug' => $this->slug,
            'pregled' => 1,
        ]);
    }

    /** Where the admin's view button goes: the live page, or the preview while not live. */
    public function adminViewUrl(): string
    {
        return $this->isLive() ? $this->url(site_locales()[0]) : $this->previewUrl();
    }

    public function scopeAwaitingReview(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_REVIEW);
    }
}
