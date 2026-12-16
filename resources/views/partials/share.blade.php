{{-- Share links: no third-party scripts, just plain URLs. --}}
<div class="mt-12 flex flex-wrap items-center gap-3 border-t border-line pt-6">
    <span class="font-semibold text-navy">{{ __('site.posts.share') }}</span>
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($url) }}" target="_blank" rel="noopener" class="tag !px-3.5 !py-2 hover:bg-navy hover:text-white">Facebook</a>
    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($url) }}" target="_blank" rel="noopener" class="tag !px-3.5 !py-2 hover:bg-navy hover:text-white">LinkedIn</a>
    <a href="https://wa.me/?text={{ urlencode($title . ' ' . $url) }}" target="_blank" rel="noopener" class="tag !px-3.5 !py-2 hover:bg-navy hover:text-white">WhatsApp</a>
    <button type="button" data-copy="{{ $url }}" data-copied="{{ __('site.posts.copied') }}" class="tag !px-3.5 !py-2 hover:bg-navy hover:text-white">
        <span data-copy-label>{{ __('site.posts.copy_link') }}</span>
    </button>
</div>
