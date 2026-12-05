<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'project',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'project',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $accent = $project->accent_config;
    $status = $project->status_config;
    $stacks = is_array($project->stack) ? $project->stack : [];
    $features = is_array($project->features) ? $project->features : [];
    $visibleStacks = array_slice($stacks, 0, 3);
    $extraStackCount = count($stacks) - 3;
    $visibleFeatures = array_slice($features, 0, 3);
?>

<div class="project-flip-card-wrap w-full select-none"
     data-project-id="<?php echo e($project->id); ?>"
     style="perspective: 1200px; height: 480px; min-height: 480px;">

    <div class="project-flip-inner relative w-full transition-transform duration-500"
         style="height: 480px; min-height: 480px; transform-style: preserve-3d; -webkit-transform-style: preserve-3d;">

        
        <div class="project-card-face project-card-front absolute inset-0 w-full h-full bg-white rounded-2xl border border-gray-200/80 shadow-sm hover:shadow-xl hover:border-gray-300 transition-all duration-300 flex flex-col justify-between p-6 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-blue"
             role="button"
             tabindex="0"
             aria-pressed="false"
             aria-label="Proyek: <?php echo e($project->title); ?>. Ketuk untuk melihat gambaran."
             style="backface-visibility: hidden; -webkit-backface-visibility: hidden; transform: rotateY(0deg); -webkit-transform: rotateY(0deg); z-index: 2;">

            
            <div>
                <div class="flex items-center justify-between gap-2 mb-5">
                    <div class="flex items-center gap-2">
                        <img src="<?php echo e(asset('images/logo.png')); ?>"
                             alt="Logo COS"
                             class="h-6 w-auto object-contain"
                             onerror="this.style.display='none'">
                        <span class="text-xs font-bold tracking-wider text-primary-navy uppercase">
                            COS Project
                        </span>
                    </div>

                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border <?php echo e($status['badge'] ?? 'bg-gray-100 text-gray-700 border-gray-200'); ?>">
                        <span class="w-1.5 h-1.5 rounded-full <?php echo e($status['dot'] ?? 'bg-gray-400'); ?>"></span>
                        <?php echo e($project->status); ?>

                    </span>
                </div>

                
                <div class="w-14 h-14 rounded-xl flex items-center justify-center mb-4 transition-transform duration-300 group-hover:scale-105"
                     style="background-color: <?php echo e($accent['bg']); ?>; color: <?php echo e($accent['primary']); ?>; border: 1px solid <?php echo e($accent['border']); ?>;">
                    <?php if($project->icon === 'cash-register'): ?>
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                    <?php elseif($project->icon === 'wallet'): ?>
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                    <?php elseif($project->icon === 'gamepad'): ?>
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><line x1="15" y1="13" x2="15.01" y2="13"/><line x1="18" y1="11" x2="18.01" y2="11"/><rect x="2" y="6" width="20" height="12" rx="2"/></svg>
                    <?php elseif($project->icon === 'code'): ?>
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                    <?php elseif($project->icon === 'world'): ?>
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    <?php elseif($project->icon === 'shield'): ?>
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    <?php else: ?>
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                    <?php endif; ?>
                </div>

                
                <h3 class="text-xl font-extrabold text-primary-navy tracking-tight leading-snug mb-2 line-clamp-2">
                    <?php echo e($project->title); ?>

                </h3>
                <p class="text-sm text-gray-600 leading-relaxed line-clamp-3 mb-4">
                    <?php echo e($project->summary); ?>

                </p>
            </div>

            
            <div>
                
                <?php if(!empty($visibleStacks)): ?>
                    <div class="flex flex-wrap items-center gap-1.5 mb-4">
                        <?php $__currentLoopData = $visibleStacks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stackItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-mono font-medium bg-gray-100 text-gray-700 border border-gray-200">
                                <?php echo e($stackItem); ?>

                            </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if($extraStackCount > 0): ?>
                            <span class="inline-block px-2 py-1 rounded-md text-[11px] font-mono font-semibold bg-gray-200/70 text-gray-600">
                                +<?php echo e($extraStackCount); ?>

                            </span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                
                <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs font-medium text-gray-500">
                    <span class="inline-flex items-center gap-1.5 text-primary-blue font-semibold group-hover:translate-x-0.5 transition-transform">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6"/><path d="M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                        Ketuk untuk lihat gambaran
                    </span>
                    <span class="text-gray-400 text-[11px]">3D Preview</span>
                </div>
            </div>
        </div>

        
        <div class="project-card-face project-card-back absolute inset-0 w-full h-full bg-white rounded-2xl border border-gray-200/90 shadow-xl flex flex-col justify-between overflow-hidden p-6"
             style="backface-visibility: hidden; -webkit-backface-visibility: hidden; transform: rotateY(180deg); -webkit-transform: rotateY(180deg); z-index: 1;"
             aria-hidden="true">

            
            <div>
                <div class="relative w-full h-28 rounded-xl overflow-hidden mb-4 border border-gray-200"
                     style="background: <?php echo e($accent['bg']); ?>;">
                    <?php if($project->cover_url): ?>
                        <img src="<?php echo e($project->cover_url); ?>"
                             alt="<?php echo e($project->title); ?>"
                             loading="lazy"
                             class="w-full h-full object-cover">
                    <?php else: ?>
                        
                        <div class="w-full h-full p-3 flex flex-col justify-between select-none">
                            <?php if($project->icon === 'cash-register'): ?>
                                
                                <div class="flex items-center justify-between text-[11px] font-mono font-bold" style="color: <?php echo e($accent['text']); ?>;">
                                    <span>POS SYSTEM v1.0</span>
                                    <span>TOTAL: Rp 150.000</span>
                                </div>
                                <div class="grid grid-cols-3 gap-1.5 my-1">
                                    <div class="h-6 bg-white/80 rounded border border-white/60 flex items-center justify-center text-[10px] font-mono text-gray-600">Item A</div>
                                    <div class="h-6 bg-white/80 rounded border border-white/60 flex items-center justify-center text-[10px] font-mono text-gray-600">Item B</div>
                                    <div class="h-6 bg-white/80 rounded border border-white/60 flex items-center justify-center text-[10px] font-mono text-gray-600">Item C</div>
                                </div>
                                <div class="flex justify-between items-center text-[10px] text-gray-500 font-mono">
                                    <span class="inline-block w-16 h-2 bg-white/70 rounded"></span>
                                    <span class="inline-block px-1.5 py-0.5 rounded bg-white text-emerald-700 font-bold">LUNAS</span>
                                </div>
                            <?php elseif($project->icon === 'wallet'): ?>
                                
                                <div class="flex items-center justify-between text-[11px] font-mono font-bold" style="color: <?php echo e($accent['text']); ?>;">
                                    <span>KAS PANITIA</span>
                                    <span class="text-emerald-700">+Rp 4.250.000</span>
                                </div>
                                <div class="flex items-end gap-2 h-10 px-2 pt-1 bg-white/40 rounded">
                                    <div class="w-1/4 bg-emerald-500/80 rounded-t" style="height: 40%;"></div>
                                    <div class="w-1/4 bg-emerald-500/80 rounded-t" style="height: 75%;"></div>
                                    <div class="w-1/4 bg-emerald-500/80 rounded-t" style="height: 55%;"></div>
                                    <div class="w-1/4 bg-teal-600 rounded-t" style="height: 95%;"></div>
                                </div>
                                <div class="text-[10px] font-mono text-gray-500 flex justify-between">
                                    <span>Anggaran: 100%</span>
                                    <span>Realisasi: 78%</span>
                                </div>
                            <?php elseif($project->icon === 'gamepad'): ?>
                                
                                <div class="flex items-center justify-between text-[11px] font-mono font-bold" style="color: <?php echo e($accent['text']); ?>;">
                                    <span>PC RIG SIMULATOR</span>
                                    <span class="text-purple-700">650W COMPATIBLE</span>
                                </div>
                                <div class="grid grid-cols-4 gap-1.5 my-1">
                                    <div class="h-7 bg-white/80 rounded border border-purple-200 flex flex-col items-center justify-center text-[9px] font-mono text-purple-900">CPU</div>
                                    <div class="h-7 bg-white/80 rounded border border-purple-200 flex flex-col items-center justify-center text-[9px] font-mono text-purple-900">GPU</div>
                                    <div class="h-7 bg-white/80 rounded border border-purple-200 flex flex-col items-center justify-center text-[9px] font-mono text-purple-900">RAM</div>
                                    <div class="h-7 bg-white/80 rounded border border-purple-200 flex flex-col items-center justify-center text-[9px] font-mono text-purple-900">NVMe</div>
                                </div>
                                <div class="flex justify-between text-[9px] font-mono text-gray-500">
                                    <span>Socket: AM5</span>
                                    <span>Score: 98/100</span>
                                </div>
                            <?php else: ?>
                                
                                <div class="flex items-center justify-between text-[11px] font-mono font-bold" style="color: <?php echo e($accent['text']); ?>;">
                                    <span>PROYEK OPEN SOURCE</span>
                                    <span>v1.0.0</span>
                                </div>
                                <div class="flex gap-2 my-1">
                                    <div class="w-1/3 h-8 bg-white/80 rounded border border-white/60"></div>
                                    <div class="w-2/3 h-8 bg-white/80 rounded border border-white/60"></div>
                                </div>
                                <div class="h-2 w-3/4 bg-white/60 rounded"></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                
                <div class="mb-2">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-primary-navy">
                            Gambaran Proyek
                        </span>
                        <span class="text-[11px] px-2 py-0.5 rounded font-mono font-bold"
                              style="background: <?php echo e($accent['bg']); ?>; color: <?php echo e($accent['text']); ?>;">
                            <?php echo e($project->accent); ?>

                        </span>
                    </div>

                    <ul class="space-y-2 mb-3">
                        <?php $__currentLoopData = $visibleFeatures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-start gap-2 text-xs text-gray-700 leading-snug">
                                <span class="inline-flex items-center justify-center w-4 h-4 rounded-full mt-0.5 shrink-0"
                                      style="background: <?php echo e($accent['bg']); ?>; color: <?php echo e($accent['primary']); ?>;">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </span>
                                <span class="font-medium"><?php echo e($feat); ?></span>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>

            
            <div class="pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                <button type="button"
                        class="btn-flip-back inline-flex items-center gap-1 px-3 py-2 rounded-lg text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-300"
                        aria-label="Kembali ke kartu depan">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    Kembali
                </button>

                <div class="flex items-center gap-1.5">
                    <?php if($project->repo_url): ?>
                        <a href="<?php echo e($project->repo_url); ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1 px-2.5 py-2 rounded-lg text-xs font-semibold text-gray-700 border border-gray-300 hover:bg-gray-50 transition-colors"
                           title="Lihat kode sumber di GitHub"
                           onclick="event.stopPropagation();">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
                            GitHub
                        </a>
                    <?php else: ?>
                        <button type="button"
                                disabled
                                class="inline-flex items-center gap-1 px-2.5 py-2 rounded-lg text-xs font-semibold text-gray-400 bg-gray-100 border border-gray-200 cursor-not-allowed opacity-60"
                                title="Repositori belum publik">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
                            GitHub
                        </button>
                    <?php endif; ?>

                    <a href="<?php echo e(route('public.proyek.show', $project->slug)); ?>"
                       class="inline-flex items-center gap-1 px-3 py-2 rounded-lg text-xs font-semibold text-white bg-primary-navy hover:bg-navy-800 transition-colors shadow-sm"
                       onclick="event.stopPropagation();">
                        Detail
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<?php if (! $__env->hasRenderedOnce('81ebcf8b-23c4-4cae-8f9c-c6a4dd3396b2')): $__env->markAsRenderedOnce('81ebcf8b-23c4-4cae-8f9c-c6a4dd3396b2'); ?>
<style>
.project-flip-card-wrap {
    perspective: 1200px;
    height: 480px;
    min-height: 480px;
}
.project-flip-inner {
    position: relative;
    width: 100%;
    height: 100%;
    min-height: 480px;
    transform-style: preserve-3d;
    -webkit-transform-style: preserve-3d;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}
