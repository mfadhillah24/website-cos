    

<?php $__env->startSection('title', 'Pendaftaran Anggota'); ?>
<?php $__env->startSection('description', 'Formulir pendaftaran anggota baru UKM-IT Cyber Open Source.'); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginalcff4b2e27eeeeb606552fddd9b681bca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcff4b2e27eeeeb606552fddd9b681bca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cos-page-header','data' => ['align' => 'center','eyebrow' => 'Bergabung Bersama Kami','titleNavy' => 'Pendaftaran Anggota','titleBlue' => 'UKM-IT COS','description' => 'Isi formulir di bawah ini dengan data yang valid untuk mendaftar sebagai calon anggota UKM-IT COS.','shapeVariant' => 'auth']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cos-page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center','eyebrow' => 'Bergabung Bersama Kami','titleNavy' => 'Pendaftaran Anggota','titleBlue' => 'UKM-IT COS','description' => 'Isi formulir di bawah ini dengan data yang valid untuk mendaftar sebagai calon anggota UKM-IT COS.','shapeVariant' => 'auth']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcff4b2e27eeeeb606552fddd9b681bca)): ?>
<?php $attributes = $__attributesOriginalcff4b2e27eeeeb606552fddd9b681bca; ?>
<?php unset($__attributesOriginalcff4b2e27eeeeb606552fddd9b681bca); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcff4b2e27eeeeb606552fddd9b681bca)): ?>
<?php $component = $__componentOriginalcff4b2e27eeeeb606552fddd9b681bca; ?>
<?php unset($__componentOriginalcff4b2e27eeeeb606552fddd9b681bca); ?>
<?php endif; ?>

