<?php $__env->startSection('title', $article->title); ?>
<?php $__env->startSection('page_title', 'Detail Artikel'); ?>
<?php $__env->startSection('breadcrumb', 'Publikasi / Artikel / ' . $article->title); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width: 800px;">
    <div class="card">
        <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div style="min-width:0;flex:1;">
                <h2 class="card-title" style="word-break:break-word;"><?php echo e($article->title); ?></h2>
                <div class="text-xs text-muted" style="margin-top: 4px;">
                    Oleh: <?php echo e($article->author->name ?? 'Sistem'); ?> · Kategori: <?php echo e($article->category->name); ?>

                </div>
            </div>
            <div class="flex gap-2" style="flex-wrap:wrap;">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_news')): ?>
                <a href="<?php echo e(route('admin.articles.edit', $article)); ?>" class="btn btn-secondary btn-sm">Edit</a>
                <?php endif; ?>
                <a href="<?php echo e(route('admin.articles.index')); ?>" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>
        <div class="card-body">
            <?php if($article->thumbnail): ?>
                <div style="margin-bottom: 24px;">
                    <img src="<?php echo e(asset('images/' . $article->thumbnail)); ?>" style="width: 100%; border-radius: 8px;">
                </div>
            <?php endif; ?>

            <div style="margin-bottom: 24px; padding-bottom: 24px; border-bottom: 1px solid var(--border-color);">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div style="display:flex; gap:12px;">
                        <?php if($article->status === 'published'): ?>
                            <span class="badge badge-green">Dipublikasi pada <?php echo e($article->published_at ? $article->published_at->format('d M Y, H:i') : '-'); ?></span>
                        <?php else: ?>
                            <span class="badge badge-gray">Draft</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if($article->excerpt): ?>
                <div style="font-weight: 500; font-size: 16px; line-height: 1.5; margin-bottom: 24px; color: var(--text-color);">
                    <?php echo e($article->excerpt); ?>

                </div>
            <?php endif; ?>

            <div class="article-content" style="line-height: 1.8;">
                <?php echo $article->content; ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/articles/show.blade.php ENDPATH**/ ?>