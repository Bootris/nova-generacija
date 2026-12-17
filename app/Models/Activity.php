<?php

namespace App\Models;

use App\Models\Concerns\HasEditorialStatus;
use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Short report from a workshop, lecture, action or election observation. */
class Activity extends Model
{
    use HasEditorialStatus, HasImages, HasSlug, HasTranslations;

    public const KINDS = [
        'workshop' => 'Radionica',
        'lecture' => 'Predavanje',
        'action' => 'Akcija',
        'observation' => 'Posmatranje izbora',
        'meeting' => 'Sastanak i saradnja',
        'other' => 'Ostalo',
    ];

    protected $fillable = [
        'title', 'title_en', 'slug', 'kind', 'happened_on', 'location', 'body', 'body_en',
        'featured_image', 'featured_video', 'image_alt', 'gallery', 'program_id', 'user_id', 'status', 'editor_note',
    ];

    protected function casts(): array
    {
        return [
            'happened_on' => 'date',
            'gallery' => 'array',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected function showRoute(): string
    {
        return 'activities.show';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function url(?string $locale = null): string
    {
        return lroute('activities.show', ['slug' => $this->slug], $locale);
    }

    public function kindLabel(): string
    {
        return __('site.kinds.' . $this->kind);
    }
}
