@php
    $socials = array_filter([
        'Instagram' => $site['instagram'] ?? null,
        'TikTok' => $site['tiktok'] ?? null,
        'Facebook' => $site['facebook'] ?? null,
        'YouTube' => $site['youtube'] ?? null,
        'LinkedIn' => $site['linkedin'] ?? null,
    ]);
    $mapUrl = $site['map_embed'] ?? null;
    $mapAllowed = $mapUrl && str_starts_with($mapUrl, 'https://www.google.com/maps/embed');
@endphp

<x-site-layout :title="__('site.contact.title')" :description="__('site.contact.lead')">
    <x-page-header :title="__('site.contact.title')" :lead="__('site.contact.lead')" />

    <div class="mx-auto grid max-w-[84rem] gap-14 px-5 py-12 lg:grid-cols-[22rem_1fr] lg:gap-20 lg:px-8 lg:py-16">
        <aside>
            <h2 class="title-3 text-navy">{{ __('site.contact.details') }}</h2>
            <dl class="mt-5 space-y-4">
                @if (! empty($site['email']))
                    <div>
                        <dt class="meta">{{ __('site.contact.email') }}</dt>
                        <dd><a href="mailto:{{ $site['email'] }}" class="link text-lg">{{ $site['email'] }}</a></dd>
                    </div>
                @endif
                @if (! empty($site['phone']))
                    <div>
                        <dt class="meta">{{ __('site.join.phone') }}</dt>
                        <dd><a href="tel:{{ preg_replace('/[^\d+]/', '', $site['phone']) }}" class="link text-lg">{{ $site['phone'] }}</a></dd>
                    </div>
                @endif
                <div>
                    <dt class="meta">{{ __('site.about.seat') }}</dt>
                    <dd class="text-lg">{!! nl2br(e($site['address'] ?? ($site['city'] ?? 'Niš'))) !!}</dd>
                </div>
            </dl>

            @if ($socials)
                <h2 class="title-3 mt-10 text-navy">{{ __('site.contact.follow') }}</h2>
                <ul class="mt-4 flex flex-wrap gap-2">
                    @foreach ($socials as $label => $url)
                        <li><a href="{{ $url }}" target="_blank" rel="noopener" class="tag !px-3.5 !py-2 hover:bg-navy hover:text-white">{{ $label }}</a></li>
                    @endforeach
                </ul>
            @endif

            @if ($mapAllowed)
                <iframe src="{{ $mapUrl }}" title="{{ __('site.about.seat') }}" class="mt-10 aspect-square w-full rounded-lg border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            @endif
        </aside>

        <section id="poruka" class="scroll-mt-24">
            <h2 class="title-2 text-navy">{{ __('site.contact.form_title') }}</h2>
            <x-flash key="contact_success" :message="__('site.contact.success')" />
            <x-form-expired form="forms.contact" />
            @if ($errors->any())
                <p class="field-error mt-4" role="alert">{{ __('site.forms.errors') }}</p>
            @endif
            <form method="POST" action="{{ route('forms.contact') }}" class="mt-8 grid max-w-2xl gap-6" novalidate>
                @csrf
                <x-honeypot />
                <div class="grid gap-6 sm:grid-cols-2">
                    <x-field name="name" :label="__('site.contact.name')" required autocomplete="name" />
                    <x-field name="email" type="email" :label="__('site.contact.email')" required autocomplete="email" />
                    <x-field name="phone" type="tel" :label="__('site.contact.phone')" autocomplete="tel" />
                    <x-field name="subject" :label="__('site.contact.subject')" />
                </div>
                <x-field name="message" :label="__('site.contact.message')" required textarea :rows="6" />
                <x-consent />
                <div>
                    <button type="submit" class="btn btn-join">{{ __('site.contact.submit') }}</button>
                </div>
            </form>
        </section>
    </div>
</x-site-layout>
