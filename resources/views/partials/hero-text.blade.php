{{-- Home hero copy. $messages: the main message first, then the ones it rotates with. --}}
<h1 class="title-display {{ $dark ? 'text-white' : 'text-navy' }}">
    @if ($messages->count() > 1)
        <span class="sr-only">{{ $messages->first() }}</span>
        <span class="hero-rotator" data-rotator aria-hidden="true">
            @foreach ($messages as $message)
                <span class="hero-rotator-item" @if ($loop->first) data-active @endif>{{ $message }}</span>
            @endforeach
        </span>
    @else
        {{ $messages->first() }}
    @endif
</h1>
@if ($subtitle = \App\Models\Setting::tr($site, 'hero_subtitle'))
    <p class="lead mt-6 {{ $dark ? 'text-white/85' : '' }}">{{ $subtitle }}</p>
@endif
<div class="mt-9 flex flex-wrap gap-3">
    <a href="{{ lroute('join') }}" class="btn btn-join">{{ __('site.cta.join') }}</a>
    <a href="{{ lroute('programs.index') }}" class="btn {{ $dark ? 'btn-line-light' : 'btn-line' }}">{{ __('site.cta.programs') }}</a>
</div>
