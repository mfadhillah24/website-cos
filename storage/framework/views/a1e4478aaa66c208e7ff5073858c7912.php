<?php $__env->startSection('title', 'Detail Agenda Organisasi'); ?>
<?php $__env->startSection('page_title', 'Detail Agenda Organisasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Detail Agenda Organisasi</h2>
    </div>
    <div class="card-body">
        <table style="width: 100%;" class="table-wrap">
            <tr><th style="width:200px;">Judul</th><td><?php echo e($agenda->title); ?></td></tr>
            <tr><th>Tipe</th><td><?php echo e($agenda->type ?? '-'); ?></td></tr>
            <tr>
                <th>Tanggal</th>
                <td>
                    <?php if($agenda->isMultiDay()): ?>
                        <?php echo e($agenda->agenda_date->translatedFormat('d F Y')); ?>

                        &ndash;
                        <?php echo e($agenda->end_date->translatedFormat('d F Y')); ?>

                        <span style="margin-left:8px;font-size:12px;color:var(--text-secondary);">
                            (<?php echo e($agenda->agenda_date->diffInDays($agenda->end_date) + 1); ?> hari)
                        </span>
                    <?php else: ?>
                        <?php echo e($agenda->agenda_date->translatedFormat('d F Y')); ?>

                    <?php endif; ?>
                </td>
            </tr>
            <?php if(!$agenda->isMultiDay()): ?>
            <tr>
                <th>Waktu</th>
                <td>
                    <?php if($agenda->start_time): ?>
                        <?php echo e(\Carbon\Carbon::parse($agenda->start_time)->format('H:i')); ?>

                        <?php if($agenda->end_time): ?> – <?php echo e(\Carbon\Carbon::parse($agenda->end_time)->format('H:i')); ?> <?php endif; ?>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endif; ?>
            <tr><th>Lokasi</th><td><?php echo e($agenda->location ?? '-'); ?></td></tr>
            <tr><th>PIC</th><td><?php echo e($agenda->pic ?? '-'); ?></td></tr>
            <tr><th>Peserta</th><td><?php echo e($agenda->participants ?? '-'); ?></td></tr>
            <tr><th>Deskripsi</th><td style="white-space:pre-line;"><?php echo e($agenda->description ?? '-'); ?></td></tr>
            <tr>
                <th>Status</th>
                <td>
                    <?php
                        $colors = ['terjadwal'=>'#2563eb','berlangsung'=>'#d97706','selesai'=>'#16a34a','dibatalkan'=>'#dc2626'];
                        $c = $colors[$agenda->status] ?? '#6b7280';
                    ?>
                    <span style="display:inline-block;padding:2px 12px;border-radius:20px;font-size:13px;font-weight:500;background:<?php echo e($c); ?>18;color:<?php echo e($c); ?>;">
                        <?php echo e(ucfirst($agenda->status)); ?>

                    </span>
                </td>
            </tr>
        </table>
        <div style="margin-top:20px;">
            <?php if (\Illuminate\Support\Facades\Blade::check('role', 'Sekretaris')): ?>
            <a href="<?php echo e(route('admin.agendas.edit', $agenda)); ?>" class="btn btn-primary">Edit</a>
            <?php endif; ?>
            <a href="<?php echo e(route('admin.agendas.index')); ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/agendas/show.blade.php ENDPATH**/ ?>