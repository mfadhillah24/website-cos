@props([
    'type' => 'submit',
    'variant' => 'primary', // primary | secondary | danger
    'disabled' => false,
])

@php
    $variantClass = match($variant) {
        'secondary' => 'cos-btn-secondary btn-secondary',
        'danger'    => 'cos-btn-danger btn-danger',
        default     => 'cos-btn-primary btn-primary',
    };
@endphp

<button
    type="{{ $type }}"
    @if($disabled) disabled @endif
    {{ $attributes->merge(['class' => "cos-btn {$variantClass}"]) }}
>
    {{ $slot }}
</button>
