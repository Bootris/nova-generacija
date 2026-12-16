{{-- Moving content needs a way to stop it (WCAG 2.2.2): pauses the video, the effect and the rotating messages. --}}
@if ($heroMoving)
    <button type="button" data-hero-pause aria-pressed="false"
        aria-label="{{ __('site.home.motion_pause') }}" data-label-pause="{{ __('site.home.motion_pause') }}" data-label-play="{{ __('site.home.motion_play') }}"
        class="hero-pause absolute bottom-4 right-4 z-20 grid h-10 w-10 place-items-center rounded-full bg-white/90 text-navy shadow-md shadow-navy/20 transition hover:bg-white">
        <svg class="icon-pause h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5.5 3.5h3v13h-3zM11.5 3.5h3v13h-3z"/></svg>
        <svg class="icon-play h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6 3.8v12.4a.6.6 0 0 0 .9.5l9.6-6.2a.6.6 0 0 0 0-1L6.9 3.3a.6.6 0 0 0-.9.5Z"/></svg>
    </button>
@endif
