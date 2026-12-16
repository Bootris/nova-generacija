<x-site-layout :title="__('site.not_found')" robots="noindex">
    <section class="bg-pattern">
        <div class="mx-auto max-w-[84rem] px-5 py-24 lg:px-8 lg:py-32">
            <p class="font-display text-[7rem] font-extrabold leading-none text-navy/15" aria-hidden="true">404</p>
            <h1 class="title-1 mt-2 text-navy">{{ __('site.not_found') }}</h1>
            <p class="lead mt-4">{{ __('site.not_found_text') }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ lroute('home') }}" class="btn btn-navy">{{ __('site.nav.home') }}</a>
                <a href="{{ lroute('join') }}" class="btn btn-join">{{ __('site.cta.join') }}</a>
            </div>
        </div>
    </section>
</x-site-layout>
