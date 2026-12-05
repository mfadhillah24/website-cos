<?php $__env->startSection('title', 'Daftar RAB'); ?>
<?php $__env->startSection('page_title', 'RAB'); ?>
<?php $__env->startSection('breadcrumb', 'Rencana Anggaran Biaya'); ?>

<?php $__env->startSection('content'); ?>

<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:16px;">
    <div>
        <h1 style="font-size:22px;font-weight:700;color:var(--text-primary);">Rencana Anggaran Biaya</h1>
        <p style="color:var(--text-secondary);font-size:13px;margin-top:4px;">Kelola anggaran kegiatan UKM-IT Cyber Open Source</p>
    </div>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_rab')): ?>
    <a href="<?php echo e(route('admin.rabs.create')); ?>" class="btn btn-primary">
        <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Buat RAB
    </a>
    <?php endif; ?>
</div>

<?php if(session('success')): ?>
<div class="alert alert-success"><?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-check-circle'); ?>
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
<?php endif; ?><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
<div class="alert alert-error"><?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-circle'); ?>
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
<?php endif; ?><?php echo e(session('error')); ?></div>
<?php endif; ?>


<form method="GET" style="display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap;">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama kegiatan / PJ..." class="form-control" style="max-width:280px;">
    <select name="status" class="form-control" style="max-width:160px;">
        <option value="">Semua Status</option>
        <option value="draft" <?php echo e(request('status') === 'draft' ? 'selected' : ''); ?>>Draft</option>
        <option value="final" <?php echo e(request('status') === 'final' ? 'selected' : ''); ?>>Final</option>
    </select>
    <button type="submit" class="btn btn-secondary">Filter</button>
    <?php if(request()->hasAny(['search','status'])): ?>
    <a href="<?php echo e(route('admin.rabs.index')); ?>" class="btn btn-secondary">Reset</a>
    <?php endif; ?>
</form>

<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar RAB</span>
        <span style="font-size:13px;color:var(--text-secondary);"><?php echo e($rabs->total()); ?> RAB</span>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="desktop-table-view table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Kegiatan</th>
                    <th>Periode</th>
                    <th>Penanggung Jawab</th>
                    <th style="text-align:right;">Total Anggaran</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $rabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $rab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td style="color:var(--text-secondary);"><?php echo e($rabs->firstItem() + $index); ?></td>
                    <td><span style="font-family:monospace;font-size:12px;color:var(--gray-500);"><?php echo e($rab->code); ?></span></td>
                    <td style="font-weight:500;"><?php echo e($rab->activity_name); ?></td>
                    <td style="color:var(--text-secondary);"><?php echo e($rab->period->name ?? '-'); ?></td>
                    <td>
                        <div style="font-weight:500;"><?php echo e($rab->pic_name); ?></div>
                        <div style="font-size:12px;color:var(--text-secondary);"><?php echo e($rab->pic_position); ?></div>
                    </td>
                    <td style="text-align:right;font-weight:600;white-space:nowrap;">Rp <?php echo e(number_format($rab->total, 0, ',', '.')); ?></td>
                    <td>
                        <?php if($rab->status === 'final'): ?>
                            <span class="badge badge-green">Final</span>
                        <?php else: ?>
                            <span class="badge badge-yellow">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:right;">
                        <div style="display:flex;gap:6px;justify-content:flex-end;">
                            <a href="<?php echo e(route('admin.rabs.show', $rab)); ?>" class="btn btn-sm btn-secondary">Lihat</a>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_rab')): ?>
                            <a href="<?php echo e(route('admin.rabs.edit', $rab)); ?>" class="btn btn-sm btn-secondary">Edit</a>
                            <form method="POST" action="<?php echo e(route('admin.rabs.destroy', $rab)); ?>" onsubmit="return confirm('Hapus RAB ini?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" style="text-align:center;padding:48px;color:var(--text-secondary);">
                        Belum ada RAB.
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_rab')): ?>
                        <a href="<?php echo e(route('admin.rabs.create')); ?>" style="color:#2563EB;">Buat RAB pertama</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>

        
        <div class="mobile-card-list">
            <?php $__empty_1 = true; $__currentLoopData = $rabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="mobile-data-card">
                    <div class="mobile-card-header">
                        <div>
                            <div class="mobile-card-title"><?php echo e($rab->activity_name); ?></div>
                            <div style="font-size:11px;font-family:monospace;color:var(--text-secondary);margin-top:2px;"><?php echo e($rab->code); ?></div>
                        </div>
                        <div>
                            <?php if($rab->status === 'final'): ?>
                                <span class="badge badge-green">Final</span>
                            <?php else: ?>
                                <span class="badge badge-yellow">Draft</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="mobile-card-body">
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Periode</span>
                            <span class="mobile-card-value"><?php echo e($rab->period->name ?? '-'); ?></span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Penanggung Jawab</span>
                            <span class="mobile-card-value">
                                <span style="font-weight:600;"><?php echo e($rab->pic_name); ?></span>
                                <?php if($rab->pic_position): ?>
                                    <span style="font-size:11px;color:var(--text-secondary);">(<?php echo e($rab->pic_position); ?>)</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Total Anggaran</span>
                            <span class="mobile-card-value" style="font-weight:700;color:var(--primary-color);">Rp <?php echo e(number_format($rab->total, 0, ',', '.')); ?></span>
                        </div>
                    </div>
                    <div class="mobile-card-actions">
                        <a href="<?php echo e(route('admin.rabs.show', $rab)); ?>" class="btn btn-sm btn-secondary" style="flex:1;justify-content:center;">Lihat</a>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_rab')): ?>
                        <a href="<?php echo e(route('admin.rabs.edit', $rab)); ?>" class="btn btn-sm btn-secondary" style="flex:1;justify-content:center;">Edit</a>
                        <form method="POST" action="<?php echo e(route('admin.rabs.destroy', $rab)); ?>" onsubmit="return confirm('Hapus RAB ini?')" style="display:inline-flex;">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="mobile-card-empty">
                    Belum ada RAB.
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_rab')): ?>
                    <div style="margin-top:8px;">
                        <a href="<?php echo e(route('admin.rabs.create')); ?>" style="color:#2563EB;">Buat RAB pertama</a>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php if($rabs->hasPages()): ?>
    <div class="card-footer"><?php echo e($rabs->links()); ?></div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/rabs/index.blade.php ENDPATH**/ ?>