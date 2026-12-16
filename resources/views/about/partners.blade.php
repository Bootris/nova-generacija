<x-site-layout :title="__('site.partners.title')" :description="__('site.partners.lead')">
    <x-page-header :title="__('site.partners.title')" :lead="__('site.partners.lead')" :back="lroute('about')" :back-label="__('site.nav.about')" />

    <div class="mx-auto max-w-[84rem] px-5 py-14 lg:px-8 lg:py-20">
        @forelse ($groups as $kind => $partners)
            <section class="{{ $loop->first ? '' : 'mt-16' }}">
                <h2 class="title-2 text-navy">{{ __('site.partners.kinds.' . $kind) }}</h2>
                <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($partners as $partner)
                        <li>
                            <a @if ($partner->url) href="{{ $partner->url }}" target="_blank" rel="noopener" @endif
                                class="flex h-36 flex-col items-center justify-center gap-3 rounded-lg border border-line p-6 text-center transition {{ $partner->url ? 'hover:border-navy' : '' }}">
                                @if ($partner->logo)
                                    <img src="{{ $partner->imageUrl($partner->logo) }}" alt="{{ $partner->name }}" loading="lazy" class="max-h-16 w-auto">
                                @else
                                    <span class="font-display font-bold text-navy">{{ $partner->name }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <x-empty :message="__('site.partners.empty')" />
        @endforelse

        <p class="mt-16 text-lg">
            <a href="{{ lroute('contact') }}" class="link">{{ __('site.partners.cta') }}</a>
        </p>
    </div>
</x-site-layout>
