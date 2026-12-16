@props(['post', 'large' => false, 'showImage' => true])

<article {{ $attributes->class('group relative flex h-full flex-col') }}>
    @if ($showImage)
        <div class="{{ $post->featured_image || $post->featured_video ? '' : 'placeholder-img' }} overflow-hidden rounded-lg {{ $large ? 'aspect-[16/10]' : 'aspect-[3/2]' }}">
            <x-media :image="$post->imageUrl($post->featured_image)" :video="$post->featured_image ? null : $post->imageUrl($post->featured_video)" :alt="$post->image_alt ?? ''"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" />
        </div>
    @endif
    <div class="{{ $showImage ? 'mt-4' : '' }} flex flex-1 flex-col">
        <p class="meta flex flex-wrap items-center gap-x-3 gap-y-1">
            <span class="font-semibold text-navy">{{ $post->category?->tr('name') ?? $post->program?->tr('title') ?? __('site.nav.blog') }}</span>
            <time datetime="{{ $post->published_at?->toDateString() }}">{{ format_date($post->published_at) }}</time>
        </p>
        <h3 class="{{ $large ? 'title-2' : 'title-3' }} mt-2 text-navy">
            <a href="{{ $post->url() }}" class="after:absolute after:inset-0 group-hover:text-signal">{{ $post->tr('title') }}</a>
        </h3>
        @if ($post->tr('excerpt'))
            <p class="mt-2 line-clamp-3 text-ink-soft">{{ $post->tr('excerpt') }}</p>
        @endif
        @if ($post->author_display)
            <p class="meta mt-3">{{ $post->author_display }}</p>
        @endif
    </div>
</article>
