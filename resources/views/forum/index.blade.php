<x-site-layout :title="__('site.forum.title')" :description="__('site.forum.lead')">
    <x-page-header :title="__('site.forum.title')" :lead="__('site.forum.lead')" />

    <div class="mx-auto max-w-[84rem] px-5 py-12 lg:px-8 lg:py-16">
        @if ($upcoming->isEmpty() && $past->isEmpty())
            <x-empty :message="__('site.forum.empty')">
                <a href="#newsletter" class="link mt-4 inline-block">{{ __('site.newsletter.title') }}</a>
            </x-empty>
        @endif

        @foreach ($upcoming as $conference)
            <section class="grid overflow-hidden rounded-xl bg-navy text-white lg:grid-cols-2 {{ $loop->first ? '' : 'mt-8' }}">
                <div class="p-8 lg:p-12">
                    <p class="font-semibold text-coral">{{ __('site.forum.upcoming') }}@if ($conference->edition) · {{ $conference->edition }}@endif</p>
                    <h2 class="title-1 mt-3">{{ $conference->tr('title') }}</h2>
                    <p class="mt-4 text-lg text-navy-100">
                        {{ format_date($conference->starts_at) }}@if ($conference->venue), {{ $conference->venue }}@endif
                    </p>
                    @if ($conference->tr('summary'))
                        <p class="mt-4 text-navy-100/90">{{ $conference->tr('summary') }}</p>
                    @endif
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ $conference->url() }}" class="btn btn-join">{{ __('site.cta.forum_details') }}</a>
                        @if ($conference->registration_url)
                            <a href="{{ $conference->registration_url }}" target="_blank" rel="noopener" class="btn btn-line-light">{{ __('site.cta.register') }}</a>
                        @endif
                    </div>
                </div>
                @if ($conference->cover_image)
                    <img src="{{ $conference->imageUrl($conference->cover_image) }}" alt="{{ $conference->image_alt ?? '' }}" class="h-full min-h-64 w-full object-cover">
                @endif
            </section>
        @endforeach

        @if ($past->isNotEmpty())
            <section class="{{ $upcoming->isNotEmpty() ? 'mt-20' : '' }}">
                <h2 class="title-2 text-navy">{{ __('site.forum.past') }}</h2>
                <div class="mt-8 grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($past as $conference)
                        <article class="group relative">
                            <div class="{{ $conference->cover_image ? '' : 'placeholder-img' }} aspect-[3/2] overflow-hidden rounded-lg">
                                @if ($conference->cover_image)
                                    <img src="{{ $conference->imageUrl($conference->cover_image) }}" alt="{{ $conference->image_alt ?? '' }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                                @endif
                            </div>
                            <p class="meta mt-4">{{ $conference->edition ?? format_date($conference->starts_at) }}</p>
                            <h3 class="title-3 mt-1 text-navy">
                                <a href="{{ $conference->url() }}" class="after:absolute after:inset-0 group-hover:text-signal">{{ $conference->tr('title') }}</a>
                            </h3>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-site-layout>
