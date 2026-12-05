@props([
    'eyebrow' => null,
    'titleNavy' => null,
    'titleBlue' => null,
    'title' => null,
    'subtitle' => null,
    'align' => 'left', // 'left' | 'center'
    'tag' => 'h2',
    'size' => 'lg', // 'xl' | 'lg' | 'md' | 'sm'
    'badge' => null,
    'badgeIcon' => null,
    'class' => '',
])

@php
    $alignmentClass = $align === 'center' ? 'text-center mx-auto' : 'text-left';
    $subtitleAlign = $align === 'center' ? 'mx-auto' : '';
    
    // Size classes for heading
    $sizeClasses = [
        'xl' => 'text-3xl sm:text-4xl md:text-5xl lg:text-[54px]',
        'lg' => 'text-2xl sm:text-3xl md:text-4xl lg:text-[42px]',
        'md' => 'text-xl sm:text-2xl md:text-3xl',
        'sm' => 'text-lg sm:text-xl md:text-2xl',
    ][$size] ?? 'text-2xl sm:text-3xl md:text-4xl lg:text-[42px]';
@endphp

<div class="cos-section-title-block {{ $alignmentClass }} {{ $class }}">
    {{-- Eyebrow / Pill Badge --}}
    @if($badge)
        <div class="inline-flex items-center gap-2 mb-3 px-3.5 py-1.5 rounded-full bg-[#EAF1FF] border border-[#D5E3FC] text-[#2563EB] text-xs font-bold tracking-wider uppercase shadow-xs">
            @if($badgeIcon)
                {!! $badgeIcon !!}
            @else
                <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB] animate-pulse"></span>
            @endif
            <span>{{ $badge }}</span>
        </div>
    @elseif($eyebrow)
        <div class="flex items-center gap-2.5 mb-3 {{ $align === 'center' ? 'justify-center' : '' }}">
            <span class="inline-block w-6 h-[2.5px] bg-[#2563EB] rounded-full" aria-hidden="true"></span>
            <span class="text-xs font-bold tracking-wider uppercase text-[#2563EB] font-sans">
                {{ $eyebrow }}
            </span>
        </div>
    @endif

    {{-- Main Editorial Heading --}}
    <{{ $tag }} class="cos-heading {{ $sizeClasses }} font-bold tracking-tight leading-[1.12] mb-3 text-[#102A56]"
              style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;">
        @if($titleNavy && $titleBlue)
            <span class="text-[#102A56] block">{{ $titleNavy }}</span>
            <span class="text-[#2563EB] block">{{ $titleBlue }}</span>
        @elseif($titleNavy)
            <span class="text-[#102A56]">{{ $titleNavy }}</span>
        @elseif($title)
            {!! $title !!}
        @else
            {{ $slot }}
        @endif
    </{{ $tag }}>

    {{-- Subtitle / Description --}}
    @if($subtitle)
        <p class="cos-subheading text-sm sm:text-base md:text-lg text-[#53647D] font-normal leading-relaxed max-w-2xl {{ $subtitleAlign }} font-sans">
            {{ $subtitle }}
        </p>
    @endif
</div>
