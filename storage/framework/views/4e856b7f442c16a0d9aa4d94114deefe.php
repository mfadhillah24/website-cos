<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection(
    'description',
    'UKM-IT Cyber Open Source — Wadah mahasiswa untuk belajar, berkembang, dan berkolaborasi dalam bidang teknologi informasi dan open source.'
); ?>

<?php $__env->startSection('content'); ?>


<style>
    /* ── Hero Slideshow ── */
    #hero-section {
        min-height: 100vh;
        min-height: 100dvh;
        height: 100vh;
        height: 100dvh;
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    @media (max-width: 1023px) {
        #hero-section {
            height: auto;
            min-height: 100vh;
            min-height: 100dvh;
        }
    }

    /* Fallback gradient when no photos in heroheader folder */
    #hero-section.hero-fallback {
        background: linear-gradient(-45deg, #FFFFFF 0%, #EAF3FF 20%, #FFFFFF 40%, rgba(30,136,229,0.03) 50%, #DCEBFF 60%, #FFFFFF 80%, rgba(7,26,82,0.015) 90%, #FFFFFF 100%);
        background-size: 400% 400%;
        animation: soft-gradient-flow 25s ease-in-out infinite;
    }
    @keyframes soft-gradient-flow {
        0%   { background-position: 0% 50%; }
        50%  { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* Slides */
    .hero-slide {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 1.8s ease-in-out;
        z-index: 0;
        will-change: opacity;
        overflow: hidden;
    }
    .hero-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center center;
        display: block;
    }
    .hero-slide.active {
        opacity: 0.7; /* Atur transparansi foto di sini (0.0 sangat transparan / pudar s/d 1.0 terlihat penuh) */
    }

    /* Reduced motion: disable crossfade animation */
    @media (prefers-reduced-motion: reduce) {
        .hero-slide {
            transition: none !important;
        }
        #hero-section.hero-fallback {
            animation: none !important;
            background-position: 0% 50% !important;
        }
    }
</style>

<section id="hero-section" class="<?php echo e(empty($heroSlideshowPhotos) ? 'hero-fallback' : ''); ?>" aria-label="Hero Section">

    <?php if(!empty($heroSlideshowPhotos)): ?>
        
        <div id="hero-slideshow" class="absolute inset-0 z-0 overflow-hidden bg-white" aria-hidden="true">
            <?php $__currentLoopData = $heroSlideshowPhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $photoUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="hero-slide <?php echo e($index === 0 ? 'active' : ''); ?>"
                     style="background-image: url('<?php echo e($photoUrl); ?>');"
                     data-src="<?php echo e($photoUrl); ?>">
                    <img src="<?php echo e($photoUrl); ?>"
                         alt="Hero COS"
                         class="w-full h-full object-cover object-center pointer-events-none select-none">
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="absolute inset-0 z-[1] pointer-events-none
            bg-white/40
            sm:bg-white/30
            lg:bg-gradient-to-r
            lg:from-white/75
            lg:via-white/30
            lg:to-transparent"
     aria-hidden="true">
        </div>

        
        <div class="absolute bottom-0 left-0 right-0 h-24 z-[2] pointer-events-none
                    bg-gradient-to-b from-transparent to-white/5"
             aria-hidden="true">
        </div>
    <?php endif; ?>

    
    <?php if (isset($component)) { $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cos-shapes','data' => ['variant' => 'hero','class' => 'z-[3]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cos-shapes'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'hero','class' => 'z-[3]']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $attributes = $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $component = $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>

    <div class="section-container relative z-10 w-full pt-24 pb-12 lg:pt-16 lg:pb-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 xl:gap-16 items-center">

            
            <div class="order-1">

                
                <div class="reveal fade-up inline-flex items-center gap-2 mb-8
                            py-1.5 px-4 rounded-full
                            bg-white/80 border border-primary-navy/10
                            backdrop-blur-sm shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-secondary-blue animate-pulse"></span>
                    <span class="text-xs font-semibold text-primary-navy tracking-widest uppercase">
                        #BRAVOCOS
                    </span>
                </div>

                
                <h1 class="reveal fade-up delay-75 tracking-tight leading-[1.12] mb-6">
                    <span class="block text-4xl md:text-5xl lg:text-[3.5rem] font-bold text-[#102A56]"
                          style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;">
                        UKM-IT<br>
                        <span class="text-[#2563EB]">Cyber Open Source</span>
                    </span>
                    <span class="block text-base md:text-lg font-medium text-gray-700 mt-3 font-sans">
                        <i>Open Your Mind For The Future With Open Source</i>
                    </span>
                </h1>

                
                <p class="reveal fade-up delay-150 max-w-lg mb-10 text-base leading-relaxed text-gray-700">
                    Wadah bagi mahasiswa untuk belajar teknologi, mengembangkan kreativitas,
                    membangun kolaborasi, dan menciptakan solusi digital melalui semangat Open Source.
                </p>

                
                <div class="reveal fade-up delay-200 flex flex-wrap items-center gap-3">

                    <a href="<?php echo e(route('public.kegiatan')); ?>" class="btn-hero-primary">

                        <svg width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>

                        Lihat Kegiatan

                    </a>

                    <a href="<?php echo e(route('register')); ?>" class="btn-hero-secondary">

                        Daftar Sekarang

                        <svg width="14" height="14" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>

                    </a>

                </div>

                
                <?php
                    $instagram = \App\Models\Setting::get('social_instagram') ?: 'https://instagram.com/cyberopensource';
                    $igUsername = '@' . trim(parse_url($instagram, PHP_URL_PATH), '/');
                ?>
                <div class="reveal fade-up delay-300 mt-8">
                    <div class="flex items-center gap-3">
                        <a href="<?php echo e($instagram); ?>" target="_blank" rel="noopener noreferrer" 
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/40 border border-gray-300 shadow-sm text-sm font-medium text-gray-700 hover:text-primary-navy hover:bg-white/80 hover:border-primary-navy/40 hover:shadow-md transition-all duration-300 group focus:outline-none focus:ring-2 focus:ring-primary-navy/50 backdrop-blur-md">
                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-instagram'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4 group-hover:scale-110 transition-transform duration-300']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                            <span><?php echo e($igUsername); ?></span>
                        </a>
                    </div>
                </div>

            </div>


            
            <div class="order-2 relative hidden lg:flex items-center justify-center"
                 id="terminal-parallax-wrap">

                
                <div class="cos-terminal w-full max-w-[460px]"
                     id="cos-terminal"
                     aria-label="Terminal interaktif COS"
                     aria-live="polite">

                    
                    <div class="cos-terminal-titlebar">

                        <span class="dot dot-red" aria-hidden="true"></span>
                        <span class="dot dot-yellow" aria-hidden="true"></span>
                        <span class="dot dot-green" aria-hidden="true"></span>

                        <span class="title-text">
                            cos@unitama — bash
                        </span>

                    </div>


                    
                    <div class="cos-terminal-logo">

                        <?php if(\App\Models\Setting::get('org_logo')): ?>

                            <img
                                src="<?php echo e(asset('images/' . \App\Models\Setting::get('org_logo'))); ?>"
                                alt="Logo Cyber Open Source"
                                class="cos-terminal-logo-img"
                                style="width:64px;height:auto;object-fit:contain;filter:drop-shadow(0 0 12px rgba(30,136,229,0.5));opacity:0.9;"
                            >

                        <?php else: ?>

                            <img
                                src="<?php echo e(asset('images/logo.png')); ?>"
                                alt="Logo Cyber Open Source"
                                style="width:64px;height:auto;object-fit:contain;filter:drop-shadow(0 0 12px rgba(30,136,229,0.5));opacity:0.9;"
                            >

                        <?php endif; ?>

                    </div>


                    
                    <div
                        class="cos-terminal-body"
                        id="terminal-body"
                        aria-label="Output terminal">
                        <!-- TerminalEngine will populate this -->
                    </div>

                </div>

            </div>

        </div>
    </div>

