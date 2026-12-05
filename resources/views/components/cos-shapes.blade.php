@props([
    'variant' => 'content', // hero, welcome, about, division, activity, article, gallery, project, detail, cta, contact, auth, minimal, content
    'class' => '',
])

<div class="cos-shape-layer cos-shapes-{{ $variant }} pointer-events-none select-none {{ $class }}" aria-hidden="true">
    @switch($variant)
        @case('hero')
            {{-- Hero: Large gradient orb, light blue blob behind main element, dot pattern on corners, geometric accents --}}
            <div class="absolute -top-24 -left-24 w-[480px] sm:w-[560px] h-[480px] sm:h-[560px] rounded-full pointer-events-none opacity-70"
                 style="background: radial-gradient(circle, rgba(37,99,235,0.14) 0%, rgba(147,197,253,0.06) 50%, transparent 75%); filter: blur(45px);"></div>
            <div class="absolute top-1/4 -right-28 w-[500px] sm:w-[580px] h-[500px] sm:h-[580px] rounded-full pointer-events-none opacity-65"
                 style="background: radial-gradient(circle at 70% 30%, rgba(219,234,254,0.65) 0%, rgba(147,197,253,0.18) 50%, transparent 75%); filter: blur(48px);"></div>
            <div class="absolute bottom-10 left-12 w-36 h-28 hidden md:block opacity-35"
                 style="background-image: radial-gradient(#102A56 1.5px, transparent 1.5px); background-size: 16px 16px;"></div>
            <div class="absolute top-20 right-16 w-32 h-32 hidden lg:block opacity-40"
                 style="background-image: radial-gradient(#2563EB 1.5px, transparent 1.5px); background-size: 16px 16px;"></div>
            <div class="absolute -bottom-20 right-1/4 w-72 h-72 rounded-full border border-blue-200/40 pointer-events-none hidden sm:block"></div>
            <div class="absolute -bottom-8 right-[28%] w-44 h-44 rounded-full border border-blue-300/25 pointer-events-none hidden md:block"></div>
            @break

        @case('welcome')
            {{-- Sambutan Ketua Umum: Rich, balanced abstract geometric shapes (Dot grids, wireframe circles, squircles, crosshairs, contour arcs, ambient glows) --}}

            {{-- 0. Section-wide subtle tech micro-grid pattern --}}
            <div class="absolute inset-0 pointer-events-none opacity-15"
                 style="background-image: radial-gradient(#2563EB 1px, transparent 1px); background-size: 28px 28px;"></div>

            {{-- 1. Ambient Glow Orbs --}}
            {{-- Top-Left cyan/blue ambient orb --}}
            <div class="absolute -top-32 -left-32 w-[520px] h-[520px] rounded-full pointer-events-none opacity-65"
                 style="background: radial-gradient(circle, rgba(147, 197, 253, 0.4) 0%, rgba(219, 234, 254, 0.15) 50%, transparent 75%); filter: blur(50px);"></div>

            {{-- Bottom-Right soft royal blue ambient glow --}}
            <div class="absolute -bottom-32 -right-32 w-[560px] h-[560px] rounded-full pointer-events-none opacity-50"
                 style="background: radial-gradient(circle at 75% 75%, rgba(37, 99, 235, 0.16) 0%, rgba(147, 197, 253, 0.08) 50%, transparent 75%); filter: blur(48px);"></div>

            {{-- Center-right behind card glowing halo orb --}}
            <div class="absolute top-1/3 right-1/4 w-[380px] h-[380px] rounded-full pointer-events-none opacity-40 hidden lg:block"
                 style="background: radial-gradient(circle, rgba(147, 197, 253, 0.35) 0%, transparent 65%); filter: blur(40px);"></div>

            {{-- 2. Dot Matrix Grids (Inspired by Image 1 & Image 2) --}}
            {{-- Top-Left dot matrix (7x6 dots) --}}
            <div class="absolute top-8 left-6 sm:left-12 lg:left-16 w-36 h-28 pointer-events-none opacity-45 hidden sm:block"
                 style="background-image: radial-gradient(#2563EB 1.5px, transparent 1.5px); background-size: 16px 16px;"></div>

            {{-- Bottom-Right dot matrix (8x7 dots) --}}
            <div class="absolute bottom-8 right-6 sm:right-12 lg:right-16 w-40 h-32 pointer-events-none opacity-45 hidden sm:block"
                 style="background-image: radial-gradient(#2563EB 1.5px, transparent 1.5px); background-size: 16px 16px;"></div>

            {{-- Mid-Right behind card subtle navy dot strip --}}
            <div class="absolute top-24 right-1/3 w-28 h-24 pointer-events-none opacity-25 hidden xl:block"
                 style="background-image: radial-gradient(#102A56 1.5px, transparent 1.5px); background-size: 16px 16px;"></div>

            {{-- 3. Wireframe Floating Shapes (Circles & Squircles as in reference images) --}}
            {{-- Left Side: Concentric circle outlines (Reference Image 1) --}}
            <div class="absolute top-28 left-4 lg:left-8 w-36 h-36 sm:w-44 sm:h-44 rounded-full border border-blue-200/60 pointer-events-none hidden md:block"></div>
            <div class="absolute top-36 left-12 lg:left-16 w-20 h-20 sm:w-28 sm:h-28 rounded-full border border-blue-300/35 pointer-events-none hidden md:block"></div>

            {{-- Right Side: Large circle outline (Reference Image 2) --}}
            <div class="absolute top-16 right-4 sm:right-10 w-44 h-44 sm:w-56 sm:h-56 rounded-full border border-blue-200/50 pointer-events-none hidden md:block"></div>

            {{-- Bottom-Right: Tilted squircle / rounded square outline (Reference Image 1 & 2) --}}
            <div class="absolute bottom-16 right-12 sm:right-24 w-24 h-24 sm:w-28 sm:h-28 rounded-[28px] border border-blue-300/45 rotate-12 pointer-events-none hidden sm:block"></div>

            {{-- Top-Left: Tilted squircle / rounded square outline --}}
            <div class="absolute top-12 left-1/4 w-16 h-16 sm:w-20 sm:h-20 rounded-[22px] border border-blue-200/50 -rotate-12 pointer-events-none hidden lg:block"></div>

            {{-- Bottom-Left: Floating diamond / rotated squircle with inner accent --}}
            <div class="absolute bottom-12 left-10 lg:left-24 w-16 h-16 rounded-2xl border border-blue-300/30 rotate-45 pointer-events-none hidden md:block">
                <span class="absolute inset-0 m-auto w-2 h-2 rounded-full bg-blue-400/40"></span>
            </div>

            {{-- 4. Tech Crosshairs & Vector Curves --}}
            {{-- Smooth organic contour wave SVG --}}
            <svg class="absolute top-0 left-0 w-96 h-96 text-blue-200/30 pointer-events-none -translate-x-16 -translate-y-16 hidden sm:block"
                 viewBox="0 0 380 380" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M-20 80 C100 80, 180 160, 180 280 C180 400, 260 460, 380 460" stroke="currentColor" stroke-width="32" stroke-linecap="round"/>
                <path d="M20 40 C140 40, 220 120, 220 240" stroke="currentColor" stroke-width="2" stroke-dasharray="6 6"/>
            </svg>

            {{-- Bottom-Right wavy decorative SVG contour --}}
            <svg class="absolute bottom-0 right-0 w-80 h-80 text-blue-200/25 pointer-events-none translate-x-12 translate-y-12 hidden md:block"
                 viewBox="0 0 320 320" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M60 360 C120 260, 200 200, 340 180" stroke="currentColor" stroke-width="2" stroke-dasharray="6 6"/>
                <circle cx="200" cy="200" r="4" fill="#2563EB" fill-opacity="0.3"/>
            </svg>

            {{-- Decorative Tech Crosses (+) --}}
            <div class="absolute top-20 left-1/3 text-blue-400/35 text-xs font-mono font-bold pointer-events-none select-none hidden lg:block">+</div>
            <div class="absolute bottom-24 left-1/2 text-blue-400/30 text-xs font-mono font-bold pointer-events-none select-none hidden lg:block">+</div>
            <div class="absolute top-1/2 right-12 text-blue-400/35 text-xs font-mono font-bold pointer-events-none select-none hidden sm:block">+</div>
            @break

        @case('about')
            {{-- Tentang COS & Organisasi: Abstract circle + curved shapes + subtle corner dots + geometric accent --}}
            <div class="absolute -top-24 -left-20 w-[420px] h-[420px] rounded-full pointer-events-none opacity-60"
                 style="background: radial-gradient(circle, rgba(147, 197, 253, 0.25) 0%, rgba(219, 234, 254, 0.08) 50%, transparent 70%); filter: blur(40px);"></div>
            <div class="absolute -bottom-24 -right-20 w-[450px] h-[450px] rounded-full pointer-events-none opacity-40"
                 style="background: radial-gradient(circle at 80% 80%, rgba(16, 42, 86, 0.15) 0%, rgba(23, 59, 120, 0.05) 50%, transparent 70%); filter: blur(35px);"></div>
            <div class="absolute top-12 right-12 w-32 h-32 rounded-full border border-blue-200/50 hidden md:block"></div>
            <div class="absolute bottom-16 left-12 w-24 h-24 rounded-full border border-[#102A56]/10 hidden md:block"></div>
            <div class="absolute top-1/2 left-4 w-28 h-28 hidden lg:block opacity-25"
                 style="background-image: radial-gradient(#102A56 1.5px, transparent 1.5px); background-size: 16px 16px;"></div>
            <div class="absolute bottom-10 right-1/3 w-16 h-16 rounded-2xl border border-blue-300/30 rotate-12 hidden lg:block"></div>
            @break

        @case('division')
            {{-- Divisi: Small subtle geometric accents, soft corner light, non-distracting for division cards --}}
            <div class="absolute top-0 right-0 w-[400px] h-[400px] rounded-full pointer-events-none opacity-50"
                 style="background: radial-gradient(circle at 80% 20%, rgba(37, 99, 235, 0.09) 0%, transparent 65%); filter: blur(36px);"></div>
            <div class="absolute bottom-0 left-0 w-[360px] h-[360px] rounded-full pointer-events-none opacity-40"
                 style="background: radial-gradient(circle at 20% 80%, rgba(16, 42, 86, 0.07) 0%, transparent 60%); filter: blur(30px);"></div>
            <div class="absolute top-8 left-8 w-24 h-24 hidden md:block opacity-25"
                 style="background-image: radial-gradient(#2563EB 1.5px, transparent 1.5px); background-size: 15px 15px;"></div>
            <div class="absolute bottom-12 right-12 w-16 h-16 rounded-2xl border border-blue-300/35 rotate-12 hidden lg:block"></div>
            <div class="absolute top-1/2 right-10 w-20 h-20 rounded-full border border-blue-200/40 hidden md:block"></div>
            @break

        @case('activity')
            {{-- Kegiatan & Upcoming: Corner gradient orb and subtle light blue blob, cards remain full focus --}}
            <div class="absolute -top-20 -right-20 w-[420px] h-[420px] rounded-full pointer-events-none opacity-50"
                 style="background: radial-gradient(circle, rgba(147, 197, 253, 0.22) 0%, rgba(37, 99, 235, 0.07) 45%, transparent 70%); filter: blur(40px);"></div>
            <div class="absolute -bottom-24 -left-20 w-[380px] h-[380px] rounded-full pointer-events-none opacity-40"
                 style="background: radial-gradient(circle, rgba(16, 42, 86, 0.09) 0%, transparent 65%); filter: blur(35px);"></div>
            <div class="absolute bottom-8 right-10 w-28 h-20 hidden md:block opacity-30"
                 style="background-image: radial-gradient(#102A56 1.5px, transparent 1.5px); background-size: 16px 16px;"></div>
            <div class="absolute top-12 left-10 w-20 h-20 rounded-full border border-blue-200/45 hidden lg:block"></div>
            <div class="absolute bottom-16 right-1/4 w-14 h-14 rounded-xl border border-blue-300/30 -rotate-6 hidden lg:block"></div>
            @break

        @case('article')
            {{-- Berita / Publikasi: Light and refined decoration, avoiding area behind titles and thumbnails --}}
            <div class="absolute top-10 left-1/2 -translate-x-1/2 w-[600px] h-[300px] rounded-full pointer-events-none opacity-35"
                 style="background: radial-gradient(ellipse at center, rgba(219, 234, 254, 0.5) 0%, transparent 70%); filter: blur(45px);"></div>
            <div class="absolute -bottom-16 right-0 w-[320px] h-[320px] rounded-full pointer-events-none opacity-35"
                 style="background: radial-gradient(circle at 70% 70%, rgba(37, 99, 235, 0.08) 0%, transparent 65%); filter: blur(30px);"></div>
            <div class="absolute top-16 right-8 w-24 h-24 hidden md:block opacity-25"
                 style="background-image: radial-gradient(#2563EB 1.5px, transparent 1.5px); background-size: 18px 18px;"></div>
            <div class="absolute bottom-10 left-8 w-18 h-18 rounded-full border border-blue-200/35 hidden md:block"></div>
            @break

        @case('gallery')
            {{-- Galeri: Minimal geometric accent, soft circles, doesn't interfere with photos --}}
            <div class="absolute -top-16 -left-16 w-[360px] h-[360px] rounded-full pointer-events-none opacity-40"
                 style="background: radial-gradient(circle, rgba(147, 197, 253, 0.18) 0%, transparent 65%); filter: blur(32px);"></div>
            <div class="absolute -bottom-16 -right-16 w-[360px] h-[360px] rounded-full pointer-events-none opacity-30"
                 style="background: radial-gradient(circle, rgba(16, 42, 86, 0.07) 0%, transparent 65%); filter: blur(30px);"></div>
            <div class="absolute top-10 right-10 w-28 h-28 rounded-full border border-blue-200/40 hidden md:block"></div>
            <div class="absolute bottom-10 left-10 w-20 h-20 rounded-full border border-[#102A56]/10 hidden md:block"></div>
            <div class="absolute top-1/2 left-6 w-20 h-20 hidden lg:block opacity-25"
                 style="background-image: radial-gradient(#102A56 1.5px, transparent 1.5px); background-size: 16px 16px;"></div>
            @break

        @case('project')
            {{-- Proyek Showcase: High tech modern subtle shapes, rotated geometric elements --}}
            <div class="absolute -top-24 -left-24 w-[450px] h-[450px] rounded-full pointer-events-none opacity-50"
                 style="background: radial-gradient(circle, rgba(37, 99, 235, 0.12) 0%, rgba(147, 197, 253, 0.06) 50%, transparent 70%); filter: blur(40px);"></div>
            <div class="absolute -bottom-24 -right-24 w-[420px] h-[420px] rounded-full pointer-events-none opacity-40"
                 style="background: radial-gradient(circle at 80% 80%, rgba(16, 42, 86, 0.11) 0%, transparent 65%); filter: blur(35px);"></div>
            <div class="absolute top-12 right-16 w-32 h-24 hidden md:block opacity-35"
                 style="background-image: radial-gradient(#2563EB 1.5px, transparent 1.5px); background-size: 16px 16px;"></div>
            <div class="absolute bottom-16 left-12 w-28 h-28 rounded-full border border-blue-300/35 hidden lg:block"></div>
            <div class="absolute top-1/3 right-10 w-16 h-16 rounded-2xl border border-blue-200/40 -rotate-12 hidden md:block"></div>
            @break

        @case('detail')
            {{-- Detail / Page Header: Prominent header atmosphere, clean reading space below --}}
            <div class="absolute -top-28 -right-20 w-[480px] h-[480px] rounded-full pointer-events-none opacity-55"
                 style="background: radial-gradient(circle at 60% 40%, rgba(37, 99, 235, 0.10) 0%, rgba(147, 197, 253, 0.05) 50%, transparent 70%); filter: blur(40px);"></div>
            <div class="absolute -bottom-24 -left-20 w-[360px] h-[360px] rounded-full pointer-events-none opacity-45"
                 style="background: radial-gradient(circle, rgba(16, 42, 86, 0.08) 0%, transparent 65%); filter: blur(30px);"></div>
            <div class="absolute bottom-6 right-12 w-32 h-24 hidden md:block opacity-30"
                 style="background-image: radial-gradient(#102A56 1.5px, transparent 1.5px); background-size: 16px 16px;"></div>
            <div class="absolute top-8 left-12 w-20 h-20 rounded-full border border-blue-200/40 hidden lg:block"></div>
            @break

        @case('cta')
            {{-- CTA Banner / Dark Navy Sections: Glowing light blue orbs, white/cyan dot patterns, subtle rings --}}
            <div class="absolute top-0 right-0 w-[420px] h-[420px] rounded-full pointer-events-none opacity-40"
                 style="background: radial-gradient(circle, rgba(37, 99, 235, 0.35) 0%, rgba(147, 197, 253, 0.1) 50%, transparent 70%); filter: blur(45px);"></div>
            <div class="absolute bottom-0 left-0 w-[360px] h-[360px] rounded-full pointer-events-none opacity-30"
                 style="background: radial-gradient(circle, rgba(147, 197, 253, 0.2) 0%, transparent 65%); filter: blur(40px);"></div>
            <div class="absolute inset-0 opacity-10 pointer-events-none"
                 style="background-image: radial-gradient(circle, #93C5FD 1px, transparent 1px); background-size: 24px 24px;"></div>
            <div class="absolute top-8 left-12 w-32 h-32 rounded-full border border-white/10 hidden md:block pointer-events-none"></div>
            <div class="absolute bottom-8 right-16 w-20 h-20 rounded-2xl border border-blue-300/20 rotate-12 hidden lg:block pointer-events-none"></div>
            @break

        @case('contact')
            {{-- Kontak & Support: Warm, trustworthy blue accents --}}
            <div class="absolute -top-24 -left-20 w-[420px] h-[420px] rounded-full pointer-events-none opacity-50"
                 style="background: radial-gradient(circle, rgba(147, 197, 253, 0.22) 0%, transparent 65%); filter: blur(38px);"></div>
            <div class="absolute -bottom-20 -right-20 w-[400px] h-[400px] rounded-full pointer-events-none opacity-40"
                 style="background: radial-gradient(circle at 80% 80%, rgba(16, 42, 86, 0.08) 0%, transparent 65%); filter: blur(35px);"></div>
            <div class="absolute top-10 right-14 w-28 h-24 hidden md:block opacity-30"
                 style="background-image: radial-gradient(#2563EB 1.5px, transparent 1.5px); background-size: 16px 16px;"></div>
            <div class="absolute bottom-12 left-10 w-24 h-24 rounded-full border border-blue-200/40 hidden lg:block"></div>
            @break

        @case('auth')
            {{-- Auth / Login / Register: Focused, ambient framing around form card --}}
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] rounded-full pointer-events-none opacity-60"
                 style="background: radial-gradient(circle, rgba(37, 99, 235, 0.11) 0%, rgba(147, 197, 253, 0.05) 50%, transparent 70%); filter: blur(50px);"></div>
            <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] rounded-full pointer-events-none opacity-50"
                 style="background: radial-gradient(circle at 80% 80%, rgba(16, 42, 86, 0.12) 0%, rgba(23, 59, 120, 0.05) 50%, transparent 70%); filter: blur(45px);"></div>
            <div class="absolute top-16 right-20 w-32 h-32 hidden md:block opacity-25"
                 style="background-image: radial-gradient(#2563EB 1.5px, transparent 1.5px); background-size: 18px 18px;"></div>
            <div class="absolute bottom-16 left-20 w-28 h-28 hidden md:block opacity-25"
                 style="background-image: radial-gradient(#102A56 1.5px, transparent 1.5px); background-size: 18px 18px;"></div>
            <div class="absolute top-1/3 -left-12 w-48 h-48 rounded-full border border-blue-200/40 hidden lg:block"></div>
            @break

        @case('minimal')
            {{-- Minimal / Admin Dashboard: Ultra-clean, subtle low-opacity shapes for non-distracting data readability --}}
            <div class="absolute -top-24 -right-24 w-[360px] h-[360px] rounded-full pointer-events-none opacity-30"
                 style="background: radial-gradient(circle, rgba(37, 99, 235, 0.06) 0%, transparent 65%); filter: blur(35px);"></div>
            <div class="absolute -bottom-24 -left-24 w-[340px] h-[340px] rounded-full pointer-events-none opacity-25"
                 style="background: radial-gradient(circle, rgba(16, 42, 86, 0.05) 0%, transparent 65%); filter: blur(30px);"></div>
            <div class="absolute top-8 right-12 w-24 h-16 hidden md:block opacity-15"
                 style="background-image: radial-gradient(#102A56 1.5px, transparent 1.5px); background-size: 16px 16px;"></div>
            <div class="absolute bottom-8 left-12 w-16 h-16 rounded-full border border-blue-200/25 hidden lg:block"></div>
            @break

        @default
            {{-- Default / Content Section: Well-balanced ambient orb + blob + dot grid --}}
            <div class="absolute -top-24 -left-20 w-[400px] h-[400px] rounded-full pointer-events-none opacity-50"
                 style="background: radial-gradient(circle, rgba(147, 197, 253, 0.20) 0%, transparent 65%); filter: blur(38px);"></div>
            <div class="absolute -bottom-20 -right-20 w-[420px] h-[420px] rounded-full pointer-events-none opacity-40"
                 style="background: radial-gradient(circle at 80% 80%, rgba(16, 42, 86, 0.08) 0%, transparent 65%); filter: blur(35px);"></div>
            <div class="absolute top-12 right-12 w-28 h-24 hidden md:block opacity-30"
                 style="background-image: radial-gradient(#2563EB 1.5px, transparent 1.5px); background-size: 16px 16px;"></div>
            <div class="absolute bottom-12 left-10 w-20 h-20 rounded-full border border-blue-200/40 hidden lg:block"></div>
    @endswitch
</div>