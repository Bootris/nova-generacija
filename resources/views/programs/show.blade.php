<x-site-layout :title="$program->tr('title')" :description="$program->tr('summary')"
    :image="$program->image ? url($program->imageUrl($program->image)) : null">
    <x-page-header :title="$program->tr('title')" :lead="$program->tr('summary')" :back="lroute('programs.index')" :back-label="__('site.nav.programs')">
        <x-ng-icon :name="$program->icon" class="mt-6 h-10 w-10 text-navy" />
    </x-page-header>

    <section class="mx-auto grid max-w-[84rem] gap-12 px-5 py-14 lg:grid-cols-[1fr_20rem] lg:gap-20 lg:px-8 lg:py-20">
        <div>
            @if ($program->image)
                <img src="{{ $program->imageUrl($program->image) }}" alt="{{ $program->image_alt ?? '' }}" class="mb-10 aspect-[16/9] w-full rounded-lg object-cover">
            @endif
            <div class="prose-ng">{!! $program->tr('description') !!}</div>
        </div>
        <aside class="space-y-8">
            @if ($program->tr('target_group'))
                <div class="rounded-lg bg-mist p-6">
                    <h2 class="font-display font-bold text-navy">{{ __('site.programs.target_group') }}</h2>
                    <p class="mt-2">{{ $program->tr('target_group') }}</p>
                </div>
            @endif
            <a href="{{ lroute('join') }}" class="btn btn-join w-full">{{ __('site.cta.join') }}</a>
        </aside>
    </section>

    @if ($activities->isNotEmpty())
        <section class="mx-auto max-w-[84rem] px-5 pb-16 lg:px-8">
            <x-section-head :title="__('site.programs.activities')" :href="lroute('activities.index', ['program' => $program->slug])" :link-label="__('site.cta.all_activities')" />
            <div class="mt-8 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($activities as $activity)
                    <x-activity-card :activity="$activity" />
                @endforeach
            </div>
        </section>
    @endif

    @if ($posts->isNotEmpty())
        <section class="mx-auto max-w-[84rem] px-5 pb-16 lg:px-8">
            <x-section-head :title="__('site.programs.publications')" />
            <div class="mt-4 border-t border-line">
                @foreach ($posts as $post)
                    <x-publication-row :post="$post" />
                @endforeach
            </div>
        </section>
    @endif

    @if ($gallery = $program->galleryUrls())
        <section class="mx-auto max-w-[84rem] px-5 pb-16 lg:px-8">
            <x-section-head :title="__('site.programs.gallery')" />
            @include('partials.gallery', ['images' => $gallery, 'alt' => $program->tr('title')])
        </section>
    @endif

    @if ($others->isNotEmpty())
        <section class="bg-mist">
            <div class="mx-auto max-w-[84rem] px-5 py-14 lg:px-8">
                <h2 class="title-3 text-navy">{{ __('site.programs.others') }}</h2>
                <ul class="mt-5 flex flex-wrap gap-3">
                    @foreach ($others as $other)
                        <li><a href="{{ $other->url() }}" class="tag !px-4 !py-2.5 !text-[0.95rem] hover:bg-navy hover:text-white">{{ $other->tr('title') }}</a></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
</x-site-layout>
