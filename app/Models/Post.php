<?php

namespace App\Models;

use App\Models\Concerns\HasEditorialStatus;
use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Blog texts. Analyses and policy papers are blog categories
 * (config('site.publication_categories')), not separate sections.
 */
class Post extends Model
{
    use HasEditorialStatus, HasImages, HasSlug, HasTranslations;

    protected $fillable = [
        'title', 'title_en', 'slug', 'excerpt', 'excerpt_en', 'body', 'body_en',
        'category_id', 'program_id', 'user_id', 'author_name', 'status', 'editor_note', 'published_at',
        'featured_image', 'featured_video', 'image_alt', 'attachment', 'video_url', 'show_on_home',
        'seo_title', 'seo_title_en', 'seo_description', 'seo_description_en',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'show_on_home' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            if ($post->status === self::STATUS_PUBLISHED && ! $post->published_at) {
                $post->published_at = now();
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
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
        return 'blog.show';
    }

    public function isLive(): bool
    {
        return $this->isPublished() && $this->published_at && $this->published_at->lte(now());
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /** Texts in (or outside) the "Analize i javne politike" categories. */
    public function scopePublications(Builder $query, bool $inside = true): Builder
    {
        $slugs = config('site.publication_categories', []);

        return $inside
            ? $query->whereHas('category', fn (Builder $q) => $q->whereIn('slug', $slugs))
            : $query->where(fn (Builder $q) => $q->whereNull('category_id')
                ->orWhereHas('category', fn (Builder $c) => $c->whereNotIn('slug', $slugs)));
    }

    public function url(?string $locale = null): string
    {
        return lroute('blog.show', ['slug' => $this->slug], $locale);
    }

    public function getAuthorDisplayAttribute(): ?string
    {
        return $this->author_name ?: $this->author?->name;
    }

    public function getReadingTimeAttribute(): int
    {
        return max(1, (int) ceil(Str::wordCount(strip_tags((string) $this->tr('body'))) / 200));
    }

    /** YouTube/Vimeo URL converted to an embeddable (cookie-less) iframe src, or null. */
    public function getVideoEmbedUrlAttribute(): ?string
    {
        return video_embed_url($this->video_url);
    }
}
