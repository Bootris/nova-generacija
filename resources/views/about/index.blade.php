@php
    use App\Models\Setting;

    $values = collect(preg_split('/\R/', (string) Setting::tr($site, 'about_values', '')))->map(fn ($v) => trim($v))->filter();
    $facts = array_filter([
        __('site.about.founded') => $site['founded_year'] ?? null,
        __('site.about.registered') => $site['registered_on'] ?? null,
        __('site.about.seat') => $site['city'] ?? null,
        __('site.about.registration_number') => $site['registration_number'] ?? null,
        __('site.about.tax_id') => $site['tax_id'] ?? null,
    ]);
@endphp

<x-site-layout :title="__('site.about.title')" :description="Setting::tr($site, 'about_mission')">
    <x-page-header :title="__('site.about.title')" :lead="Setting::tr($site, 'about_mission') ?? __('site.about.lead')" />

    <section class="mx-auto grid max-w-[84rem] gap-12 px-5 py-14 lg:grid-cols-[1fr_20rem] lg:gap-20 lg:px-8 lg:py-20">
        <div>
            <h2 class="title-2 text-navy">{{ __('site.about.history') }}</h2>
            <div class="prose-ng mt-6">
                <x-prose-text :text="Setting::tr($site, 'about_history', '')" />
            </div>

            @if ($values->isNotEmpty())
                <h2 class="title-2 mt-16 text-navy">{{ __('site.about.values') }}</h2>
                <ul class="mt-6 grid gap-x-10 gap-y-6 sm:grid-cols-2">
                    @foreach ($values as $value)
                        @php([$name, $text] = array_pad(explode(':', $value, 2), 2, null))
                        <li class="border-l-4 border-coral pl-5">
                            <p class="font-display text-lg font-bold text-navy">{{ trim($name) }}</p>
                            @if ($text)<p class="mt-1 text-ink-soft">{{ trim($text) }}</p>@endif
                        </li>
                    @endforeach
                </ul>
            @endif

            @if ($nonpartisan = Setting::tr($site, 'about_nonpartisan'))
                <div class="mt-16 rounded-lg bg-mist p-7">
                    <h2 class="title-3 text-navy">{{ __('site.about.nonpartisan') }}</h2>
                    <p class="mt-3 max-w-2xl">{{ $nonpartisan }}</p>
                </div>
            @endif
        </div>

        <aside class="space-y-10">
            @if ($facts)
                <div>
                    <h2 class="title-3 text-navy">{{ __('site.about.facts') }}</h2>
                    <dl class="mt-4 divide-y divide-line border-y border-line">
                        @foreach ($facts as $label => $value)
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-ink-soft">{{ $label }}</dt>
                                <dd class="text-right font-semibold">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            @endif
            <nav class="grid gap-3">
                <a href="{{ lroute('team') }}" class="link">{{ __('site.about.team_link') }}</a>
                <a href="{{ lroute('partners') }}" class="link">{{ __('site.about.partners_link') }}</a>
                <a href="{{ lroute('contact') }}" class="link">{{ __('site.nav.contact') }}</a>
            </nav>
            <a href="{{ lroute('join') }}" class="btn btn-join w-full">{{ __('site.cta.join') }}</a>
        </aside>
    </section>

    @if ($board->isNotEmpty())
        <section class="bg-mist">
            <div class="mx-auto max-w-[84rem] px-5 py-14 lg:px-8 lg:py-20">
                <x-section-head :title="__('site.about.board')" :href="lroute('team')" :link-label="__('site.about.team_link')" />
                @include('about.partials.members', ['members' => $board])
            </div>
        </section>
    @endif
</x-site-layout>
