<x-site-layout :title="__('site.team.title')" :description="__('site.team.lead')">
    <x-page-header :title="__('site.team.title')" :lead="__('site.team.lead')" :back="lroute('about')" :back-label="__('site.nav.about')" />

    <div class="mx-auto max-w-[84rem] px-5 py-14 lg:px-8 lg:py-20">
        @php($present = collect(['board', 'team', 'volunteers'])->filter(fn ($g) => $groups->has($g)))
        @forelse ($present as $group)
            <section class="{{ $loop->first ? '' : 'mt-20' }}">
                <h2 class="title-2 text-navy">{{ __('site.team.groups.' . $group) }}</h2>
                @include('about.partials.members', ['members' => $groups[$group]])
            </section>
        @empty
            <x-empty :message="__('site.team.empty')" />
        @endforelse
    </div>
</x-site-layout>
