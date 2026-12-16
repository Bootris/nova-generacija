@props(['message'])

<div class="rounded-lg border border-dashed border-navy-300 bg-navy-50 px-6 py-10 text-center text-ink-soft">
    <p>{{ $message }}</p>
    {{ $slot }}
</div>
