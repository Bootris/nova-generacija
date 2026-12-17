@props(['title' => null, 'description' => null, 'image' => null, 'type' => 'website', 'robots' => null])

@php
    use App\Models\Setting;
    use Illuminate\Support\Facades\Storage;

    // Error pages (404) render outside the web middleware, without the shared error bag.
    $errors ??= new \Illuminate\Support\ViewErrorBag;

    $locale = in_array(app()->getLocale(), site_locales(), true) ? app()->getLocale() : site_locales()[0];
    $siteName = $site['site_name'] ?? config('site.name');
    $tagline = Setting::tr($site, 'tagline', config('site.tagline'));
    $pageTitle = $title ? "{$title} | {$siteName}" : (Setting::tr($site, 'seo_title') ?? "{$siteName} | {$tagline}");
    $pageDescription = \Illuminate\Support\Str::limit(strip_tags($description ?? Setting::tr($site, 'seo_description', __('site.meta.description'))), 300);

    $media = fn (?string $path) => $path ? Storage::disk('public')->url($path) : null;
    $logoMark = asset('images/logo-mark.png');
    $logoWhite = $media($site['logo_white'] ?? null) ?? asset('images/logo-white.png');
    $favicon = $media($site['favicon'] ?? null) ?? asset('images/favicon.png');
    $ogImage = $image ?? (($og = $media($site['og_image'] ?? null)) ? url($og) : asset('images/hero.jpg'));

    // Brand tokens: Admin → Podešavanja → Identitet wins over config/site.php.
    $brand = config('site.brand');
    $brand['blue'] = $site['brand_blue'] ?? null ?: $brand['blue'];
    $brand['accent'] = $site['brand_accent'] ?? null ?: $brand['accent'];

    $nav = [
        ['label' => __('site.nav.home'), 'href' => lroute('home'), 'exact' => true],
        ['label' => __('site.nav.about'), 'href' => lroute('about'), 'children' => [
            ['label' => __('site.nav.who_we_are'), 'href' => lroute('about')],
            ['label' => __('site.nav.team'), 'href' => lroute('team')],
            ['label' => __('site.nav.partners'), 'href' => lroute('partners')],
            ['label' => __('site.nav.contact'), 'href' => lroute('contact')],
        ]],
        ['label' => __('site.nav.programs'), 'href' => lroute('programs.index')],
        ['label' => __('site.nav.activities'), 'href' => lroute('activities.index')],
        config('site.features.forum') ? ['label' => __('site.nav.forum'), 'href' => lroute('forum.index')] : null,
        ['label' => __('site.nav.blog'), 'href' => lroute('blog.index')],
        ['label' => __('site.nav.media'), 'href' => lroute('media')],
    ];
    $nav = array_values(array_filter($nav));

    $current = url()->current();
    $isActive = function (array $item) use ($current): bool {
        foreach (array_merge([$item], $item['children'] ?? []) as $link) {
            if ($current === $link['href'] || (empty($item['exact']) && str_starts_with($current, $link['href'] . '/'))) {
                return true;
            }
        }

        return false;
    };

    $socials = array_filter([
        'Instagram' => $site['instagram'] ?? null,
        'TikTok' => $site['tiktok'] ?? null,
        'Facebook' => $site['facebook'] ?? null,
        'YouTube' => $site['youtube'] ?? null,
        'LinkedIn' => $site['linkedin'] ?? null,
    ]);

    $analytics = $site['analytics_provider'] ?? null;
