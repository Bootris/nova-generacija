@props(['name', 'label', 'type' => 'text', 'required' => false, 'hint' => null, 'textarea' => false, 'rows' => 5])

@php($id = 'f-' . str_replace(['[', ']'], '', $name))
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="field-label">
        {{ $label }}@if ($required)<span class="text-coral-deep" aria-hidden="true"> *</span>@endif
    </label>
    @if ($textarea)
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)
            @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
            {{ $attributes->except('class')->merge(['class' => 'field']) }}>{{ old($name) }}</textarea>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name) }}" @required($required)
            @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
            {{ $attributes->except('class')->merge(['class' => 'field']) }}>
    @endif
    @if ($hint)
        <p class="meta mt-1.5">{{ $hint }}</p>
    @endif
    @error($name)
        <p id="{{ $id }}-error" class="field-error">{{ $message }}</p>
    @enderror
</div>
