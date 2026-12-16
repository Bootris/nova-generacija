<x-site-layout :title="__('site.activities.title')" :description="__('site.activities.lead')">
    <x-page-header :title="__('site.activities.title')" :lead="__('site.activities.lead')">
        @if ($programs->isNotEmpty())
            <nav class="mt-8 flex flex-wrap gap-2" aria-label="Filter">
                <a href="{{ lroute('activities.index') }}" @if (! $active) aria-current="true" @endif
                    class="tag !px-4 !py-2 !text-[0.95rem] {{ $active ? 'bg-white hover:bg-navy-100' : '!bg-navy !text-white' }}">{{ __('site.activities.all_programs') }}</a>
                @foreach ($programs as $program)
                    <a href="{{ lroute('activities.index', ['program' => $program->slug]) }}" @if ($active === $program->slug) aria-current="true" @endif
                        class="tag !px-4 !py-2 !text-[0.95rem] {{ $active === $program->slug ? '!bg-navy !text-white' : 'bg-white hover:bg-navy-100' }}">{{ $program->tr('title') }}</a>
                @endforeach
            </nav>
        @endif
    </x-page-header>

    <div class="mx-auto max-w-[84rem] px-5 py-12 lg:px-8 lg:py-16">
        @if ($activities->isEmpty())
            <x-empty :message="__('site.activities.empty')" />
        @else
            <div class="grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($activities as $activity)
                    <x-activity-card :activity="$activity" />
                @endforeach
            </div>
        @endif
        <div class="mt-12">{{ $activities->links() }}</div>
    </div>
</x-site-layout>
