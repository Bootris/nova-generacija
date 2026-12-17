@php
    $title = $activity->tr('title');
    $image = $activity->featured_image ? url($activity->imageUrl($activity->featured_image)) : null;
@endphp

<x-site-layout :title="$title" :description="\Illuminate\Support\Str::limit(strip_tags((string) $activity->tr('body')), 200)" :image="$image" type="article" :robots="$preview ? 'noindex, nofollow' : null">
    @if ($preview)
        @include('partials.preview-banner', ['record' => $activity])
    @endif
    <article>
        <header class="mx-auto max-w-[52rem] px-5 pt-10 lg:pt-16">
            <a href="{{ lroute('activities.index') }}" class="meta inline-flex items-center gap-1.5 font-semibold text-navy hover:text-signal">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.8 4.2a.75.75 0 0 1 0 1.06L8.06 10l4.74 4.74a.75.75 0 1 1-1.06 1.06l-5.27-5.27a.75.75 0 0 1 0-1.06l5.27-5.27a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/></svg>
                {{ __('site.activities.title') }}
            </a>
            <p class="mt-5 flex flex-wrap items-center gap-2">
                <span class="tag tag-coral">{{ $activity->kindLabel() }}</span>
                @if ($activity->program)
                    <a href="{{ $activity->program->url() }}" class="tag">{{ $activity->program->tr('title') }}</a>
                @endif
            </p>
            <h1 class="title-1 mt-4 text-navy">{{ $title }}</h1>
            <p class="meta mt-4 text-base">
                <time datetime="{{ $activity->happened_on->toDateString() }}">{{ format_date($activity->happened_on) }}</time>@if ($activity->location), {{ $activity->location }}@endif
            </p>
        </header>

        @if ($activity->featured_image || $activity->featured_video)
            <figure class="mx-auto mt-10 max-w-[64rem] px-5">
                <x-media :image="$image" :video="$activity->imageUrl($activity->featured_video)" :alt="$activity->image_alt ?? ''" :lazy="false" autoplay controls
                    class="aspect-[16/9] w-full rounded-lg bg-navy object-cover" />
            </figure>
        @endif

        <div class="mx-auto max-w-[52rem] px-5 py-10 lg:py-14">
            <div class="prose-ng">{!! $activity->tr('body') !!}</div>

            @if ($gallery = $activity->galleryUrls())
                @include('partials.gallery', ['images' => $gallery, 'alt' => $title])
            @endif

            @include('partials.share', ['url' => $activity->url(), 'title' => $title])
        </div>
    </article>

    @if ($more->isNotEmpty())
        <section class="bg-mist">
            <div class="mx-auto max-w-[84rem] px-5 py-14 lg:px-8">
                <x-section-head :title="__('site.activities.more')" :href="lroute('activities.index')" :link-label="__('site.cta.all_activities')" />
                <div class="mt-8 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($more as $item)
                        <x-activity-card :activity="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-site-layout>
