@php
    use App\Models\Setting;
    use Illuminate\Support\Facades\Storage;

    $heroImage = !empty($site['hero_image']) ? Storage::disk('public')->url($site['hero_image']) : asset('images/hero.jpg');
    $heroVideo = !empty($site['hero_video']) ? Storage::disk('public')->url($site['hero_video']) : null;
    $heroFull = ($site['hero_layout'] ?? 'split') === 'full';
    $heroEffect = (bool) ($site['hero_effect'] ?? true);
    $english = app()->getLocale() === 'en';
    $heroMessages = collect([Setting::tr($site, 'hero_title')])
        ->merge(collect($site['hero_messages'] ?? [])->map(fn ($m) => $english && filled($m['text_en'] ?? null) ? $m['text_en'] : ($m['text'] ?? null)))
        ->filter(fn ($m) => filled($m))
        ->values();
    $heroMoving = $heroVideo || $heroEffect || $heroMessages->count() > 1;
    $heroMedia = ['heroImage' => $heroImage, 'heroVideo' => $heroVideo, 'effect' => $heroEffect];
    $stats = collect($site['stats'] ?? [])->filter(fn ($s) => filled($s['value'] ?? null));
    $statCols = [1 => 'lg:grid-cols-1', 2 => 'lg:grid-cols-2', 3 => 'lg:grid-cols-3', 4 => 'lg:grid-cols-4'][min(4, max(1, $stats->count()))];
@endphp

