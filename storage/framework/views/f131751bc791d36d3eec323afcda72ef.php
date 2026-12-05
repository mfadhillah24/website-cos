<?php $__env->startSection('title', 'Transaksi Keuangan'); ?>

<?php $__env->startSection('content'); ?>


<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:16px;">
    <div>
        <h1 style="font-size:22px;font-weight:700;color:var(--text-primary);">Transaksi Keuangan</h1>
        <p style="color:var(--text-secondary);font-size:13px;margin-top:4px;">
            <?php if($activePeriod): ?>
                Periode aktif: <strong><?php echo e($activePeriod->name); ?></strong>
            <?php else: ?>
                <span style="color:#EF4444;">Tidak ada periode aktif.</span>
            <?php endif; ?>
        </p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        
        <a href="<?php echo e(route('admin.finances.export-pdf', array_filter(['month' => $filterMonth, 'year' => $filterYear]))); ?>"
           class="btn btn-secondary" target="_blank">
            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-download'); ?>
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
            Export PDF
        </a>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_finance')): ?>
        <?php if($activePeriod): ?>
        <a href="<?php echo e(route('admin.finances.create')); ?>" class="btn btn-primary">
            <svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:currentColor;stroke-width:2;fill:none;"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Transaksi
        </a>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>


<?php if(session('success')): ?>
<div class="alert alert-success">
    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-check-circle'); ?>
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
    <?php echo e(session('success')); ?>

</div>
<?php endif; ?>
<?php if(session('error')): ?>
<div class="alert alert-error">
    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-circle'); ?>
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
    <?php echo e(session('error')); ?>

</div>
<?php endif; ?>


<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 24px;">
        <form method="GET" action="<?php echo e(route('admin.finances.index')); ?>" style="display:flex;align-items:flex-end;gap:12px;flex-wrap:wrap;">
            
            <div style="flex:1;min-width:180px;">
                <div style="font-size:11px;font-weight:600;color:var(--text-secondary);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Periode Laporan</div>
                <div style="font-size:14px;font-weight:700;color:var(--text-primary);">
                    <?php if($periodLabel !== 'Semua Periode'): ?>
                        <span style="color:#2563EB;"><?php echo e($periodLabel); ?></span>
                    <?php else: ?>
                        <span style="color:var(--text-secondary);">Semua Periode</span>
                    <?php endif; ?>
                </div>
            </div>

            
            <div style="display:flex;flex-direction:column;gap:4px;">
                <label for="filter-month" style="font-size:12px;font-weight:600;color:var(--text-secondary);">Bulan</label>
                <select id="filter-month" name="month"
                    style="padding:7px 10px;border:1px solid var(--border-color,#e2e8f0);border-radius:6px;font-size:13px;background:var(--bg-card,#fff);color:var(--text-primary);min-width:140px;cursor:pointer;">
                    <option value="">Semua Bulan</option>
                    <?php $__currentLoopData = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $nama): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($num); ?>" <?php echo e($filterMonth == $num ? 'selected' : ''); ?>><?php echo e($nama); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            
            <div style="display:flex;flex-direction:column;gap:4px;">
                <label for="filter-year" style="font-size:12px;font-weight:600;color:var(--text-secondary);">Tahun</label>
                <input id="filter-year" type="number" name="year"
                    value="<?php echo e($filterYear ?? date('Y')); ?>"
                    min="2000" max="2099" placeholder="Tahun"
                    style="padding:7px 10px;border:1px solid var(--border-color,#e2e8f0);border-radius:6px;font-size:13px;background:var(--bg-card,#fff);color:var(--text-primary);width:90px;text-align:center;">
            </div>

            
            <div style="display:flex;gap:8px;align-items:flex-end;">
                <button type="submit" class="btn btn-primary" style="padding:7px 16px;font-size:13px;">
                    <svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;stroke-width:2;fill:none;display:inline;vertical-align:middle;margin-right:4px;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Filter
                </button>
                <a href="<?php echo e(route('admin.finances.index')); ?>" class="btn btn-secondary" style="padding:7px 16px;font-size:13px;">
                    <svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;stroke-width:2;fill:none;display:inline;vertical-align:middle;margin-right:4px;"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.85"/></svg>
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>


