<x-site-layout :title="__('site.campaigns.title')" :description="__('site.campaigns.lead')">
    <x-page-header :title="__('site.campaigns.title')" :lead="__('site.campaigns.lead')" />

    <div class="mx-auto max-w-[84rem] px-5 py-12 lg:px-8 lg:py-16">
        @if ($campaigns->isEmpty())
            <x-empty :message="__('site.campaigns.empty')" />
        @else
            <div class="grid gap-10 md:grid-cols-2">
                @foreach ($campaigns as $campaign)
                    <article class="group relative flex flex-col">
                        <div class="{{ $campaign->image || $campaign->video ? '' : 'placeholder-img' }} aspect-[16/9] overflow-hidden rounded-lg">
                            <x-media :image="$campaign->imageUrl($campaign->image)" :video="$campaign->image ? null : $campaign->imageUrl($campaign->video)" :alt="$campaign->image_alt ?? ''"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" />
                        </div>
                        <p class="mt-5 flex flex-wrap items-center gap-2">
                            <span @class(['tag', 'tag-coral' => $campaign->is_active])>{{ $campaign->is_active ? __('site.campaigns.active') : __('site.campaigns.closed') }}</span>
                            @if ($campaign->collect_signatures)
                                <span class="meta">{{ trans_choice('site.campaigns.signatures', $campaign->signatures_count, ['count' => number_format($campaign->signatures_count, 0, ',', '.')]) }}</span>
                            @endif
                        </p>
                        <h2 class="title-2 mt-3 text-navy">
                            <a href="{{ $campaign->url() }}" class="after:absolute after:inset-0 group-hover:text-signal">{{ $campaign->tr('title') }}</a>
                        </h2>
                        @if ($campaign->tr('summary'))
                            <p class="mt-3 text-ink-soft">{{ $campaign->tr('summary') }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-site-layout>
