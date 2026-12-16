@props(['activity'])

<article class="group relative flex h-full flex-col">
    <div class="{{ $activity->featured_image || $activity->featured_video ? '' : 'placeholder-img' }} relative aspect-[4/3] overflow-hidden rounded-lg">
        <x-media :image="$activity->imageUrl($activity->featured_image)" :video="$activity->featured_image ? null : $activity->imageUrl($activity->featured_video)" :alt="$activity->image_alt ?? ''"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" />
        <span class="tag tag-coral absolute left-3 top-3">{{ $activity->kindLabel() }}</span>
    </div>
    <p class="meta mt-4">
        <time datetime="{{ $activity->happened_on->toDateString() }}">{{ format_date($activity->happened_on) }}</time>@if ($activity->location), {{ $activity->location }}@endif
    </p>
    <h3 class="title-3 mt-1.5 text-navy">
        <a href="{{ $activity->url() }}" class="after:absolute after:inset-0 group-hover:text-signal">{{ $activity->tr('title') }}</a>
    </h3>
</article>