<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_rab')): ?>
<div class="card" style="margin-bottom:20px;">
    <div class="card-header" style="padding:16px 24px;">
        <span class="card-title" style="font-size:14px;">
            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-file-text'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4','style' => 'display:inline;vertical-align:middle;margin-right:6px;']); ?>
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
            RAB Periode Ini
        </span>
        <a href="<?php echo e(route('admin.rabs.index')); ?>" style="font-size:12px;color:#2563EB;text-decoration:none;">Lihat Semua →</a>
    </div>
    <div class="card-body" style="padding:16px 24px;">
        <div class="stats-grid" style="gap:16px;">
            <div style="text-align:center;">
                <div style="font-size:24px;font-weight:700;color:var(--text-primary);"><?php echo e($rabCount); ?></div>
                <div style="font-size:12px;color:var(--text-secondary);">Total RAB</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:24px;font-weight:700;color:#D97706;"><?php echo e($rabDraftCount); ?></div>
                <div style="font-size:12px;color:var(--text-secondary);">Draft</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:24px;font-weight:700;color:#059669;"><?php echo e($rabFinalCount); ?></div>
                <div style="font-size:12px;color:var(--text-secondary);">Final</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:18px;font-weight:700;color:#1D4ED8;">Rp <?php echo e(number_format($rabTotalBudget, 0, ',', '.')); ?></div>
                <div style="font-size:12px;color:var(--text-secondary);">Total Anggaran</div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>


<div class="grid-3" style="margin-bottom:24px;">
    
    <div class="stat-card" style="border-left:4px solid #10B981;">
        <div class="stat-icon" style="background:#ECFDF5;border-color:#D1FAE5;">
            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-dollar-sign'); ?>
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
            <div class="stat-value" style="color:#065F46;">Rp <?php echo e(number_format($totalIncome, 0, ',', '.')); ?></div>
            <div class="stat-label">Total Pemasukan</div>
        </div>
    </div>
    
    <div class="stat-card" style="border-left:4px solid #EF4444;">
        <div class="stat-icon" style="background:#FEF2F2;border-color:#FECACA;">
            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-dollar-sign'); ?>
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
            <div class="stat-value" style="color:#991B1B;">Rp <?php echo e(number_format($totalExpense, 0, ',', '.')); ?></div>
            <div class="stat-label">Total Pengeluaran</div>
        </div>
    </div>
    
    <div class="stat-card" style="border-left:4px solid <?php echo e($balance >= 0 ? '#2563EB' : '#EF4444'); ?>;">
        <div class="stat-icon" style="background:#EFF6FF;border-color:#BFDBFE;">
            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-credit-card'); ?>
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
            <div class="stat-value" style="color:<?php echo e($balance >= 0 ? '#1D4ED8' : '#991B1B'); ?>;">
                Rp <?php echo e(number_format(abs($balance), 0, ',', '.')); ?>

            </div>
            <div class="stat-label">Saldo <?php echo e($balance < 0 ? '(Defisit)' : ''); ?></div>
        </div>
    </div>
</div>