@endphp
<!DOCTYPE html>
<html lang="{{ $locale === 'sr' ? 'sr-Latn' : 'en' }}" class="scroll-pt-28">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @if ($robots)<meta name="robots" content="{{ $robots }}">@endif
    <meta name="theme-color" content="{{ $brand['blue'] }}">
    <link rel="canonical" href="{{ $current }}">
    @foreach (site_locales() as $alt)
        <link rel="alternate" hreflang="{{ $alt }}" href="{{ switch_locale_url($alt) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ switch_locale_url(site_locales()[0]) }}">

    <meta property="og:title" content="{{ $title ?? $siteName }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:url" content="{{ $current }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="{{ $locale === 'sr' ? 'sr_RS' : 'en_GB' }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ $favicon }}" type="image/png">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ urlencode($brand['font_heading']) }}:wght@600;700;800&family={{ urlencode($brand['font_body']) }}:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-blue: {{ $brand['blue'] }};
            --brand-blue-bright: {{ $brand['blue_bright'] }};
            --brand-accent: {{ $brand['accent'] }};
            --brand-surface: {{ $brand['surface'] }};
            --brand-ink: {{ $brand['ink'] }};
            --brand-font-heading: '{{ $brand['font_heading'] }}';
            --brand-font-body: '{{ $brand['font_body'] }}';
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if ($analytics === 'plausible' && !empty($site['analytics_script_url']))
        <script defer data-domain="{{ $site['analytics_site_id'] ?? request()->getHost() }}" src="{{ $site['analytics_script_url'] }}"></script>
    @elseif ($analytics === 'umami' && !empty($site['analytics_script_url']))
        <script defer data-website-id="{{ $site['analytics_site_id'] ?? '' }}" src="{{ $site['analytics_script_url'] }}"></script>
    @endif

    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'NGO',
        'name' => $siteName,
        'url' => url('/'),
        'logo' => asset('images/logo.png'),
        'foundingDate' => $site['founded_year'] ?? '2021',
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => $site['city'] ?? 'Niš', 'addressCountry' => 'RS'],
        'email' => $site['email'] ?? null,
        'sameAs' => array_values($socials),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
    {{ $head ?? '' }}
</head>

