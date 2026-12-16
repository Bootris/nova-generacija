<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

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

    public function scopeAwaitingReview(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_REVIEW);
    }
}
