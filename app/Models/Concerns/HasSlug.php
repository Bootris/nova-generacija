<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/** Fills an empty `slug` from the Serbian title, unique within the table. */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            if (filled($model->slug)) {
                return;
            }

            $base = Str::slug((string) $model->getAttribute(static::slugSource())) ?: Str::lower(Str::random(8));
            $slug = $base;
            $i = 2;

            while (static::query()->where('slug', $slug)->when($model->exists, fn ($q) => $q->whereKeyNot($model->getKey()))->exists()) {
                $slug = "{$base}-{$i}";
                $i++;
            }

            $model->slug = $slug;
        });
    }

    protected static function slugSource(): string
    {
        return 'title';
    }
}
