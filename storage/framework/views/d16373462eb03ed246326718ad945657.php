<?php $__env->startSection('title', 'Anggota Bidang' . ($division ? ' — ' . $division->name : '')); ?>
<?php $__env->startSection('page_title', 'Anggota Bidang'); ?>
<?php $__env->startSection('breadcrumb', 'Anggota Bidang'); ?>

<?php $__env->startSection('content'); ?>


<div style="background: linear-gradient(135deg, var(--navy-900) 0%, var(--navy-700) 100%);
    border-radius: 16px; padding: clamp(20px, 4vw, 32px); margin-bottom: 24px; color: white;
    position: relative; overflow: hidden;">
    <div style="position:absolute;top:-30px;right:-30px;width:200px;height:200px;
        background:rgba(255,255,255,0.04);border-radius:50%;"></div>
    <div style="position:absolute;bottom:-50px;right:80px;width:120px;height:120px;
        background:rgba(255,255,255,0.03);border-radius:50%;"></div>

    <div style="position:relative;">
        <p style="font-size:12px;opacity:.6;margin-bottom:6px;letter-spacing:.8px;text-transform:uppercase;font-weight:600;">
            Modul KABID
        </p>
        <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">Anggota Bidang</h2>
        <?php if($division ?? false): ?>
            <p style="font-size:15px;opacity:.85;margin-bottom:0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" style="vertical-align:middle;margin-right:5px;stroke-width:2;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                Bidang <strong><?php echo e($division->name); ?></strong>
            </p>
        <?php endif; ?>
    </div>
</div>


<?php if(isset($noDivision) && $noDivision): ?>
<div class="card">
    <div class="card-body" style="padding:60px 32px;text-align:center;">
        <div style="width:72px;height:72px;border-radius:50%;background:rgba(234,179,8,.1);
            border:2px dashed rgba(234,179,8,.4);display:flex;align-items:center;justify-content:center;
            margin:0 auto 20px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24"
                stroke="#f59e0b" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <h3 style="font-size:18px;font-weight:700;color:var(--gray-800);margin-bottom:8px;">
            Bidang Belum Dikonfigurasi
        </h3>
        <p style="color:var(--gray-500);font-size:14px;max-width:400px;margin:0 auto;">
            Belum ada bidang yang ditugaskan kepada Anda. Hubungi Super Admin untuk mengatur bidang pada akun Anda.
        </p>
    </div>
</div>


