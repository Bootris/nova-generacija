<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A petition or other action, each on its own page (footer → Kampanje). */
class Campaign extends Model
{
    use HasImages, HasSlug, HasTranslations;

    protected $fillable = [
        'title', 'title_en', 'slug', 'summary', 'summary_en', 'body', 'body_en', 'image', 'video', 'image_alt',
        'collect_signatures', 'is_active', 'signature_goal', 'status', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'collect_signatures' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function signatures(): HasMany
    {
        return $this->hasMany(CampaignSignature::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function acceptsSignatures(): bool
    {
        return $this->collect_signatures && $this->is_active;
    }

    public function url(?string $locale = null): string
    {
        return lroute('campaigns.show', ['slug' => $this->slug], $locale);
    }
}
