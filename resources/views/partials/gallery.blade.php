{{-- Photo grid; each image opens full size in a new tab (no lightbox script). --}}
<ul class="mt-8 grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-4">
    @foreach ($images as $i => $src)
        <li>
            <a href="{{ $src }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-lg">
                <img src="{{ $src }}" alt="{{ $alt }} ({{ $i + 1 }})" loading="lazy" class="aspect-square w-full object-cover transition duration-500 hover:scale-[1.03]">
            </a>
        </li>
    @endforeach
</ul>
