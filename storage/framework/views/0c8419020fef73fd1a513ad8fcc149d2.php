<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'eyebrow' => null,
    'titleNavy' => null,
    'titleBlue' => null,
    'title' => null,
    'description' => null,
    'align' => 'left',
    'shapeVariant' => 'detail',
    'class' => '',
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
    'eyebrow' => null,
    'titleNavy' => null,
    'titleBlue' => null,
    'title' => null,
    'description' => null,
    'align' => 'left',
    'shapeVariant' => 'detail',
    'class' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $alignClass = $align === 'center' ? 'text-center mx-auto' : 'text-left';
    $descAlign = $align === 'center' ? 'mx-auto' : '';
?>

<section class="relative overflow-hidden bg-white border-b border-[#E3EAF5] py-12 md:py-20 <?php echo e($class); ?>">
    
    <?php if (isset($component)) { $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cos-shapes','data' => ['variant' => $shapeVariant]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cos-shapes'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($shapeVariant)]); ?>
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
        <div class="max-w-3xl <?php echo e($alignClass); ?>">
            <?php if($eyebrow): ?>
                <div class="flex items-center gap-2.5 mb-3 <?php echo e($align === 'center' ? 'justify-center' : ''); ?>">
                    <span class="inline-block w-6 h-[2.5px] bg-[#2563EB] rounded-full" aria-hidden="true"></span>
                    <span class="text-xs font-bold tracking-wider uppercase text-[#2563EB] font-sans">
                        <?php echo e($eyebrow); ?>

                    </span>
                </div>
            <?php endif; ?>

            <h1 class="cos-heading text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight leading-[1.12] mb-4 text-[#102A56]"
                style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;">
                <?php if($titleNavy && $titleBlue): ?>
                    <span class="text-[#102A56] block"><?php echo e($titleNavy); ?></span>
                    <span class="text-[#2563EB] block"><?php echo e($titleBlue); ?></span>
                <?php elseif($titleNavy): ?>
                    <span class="text-[#102A56]"><?php echo e($titleNavy); ?></span>
                <?php elseif($title): ?>
                    <?php echo $title; ?>

                <?php else: ?>
                    <?php echo e($slot); ?>

                <?php endif; ?>
            </h1>

            <?php if($description): ?>
                <p class="text-base sm:text-lg text-[#53647D] font-normal leading-relaxed <?php echo e($descAlign); ?> font-sans">
                    <?php echo e($description); ?>

                </p>
            <?php endif; ?>

            <?php echo e($actions ?? ''); ?>

        </div>
    </div>
</section>
<?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/components/cos-page-header.blade.php ENDPATH**/ ?>