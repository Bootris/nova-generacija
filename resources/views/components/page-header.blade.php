@props(['title', 'lead' => null, 'back' => null, 'backLabel' => null])

{{-- Inner page header: title + one-line lead on the pattern background. --}}
<section class="bg-pattern border-b border-line">
    <div class="mx-auto max-w-[84rem] px-5 pb-12 pt-10 lg:px-8 lg:pb-16 lg:pt-14">
        @if ($back)
            <a href="{{ $back }}" class="meta inline-flex items-center gap-1.5 font-semibold text-navy hover:text-signal">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.8 4.2a.75.75 0 0 1 0 1.06L8.06 10l4.74 4.74a.75.75 0 1 1-1.06 1.06l-5.27-5.27a.75.75 0 0 1 0-1.06l5.27-5.27a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/></svg>
                {{ $backLabel ?? __('site.cta.back') }}
            </a>
        @endif
        <h1 class="title-1 mt-3 max-w-4xl text-navy">{{ $title }}</h1>
        @if ($lead)
            <p class="lead mt-4">{{ $lead }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
