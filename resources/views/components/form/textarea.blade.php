@props([
    'name' => null,
    'rows' => 4,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'placeholder' => null,
    'error' => null,
    'value' => null,
])

@php
    $errorKey = $name ? str_replace(['[', ']'], ['.', ''], $name) : null;
    $hasError = $error || ($errorKey && $errors->has($errorKey));
    $content = $name ? old($errorKey, $value) : $value;
@endphp

<textarea
    @if($name) name="{{ $name }}" id="{{ $attributes->get('id', $name) }}" @endif
    rows="{{ $rows }}"
    @if($placeholder) placeholder="{{ $placeholder }}" @endif
    @if($required) required @endif
    @if($disabled) disabled @endif
    @if($readonly) readonly @endif
    {{ $attributes->merge([
        'class' => 'form-control cos-form-input' . ($hasError ? ' is-invalid has-error' : '')
    ]) }}
>{{ $content ?? $slot }}</textarea>
