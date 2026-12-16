<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

/** URLs for images stored on the public disk (single fields and galleries). */
trait HasImages
{
    public function imageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    /** @return list<string> */
    public function galleryUrls(string $attribute = 'gallery'): array
    {
        return collect($this->getAttribute($attribute) ?? [])
            ->filter()
            ->map(fn (string $path) => $this->imageUrl($path))
            ->values()
            ->all();
    }
}