</section>


<?php $__env->startPush('scripts'); ?>
<script>
// Typewriter script removed in favor of TerminalEngine
</script>
<?php $__env->stopPush(); ?>




<section class="relative py-12 md:py-14 overflow-hidden bg-[#F8FAFC]"
         id="upcoming-section"
         aria-labelledby="upcoming-heading">

    
    <?php if (isset($component)) { $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cos-shapes','data' => ['variant' => 'activity']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cos-shapes'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'activity']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $attributes = $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $component = $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>


    <div
        class="section-container
               relative z-10
               flex flex-col
               items-center
               text-center">


        
        <div
            class="inline-flex items-center gap-1.5
                   px-3.5 py-1
                   rounded-full
                   bg-secondary-blue/8
                   border border-secondary-blue/20
                   text-secondary-blue
                   text-[11px]
                   font-bold
                   tracking-[0.12em]
                   uppercase
                   mb-4">

            <svg
                width="12"
                height="12"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true">

                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>

            </svg>

            Kegiatan Terdekat

        </div>


        
        <h2 id="upcoming-heading"
            class="cos-heading text-2xl sm:text-3xl md:text-4xl font-bold tracking-tight mb-6 text-[#102A56]"
            style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;">
            Agenda COS <span class="text-[#2563EB]">Selanjutnya</span>
        </h2>


        <?php if($upcomingActivity): ?>

            <?php

                // Build ISO 8601 target datetime
                $targetDt =
                    \Illuminate\Support\Carbon::parse(
                        $upcomingActivity->start_date
                    )
                    ->startOfDay()
                    ->toIso8601String();


                $endDt = null;

                if ($upcomingActivity->end_date) {

                    $endDt =
                        \Illuminate\Support\Carbon::parse(
                            $upcomingActivity->end_date
                        )
                        ->endOfDay()
                        ->toIso8601String();

                }


                // Server-side status
                $startCarbon =
                    \Illuminate\Support\Carbon::parse(
                        $upcomingActivity->start_date
                    )
                    ->startOfDay();


                $endCarbon =
                    $upcomingActivity->end_date
                        ? \Illuminate\Support\Carbon::parse(
                            $upcomingActivity->end_date
                          )->endOfDay()
                        : null;


                $serverStatus = 'upcoming';


                if ($now->greaterThanOrEqualTo($startCarbon)) {

                    if (
                        $endCarbon &&
                        $now->lessThanOrEqualTo($endCarbon)
                    ) {

                        $serverStatus = 'ongoing';

                    } elseif (!$endCarbon) {

                        $serverStatus =
                            $now->isSameDay($startCarbon)
                                ? 'ongoing'
                                : 'done';

                    } else {

                        $serverStatus = 'done';

                    }

                }


                // Format date range
                $dateRange =
                    $upcomingActivity->start_date
                    ->translatedFormat('d F Y');


                if (
                    $upcomingActivity->end_date &&
                    !$upcomingActivity->start_date
                        ->isSameDay(
                            $upcomingActivity->end_date
                        )
                ) {

                    $dateRange .=
                        ' — ' .
                        $upcomingActivity->end_date
                            ->translatedFormat('d F Y');

                }

            ?>


            
            <div class="mb-5 max-w-lg">

                
                <h3
                    class="text-xl md:text-2xl
                           font-extrabold
                           text-primary-navy
                           tracking-tight
                           mb-2
                           uppercase">

                    <?php echo e($upcomingActivity->title); ?>


                </h3>


                
                <p
                    class="text-sm md:text-base
                           font-bold
                           text-secondary-blue
                           uppercase
                           tracking-[0.08em]
                           mb-2">

                    <?php echo e($dateRange); ?>


                </p>


                
                <?php if($upcomingActivity->location): ?>

                    <p
                        class="inline-flex items-center justify-center
                               gap-2
                               text-sm md:text-base
                               font-semibold
                               text-slate-600
                               leading-relaxed">

                        <svg
                            width="16"
                            height="16"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="shrink-0 text-secondary-blue"
                            aria-hidden="true">

                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>

                        </svg>

                        <span>
                            <?php echo e($upcomingActivity->location); ?>

                        </span>

                    </p>

                <?php endif; ?>

            </div>


            <?php if($serverStatus === 'ongoing'): ?>

                
                <div
                    class="inline-flex items-center gap-2.5
                           px-5 py-2.5
                           rounded-full
                           bg-emerald-50
                           border border-emerald-200">

                    <span
                        class="w-2 h-2
                               rounded-full
                               bg-emerald-500
                               animate-pulse">
                    </span>

                    <span
                        class="text-emerald-700
                               font-semibold
                               text-sm
                               tracking-wide">

                        Kegiatan Sedang Berlangsung

                    </span>

                </div>

                <?php $__env->startPush('scripts'); ?>
                <script>
                (function () {
                    'use strict';
                    window.COS_COUNTDOWN = {
                        eventName : <?php echo json_encode($upcomingActivity->title, 15, 512) ?>,
                        eventSlug : <?php echo json_encode($upcomingActivity->slug, 15, 512) ?>,
                        isOngoing : true,
                        _subs     : [],
                        subscribe : function (fn) {
                            this._subs.push(fn);
                            fn(this);
                        }
                    };
                    if (typeof window.initNavbarCountdown === 'function') {
                        window.initNavbarCountdown(window.COS_COUNTDOWN);
                    }
                    var navPreview = document.getElementById('navbar-event-preview');
                    if (navPreview) {
                        navPreview.style.opacity = '1';
                        navPreview.style.transform = 'translateY(0)';
                    }
                }());
                </script>
                <?php $__env->stopPush(); ?>


            <?php elseif($serverStatus === 'upcoming'): ?>

                
                <div
                    id="countdown-wrap"
                    class="mt-2
                           w-full max-w-[520px]
                           bg-white
                           border border-[#E2E8F0]
                           rounded-2xl
                           shadow-sm shadow-slate-100
                           px-6 py-5
                           mb-5">

                    
                    <div
                        class="flex items-start
                               justify-center
                               gap-0">

                        <?php $__currentLoopData = [
                            [
                                'id' => 'cd-days',
                                'label' => 'Hari'
                            ],
                            [
                                'id' => 'cd-hours',
                                'label' => 'Jam'
                            ],
                            [
                                'id' => 'cd-minutes',
                                'label' => 'Menit'
                            ],
                            [
                                'id' => 'cd-seconds',
                                'label' => 'Detik'
                            ],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <div
                                class="flex flex-col
                                       items-center
                                       px-3 sm:px-4 md:px-5">

                                <span
                                    id="<?php echo e($unit['id']); ?>"
                                    class="text-[2.25rem]
                                           sm:text-[2.6rem]
                                           md:text-[3rem]
                                           font-extrabold
                                           text-primary-navy
                                           tabular-nums
                                           leading-none"
                                    aria-live="polite"
                                    aria-atomic="true">

                                    --

                                </span>

                                <span
                                    class="mt-1.5
                                           text-[10px]
                                           font-bold
                                           uppercase
                                           tracking-[0.14em]
                                           text-slate-400">

                                    <?php echo e($unit['label']); ?>


                                </span>

                            </div>


                            <?php if(!$loop->last): ?>

                                <span
                                    class="text-[2rem]
                                           font-light
                                           text-slate-200
                                           mt-0.5
                                           leading-none
                                           select-none"
                                    aria-hidden="true">

                                    :

                                </span>

                            <?php endif; ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>

                </div>


                
               <a href="<?php echo e(route('public.kegiatan.show', $upcomingActivity->slug)); ?>"
   class="inline-flex items-center gap-1.5
          px-5 py-2.5 rounded-xl
          border border-secondary-blue/30 bg-white
          text-secondary-blue text-sm font-semibold
          hover:bg-secondary-blue hover:text-white hover:border-secondary-blue
          transition-all duration-200 shadow-sm">
    Lihat Detail Kegiatan
    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="2.5"
         stroke-linecap="round" stroke-linejoin="round"
         aria-hidden="true">
        <polyline points="9 18 15 12 9 6"/>
    </svg>
</a>



                
                <?php $__env->startPush('scripts'); ?>
                <script>
                (function () {
                    'use strict';

                    // ═══════════════════════════════════════════════
                    // SHARED COUNTDOWN STATE — single timer, one source
                    // ═══════════════════════════════════════════════

                    var TARGET_ISO = <?php echo json_encode($targetDt, 15, 512) ?>;
                    var END_ISO    = <?php echo json_encode($endDt, 15, 512) ?>;

                    var targetMs = new Date(TARGET_ISO).getTime();
                    var endMs    = END_ISO ? new Date(END_ISO).getTime() : null;

                    // Expose shared state so navbar (and any other subscriber)
                    // can read and react without running a second timer.
                    window.COS_COUNTDOWN = {
                        eventName : <?php echo json_encode($upcomingActivity->title, 15, 512) ?>,
                        targetMs  : targetMs,
                        endMs     : endMs,
                        d: 0, h: 0, m: 0, s: 0,
                        cdStr     : '',        // formatted for navbar compact display
                        isOngoing : false,
                        _subs     : [],
                        subscribe : function (fn) {
                            this._subs.push(fn);
                            // Immediately notify with current state if already ticking
                            if (this.cdStr) fn(this);
                        },
                        _notify   : function () {
                            var self = this;
                            this._subs.forEach(function (fn) { fn(self); });
                        }
                    };

                    // ── DOM refs ──
                    var elDays    = document.getElementById('cd-days');
                    var elHours   = document.getElementById('cd-hours');
                    var elMinutes = document.getElementById('cd-minutes');
                    var elSeconds = document.getElementById('cd-seconds');
                    var wrap      = document.getElementById('countdown-wrap');


                    function pad(n) {
                        return n < 10 ? '0' + n : String(n);
                    }


                    // Compact format for navbar (e.g. "12d 08h 43m 12s" or "43m 21s")
                    function formatNavCd(d, h, m, s) {
                        if (d > 0) return d + 'd ' + pad(h) + 'h ' + pad(m) + 'm ' + pad(s) + 's';
                        if (h > 0) return pad(h) + 'h ' + pad(m) + 'm ' + pad(s) + 's';
                        return pad(m) + 'm ' + pad(s) + 's';
                    }


                    function showOngoing() {

                        if (!wrap) return;

                        wrap.innerHTML =
                            '<div class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full' +
                            ' bg-emerald-50 border border-emerald-200">' +

                            '<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>' +

                            '<span class="text-emerald-700 font-semibold text-sm tracking-wide">' +

                            'Kegiatan Sedang Berlangsung' +

                            '</span>' +

                            '</div>';

                    }


                    function tick() {

                        var now  = Date.now();
                        var diff = targetMs - now;


                        if (diff <= 0) {

                            if (endMs && now < endMs) {
                                showOngoing();
                                // Notify navbar that event is ongoing
                                window.COS_COUNTDOWN.isOngoing = true;
                                window.COS_COUNTDOWN.cdStr     = 'Berlangsung';
                                window.COS_COUNTDOWN._notify();
                            }

                            return;
                        }


                        var totalSec = Math.floor(diff / 1000);
                        var days     = Math.floor(totalSec / 86400);
                        var hours    = Math.floor((totalSec % 86400) / 3600);
                        var minutes  = Math.floor((totalSec % 3600) / 60);
                        var seconds  = totalSec % 60;


                        // ── Update section countdown elements ──
                        if (elDays)    elDays.textContent    = pad(days);
                        if (elHours)   elHours.textContent   = pad(hours);
                        if (elMinutes) elMinutes.textContent = pad(minutes);
                        if (elSeconds) elSeconds.textContent = pad(seconds);


                        // ── Update shared countdown state ──
                        window.COS_COUNTDOWN.d     = days;
                        window.COS_COUNTDOWN.h     = hours;
                        window.COS_COUNTDOWN.m     = minutes;
                        window.COS_COUNTDOWN.s     = seconds;
                        window.COS_COUNTDOWN.cdStr = formatNavCd(days, hours, minutes, seconds);
                        window.COS_COUNTDOWN._notify();


                        setTimeout(tick, 1000);

                    }


                    // Start timer
                    tick();


                    // ── Connect to navbar preview ──
                    // window.initNavbarCountdown is defined in layouts/public.blade.php.
                    // It subscribes to window.COS_COUNTDOWN without running a second timer.
                    if (typeof window.initNavbarCountdown === 'function') {
                        window.initNavbarCountdown(window.COS_COUNTDOWN);
                    }


                    // ═══════════════════════════════════════════════
                    // SCROLL MORPH — countdown section → navbar preview
                    // ═══════════════════════════════════════════════

                    var section    = document.getElementById('upcoming-section');
                    var cdWrap     = document.getElementById('countdown-wrap');
                    var navPreview = document.getElementById('navbar-event-preview');

                    if (!section || !cdWrap || !navPreview) return;

                    var prefersRM = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    var ticking   = false;


                    // Quadratic ease-out: fast start, smooth stop
                    function easeOut(t) {
                        return 1 - (1 - t) * (1 - t);
                    }


                    function getScrollProgress() {
                        var rect    = section.getBoundingClientRect();
                        var viewH   = window.innerHeight;
                        var navH    = 68;

                        // ── Morph zones ──
                        // Zone start: section.bottom at 62% of viewport (section still mostly in view)
                        // Zone end:   section.bottom just clears the navbar (section gone)
                        var morphStart = viewH * 0.62;
                        var morphEnd   = navH + 16;

                        if (morphStart <= morphEnd) return 0;

                        var raw = 1 - (rect.bottom - morphEnd) / (morphStart - morphEnd);
                        return Math.max(0, Math.min(1, raw));
                    }


                    function applyMorph(progress) {

                        if (prefersRM) {
                            // Reduced motion: binary crossfade at 50% threshold
                            var past = progress >= 0.5;
                            // navPreview.style.opacity = past ? '1' : '0';
                            cdWrap.style.opacity     = past ? '0' : '1';
                            cdWrap.style.transform   = '';
                            // navPreview.style.transform = '';
                            return;
                        }

                        var isMobile  = window.innerWidth < 768;

                        // ── Countdown card (section): fade + translateY + subtle scale ──
                        // Starts fading at 30% progress, fully gone at 100%
                        var cdOpacity = progress < 0.30 ? 1 : Math.max(0, 1 - (progress - 0.30) / 0.70);
                        var cdScale   = 1 - progress * 0.04;                   // max 4% shrink
                        var cdTransY  = isMobile ? -progress * 6 : -progress * 12;  // moves up

                        cdWrap.style.opacity   = cdOpacity.toFixed(3);
                        cdWrap.style.transform =
                            'translateY(' + cdTransY.toFixed(1) + 'px)' +
                            ' scale(' + cdScale.toFixed(3) + ')';

                        // ── Navbar preview: selalu tampil dari awal ──
                        // Kode di bawah dikomentari agar countdown di navbar selalu muncul tanpa perlu scroll
                        /*
                        var navRaw  = progress < 0.45 ? 0 : (progress - 0.45) / 0.55;
                        var navProg = Math.min(1, navRaw);
                        var easedP  = easeOut(navProg);

                        // Mobile: subtler translate (4px vs 8px)
                        var maxTransY = isMobile ? 4 : 8;
                        var navTransY = (1 - easedP) * -maxTransY;

                        navPreview.style.opacity   = easedP.toFixed(3);
                        navPreview.style.transform =
                            'translateY(' + navTransY.toFixed(1) + 'px)';
                        */
                        
                        // Set tampilan navbar agar tetap penuh
                        navPreview.style.opacity = '1';
                        navPreview.style.transform = 'translateY(0)';
                    }


                    function onScroll() {
                        if (ticking) return;
                        ticking = true;
                        requestAnimationFrame(function () {
                            ticking = false;
                            applyMorph(getScrollProgress());
                        });
                    }


                    window.addEventListener('scroll', onScroll, { passive: true });

                    // Initial render (handles page load at mid-scroll on refresh)
                    applyMorph(getScrollProgress());

                }());
                </script>
                <?php $__env->stopPush(); ?>



            <?php else: ?>

                
                <p class="text-sm text-gray-400">
                    Kegiatan telah selesai dilaksanakan.
                </p>

            <?php endif; ?>


        <?php else: ?>

            
            <div
                class="flex flex-col
                       items-center
                       gap-3
                       py-4">

                <div
                    class="inline-flex items-center
                           justify-center
                           w-12 h-12
                           rounded-full
                           bg-secondary-blue/8
                           border border-secondary-blue/15">

                    <svg
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="text-secondary-blue/50"
                        aria-hidden="true">

                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>

                    </svg>

                </div>

                <p class="text-sm font-medium text-gray-400">
                    Belum ada kegiatan mendatang.
                </p>

                <a
                    href="<?php echo e(route('public.kegiatan')); ?>"
                    class="inline-flex items-center gap-1
                           text-xs font-semibold
                           text-secondary-blue
                           hover:underline
                           underline-offset-2
                           transition-colors">

                    Lihat semua kegiatan

                    <svg
                        width="11"
                        height="11"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true">

                        <polyline points="9 18 15 12 9 6"/>

                    </svg>

                </a>

            </div>

        <?php endif; ?>

    </div>
</section>




<?php if($ketuaUmum): ?>
    <?php
        $member = $ketuaUmum->member;
        $sambutan = \App\Models\Setting::get('ketua_sambutan', '');
    ?>

    <section class="relative overflow-hidden py-16 md:py-24 lg:py-28"
             id="sambutan-ketua-umum"
             style="background: linear-gradient(135deg, #F8FAFD 0%, #F4F7FC 60%, #EFF4FB 100%);">

        
        <?php if (isset($component)) { $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cos-shapes','data' => ['variant' => 'welcome']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cos-shapes'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'welcome']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $attributes = $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $component = $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>

        <div class="section-container relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 xl:gap-16 items-center">

                
                <div class="lg:col-span-7 flex flex-col justify-center">

                    
                    <div class="flex items-center gap-3 mb-5">
                        <span class="inline-block w-8 h-[3px] bg-[#2563EB] rounded-full" aria-hidden="true"></span>

                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EAF1FF] border border-[#D5E3FC] text-[#2563EB] text-xs font-bold tracking-wider uppercase shadow-xs">
                            
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m3 11 18-5v12L3 14v-3z"/>
                                <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                            </svg>
                            <span>Sambutan Ketua Umum</span>
                        </div>
                    </div>

                    
                    <h2 class="text-4xl sm:text-5xl lg:text-[54px] font-bold tracking-tight leading-[1.12] mb-4 text-[#102A56]"
                        style="font-family: 'Playfair Display', Georgia, serif;">
                        Selamat Datang di<br>
                        <span class="text-[#2563EB]">UKM-IT COS</span>
                    </h2>

                    
                    <p class="text-base sm:text-lg text-[#53647D] font-normal leading-relaxed mb-8 max-w-xl">
                        Berkarya, berkolaborasi, dan bertumbuh bersama teknologi.
                    </p>

                    
                    <div class="relative bg-white rounded-[24px] border border-[#E3EAF5] p-7 sm:p-9 shadow-[0_12px_36px_-12px_rgba(16,42,86,0.08)] hover:shadow-[0_16px_44px_-12px_rgba(16,42,86,0.12)] transition-shadow duration-300">

                        
                        <div class="mb-5 text-[#2563EB]">
                            <svg class="w-9 h-9 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                            </svg>
                        </div>

                        
                        <div class="text-[#334155] text-sm sm:text-[15px] leading-[1.8] space-y-4 mb-7 text-left font-normal">
                            <?php if($sambutan): ?>
                                <?php $__currentLoopData = explode("\n", $sambutan); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(trim($paragraph) !== ''): ?>
                                        <p><?php echo e(trim($paragraph)); ?></p>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <p class="italic text-slate-400">
                                    Sambutan Ketua Umum belum tersedia. Silakan isi melalui menu Settings pada panel admin.
                                </p>
                            <?php endif; ?>
                        </div>

                        
                        <div class="flex items-center pt-2">
                            <span class="w-1 h-9 bg-[#2563EB] rounded-full mr-3.5 shrink-0" aria-hidden="true"></span>
                            <div>
                                <h4 class="text-base font-bold text-[#102A56] leading-tight">
                                    <?php echo e($member->name ?? 'Kasfillah'); ?>

                                </h4>
                                <p class="text-xs sm:text-sm text-[#64748B] font-medium leading-tight mt-0.5">
                                    <?php echo e($ketuaUmum->position->name ?? 'Ketua Umum'); ?> UKM-IT Cyber Open Source
                                </p>
                            </div>
                        </div>

                    </div>

                </div>


                
                <div class="lg:col-span-5 relative flex justify-center">

                    
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[420px] h-[420px] rounded-full pointer-events-none z-0 opacity-70 hidden sm:block"
                         style="background: radial-gradient(circle, rgba(147, 197, 253, 0.45) 0%, rgba(37, 99, 235, 0.12) 45%, transparent 70%); filter: blur(45px);"
                         aria-hidden="true">
                    </div>

                    
                    <div class="absolute -top-4 -right-4 sm:-top-5 sm:-right-5 w-full max-w-[340px] sm:max-w-[380px] lg:max-w-[400px] h-[480px] sm:h-[520px] rounded-[32px] bg-[#2563EB] pointer-events-none z-0 transform translate-x-2 -translate-y-2 opacity-95 hidden sm:block" aria-hidden="true">
                    </div>

                    
                    <div class="relative z-10 w-full max-w-[340px] sm:max-w-[380px] lg:max-w-[400px] bg-white rounded-[28px] sm:rounded-[32px] p-4 sm:p-5 pb-6 border border-[#E3EAF5] shadow-[0_20px_50px_-15px_rgba(16,42,86,0.12)] hover:shadow-[0_24px_60px_-15px_rgba(16,42,86,0.18)] transition-all duration-300">

                        
                        <div class="relative w-full h-[360px] sm:h-[400px] lg:h-[420px] rounded-[22px] overflow-hidden bg-slate-100 border border-slate-100/80 shadow-xs"
                             style="height: 420px; min-height: 380px;">
                            <?php if($member && $member->photo): ?>
                                <img src="<?php echo e(asset('images/' . $member->photo)); ?>"
                                     alt="<?php echo e($member->name ?? 'Ketua Umum'); ?>"
                                     class="w-full h-full select-none pointer-events-none transition-transform duration-500"
                                     style="object-fit: cover !important; object-position: center 20% !important; width: 100% !important; height: 100% !important; display: block;">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-300">
                                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-user'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-24 h-24']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        
                        <div class="pt-5 pb-1 text-center">
                            <h3 class="text-xl sm:text-2xl font-bold text-[#102A56] tracking-tight mb-1"
                                style="font-family: 'Playfair Display', Georgia, serif;">
                                <?php echo e($member->name ?? 'Kasfillah'); ?>

                            </h3>

                            <p class="text-sm text-[#64748B] font-medium mb-3">
                                <?php echo e($ketuaUmum->position->name ?? 'Ketua Umum'); ?>

                            </p>

                            
                            <div class="w-2/3 h-px bg-[#E3EAF5] mx-auto my-3"></div>

                            <p class="text-xs sm:text-sm font-semibold text-[#2563EB] tracking-wide">
                                UKM-IT Cyber Open Source
                            </p>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>
<?php endif; ?>




<section class="section-spacing relative overflow-hidden bg-white">
    
    <?php if (isset($component)) { $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cos-shapes','data' => ['variant' => 'about']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cos-shapes'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'about']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $attributes = $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $component = $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>

    <div class="section-container relative z-10">

        <div
            class="grid
                   grid-cols-1
                   lg:grid-cols-2
                   gap-16
                   items-center">


            
            <div class="reveal fade-up">

                <div class="flex items-center gap-2.5 mb-3">
                    <span class="inline-block w-6 h-[2.5px] bg-[#2563EB] rounded-full" aria-hidden="true"></span>
                    <span class="text-xs font-bold tracking-wider uppercase text-[#2563EB] font-sans">
                        Tentang Kami
                    </span>
                </div>

                <h2 class="cos-heading text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight leading-[1.12] mb-6 text-[#102A56]"
                    style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;">
                    Wadah Mahasiswa untuk<br>
                    <span class="text-[#2563EB]">Belajar, Berkarya, & Berinovasi</span>
                </h2>


                <div
                    class="mb-8
                           space-y-4
                           text-sm md:text-base
                           leading-relaxed
                           text-gray-500">

                    <p>

                        <?php echo e(\App\Models\Setting::get(
                            'org_description',
                            'UKM-IT Cyber Open Source adalah Unit Kegiatan Mahasiswa yang berfokus pada pengembangan kemampuan di bidang teknologi informasi.'
                        )); ?>


                    </p>

                </div>


                <a
                    href="<?php echo e(route('public.tentang')); ?>"
                    class="btn-primary
                           !px-6 !py-3
                           !text-sm
                           shadow-sm">

                    Baca Profil Lengkap

                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-arrow-right'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>

                </a>

            </div>


            
            <div
                class="grid
                       grid-cols-2
                       gap-5">

                <?php

                    $features = [

                        [
                            'title' => 'Open Source',
                            'desc' => 'Mendukung dan mengembangkan kultur open source di lingkungan kampus.',
                            'icon' => '<path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>',
                            'color' => 'text-secondary-blue',
                            'bg' => 'bg-blue-50',
                            'offset' => false,
                        ],

                        [
                            'title' => 'Kolaborasi',
                            'desc' => 'Bekerjasama membangun proyek inovatif bersama anggota lintas divisi.',
                            'icon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
                            'color' => 'text-primary-navy',
                            'bg' => 'bg-indigo-50',
                            'offset' => false,
                        ],

                        [
                            'title' => 'Inovasi',
                            'desc' => 'Mendorong kreativitas dan solusi digital yang berdampak nyata bagi masyarakat.',
                            'icon' => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
                            'color' => 'text-orange-500',
                            'bg' => 'bg-orange-50',
                            'offset' => false,
                        ],

                        [
                            'title' => 'Komunitas',
                            'desc' => 'Membangun jaringan mahasiswa yang saling mendukung dan menginspirasi.',
                            'icon' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
                            'color' => 'text-emerald-600',
                            'bg' => 'bg-emerald-50',
                            'offset' => false,
                        ],

                    ];

                ?>


                <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <div
                        class="reveal fade-up
                               delay-<?php echo e($i * 75); ?>

                               ui-card
                               flex flex-col
                               items-start
                               gap-3
                               p-5
                               text-left
                               transition-shadow duration-200
                               hover:shadow-md
                               <?php echo e($feature['offset'] ? 'mt-6' : ''); ?>">

                        <div
                            class="flex
                                   h-11 w-11
                                   shrink-0
                                   items-center
                                   justify-center
                                   rounded-xl
                                   <?php echo e($feature['bg']); ?>

                                   <?php echo e($feature['color']); ?>">

                            <svg
                                width="22"
                                height="22"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <?php echo $feature['icon']; ?>


                            </svg>

                        </div>


                        <div>

                            <h3
                                class="mb-1
                                       text-sm
                                       font-bold
                                       text-gray-900">

                                <?php echo e($feature['title']); ?>


                            </h3>


                            <p
                                class="text-xs
                                       leading-relaxed
                                       text-gray-500">

                                <?php echo e($feature['desc']); ?>


                            </p>

                        </div>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

        </div>

    </div>

</section>




<?php if($divisions->count() > 0): ?>

    <section
        class="section-spacing
               border-y border-gray-100
               bg-[#F8FAFD] relative overflow-hidden">

        
        <?php if (isset($component)) { $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cos-shapes','data' => ['variant' => 'division']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cos-shapes'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'division']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $attributes = $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $component = $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>

        <div class="section-container relative z-10">


            
            <div
                class="reveal fade-up
                       mx-auto
                       mb-14
                       max-w-2xl
                       text-center">

                <div class="flex items-center justify-center gap-2.5 mb-3">
                    <span class="inline-block w-6 h-[2.5px] bg-[#2563EB] rounded-full" aria-hidden="true"></span>
                    <span class="text-xs font-bold tracking-wider uppercase text-[#2563EB] font-sans">
                        Bidang Fokus
                    </span>
                </div>


                <h2 class="cos-heading text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight leading-[1.12] mb-4 text-[#102A56]"
                    style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;">
                    Eksplorasi Divisi<br>
                    <span class="text-[#2563EB]">UKM-IT COS</span>
                </h2>


                <p
                    class="text-sm md:text-base
                           leading-relaxed
                           text-gray-500">

                    Setiap divisi memiliki peran penting dalam pengembangan skill
                    anggota di bidang yang lebih spesifik.

                </p>

            </div>


            
            <div
                class="grid
                       grid-cols-1
                       gap-6
                       md:grid-cols-2
                       lg:grid-cols-3">

                <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $division): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <a
                        href="<?php echo e(route('public.divisi.show', $division->slug)); ?>"
                        class="reveal fade-up
                               delay-<?php echo e(($i % 3) * 75); ?>

                               ui-card
                               group
                               block
                               border-gray-100
                               p-6
                               transition-all duration-200
                               hover:border-secondary-blue/30
                               hover:shadow-md">


                        
                        <div
                            class="mb-5
                                   flex
                                   h-12 w-12
                                   items-center
                                   justify-center
                                   rounded-xl
                                   border border-gray-200
                                   bg-gray-50
                                   text-gray-400
                                   transition-all duration-200
                                   group-hover:border-primary-navy
                                   group-hover:bg-primary-navy
                                   group-hover:text-white">

                            <?php
                                $divName = strtolower($division->name);
                            ?>
                            <?php if(str_contains($divName, 'programming')): ?>
                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-terminal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                            <?php elseif(str_contains($divName, 'network')): ?>
                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-network'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                            <?php elseif(str_contains($divName, 'dkv') || str_contains($divName, 'multimedia') || str_contains($divName, 'desain')): ?>
                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-palette'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                            <?php else: ?>
                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-layers'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                            <?php endif; ?>
                        </div>

                        
                        <h3
                            class="mb-2
                                   text-base
                                   font-bold
                                   text-gray-900
                                   transition-colors duration-200
                                   group-hover:text-secondary-blue">

                            <?php echo e($division->name); ?>


                        </h3>


                        
                        <p
                            class="mb-5
                                   line-clamp-2
                                   text-sm
                                   leading-relaxed
                                   text-gray-400">

                            <?php echo e($division->description); ?>


                        </p>


                        
                        <div
                            class="flex
                                   items-center
                                   gap-1.5
                                   text-xs
                                   font-semibold
                                   text-secondary-blue
                                   transition-all duration-200
                                   group-hover:gap-3">

                            Pelajari lebih lanjut

                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-arrow-right'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>

                        </div>

                    </a>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

        </div>

    </section>

<?php endif; ?>




<?php if(isset($featuredProjects) && $featuredProjects->count() > 0): ?>
    <section class="section-spacing bg-slate-50/70 border-b border-gray-100 relative overflow-hidden" id="proyek-showcase">
        
        <?php if (isset($component)) { $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cos-shapes','data' => ['variant' => 'project']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cos-shapes'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'project']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $attributes = $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $component = $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>

        <div class="section-container relative z-10">

            
            <div class="reveal fade-up mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="inline-block w-6 h-[2.5px] bg-[#2563EB] rounded-full" aria-hidden="true"></span>
                        <span class="text-xs font-bold tracking-wider uppercase text-[#2563EB] font-sans">
                            Showcase Karya
                        </span>
                    </div>
                    <h2 class="cos-heading text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight leading-[1.12] mb-3 text-[#102A56]"
                        style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;">
                        Proyek Unggulan<br>
                        <span class="text-[#2563EB]">Anggota COS</span>
                    </h2>
                    <p class="mt-2 text-gray-500 max-w-xl text-sm md:text-base leading-relaxed">
                        Karya, aplikasi, dan eksperimen teknologi yang dikembangkan oleh anggota UKM-IT COS untuk menjawab kebutuhan nyata.
                    </p>
                </div>

                <div class="shrink-0">
                    <a href="<?php echo e(route('public.proyek')); ?>"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-secondary-blue bg-white border border-gray-200 shadow-sm hover:bg-blue-50/50 hover:border-blue-200 hover:text-blue-700 transition-all group">
                        <span>Lihat Semua Proyek</span>
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>

            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8" style="align-items: start;">
                <?php $__currentLoopData = $featuredProjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="reveal fade-up delay-<?php echo e(($i % 3) * 75); ?>" style="min-height: 480px;">
                        <?php if (isset($component)) { $__componentOriginalaf248bfde0abad9983457f70c39ccff5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaf248bfde0abad9983457f70c39ccff5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.project-flip-card','data' => ['project' => $project]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('project-flip-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['project' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($project)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalaf248bfde0abad9983457f70c39ccff5)): ?>
<?php $attributes = $__attributesOriginalaf248bfde0abad9983457f70c39ccff5; ?>
<?php unset($__attributesOriginalaf248bfde0abad9983457f70c39ccff5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalaf248bfde0abad9983457f70c39ccff5)): ?>
<?php $component = $__componentOriginalaf248bfde0abad9983457f70c39ccff5; ?>
<?php unset($__componentOriginalaf248bfde0abad9983457f70c39ccff5); ?>
<?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

        </div>
    </section>
<?php endif; ?>




<?php if($latestArticles->count() > 0): ?>

    <section class="section-spacing relative overflow-hidden bg-white">
        
        <?php if (isset($component)) { $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cos-shapes','data' => ['variant' => 'article']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cos-shapes'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'article']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $attributes = $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $component = $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>

        <div class="section-container relative z-10">


            
            <div
                class="reveal fade-up
                       mb-12
                       flex flex-col
                       items-start
                       justify-between
                       gap-4
                       sm:flex-row
                       sm:items-end">

                <div>

                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="inline-block w-6 h-[2.5px] bg-[#2563EB] rounded-full" aria-hidden="true"></span>
                        <span class="text-xs font-bold tracking-wider uppercase text-[#2563EB] font-sans">
                            Publikasi
                        </span>
                    </div>


                    <h2 class="cos-heading text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight leading-[1.12] text-[#102A56]"
                        style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;">
                        Informasi & Berita<br>
                        <span class="text-[#2563EB]">Terbaru</span>
                    </h2>

                </div>


                <a
                    href="<?php echo e(route('public.berita')); ?>"
                    class="btn-secondary
                           !text-sm
                           flex-shrink-0">

                    Lihat Semua Berita

                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-arrow-right'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>

                </a>

            </div>


            
            <div
                class="grid
                       grid-cols-1
                       gap-7
                       md:grid-cols-2
                       lg:grid-cols-3">

                <?php $__currentLoopData = $latestArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <a
                        href="<?php echo e(route('public.berita.show', $article->slug)); ?>"
                        class="reveal fade-up
                               delay-<?php echo e(($i % 3) * 75); ?>

                               ui-card
                               group
                               flex flex-col
                               overflow-hidden
                               transition-all duration-200
                               hover:shadow-md">


                        
                        <div
                            class="relative
                                   aspect-video
                                   overflow-hidden
                                   bg-gray-100">

                            <?php if($article->thumbnail): ?>

                                <img
                                    src="<?php echo e(asset('images/' . $article->thumbnail)); ?>"
                                    alt="<?php echo e($article->title); ?>"
                                    class="w-full h-full
                                           object-cover
                                           transition-transform duration-500
                                           group-hover:scale-105"
                                >

                            <?php else: ?>

                                <div
                                    class="flex
                                           w-full h-full
                                           items-center
                                           justify-center
                                           bg-gradient-to-br
                                           from-gray-100
                                           to-gray-200
                                           text-gray-300">

                                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-image'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>

                                </div>

                            <?php endif; ?>


                            
                            <?php if($article->category): ?>

                                <span
                                    class="absolute
                                           top-3 left-3
                                           rounded-lg
                                           bg-white/95
                                           px-2.5 py-1
                                           text-xs font-bold
                                           text-primary-navy
                                           shadow-sm
                                           backdrop-blur">

                                    <?php echo e($article->category->name); ?>


                                </span>

                            <?php endif; ?>

                        </div>


                        
                        <div
                            class="flex
                                   flex-grow
                                   flex-col
                                   p-5">


                            
                            <p
                                class="mb-3
                                       flex items-center
                                       gap-2
                                       text-xs
                                       text-gray-400">

                                <span>
                                    <?php echo e($article->published_at?->translatedFormat('d M Y') ?? 'Draft'); ?>

                                </span>

                                <span
                                    class="inline-block
                                           h-1 w-1
                                           rounded-full
                                           bg-gray-300">
                                </span>

                                <span>
                                    <?php echo e($article->author?->name ?? 'Admin'); ?>

                                </span>

                            </p>


                            
                            <h3
                                class="mb-2
                                       line-clamp-2
                                       text-base
                                       font-bold
                                       leading-snug
                                       text-gray-900
                                       transition-colors duration-200
                                       group-hover:text-secondary-blue">

                                <?php echo e($article->title); ?>


                            </h3>


                            
                            <p
                                class="flex-grow
                                       line-clamp-3
                                       text-sm
                                       leading-relaxed
                                       text-gray-400">

                                <?php echo e($article->excerpt); ?>


                            </p>


                            
                            <div
                                class="mt-4
                                       flex
                                       items-center
                                       gap-1.5
                                       border-t
                                       border-gray-50
                                       pt-4
                                       text-xs
                                       font-semibold
                                       text-secondary-blue
                                       transition-all duration-200
                                       group-hover:gap-3">

                                Baca Selengkapnya

                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-arrow-right'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>

                            </div>

                        </div>

                    </a>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

        </div>

    </section>

<?php endif; ?>




<section
    class="relative
           overflow-hidden
           bg-primary-navy
           py-16 md:py-20">

    
    <?php if (isset($component)) { $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cos-shapes','data' => ['variant' => 'cta']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cos-shapes'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'cta']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $attributes = $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $component = $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>

    <div
        class="reveal fade-up
               section-container
               relative z-10
               text-center">


        <span
            class="mb-4 block
                   text-xs font-semibold
                   uppercase tracking-widest
                   text-secondary-blue">

            Bergabung Sekarang

        </span>


        <h2 class="cos-heading text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight leading-[1.12] mb-4 text-white"
            style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif; text-white">
            <span class="text-[#93C5FD]">Join COS?</span>
        </h2>   


        <p
            class="mx-auto
                   mb-8
                   max-w-lg
                   text-sm md:text-base
                   leading-relaxed
                   text-gray-400">

            Daftarkan dirimu dan mulailah perjalanan bersama mahasiswa-mahasiswa
            penggiat teknologi di UKM-IT COS.

        </p>


        
        <div
            class="flex flex-wrap
                   items-center
                   justify-center
                   gap-4">

            <a
                href="<?php echo e(route('register')); ?>"
                class="btn-primary
                       !px-8 !py-3
                       !text-sm
                       bg-secondary-blue
                       shadow-lg
                       shadow-secondary-blue/30
                       hover:bg-blue-600">

                Daftar Sekarang

            </a>


            <a
                href="<?php echo e(route('public.kontak')); ?>"
                class="btn-secondary
                       !px-8 !py-3
                       !text-sm
                       !border-white/20
                       !bg-white/5
                       !text-white
                       hover:!bg-white/10">

                Hubungi Kami

            </a>

        </div>

    </div>

</section>




<?php if(isset($announcement) && $announcement): ?>

    <div
        id="announcement-modal"
        class="fixed inset-0
               z-[100]
               hidden
               items-center
               justify-center
               p-4">


        
        <div
            class="absolute inset-0
                   bg-gray-900/40
                   backdrop-blur-sm
                   transition-opacity
                   opacity-0"
            id="announcement-backdrop">
        </div>


        
        <div
            class="relative
                   w-full
                   max-w-lg
                   scale-95
                   opacity-0
                   transition-all duration-300
                   bg-white
                   rounded-2xl
                   shadow-2xl
                   overflow-hidden
                   border border-gray-100"
            id="announcement-card">


            
            <div
                class="bg-gradient-to-r
                       from-primary-navy
                       to-secondary-blue
                       px-6 py-4
                       flex
                       items-center
                       justify-between">

                <div
                    class="flex
                           items-center
                           gap-2
                           text-white">

                    <svg
                        class="w-5 h-5 text-white/90"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z">
                        </path>

                    </svg>


                    <h3
                        class="font-bold
                               text-lg
                               tracking-wide">

                        Pengumuman

                    </h3>

                </div>


                <button
                    id="close-announcement"
                    class="text-white/70
                           hover:text-white
                           transition-colors
                           bg-white/10
                           hover:bg-white/20
                           p-1.5
                           rounded-full"
                    aria-label="Tutup">

                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12">
                        </path>

                    </svg>

                </button>

            </div>


            
            <div
                class="p-6 md:p-8
                       text-center
                       sm:text-left">

                <h4
                    class="text-xl md:text-2xl
                           font-bold
                           text-gray-900
                           mb-3">

                    <?php echo e($announcement->title); ?>


                </h4>


                <div
                    class="text-sm
                           text-gray-500
                           mb-6
                           leading-relaxed
                           whitespace-pre-line
                           text-justify">

                    <?php echo e($announcement->content); ?>


                </div>


                <div class="flex justify-end">

                    <button
                        id="btn-mengerti"
                        class="w-full
                               sm:w-auto
                               btn-primary
                               !px-6 !py-2.5
                               !text-sm
                               bg-primary-navy
                               hover:bg-gray-800
                               shadow-md">

                        Saya Mengerti

                    </button>

                </div>

            </div>

        </div>

    </div>


    <?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                const announcementId =
                    'announcement_<?php echo e($announcement->id); ?>';


                // Periksa apakah user sudah pernah
                // menutup pengumuman ini
                if (!sessionStorage.getItem(announcementId)) {

                    const modal =
                        document.getElementById(
                            'announcement-modal'
                        );

                    const backdrop =
                        document.getElementById(
                            'announcement-backdrop'
                        );

                    const card =
                        document.getElementById(
                            'announcement-card'
                        );

                    const closeBtn =
                        document.getElementById(
                            'close-announcement'
                        );

                    const mengertiBtn =
                        document.getElementById(
                            'btn-mengerti'
                        );


                    const closeModal = () => {

                        backdrop.classList.remove(
                            'opacity-100'
                        );

                        backdrop.classList.add(
                            'opacity-0'
                        );


                        card.classList.remove(
                            'scale-100',
                            'opacity-100'
                        );

                        card.classList.add(
                            'scale-95',
                            'opacity-0'
                        );


                        setTimeout(() => {

                            modal.classList.remove(
                                'flex'
                            );

                            modal.classList.add(
                                'hidden'
                            );

                        }, 300);


                        // Simpan status
                        // pada session
                        sessionStorage.setItem(
                            announcementId,
                            'true'
                        );

                    };


                    // Tampilkan modal
                    // dengan sedikit delay
                    setTimeout(() => {

                        modal.classList.remove(
                            'hidden'
                        );

                        modal.classList.add(
                            'flex'
                        );


                        // Trigger reflow
                        void modal.offsetWidth;


                        backdrop.classList.remove(
                            'opacity-0'
                        );

                        backdrop.classList.add(
                            'opacity-100'
                        );


                        card.classList.remove(
                            'scale-95',
                            'opacity-0'
                        );

                        card.classList.add(
                            'scale-100',
                            'opacity-100'
                        );

                    }, 500);


                    closeBtn.addEventListener(
                        'click',
                        closeModal
                    );


                    mengertiBtn.addEventListener(
                        'click',
                        closeModal
                    );


                    // Tutup jika klik di luar modal
                    modal.addEventListener(
                        'click',
                        function(e) {

                            if (
                                e.target === modal ||
                                e.target === backdrop
                            ) {

                                closeModal();

                            }

                        }
                    );

                }

            }
        );
    </script>
    <?php $__env->stopPush(); ?>

