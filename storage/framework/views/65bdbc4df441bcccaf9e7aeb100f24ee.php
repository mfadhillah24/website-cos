

<?php $__env->startSection('title', $activity->title); ?>
<?php $__env->startSection('description', Str::limit($activity->description, 150)); ?>

<?php $__env->startSection('content'); ?>


<section class="bg-white border-b border-gray-200 py-12 relative overflow-hidden">
    
    <?php if (isset($component)) { $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cos-shapes','data' => ['variant' => 'detail']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cos-shapes'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'detail']); ?>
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
        <nav class="flex text-gray-500 text-sm font-medium mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="<?php echo e(route('public.kegiatan')); ?>" class="hover:text-primary-navy transition-colors">Kegiatan</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                        <span class="text-gray-900 ml-1 line-clamp-1 max-w-[250px]"><?php echo e($activity->title); ?></span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="max-w-4xl">
            <?php if($activity->division): ?>
                <span class="inline-block px-3 py-1 bg-secondary-blue/10 text-secondary-blue text-xs font-semibold rounded-md mb-4"><?php echo e($activity->division->name); ?></span>
            <?php endif; ?>
            <h1 class="cos-heading text-3xl md:text-4xl lg:text-[42px] font-bold text-[#102A56] mb-6 leading-tight"
                style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;"><?php echo e($activity->title); ?></h1>

            <div class="flex flex-wrap items-center gap-6 text-sm text-gray-500 font-medium">
                <?php if($activity->start_date): ?>
                <div class="flex items-center gap-2">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-calendar-days'); ?>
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
                    <span>
                        <?php echo e($activity->start_date->translatedFormat('d F Y')); ?>

                        <?php if($activity->end_date && $activity->end_date->ne($activity->start_date)): ?>
                            &mdash; <?php echo e($activity->end_date->translatedFormat('d F Y')); ?>

                        <?php endif; ?>
                    </span>
                </div>
                <?php endif; ?>
                <?php if($activity->location): ?>
                <div class="flex items-center gap-2">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <span><?php echo e($activity->location); ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="section-spacing relative overflow-hidden">
    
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

    <div class="section-container relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

            
            <div class="lg:col-span-8 space-y-8">

                
                <?php if($activity->thumbnail && $activity->photos->count() === 0): ?>
                <div class="ui-card overflow-hidden">
                    <img src="<?php echo e(asset('images/' . $activity->thumbnail)); ?>" alt="<?php echo e($activity->title); ?>"
                         class="w-full h-auto max-h-[480px] object-cover">
                </div>
                <?php endif; ?>

                
                <?php if($activity->description || $activity->content): ?>
                <div class="ui-card p-6 md:p-8">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-file-text'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5 text-secondary-blue']); ?>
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
                        Tentang Kegiatan
                    </h2>
                    <?php if($activity->content): ?>
                        <div class="prose prose-gray max-w-none text-gray-600 leading-relaxed">
                            <?php echo $activity->content; ?>

                        </div>
                    <?php elseif($activity->description): ?>
                        <p class="text-gray-600 leading-relaxed"><?php echo e($activity->description); ?></p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                
                <?php if($activity->photos->count() > 0): ?>
                <div class="ui-card p-6 md:p-8">
                    <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-image'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5 text-secondary-blue']); ?>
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
                        Dokumentasi Foto
                        <span class="text-xs font-normal text-gray-400 ml-1">(<?php echo e($activity->photos->count()); ?> foto)</span>
                    </h2>

                    
                    <div class="mb-4 rounded-xl overflow-hidden bg-gray-100">
                        <img id="gallery-main"
                             src="<?php echo e(asset('images/' . $activity->photos->first()->path)); ?>"
                             alt="Foto kegiatan"
                             class="w-full object-cover max-h-[420px] transition-opacity duration-300 cursor-zoom-in"
                             onclick="openLightbox(this.src)">
                    </div>

                    
                    <?php if($activity->photos->count() > 1): ?>
                    <div class="grid grid-cols-4 sm:grid-cols-5 md:grid-cols-6 gap-2">
                        <?php $__currentLoopData = $activity->photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button"
                                onclick="switchPhoto('<?php echo e(asset('images/' . $photo->path)); ?>', this)"
                                class="photo-thumb aspect-square rounded-lg overflow-hidden border-2 transition-all duration-200 <?php echo e($i === 0 ? 'border-secondary-blue ring-2 ring-secondary-blue/30' : 'border-transparent hover:border-gray-300'); ?>">
                            <img src="<?php echo e(asset('images/' . $photo->path)); ?>"
                                 alt="Foto <?php echo e($i + 1); ?>"
                                 class="w-full h-full object-cover">
                        </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>

            
            <div class="lg:col-span-4 space-y-6">

                <div class="ui-card p-6">
                    <h3 class="font-bold text-gray-900 text-base mb-4 border-b border-gray-100 pb-3">Informasi Kegiatan</h3>
                    <dl class="space-y-3 text-sm">
                        <?php if($activity->division): ?>
                        <div class="flex gap-3">
                            <dt class="text-gray-400 w-24 flex-shrink-0">Bidang</dt>
                            <dd class="text-gray-700 font-medium"><?php echo e($activity->division->name); ?></dd>
                        </div>
                        <?php endif; ?>
                        <?php if($activity->start_date): ?>
                        <div class="flex gap-3">
                            <dt class="text-gray-400 w-24 flex-shrink-0">Tanggal</dt>
                            <dd class="text-gray-700 font-medium"><?php echo e($activity->start_date->translatedFormat('d M Y')); ?></dd>
                        </div>
                        <?php endif; ?>
                        <?php if($activity->end_date && $activity->end_date->ne($activity->start_date)): ?>
                        <div class="flex gap-3">
                            <dt class="text-gray-400 w-24 flex-shrink-0">Selesai</dt>
                            <dd class="text-gray-700 font-medium"><?php echo e($activity->end_date->translatedFormat('d M Y')); ?></dd>
                        </div>
                        <?php endif; ?>
                        <?php if($activity->location): ?>
                        <div class="flex gap-3">
                            <dt class="text-gray-400 w-24 flex-shrink-0">Lokasi</dt>
                            <dd class="text-gray-700 font-medium"><?php echo e($activity->location); ?></dd>
                        </div>
                        <?php endif; ?>
                        <?php if($activity->status): ?>
                        <div class="flex gap-3">
                            <dt class="text-gray-400 w-24 flex-shrink-0">Status</dt>
                            <dd>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                    <?php echo e($activity->status === 'completed' ? 'bg-green-100 text-green-700' : ($activity->status === 'ongoing' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600')); ?>">
                                    <?php echo e(ucfirst($activity->status)); ?>

                                </span>
                            </dd>
                        </div>
                        <?php endif; ?>
                        <?php if($activity->photos->count() > 0): ?>
                        <div class="flex gap-3">
                            <dt class="text-gray-400 w-24 flex-shrink-0">Dokumentasi</dt>
                            <dd class="text-gray-700 font-medium"><?php echo e($activity->photos->count()); ?> foto</dd>
                        </div>
                        <?php endif; ?>
                    </dl>
                </div>

                <?php if($related->count() > 0): ?>
                <div>
                    <h3 class="font-bold text-gray-900 text-xl mb-4 border-b border-gray-200 pb-2">Kegiatan Terkait</h3>
                    <div class="space-y-4">
                        <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('public.kegiatan.show', $rel->slug)); ?>" class="ui-card p-4 flex gap-4 hover:shadow-md transition-shadow group">
                            <div class="w-20 h-20 bg-gray-100 rounded-lg shrink-0 overflow-hidden">
                                <?php if($rel->thumbnail): ?>
                                    <img src="<?php echo e(asset('images/' . $rel->thumbnail)); ?>" alt="<?php echo e($rel->title); ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/></svg>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex flex-col justify-center min-w-0">
                                <h4 class="font-bold text-gray-900 text-sm line-clamp-2 mb-1 group-hover:text-secondary-blue transition-colors"><?php echo e($rel->title); ?></h4>
                                <?php if($rel->start_date): ?>
                                    <p class="text-xs text-gray-500"><?php echo e($rel->start_date->translatedFormat('d M Y')); ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>

                <a href="<?php echo e(route('public.kegiatan')); ?>" class="btn-secondary w-full flex items-center justify-center gap-2 !py-3">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
                    Kembali ke Daftar Kegiatan
                </a>
            </div>

        </div>
    </div>
</section>


<div id="lightbox-overlay" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center p-4" onclick="closeLightbox()">
    <button class="absolute top-4 right-4 text-white/70 hover:text-white transition-colors" onclick="closeLightbox()">
        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-x'); ?>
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
    </button>
    <img id="lightbox-img" src="" alt="Foto" class="max-h-[90vh] max-w-full object-contain rounded-lg shadow-2xl">
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function switchPhoto(src, btn) {
    const main = document.getElementById('gallery-main');
    main.style.opacity = '0';
    setTimeout(() => {
        main.src = src;
        main.style.opacity = '1';
    }, 150);
    document.querySelectorAll('.photo-thumb').forEach(el => {
        el.classList.remove('border-secondary-blue', 'ring-2', 'ring-secondary-blue/30');
        el.classList.add('border-transparent');
    });
    btn.classList.remove('border-transparent');
    btn.classList.add('border-secondary-blue', 'ring-2', 'ring-secondary-blue/30');
}

function openLightbox(src) {
    document.getElementById('lightbox-img').src = src;
    const overlay = document.getElementById('lightbox-overlay');
    overlay.classList.remove('hidden');
    overlay.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const overlay = document.getElementById('lightbox-overlay');
    overlay.classList.add('hidden');
    overlay.classList.remove('flex');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/public/activities/show.blade.php ENDPATH**/ ?>