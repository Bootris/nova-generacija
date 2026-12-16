@props(['post'])

{{-- Text as a list row (home: "Analize i javne politike", programme pages). --}}
<article class="group relative grid gap-2 border-b border-line py-6 sm:grid-cols-[10rem_1fr] sm:gap-8">
    <div class="meta flex gap-3 sm:flex-col sm:gap-1">
        @if ($post->category)<span class="font-semibold text-navy">{{ $post->category->tr('name') }}</span>@endif
        <time datetime="{{ $post->published_at?->toDateString() }}">{{ format_date($post->published_at) }}</time>
    </div>
    <div>
        <h3 class="title-3 text-navy">
            <a href="{{ $post->url() }}" class="after:absolute after:inset-0 group-hover:text-signal">{{ $post->tr('title') }}</a>
        </h3>
        @if ($post->tr('excerpt'))
            <p class="mt-2 max-w-3xl text-ink-soft">{{ $post->tr('excerpt') }}</p>
        @endif
        <p class="meta mt-3 flex flex-wrap gap-x-4 gap-y-1">
            @if ($post->author_display)<span>{{ $post->author_display }}</span>@endif
            @if ($post->program)<span>{{ $post->program->tr('title') }}</span>@endif
            @if ($post->attachment)<span class="font-semibold text-navy">PDF</span>@endif
        </p>
    </div>
</article>