<body class="bg-white font-sans text-ink">
    <a href="#sadrzaj" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-md focus:bg-navy focus:px-4 focus:py-3 focus:text-white">{{ __('site.nav.skip') }}</a>

    {{-- ===== Header ===== --}}
    <header id="site-header" class="sticky top-0 z-40 border-b border-line bg-white/95 backdrop-blur transition-shadow">
        <div class="mx-auto flex h-[4.5rem] max-w-[84rem] items-center gap-6 px-5 lg:h-20 lg:px-8">
            <a href="{{ lroute('home') }}" class="flex shrink-0 items-center gap-3" aria-label="{{ $siteName }}, {{ __('site.nav.home') }}">
                <img src="{{ $logoMark }}" alt="" class="h-11 w-11 lg:h-12 lg:w-12" width="48" height="48">
                <span class="font-display text-[1.15rem] font-extrabold leading-[1.05] tracking-tight text-navy lg:text-[1.25rem]">
                    Nova<br>Generacija
                </span>
            </a>

            <nav class="ml-auto hidden xl:block" aria-label="{{ __('site.nav.menu') }}">
                <ul class="flex items-center gap-0.5">
                    @foreach ($nav as $item)
                        <li class="relative {{ isset($item['children']) ? 'group' : '' }}">
                            @if (isset($item['children']))
                                <a href="{{ $item['href'] }}" aria-haspopup="true"
                                    class="flex items-center gap-1 rounded-md px-3 py-2 text-[0.95rem] font-semibold transition hover:text-signal {{ $isActive($item) ? 'text-navy underline decoration-coral decoration-2 underline-offset-[10px]' : 'text-ink' }}">
                                    {{ $item['label'] }}
                                    <svg class="h-3.5 w-3.5 opacity-60" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5.2 7.2a.75.75 0 0 1 1.06.02L10 11.1l3.74-3.88a.75.75 0 1 1 1.08 1.04l-4.28 4.44a.75.75 0 0 1-1.08 0L5.18 8.26a.75.75 0 0 1 .02-1.06Z"/></svg>
                                </a>
                                <ul class="invisible absolute left-0 top-full min-w-52 translate-y-1 rounded-lg border border-line bg-white p-2 opacity-0 shadow-lg shadow-navy/5 transition group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                                    @foreach ($item['children'] as $child)
                                        <li><a href="{{ $child['href'] }}" class="block rounded-md px-3 py-2 text-[0.95rem] transition hover:bg-navy-50 hover:text-navy">{{ $child['label'] }}</a></li>
                                    @endforeach
                                </ul>
                            @else
                                <a href="{{ $item['href'] }}"
                                    @if ($isActive($item)) aria-current="page" @endif
                                    class="block rounded-md px-3 py-2 text-[0.95rem] font-semibold transition hover:text-signal {{ $isActive($item) ? 'text-navy underline decoration-coral decoration-2 underline-offset-[10px]' : 'text-ink' }}">
                                    {{ $item['label'] }}
                                </a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="ml-auto flex items-center gap-2 xl:ml-2">
                <div class="hidden items-center rounded-md border border-line p-0.5 text-sm font-semibold sm:flex" role="group" aria-label="{{ __('site.nav.language') }}">
                    @foreach (config('site.locales') as $code => $name)
                        <a href="{{ switch_locale_url($code) }}" hreflang="{{ $code }}" lang="{{ $code }}" title="{{ $name }}"
                            @if ($code === $locale) aria-current="true" @endif
                            class="rounded px-2 py-1 transition {{ $code === $locale ? 'bg-navy text-white' : 'text-ink-soft hover:text-navy' }}">{{ strtoupper($code) }}</a>
                    @endforeach
                </div>
                <a href="{{ lroute('join') }}" class="btn btn-join btn-sm">{{ __('site.cta.join') }}</a>
                <button id="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu"
                    class="-mr-2 rounded-md p-2 text-navy transition hover:bg-navy-50 xl:hidden">
                    <span class="sr-only">{{ __('site.nav.menu') }}</span>
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10" /></svg>
                </button>
            </div>
        </div>
    </header>

    {{-- ===== Mobile menu ===== --}}
    <div id="mobile-menu" hidden class="fixed inset-0 z-50 flex flex-col overflow-y-auto bg-white xl:hidden">
        <div class="flex h-[4.5rem] items-center justify-between border-b border-line px-5">
            <span class="flex items-center gap-3">
                <img src="{{ $logoMark }}" alt="" class="h-10 w-10">
                <span class="font-display text-lg font-extrabold leading-tight text-navy">Nova Generacija</span>
            </span>
            <button id="menu-close" type="button" class="-mr-2 rounded-md p-2 text-navy hover:bg-navy-50">
                <span class="sr-only">{{ __('site.nav.close') }}</span>
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
            </button>
        </div>
        <nav class="px-5 py-4" aria-label="{{ __('site.nav.menu') }}">
            <ul>
                @foreach ($nav as $item)
                    <li class="border-b border-line">
                        <a href="{{ $item['href'] }}" class="block py-3.5 font-display text-xl font-bold text-navy">{{ $item['label'] }}</a>
                        @if (isset($item['children']))
                            <ul class="-mt-1 mb-3 flex flex-wrap gap-x-5 gap-y-2">
                                @foreach (array_slice($item['children'], 1) as $child)
                                    <li><a href="{{ $child['href'] }}" class="text-ink-soft hover:text-navy">{{ $child['label'] }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>
        <div class="mt-auto grid gap-4 px-5 pb-8">
            <a href="{{ lroute('join') }}" class="btn btn-join">{{ __('site.cta.join') }}</a>
            <div class="flex gap-2" role="group" aria-label="{{ __('site.nav.language') }}">
                @foreach (config('site.locales') as $code => $name)
                    <a href="{{ switch_locale_url($code) }}" hreflang="{{ $code }}" lang="{{ $code }}"
                        class="flex-1 rounded-md border px-3 py-2.5 text-center font-semibold {{ $code === $locale ? 'border-navy bg-navy text-white' : 'border-line text-navy' }}">{{ $name }}</a>
                @endforeach
            </div>
        </div>
    </div>

    <main id="sadrzaj">
        {{ $slot }}
    </main>

    {{-- ===== Footer ===== --}}
    <footer class="bg-navy text-navy-100">
        <div class="mx-auto max-w-[84rem] px-5 py-14 lg:px-8 lg:py-16">
            <div class="grid gap-12 lg:grid-cols-[1.3fr_1fr]">
                <div>
                    <img src="{{ $logoWhite }}" alt="{{ $siteName }}" class="h-24 w-auto" loading="lazy">
                    <p class="mt-6 max-w-md leading-relaxed text-navy-100/85">{{ __('site.footer.about') }}</p>
                </div>

                <div id="newsletter" class="scroll-mt-28">
                    <h2 class="title-3 text-white">{{ __('site.newsletter.title') }}</h2>
                    <p class="mt-2 text-navy-100/85">{{ Setting::tr($site, 'newsletter_intro', '') }}</p>
                    <x-flash key="subscribed" :message="__('site.newsletter.success')" />
                    <x-form-expired form="forms.newsletter" />
                    <form method="POST" action="{{ route('forms.newsletter') }}" class="mt-5" novalidate data-guard>
                        @csrf
                        <input type="hidden" name="locale" value="{{ $locale }}">
                        <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                        <div class="flex flex-col gap-2 sm:flex-row">
                            <label for="newsletter-email" class="sr-only">{{ __('site.newsletter.placeholder') }}</label>
                            <input id="newsletter-email" type="email" name="email" required autocomplete="email"
                                placeholder="{{ __('site.newsletter.placeholder') }}"
                                value="{{ $errors->newsletter->any() ? old('email') : '' }}"
                                @if ($errors->newsletter->has('email')) aria-invalid="true" @endif
                                class="field border-transparent sm:flex-1">
                            <button type="submit" class="btn btn-join" data-sending-label="{{ __('site.forms.sending') }}">{{ __('site.newsletter.submit') }}</button>
                        </div>
                        <label class="check mt-3 text-sm text-navy-100/85">
                            <input type="checkbox" name="consent" value="1" required data-guard-label="{{ __('site.forms.consent_short') }}">
                            <span>{!! __('site.forms.consent', ['link' => '<a href="' . lroute('privacy') . '" class="underline underline-offset-2 hover:text-white">' . e(__('site.forms.consent_link')) . '</a>']) !!}</span>
                        </label>
                        <p class="mt-2 text-sm text-navy-100/85" data-guard-status data-prefix="{{ __('site.forms.missing') }}" aria-live="polite"></p>
                        @foreach ($errors->newsletter->all() as $error)
                            <p class="mt-2 text-sm text-coral">{{ $error }}</p>
                        @endforeach
                    </form>
                </div>
            </div>

            <div class="mt-14 grid gap-10 border-t border-white/15 pt-10 sm:grid-cols-3">
                <div>
                    <h2 class="text-sm font-semibold text-white">{{ __('site.footer.sections') }}</h2>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($nav as $item)
                            <li><a href="{{ $item['href'] }}" class="transition hover:text-white">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-white">{{ __('site.footer.more') }}</h2>
                    <ul class="mt-4 space-y-2.5">
                        <li><a href="{{ lroute('join') }}" class="transition hover:text-white">{{ __('site.cta.join') }}</a></li>
                        <li><a href="{{ lroute('campaigns.index') }}" class="transition hover:text-white">{{ __('site.nav.campaigns') }}</a></li>
                        <li><a href="{{ lroute('team') }}" class="transition hover:text-white">{{ __('site.nav.team') }}</a></li>
                        <li><a href="{{ lroute('partners') }}" class="transition hover:text-white">{{ __('site.nav.partners') }}</a></li>
                        <li><a href="{{ lroute('contact') }}" class="transition hover:text-white">{{ __('site.nav.contact') }}</a></li>
                        <li><a href="{{ lroute('privacy') }}" class="transition hover:text-white">{{ __('site.nav.privacy') }}</a></li>
                        <li><a href="{{ lroute('cookies') }}" class="transition hover:text-white">{{ __('site.nav.cookies') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-white">{{ __('site.footer.follow') }}</h2>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($socials as $label => $url)
                            <li><a href="{{ $url }}" target="_blank" rel="noopener" class="transition hover:text-white">{{ $label }}</a></li>
                        @endforeach
                        @if (!empty($site['email']))
                            <li><a href="mailto:{{ $site['email'] }}" class="transition hover:text-white">{{ $site['email'] }}</a></li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-col gap-2 border-t border-white/15 pt-6 text-sm text-navy-100/70 sm:flex-row sm:items-center sm:justify-between">
                <p>© {{ date('Y') }} {{ $siteName }}. {{ __('site.footer.rights') }}</p>
                <p>{{ $site['city'] ?? 'Niš' }}, {{ __('site.footer.since', ['year' => $site['founded_year'] ?? '2021']) }}</p>
            </div>
            <div class="mt-5 flex justify-center sm:justify-end">
                <x-studio-mark />
            </div>
        </div>
    </footer>

    {{-- ===== Cookie notice (necessary cookies only, choice kept in localStorage) ===== --}}
    <div id="cookie-notice" hidden role="region" aria-label="{{ __('site.nav.cookies') }}"
        class="fixed inset-x-3 bottom-3 z-50 mx-auto flex max-w-2xl flex-col gap-3 rounded-xl border border-line bg-white p-4 text-[0.95rem] shadow-xl shadow-navy/10 sm:flex-row sm:items-center sm:gap-5 sm:p-5">
        <p class="flex-1">{{ __('site.cookies.text') }} <a href="{{ lroute('cookies') }}" class="link">{{ __('site.cookies.more') }}</a></p>
        <button type="button" id="cookie-ok" class="btn btn-navy btn-sm">{{ __('site.cookies.ok') }}</button>
    </div>
</body>

</html>
