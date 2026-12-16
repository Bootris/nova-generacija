<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** An area of work (pupin.org "Capabilities"): youth, education, elections… */
class Program extends Model
{
    use HasImages, HasSlug, HasTranslations;

    /** Line icons available for program cards (see components/icon.blade.php). */
    public const ICONS = [
        'spark' => 'Iskra (mladi)',
        'people' => 'Ljudi (zajednica)',
        'home' => 'Kuća (porodica)',
        'scale' => 'Vaga (prava)',
        'book' => 'Knjiga (obrazovanje)',
        'palette' => 'Paleta (kultura)',
        'heart' => 'Srce (zdravlje)',
        'ballot' => 'Glasačka kutija (izbori)',
        'venus' => 'Ravnopravnost (žene)',
        'leaf' => 'List (okolina)',
    ];

    protected $fillable = [
        'title', 'title_en', 'slug', 'icon', 'summary', 'summary_en', 'description', 'description_en',
        'target_group', 'target_group_en', 'image', 'image_alt', 'gallery', 'sort_order', 'visible', 'show_on_home',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'visible' => 'boolean',
            'show_on_home' => 'boolean',
        ];
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('visible', true)->orderBy('sort_order')->orderBy('title');
    }

    public function url(?string $locale = null): string
    {
        return lroute('programs.show', ['slug' => $this->slug], $locale);
    }
}
