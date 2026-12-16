<?php

namespace App\Http\Resources;

use App\Http\Resources\Concerns\ResolvesMedia;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Full post — used on the single-post endpoint (includes body). Text follows ?lang=. */
class PostResource extends JsonResource
{
    use ResolvesMedia;

    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'type' => $this->type,
            'url' => $this->url(),
            'title' => $this->tr('title'),
            'excerpt' => $this->tr('excerpt'),
            'body_html' => $this->tr('body'),
            'translated' => $this->hasTranslation('body'),
            'cover_url' => $this->mediaUrl($this->featured_image),
            'cover_alt' => $this->image_alt,
            'attachment_url' => $this->mediaUrl($this->attachment),
            'video_embed' => $this->video_embed_url,
            'author' => $this->author_display,
            'reading_time' => $this->reading_time,
            'category' => $this->whenLoaded('category', fn () => $this->category ? [
                'slug' => $this->category->slug,
                'name' => $this->category->tr('name'),
            ] : null),
            'program' => $this->whenLoaded('program', fn () => $this->program ? [
                'slug' => $this->program->slug,
                'title' => $this->program->tr('title'),
            ] : null),
            'published_at' => optional($this->published_at)->toIso8601String(),
            'seo' => [
                'title' => $this->tr('seo_title') ?: $this->tr('title'),
                'description' => $this->tr('seo_description') ?: $this->tr('excerpt'),
            ],
        ];
    }
}
