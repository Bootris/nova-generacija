@php
    $title = $conference->tr('title');
    $image = $conference->cover_image ? url($conference->imageUrl($conference->cover_image)) : null;
    $agenda = $conference->agendaItems();
    $speakers = $conference->speakerItems();
@endphp

<x-site-layout :title="$title" :description="$conference->tr('summary')" :image="$image">
    <x-slot:head>
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Event',
            'name' => $title,
            'startDate' => $conference->starts_at->toIso8601String(),
            'endDate' => $conference->ends_at?->toIso8601String(),
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'location' => ['@type' => 'Place', 'name' => $conference->venue ?? $conference->city, 'address' => $conference->city],
            'image' => $image,
            'description' => $conference->tr('summary'),
            'organizer' => ['@type' => 'Organization', 'name' => $site['site_name'] ?? 'Nova Generacija', 'url' => url('/')],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
        </script>
    </x-slot:head>

    <section class="bg-navy text-white">
        <div class="mx-auto grid max-w-[84rem] gap-10 px-5 py-12 lg:grid-cols-[1.1fr_1fr] lg:px-8 lg:py-16">
            <div>
                <a href="{{ lroute('forum.index') }}" class="meta inline-flex items-center gap-1.5 font-semibold !text-navy-100 hover:!text-white">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.8 4.2a.75.75 0 0 1 0 1.06L8.06 10l4.74 4.74a.75.75 0 1 1-1.06 1.06l-5.27-5.27a.75.75 0 0 1 0-1.06l5.27-5.27a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/></svg>
                    {{ __('site.forum.title') }}
                </a>
                @if ($conference->edition)
                    <p class="mt-6 font-semibold text-coral">{{ $conference->edition }}</p>
                @endif
                <h1 class="title-1 mt-2">{{ $title }}</h1>
                @if ($conference->tr('summary'))
                    <p class="mt-5 text-lg text-navy-100">{{ $conference->tr('summary') }}</p>
                @endif
                <dl class="mt-8 grid gap-5 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm text-navy-100">{{ __('site.forum.when') }}</dt>
                        <dd class="mt-1 font-semibold">
                            {{ format_date($conference->starts_at) }}, {{ $conference->starts_at->format('H:i') }}@if ($conference->ends_at)–{{ $conference->ends_at->isSameDay($conference->starts_at) ? $conference->ends_at->format('H:i') : format_date($conference->ends_at) }}@endif
                        </dd>
                    </div>
                    @if ($conference->venue || $conference->city)
                        <div>
                            <dt class="text-sm text-navy-100">{{ __('site.forum.where') }}</dt>
                            <dd class="mt-1 font-semibold">{{ collect([$conference->venue, $conference->city])->filter()->implode(', ') }}</dd>
                        </div>
                    @endif
                </dl>
                @if ($conference->isUpcoming() && $conference->registration_url)
                    <a href="{{ $conference->registration_url }}" target="_blank" rel="noopener" class="btn btn-join mt-8">{{ __('site.cta.register') }}</a>
                @endif
            </div>
            @if ($image)
                <img src="{{ $image }}" alt="{{ $conference->image_alt ?? '' }}" class="aspect-[4/3] w-full rounded-lg object-cover lg:aspect-auto lg:h-full">
            @endif
        </div>
    </section>

    <div class="mx-auto grid max-w-[84rem] gap-14 px-5 py-14 lg:grid-cols-[1fr_24rem] lg:gap-20 lg:px-8 lg:py-20">
        <div>
            @if ($conference->tr('body'))
                <div class="prose-ng">{!! $conference->tr('body') !!}</div>
            @endif

            @if ($conference->video_embed_url)
                <h2 class="title-2 mt-14 text-navy">{{ __('site.forum.video') }}</h2>
                <div class="mt-6 aspect-video overflow-hidden rounded-lg bg-navy">
                    <iframe src="{{ $conference->video_embed_url }}" title="{{ $title }}" class="h-full w-full" loading="lazy" allowfullscreen
                        allow="accelerometer; encrypted-media; gyroscope; picture-in-picture"></iframe>
                </div>
            @endif
        </div>

        @if ($agenda)
            <aside>
                <h2 class="title-2 text-navy">{{ __('site.forum.agenda') }}</h2>
                <ol class="mt-6 border-l-2 border-navy-100">
                    @foreach ($agenda as $item)
                        <li class="relative pb-6 pl-6 last:pb-0">
                            <span class="absolute -left-[7px] top-1.5 h-3 w-3 rounded-full border-2 border-white bg-coral" aria-hidden="true"></span>
                            @if ($item['time'])<p class="font-display font-bold text-navy">{{ $item['time'] }}</p>@endif
                            <p class="font-semibold">{{ $item['title'] }}</p>
                            @if ($item['speaker'])<p class="meta">{{ $item['speaker'] }}</p>@endif
                        </li>
                    @endforeach
                </ol>
            </aside>
        @endif
    </div>

    @if ($speakers)
        <section class="bg-mist">
            <div class="mx-auto max-w-[84rem] px-5 py-14 lg:px-8 lg:py-20">
                <h2 class="title-2 text-navy">{{ __('site.forum.speakers') }}</h2>
                <ul class="mt-10 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($speakers as $speaker)
                        <li class="flex items-center gap-4">
                            @if ($speaker['photo'])
                                <img src="{{ $speaker['photo'] }}" alt="{{ $speaker['name'] }}" loading="lazy" class="h-20 w-20 shrink-0 rounded-full object-cover">
                            @else
                                <span class="grid h-20 w-20 shrink-0 place-items-center rounded-full bg-navy-100 font-display text-2xl font-extrabold text-navy/50" aria-hidden="true">{{ mb_substr($speaker['name'], 0, 1) }}</span>
                            @endif
                            <div>
                                <p class="font-display font-bold text-navy">{{ $speaker['name'] }}</p>
                                @if ($speaker['role'])<p class="meta">{{ $speaker['role'] }}</p>@endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if ($gallery = $conference->galleryUrls())
        <section class="mx-auto max-w-[84rem] px-5 py-14 lg:px-8">
            <h2 class="title-2 text-navy">{{ __('site.forum.gallery') }}</h2>
            @include('partials.gallery', ['images' => $gallery, 'alt' => $title])
        </section>
    @endif

    @if ($others->isNotEmpty())
        <section class="mx-auto max-w-[84rem] border-t border-line px-5 py-14 lg:px-8">
            <h2 class="title-3 text-navy">{{ __('site.forum.others') }}</h2>
            <ul class="mt-5 grid gap-3 sm:grid-cols-3">
                @foreach ($others as $other)
                    <li><a href="{{ $other->url() }}" class="link">{{ $other->edition ?? format_date($other->starts_at) }}: {{ $other->tr('title') }}</a></li>
                @endforeach
            </ul>
        </section>
    @endif
</x-site-layout>
