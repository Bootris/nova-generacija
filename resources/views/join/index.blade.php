@php
    use App\Models\Setting;

    $intro = Setting::tr($site, 'join_intro');
    $ways = collect(preg_split('/\R/', (string) Setting::tr($site, 'join_ways')))->map(fn ($w) => trim($w))->filter();
    $responseTime = Setting::tr($site, 'join_response_time');
    $oldInterests = (array) old('interests', []);
@endphp

<x-site-layout :title="__('site.join.title')" :description="__('site.join.lead')">
    <section class="bg-navy text-white">
        <div class="mx-auto grid max-w-[84rem] gap-12 px-5 py-14 lg:grid-cols-[1fr_1.1fr] lg:gap-20 lg:px-8 lg:py-20">
            <div>
                <h1 class="title-display">{{ __('site.join.title') }}</h1>
                <p class="mt-5 max-w-xl text-lg text-navy-100">{{ __('site.join.lead') }}</p>
                @if ($intro)
                    <div class="mt-6 max-w-xl space-y-4 text-navy-100/90"><x-prose-text :text="$intro" /></div>
                @endif
            </div>
            @if ($ways->isNotEmpty())
                <div>
                    <h2 class="title-3 text-coral">{{ __('site.join.ways') }}</h2>
                    <ul class="mt-5 divide-y divide-white/15 border-y border-white/15">
                        @foreach ($ways as $way)
                            <li class="flex gap-4 py-4 text-lg">
                                <svg class="mt-1 h-5 w-5 shrink-0 text-coral" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 19 19 5M9 5h10v10"/></svg>
                                <span>{{ $way }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>

    <section id="prijava" class="scroll-mt-24">
        <div class="mx-auto max-w-[52rem] px-5 py-14 lg:py-20">
            <h2 class="title-1 text-navy">{{ __('site.join.form_title') }}</h2>
            @if ($responseTime)
                <p class="lead mt-3">{{ $responseTime }}</p>
            @endif

            <x-flash key="joined" :message="__('site.join.success')" />
            <x-form-expired form="forms.join" />
            @if ($errors->any())
                <p class="field-error mt-4" role="alert">{{ __('site.forms.errors') }}</p>
            @endif

            <form method="POST" action="{{ route('forms.join') }}" class="mt-8 grid gap-6" novalidate data-join-form>
                @csrf
                <x-honeypot />
                <div class="grid gap-6 sm:grid-cols-2">
                    <x-field name="full_name" :label="__('site.join.full_name')" required autocomplete="name" class="sm:col-span-2" />
                    <x-field name="email" type="email" :label="__('site.join.email')" required autocomplete="email" />
                    <x-field name="phone" type="tel" :label="__('site.join.phone')" autocomplete="tel" />
                    <x-field name="age" type="number" :label="__('site.join.age')" required min="12" max="99" inputmode="numeric" data-age />
                    <x-field name="city" :label="__('site.join.city')" required autocomplete="address-level2" />
                </div>

                <fieldset>
                    <legend class="field-label">{{ __('site.join.interests') }}<span class="text-coral-deep" aria-hidden="true"> *</span></legend>
                    <p class="meta -mt-1 mb-3">{{ __('site.join.interests_hint') }}</p>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach (__('site.join.interest_options') as $value => $label)
                            <label class="chip">
                                <input type="checkbox" name="interests[]" value="{{ $value }}" @checked(in_array($value, $oldInterests, true))>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('interests')<p class="field-error">{{ $message }}</p>@enderror
                    @error('interests.*')<p class="field-error">{{ $message }}</p>@enderror
                </fieldset>

                <x-field name="message" :label="__('site.join.message')" :placeholder="__('site.join.message_placeholder')" textarea :rows="4" />

                <div data-minor @if (! (old('age') && (int) old('age') < 18)) hidden @endif class="rounded-lg border border-coral/60 bg-coral-soft p-4">
                    <p class="mb-3 font-semibold text-navy">{{ __('site.join.minor_note') }}</p>
                    <label class="check">
                        <input type="checkbox" name="parental_consent" value="1" @checked(old('parental_consent')) @error('parental_consent') aria-invalid="true" @enderror>
                        <span>{{ __('site.join.parental_consent') }}</span>
                    </label>
                    @error('parental_consent')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <x-consent />

                <div>
                    <button type="submit" class="btn btn-join">{{ __('site.join.submit') }}</button>
                </div>
            </form>
        </div>
    </section>
</x-site-layout>
