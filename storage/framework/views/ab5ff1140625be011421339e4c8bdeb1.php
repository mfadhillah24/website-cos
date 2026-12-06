<?php
    $defaultCoverIndex = $defaultCoverIndex ?? '';
    $sectionTitle = $sectionTitle ?? 'Foto & Galeri Berita';
    $sectionSubtitle = $sectionSubtitle ?? 'Tambahkan banyak foto sekaligus (maks. 25 foto, 20 MB/foto). Anda bisa memilih satu foto untuk dijadikan Cover (Foto Utama).';
?>

<div class="form-group mt-4 p-4 border border-gray-200 rounded-xl bg-gray-50/70" id="gallery-uploader-box">
    <label class="form-label text-lg font-bold text-gray-900 mb-1" style="display:block;"><?php echo e($sectionTitle); ?></label>
    <p class="text-sm text-gray-500 mb-4" style="line-height:1.5;"><?php echo e($sectionSubtitle); ?></p>

    
    <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap; margin-bottom:16px;">
        <button type="button"
                id="btn-add-gallery-photos"
                onclick="document.getElementById('gallery_images_picker').click()"
                class="btn btn-primary"
                style="display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:10px 16px; min-width:155px; white-space:nowrap; flex-shrink:0; font-weight:600;">
            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-plus'); ?>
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
            <span id="btn-add-photos-label">Tambah Foto</span>
        </button>

        <div id="gallery-selection-info"
             style="font-size:13.5px; color:#475569; line-height:1.45; word-break:break-word; min-width:0;">
            Belum ada foto dipilih
        </div>

        <input type="file"
               id="gallery_images_picker"
               multiple
               accept="image/jpeg,image/png,image/webp,image/jpg"
               style="display:none;"
               onchange="handleGalleryFileSelection(this.files)">

        <input type="hidden" id="cover_image_index" name="cover_image_index" value="<?php echo e($defaultCoverIndex); ?>">
        <div id="uploaded-tokens-container"></div>
    </div>

    
    <div id="gallery-upload-status-panel"
         style="display:none; background:#FFFFFF; border:1px solid #BFDBFE; border-radius:10px; padding:12px 14px; margin-bottom:16px;">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; margin-bottom:8px;">
            <div style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; color:#1E40AF;" id="upload-status-title">
                Mengunggah foto ke galeri...
            </div>
            <button type="button"
                    id="btn-cancel-upload"
                    onclick="cancelActiveGalleryUpload()"
                    class="btn btn-secondary"
                    style="padding:4px 10px; font-size:12px; color:#DC2626; border-color:#FECACA;">
                Batalkan Upload
            </button>
        </div>

        <div style="width:100%; height:8px; background:#E2E8F0; border-radius:999px; overflow:hidden; margin-bottom:6px;">
            <div id="upload-progress-bar"
                 style="width:0%; height:100%; background:#1E88E5; border-radius:999px; transition:width 0.2s ease;"></div>
        </div>

        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; font-size:12px; color:#475569;">
            <span id="upload-progress-detail">0%</span>
            <span id="upload-counts-detail">Berhasil: 0 | Gagal: 0</span>
        </div>
    </div>

    
    <div id="gallery-upload-alerts" style="display:none; margin-bottom:16px;"></div>

    
    <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:10px; padding:14px 16px; margin-bottom:16px;">
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
            <div style="font-size:13px; font-weight:700; color:#0F1F4D;">Penyimpanan Galeri</div>
            <div style="font-size:13px; font-weight:600; color:#334155;" id="storage-usage-text">
                <?php echo e($storageStats['used_formatted']); ?> / <?php echo e($storageStats['target_formatted']); ?>

            </div>
        </div>

        <div style="width:100%; height:10px; background:#E2E8F0; border-radius:999px; overflow:hidden; margin-bottom:8px;">
            <div id="storage-progress-bar"
                 style="width:<?php echo e(min(100, max(0, $storageStats['percentage']))); ?>%; height:100%; background:<?php echo e($storageStats['percentage'] >= 90 ? '#DC2626' : ($storageStats['percentage'] >= 75 ? '#D97706' : '#1E88E5')); ?>; border-radius:999px; transition:width 0.3s ease;"></div>
        </div>

        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; font-size:12px; color:#64748B;">
            <span id="storage-percentage-text">
                Terpakai: <strong><?php echo e($storageStats['percentage_formatted']); ?></strong>
                &bull; Tersisa: <strong id="storage-remaining-text"><?php echo e($storageStats['remaining_formatted']); ?></strong>
                (<?php echo e(number_format($storageStats['total_files'])); ?> foto tersimpan)
            </span>
            <span id="storage-disk-note">
                <?php if($storageStats['is_disk_limited']): ?>
                    <span style="color:#B45309; font-weight:600;">
                        Catatan server: ruang disk tersedia <?php echo e($storageStats['disk_free_formatted']); ?>

                    </span>
                <?php else: ?>
                    Ruang disk server tersedia: <?php echo e($storageStats['disk_free_formatted']); ?>

                <?php endif; ?>
            </span>
        </div>
    </div>

    
    <div id="gallery-preview" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>

    <?php $__errorArgs = ['gallery_images'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-red-500 text-sm mt-2"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <?php $__errorArgs = ['gallery_images.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-red-500 text-sm mt-2"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <?php $__errorArgs = ['uploaded_gallery_tokens'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-red-500 text-sm mt-2"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
(function() {
    const MAX_FILES = 25;
    const MAX_FILE_BYTES = 20 * 1024 * 1024; // 20 MB
    const CHUNK_SIZE = 1024 * 1024; // 1 MB per chunk (aman untuk upload_max_filesize=2M & post_max_size=8M)
    const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];

    let uploadedItems = []; // { token, url, size, name, caption, uploadId }
    let storageStats = <?php echo json_encode($storageStats, 15, 512) ?>;
    let isUploading = false;
    let cancelRequested = false;
    let activeXhr = null;

    function formatBytesID(bytes) {
        if (!bytes || bytes <= 0) return '0 KB';
        const gb = 1073741824;
        const mb = 1048576;
        const kb = 1024;
        if (bytes >= gb) return (bytes / gb).toFixed(2).replace('.', ',') + ' GB';
        if (bytes >= mb) return (bytes / mb).toFixed(2).replace('.', ',') + ' MB';
        return Math.max(1, bytes / kb).toFixed(2).replace('.', ',') + ' KB';
    }

    function syncCaptionsFromDom() {
        const inputs = document.querySelectorAll('#gallery-preview input[name="gallery_captions[]"]');
        inputs.forEach((input, idx) => {
            if (uploadedItems[idx]) {
                uploadedItems[idx].caption = input.value;
            }
        });
    }

    function updateSelectionInfo() {
        const infoEl = document.getElementById('gallery-selection-info');
        if (!infoEl) return;

        if (uploadedItems.length === 0) {
            infoEl.innerHTML = '<span style="color:#64748B;">Belum ada foto dipilih</span>';
            return;
        }

        const totalBytes = uploadedItems.reduce((sum, item) => sum + (item.size || 0), 0);
        infoEl.innerHTML = `<strong style="color:#0F1F4D;">${uploadedItems.length} foto dipilih</strong> <span style="color:#475569;">(${formatBytesID(totalBytes)})</span>`;
    }

    window.renderStorageStats = function(stats) {
        if (!stats) return;
        storageStats = stats;

        const usageEl = document.getElementById('storage-usage-text');
        const barEl = document.getElementById('storage-progress-bar');
        const pctEl = document.getElementById('storage-percentage-text');

        if (usageEl) {
            usageEl.textContent = `${stats.used_formatted} / ${stats.target_formatted}`;
        }
        if (barEl) {
            const pct = Math.min(100, Math.max(0, Number(stats.percentage || 0)));
            barEl.style.width = pct + '%';
            barEl.style.background = pct >= 90 ? '#DC2626' : (pct >= 75 ? '#D97706' : '#1E88E5');
        }
        if (pctEl) {
            pctEl.innerHTML = `Terpakai: <strong>${stats.percentage_formatted}</strong> &bull; Tersisa: <strong id="storage-remaining-text">${stats.remaining_formatted}</strong> (${stats.total_files} foto tersimpan)`;
        }
    };

    window.refreshGalleryStorageStats = function() {
        fetch('<?php echo e(route("admin.articles.gallery.storage-stats")); ?>', {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(stats => window.renderStorageStats(stats))
        .catch(() => {});
    };

    function showGalleryAlerts(messages, type = 'error') {
        const box = document.getElementById('gallery-upload-alerts');
        if (!box) return;

        if (!messages || messages.length === 0) {
            box.style.display = 'none';
            box.innerHTML = '';
            return;
        }

        const isSuccess = type === 'success';
        const bg = isSuccess ? '#ECFDF5' : '#FEF2F2';
        const border = isSuccess ? '#A7F3D0' : '#FECACA';
        const color = isSuccess ? '#065F46' : '#991B1B';

        const listHtml = messages.map(m => `<li style="margin-left:16px;">${escapeHtmlGallery(m)}</li>`).join('');
        box.style.display = 'block';
        box.innerHTML = `
            <div style="background:${bg}; border:1px solid ${border}; color:${color}; border-radius:8px; padding:10px 14px; font-size:12.5px; line-height:1.5;">
                <ul style="margin:0; padding:0; list-style:disc;">${listHtml}</ul>
            </div>
        `;
    }

    function setUploadingState(uploading) {
        isUploading = uploading;
        const btnAdd = document.getElementById('btn-add-gallery-photos');
        const btnLabel = document.getElementById('btn-add-photos-label');
        const btnSubmit = document.getElementById('btnSubmit');

        if (btnAdd) {
            btnAdd.disabled = uploading;
            btnAdd.style.opacity = uploading ? '0.65' : '1';
            btnAdd.style.cursor = uploading ? 'not-allowed' : 'pointer';
        }
        if (btnLabel) {
            btnLabel.textContent = uploading ? 'Mengunggah...' : 'Tambah Foto';
        }
        if (btnSubmit) {
            btnSubmit.disabled = uploading;
        }
    }

    window.cancelActiveGalleryUpload = function() {
        cancelRequested = true;
        if (activeXhr) {
            activeXhr.abort();
        }
    };

    function uploadSingleFileChunked(file, onProgress) {
        return new Promise((resolve, reject) => {
            const uploadId = 'up_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10);
            const totalChunks = Math.max(1, Math.ceil(file.size / CHUNK_SIZE));
            let chunkIndex = 0;

            function sendNextChunk() {
                if (cancelRequested) {
                    cleanupTempOnServer(uploadId);
                    reject(new Error('Upload dibatalkan oleh pengguna.'));
                    return;
                }

                const start = chunkIndex * CHUNK_SIZE;
                const end = Math.min(file.size, start + CHUNK_SIZE);
                const blob = file.slice(start, end);

                const formData = new FormData();
                formData.append('upload_id', uploadId);
                formData.append('chunk_index', String(chunkIndex));
                formData.append('total_chunks', String(totalChunks));
                formData.append('total_size', String(file.size));
                formData.append('original_name', file.name);
                formData.append('chunk', blob, file.name + '.part');

                const xhr = new XMLHttpRequest();
                activeXhr = xhr;
                xhr.open('POST', '<?php echo e(route("admin.articles.gallery.upload-chunk")); ?>');
                xhr.setRequestHeader('X-CSRF-TOKEN', '<?php echo e(csrf_token()); ?>');
                xhr.setRequestHeader('Accept', 'application/json');

                xhr.upload.onprogress = function(e) {
                    if (e.lengthComputable) {
                        const uploadedSoFar = start + e.loaded;
                        const pct = Math.min(100, (uploadedSoFar / file.size) * 100);
                        onProgress(pct);
                    }
                };

                xhr.onload = function() {
                    activeXhr = null;
                    let json = {};
                    try {
                        json = JSON.parse(xhr.responseText || '{}');
                    } catch (e) {}

                    if (xhr.status >= 200 && xhr.status < 300) {
                        if (json.status === 'completed') {
                            onProgress(100);
                            resolve(json);
                            return;
                        }
                        chunkIndex++;
                        sendNextChunk();
                    } else {
                        cleanupTempOnServer(uploadId);
                        reject(new Error(json.message || `Gagal mengunggah ${file.name} (HTTP ${xhr.status}).`));
                    }
                };

                xhr.onerror = function() {
                    activeXhr = null;
                    cleanupTempOnServer(uploadId);
                    reject(new Error(`Gangguan koneksi saat mengunggah ${file.name}.`));
                };

                xhr.onabort = function() {
                    activeXhr = null;
                    cleanupTempOnServer(uploadId);
                    reject(new Error('Upload dibatalkan oleh pengguna.'));
                };

                xhr.send(formData);
            }

            sendNextChunk();
        });
    }

    function cleanupTempOnServer(uploadId, token = null) {
        fetch('<?php echo e(route("admin.articles.gallery.delete-temp")); ?>', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ upload_id: uploadId, token: token })
        })
        .then(r => r.json())
        .then(data => {
            if (data.storage_stats) {
                window.renderStorageStats(data.storage_stats);
            }
        })
        .catch(() => {});
    }

    window.handleGalleryFileSelection = async function(fileList) {
        const picker = document.getElementById('gallery_images_picker');
        const files = Array.from(fileList || []);
        if (picker) picker.value = '';
        if (files.length === 0 || isUploading) return;

        syncCaptionsFromDom();
        showGalleryAlerts([]);

        const errors = [];
        const validQueue = [];

        if (uploadedItems.length + files.length > MAX_FILES) {
            errors.push(`Maksimal ${MAX_FILES} foto per artikel. Saat ini sudah ada ${uploadedItems.length} foto.`);
        }

        const remainingAllowedCount = Math.max(0, MAX_FILES - uploadedItems.length);
        const filesToCheck = files.slice(0, remainingAllowedCount);

        let projectedAddedBytes = 0;
        for (const file of filesToCheck) {
            if (!ALLOWED_TYPES.includes(file.type)) {
                errors.push(`${file.name}: Format file tidak didukung (gunakan JPG, JPEG, PNG, atau WEBP).`);
                continue;
            }
            if (file.size > MAX_FILE_BYTES) {
                errors.push(`${file.name}: Ukuran (${formatBytesID(file.size)}) melebihi batas maksimal 20 MB per foto.`);
                continue;
            }
            if (storageStats && storageStats.effective_remaining_bytes !== undefined && (projectedAddedBytes + file.size) > storageStats.effective_remaining_bytes) {
                errors.push(`${file.name}: Kapasitas penyimpanan galeri tidak mencukupi.`);
                continue;
            }
            projectedAddedBytes += file.size;
            validQueue.push(file);
        }

        if (validQueue.length === 0) {
            if (errors.length > 0) showGalleryAlerts(errors, 'error');
            return;
        }

        cancelRequested = false;
        setUploadingState(true);

        const panel = document.getElementById('gallery-upload-status-panel');
        const statusTitle = document.getElementById('upload-status-title');
        const bar = document.getElementById('upload-progress-bar');
        const detail = document.getElementById('upload-progress-detail');
        const counts = document.getElementById('upload-counts-detail');
        const cancelBtn = document.getElementById('btn-cancel-upload');

        if (panel) panel.style.display = 'block';
        if (cancelBtn) cancelBtn.style.display = 'inline-flex';

        let successCount = 0;
        let failCount = errors.length;

        for (let i = 0; i < validQueue.length; i++) {
            if (cancelRequested) break;
            const file = validQueue[i];

            if (statusTitle) {
                statusTitle.textContent = `Mengunggah foto ${i + 1} dari ${validQueue.length}: ${file.name}`;
            }

            try {
                const res = await uploadSingleFileChunked(file, (filePct) => {
                    const overallPct = Math.round(((i + (filePct / 100)) / validQueue.length) * 100);
                    if (bar) bar.style.width = overallPct + '%';
                    if (detail) detail.textContent = `${overallPct}% (${file.name})`;
                });

                uploadedItems.push({
                    token: res.token,
                    url: res.url,
                    size: res.size,
                    name: res.original_name,
                    caption: '',
                });

                successCount++;
                if (res.storage_stats) {
                    window.renderStorageStats(res.storage_stats);
                }
                renderGalleryPreviews();
            } catch (err) {
                failCount++;
                errors.push(err.message || `Gagal mengunggah ${file.name}.`);
            }

            if (counts) {
                counts.textContent = `Berhasil: ${successCount} | Gagal: ${failCount}`;
            }
        }

        setUploadingState(false);
        if (cancelBtn) cancelBtn.style.display = 'none';

        if (cancelRequested) {
            if (statusTitle) statusTitle.textContent = 'Upload dibatalkan.';
        } else {
            if (statusTitle) statusTitle.textContent = `Proses upload selesai (${successCount} berhasil, ${failCount} gagal).`;
            if (bar) bar.style.width = '100%';
        }

        if (errors.length > 0) {
            showGalleryAlerts(errors, 'error');
        } else if (successCount > 0) {
            showGalleryAlerts([`${successCount} foto berhasil diunggah ke galeri.`], 'success');
        }
    };

    window.removeUploadedGalleryItem = function(index) {
        syncCaptionsFromDom();
        const removed = uploadedItems[index];
        if (removed && removed.token) {
            cleanupTempOnServer(null, removed.token);
        }

        uploadedItems.splice(index, 1);

        const coverInput = document.getElementById('cover_image_index');
        if (coverInput && coverInput.value !== '') {
            let currentCover = parseInt(coverInput.value, 10);
            if (currentCover === index) {
                coverInput.value = uploadedItems.length > 0 ? '<?php echo e($defaultCoverIndex); ?>' : '';
            } else if (currentCover > index) {
                coverInput.value = currentCover - 1;
            }
        }

        renderGalleryPreviews();
    };

    window.setGalleryCoverIndex = function(index) {
        syncCaptionsFromDom();
        const coverInput = document.getElementById('cover_image_index');
        if (coverInput) coverInput.value = index;

        // Jika di halaman edit, reset pilihan existing cover
        const existingCoverInput = document.getElementById('cover_image_id');
        if (existingCoverInput) {
            existingCoverInput.value = '';
            document.querySelectorAll('.existing-img-card').forEach(card => {
                card.classList.remove('border-blue-500', 'ring-1', 'ring-blue-500');
                card.classList.add('border-gray-200');
                const badge = card.querySelector('.cover-badge');
                if (badge) badge.remove();
                const btn = card.querySelector('.btn-set-cover');
                if (btn) {
                    btn.innerHTML = 'Jadikan Utama';
                    btn.classList.remove('text-blue-600');
                    btn.classList.add('text-gray-500', 'hover:text-blue-500');
                }
            });
        }

        renderGalleryPreviews();
    };

    window.renderGalleryPreviews = function() {
        const container = document.getElementById('gallery-preview');
        const tokensBox = document.getElementById('uploaded-tokens-container');
        if (!container || !tokensBox) return;

        container.innerHTML = '';
        tokensBox.innerHTML = '';
        updateSelectionInfo();

        const coverInput = document.getElementById('cover_image_index');
        let coverIndex = coverInput && coverInput.value !== '' ? parseInt(coverInput.value, 10) : null;

        if (uploadedItems.length > 0 && coverIndex !== null && coverIndex >= uploadedItems.length) {
            coverIndex = 0;
            if (coverInput) coverInput.value = 0;
        }

        uploadedItems.forEach((item, i) => {
            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = 'uploaded_gallery_tokens[]';
            tokenInput.value = item.token;
            tokensBox.appendChild(tokenInput);

            const isCover = (coverIndex !== null && i === coverIndex);
            const div = document.createElement('div');
            div.className = 'flex flex-col bg-white border p-2 rounded-lg shadow-sm transition-all ' + (isCover ? 'border-blue-500 ring-1 ring-blue-500' : 'border-gray-200');

            const imgWrap = document.createElement('div');
            imgWrap.className = 'relative w-full h-32 mb-2 bg-gray-100 rounded overflow-hidden';

            const img = document.createElement('img');
            img.src = item.url;
            img.className = 'w-full h-full object-cover';
            imgWrap.appendChild(img);

            if (isCover) {
                const badge = document.createElement('div');
                badge.className = 'absolute top-1 left-1 bg-blue-600 text-white text-[10px] font-bold px-2 py-0.5 rounded shadow';
                badge.textContent = 'COVER';
                imgWrap.appendChild(badge);
            }

            const sizeBadge = document.createElement('div');
            sizeBadge.className = 'absolute bottom-1 right-1 bg-black/65 text-white text-[10px] px-1.5 py-0.5 rounded';
            sizeBadge.textContent = formatBytesID(item.size);
            imgWrap.appendChild(sizeBadge);

            const captionInput = document.createElement('input');
            captionInput.type = 'text';
            captionInput.name = 'gallery_captions[]';
            captionInput.placeholder = 'Caption...';
            captionInput.value = item.caption || '';
            captionInput.className = 'form-control form-control-sm mb-2 text-xs w-full';

            const actions = document.createElement('div');
            actions.className = 'flex justify-between items-center text-xs mt-auto';
            actions.innerHTML = `
                <button type="button" class="font-medium ${isCover ? 'text-blue-600' : 'text-gray-500 hover:text-blue-500'}" onclick="setGalleryCoverIndex(${i})">
                    ${isCover ? '★ Utama' : 'Jadikan Utama'}
                </button>
                <button type="button" class="text-red-500 hover:text-red-700 font-medium" onclick="removeUploadedGalleryItem(${i})">Hapus</button>
            `;

            div.appendChild(imgWrap);
            div.appendChild(captionInput);
            div.appendChild(actions);
            container.appendChild(div);
        });
    };

    function escapeHtmlGallery(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    updateSelectionInfo();
})();
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/admin/articles/partials/gallery-uploader.blade.php ENDPATH**/ ?>