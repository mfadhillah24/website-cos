@props([
    'label' => null,
    'name' => null,
    'required' => false,
    'hint' => null,
    'error' => null,
])

@php
    $errorKey = $name ? str_replace(['[', ']'], ['.', ''], $name) : null;
    $errorMessage = $error ?? ($errorKey ? $errors->first($errorKey) : null);
@endphp

<div {{ $attributes->merge(['class' => 'form-group cos-form-field']) }}>
    @if($label)
        <label @if($name) for="{{ $attributes->get('id', $name) }}" @endif class="form-label cos-form-label">
            {{ $label }}
            @if($required)
                <span class="cos-required" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    {{ $slot }}

    @if($hint)
        <p class="form-text cos-form-hint">{{ $hint }}</p>
    @endif

    @if($errorMessage)
        <div class="invalid-feedback cos-form-error">{{ $errorMessage }}</div>
    @endif
</div>
