<ul class="mt-10 grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
    @foreach ($members as $member)
        <li>
            @if ($member->photo)
                <img src="{{ $member->imageUrl($member->photo) }}" alt="{{ $member->name }}" loading="lazy" class="aspect-square w-full rounded-lg object-cover">
            @else
                <div class="grid aspect-square w-full place-items-center rounded-lg bg-navy-100 font-display text-5xl font-extrabold text-navy/50" aria-hidden="true">{{ $member->initials() }}</div>
            @endif
            <h3 class="title-3 mt-4 text-navy">{{ $member->name }}</h3>
            <p class="font-semibold text-ink-soft">{{ $member->tr('role') }}</p>
            @if ($member->tr('bio'))
                <p class="mt-2 text-[0.975rem] text-ink-soft">{{ $member->tr('bio') }}</p>
            @endif
            @if ($member->email)
                <a href="mailto:{{ $member->email }}" class="link mt-2 inline-block text-sm">{{ $member->email }}</a>
            @endif
        </li>
    @endforeach
</ul>
