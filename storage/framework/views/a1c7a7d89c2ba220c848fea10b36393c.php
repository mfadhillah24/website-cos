<?php $__env->startSection('title', 'Detail Anggota'); ?>
<?php $__env->startSection('page_title', 'Detail Anggota'); ?>
<?php $__env->startSection('breadcrumb', 'Anggota / Detail'); ?>

<?php $__env->startSection('content'); ?>
<div class="member-profile-grid">

    <!-- Left Column: Profile Card -->
    <div class="card">
        <div class="card-body" style="text-align:center; padding:32px 20px;">
            <div style="width:120px; height:120px; border-radius:60px; overflow:hidden; margin:0 auto 16px; border:4px solid var(--gray-50); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                <?php if($member->photo): ?>
                    <img src="<?php echo e(asset('images/' . $member->photo)); ?>" alt="<?php echo e($member->name); ?>" style="width:100%; height:100%; object-fit:cover;">
                <?php else: ?>
                    <div style="width:100%; height:100%; background:var(--gray-100); display:flex; align-items:center; justify-content:center; color:var(--gray-500); font-size:32px; font-weight:600;">
                        <?php echo e(strtoupper(substr($member->name, 0, 1))); ?>

                    </div>
                <?php endif; ?>
            </div>

            <h3 style="color:var(--gray-900); font-size:20px; font-weight: 600; margin-bottom:4px;"><?php echo e($member->name); ?></h3>
            <div style="color:var(--gray-500); font-size:14px; margin-bottom:12px;"><?php echo e($member->primaryDivision->division->name ?? 'Tanpa Bidang COS'); ?></div>

            <div style="margin-bottom:16px;">
                <span class="badge badge-gray" style="padding:4px 12px; font-size: 12px;"><?php echo e($member->status->name); ?></span>
            </div>
            
            <?php if($member->is_founder): ?>
                <div style="margin-bottom:16px;">
                    <span class="badge badge-yellow" style="font-size:11px;">🏆 Pendiri (Founder)</span>
                </div>
            <?php endif; ?>

            <?php if($member->nta): ?>
                <div style="margin-bottom:16px; padding: 10px 12px; background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: 8px; text-align:left;">
                    <div style="font-size:10px; color:var(--gray-500); font-weight:600; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:4px;">Nomor Induk Anggota</div>
                    <div style="font-family: monospace; font-size: 12px; font-weight: 700; color: var(--navy-800);"><?php echo e($member->nta); ?></div>
                </div>
            <?php endif; ?>

            <div class="flex-col gap-2" style="margin-top:24px; padding-top:24px; border-top:1px solid var(--border-color);">
                <a href="<?php echo e(route('admin.members.edit', $member)); ?>" class="btn btn-primary w-full" style="width: 100%;">Edit Data</a>
                <form method="POST" action="<?php echo e(route('admin.members.destroy', $member)); ?>" style="width: 100%;">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger w-full" style="width: 100%;" onclick="return confirm('Hapus anggota <?php echo e($member->name); ?>?')">Hapus Anggota</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Info & History -->
    <div class="flex-col gap-6">
        
        <!-- Biodata -->
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <h3 class="card-title">Informasi Dasar</h3>
            </div>
            <div class="card-body">
                <div class="grid-2" style="margin-bottom:24px;">
                    <div>
                        <div class="text-xs text-muted" style="margin-bottom:4px;">Tahun Angkatan</div>
                        <div class="font-medium text-sm"><?php echo e($member->angkatan ?? '-'); ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-muted" style="margin-bottom:4px;">Angkatan UKM (Generasi)</div>
                        <div class="font-medium text-sm"><?php echo e($member->generation ? 'Generasi ke-' . $member->generation : '-'); ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-muted" style="margin-bottom:4px;">Email Kontak</div>
                        <div class="font-medium text-sm"><?php echo e($member->email ?? '-'); ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-muted" style="margin-bottom:4px;">Nomor HP</div>
                        <div class="font-medium text-sm"><?php echo e($member->phone ?? '-'); ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-muted" style="margin-bottom:4px;">Akun Login Sistem</div>
                        <div class="font-medium text-sm">
                            <?php if($member->user): ?>
                                <span style="color:var(--blue-600);"><?php echo e($member->user->email); ?></span>
                            <?php else: ?>
                                <span class="text-muted">Tidak tertaut</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="text-xs text-muted" style="margin-bottom:8px;">Biografi Singkat</div>
                    <div style="line-height:1.6; font-size:14px; background:var(--gray-50); padding:16px; border-radius:10px; border:1px solid var(--border-color);">
                        <?php echo e($member->bio ?: 'Belum ada biografi.'); ?>

                    </div>
                </div>
            </div>
        </div>

        <!-- Histori Status -->
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <h3 class="card-title">Riwayat Perubahan Status</h3>
            </div>
            <div class="desktop-table-view table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Status Baru</th>
                            <th>Diubah Oleh</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $member->statusHistories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-muted" style="font-size:13px;"><?php echo e($history->created_at->format('d M Y, H:i')); ?></td>
                                <td><span class="badge badge-gray"><?php echo e($history->toStatus->name); ?></span></td>
                                <td class="text-muted" style="font-size:13px;"><?php echo e($history->changer->name ?? 'Sistem'); ?></td>
                                <td class="text-muted" style="font-size:13px;"><?php echo e($history->notes ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="text-muted" style="text-align:center; padding:20px;">Belum ada riwayat.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <div class="mobile-card-list">
                <?php $__empty_1 = true; $__currentLoopData = $member->statusHistories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="mobile-data-card">
                        <div class="mobile-card-header">
                            <div>
                                <span class="badge badge-gray"><?php echo e($history->toStatus->name); ?></span>
                            </div>
                            <div style="font-size:12px;color:var(--text-secondary);">
                                <?php echo e($history->created_at->format('d M Y, H:i')); ?>

                            </div>
                        </div>
                        <div class="mobile-card-body">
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
                    <div class="mobile-card-empty">Belum ada riwayat.</div>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/members/show.blade.php ENDPATH**/ ?>