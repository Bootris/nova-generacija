<x-site-layout :title="$page->tr('title')">
    <x-page-header :title="$page->tr('title')" />
    <div class="mx-auto max-w-[52rem] px-5 py-12 lg:py-16">
        @if (app()->getLocale() === 'en' && ! $page->hasTranslation('body'))
            <p class="mb-8 rounded-lg bg-mist p-4 text-ink-soft">{{ __('site.posts.in_english_missing') }}</p>
        @endif
        <div class="prose-ng">{!! $page->tr('body') !!}</div>
        <p class="meta mt-12">{{ __('site.pages.updated', ['date' => format_date($page->updated_at)]) }}</p>
    </div>
</x-site-layout>
