@props([
    'title',
    'icon' => null,
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'cos-form-section']) }}>
    <div class="cos-form-section-header">
        <div class="cos-form-section-icon">
            @if($icon)
                {{-- If SVG or string passed, render directly --}}
                {!! $icon !!}
            @else
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="3" y1="9" x2="21" y2="9"></line>
                    <line x1="9" y1="21" x2="9" y2="9"></line>
                </svg>
            @endif
        </div>
        <h3 class="cos-form-section-title">{{ $title }}</h3>
    </div>
    @if($description)
        <p class="cos-form-section-desc">{{ $description }}</p>
    @endif
</div>
