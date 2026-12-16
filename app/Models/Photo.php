<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Photos for the strip on the home page. */
class Photo extends Model
{
    use HasImages, HasTranslations;

    protected $fillable = ['image', 'alt', 'alt_en', 'sort_order', 'visible'];

    protected function casts(): array
    {
        return [
            'visible' => 'boolean',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('visible', true)->orderBy('sort_order')->orderByDesc('id');
    }

    public function url(): ?string
    {
        return $this->imageUrl($this->image);
    }
}
