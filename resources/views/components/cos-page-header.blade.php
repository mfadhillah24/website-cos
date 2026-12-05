@props([
    'eyebrow' => null,
    'titleNavy' => null,
    'titleBlue' => null,
    'title' => null,
    'description' => null,
    'align' => 'left',
    'shapeVariant' => 'detail',
    'class' => '',
])

@php
    $alignClass = $align === 'center' ? 'text-center mx-auto' : 'text-left';
    $descAlign = $align === 'center' ? 'mx-auto' : '';
@endphp

<section class="relative overflow-hidden bg-white border-b border-[#E3EAF5] py-12 md:py-20 {{ $class }}">
    {{-- Background Abstract Shapes System --}}
    <x-cos-shapes :variant="$shapeVariant" />

    <div class="section-container relative z-10">
        <div class="max-w-3xl {{ $alignClass }}">
            @if($eyebrow)
                <div class="flex items-center gap-2.5 mb-3 {{ $align === 'center' ? 'justify-center' : '' }}">
                    <span class="inline-block w-6 h-[2.5px] bg-[#2563EB] rounded-full" aria-hidden="true"></span>
                    <span class="text-xs font-bold tracking-wider uppercase text-[#2563EB] font-sans">
                        {{ $eyebrow }}
                    </span>
                </div>
            @endif

            <h1 class="cos-heading text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight leading-[1.12] mb-4 text-[#102A56]"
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
            </h1>

            @if($description)
                <p class="text-base sm:text-lg text-[#53647D] font-normal leading-relaxed {{ $descAlign }} font-sans">
                    {{ $description }}
                </p>
            @endif

            {{ $actions ?? '' }}
        </div>
    </div>
</section>
