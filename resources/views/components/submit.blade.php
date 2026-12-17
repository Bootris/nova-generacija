@props(['label'])

{{--
    Send button of a [data-guard] form: app.js keeps it disabled until the
    required fields are filled, says what is still missing next to it, and
    shows a spinner while sending. Without JS it is a plain button.
--}}
<div class="flex flex-wrap items-center gap-x-5 gap-y-2">
    <button type="submit" {{ $attributes->merge(['class' => 'btn btn-join']) }} data-sending-label="{{ __('site.forms.sending') }}">{{ $label }}</button>
    <p class="meta" data-guard-status data-prefix="{{ __('site.forms.missing') }}" aria-live="polite"></p>
</div>
