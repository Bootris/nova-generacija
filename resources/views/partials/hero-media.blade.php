{{-- Home hero photo or background video, with the optional futuristic treatment. --}}
<div class="{{ $class }} {{ $effect ? 'media-fx' : '' }}">
    <x-media :image="$heroImage" :video="$heroVideo" :alt="$site['hero_image_alt'] ?? ''" autoplay :lazy="false"
        class="h-full w-full object-cover" />
    @if ($effect)
        <span class="fx-tone" aria-hidden="true"></span>
        <span class="fx-grid" aria-hidden="true"></span>
        <span class="fx-scan" aria-hidden="true"></span>
    @endif
</div>
