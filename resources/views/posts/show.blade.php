@php
    $title = $post->tr('title');
    $seoTitle = $post->tr('seo_title') ?: $title;
    $seoDescription = $post->tr('seo_description') ?: $post->tr('excerpt');
    $image = $post->featured_image ? url($post->imageUrl($post->featured_image)) : null;
    $missingEnglish = app()->getLocale() === 'en' && ! $post->hasTranslation('body');
@endphp

<x-site-layout :title="$seoTitle" :description="$seoDescription" :image="$image" type="article" :robots="$preview ? 'noindex, nofollow' : null">
    @if ($preview)
        @include('partials.preview-banner', ['record' => $post])
    @endif
    <x-slot:head>
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $title,
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'author' => ['@type' => 'Person', 'name' => $post->author_display ?? ($site['site_name'] ?? 'Nova Generacija')],
            'publisher' => ['@type' => 'Organization', 'name' => $site['site_name'] ?? 'Nova Generacija', 'logo' => asset('images/logo.png')],
            'image' => $image,
            'inLanguage' => $missingEnglish ? 'sr-Latn' : (app()->getLocale() === 'en' ? 'en' : 'sr-Latn'),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
        </script>
    </x-slot:head>

    <article>
        <header class="mx-auto max-w-[52rem] px-5 pt-10 lg:pt-16">
            <a href="{{ lroute('blog.index') }}" class="meta inline-flex items-center gap-1.5 font-semibold text-navy hover:text-signal">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.8 4.2a.75.75 0 0 1 0 1.06L8.06 10l4.74 4.74a.75.75 0 1 1-1.06 1.06l-5.27-5.27a.75.75 0 0 1 0-1.06l5.27-5.27a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/></svg>
                {{ __('site.posts.blog_title') }}
            </a>
            <h1 class="title-1 mt-4 text-navy">{{ $title }}</h1>
            @if ($post->tr('excerpt'))
                <p class="lead mt-5 !max-w-none">{{ $post->tr('excerpt') }}</p>
            @endif
            <div class="meta mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 border-y border-line py-4">
                @if ($post->author_display)<span class="font-semibold text-ink">{{ $post->author_display }}</span>@endif
                <time datetime="{{ $post->published_at?->toDateString() }}">{{ format_date($post->published_at) }}</time>
                <span>{{ __('site.posts.reading_time', ['min' => $post->reading_time]) }}</span>
                @if ($post->category)
                    <a href="{{ lroute('blog.index', ['kategorija' => $post->category->slug]) }}" class="tag">{{ $post->category->tr('name') }}</a>
                @endif
                @if ($post->program)
                    <a href="{{ $post->program->url() }}" class="tag">{{ $post->program->tr('title') }}</a>
                @endif
            </div>
        </header>

        @if ($post->featured_image || $post->featured_video)
            <figure class="mx-auto mt-10 max-w-[64rem] px-5">
                <x-media :image="$image" :video="$post->imageUrl($post->featured_video)" :alt="$post->image_alt ?? ''" :lazy="false" autoplay controls
                    class="aspect-[16/9] w-full rounded-lg bg-navy object-cover" />
            </figure>
        @endif

        <div class="mx-auto max-w-[52rem] px-5 py-10 lg:py-14">
            @if ($missingEnglish)
                <p class="mb-8 rounded-lg bg-mist p-4 text-ink-soft" lang="en">{{ __('site.posts.in_english_missing') }}</p>
            @endif

            @if ($post->video_embed_url)
                <div class="mb-10 aspect-video overflow-hidden rounded-lg bg-navy">
                    <iframe src="{{ $post->video_embed_url }}" title="{{ $title }}" class="h-full w-full" loading="lazy" allowfullscreen
                        allow="accelerometer; encrypted-media; gyroscope; picture-in-picture"></iframe>
                </div>
            @endif

            <div class="prose-ng" @if ($missingEnglish) lang="sr-Latn" @endif>{!! $post->tr('body') !!}</div>

            @if ($post->attachment)
                <a href="{{ $post->imageUrl($post->attachment) }}" class="btn btn-navy mt-10" download>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11m0 0-4-4m4 4 4-4M5 20h14"/></svg>
                    {{ __('site.cta.download_pdf') }}
                </a>
            @endif

            @include('partials.share', ['url' => $post->url(), 'title' => $title])
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="bg-mist">
            <div class="mx-auto max-w-[84rem] px-5 py-14 lg:px-8 lg:py-20">
                <x-section-head :title="__('site.posts.related')" />
                <div class="mt-10 grid gap-10 md:grid-cols-3">
                    @foreach ($related as $item)
                        <x-post-card :post="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-site-layout>
