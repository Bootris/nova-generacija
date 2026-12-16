<x-site-layout :title="__('site.newsletter.unsubscribed_title')" robots="noindex">
    <x-page-header :title="__('site.newsletter.unsubscribed_title')" :lead="__('site.newsletter.unsubscribed_text')">
        <a href="{{ lroute('home') }}" class="btn btn-navy mt-8">{{ __('site.nav.home') }}</a>
    </x-page-header>
</x-site-layout>
