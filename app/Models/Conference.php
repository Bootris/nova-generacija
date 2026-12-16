<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Forum — one edition of the conference (pupin.org "Pupin Forum"). Added from
 * the admin whenever a conference is announced or held.
 */
class Conference extends Model
{
    use HasImages, HasSlug, HasTranslations;

    protected $fillable = [
        'title', 'title_en', 'slug', 'edition', 'starts_at', 'ends_at', 'venue', 'city',
        'summary', 'summary_en', 'body', 'body_en', 'cover_image', 'image_alt',
        'agenda', 'speakers', 'gallery', 'video_url', 'registration_url', 'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'agenda' => 'array',
            'speakers' => 'array',
            'gallery' => 'array',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function isUpcoming(): bool
    {
        return ($this->ends_at ?? $this->starts_at)->endOfDay()->isFuture();
    }

    public function url(?string $locale = null): string
    {
        return lroute('forum.show', ['slug' => $this->slug], $locale);
    }

    public function getVideoEmbedUrlAttribute(): ?string
    {
        return video_embed_url($this->video_url);
    }

    /** Agenda rows with the title in the current language. */
    public function agendaItems(): array
    {
        return collect($this->agenda ?? [])->map(fn (array $row) => [
            'time' => $row['time'] ?? null,
            'title' => (app()->getLocale() === 'en' && filled($row['title_en'] ?? null)) ? $row['title_en'] : ($row['title'] ?? ''),
            'speaker' => $row['speaker'] ?? null,
        ])->all();
    }

    public function speakerItems(): array
    {
        return collect($this->speakers ?? [])->map(fn (array $row) => [
            'name' => $row['name'] ?? '',
            'role' => (app()->getLocale() === 'en' && filled($row['role_en'] ?? null)) ? $row['role_en'] : ($row['role'] ?? null),
            'photo' => $this->imageUrl($row['photo'] ?? null),
        ])->all();
    }
}
