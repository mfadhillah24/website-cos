<?php $__env->startSection('title', 'Artikel & Berita'); ?>
<?php $__env->startSection('page_title', 'Artikel & Berita'); ?>
<?php $__env->startSection('breadcrumb', 'Publikasi / Artikel'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
        <h2 class="card-title">Daftar Artikel</h2>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_news')): ?>
        <a href="<?php echo e(route('admin.articles.create')); ?>" class="btn btn-primary">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tulis Artikel
        </a>
        <?php endif; ?>
    </div>

    
    <div class="table-wrap hidden md:block">
        <table>
            <thead>
                <tr>
                    <th style="min-width: 260px;">Judul Artikel</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal Publikasi</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="font-semibold text-gray-900"><?php echo e(Str::limit($article->title, 60)); ?></div>
                            <div class="text-xs text-muted" style="margin-top: 3px;">Oleh: <?php echo e($article->author->name ?? 'Sistem'); ?></div>
                        </td>
                        <td>
                            <span class="badge badge-gray"><?php echo e($article->category->name); ?></span>
                        </td>
                        <td>
                            <?php if($article->status === 'published'): ?>
                                <span class="badge badge-green">Dipublikasi</span>
                            <?php else: ?>
                                <span class="badge badge-gray">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="text-sm">
                                <?php echo e($article->published_at ? $article->published_at->format('d M Y, H:i') : '-'); ?>

                            </div>
                        </td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a href="<?php echo e(route('admin.articles.show', $article)); ?>" class="btn btn-secondary btn-sm">Lihat</a>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_news')): ?>
                                <a href="<?php echo e(route('admin.articles.edit', $article)); ?>" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="<?php echo e(route('admin.articles.destroy', $article)); ?>" style="display:inline;">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Hapus artikel ini?')">Hapus</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding:40px;" class="text-muted">
                            Belum ada artikel.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="block md:hidden">
        <?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="padding: 16px; border-bottom: 1px solid var(--border-color); display: flex; flex-direction: column; gap: 10px;">
                
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                    <span class="badge badge-gray" style="font-size: 11px;"><?php echo e($article->category->name); ?></span>
                    <?php if($article->status === 'published'): ?>
                        <span class="badge badge-green" style="font-size: 11px;">Dipublikasi</span>
                    <?php else: ?>
                        <span class="badge badge-gray" style="font-size: 11px;">Draft</span>
                    <?php endif; ?>
                </div>

                
                <div>
                    <h3 style="font-size: 14.5px; font-weight: 600; color: var(--text-primary); line-height: 1.4; margin-bottom: 4px;">
                        <?php echo e($article->title); ?>

                    </h3>
                    <div style="font-size: 12px; color: var(--text-secondary); display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <span>👤 <?php echo e($article->author->name ?? 'Sistem'); ?></span>
                        <span>📅 <?php echo e($article->published_at ? $article->published_at->format('d M Y, H:i') : 'Draft'); ?></span>
                    </div>
                </div>

                
                <div style="display: flex; gap: 8px; align-items: center; margin-top: 4px; padding-top: 10px; border-top: 1px dashed var(--gray-200);">
                    <a href="<?php echo e(route('admin.articles.show', $article)); ?>" class="btn btn-secondary btn-sm" style="flex: 1; justify-content: center;">
                        Lihat
                    </a>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_news')): ?>
                    <a href="<?php echo e(route('admin.articles.edit', $article)); ?>" class="btn btn-secondary btn-sm" style="flex: 1; justify-content: center;">
                        Edit
                    </a>
                    <form method="POST" action="<?php echo e(route('admin.articles.destroy', $article)); ?>" style="flex: 1; margin: 0;">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm" style="width: 100%; justify-content: center;"
                            onclick="return confirm('Hapus artikel ini?')">Hapus</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="text-align: center; padding: 36px 16px; color: var(--text-secondary); font-size: 13px;">
                Belum ada artikel.
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/articles/index.blade.php ENDPATH**/ ?>