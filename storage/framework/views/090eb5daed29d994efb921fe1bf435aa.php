<?php $__env->startSection('title', 'Data Anggota'); ?>
<?php $__env->startSection('page_title', 'Data Anggota'); ?>
<?php $__env->startSection('breadcrumb', 'Anggota / Daftar'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header" style="flex-wrap:wrap; gap:12px;">
        <h2 class="card-title">Daftar Anggota</h2>
        <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; width:100%; justify-content:space-between;">
            <form method="GET" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; flex:1 1 auto;">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama / email..." class="form-control" style="flex:1 1 160px; min-width:130px; max-width:220px;">
                <select name="status" class="form-control" style="flex:1 1 130px; min-width:120px; max-width:160px;">
                    <option value="">Semua Status</option>
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($st->id); ?>" <?php echo e(request('status') == $st->id ? 'selected' : ''); ?>><?php echo e($st->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <select name="division" class="form-control" style="flex:1 1 130px; min-width:120px; max-width:160px;">
                    <option value="">Semua Bidang</option>
                    <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $div): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($div->id); ?>" <?php echo e(request('division') == $div->id ? 'selected' : ''); ?>><?php echo e($div->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit" class="btn btn-secondary">Filter</button>
                <?php if(request()->hasAny(['search','status','division'])): ?>
                    <a href="<?php echo e(route('admin.members.index')); ?>" class="btn btn-secondary">Reset</a>
                <?php endif; ?>
            </form>
            <a href="<?php echo e(route('admin.members.create')); ?>" class="btn btn-primary" style="white-space:nowrap;">Tambah Anggota</a>
        </div>
    </div>

    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama & Bidang COS</th>
                    <th>NTA</th>
                    <th>Status</th>
                    <th>Kontak</th>
                    <th>Akun User</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="font-semibold"><?php echo e($member->name); ?></div>
                            <div class="text-xs text-muted mt-1"><?php echo e($member->primaryDivision->division->name ?? 'Tanpa Bidang COS'); ?> • Angkt. <?php echo e($member->angkatan ?? '-'); ?></div>
                            <?php if($member->is_founder): ?>
                                <div class="mt-1"><span class="badge badge-yellow">Pendiri</span></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($member->nta): ?>
                                <span style="font-family: monospace; font-size: 11px; font-weight: 600; color: var(--navy-800); background: var(--gray-50); border: 1px solid var(--gray-200); padding: 3px 7px; border-radius: 6px; display: inline-block;"><?php echo e($member->nta); ?></span>
                            <?php else: ?>
                                <span class="text-xs text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge badge-gray"><?php echo e($member->status->name); ?></span>
                        </td>
                        <td class="text-xs text-muted">
                            <div><?php echo e($member->email ?? '-'); ?></div>
                            <div class="mt-1"><?php echo e($member->phone ?? '-'); ?></div>
                        </td>
                        <td>
                            <?php if($member->user): ?>
                                <span class="badge badge-blue">Terkait</span>
                                <div class="text-xs text-muted mt-1"><?php echo e($member->user->email); ?></div>
                            <?php else: ?>
                                <span class="text-xs text-muted">Tidak Terkait</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a href="<?php echo e(route('admin.members.show', $member)); ?>" class="btn btn-secondary btn-sm">Detail</a>
                                <a href="<?php echo e(route('admin.members.edit', $member)); ?>" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="<?php echo e(route('admin.members.destroy', $member)); ?>" style="display:inline;">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus anggota <?php echo e($member->name); ?>?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:40px;" class="text-muted">Belum ada data anggota.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="mobile-card-list">
        <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="mobile-data-card">
                <div class="mobile-card-header">
                    <div>
                        <div class="mobile-card-title"><?php echo e($member->name); ?></div>
                        <div style="font-size:12px; color:var(--text-secondary); margin-top:2px;">
                            <?php echo e($member->primaryDivision->division->name ?? 'Tanpa Bidang COS'); ?> • Angkt. <?php echo e($member->angkatan ?? '-'); ?>

                        </div>
                        <?php if($member->is_founder): ?>
                            <div style="margin-top:4px;"><span class="badge badge-yellow" style="font-size:10.5px;">🏆 Pendiri</span></div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <span class="badge badge-gray"><?php echo e($member->status->name); ?></span>
                    </div>
                </div>

                <div class="mobile-card-body">
                    <?php if($member->nta): ?>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">NTA</span>
                        <span class="mobile-card-value">
                            <span style="font-family: monospace; font-size: 11px; font-weight: 600; color: var(--navy-800); background: var(--gray-50); border: 1px solid var(--gray-200); padding: 2px 6px; border-radius: 4px;"><?php echo e($member->nta); ?></span>
                        </span>
                    </div>
                    <?php endif; ?>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Kontak</span>
                        <span class="mobile-card-value" style="font-size:12px;"><?php echo e($member->phone ?? $member->email ?? '-'); ?></span>
                    </div>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Akun Sistem</span>
                        <span class="mobile-card-value">
                            <?php if($member->user): ?>
                                <span class="badge badge-blue" style="font-size:11px;">Terkait</span>
                            <?php else: ?>
                                <span class="text-muted" style="font-size:11px;">Tidak Terkait</span>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>

                <div class="mobile-card-actions">
                    <a href="<?php echo e(route('admin.members.show', $member)); ?>" class="btn btn-secondary btn-sm">Detail</a>
                    <a href="<?php echo e(route('admin.members.edit', $member)); ?>" class="btn btn-secondary btn-sm">Edit</a>
                    <form method="POST" action="<?php echo e(route('admin.members.destroy', $member)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus anggota <?php echo e($member->name); ?>?')">Hapus</button>
                    </form>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="mobile-card-empty">Belum ada data anggota.</div>
        <?php endif; ?>
    </div>

    <?php if($members->hasPages()): ?>
        <div class="card-footer">
            <div class="pagination"><?php echo e($members->links('pagination::simple-bootstrap-4')); ?></div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/members/index.blade.php ENDPATH**/ ?>