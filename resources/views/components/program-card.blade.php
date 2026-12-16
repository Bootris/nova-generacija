@props(['program'])

<a href="{{ $program->url() }}" class="group flex h-full flex-col border-t-2 border-navy pt-5 transition hover:border-coral">
    <x-ng-icon :name="$program->icon" class="h-8 w-8 text-navy" />
    <h3 class="title-3 mt-4 text-navy group-hover:text-signal">{{ $program->tr('title') }}</h3>
    @if ($program->tr('summary'))
        <p class="mt-2 text-[0.975rem] leading-relaxed text-ink-soft">{{ $program->tr('summary') }}</p>
    @endif
</a>