<section class="section-spacing relative overflow-hidden">
    
    <?php if (isset($component)) { $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cos-shapes','data' => ['variant' => 'auth']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cos-shapes'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'auth']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $attributes = $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $component = $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>

    <div class="section-container relative z-10">
        <div class="max-w-4xl mx-auto">
            <div class="ui-card p-6 md:p-10 shadow-md border-t-4 border-t-secondary-blue">
                <form action="<?php echo e(route('register.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-8">
                    <?php echo csrf_field(); ?>
                    
                    
                    <div>
                        <?php if (isset($component)) { $__componentOriginal9e0090762a337718f5f99ca099ef30e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9e0090762a337718f5f99ca099ef30e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.section','data' => ['title' => 'Informasi Dasar Calon Anggota','description' => 'Lengkapi biodata diri Anda sesuai kartu identitas yang berlaku.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Informasi Dasar Calon Anggota','description' => 'Lengkapi biodata diri Anda sesuai kartu identitas yang berlaku.']); ?>
                             <?php $__env->slot('icon', null, []); ?> 
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                             <?php $__env->endSlot(); ?>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9e0090762a337718f5f99ca099ef30e9)): ?>
<?php $attributes = $__attributesOriginal9e0090762a337718f5f99ca099ef30e9; ?>
<?php unset($__attributesOriginal9e0090762a337718f5f99ca099ef30e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9e0090762a337718f5f99ca099ef30e9)): ?>
<?php $component = $__componentOriginal9e0090762a337718f5f99ca099ef30e9; ?>
<?php unset($__componentOriginal9e0090762a337718f5f99ca099ef30e9); ?>
<?php endif; ?>

                        <div class="cos-form-grid">
                            <div>
                                <label for="name" class="form-label cos-form-label">Nama Lengkap <span class="cos-required">*</span></label>
                                <input type="text" name="name" id="name" class="cos-form-input ui-input" placeholder="Masukkan nama lengkap Anda" value="<?php echo e(old('name')); ?>" required>
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="invalid-feedback cos-form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label for="nim" class="form-label cos-form-label">NIM (Nomor Induk Mahasiswa) <span class="cos-required">*</span></label>
                                <input type="text" name="nim" id="nim" class="cos-form-input ui-input" placeholder="Misal: 202100123" value="<?php echo e(old('nim')); ?>" required>
                                <?php $__errorArgs = ['nim'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="invalid-feedback cos-form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label for="email" class="form-label cos-form-label">Alamat Email <span class="cos-required">*</span></label>
                                <input type="email" name="email" id="email" class="cos-form-input ui-input" placeholder="contoh@email.com" value="<?php echo e(old('email')); ?>" required>
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="invalid-feedback cos-form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label for="phone" class="form-label cos-form-label">Nomor WhatsApp <span class="cos-required">*</span></label>
                                <input type="text" name="phone" id="phone" class="cos-form-input ui-input" placeholder="Misal: 08123456789" value="<?php echo e(old('phone')); ?>" required>
                                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="invalid-feedback cos-form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label for="birth_place" class="form-label cos-form-label">Tempat Lahir <span class="cos-required">*</span></label>
                                <input type="text" name="birth_place" id="birth_place" class="cos-form-input ui-input" placeholder="Tempat Lahir" value="<?php echo e(old('birth_place')); ?>" required>
                                <?php $__errorArgs = ['birth_place'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="invalid-feedback cos-form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label for="birth_date" class="form-label cos-form-label">Tanggal Lahir <span class="cos-required">*</span></label>
                                <input type="date" name="birth_date" id="birth_date" class="cos-form-input ui-input" value="<?php echo e(old('birth_date')); ?>" required>
                                <?php $__errorArgs = ['birth_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="invalid-feedback cos-form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="cos-col-span-full">
                                <label for="address" class="form-label cos-form-label">Alamat Lengkap <span class="cos-required">*</span></label>
                                <textarea name="address" id="address" rows="3" class="cos-form-input ui-input" placeholder="Alamat domisili saat ini" required><?php echo e(old('address')); ?></textarea>
                                <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="invalid-feedback cos-form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>

                    
                    <div>
                        <?php if (isset($component)) { $__componentOriginal9e0090762a337718f5f99ca099ef30e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9e0090762a337718f5f99ca099ef30e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.section','data' => ['title' => 'Data Akademik & Pilihan Divisi','description' => 'Tentukan program studi dan minat divisi yang ingin Anda kembangkan di UKM-IT COS.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Data Akademik & Pilihan Divisi','description' => 'Tentukan program studi dan minat divisi yang ingin Anda kembangkan di UKM-IT COS.']); ?>
                             <?php $__env->slot('icon', null, []); ?> 
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                                </svg>
                             <?php $__env->endSlot(); ?>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9e0090762a337718f5f99ca099ef30e9)): ?>
<?php $attributes = $__attributesOriginal9e0090762a337718f5f99ca099ef30e9; ?>
<?php unset($__attributesOriginal9e0090762a337718f5f99ca099ef30e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9e0090762a337718f5f99ca099ef30e9)): ?>
<?php $component = $__componentOriginal9e0090762a337718f5f99ca099ef30e9; ?>
<?php unset($__componentOriginal9e0090762a337718f5f99ca099ef30e9); ?>
<?php endif; ?>

                        <div class="cos-form-grid">
                            <div>
                                <label for="study_program" class="form-label cos-form-label">Program Studi <span class="cos-required">*</span></label>
                                <select name="study_program" id="study_program" class="cos-form-input ui-input" required>
                                    <option value="">-- Pilih Program Studi --</option>
                                    <option value="Teknik Informatika" <?php echo e(old('study_program') == 'Teknik Informatika' ? 'selected' : ''); ?>>Teknik Informatika</option>
                                    <option value="Sistem Informasi" <?php echo e(old('study_program') == 'Sistem Informasi' ? 'selected' : ''); ?>>Sistem Informasi</option>
                                    <option value="Teknologi Informasi" <?php echo e(old('study_program') == 'Teknologi Informasi' ? 'selected' : ''); ?>>Teknologi Informasi</option>
                                    <option value="Pendidikan Teknologi Informasi" <?php echo e(old('study_program') == 'Pendidikan Teknologi Informasi' ? 'selected' : ''); ?>>Pendidikan Teknologi Informasi</option>
                                    <option value="Bisnis Digital" <?php echo e(old('study_program') == 'Bisnis Digital' ? 'selected' : ''); ?>>Bisnis Digital</option>
                                </select>
                                <?php $__errorArgs = ['study_program'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="invalid-feedback cos-form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label for="batch_year" class="form-label cos-form-label">Tahun Angkatan <span class="cos-required">*</span></label>
                                <input type="number" name="batch_year" id="batch_year" class="cos-form-input ui-input" placeholder="Misal: 2023" value="<?php echo e(old('batch_year')); ?>" required min="2000" max="<?php echo e(date('Y')); ?>">
                                <?php $__errorArgs = ['batch_year'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="invalid-feedback cos-form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="cos-col-span-full">
                                <label for="division_id" class="form-label cos-form-label">Pilih Divisi <span class="cos-required">*</span></label>
                                <select name="division_id" id="division_id" class="cos-form-input ui-input" required>
                                    <option value="">-- Pilih Divisi --</option>
                                    <?php $__currentLoopData = $divisions ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $div): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($div->id); ?>" <?php echo e(old('division_id') == $div->id ? 'selected' : ''); ?>><?php echo e($div->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['division_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="invalid-feedback cos-form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="cos-col-span-full">
                                <label for="reason" class="form-label cos-form-label">Alasan Bergabung <span class="cos-required">*</span></label>
                                <textarea name="reason" id="reason" rows="3" class="cos-form-input ui-input" placeholder="Ceritakan singkat alasan Anda ingin bergabung dengan UKM-IT COS" required><?php echo e(old('reason')); ?></textarea>
                                <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="invalid-feedback cos-form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-100 flex justify-end">
                        <button type="submit" class="cos-btn cos-btn-primary px-8 py-3 text-base w-full sm:w-auto">
                            Kirim Pendaftaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/public/register.blade.php ENDPATH**/ ?>