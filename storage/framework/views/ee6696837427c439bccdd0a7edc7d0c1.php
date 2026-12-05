

<?php $__env->startSection('title', 'Edit Kegiatan'); ?>
<?php $__env->startSection('page_title', 'Edit Kegiatan'); ?>
<?php $__env->startSection('breadcrumb', 'Divisi / Kegiatan / Edit'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width: 800px;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Edit Kegiatan: <?php echo e($activity->title); ?></h2>
            <a href="<?php echo e(route('admin.activities.index')); ?>" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('admin.activities.update', $activity)); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

                <div class="grid-2" style="gap: 20px;">
                    <div class="form-group">
                        <label class="form-label" for="division_id">Divisi</label>
                        <select id="division_id" name="division_id" class="form-control <?php echo e($errors->has('division_id') ? 'is-invalid' : ''); ?>">
                            <?php if(request()->attributes->get('scoped_division_id') == null): ?>
                                <option value="">-- Lintas Divisi / Umum --</option>
                            <?php endif; ?>
                            <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $division): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($division->id); ?>" <?php echo e(old('division_id', $activity->division_id) == $division->id ? 'selected' : ''); ?>>
                                    <?php echo e($division->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['division_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="program_id">Program Kerja Terkait (Opsional)</label>
                        <select id="program_id" name="program_id" class="form-control <?php echo e($errors->has('program_id') ? 'is-invalid' : ''); ?>">
                            <option value="">-- Tidak ada --</option>
                            <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($program->id); ?>" <?php echo e(old('program_id', $activity->program_id) == $program->id ? 'selected' : ''); ?>>
                                    <?php echo e($program->title); ?> (<?php echo e($program->division->name ?? 'Lintas'); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['program_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="title">Judul Kegiatan <span style="color:#EF4444;">*</span></label>
                    <input id="title" type="text" name="title" value="<?php echo e(old('title', $activity->title)); ?>"
                        class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>" required>
                    <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Deskripsi Singkat</label>
                    <textarea id="description" name="description" rows="2"
                        class="form-control <?php echo e($errors->has('description') ? 'is-invalid' : ''); ?>"><?php echo e(old('description', $activity->description)); ?></textarea>
                    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="content">Konten / Detail Lengkap</label>
                    <textarea id="content" name="content" rows="6"
                        class="form-control <?php echo e($errors->has('content') ? 'is-invalid' : ''); ?>"><?php echo e(old('content', $activity->content)); ?></textarea>
                    <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="grid-2" style="gap: 20px;">
                    <div class="form-group">
                        <label class="form-label" for="start_date">Tanggal Mulai</label>
                        <input id="start_date" type="date" name="start_date" value="<?php echo e(old('start_date', $activity->start_date ? $activity->start_date->format('Y-m-d') : '')); ?>"
                            class="form-control <?php echo e($errors->has('start_date') ? 'is-invalid' : ''); ?>">
                        <?php $__errorArgs = ['start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="end_date">Tanggal Selesai (Opsional)</label>
                        <input id="end_date" type="date" name="end_date" value="<?php echo e(old('end_date', $activity->end_date ? $activity->end_date->format('Y-m-d') : '')); ?>"
                            class="form-control <?php echo e($errors->has('end_date') ? 'is-invalid' : ''); ?>">
                        <?php $__errorArgs = ['end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="location">Tempat / Lokasi</label>
                    <input id="location" type="text" name="location" value="<?php echo e(old('location', $activity->location)); ?>"
                        class="form-control <?php echo e($errors->has('location') ? 'is-invalid' : ''); ?>">
                    <?php $__errorArgs = ['location'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">Status <span style="color:#EF4444;">*</span></label>
                    <select id="status" name="status" class="form-control <?php echo e($errors->has('status') ? 'is-invalid' : ''); ?>" required>
                        <option value="draft" <?php echo e(old('status', $activity->status) === 'draft' ? 'selected' : ''); ?>>Draft</option>
                        <option value="published" <?php echo e(old('status', $activity->status) === 'published' ? 'selected' : ''); ?>>Dipublikasi</option>
                        <option value="completed" <?php echo e(old('status', $activity->status) === 'completed' ? 'selected' : ''); ?>>Selesai</option>
                    </select>
                    <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="thumbnail">Ubah Thumbnail (Gambar Utama)</label>
                    <?php if($activity->thumbnail): ?>
                        <div style="margin-bottom:10px;">
                            <img src="<?php echo e(asset('images/' . $activity->thumbnail)); ?>" style="max-width: 200px; border-radius:4px;">
                        </div>
                    <?php endif; ?>
                    <input id="thumbnail" type="file" name="thumbnail" accept="image/*"
                        class="form-control <?php echo e($errors->has('thumbnail') ? 'is-invalid' : ''); ?>">
                    <?php $__errorArgs = ['thumbnail'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="photos">Tambah Galeri Foto (Bisa pilih lebih dari satu)</label>
                    <input id="photos" type="file" name="photos[]" accept="image/*" multiple
                        class="form-control <?php echo e($errors->has('photos.*') ? 'is-invalid' : ''); ?>">
                    <?php $__errorArgs = ['photos.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div style="display:flex; gap:12px; margin-top:32px; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="<?php echo e(route('admin.activities.index')); ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <?php if($activity->photos->count() > 0): ?>
    <div class="card" style="margin-top: 24px;">
        <div class="card-header">
            <h2 class="card-title">Kelola Foto Galeri</h2>
        </div>
        <div class="card-body">
            <div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 16px;">
                <?php $__currentLoopData = $activity->photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="position:relative; border-radius:8px; overflow:hidden; border:1px solid var(--border-color);">
                        <img src="<?php echo e(asset('images/' . $photo->path)); ?>" style="width: 100%; aspect-ratio:1; object-fit:cover; display:block;">
                        <form action="<?php echo e(route('admin.activities.photos.destroy', $photo)); ?>" method="POST" style="position:absolute; top:4px; right:4px;">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm" style="padding:4px;" onclick="return confirm('Hapus foto ini?')">
                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-trash-2'); ?>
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
                            </button>
                        </form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/activities/edit.blade.php ENDPATH**/ ?>