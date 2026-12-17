@php
    $title = $campaign->tr('title');
    $image = $campaign->image ? url($campaign->imageUrl($campaign->image)) : null;
    $count = $campaign->signatures_count;
    $goal = $campaign->signature_goal;
    $countLabel = trans_choice('site.campaigns.signatures', $count, ['count' => number_format($count, 0, ',', '.')]);
@endphp

<x-site-layout :title="$title" :description="$campaign->tr('summary')" :image="$image">
    <x-page-header :title="$title" :lead="$campaign->tr('summary')" :back="lroute('campaigns.index')" :back-label="__('site.campaigns.title')" />

    <div class="mx-auto grid max-w-[84rem] gap-14 px-5 py-12 lg:grid-cols-[1fr_26rem] lg:gap-20 lg:px-8 lg:py-16">
        <div>
            @if ($image || $campaign->video)
                <x-media :image="$image" :video="$campaign->imageUrl($campaign->video)" :alt="$campaign->image_alt ?? ''" :lazy="false" autoplay controls
                    class="mb-10 aspect-[16/9] w-full rounded-lg bg-navy object-cover" />
            @endif
            <div class="prose-ng">{!! $campaign->tr('body') !!}</div>
            @include('partials.share', ['url' => $campaign->url(), 'title' => $title])
        </div>

        @if ($campaign->collect_signatures)
            <aside id="potpis" class="scroll-mt-28 lg:sticky lg:top-28 lg:self-start">
                <div class="rounded-xl bg-white p-6 shadow-[0_1px_0_var(--color-line),0_12px_32px_-16px_rgb(2_47_112/0.25)] ring-1 ring-line sm:p-8">
                    <h2 class="title-2 text-navy">{{ __('site.campaign.sign_title') }}</h2>
                    <p class="mt-2 font-display text-lg font-bold text-navy">{{ $countLabel }}</p>
                    @if ($goal)
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-navy-100" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $goal }}" aria-valuenow="{{ $count }}" aria-label="{{ $countLabel }}">
                            <div class="h-full rounded-full bg-coral" style="width: {{ min(100, round($count / max($goal, 1) * 100)) }}%"></div>
                        </div>
                        <p class="meta mt-1.5">{{ __('site.campaigns.goal', ['goal' => number_format($goal, 0, ',', '.')]) }}</p>
                    @endif

                    <x-flash key="signed" :message="__('site.campaign.signed')" />

                    @if ($campaign->acceptsSignatures())
                        <x-form-expired form="forms.campaign.sign" />
                        @if ($errors->any())
                            <p class="field-error mt-4" role="alert" data-form-errors>{{ __('site.forms.errors') }}</p>
                        @endif
                        <form method="POST" action="{{ route('forms.campaign.sign', $campaign) }}" class="mt-6 grid gap-4" novalidate data-guard>
                            @csrf
                            <x-honeypot />
                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                                <x-field name="first_name" :label="__('site.campaign.first_name')" required autocomplete="given-name" />
                                <x-field name="last_name" :label="__('site.campaign.last_name')" required autocomplete="family-name" />
                                <x-field name="city" :label="__('site.campaign.city')" autocomplete="address-level2" />
                                <x-field name="country" :label="__('site.campaign.country')" autocomplete="country-name" />
                            </div>
                            <x-field name="email" type="email" :label="__('site.campaign.email')" :hint="__('site.campaign.email_hint')" required autocomplete="email" />
                            <x-field name="phone" type="tel" :label="__('site.campaign.phone')" autocomplete="tel" />
                            <x-field name="reason" :label="__('site.campaign.reason')" textarea :rows="3" />
                            <x-consent />
                            <x-submit :label="__('site.campaign.submit')" class="w-full justify-center" />
                        </form>
                    @else
                        <p class="mt-6 rounded-lg bg-mist p-4 text-ink-soft">{{ __('site.campaign.closed') }}</p>
                    @endif
                </div>
            </aside>
        @endif
    </div>
</x-site-layout>
