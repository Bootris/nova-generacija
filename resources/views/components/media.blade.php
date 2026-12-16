@props(['image' => null, 'video' => null, 'alt' => '', 'autoplay' => false, 'controls' => false, 'lazy' => true])

{{--
    The main visual of a page or card: an uploaded video when there is one
    (muted, looping, with the photo as poster), otherwise the photo.
    autoplay: app.js plays it while on screen, never with reduced motion.
    Without autoplay the first frame shows, like a photo.
--}}
@if ($video)
    <video {{ $attributes }} muted loop playsinline preload="metadata"
        @if ($controls) controls @endif
        @if ($autoplay) data-autoplay @endif
        @if ($image) poster="{{ $image }}" @endif
        @if (filled($alt)) aria-label="{{ $alt }}" @else aria-hidden="true" @endif>
        {{-- #t=0.1 makes Safari paint the first frame when there is no poster --}}
        <source src="{{ $video }}{{ $image ? '' : '#t=0.1' }}" type="{{ str_ends_with(strtolower((string) parse_url($video, PHP_URL_PATH)), '.webm') ? 'video/webm' : 'video/mp4' }}">
    </video>
@elseif ($image)
    <img src="{{ $image }}" alt="{{ $alt }}" {{ $attributes }} @if ($lazy) loading="lazy" @else fetchpriority="high" @endif>
@endif
