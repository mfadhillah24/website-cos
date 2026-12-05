<?php $__env->startSection('title', 'Buat RAB'); ?>
<?php $__env->startSection('page_title', 'Buat RAB'); ?>
<?php $__env->startSection('breadcrumb', 'Rencana Anggaran Biaya / Buat'); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* Hide number input spinners */
input[type=number].rab-input::-webkit-inner-spin-button,
input[type=number].rab-input::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
input[type=number].rab-input { -moz-appearance: textfield; }
/* Input focus ring */
.rab-input:focus { border-color: #1E88E5 !important; box-shadow: 0 0 0 3px rgba(30,136,229,.1); }
/* Row hover */
#items-body tr:hover { background: #fafbfd; }
</style>
<?php $__env->stopPush(); ?>


<?php $__env->startSection('content'); ?>

<form method="POST" action="<?php echo e(route('admin.rabs.store')); ?>" id="rab-form">
<?php echo csrf_field(); ?>

<div class="grid-2" style="align-items:start;gap:24px;">
    
    <div class="card">
        <div class="card-header"><span class="card-title">Informasi RAB</span></div>
        <div class="card-body">

            <div class="form-group">
                <label class="form-label">Nama Kegiatan <span style="color:#EF4444;">*</span></label>
                <input type="text" name="activity_name" class="form-control <?php $__errorArgs = ['activity_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('activity_name')); ?>" placeholder="Contoh: Diklat IT XV" required>
                <?php $__errorArgs = ['activity_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label class="form-label">Periode <span style="color:#EF4444;">*</span></label>
                <select name="period_id" class="form-control <?php $__errorArgs = ['period_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <option value="">— Pilih Periode —</option>
                    <?php $__currentLoopData = $periods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $period): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($period->id); ?>" <?php echo e(old('period_id') == $period->id ? 'selected' : ''); ?>><?php echo e($period->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['period_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label class="form-label">Tanggal <span style="color:#EF4444;">*</span></label>
                <input type="date" name="date" class="form-control <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('date', date('Y-m-d'))); ?>" required>
                <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label class="form-label">Penanggung Jawab <span style="color:#EF4444;">*</span></label>
                <input type="text" name="pic_name" class="form-control <?php $__errorArgs = ['pic_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('pic_name')); ?>" placeholder="Masukkan nama penanggung jawab" required>
                <?php $__errorArgs = ['pic_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label class="form-label">Jabatan Penanggung Jawab <span style="color:#EF4444;">*</span></label>
                <input type="text" name="pic_position" class="form-control <?php $__errorArgs = ['pic_position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('pic_position')); ?>" placeholder="Contoh: Ketua Panitia" required>
                <?php $__errorArgs = ['pic_position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label">Keterangan</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Keterangan tambahan..."><?php echo e(old('description')); ?></textarea>
            </div>

        </div>
    </div>

    
    <div class="card">
        <div class="card-header" style="padding:16px 24px;">
            <span class="card-title">Rincian Anggaran</span>
            <button type="button" onclick="addRow()" class="btn btn-sm btn-secondary">
                <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Item
            </button>
        </div>
        <div class="card-body" style="padding:0;">
            <div style="overflow-x:auto;">
                <table id="items-table" style="width:100%;border-collapse:collapse;table-layout:fixed;min-width:680px;">
                    <colgroup>
                        <col style="width:4%;">
                        <col style="width:30%;">
                        <col style="width:9%;">
                        <col style="width:10%;">
                        <col style="width:20%;">
                        <col style="width:21%;">
                        <col style="width:6%;">
                    </colgroup>
                    <thead>
                        <tr style="background:var(--gray-50);">
                            <th style="padding:10px 8px;font-size:11px;font-weight:600;color:var(--gray-500);text-align:center;border-bottom:1px solid var(--border-color);">#</th>
                            <th style="padding:10px 12px;font-size:11px;font-weight:600;color:var(--gray-500);border-bottom:1px solid var(--border-color);">Uraian</th>
                            <th style="padding:10px 8px;font-size:11px;font-weight:600;color:var(--gray-500);text-align:center;border-bottom:1px solid var(--border-color);">Volume</th>
                            <th style="padding:10px 8px;font-size:11px;font-weight:600;color:var(--gray-500);text-align:center;border-bottom:1px solid var(--border-color);">Satuan</th>
                            <th style="padding:10px 12px;font-size:11px;font-weight:600;color:var(--gray-500);text-align:right;border-bottom:1px solid var(--border-color);">Harga Satuan (Rp)</th>
                            <th style="padding:10px 12px;font-size:11px;font-weight:600;color:var(--gray-500);text-align:right;border-bottom:1px solid var(--border-color);">Subtotal</th>
                            <th style="padding:10px 8px;border-bottom:1px solid var(--border-color);"></th>
                        </tr>
                    </thead>
                    <tbody id="items-body">
                        
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer" style="display:flex;justify-content:space-between;align-items:center;padding:14px 24px;">
            <span style="font-size:13px;color:var(--text-secondary);font-weight:500;">Total Anggaran</span>
            <span id="grand-total" style="font-size:20px;font-weight:700;color:var(--navy-900);">Rp 0</span>
        </div>
    </div>
</div>

<?php if($errors->has('items') || $errors->has('items.*')): ?>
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
    Pastikan semua item telah diisi dengan benar dan minimal terdapat 1 item.
</div>
<?php endif; ?>

<div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px;">
    <a href="<?php echo e(route('admin.rabs.index')); ?>" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan RAB</button>
</div>

</form>

<?php $__env->startPush('scripts'); ?>
<script>
let rowIndex = 0;

function formatRupiah(number) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
}

function updateSubtotal(row) {
    const qty = parseFloat(row.querySelector('.qty').value) || 0;
    const price = parseFloat(row.querySelector('.price').value) || 0;
    const subtotal = qty * price;
    row.querySelector('.subtotal-display').textContent = formatRupiah(subtotal);
    row.querySelector('.subtotal-input').value = subtotal;
    updateGrandTotal();
}

function updateGrandTotal() {
    let total = 0;
    document.querySelectorAll('.subtotal-input').forEach(function(el) {
        total += parseFloat(el.value) || 0;
    });
    document.getElementById('grand-total').textContent = formatRupiah(total);
}

function addRow(desc='', qty='', unit='', price='') {
    const tbody = document.getElementById('items-body');
    const tr = document.createElement('tr');
    tr.dataset.index = rowIndex;
    const inputStyle = 'width:100%;height:40px;padding:8px 10px;background:#fff;border:1px solid var(--gray-300);border-radius:6px;font-size:13px;font-family:Inter,sans-serif;outline:none;transition:border-color .2s;box-sizing:border-box;';
    const numInputStyle = inputStyle + 'text-align:right;-moz-appearance:textfield;';
    const centerInputStyle = inputStyle + 'text-align:center;';
    tr.innerHTML = `
        <td style="padding:10px 8px;text-align:center;color:var(--gray-400);font-size:12px;font-weight:600;vertical-align:middle;border-bottom:1px solid var(--border-color);">${tbody.children.length + 1}</td>
        <td style="padding:8px 12px;vertical-align:middle;border-bottom:1px solid var(--border-color);">
            <input type="text" name="items[${rowIndex}][description]" class="rab-input" style="${inputStyle}" placeholder="Uraian Barang..." value="${desc}" required>
        </td>
        <td style="padding:8px 6px;vertical-align:middle;border-bottom:1px solid var(--border-color);">
            <input type="number" name="items[${rowIndex}][quantity]" class="rab-input qty" style="${centerInputStyle}" placeholder="0" min="1" step="any" value="${qty}" required>
        </td>
        <td style="padding:8px 6px;vertical-align:middle;border-bottom:1px solid var(--border-color);">
            <input type="text" name="items[${rowIndex}][unit]" class="rab-input" style="${centerInputStyle}" placeholder="pcs" value="${unit}" required>
        </td>
        <td style="padding:8px 10px;vertical-align:middle;border-bottom:1px solid var(--border-color);">
            <input type="number" name="items[${rowIndex}][unit_price]" class="rab-input price" style="${numInputStyle}" placeholder="0" min="0" step="any" value="${price}" required>
        </td>
        <td style="padding:8px 12px;text-align:right;vertical-align:middle;border-bottom:1px solid var(--border-color);white-space:nowrap;">
            <span class="subtotal-display" style="font-size:13px;font-weight:600;color:var(--navy-900);">Rp 0</span>
            <input type="hidden" name="items[${rowIndex}][subtotal]" class="subtotal-input" value="0">
        </td>
        <td style="padding:8px;text-align:center;vertical-align:middle;border-bottom:1px solid var(--border-color);">
            <button type="button" onclick="removeRow(this)" title="Hapus item"
                style="background:none;border:1px solid transparent;border-radius:6px;cursor:pointer;color:var(--gray-400);width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;transition:all .2s;"
                onmouseenter="this.style.background='#FEF2F2';this.style.color='#DC2626';this.style.borderColor='#FECACA';"
                onmouseleave="this.style.background='none';this.style.color='var(--gray-400)';this.style.borderColor='transparent';">
                <svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;stroke-width:2;fill:none;"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
            </button>
        </td>`;
    tbody.appendChild(tr);
    rowIndex++;

    if (qty && price) updateSubtotal(tr);
    reNumberRows();
}

// Event delegation: satu listener di tbody menangani semua row
document.getElementById('items-body').addEventListener('input', function(e) {
    if (e.target.matches('.qty, .price')) {
        updateSubtotal(e.target.closest('tr'));
    }
});

function removeRow(btn) {
    btn.closest('tr').remove();
    reNumberRows();
    updateGrandTotal();
}

function reNumberRows() {
    const rows = document.querySelectorAll('#items-body tr');
    rows.forEach(function(row, i) {
        row.cells[0].textContent = i + 1;
    });
}

// Add initial empty row
addRow();

// Restore old values if validation failed
<?php if(old('items')): ?>
document.getElementById('items-body').innerHTML = '';
rowIndex = 0;
<?php $__currentLoopData = old('items'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
addRow('<?php echo e($item["description"] ?? ""); ?>', '<?php echo e($item["quantity"] ?? ""); ?>', '<?php echo e($item["unit"] ?? ""); ?>', '<?php echo e($item["unit_price"] ?? ""); ?>');
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/rabs/create.blade.php ENDPATH**/ ?>