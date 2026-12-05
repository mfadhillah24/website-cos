<?php $__env->startSection('title', 'Kegiatan'); ?>
<?php $__env->startSection('page_title', 'Kegiatan'); ?>
<?php $__env->startSection('breadcrumb', 'Divisi / Kegiatan'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Kegiatan</h2>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_activities')): ?>
        <a href="<?php echo e(route('admin.activities.create')); ?>" class="btn btn-primary">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Kegiatan
        </a>
        <?php endif; ?>
    </div>

    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kegiatan</th>
                    <th>Waktu & Tempat</th>
                    <th>Divisi & Program</th>
                    <th>Status</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="font-semibold"><?php echo e($activity->title); ?></div>
                            <div class="text-xs text-muted"><?php echo e(Str::limit($activity->description, 60, '...')); ?></div>
                        </td>
                        <td>
                            <div class="text-sm">
                                <?php if($activity->start_date): ?>
                                    <?php echo e($activity->start_date->format('d M Y')); ?>

                                    <?php if($activity->end_date && $activity->end_date != $activity->start_date): ?>
                                        - <?php echo e($activity->end_date->format('d M Y')); ?>

                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">Waktu TBD</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-xs text-muted"><?php echo e($activity->location ?? '-'); ?></div>
                        </td>
                        <td>
                            <div class="text-sm"><?php echo e($activity->division->name ?? 'Lintas Divisi'); ?></div>
                            <?php if($activity->program): ?>
                                <div class="text-xs text-muted"><?php echo e($activity->program->title); ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                                $statusColors = [
                                    'draft' => 'badge-gray',
                                    'published' => 'badge-blue',
                                    'completed' => 'badge-green',
                                ];
                                $statusLabels = [
                                    'draft' => 'Draft',
                                    'published' => 'Dipublikasi',
                                    'completed' => 'Selesai',
                                ];
                            ?>
                            <span class="badge <?php echo e($statusColors[$activity->status] ?? 'badge-gray'); ?>">
                                <?php echo e($statusLabels[$activity->status] ?? $activity->status); ?>

                            </span>
                        </td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a href="<?php echo e(route('admin.activities.show', $activity)); ?>" class="btn btn-secondary btn-sm">Detail</a>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_activities')): ?>
                                <a href="<?php echo e(route('admin.activities.edit', $activity)); ?>" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="<?php echo e(route('admin.activities.destroy', $activity)); ?>" style="display:inline;">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Hapus kegiatan ini beserta foto-fotonya?')">Hapus</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding:40px;" class="text-muted">
                            Belum ada kegiatan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="mobile-card-list">
        <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $statusColors = [
                    'draft' => 'badge-gray',
                    'published' => 'badge-blue',
                    'completed' => 'badge-green',
                ];
                $statusLabels = [
                    'draft' => 'Draft',
                    'published' => 'Dipublikasi',
                    'completed' => 'Selesai',
                ];
            ?>
            <div class="mobile-data-card">
                <div class="mobile-card-header">
                    <div>
                        <div class="mobile-card-title"><?php echo e($activity->title); ?></div>
                        <?php if($activity->description): ?>
                            <div style="font-size:12px; color:var(--text-secondary); margin-top:2px;">
                                <?php echo e(Str::limit($activity->description, 80)); ?>

                            </div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <span class="badge <?php echo e($statusColors[$activity->status] ?? 'badge-gray'); ?>">
                            <?php echo e($statusLabels[$activity->status] ?? $activity->status); ?>

                        </span>
                    </div>
                </div>
                <div class="mobile-card-body">
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Waktu</span>
                        <span class="mobile-card-value">
                            <?php if($activity->start_date): ?>
                                <?php echo e($activity->start_date->format('d M Y')); ?>

                                <?php if($activity->end_date && $activity->end_date != $activity->start_date): ?>
                                    - <?php echo e($activity->end_date->format('d M Y')); ?>

                                <?php endif; ?>
                            <?php else: ?>
                                Waktu TBD
                            <?php endif; ?>
                        </span>
                    </div>
                    <?php if($activity->location): ?>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Lokasi</span>
                        <span class="mobile-card-value"><?php echo e($activity->location); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Divisi / Program</span>
                        <span class="mobile-card-value">
                            <?php echo e($activity->division->name ?? 'Lintas Divisi'); ?>

                            <?php if($activity->program): ?> (<?php echo e($activity->program->title); ?>) <?php endif; ?>
                        </span>
                    </div>
                </div>
                <div class="mobile-card-actions">
                    <a href="<?php echo e(route('admin.activities.show', $activity)); ?>" class="btn btn-secondary btn-sm">Detail</a>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_activities')): ?>
                    <a href="<?php echo e(route('admin.activities.edit', $activity)); ?>" class="btn btn-secondary btn-sm">Edit</a>
                    <form method="POST" action="<?php echo e(route('admin.activities.destroy', $activity)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kegiatan ini beserta foto-fotonya?')">Hapus</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="mobile-card-empty">Belum ada kegiatan.</div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/activities/index.blade.php ENDPATH**/ ?>