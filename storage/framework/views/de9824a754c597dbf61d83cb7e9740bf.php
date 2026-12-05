<?php $__env->startSection('title', 'Edit Anggota'); ?>
<?php $__env->startSection('page_title', 'Edit Anggota'); ?>
<?php $__env->startSection('breadcrumb', 'Anggota / Edit'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width: 800px;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Edit: <?php echo e($member->name); ?></h2>
            <a href="<?php echo e(route('admin.members.index')); ?>" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('admin.members.update', $member)); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="division_id">Bidang COS (Divisi) <span class="text-sm" style="color: #EF4444;" id="division_asterisk">*</span></label>
                        <select name="division_id" id="division_id" class="form-control <?php echo e($errors->has('division_id') ? 'is-invalid' : ''); ?>">
                            <option value="">-- Pilih Bidang --</option>
                            <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $div): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($div->id); ?>" <?php echo e(old('division_id', $currentDivision) == $div->id ? 'selected' : ''); ?>><?php echo e($div->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div class="form-text">Wajib diisi jika Status Keanggotaan adalah <strong>Anggota Muda</strong>.</div>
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
                        <label class="form-label" for="angkatan">Tahun Angkatan</label>
                        <input id="angkatan" type="text" name="angkatan" value="<?php echo e(old('angkatan', $member->angkatan)); ?>"
                            class="form-control <?php echo e($errors->has('angkatan') ? 'is-invalid' : ''); ?>">
                        <?php $__errorArgs = ['angkatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="nta">Nomor Induk Anggota (NTA)</label>
                        <input id="nta" type="text" name="nta" value="<?php echo e(old('nta', $member->nta)); ?>"
                            class="form-control <?php echo e($errors->has('nta') ? 'is-invalid' : ''); ?>"
                            placeholder="Contoh: COS.UNITAMA.VII.001.2024-2025"
                            style="font-family: monospace;">
                        <div class="form-text">Hanya diisi untuk <strong>Anggota Tetap</strong>. Kosongkan jika Anggota Muda.</div>
                        <?php $__errorArgs = ['nta'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="generation">Angkatan UKM (Generasi ke-)</label>
                        <input id="generation" type="number" name="generation" value="<?php echo e(old('generation', $member->generation)); ?>"
                            class="form-control <?php echo e($errors->has('generation') ? 'is-invalid' : ''); ?>" placeholder="Contoh: 7" min="1">
                        <div class="form-text">Generasi ke-berapa di UKM. Informasi tambahan pada data anggota.</div>
                        <?php $__errorArgs = ['generation'];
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
                    <label class="form-label" for="name">Nama Lengkap <span class="text-sm" style="color: #EF4444;">*</span></label>
                    <input id="name" type="text" name="name" value="<?php echo e(old('name', $member->name)); ?>"
                        class="form-control <?php echo e($errors->has('name') ? 'is-invalid' : ''); ?>" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="email">Email Kontak</label>
                        <input id="email" type="email" name="email" value="<?php echo e(old('email', $member->email)); ?>"
                            class="form-control <?php echo e($errors->has('email') ? 'is-invalid' : ''); ?>">
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">Nomor HP</label>
                        <input id="phone" type="text" name="phone" value="<?php echo e(old('phone', $member->phone)); ?>"
                            class="form-control <?php echo e($errors->has('phone') ? 'is-invalid' : ''); ?>">
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="form-group" style="padding: 16px; background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: 10px; margin-top: 10px; margin-bottom: 24px;">
                    <label class="form-label" for="status_id">Status Keanggotaan <span class="text-sm" style="color: #EF4444;">*</span></label>
                    <select name="status_id" id="status_id" class="form-control <?php echo e($errors->has('status_id') ? 'is-invalid' : ''); ?>" required>
                        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($st->id); ?>" <?php echo e(old('status_id', $member->status_id) == $st->id ? 'selected' : ''); ?>><?php echo e($st->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['status_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <div style="margin-top: 16px;">
                        <label class="form-label" for="status_change_notes" style="font-weight:400; font-size:12px; color: var(--gray-500);">Catatan Perubahan Status (Opsional, diisi jika status diubah)</label>
                        <input type="text" name="status_change_notes" id="status_change_notes" value="<?php echo e(old('status_change_notes')); ?>" 
                            class="form-control" placeholder="Alasan perubahan...">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="user_id">Tautkan ke Akun Login (Opsional)</label>
                    <select name="user_id" id="user_id" class="form-control <?php echo e($errors->has('user_id') ? 'is-invalid' : ''); ?>">
                        <option value="">-- Tidak Ditautkan --</option>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($user->id); ?>" <?php echo e(old('user_id', $member->user_id) == $user->id ? 'selected' : ''); ?>><?php echo e($user->name); ?> (<?php echo e($user->email); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['user_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group" style="margin-top: 16px;">
                    <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                        <input type="checkbox" name="is_founder" value="1" <?php echo e(old('is_founder', $member->is_founder) ? 'checked' : ''); ?> style="accent-color: var(--blue-600); width:16px; height:16px;">
                        <span class="form-label" style="margin-bottom:0;">Tandai sebagai Pendiri (Founder)</span>
                    </label>
                </div>

                <hr style="border:0; border-top:1px solid var(--border-color); margin:32px 0;">

                <div class="form-group">
                    <label class="form-label" for="photo">Foto Profil (Biarkan kosong jika tidak diubah)</label>
                    <?php if($member->photo): ?>
                        <div style="margin-bottom:12px;">
                            <img src="<?php echo e(asset('images/' . $member->photo)); ?>" alt="Foto" style="width:80px; height:80px; object-fit:cover; border-radius:10px; border: 1px solid var(--gray-200);">
                        </div>
                    <?php endif; ?>
                    <input id="photo" type="file" name="photo" accept="image/*" class="form-control <?php echo e($errors->has('photo') ? 'is-invalid' : ''); ?>" style="padding: 6px 12px;">
                    <?php $__errorArgs = ['photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="bio">Biografi Singkat</label>
                    <textarea id="bio" name="bio" rows="3" class="form-control <?php echo e($errors->has('bio') ? 'is-invalid' : ''); ?>"><?php echo e(old('bio', $member->bio)); ?></textarea>
                    <?php $__errorArgs = ['bio'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="flex gap-3" style="margin-top:32px;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="<?php echo e(route('admin.members.index')); ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status_id');
        const asterisk = document.getElementById('division_asterisk');

        function updateAsterisk() {
            if (statusSelect.value === '1') {
                asterisk.style.display = 'inline';
            } else {
                asterisk.style.display = 'none';
            }
        }

        statusSelect.addEventListener('change', updateAsterisk);
        updateAsterisk(); // initial check
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/members/edit.blade.php ENDPATH**/ ?>