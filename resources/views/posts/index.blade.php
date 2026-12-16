@php
    $title = __("site.posts.{$type}_title");
    $lead = __("site.posts.{$type}_lead");
    $isBlog = $type === 'blog';
@endphp

<x-site-layout :title="$title" :description="$lead">
    <x-page-header :title="$title" :lead="$lead">
        @if ($filters->isNotEmpty())
            <nav class="mt-8 flex flex-wrap gap-2" aria-label="Filter">
                <a href="{{ lroute("{$type}.index") }}" @if (! $active) aria-current="true" @endif
                    class="tag !px-4 !py-2 !text-[0.95rem] {{ $active ? 'bg-white hover:bg-navy-100' : '!bg-navy !text-white' }}">{{ __('site.posts.all') }}</a>
                @foreach ($filters as $filter)
                    @php($label = $isBlog ? $filter->tr('name') : $filter->tr('title'))
                    <a href="{{ lroute("{$type}.index", [$filterKey => $filter->slug]) }}" @if ($active === $filter->slug) aria-current="true" @endif
                        class="tag !px-4 !py-2 !text-[0.95rem] {{ $active === $filter->slug ? '!bg-navy !text-white' : 'bg-white hover:bg-navy-100' }}">{{ $label }}</a>
                @endforeach
            </nav>
        @endif
    </x-page-header>

    <div class="mx-auto max-w-[84rem] px-5 py-12 lg:px-8 lg:py-16">
        @if ($posts->isEmpty())
            <x-empty :message="__('site.posts.empty')" />
        @elseif ($isBlog)
            <div class="grid gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" :large="$loop->first && $posts->onFirstPage()" @class(['sm:col-span-2' => $loop->first && $posts->onFirstPage()]) />
                @endforeach
            </div>
        @else
            <div class="border-t border-line">
                @foreach ($posts as $post)
                    <x-publication-row :post="$post" />
                @endforeach
            </div>
        @endif

        <div class="mt-12">{{ $posts->links() }}</div>
    </div>
</x-site-layout>
