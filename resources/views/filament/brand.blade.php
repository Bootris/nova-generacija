{{-- Admin header brand: logo mark + name (the full logo is stacked and too small at header height). --}}
<span style="display:flex;align-items:center;gap:.6rem;">
    <img src="{{ asset('images/logo-mark.png') }}" alt="" style="height:2.1rem;width:2.1rem;">
    <span style="font-weight:800;font-size:1.05rem;letter-spacing:-.01em;color:{{ config('site.brand.blue') }};" class="dark:!text-white">
        {{ \App\Models\Setting::get('site_name', config('site.name')) }}
    </span>
</span>
