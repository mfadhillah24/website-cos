<?php $__env->startSection('title', 'Log Aktivitas Sistem'); ?>
<?php $__env->startSection('page_title', 'Log Aktivitas Sistem'); ?>
<?php $__env->startSection('breadcrumb', 'Sistem / Log Aktivitas (Audit Trail)'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.activity_logs.partials.nav-tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<div class="stats-grid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(190px, 1fr)); gap:16px; margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-icon" style="background:#EFF6FF; color:#1D4ED8; border-color:#BFDBFE;">
            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-activity'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
        </div>
        <div>
            <div class="stat-value"><?php echo e(number_format($stats['total_activities'])); ?></div>
            <div class="stat-label">Total Aktivitas</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#ECFDF5; color:#047857; border-color:#A7F3D0;">
            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-calendar-check'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
        </div>
        <div>
            <div class="stat-value"><?php echo e(number_format($stats['today_activities'])); ?></div>
            <div class="stat-label">Aktivitas Hari Ini</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#F0FDFA; color:#0F766E; border-color:#99F6E4;">
            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-users'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
        </div>
        <div>
            <div class="stat-value"><?php echo e(number_format($stats['active_users'])); ?></div>
            <div class="stat-label">Pengguna Aktif (Online)</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#FFFBEB; color:#B45309; border-color:#FDE68A;">
            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-database'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
        </div>
        <div>
            <div class="stat-value"><?php echo e(number_format($stats['total_changes'])); ?></div>
            <div class="stat-label">Total Perubahan Data</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#FEF2F2; color:#B91C1C; border-color:#FECACA;">
            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-alert-triangle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
        </div>
        <div>
            <div class="stat-value"><?php echo e(number_format($stats['failed_activities'])); ?></div>
            <div class="stat-label">Total Aktivitas Gagal</div>
        </div>
    </div>
</div>


<div class="card">
    <div class="card-header" style="flex-direction:column; align-items:stretch; gap:14px;">
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
            <div>
                <h2 class="card-title">Catatan Aktivitas Sistem</h2>
                <p style="font-size:12.5px; color:var(--text-secondary); margin-top:2px;">
                    Seluruh waktu ditampilkan dalam zona waktu <strong>Asia/Makassar (WITA)</strong>. Log bersifat <em>append-only</em> dengan proteksi integritas SHA-256.
                </p>
            </div>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('export_activity_logs')): ?>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                <a href="<?php echo e(route('admin.activity-logs.export', array_merge(request()->query(), ['format' => 'excel']))); ?>"
                   onclick="return confirm('Ekspor data log aktivitas sesuai filter saat ini ke format Excel?')"
                   class="btn btn-secondary" style="display:inline-flex; align-items:center; gap:6px; font-size:12.5px;">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-file-spreadsheet'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                    Excel
                </a>
                <a href="<?php echo e(route('admin.activity-logs.export', array_merge(request()->query(), ['format' => 'csv']))); ?>"
                   onclick="return confirm('Ekspor data log aktivitas sesuai filter saat ini ke format CSV?')"
                   class="btn btn-secondary" style="display:inline-flex; align-items:center; gap:6px; font-size:12.5px;">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-file-text'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                    CSV
                </a>
                <a href="<?php echo e(route('admin.activity-logs.export', array_merge(request()->query(), ['format' => 'pdf']))); ?>"
                   onclick="return confirm('Ekspor data log aktivitas sesuai filter saat ini ke format PDF?')"
                   class="btn btn-primary" style="display:inline-flex; align-items:center; gap:6px; font-size:12.5px;">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-download'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                    PDF
                </a>
            </div>
            <?php endif; ?>
        </div>

        <form method="GET" action="<?php echo e(route('admin.activity-logs.index')); ?>"
              style="display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:10px; align-items:end; background:#F8FAFC; padding:12px; border-radius:10px; border:1px solid var(--border-color);">
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; color:var(--text-secondary); margin-bottom:4px;">Cari Pengguna / Deskripsi</label>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Nama, deskripsi, IP..." class="form-control">
            </div>

            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; color:var(--text-secondary); margin-bottom:4px;">Role</label>
                <select name="role" class="form-control">
                    <option value="">Semua Role</option>
                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($roleName); ?>" <?php echo e(request('role') === $roleName ? 'selected' : ''); ?>><?php echo e($roleName); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; color:var(--text-secondary); margin-bottom:4px;">Jenis Aktivitas</label>
                <select name="action" class="form-control">
                    <option value="">Semua Aktivitas</option>
                    <?php $__currentLoopData = $actions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($act); ?>" <?php echo e(request('action') === $act ? 'selected' : ''); ?>><?php echo e($act); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; color:var(--text-secondary); margin-bottom:4px;">Modul</label>
                <select name="module" class="form-control">
                    <option value="">Semua Modul</option>
                    <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($mod); ?>" <?php echo e(request('module') === $mod ? 'selected' : ''); ?>><?php echo e($mod); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; color:var(--text-secondary); margin-bottom:4px;">Status</label>
                <select name="status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="Success" <?php echo e(request('status') === 'Success' ? 'selected' : ''); ?>>Berhasil (Success)</option>
                    <option value="Failed" <?php echo e(request('status') === 'Failed' ? 'selected' : ''); ?>>Gagal (Failed)</option>
                </select>
            </div>

            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; color:var(--text-secondary); margin-bottom:4px;">Rentang Waktu</label>
                <select name="range" class="form-control">
                    <option value="">Semua Waktu</option>
                    <option value="today" <?php echo e(request('range') === 'today' ? 'selected' : ''); ?>>Hari Ini</option>
                    <option value="7days" <?php echo e(request('range') === '7days' ? 'selected' : ''); ?>>7 Hari Terakhir</option>
                    <option value="30days" <?php echo e(request('range') === '30days' ? 'selected' : ''); ?>>30 Hari Terakhir</option>
                    <option value="this_month" <?php echo e(request('range') === 'this_month' ? 'selected' : ''); ?>>Bulan Ini</option>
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
                <button type="submit" class="btn btn-primary" style="flex:1;">Filter</button>
                <?php if(request()->hasAny(['search','role','action','module','status','range','date_from','date_to','session_id'])): ?>
                    <a href="<?php echo e(route('admin.activity-logs.index')); ?>" class="btn btn-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    
    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu (WITA)</th>
                    <th>Pengguna</th>
                    <th>Role</th>
                    <th>Aktivitas</th>
                    <th>Modul</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $actionBadge = match($log->action) {
                            'CREATE', 'RESTORE' => 'badge-green',
                            'UPDATE', 'STATUS_CHANGE', 'PUBLISH', 'UNPUBLISH' => 'badge-blue',
                            'DELETE', 'FORCE_DELETE', 'LOGIN_FAILED', 'UNAUTHORIZED_ACCESS', 'UNAUTHENTICATED_ACCESS', 'SESSION_TERMINATED' => 'badge-red',
                            'PERMISSION_CHANGE', 'ROLE_CHANGE', 'PASSWORD_CHANGE', 'PASSWORD_RESET' => 'badge-yellow',
                            default => 'badge-gray',
                        };
                    ?>
                    <tr>
                        <td style="white-space:nowrap; font-size:12.5px; color:var(--text-secondary);">
                            <?php echo e($log->created_at ? $log->created_at->copy()->timezone('Asia/Makassar')->format('d M Y, H:i:s') : '-'); ?>

                        </td>
                        <td class="font-semibold"><?php echo e($log->username ?? 'Sistem'); ?></td>
                        <td>
                            <?php if($log->user_role): ?>
                                <span class="badge badge-gray" style="font-size:11px;"><?php echo e($log->user_role); ?></span>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge <?php echo e($actionBadge); ?>"><?php echo e($log->action); ?></span></td>
                        <td><span style="font-weight:500;"><?php echo e($log->module); ?></span></td>
                        <td style="max-width:340px; line-height:1.4;"><?php echo e(\Illuminate\Support\Str::limit($log->description, 110)); ?></td>
                        <td>
                            <?php if($log->status === 'Success'): ?>
                                <span class="badge badge-green">Berhasil</span>
                            <?php else: ?>
                                <span class="badge badge-red">Gagal</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:right;">
                            <button type="button"
                                    onclick="openAuditDetailModal(<?php echo e($log->id); ?>)"
                                    class="btn btn-secondary"
                                    style="padding:5px 10px; font-size:12px;">
                                Detail
                            </button>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" style="text-align:center; padding:36px; color:var(--text-secondary);">
                            Belum ada catatan aktivitas yang sesuai dengan filter.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="mobile-card-list">
        <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="mobile-data-card">
                <div class="mobile-card-header">
                    <div>
                        <div class="mobile-card-title"><?php echo e($log->username ?? 'Sistem'); ?></div>
                        <div style="font-size:11.5px; color:var(--text-secondary);"><?php echo e($log->created_at_wita); ?></div>
                    </div>
                    <span class="badge <?php echo e($log->status === 'Success' ? 'badge-green' : 'badge-red'); ?>">
                        <?php echo e($log->status === 'Success' ? 'Berhasil' : 'Gagal'); ?>

                    </span>
                </div>
                <div class="mobile-card-body">
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Aktivitas</span>
                        <span class="mobile-card-value"><?php echo e($log->action); ?></span>
                    </div>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Modul</span>
                        <span class="mobile-card-value"><?php echo e($log->module); ?></span>
                    </div>
                    <div style="padding-top:4px; font-size:12.5px; color:var(--text-primary);">
                        <?php echo e($log->description); ?>

                    </div>
                </div>
                <div class="mobile-card-actions">
                    <button type="button" onclick="openAuditDetailModal(<?php echo e($log->id); ?>)" class="btn btn-secondary">
                        Lihat Detail
                    </button>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="mobile-card-empty">Belum ada catatan aktivitas yang sesuai dengan filter.</div>
        <?php endif; ?>
    </div>

    <?php if($logs->hasPages()): ?>
        <div class="card-footer">
            <?php echo e($logs->links()); ?>

        </div>
    <?php endif; ?>
