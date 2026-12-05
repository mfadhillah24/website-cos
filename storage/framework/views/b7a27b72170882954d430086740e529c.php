<?php $__env->startSection('title', 'Histori Status Keanggotaan'); ?>
<?php $__env->startSection('page_title', 'Histori Status Keanggotaan'); ?>
<?php $__env->startSection('breadcrumb', 'Anggota / Histori Status'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Log Perubahan Status Anggota</h2>
        <div class="flex gap-3">
            <form method="GET" class="flex items-center gap-2">
                <input
                    type="text"
                    name="search"
                    value="<?php echo e(request('search')); ?>"
                    placeholder="Cari nama anggota..."
                    class="form-control"
                    style="width: 220px;"
                >
                <select name="status" class="form-control" style="width: 180px;">
                    <option value="">Semua Status Tujuan</option>
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($st->id); ?>" <?php echo e(request('status') == $st->id ? 'selected' : ''); ?>>
                            <?php echo e($st->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit" class="btn btn-secondary">Filter</button>
                <?php if(request()->hasAny(['search','status'])): ?>
                    <a href="<?php echo e(route('admin.member-statuses.index')); ?>" class="btn btn-secondary">Reset</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="desktop-table-view table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Anggota</th>
                    <th>Status Sebelumnya</th>
                    <th>Status Baru</th>
                    <th>Diubah Oleh</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="text-muted text-sm" style="white-space:nowrap;">
                            <?php echo e($history->created_at->format('d M Y H:i')); ?>

                        </td>
                        <td>
                            <div class="font-semibold"><?php echo e($history->member->name ?? 'Anggota Tidak Ditemukan'); ?></div>
                            <div class="text-muted text-xs mt-1">Angkatan <?php echo e($history->member->angkatan ?? '-'); ?></div>
                        </td>
                        <td>
                            <?php if($history->fromStatus): ?>
                                <span class="badge badge-gray"><?php echo e($history->fromStatus->name); ?></span>
                            <?php else: ?>
                                <span class="text-muted text-xs">— (Status Awal)</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge badge-blue"><?php echo e($history->toStatus->name); ?></span>
                        </td>
                        <td class="text-muted text-sm">
                            <?php echo e($history->changer->name ?? 'Sistem'); ?>

                        </td>
                        <td class="text-muted text-sm" style="max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?php echo e($history->notes); ?>">
                            <?php echo e($history->notes ?? '-'); ?>

                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:40px;" class="text-muted">
                            Belum ada riwayat perubahan status.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="mobile-card-list">
        <?php $__empty_1 = true; $__currentLoopData = $histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="mobile-data-card">
                <div class="mobile-card-header">
                    <div>
                        <div class="mobile-card-title"><?php echo e($history->member->name ?? 'Anggota Tidak Ditemukan'); ?></div>
                        <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">
                            Angkatan <?php echo e($history->member->angkatan ?? '-'); ?> &bull; <?php echo e($history->created_at->format('d M Y H:i')); ?>

                        </div>
                    </div>
                    <div>
                        <span class="badge badge-blue"><?php echo e($history->toStatus->name); ?></span>
                    </div>
                </div>
                <div class="mobile-card-body">
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Status Awal</span>
                        <span class="mobile-card-value">
                            <?php if($history->fromStatus): ?>
                                <span class="badge badge-gray"><?php echo e($history->fromStatus->name); ?></span>
                            <?php else: ?>
                                <span style="color:var(--text-secondary);font-size:12px;">— (Status Awal)</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Diubah Oleh</span>
                        <span class="mobile-card-value"><?php echo e($history->changer->name ?? 'Sistem'); ?></span>
                    </div>
                    <?php if($history->notes): ?>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Catatan</span>
                        <span class="mobile-card-value"><?php echo e($history->notes); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="mobile-card-empty">
                Belum ada riwayat perubahan status.
            </div>
        <?php endif; ?>
    </div>

    <?php if($histories->hasPages()): ?>
        <div class="card-footer">
            <div class="pagination">
                <?php echo e($histories->links('pagination::simple-bootstrap-4')); ?>

            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/member_statuses/index.blade.php ENDPATH**/ ?>