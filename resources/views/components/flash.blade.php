@props(['key', 'message'])

@if (session($key))
    <div role="status" data-flash
        class="mt-4 flex items-start gap-3 rounded-lg border border-navy-100 bg-navy-50 p-4 text-[0.95rem] text-navy">
        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="m8.5 12.5 2.5 2.5 5-5.5" /></svg>
        <span>{{ $message }}</span>
    </div>
@endif
