{{-- Required consent to data processing, linking to the privacy policy. --}}
<div>
    <label class="check">
        <input type="checkbox" name="consent" value="1" required data-guard-label="{{ __('site.forms.consent_short') }}" @checked(old('consent')) @error('consent') aria-invalid="true" @enderror>
        <span>{!! __('site.forms.consent', ['link' => '<a href="' . lroute('privacy') . '" class="link" target="_blank">' . e(__('site.forms.consent_link')) . '</a>']) !!}</span>
    </label>
    @error('consent')
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>
