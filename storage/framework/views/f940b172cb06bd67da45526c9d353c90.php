<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Log Aktivitas Sistem</title>
</head>
<body>
    <table>
        <tr>
            <th colspan="9" style="font-size:14px; font-weight:bold; text-align:left;">
                Laporan Log Aktivitas Sistem (Audit Trail) — COS Management System
            </th>
        </tr>
        <tr>
            <td colspan="9">
                Periode: <?php echo e($periodLabel); ?> | Diekspor Pada: <?php echo e($exportedAt); ?> | Oleh: <?php echo e($exporter); ?> | Total Aktivitas: <?php echo e($totalCount); ?>

            </td>
        </tr>
        <tr><td colspan="9"></td></tr>
        <tr style="background:#071A52; color:#FFFFFF; font-weight:bold;">
            <th>ID</th>
            <th>Waktu (WITA)</th>
            <th>Pengguna</th>
            <th>Role</th>
            <th>Aktivitas</th>
            <th>Modul</th>
            <th>Deskripsi</th>
            <th>Status</th>
            <th>IP Address</th>
        </tr>
        <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($log->id); ?></td>
                <td><?php echo e($log->created_at_wita); ?></td>
                <td><?php echo e($log->username ?? 'Sistem'); ?></td>
                <td><?php echo e($log->user_role ?? '-'); ?></td>
                <td><?php echo e($log->action); ?></td>
                <td><?php echo e($log->module); ?></td>
                <td><?php echo e($log->description); ?></td>
                <td><?php echo e($log->status); ?></td>
                <td><?php echo e($log->ip_address ?? '-'); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</body>
</html>
<?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/activity_logs/excel.blade.php ENDPATH**/ ?>