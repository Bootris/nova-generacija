@props(['form'])

{{-- Shown when this form came back because its security token had expired (see bootstrap/app.php). --}}
@if (session('form_expired') === $form)
    <p class="field-error mt-4" role="alert" data-flash>{{ __('site.forms.expired') }}</p>
@endif
