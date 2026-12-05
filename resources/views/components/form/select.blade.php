@props([
    'name' => null,
    'required' => false,
    'disabled' => false,
    'placeholder' => null,
    'error' => null,
    'options' => [],
    'selected' => null,
])

@php
    $errorKey = $name ? str_replace(['[', ']'], ['.', ''], $name) : null;
    $hasError = $error || ($errorKey && $errors->has($errorKey));
    $currentVal = $name ? old($errorKey, $selected) : $selected;
@endphp

<select
    @if($name) name="{{ $name }}" id="{{ $attributes->get('id', $name) }}" @endif
    @if($required) required @endif
    @if($disabled) disabled @endif
    {{ $attributes->merge([
        'class' => 'form-control cos-form-input' . ($hasError ? ' is-invalid has-error' : '')
    ]) }}
>
    @if($placeholder)
        <option value="">{{ $placeholder }}</option>
    @endif

    @if(!empty($options))
        @foreach($options as $val => $label)
            <option value="{{ $val }}" @selected((string)$currentVal === (string)$val)>
                {{ $label }}
            </option>
        @endforeach
    @endif

    {{ $slot }}
</select>