.project-flip-card-wrap.is-flipped .project-flip-inner {
    transform: rotateY(180deg);
    -webkit-transform: rotateY(180deg);
}
.project-card-face {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    border-radius: 1rem;
}
.project-card-front {
    transform: rotateY(0deg);
    -webkit-transform: rotateY(0deg);
    z-index: 2;
    transition: opacity 0.25s ease, visibility 0.25s ease;
}
.project-card-back {
    transform: rotateY(180deg);
    -webkit-transform: rotateY(180deg);
    z-index: 1;
    transition: opacity 0.25s ease, visibility 0.25s ease;
}

/* Hard protection against flattening / layering issues */
.project-flip-card-wrap:not(.is-flipped) .project-card-back {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
}
.project-flip-card-wrap:not(.is-flipped) .project-card-front {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
}
.project-flip-card-wrap.is-flipped .project-card-back {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    z-index: 3;
}
.project-flip-card-wrap.is-flipped .project-card-front {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    z-index: 1;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function initFlipCards() {
        document.querySelectorAll('.project-flip-card-wrap').forEach(function (wrap) {
            if (wrap.dataset.flipInitialized === 'true') return;
            wrap.dataset.flipInitialized = 'true';

            var front = wrap.querySelector('.project-card-front');
            var backBtn = wrap.querySelector('.btn-flip-back');

            if (front) {
                front.addEventListener('click', function (e) {
                    if (e.target.closest('a') || e.target.closest('button')) return;
                    wrap.classList.add('is-flipped');
                    front.setAttribute('aria-pressed', 'true');
                });

                front.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        if (e.target.closest('a') || e.target.closest('button')) return;
                        e.preventDefault();
                        wrap.classList.add('is-flipped');
                        front.setAttribute('aria-pressed', 'true');
                    }
                });
            }

            if (backBtn) {
                backBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    wrap.classList.remove('is-flipped');
                    if (front) front.setAttribute('aria-pressed', 'false');
                });
            }
        });
    }

    initFlipCards();
    window.addEventListener('pageshow', initFlipCards);
});
</script>
<?php endif; ?>
<?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/components/project-flip-card.blade.php ENDPATH**/ ?>