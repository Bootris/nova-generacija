{{-- Shown on a signed admin preview: the page may not be public yet. --}}
<div class="border-b border-coral/40 bg-coral-soft" role="status">
    <div class="mx-auto flex max-w-[84rem] flex-wrap items-center gap-x-6 gap-y-2 px-5 py-3 text-[0.95rem] text-navy lg:px-8">
        <p>
            <strong>{{ __('site.preview.title') }}</strong>
            {{ $record->isLive() ? __('site.preview.live') : __('site.preview.not_live', ['status' => mb_strtolower($record::statusOptions()[$record->status] ?? $record->status)]) }}
        </p>
        <p class="flex gap-4">
            @foreach (site_locales() as $code)
                <a href="{{ $record->previewUrl($code) }}" class="link" @if ($code === app()->getLocale()) aria-current="page" @endif>{{ __('site.preview.in_' . $code) }}</a>
            @endforeach
        </p>
    </div>
</div>
