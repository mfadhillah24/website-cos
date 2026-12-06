<?php $__env->startSection('title', 'Kategori Artikel'); ?>
<?php $__env->startSection('page_title', 'Kategori Artikel'); ?>
<?php $__env->startSection('breadcrumb', 'Publikasi / Kategori Artikel'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Kategori</h2>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_news')): ?>
        <a href="<?php echo e(route('admin.article-categories.create')); ?>" class="btn btn-primary">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Kategori
        </a>
        <?php endif; ?>
    </div>

    <div class="desktop-table-view table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Deskripsi</th>
                    <th>Jml Artikel</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="font-semibold"><?php echo e($category->name); ?></td>
                        <td class="text-muted text-sm"><?php echo e($category->slug); ?></td>
                        <td class="text-sm"><?php echo e(Str::limit($category->description, 50, '...')); ?></td>
                        <td><span class="badge badge-blue"><?php echo e($category->articles_count); ?></span></td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_news')): ?>
                                <a href="<?php echo e(route('admin.article-categories.edit', $category)); ?>" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="<?php echo e(route('admin.article-categories.destroy', $category)); ?>" style="display:inline;">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding:40px;" class="text-muted">
                            Belum ada kategori artikel.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="mobile-card-list">
        <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="mobile-data-card">
                <div class="mobile-card-header">
                    <div>
                        <div class="mobile-card-title"><?php echo e($category->name); ?></div>
                        <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;"><?php echo e($category->slug); ?></div>
                    </div>
                    <div>
                        <span class="badge badge-blue"><?php echo e($category->articles_count); ?> artikel</span>
                    </div>
                </div>
                <?php if($category->description): ?>
                <div class="mobile-card-body">
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Deskripsi</span>
                        <span class="mobile-card-value"><?php echo e($category->description); ?></span>
                    </div>
                </div>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_news')): ?>
                <div class="mobile-card-actions">
                    <a href="<?php echo e(route('admin.article-categories.edit', $category)); ?>" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;">Edit</a>
                    <form method="POST" action="<?php echo e(route('admin.article-categories.destroy', $category)); ?>" style="display:inline-flex;">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="mobile-card-empty">
                Belum ada kategori artikel.
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/article_categories/index.blade.php ENDPATH**/ ?>