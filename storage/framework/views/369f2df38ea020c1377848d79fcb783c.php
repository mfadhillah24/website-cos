<?php $__env->startSection('title', 'Timeline Aktivitas'); ?>
<?php $__env->startSection('page_title', 'Timeline Aktivitas Sistem'); ?>
<?php $__env->startSection('breadcrumb', 'Sistem / Log Aktivitas / Timeline'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.activity_logs.partials.nav-tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="card">
    <div class="card-header" style="flex-direction:column; align-items:stretch; gap:12px;">
        <div>
            <h2 class="card-title">Timeline Aktivitas Kronologis</h2>
            <p style="font-size:12.5px; color:var(--text-secondary); margin-top:2px;">
                Riwayat aktivitas pengguna yang dikelompokkan berdasarkan tanggal (WITA).
            </p>
        </div>

        <form method="GET" action="<?php echo e(route('admin.activity-logs.timeline')); ?>"
              style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:10px; align-items:end; background:#F8FAFC; padding:12px; border-radius:10px; border:1px solid var(--border-color);">
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; color:var(--text-secondary); margin-bottom:4px;">Pengguna</label>
                <select name="user_id" class="form-control">
                    <option value="">Semua Pengguna</option>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($user->id); ?>" <?php echo e(request('user_id') == $user->id ? 'selected' : ''); ?>><?php echo e($user->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; color:var(--text-secondary); margin-bottom:4px;">Tanggal Mulai</label>
                <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>" class="form-control">
            </div>
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; color:var(--text-secondary); margin-bottom:4px;">Tanggal Akhir</label>
                <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>" class="form-control">
            </div>
            <div style="display:flex; gap:6px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Tampilkan</button>
                <?php if(request()->hasAny(['user_id', 'date_from', 'date_to'])): ?>
                    <a href="<?php echo e(route('admin.activity-logs.timeline')); ?>" class="btn btn-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card-body">
        <?php $__empty_1 = true; $__currentLoopData = $groupedLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dateLabel => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="margin-bottom:26px;">
                <div style="display:inline-block; background:var(--navy-900); color:#fff; font-size:12.5px; font-weight:600; padding:5px 12px; border-radius:999px; margin-bottom:14px;">
                    <?php echo e($dateLabel); ?>

                </div>

                <div style="border-left:2px solid #CBD5E1; margin-left:12px; padding-left:20px; display:flex; flex-direction:column; gap:14px;">
                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $dotColor = $log->status === 'Failed' ? '#DC2626' : match($log->action) {
                                'LOGIN' => '#059669',
                                'LOGOUT' => '#64748B',
                                'CREATE' => '#16A34A',
                                'DELETE', 'FORCE_DELETE' => '#DC2626',
                                default => '#1E88E5',
                            };
                            $timeStr = $log->created_at ? $log->created_at->copy()->timezone('Asia/Makassar')->format('H:i:s') : '--:--:--';
                        ?>
                        <div style="position:relative; background:#F8FAFC; border:1px solid var(--border-color); border-radius:10px; padding:12px 14px;">
                            <span style="position:absolute; left:-27px; top:16px; width:12px; height:12px; border-radius:999px; background:<?php echo e($dotColor); ?>; border:2px solid #fff; box-shadow:0 0 0 2px #CBD5E1;"></span>
                            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:4px;">
                                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                                    <code style="font-size:12px; font-weight:700; color:var(--navy-900);"><?php echo e($timeStr); ?> WITA</code>
                                    <span class="badge badge-gray" style="font-size:11px;"><?php echo e($log->module); ?></span>
                                    <span class="badge <?php echo e($log->status === 'Success' ? 'badge-blue' : 'badge-red'); ?>" style="font-size:11px;"><?php echo e($log->action); ?></span>
                                </div>
                                <span style="font-size:12px; color:var(--text-secondary);">
                                    Oleh: <strong><?php echo e($log->username ?? 'Sistem'); ?></strong>
                                </span>
                            </div>
                            <div style="font-size:13.5px; color:var(--text-primary); line-height:1.45;">
                                <?php echo e($log->description); ?>

                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="text-align:center; padding:40px; color:var(--text-secondary);">
                Belum ada aktivitas untuk ditampilkan pada timeline.
            </div>
        <?php endif; ?>
    </div>

    <?php if($logs->hasPages()): ?>
        <div class="card-footer">
            <?php echo e($logs->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/activity_logs/timeline.blade.php ENDPATH**/ ?>