<x-site-layout>
    {{-- ===== 1. Hero: the mission in one sentence, in front of a photo or a looping video ===== --}}
    @if ($heroFull)
        <section class="relative isolate overflow-hidden bg-navy-deep text-white" data-hero>
            @include('partials.hero-media', $heroMedia + ['class' => 'absolute inset-0 -z-10'])
            <div class="hero-scrim absolute inset-0 -z-10" aria-hidden="true"></div>
            <div class="mx-auto flex min-h-[34rem] max-w-[84rem] items-center px-5 py-16 lg:min-h-[40rem] lg:px-8 lg:py-24">
                <div class="hero-in max-w-3xl">
                    @include('partials.hero-text', ['messages' => $heroMessages, 'dark' => true])
                </div>
            </div>
            @include('partials.hero-pause')
        </section>
    @else
        <section class="relative overflow-hidden bg-white" data-hero>
            <div class="mx-auto grid max-w-[84rem] lg:min-h-[36rem] lg:grid-cols-[1.05fr_1fr]">
                <div class="hero-in relative z-10 flex flex-col justify-center px-5 py-12 lg:px-8 lg:py-20">
                    @include('partials.hero-text', ['messages' => $heroMessages, 'dark' => false])
                </div>
                <div class="hero-in-late relative h-72 sm:h-96 lg:absolute lg:inset-y-0 lg:right-0 lg:h-auto lg:w-[48%]">
                    @include('partials.hero-media', $heroMedia + ['class' => 'rise h-full w-full'])
                    <span class="rise-edge" aria-hidden="true"></span>
                </div>
            </div>
            @include('partials.hero-pause')
        </section>
    @endif

    {{-- ===== 2. Numbers (only real ones, entered in the admin) ===== --}}
    @if ($stats->isNotEmpty())
        <section class="bg-navy text-white" aria-label="{{ __('site.about.facts') }}">
            <dl class="mx-auto grid max-w-[84rem] gap-8 px-5 py-10 sm:grid-cols-2 {{ $statCols }} lg:px-8">
                @foreach ($stats as $stat)
                    <div class="flex items-baseline gap-4 lg:block">
                        <dt class="sr-only">{{ app()->getLocale() === 'en' && filled($stat['label_en'] ?? null) ? $stat['label_en'] : $stat['label'] }}</dt>
                        <dd class="font-display text-5xl font-extrabold tracking-tight">{{ $stat['value'] }}</dd>
                        <dd class="mt-1 max-w-[16rem] text-navy-100" aria-hidden="true">{{ app()->getLocale() === 'en' && filled($stat['label_en'] ?? null) ? $stat['label_en'] : $stat['label'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    @endif

    {{-- ===== 3. Programs ===== --}}
    @if ($programs->isNotEmpty())
        <section class="mx-auto max-w-[84rem] px-5 py-16 lg:px-8 lg:py-24">
            <x-section-head :title="__('site.home.programs_title')" :lead="__('site.home.programs_lead')"
                :href="lroute('programs.index')" :link-label="__('site.cta.all_programs')" />
            <div class="mt-10 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($programs as $program)
                    <x-program-card :program="$program" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- ===== 4. Analysis and policy (blog categories) ===== --}}
    @if ($publications->isNotEmpty())
        <section class="bg-mist">
            <div class="mx-auto max-w-[84rem] px-5 py-16 lg:px-8 lg:py-20">
                <x-section-head :title="__('site.home.publications_title')" :lead="__('site.home.publications_lead')" />
                <div class="mt-6 border-t border-line">
                    @foreach ($publications as $post)
                        <x-publication-row :post="$post" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===== 5. Latest activities ===== --}}
    @if ($activities->isNotEmpty())
        <section class="mx-auto max-w-[84rem] px-5 py-16 lg:px-8 lg:py-24">
            <x-section-head :title="__('site.home.activities_title')" :lead="__('site.home.activities_lead')"
                :href="lroute('activities.index')" :link-label="__('site.cta.all_activities')" />
            <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($activities as $activity)
                    <x-activity-card :activity="$activity" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- ===== 6. Forum ===== --}}
    @if ($forum)
        <section class="bg-navy text-white">
            <div class="mx-auto grid max-w-[84rem] items-center gap-10 px-5 py-16 lg:grid-cols-[1fr_1.1fr] lg:px-8 lg:py-20">
                <div>
                    <p class="font-semibold text-coral">{{ $forum->isUpcoming() ? __('site.home.forum_upcoming') : __('site.home.forum_past') }}</p>
                    <h2 class="title-1 mt-3">{{ $forum->tr('title') }}</h2>
                    <p class="mt-4 text-lg text-navy-100">
                        <time datetime="{{ $forum->starts_at->toDateString() }}">{{ format_date($forum->starts_at) }}</time>@if ($forum->venue), {{ $forum->venue }}@endif @if ($forum->city) ({{ $forum->city }})@endif
                    </p>
                    @if ($forum->tr('summary'))
                        <p class="mt-4 max-w-xl text-navy-100/90">{{ $forum->tr('summary') }}</p>
                    @endif
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ $forum->url() }}" class="btn btn-join">{{ __('site.cta.forum_details') }}</a>
                        @if ($forum->isUpcoming() && $forum->registration_url)
                            <a href="{{ $forum->registration_url }}" class="btn btn-line-light" target="_blank" rel="noopener">{{ __('site.cta.register') }}</a>
                        @endif
                    </div>
                </div>
                @if ($forum->cover_image)
                    <img src="{{ $forum->imageUrl($forum->cover_image) }}" alt="{{ $forum->image_alt ?? '' }}" loading="lazy" class="aspect-[16/10] w-full rounded-lg object-cover">
                @endif
            </div>
        </section>
    @endif

    {{-- ===== 7. From the blog ===== --}}
    @if ($blogPosts->isNotEmpty())
        <section class="mx-auto max-w-[84rem] px-5 py-16 lg:px-8 lg:py-24">
            <x-section-head :title="__('site.home.blog_title')" :href="lroute('blog.index')" :link-label="__('site.cta.all_blog')" />
            <div class="mt-10 grid gap-10 md:grid-cols-2">
                @foreach ($blogPosts as $post)
                    <x-post-card :post="$post" large />
                @endforeach
            </div>
        </section>
    @endif

    {{-- ===== 8. Photo strip ===== --}}
    @if ($photos->isNotEmpty())
        <section class="py-4" aria-label="{{ __('site.home.photos_title') }}">
            <div class="scroller px-5 lg:px-8" data-scroller tabindex="0">
                @foreach ($photos as $photo)
                    <figure class="w-[78vw] sm:w-[26rem]">
                        <img src="{{ $photo->url() }}" alt="{{ $photo->tr('alt') }}" loading="lazy" class="h-64 w-full rounded-lg object-cover sm:h-72">
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ===== 9. In the media ===== --}}
    @if ($mentions->isNotEmpty())
        <section class="mx-auto max-w-[84rem] px-5 py-16 lg:px-8 lg:py-20">
            <div class="flex items-end justify-between gap-4">
                <x-section-head :title="__('site.home.media_title')" />
                <div class="hidden gap-2 sm:flex">
                    <button type="button" data-scroll="media" data-dir="-1" class="rounded-full border border-line p-2.5 text-navy hover:border-navy" aria-label="{{ __('site.home.prev') }}">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.8 4.2a.75.75 0 0 1 0 1.06L8.06 10l4.74 4.74a.75.75 0 1 1-1.06 1.06l-5.27-5.27a.75.75 0 0 1 0-1.06l5.27-5.27a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/></svg>
                    </button>
                    <button type="button" data-scroll="media" data-dir="1" class="rounded-full border border-line p-2.5 text-navy hover:border-navy" aria-label="{{ __('site.home.next') }}">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.2 15.8a.75.75 0 0 1 0-1.06L11.94 10 7.2 5.26A.75.75 0 1 1 8.26 4.2l5.27 5.27a.75.75 0 0 1 0 1.06L8.26 15.8a.75.75 0 0 1-1.06 0Z" clip-rule="evenodd"/></svg>
                    </button>
                </div>
            </div>
            <ul id="media" class="scroller mt-8" tabindex="0">
                @foreach ($mentions as $mention)
                    <li class="w-[80vw] sm:w-80">
                        <a href="{{ $mention->url }}" target="_blank" rel="noopener" class="flex h-full flex-col rounded-lg border border-line p-6 transition hover:border-navy">
                            <span class="font-display font-bold text-navy">{{ $mention->outlet }}</span>
                            <span class="mt-3 flex-1 text-lg leading-snug">{{ $mention->title }}</span>
                            <time class="meta mt-5" datetime="{{ $mention->published_on->toDateString() }}">{{ format_date($mention->published_on) }}</time>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a href="{{ lroute('media') }}" class="link mt-6 inline-block">{{ __('site.cta.all_media') }}</a>
        </section>
    @endif

    {{-- ===== 10. Join, full width ===== --}}
    <section class="band-rise bg-coral">
        <div class="mx-auto flex max-w-[84rem] flex-col items-start gap-8 px-5 py-14 lg:flex-row lg:items-center lg:justify-between lg:px-8 lg:py-16">
            <div>
                <h2 class="title-1 text-navy-deep">{{ __('site.home.join_title') }}</h2>
                <p class="mt-3 max-w-xl text-lg text-navy-deep/85">{{ __('site.home.join_text') }}</p>
            </div>
            <a href="{{ lroute('join') }}" class="btn btn-navy shrink-0 px-7 py-4 text-base">{{ __('site.cta.join') }}</a>
        </div>
    </section>

    {{-- ===== 11. Partners ===== --}}
    @if ($partners->isNotEmpty())
        <section class="mx-auto max-w-[84rem] px-5 py-14 lg:px-8">
            <h2 class="meta font-semibold text-navy">{{ __('site.home.partners_title') }}</h2>
            <ul class="mt-6 flex flex-wrap items-center gap-x-10 gap-y-6">
                @foreach ($partners as $partner)
                    <li>
                        @php($logo = $partner->imageUrl($partner->logo))
                        <a @if ($partner->url) href="{{ $partner->url }}" target="_blank" rel="noopener" @endif class="block">
                            @if ($logo)
                                <img src="{{ $logo }}" alt="{{ $partner->name }}" loading="lazy" class="h-12 w-auto opacity-70 grayscale transition hover:opacity-100 hover:grayscale-0">
                            @else
                                <span class="font-display font-bold text-ink-soft">{{ $partner->name }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</x-site-layout>
