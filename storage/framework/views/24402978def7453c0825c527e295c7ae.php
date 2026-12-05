<?php $__env->startSection('title', 'Agenda Organisasi'); ?>
<?php $__env->startSection('page_title', 'Agenda Organisasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Agenda Organisasi</h2>
        <a href="<?php echo e(route('admin.agendas.create')); ?>" class="btn btn-primary">Tambah Baru</a>
    </div>

    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Tipe</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $agendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($agenda->title); ?></td>
                        <td><?php echo e($agenda->type); ?></td>
                        <td><?php echo e($agenda->agenda_date); ?></td>
                        <td><?php echo e($agenda->start_time); ?></td>
                        <td><?php echo e($agenda->status); ?></td>
                        
                        <td style="text-align:right">
                            <a href="<?php echo e(route('admin.agendas.show', $agenda)); ?>" class="btn btn-secondary btn-sm">Lihat</a>
                            <a href="<?php echo e(route('admin.agendas.edit', $agenda)); ?>" class="btn btn-secondary btn-sm">Edit</a>
                            <form method="POST" action="<?php echo e(route('admin.agendas.destroy', $agenda)); ?>" style="display:inline;">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="10" style="text-align:center; padding:20px;">Belum ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="mobile-card-list">
        <?php $__empty_1 = true; $__currentLoopData = $agendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="mobile-data-card">
                <div class="mobile-card-header">
                    <div>
                        <div class="mobile-card-title"><?php echo e($agenda->title); ?></div>
                        <?php if($agenda->type): ?>
                            <div style="font-size:12px; color:var(--text-secondary); margin-top:2px;">Tipe: <?php echo e($agenda->type); ?></div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <span class="badge badge-blue"><?php echo e(ucfirst($agenda->status)); ?></span>
                    </div>
                </div>
                <div class="mobile-card-body">
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Tanggal</span>
                        <span class="mobile-card-value"><?php echo e($agenda->agenda_date); ?></span>
                    </div>
                    <?php if($agenda->start_time): ?>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Waktu</span>
                        <span class="mobile-card-value"><?php echo e($agenda->start_time); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="mobile-card-actions">
                    <a href="<?php echo e(route('admin.agendas.show', $agenda)); ?>" class="btn btn-secondary btn-sm">Lihat</a>
                    <a href="<?php echo e(route('admin.agendas.edit', $agenda)); ?>" class="btn btn-secondary btn-sm">Edit</a>
                    <form method="POST" action="<?php echo e(route('admin.agendas.destroy', $agenda)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="mobile-card-empty">Belum ada data agenda.</div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/agendas/index.blade.php ENDPATH**/ ?>