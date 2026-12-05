@props([
    'type' => 'text',
    'name' => null,
    'value' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'placeholder' => null,
    'error' => null,
])

@php
    $errorKey = $name ? str_replace(['[', ']'], ['.', ''], $name) : null;
    $hasError = $error || ($errorKey && $errors->has($errorKey));
    $val = $name ? old($errorKey, $value) : $value;
@endphp

<input
    type="{{ $type }}"
    @if($name) name="{{ $name }}" id="{{ $attributes->get('id', $name) }}" @endif
    @if($type !== 'password' && $type !== 'file' && $val !== null) value="{{ $val }}" @endif
    @if($placeholder) placeholder="{{ $placeholder }}" @endif
    @if($required) required @endif
    @if($disabled) disabled @endif
    @if($readonly) readonly @endif
    {{ $attributes->merge([
        'class' => 'form-control cos-form-input' . ($hasError ? ' is-invalid has-error' : '')
    ]) }}
>
