@props(['title', 'lead' => null, 'href' => null, 'linkLabel' => null, 'light' => false])

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h2 class="title-2 {{ $light ? 'text-white' : 'text-navy' }}">{{ $title }}</h2>
        @if ($lead)
            <p class="mt-2 max-w-xl {{ $light ? 'text-navy-100' : 'text-ink-soft' }}">{{ $lead }}</p>
        @endif
    </div>
    @if ($href)
        <a href="{{ $href }}" class="link shrink-0 {{ $light ? '!text-white' : '' }}">{{ $linkLabel }}</a>
    @endif
</div>
