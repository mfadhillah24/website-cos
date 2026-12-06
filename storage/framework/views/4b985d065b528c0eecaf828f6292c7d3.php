<?php $__env->startSection('title', $article->title); ?>
<?php $__env->startSection('description', Str::limit(strip_tags($article->excerpt ?? $article->content), 150)); ?>
<?php $__env->startSection('og_image', $article->thumbnail ? asset('images/' . $article->thumbnail) : asset('images/og-default.png')); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
<style>
    /* Styling for inline images inserted via TinyMCE */
    .prose img {
        border-radius: 0.5rem;
        margin: 2rem auto;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
</style>
<?php $__env->stopPush(); ?>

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
                    <a href="<?php echo e(route('public.berita')); ?>" class="hover:text-primary-navy transition-colors">Berita</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                        <span class="text-gray-900 ml-1 md:ml-2 line-clamp-1 max-w-[200px] sm:max-w-[300px]"><?php echo e($article->title); ?></span>
                    </div>
                </li>
            </ol>
        </nav>
        
        <div class="max-w-4xl">
            <?php if($article->category): ?>
                <span class="inline-block px-3 py-1 bg-secondary-blue/10 text-secondary-blue text-xs font-semibold rounded-md mb-4"><?php echo e($article->category->name); ?></span>
            <?php endif; ?>
            <h1 class="cos-heading text-3xl md:text-5xl font-bold text-[#102A56] mb-6 leading-tight"
                style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;"><?php echo e($article->title); ?></h1>
            
            <div class="flex flex-wrap items-center gap-6 text-sm text-gray-500 font-medium">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-primary-navy shrink-0 border border-gray-200">
                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-user'); ?>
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
                    <span><?php echo e($article->author?->name ?? 'Admin'); ?></span>
                </div>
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
                    <span><?php echo e($article->published_at?->translatedFormat('d F Y') ?? '—'); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-spacing relative overflow-hidden">
    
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
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            
            <div class="lg:col-span-8">
                <div class="ui-card overflow-hidden mb-8">
                    <?php if($article->thumbnail): ?>
                        <img src="<?php echo e(asset('images/' . $article->thumbnail)); ?>" alt="<?php echo e($article->title); ?>" class="w-full h-auto max-h-[500px] object-cover border-b border-gray-200">
                    <?php endif; ?>
                    <div class="p-6 md:p-10">
                        <div class="prose prose-gray prose-lg max-w-none prose-headings:text-gray-900 prose-a:text-secondary-blue">
                            <?php echo $article->content; ?>

                        </div>
                    </div>
                </div>

                
                <?php if(isset($article->images) && $article->images->count() > 0): ?>
                    <div class="ui-card p-6 md:p-10">
                        <h3 class="font-bold text-gray-900 text-2xl mb-6">Galeri Dokumentasi</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <?php $__currentLoopData = $article->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(asset('images/' . $img->image_path)); ?>" class="glightbox block relative rounded-lg overflow-hidden group aspect-[4/3] bg-gray-100" data-gallery="article-gallery" data-description="<?php echo e($img->caption ?? $article->title); ?>">
                                    <img src="<?php echo e(asset('images/' . $img->image_path)); ?>" alt="<?php echo e($img->caption ?? $article->title); ?>" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    <?php if($img->caption): ?>
                                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <p class="text-white text-sm line-clamp-2"><?php echo e($img->caption); ?></p>
                                        </div>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="lg:col-span-4 space-y-6">
                <h3 class="font-bold text-gray-900 text-xl mb-4 border-b border-gray-200 pb-2">Artikel Terkait</h3>
                
                <?php if($related->count() > 0): ?>
                    <div class="space-y-4">
                        <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('public.berita.show', $rel->slug)); ?>" class="ui-card p-4 flex gap-4 ui-card-hover group">
                            <div class="w-24 h-24 bg-gray-100 rounded-lg shrink-0 overflow-hidden">
                                <?php if($rel->thumbnail): ?>
                                    <img src="<?php echo e(asset('images/' . $rel->thumbnail)); ?>" alt="<?php echo e($rel->title); ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/></svg>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex flex-col justify-center">
                                <h4 class="font-bold text-gray-900 text-sm line-clamp-2 mb-1 group-hover:text-secondary-blue transition-colors"><?php echo e($rel->title); ?></h4>
                                <p class="text-xs text-gray-500"><?php echo e($rel->published_at?->translatedFormat('d M Y')); ?></p>
                            </div>
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="ui-card p-6 text-center text-gray-500 text-sm">
                        Belum ada artikel terkait.
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const lightbox = GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
            autoplayVideos: true,
            openEffect: 'fade',
            closeEffect: 'fade',
            zoomable: true
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/public/articles/show.blade.php ENDPATH**/ ?>