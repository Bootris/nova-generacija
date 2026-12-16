<?php

namespace App\Filament\Concerns;

/**
 * Resources that authors don't see: only admins and editors manage them.
 * (Authors only write texts and activity reports.)
 */
trait EditorsOnly
{
    public static function canViewAny(): bool
    {
        return auth()->user()?->canPublish() ?? false;
    }
}