<?php endif; ?>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    'use strict';

    const DISPLAY_MS   = 6000; // how long each slide is shown
    const FADE_MS      = 1800; // must match CSS transition duration (1.8s)
    const VALID_EXT    = /\.(jpg|jpeg|png|webp)$/i;

    const container    = document.getElementById('hero-slideshow');
    if (!container) return;

    const slides = Array.from(container.querySelectorAll('.hero-slide'));
    if (slides.length === 0) return;

    /* ── Reduced Motion: show only first slide, no animation ── */
    const mq = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (mq.matches) {
        slides[0].classList.add('active');
        return;
    }

    /* ── Single image: no slideshow needed ── */
    if (slides.length === 1) return;

    let currentIndex = 0;
    let timer        = null;
    let isTransitioning = false;

    /* Preload image helper */
    const preload = (index) => {
        const slide = slides[index];
        if (!slide) return;
        const src = slide.dataset.src;
        if (src) {
            if (!slide.style.backgroundImage.includes(src)) {
                slide.style.backgroundImage = `url('${src}')`;
            }
            const img = slide.querySelector('img');
            if (img && img.src !== src) {
                img.src = src;
            }
        }
    };

    /* All images are already set in inline style from Blade; just ensure next is loaded */
    preload(1);

    const goNext = () => {
        if (isTransitioning || mq.matches) return;
        isTransitioning = true;

        // Fade out current
        slides[currentIndex].classList.remove('active');

        // Advance index
        currentIndex = (currentIndex + 1) % slides.length;

        // Preload next-next
        preload((currentIndex + 1) % slides.length);

        // Fade in next
        slides[currentIndex].classList.add('active');

        setTimeout(() => { isTransitioning = false; }, FADE_MS);
    };

    /* Start interval after first DISPLAY_MS */
    timer = setInterval(goNext, DISPLAY_MS);

    /* Pause on visibility change to avoid drift */
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            clearInterval(timer);
        } else {
            timer = setInterval(goNext, DISPLAY_MS);
        }
    });
})();
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/public/home.blade.php ENDPATH**/ ?>