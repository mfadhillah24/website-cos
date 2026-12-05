<?php $__env->startSection('title', 'Tambah Agenda Organisasi'); ?>
<?php $__env->startSection('page_title', 'Tambah Agenda Organisasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Tambah Agenda Organisasi</h2>
    </div>
    <div class="card-body">
        <form action="<?php echo e(route('admin.agendas.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="form-label">Judul <span style="color:red">*</span></label>
                <input type="text" name="title" value="<?php echo e(old('title')); ?>" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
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
                <label class="form-label">Tipe</label>
                <input type="text" name="type" value="<?php echo e(old('type')); ?>" class="form-control" placeholder="Contoh: Rapat, Kegiatan, Pelatihan">
            </div>

            <div class="grid-2" style="gap:16px;">
                <div class="form-group">
                    <label class="form-label">Tanggal Mulai <span style="color:red">*</span></label>
                    <input type="date" name="agenda_date" id="agenda_date" value="<?php echo e(old('agenda_date')); ?>" class="form-control <?php $__errorArgs = ['agenda_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <?php $__errorArgs = ['agenda_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Selesai <small style="color:var(--text-secondary)">(isi jika lebih dari 1 hari)</small></label>
                    <input type="date" name="end_date" id="end_date" value="<?php echo e(old('end_date')); ?>" class="form-control <?php $__errorArgs = ['end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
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

            
            <div id="time-fields" class="grid-2" style="gap:16px;">
                <div class="form-group">
                    <label class="form-label">Waktu Mulai</label>
                    <input type="time" name="start_time" id="start_time" value="<?php echo e(old('start_time')); ?>" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Waktu Selesai</label>
                    <input type="time" name="end_time" id="end_time" value="<?php echo e(old('end_time')); ?>" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Lokasi</label>
                <input type="text" name="location" value="<?php echo e(old('location')); ?>" class="form-control">
            </div>

            <div class="form-group">
                <label class="form-label">Penanggung Jawab (PIC)</label>
                <input type="text" name="pic" value="<?php echo e(old('pic')); ?>" class="form-control">
            </div>

            <div class="form-group">
                <label class="form-label">Peserta</label>
                <input type="text" name="participants" value="<?php echo e(old('participants')); ?>" class="form-control" placeholder="Contoh: Semua Pengurus">
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="4"><?php echo e(old('description')); ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="terjadwal" <?php echo e(old('status') == 'terjadwal' ? 'selected' : ''); ?>>Terjadwal</option>
                    <option value="berlangsung" <?php echo e(old('status') == 'berlangsung' ? 'selected' : ''); ?>>Berlangsung</option>
                    <option value="selesai" <?php echo e(old('status') == 'selesai' ? 'selected' : ''); ?>>Selesai</option>
                    <option value="dibatalkan" <?php echo e(old('status') == 'dibatalkan' ? 'selected' : ''); ?>>Dibatalkan</option>
                </select>
            </div>

            <div style="margin-top:20px;">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?php echo e(route('admin.agendas.index')); ?>" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    const startDate = document.getElementById('agenda_date');
    const endDate   = document.getElementById('end_date');
    const timeBox   = document.getElementById('time-fields');

    function toggle() {
        const s = startDate.value;
        const e = endDate.value;
        const isMulti = e && e !== s && e > s;
        timeBox.style.display = isMulti ? 'none' : 'grid';
        if (isMulti) {
            document.getElementById('start_time').value = '';
            document.getElementById('end_time').value   = '';
        }
        // end_date min = start_date
        if (s) endDate.min = s;
    }

    startDate.addEventListener('change', toggle);
    endDate.addEventListener('change', toggle);
    toggle(); // init
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/agendas/create.blade.php ENDPATH**/ ?>