<?php else: ?>
<div class="card">

    
    <div class="card-header" style="flex-wrap:wrap;gap:12px;justify-content:space-between;align-items:center;">
        <div>
            <h3 class="card-title">
                Daftar Anggota
                <?php if($division): ?>
                    <span style="font-weight:400;color:var(--gray-500);font-size:13px;">— <?php echo e($division->name); ?></span>
                <?php endif; ?>
            </h3>
        </div>
        <form method="GET" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            <div style="position:relative;flex:1 1 180px;min-width:140px;max-width:260px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);
                    stroke-width:2;color:var(--gray-400);pointer-events:none;">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" name="search" value="<?php echo e($search ?? ''); ?>"
                    placeholder="Cari nama / email / NTA..."
                    class="form-control"
                    style="padding-left:32px;width:100%;"
                    id="kabid-member-search">
            </div>
            <button type="submit" class="btn btn-secondary">Cari</button>
            <?php if($search ?? false): ?>
                <a href="<?php echo e(route('admin.kabid.members.index')); ?>" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    
    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama &amp; Bidang COS</th>
                    <th>NTA</th>
                    <th>Status Keanggotaan</th>
                    <th>Kontak</th>
                    <th>Status Akun</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            
                            <div style="width:38px;height:38px;border-radius:50%;overflow:hidden;flex-shrink:0;
                                border:2px solid var(--gray-200);">
                                <?php if($member->photo): ?>
                                    <img src="<?php echo e(asset('images/' . $member->photo)); ?>" alt="<?php echo e($member->name); ?>"
                                        style="width:100%;height:100%;object-fit:cover;">
                                <?php else: ?>
                                    <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--navy-800),var(--blue-600));
                                        display:flex;align-items:center;justify-content:center;
                                        color:white;font-size:14px;font-weight:700;">
                                        <?php echo e(strtoupper(substr($member->name, 0, 1))); ?>

                                    </div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <div class="font-semibold" style="font-size:14px;"><?php echo e($member->name); ?></div>
                                <div class="text-xs text-muted" style="margin-top:2px;">
                                    <?php echo e($member->primaryDivision?->division?->name ?? 'Tanpa Bidang COS'); ?>

                                    <?php if($member->generation): ?>
                                        &nbsp;·&nbsp;Generasi ke-<?php echo e($member->generation); ?>

                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </td>

                    
                    <td>
                        <?php if($member->nta): ?>
                            <span style="font-family:monospace;font-size:11px;font-weight:600;
                                color:var(--navy-800);background:var(--gray-50);
                                border:1px solid var(--gray-200);padding:3px 7px;
                                border-radius:6px;display:inline-block;">
                                <?php echo e($member->nta); ?>

                            </span>
                        <?php else: ?>
                            <span class="text-xs text-muted">—</span>
                        <?php endif; ?>
                    </td>

                    
                    <td>
                        <span class="badge badge-gray"><?php echo e($member->status?->name ?? '—'); ?></span>
                    </td>

                    
                    <td class="text-xs text-muted">
                        <div><?php echo e($member->email ?? '—'); ?></div>
                        <div class="mt-1"><?php echo e($member->phone ?? '—'); ?></div>
                    </td>

                    
                    <td>
                        <?php if($member->user): ?>
                            <span class="badge badge-<?php echo e($member->user->is_active ? 'green' : 'gray'); ?>">
                                <?php echo e($member->user->is_active ? 'Aktif' : 'Nonaktif'); ?>

                            </span>
                        <?php else: ?>
                            <span class="text-xs text-muted">Tidak Terkait</span>
                        <?php endif; ?>
                    </td>

                    
                    <td>
                        <div class="flex justify-end gap-2">
                            <a href="<?php echo e(route('admin.kabid.members.show', $member)); ?>"
                                class="btn btn-secondary btn-sm"
                                id="kabid-member-detail-<?php echo e($member->id); ?>">
                                Detail
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" style="text-align:center;padding:60px 32px;">
                        <div style="display:flex;flex-direction:column;align-items:center;gap:12px;">
                            <div style="width:60px;height:60px;border-radius:50%;background:var(--gray-100);
                                display:flex;align-items:center;justify-content:center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none"
                                    viewBox="0 0 24 24" stroke="var(--gray-400)" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <?php if($search ?? false): ?>
                                <p style="color:var(--gray-500);font-size:14px;margin:0;">
                                    Tidak ada anggota yang cocok dengan pencarian "<strong><?php echo e($search); ?></strong>".
                                </p>
                                <a href="<?php echo e(route('admin.kabid.members.index')); ?>" class="btn btn-secondary btn-sm">
                                    Tampilkan Semua
                                </a>
                            <?php else: ?>
                                <p style="color:var(--gray-500);font-size:14px;margin:0;">
                                    Belum ada anggota pada bidang ini.
                                </p>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="mobile-card-list">
        <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="mobile-data-card">
                <div class="mobile-card-header">
                    <div style="display:flex;align-items:center;gap:10px;min-width:0;">
                        <div style="width:36px;height:36px;border-radius:50%;overflow:hidden;flex-shrink:0;border:2px solid var(--gray-200);">
                            <?php if($member->photo): ?>
                                <img src="<?php echo e(asset('images/' . $member->photo)); ?>" alt="<?php echo e($member->name); ?>" style="width:100%;height:100%;object-fit:cover;">
                            <?php else: ?>
                                <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--navy-800),var(--blue-600));display:flex;align-items:center;justify-content:center;color:white;font-size:13px;font-weight:700;">
                                    <?php echo e(strtoupper(substr($member->name, 0, 1))); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                        <div style="min-width:0;">
                            <div class="mobile-card-title"><?php echo e($member->name); ?></div>
                            <div style="font-size:12px;color:var(--gray-500);margin-top:2px;">
                                <?php echo e($member->primaryDivision?->division?->name ?? 'Tanpa Bidang COS'); ?>

                                <?php if($member->generation): ?> · Gen-<?php echo e($member->generation); ?> <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div>
                        <span class="badge badge-gray"><?php echo e($member->status?->name ?? '—'); ?></span>
                    </div>
                </div>
                <div class="mobile-card-body">
                    <?php if($member->nta): ?>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">NTA</span>
                        <span class="mobile-card-value">
                            <span style="font-family:monospace;font-size:11px;font-weight:600;color:var(--navy-800);background:var(--gray-50);border:1px solid var(--gray-200);padding:2px 6px;border-radius:4px;"><?php echo e($member->nta); ?></span>
                        </span>
                    </div>
                    <?php endif; ?>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Kontak</span>
                        <span class="mobile-card-value" style="font-size:12px;"><?php echo e($member->phone ?? $member->email ?? '—'); ?></span>
                    </div>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Status Akun</span>
                        <span class="mobile-card-value">
                            <?php if($member->user): ?>
                                <span class="badge badge-<?php echo e($member->user->is_active ? 'green' : 'gray'); ?>" style="font-size:11px;">
                                    <?php echo e($member->user->is_active ? 'Aktif' : 'Nonaktif'); ?>

                                </span>
                            <?php else: ?>
                                <span class="text-xs text-muted">Tidak Terkait</span>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
                <div class="mobile-card-actions">
                    <a href="<?php echo e(route('admin.kabid.members.show', $member)); ?>" class="btn btn-secondary btn-sm" id="kabid-member-detail-mobile-<?php echo e($member->id); ?>">
                        Lihat Detail Anggota
                    </a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="mobile-card-empty">
                Belum ada anggota pada bidang ini.
            </div>
        <?php endif; ?>
    </div>

    
    <?php if(isset($members) && $members instanceof \Illuminate\Pagination\LengthAwarePaginator && $members->hasPages()): ?>
    <div class="card-footer">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
            <div class="text-xs text-muted">
                Menampilkan <?php echo e($members->firstItem()); ?>–<?php echo e($members->lastItem()); ?> dari <?php echo e($members->total()); ?> anggota
            </div>
            <div class="pagination"><?php echo e($members->links('pagination::simple-bootstrap-4')); ?></div>
        </div>
    </div>
    <?php endif; ?>

</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/kabid/members/index.blade.php ENDPATH**/ ?>