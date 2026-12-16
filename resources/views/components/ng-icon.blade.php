@props(['name' => 'spark'])

{{-- Line icons for program areas (keys match App\Models\Program::ICONS). --}}
<svg {{ $attributes->merge(['class' => 'h-7 w-7']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('people')
            <circle cx="9" cy="8" r="3.2"/><path d="M3 19.5c.6-3.3 3-5.2 6-5.2s5.4 1.9 6 5.2"/><circle cx="17" cy="9" r="2.4"/><path d="M16.5 14.4c2.4.2 4 1.8 4.5 4.6"/>
            @break
        @case('home')
            <path d="M4 10.5 12 4l8 6.5"/><path d="M6 9v10.5h12V9"/><path d="M10 19.5v-5h4v5"/>
            @break
        @case('scale')
            <path d="M12 4v16M7 20h10M5 7h14"/><path d="m5 7-2.5 6a3 3 0 0 0 5 0Z"/><path d="m19 7-2.5 6a3 3 0 0 0 5 0Z"/>
            @break
        @case('book')
            <path d="M12 6.5C10 5 7.5 4.5 4 4.8v13c3.5-.3 6 .2 8 1.7 2-1.5 4.5-2 8-1.7v-13c-3.5-.3-6 .2-8 1.7Z"/><path d="M12 6.5v13"/>
            @break
        @case('palette')
            <path d="M12 3.5a8.5 8.5 0 1 0 0 17c1.2 0 1.8-.8 1.8-1.7 0-1.4-1.2-1.6-1.2-2.8 0-1 .8-1.6 1.8-1.6h2.1a4 4 0 0 0 4-4c0-3.8-3.8-6.9-8.5-6.9Z"/><circle cx="7.8" cy="11" r="1"/><circle cx="10.5" cy="7.5" r="1"/><circle cx="15" cy="7.8" r="1"/>
            @break
        @case('heart')
            <path d="M12 20s-7.5-4.4-7.5-10A4.2 4.2 0 0 1 12 7.6 4.2 4.2 0 0 1 19.5 10c0 5.6-7.5 10-7.5 10Z"/>
            @break
        @case('ballot')
            <path d="M4 12h16v8H4z"/><path d="M8 12V5.5h8V12"/><path d="m10 8.8 1.5 1.5 3-3"/><path d="M9 16h6"/>
            @break
        @case('venus')
            <circle cx="12" cy="9" r="5"/><path d="M12 14v7M9 18h6"/>
            @break
        @case('leaf')
            <path d="M5 19c0-9 5.5-14 15-14 0 9.5-5 15-14 15"/><path d="M5 19c3-4 6-6.5 10-8.5"/>
            @break
        @default
            {{-- spark: the rising arrow of the logo --}}
            <path d="M5 19 19 5"/><path d="M10 5h9v9"/><path d="M5 12.5V19h6.5"/>
    @endswitch
</svg>