<div class="card">
    <div class="card-header">
        <span class="card-title">
            Daftar Transaksi
            <?php if($periodLabel !== 'Semua Periode'): ?>
                <span style="font-size:12px;font-weight:500;color:#2563EB;margin-left:8px;background:#EFF6FF;padding:2px 8px;border-radius:10px;"><?php echo e($periodLabel); ?></span>
            <?php endif; ?>
        </span>
        <span style="font-size:13px;color:var(--text-secondary);"><?php echo e($finances->count()); ?> transaksi</span>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="desktop-table-view table-wrap">
            <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Tipe</th>
                    <th style="text-align:right;">Jumlah</th>
                    <th>Bukti</th>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_finance')): ?>
                    <th style="text-align:right;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $finances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $finance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td style="white-space:nowrap;color:var(--text-secondary);"><?php echo e($finance->date->format('d M Y')); ?></td>
                    <td style="font-weight:500;"><?php echo e($finance->description); ?></td>
                    <td style="color:var(--text-secondary);"><?php echo e($finance->category->name ?? '-'); ?></td>
                    <td>
                        <?php if($finance->type === 'income'): ?>
                            <span class="badge badge-green">Pemasukan</span>
                        <?php else: ?>
                            <span class="badge badge-red">Pengeluaran</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:right;font-weight:600;white-space:nowrap;color:<?php echo e($finance->type === 'income' ? '#065F46' : '#991B1B'); ?>;">
                        <?php echo e($finance->type === 'income' ? '+' : '-'); ?> Rp <?php echo e(number_format($finance->amount, 0, ',', '.')); ?>

                    </td>
                    <td>
                        <?php if($finance->receipt_path): ?>
                            <a href="<?php echo e(route('file.serve', $finance->receipt_path)); ?>" target="_blank" class="btn btn-sm btn-secondary" style="font-size:11px;">
                                Lihat
                            </a>
                        <?php else: ?>
                            <span style="color:var(--gray-400);font-size:12px;">-</span>
                        <?php endif; ?>
                    </td>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_finance')): ?>
                    <td style="text-align:right;">
                        <div style="display:flex;gap:8px;justify-content:flex-end;">
                            <a href="<?php echo e(route('admin.finances.edit', $finance)); ?>" class="btn btn-sm btn-secondary">Edit</a>
                            <form method="POST" action="<?php echo e(route('admin.finances.destroy', $finance)); ?>" onsubmit="return confirm('Hapus transaksi ini?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" style="text-align:center;padding:48px;color:var(--text-secondary);">
                        <?php if($periodLabel !== 'Semua Periode'): ?>
                            Tidak ada transaksi untuk periode <strong><?php echo e($periodLabel); ?></strong>.
                        <?php else: ?>
                            Belum ada transaksi untuk periode ini.
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>

        
        <div class="mobile-card-list">
            <?php $__empty_1 = true; $__currentLoopData = $finances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $finance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="mobile-data-card">
                    <div class="mobile-card-header">
                        <div>
                            <div class="mobile-card-title"><?php echo e($finance->description); ?></div>
                            <div style="font-size:12px; color:var(--text-secondary); margin-top:2px;">
                                <?php echo e($finance->date->format('d M Y')); ?> · <?php echo e($finance->category->name ?? 'Tanpa Kategori'); ?>

                            </div>
                        </div>
                        <div>
                            <?php if($finance->type === 'income'): ?>
                                <span class="badge badge-green">Pemasukan</span>
                            <?php else: ?>
                                <span class="badge badge-red">Pengeluaran</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="mobile-card-body">
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Nominal</span>
                            <span class="mobile-card-value" style="font-size:14px; font-weight:700; color:<?php echo e($finance->type === 'income' ? '#065F46' : '#991B1B'); ?>;">
                                <?php echo e($finance->type === 'income' ? '+' : '-'); ?> Rp <?php echo e(number_format($finance->amount, 0, ',', '.')); ?>

                            </span>
                        </div>
                        <?php if($finance->receipt_path): ?>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Bukti Transaksi</span>
                            <span class="mobile-card-value">
                                <a href="<?php echo e(route('file.serve', $finance->receipt_path)); ?>" target="_blank" class="btn btn-sm btn-secondary" style="font-size:11px; padding:2px 8px;">
                                    Lihat Bukti ↗
                                </a>
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_finance')): ?>
                    <div class="mobile-card-actions">
                        <a href="<?php echo e(route('admin.finances.edit', $finance)); ?>" class="btn btn-sm btn-secondary">Edit</a>
                        <form method="POST" action="<?php echo e(route('admin.finances.destroy', $finance)); ?>" onsubmit="return confirm('Hapus transaksi ini?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="mobile-card-empty">
                    <?php if($periodLabel !== 'Semua Periode'): ?>
                        Tidak ada transaksi untuk periode <strong><?php echo e($periodLabel); ?></strong>.
                    <?php else: ?>
                        Belum ada transaksi untuk periode ini.
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/finances/index.blade.php ENDPATH**/ ?>