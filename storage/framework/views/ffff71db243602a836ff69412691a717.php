<?php $__env->startSection('title', 'Riwayat Sesi Pengguna'); ?>
<?php $__env->startSection('page_title', 'Riwayat Sesi Pengguna'); ?>
<?php $__env->startSection('breadcrumb', 'Sistem / Log Aktivitas / Riwayat Sesi'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.activity_logs.partials.nav-tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<div class="card" style="margin-bottom:24px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Ringkasan Aktivitas Sesi Pengguna</h2>
            <p style="font-size:12.5px; color:var(--text-secondary); margin-top:2px;">
                Status <strong>Online</strong> dihitung berdasarkan aktivitas/heartbeat aktif dalam 5 menit terakhir, bukan dari waktu login terakhir.
            </p>
        </div>
    </div>

    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Role</th>
                    <th>Status Online</th>
                    <th>Login Terakhir (WITA)</th>
                    <th>Logout Terakhir (WITA)</th>
                    <th>Durasi Sesi Terakhir</th>
                    <th>Total Login</th>
                    <th>Login Gagal</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $usersSummary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="font-semibold"><?php echo e($row['user']->name); ?></td>
                        <td><span class="badge badge-blue"><?php echo e($row['role']); ?></span></td>
                        <td>
                            <?php if($row['is_online']): ?>
                                <span class="badge badge-green">Online</span>
                            <?php else: ?>
                                <span class="badge badge-gray">Offline</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-size:12.5px;">
                            <?php echo e($row['last_login'] ? $row['last_login']->copy()->timezone('Asia/Makassar')->format('d M Y, H:i:s') : 'Belum pernah'); ?>

                        </td>
                        <td style="font-size:12.5px;">
                            <?php echo e($row['last_logout'] ? $row['last_logout']->copy()->timezone('Asia/Makassar')->format('d M Y, H:i:s') : '—'); ?>

                        </td>
                        <td><?php echo e($row['last_duration']); ?></td>
                        <td><strong><?php echo e($row['total_logins']); ?>x</strong></td>
                        <td>
                            <?php if($row['failed_logins'] > 0): ?>
                                <span class="badge badge-red"><?php echo e($row['failed_logins']); ?>x</span>
                            <?php else: ?>
                                <span class="text-muted">0</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>


<div class="card" style="margin-bottom:24px;">
    <div class="card-header" style="flex-wrap:wrap; gap:12px;">
        <h2 class="card-title">Daftar Riwayat Sesi</h2>
        <form method="GET" action="<?php echo e(route('admin.activity-logs.sessions')); ?>" style="display:flex; gap:8px; flex-wrap:wrap;">
            <select name="user_id" class="form-control" style="min-width:160px;">
                <option value="">Semua Pengguna</option>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($u->id); ?>" <?php echo e(request('user_id') == $u->id ? 'selected' : ''); ?>><?php echo e($u->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select name="status" class="form-control" style="min-width:140px;">
                <option value="">Semua Status</option>
                <option value="active" <?php echo e(request('status') === 'active' ? 'selected' : ''); ?>>Aktif</option>
                <option value="logged_out" <?php echo e(request('status') === 'logged_out' ? 'selected' : ''); ?>>Logout</option>
                <option value="expired" <?php echo e(request('status') === 'expired' ? 'selected' : ''); ?>>Kedaluwarsa</option>
                <option value="terminated" <?php echo e(request('status') === 'terminated' ? 'selected' : ''); ?>>Dihentikan Admin</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
    </div>

    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>IP & Perangkat</th>
                    <th>Waktu Login</th>
                    <th>Waktu Logout / Berakhir</th>
                    <th>Durasi</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $statusBadge = match($session->status) {
                            'active' => $session->isOnline() ? ['badge-green', 'Online / Aktif'] : ['badge-blue', 'Aktif (Idle)'],
                            'logged_out' => ['badge-gray', 'Logout'],
                            'expired' => ['badge-yellow', 'Kedaluwarsa'],
                            'terminated' => ['badge-red', 'Dihentikan Admin'],
                            default => ['badge-gray', $session->status],
                        };
                        $endTime = $session->logout_at ?? $session->expired_at;
                    ?>
                    <tr>
                        <td>
                            <div class="font-semibold"><?php echo e($session->username); ?></div>
                            <div style="font-size:11.5px; color:var(--text-secondary);"><?php echo e($session->user_role ?? 'User'); ?></div>
                        </td>
                        <td style="font-size:12px;">
                            <div><code><?php echo e($session->ip_address ?? '-'); ?></code></div>
                            <div style="color:var(--text-secondary);"><?php echo e($session->browser); ?> / <?php echo e($session->os); ?></div>
                        </td>
                        <td style="font-size:12.5px;">
                            <?php echo e($session->login_at ? $session->login_at->copy()->timezone('Asia/Makassar')->format('d M Y, H:i:s') : '-'); ?>

                        </td>
                        <td style="font-size:12.5px;">
                            <?php echo e($endTime ? $endTime->copy()->timezone('Asia/Makassar')->format('d M Y, H:i:s') : '—'); ?>

                        </td>
                        <td><?php echo e($session->formatted_duration); ?></td>
                        <td><span class="badge <?php echo e($statusBadge[0]); ?>"><?php echo e($statusBadge[1]); ?></span></td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="<?php echo e(route('admin.activity-logs.index', ['session_id' => $session->session_hash])); ?>"
                               class="btn btn-secondary" style="padding:5px 10px; font-size:12px;">
                                Aktivitas
                            </a>

                            <?php if($session->status === 'active'): ?>
                                <form method="POST" action="<?php echo e(route('admin.activity-logs.sessions.terminate', $session)); ?>" style="display:inline;"
                                      onsubmit="return confirm('Hentikan paksa sesi milik <?php echo e($session->username); ?>?')">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-danger" style="padding:5px 10px; font-size:12px;">
                                        Hentikan
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:32px; color:var(--text-secondary);">
                            Belum ada riwayat sesi yang tercatat.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($sessions->hasPages()): ?>
        <div class="card-footer">
            <?php echo e($sessions->links()); ?>

        </div>
    <?php endif; ?>
</div>


<div class="card">
    <div class="card-header">
        <h2 class="card-title">Riwayat Login Gagal Terbaru</h2>
    </div>
    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu (WITA)</th>
                    <th>Identitas / Email</th>
                    <th>Keterangan</th>
                    <th>IP Address</th>
                    <th>Perangkat</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $failedLogins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="font-size:12.5px;"><?php echo e($fail->created_at_wita); ?></td>
                        <td class="font-semibold"><?php echo e($fail->username); ?></td>
                        <td><?php echo e($fail->description); ?></td>
                        <td><code><?php echo e($fail->ip_address ?? '-'); ?></code></td>
                        <td style="font-size:12px;"><?php echo e($fail->browser); ?> / <?php echo e($fail->os); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding:24px; color:var(--text-secondary);">
                            Tidak ada riwayat login gagal.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/activity_logs/sessions.blade.php ENDPATH**/ ?>