</div>


<div id="audit-detail-modal"
     style="display:none; position:fixed; inset:0; background:rgba(4,14,42,0.65); backdrop-filter:blur(3px); z-index:100; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; border-radius:14px; max-width:820px; width:100%; max-height:90vh; display:flex; flex-direction:column; overflow:hidden; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <div style="padding:16px 20px; border-bottom:1px solid var(--border-color); display:flex; align-items:center; justify-content:space-between; background:#F8FAFC;">
            <div>
                <h3 style="font-size:16px; font-weight:700; color:var(--navy-900);">Detail Aktivitas Sistem</h3>
                <div id="modal-subtitle" style="font-size:12px; color:var(--text-secondary); margin-top:2px;">Memuat data...</div>
            </div>
            <button type="button" onclick="closeAuditDetailModal()" style="background:none; border:none; font-size:22px; cursor:pointer; color:var(--text-secondary); line-height:1;">&times;</button>
        </div>

        <div id="modal-body-content" style="padding:20px; overflow-y:auto; flex:1; font-size:13px;">
            <div style="text-align:center; padding:32px; color:var(--text-secondary);">Memuat detail aktivitas...</div>
        </div>

        <div style="padding:12px 20px; border-top:1px solid var(--border-color); background:#F8FAFC; text-align:right;">
            <button type="button" onclick="closeAuditDetailModal()" class="btn btn-secondary">Tutup</button>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function openAuditDetailModal(logId) {
    const modal = document.getElementById('audit-detail-modal');
    const body = document.getElementById('modal-body-content');
    const subtitle = document.getElementById('modal-subtitle');

    modal.style.display = 'flex';
    subtitle.textContent = 'Log #' + logId;
    body.innerHTML = '<div style="text-align:center; padding:32px; color:#64748B;">Memuat detail aktivitas...</div>';

    fetch(`<?php echo e(url('admin/activity-logs')); ?>/${logId}`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        const statusBadge = data.status === 'Success'
            ? '<span class="badge badge-green">Berhasil</span>'
            : '<span class="badge badge-red">Gagal</span>';

        const integrityBadge = data.integrity_valid
            ? '<span class="badge badge-green">Hash Valid (Terverifikasi)</span>'
            : '<span class="badge badge-yellow">Hash Tidak Tersedia / Perlu Cek</span>';

        let diffHtml = '';
        if (data.diff_rows && data.diff_rows.length > 0) {
            const rows = data.diff_rows.map(row => {
                let rowBg = '';
                let badge = '';
                if (row.change_type === 'added') {
                    rowBg = 'background:#F0FDF4;';
                    badge = '<span class="badge badge-green" style="font-size:10px;">Ditambahkan</span>';
                } else if (row.change_type === 'removed') {
                    rowBg = 'background:#FEF2F2;';
                    badge = '<span class="badge badge-red" style="font-size:10px;">Dihapus</span>';
                } else if (row.change_type === 'updated') {
                    rowBg = 'background:#EFF6FF;';
                    badge = '<span class="badge badge-blue" style="font-size:10px;">Diubah</span>';
                }
                return `<tr style="${rowBg}">
                    <td style="padding:8px 10px; font-weight:600; border-bottom:1px solid #E2E8F0;">${escapeHtml(row.attribute)} ${badge}</td>
                    <td style="padding:8px 10px; color:#B91C1C; border-bottom:1px solid #E2E8F0; word-break:break-word;">${escapeHtml(row.old)}</td>
                    <td style="padding:8px 10px; color:#047857; border-bottom:1px solid #E2E8F0; word-break:break-word;">${escapeHtml(row.new)}</td>
                </tr>`;
            }).join('');

            diffHtml = `
                <h4 style="font-size:13.5px; font-weight:700; margin:18px 0 8px; color:#071A52;">Perbandingan Data (Before vs After)</h4>
                <div style="overflow-x:auto; border:1px solid #E2E8F0; border-radius:8px;">
                    <table style="width:100%; border-collapse:collapse; font-size:12.5px;">
                        <thead>
                            <tr style="background:#F8FAFC; text-align:left;">
                                <th style="padding:8px 10px; border-bottom:1px solid #E2E8F0;">Atribut</th>
                                <th style="padding:8px 10px; border-bottom:1px solid #E2E8F0;">Sebelum</th>
                                <th style="padding:8px 10px; border-bottom:1px solid #E2E8F0;">Sesudah</th>
                            </tr>
                        </thead>
                        <tbody>${rows}</tbody>
                    </table>
                </div>
            `;
        } else {
            diffHtml = `<p style="margin-top:16px; padding:12px; background:#F8FAFC; border-radius:8px; color:#64748B; font-size:12.5px;">Tidak ada perubahan atribut data yang tercatat pada aktivitas ini.</p>`;
        }

        body.innerHTML = `
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:12px; margin-bottom:16px;">
                <div style="padding:10px 12px; background:#F8FAFC; border-radius:8px; border:1px solid #E2E8F0;">
                    <div style="font-size:11px; color:#64748B;">Pengguna & Role</div>
                    <div style="font-weight:600; margin-top:2px;">${escapeHtml(data.username)}</div>
                    <div style="font-size:12px; color:#475569;">${escapeHtml(data.user_role)}</div>
                </div>
                <div style="padding:10px 12px; background:#F8FAFC; border-radius:8px; border:1px solid #E2E8F0;">
                    <div style="font-size:11px; color:#64748B;">Waktu (WITA) & Status</div>
                    <div style="font-weight:600; margin-top:2px;">${escapeHtml(data.created_at_wita)}</div>
                    <div style="margin-top:4px;">${statusBadge} ${integrityBadge}</div>
                </div>
                <div style="padding:10px 12px; background:#F8FAFC; border-radius:8px; border:1px solid #E2E8F0;">
                    <div style="font-size:11px; color:#64748B;">Modul & Aktivitas</div>
                    <div style="font-weight:600; margin-top:2px;">${escapeHtml(data.module)} — ${escapeHtml(data.action)}</div>
                    <div style="font-size:12px; color:#475569;">Objek: ${escapeHtml(data.subject_type)} (#${escapeHtml(data.subject_id)})</div>
                </div>
            </div>

            <div style="padding:12px; background:#EFF6FF; border:1px solid #BFDBFE; border-radius:8px; margin-bottom:14px;">
                <div style="font-size:11px; font-weight:600; color:#1E40AF;">Deskripsi Aktivitas</div>
                <div style="margin-top:3px; color:#1E293B;">${escapeHtml(data.description)}</div>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:10px; font-size:12px; color:#475569;">
                <div><strong>IP Address:</strong> ${escapeHtml(data.ip_address)}</div>
                <div><strong>Browser / OS:</strong> ${escapeHtml(data.browser)} / ${escapeHtml(data.os)}</div>
                <div><strong>Method:</strong> ${escapeHtml(data.request_method)}</div>
                <div><strong>Request ID:</strong> <code style="font-size:11px;">${escapeHtml(data.request_id)}</code></div>
                <div style="grid-column:1 / -1; word-break:break-all;"><strong>Endpoint / URL:</strong> ${escapeHtml(data.request_url)}</div>
            </div>

            ${diffHtml}
        `;
    })
    .catch(() => {
        body.innerHTML = '<div style="text-align:center; padding:24px; color:#DC2626;">Gagal memuat detail aktivitas.</div>';
    });
}

function closeAuditDetailModal() {
    document.getElementById('audit-detail-modal').style.display = 'none';
}

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/activity_logs/index.blade.php ENDPATH**/ ?>