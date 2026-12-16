<x-site-layout :title="__('site.programs.title')" :description="__('site.programs.lead')">
    <x-page-header :title="__('site.programs.title')" :lead="__('site.programs.lead')" />

    <div class="mx-auto max-w-[84rem] px-5 py-14 lg:px-8 lg:py-20">
        <ul class="grid gap-x-10 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($programs as $program)
                <li>
                    <x-program-card :program="$program" />
                    @if ($program->tr('target_group'))
                        <p class="meta mt-3"><span class="font-semibold text-navy">{{ __('site.programs.target_group') }}:</span> {{ $program->tr('target_group') }}</p>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</x-site-layout>
