<x-site-layout :title="__('site.media.title')" :description="__('site.media.lead')">
    <x-page-header :title="__('site.media.title')" :lead="__('site.media.lead')" />

    <div class="mx-auto max-w-[64rem] px-5 py-12 lg:py-16">
        @forelse ($mentions as $mention)
            <article class="group relative grid gap-1 border-b border-line py-6 sm:grid-cols-[11rem_1fr] sm:gap-8 {{ $loop->first ? 'border-t' : '' }}">
                <div class="meta">
                    <p class="font-semibold text-navy">{{ $mention->outlet }}</p>
                    <time datetime="{{ $mention->published_on->toDateString() }}">{{ format_date($mention->published_on) }}</time>
                </div>
                <h2 class="text-lg font-semibold leading-snug">
                    <a href="{{ $mention->url }}" target="_blank" rel="noopener" class="after:absolute after:inset-0 group-hover:text-signal" @if ($mention->language !== app()->getLocale()) hreflang="{{ $mention->language }}" @endif>{{ $mention->title }}</a>
                    @if ($mention->language === 'en' && app()->getLocale() === 'sr')<span class="meta font-normal">({{ __('site.media.english') }})</span>@endif
                </h2>
            </article>
        @empty
            <x-empty :message="__('site.media.empty')" />
        @endforelse

        <div class="mt-10">{{ $mentions->links() }}</div>
    </div>
</x-site-layout>
