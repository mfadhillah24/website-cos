<div style="display: grid; grid-template-columns: 1fr; gap: 24px;">

    {{-- BARIS 1: Judul & Ringkasan --}}
    <div class="card" style="padding: 20px;">
        <h3 style="font-size: 15px; font-weight: 700; color: var(--navy-800); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            Informasi Utama Proyek
        </h3>

        <div class="form-group" style="margin-bottom: 16px;">
            <label class="form-label" for="title">Judul Proyek <span style="color:#EF4444;">*</span></label>
            <input type="text"
                   id="title"
                   name="title"
                   value="{{ old('title', $project->title) }}"
                   maxlength="120"
                   required
                   placeholder="Contoh: Aplikasi Kasir COS"
                   class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                   oninput="updateCardPreview()">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <small class="text-xs text-muted">Maksimal 120 karakter. Slug URL akan dibuat secara otomatis dari judul ini.</small>
        </div>

        <div class="form-group" style="margin-bottom: 16px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <label class="form-label" for="summary">Ringkasan Singkat <span style="color:#EF4444;">*</span></label>
                <span id="summary-counter" class="text-xs text-muted">0 / 200</span>
            </div>
            <textarea id="summary"
                      name="summary"
                      rows="2"
                      maxlength="200"
                      required
                      placeholder="Ringkasan 1-2 kalimat mengenai tujuan proyek..."
                      class="form-control {{ $errors->has('summary') ? 'is-invalid' : '' }}"
                      oninput="updateSummaryCount(this); updateCardPreview();">{{ old('summary', $project->summary) }}</textarea>
            @error('summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <small class="text-xs text-muted">Muncul pada kartu flip depan dan daftar proyek. Maksimal 200 karakter.</small>
        </div>

        <div class="form-group">
            <label class="form-label" for="description">Deskripsi Lengkap (Opsional)</label>
            <textarea id="description"
                      name="description"
                      rows="5"
                      placeholder="Jelaskan latar belakang, arsitektur, dan cara kerja proyek secara mendalam..."
                      class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description', $project->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <small class="text-xs text-muted">Akan ditampilkan pada halaman detail publik proyek.</small>
        </div>
    </div>

    {{-- BARIS 2: Status, Aksen Warna & Visual Icon Picker --}}
    <div class="card" style="padding: 20px;">
        <h3 style="font-size: 15px; font-weight: 700; color: var(--navy-800); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 10 10 0 0 0 0-20"/></svg>
            Status, Aksen Warna & Icon
        </h3>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
            <div class="form-group">
                <label class="form-label" for="status">Status Pengerjaan <span style="color:#EF4444;">*</span></label>
                <select id="status" name="status" class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" onchange="updateCardPreview()">
                    @foreach($statuses as $key => $st)
                        <option value="{{ $key }}" {{ old('status', $project->status) === $key ? 'selected' : '' }}>
                            {{ $st['label'] }}
                        </option>
                    @endforeach
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="sort_order">Nomor Urutan Tampil</label>
                <input type="number"
                       id="sort_order"
                       name="sort_order"
                       value="{{ old('sort_order', $project->sort_order ?? 0) }}"
                       min="0"
                       class="form-control {{ $errors->has('sort_order') ? 'is-invalid' : '' }}">
                @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <small class="text-xs text-muted">Semakin kecil angkanya, semakin awal muncul.</small>
            </div>
        </div>

        {{-- Accent Swatch Picker --}}
        <div class="form-group" style="margin-bottom: 20px;">
            <label class="form-label">Pilih Aksen Warna Tema <span style="color:#EF4444;">*</span></label>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 10px;">
                @foreach($accents as $accKey => $accVal)
                    <label style="cursor: pointer;">
                        <input type="radio"
                               name="accent"
                               value="{{ $accKey }}"
                               {{ old('accent', $project->accent) === $accKey ? 'checked' : '' }}
                               style="display: none;"
                               onchange="updateCardPreview()">
                        <div class="accent-swatch-box"
                             data-accent="{{ $accKey }}"
                             style="padding: 10px 12px; border-radius: 8px; border: 2px solid {{ old('accent', $project->accent) === $accKey ? $accVal['primary'] : 'var(--border-color)' }}; background: {{ $accVal['bg'] }}; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
                            <span style="width: 18px; height: 18px; border-radius: 50%; background: {{ $accVal['primary'] }}; display: inline-block; flex-shrink: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.15);"></span>
                            <span style="font-size: 13px; font-weight: 700; color: {{ $accVal['text'] }};">{{ $accVal['name'] }}</span>
                        </div>
                    </label>
                @endforeach
            </div>
            @error('accent')<div class="invalid-feedback" style="display: block;">{{ $message }}</div>@enderror
        </div>

        {{-- Visual Icon Picker --}}
        <div class="form-group">
            <label class="form-label">Pilih Icon Representasi <span style="color:#EF4444;">*</span></label>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px;">
                @foreach($icons as $iconKey => $iconVal)
                    <label style="cursor: pointer;">
                        <input type="radio"
                               name="icon"
                               value="{{ $iconKey }}"
                               {{ old('icon', $project->icon) === $iconKey ? 'checked' : '' }}
                               style="display: none;"
                               onchange="updateCardPreview()">
                        <div class="icon-picker-box"
                             data-icon="{{ $iconKey }}"
                             style="padding: 10px; border-radius: 8px; border: 2px solid {{ old('icon', $project->icon) === $iconKey ? 'var(--navy-800)' : 'var(--border-color)' }}; background: white; text-align: center; transition: all 0.2s;">
                            <div style="font-size: 18px; margin-bottom: 4px;">
                                @if($iconKey === 'cash-register') 💵
                                @elseif($iconKey === 'wallet') 💳
                                @elseif($iconKey === 'gamepad') 🎮
                                @elseif($iconKey === 'code') 💻
                                @elseif($iconKey === 'world') 🌐
                                @elseif($iconKey === 'shield') 🛡️
                                @else 📦
                                @endif
                            </div>
                            <div style="font-size: 12px; font-weight: 600; color: var(--navy-900);">{{ $iconVal['label'] }}</div>
                            <div style="font-size: 10px; color: var(--gray-500); font-family: monospace;">{{ $iconKey }}</div>
                        </div>
                    </label>
                @endforeach
            </div>
            @error('icon')<div class="invalid-feedback" style="display: block;">{{ $message }}</div>@enderror
        </div>
    </div>

    {{-- BARIS 3: Tech Stack & Fitur Utama (Dynamic Items) --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px;">

        {{-- Tech Stack Dynamic Input --}}
        <div class="card" style="padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <div>
                    <h3 style="font-size: 15px; font-weight: 700; color: var(--navy-800);">Tech Stack</h3>
                    <p class="text-xs text-muted">Maksimal 8 teknologi (contoh: Laravel, Vue, MySQL).</p>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" onclick="addStackItem()" id="btn-add-stack">+ Tambah</button>
            </div>

            <div id="stack-container" style="display: flex; flex-direction: column; gap: 8px;">
                @php
                    $oldStack = old('stack', $project->stack ?? []);
                    if (!is_array($oldStack)) { $oldStack = []; }
                    if (empty($oldStack)) { $oldStack = ['']; }
                @endphp
                @foreach($oldStack as $index => $stackVal)
                    <div class="stack-row" style="display: flex; gap: 8px; align-items: center;">
                        <input type="text"
                               name="stack[]"
                               value="{{ $stackVal }}"
                               maxlength="30"
                               placeholder="Nama teknologi..."
                               class="form-control"
                               oninput="updateCardPreview()">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeDynamicRow(this); updateCardPreview();" style="padding: 6px 10px;">✕</button>
                    </div>
                @endforeach
            </div>
            @error('stack')<div class="invalid-feedback" style="display: block;">{{ $message }}</div>@enderror
            @error('stack.*')<div class="invalid-feedback" style="display: block;">{{ $message }}</div>@enderror
        </div>

        {{-- Fitur Utama Dynamic Input --}}
        <div class="card" style="padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <div>
                    <h3 style="font-size: 15px; font-weight: 700; color: var(--navy-800);">Fitur Utama <span style="color:#EF4444;">*</span></h3>
                    <p class="text-xs text-muted">Minimal 1, maksimal 6 fitur poin penting.</p>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" onclick="addFeatureItem()" id="btn-add-feature">+ Tambah</button>
            </div>

            <div id="features-container" style="display: flex; flex-direction: column; gap: 8px;">
                @php
                    $oldFeatures = old('features', $project->features ?? []);
                    if (!is_array($oldFeatures)) { $oldFeatures = []; }
                    if (empty($oldFeatures)) { $oldFeatures = ['']; }
                @endphp
                @foreach($oldFeatures as $index => $featVal)
                    <div class="feature-row" style="display: flex; gap: 8px; align-items: center;">
                        <span style="font-size: 12px; font-weight: bold; color: var(--gray-400); width: 16px;">{{ $loop->iteration }}.</span>
                        <input type="text"
                               name="features[]"
                               value="{{ $featVal }}"
                               maxlength="80"
                               required
                               placeholder="Nama atau deskripsi ringkas fitur..."
                               class="form-control"
                               oninput="updateCardPreview()">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeDynamicRow(this); updateCardPreview();" style="padding: 6px 10px;">✕</button>
                    </div>
                @endforeach
            </div>
            @error('features')<div class="invalid-feedback" style="display: block;">{{ $message }}</div>@enderror
            @error('features.*')<div class="invalid-feedback" style="display: block;">{{ $message }}</div>@enderror
        </div>
    </div>

    {{-- BARIS 4: Tautan Luar (Repo & Demo) & Visibilitas --}}
    <div class="card" style="padding: 20px;">
        <h3 style="font-size: 15px; font-weight: 700; color: var(--navy-800); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
            Tautan Proyek & Status Tampil
        </h3>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin-bottom: 20px;">
            <div class="form-group">
                <label class="form-label" for="repo_url">Tautan Repositori (GitHub / GitLab)</label>
                <input type="url"
                       id="repo_url"
                       name="repo_url"
                       value="{{ old('repo_url', $project->repo_url) }}"
                       placeholder="https://github.com/cyberopensource/..."
                       class="form-control {{ $errors->has('repo_url') ? 'is-invalid' : '' }}">
                @error('repo_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <small class="text-xs text-muted">Kosongkan bila proyek belum open-source.</small>
            </div>

            <div class="form-group">
                <label class="form-label" for="demo_url">Tautan Live Demo (Opsional)</label>
                <input type="url"
                       id="demo_url"
                       name="demo_url"
                       value="{{ old('demo_url', $project->demo_url) }}"
                       placeholder="https://demo-proyek.unitama.ac.id"
                       class="form-control {{ $errors->has('demo_url') ? 'is-invalid' : '' }}">
                @error('demo_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <small class="text-xs text-muted">Tautan untuk mencoba aplikasi langsung secara online.</small>
            </div>
        </div>

        <div style="display: flex; gap: 24px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid var(--border-color);">
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="checkbox"
                       name="is_published"
                       value="1"
                       {{ old('is_published', $project->is_published ?? true) ? 'checked' : '' }}
                       style="width: 18px; height: 18px; accent-color: var(--primary-blue);">
                <div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--navy-900);">Publikasikan Proyek</div>
                    <div class="text-xs text-muted">Jika tidak dicentang, proyek berstatus draft dan tidak bisa dilihat publik.</div>
                </div>
            </label>

            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="checkbox"
                       name="is_featured"
                       value="1"
                       {{ old('is_featured', $project->is_featured ?? true) ? 'checked' : '' }}
                       style="width: 18px; height: 18px; accent-color: var(--primary-blue);">
                <div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--navy-900);">Tampilkan di Beranda (Featured)</div>
                    <div class="text-xs text-muted">Akan ditampilkan pada section "Proyek Kami" di halaman beranda utama.</div>
                </div>
            </label>
        </div>
    </div>

    {{-- BARIS 5: Upload Cover & Galeri --}}
    <div class="card" style="padding: 20px;">
        <h3 style="font-size: 15px; font-weight: 700; color: var(--navy-800); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            Gambar Sampul & Galeri Proyek
        </h3>

        {{-- Cover Image --}}
        <div style="margin-bottom: 24px;">
            <label class="form-label">Gambar Sampul (Cover Image)</label>
            <div style="display: flex; gap: 20px; align-items: flex-start; flex-wrap: wrap;">
                <div style="width: 180px; height: 100px; border-radius: 8px; border: 2px dashed var(--border-color); background: #f8fafc; overflow: hidden; display: flex; align-items: center; justify-content: center; position: relative;">
                    <img id="cover-preview-img"
                         src="{{ $project->cover_url ?? '' }}"
                         alt="Preview"
                         style="width: 100%; height: 100%; object-fit: cover; display: {{ $project->cover_url ? 'block' : 'none' }};">
                    <div id="cover-placeholder-text" style="display: {{ $project->cover_url ? 'none' : 'block' }}; font-size: 11px; color: var(--gray-400); text-align: center; padding: 10px;">
                        Belum ada cover
                    </div>
                </div>

                <div style="flex: 1; min-width: 240px;">
                    <input type="file"
                           name="cover_image"
                           id="cover_image"
                           accept="image/jpeg,image/png,image/webp,image/jpg"
                           class="form-control {{ $errors->has('cover_image') ? 'is-invalid' : '' }}"
                           onchange="previewCoverImage(this)">
                    @error('cover_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-xs text-muted" style="display: block; margin-top: 4px;">
                        Rekomendasi minimal 600x300 piksel, maksimal 20 MB. Format: JPG, PNG, atau WEBP.
                    </small>

                    @if($project->cover_image)
                        <label style="display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; font-size: 13px; color: #dc2626; cursor: pointer;">
                            <input type="checkbox" name="remove_cover" value="1">
                            Hapus cover saat ini
                        </label>
                    @endif
                </div>
            </div>
        </div>

        {{-- Multiple Gallery Upload --}}
        <div>
            <label class="form-label">Upload Foto Galeri Tambahan (Maksimal 25 foto)</label>
            <input type="file"
                   name="gallery[]"
                   id="gallery"
                   multiple
                   accept="image/jpeg,image/png,image/webp,image/jpg"
                   class="form-control {{ $errors->has('gallery') || $errors->has('gallery.*') ? 'is-invalid' : '' }}"
                   onchange="previewGalleryFiles(this)">
            @error('gallery')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @error('gallery.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <small class="text-xs text-muted" style="display: block; margin-top: 4px;">
                Dapat memilih lebih dari 1 file sekaligus. Maksimal 20 MB per foto.
            </small>

            {{-- Live Gallery Preview Grid --}}
            <div id="gallery-live-preview" style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 12px;"></div>
        </div>
    </div>

</div>

<script>
    // Live summary character counter
    function updateSummaryCount(el) {
        var count = el.value.length;
        var counter = document.getElementById('summary-counter');
        if (counter) {
            counter.textContent = count + ' / 200';
            counter.style.color = count > 190 ? '#dc2626' : 'var(--gray-500)';
        }
    }

    // Dynamic Stack Items
    function addStackItem() {
        var container = document.getElementById('stack-container');
        var rows = container.querySelectorAll('.stack-row');
        if (rows.length >= 8) {
            alert('Maksimal 8 item tech stack.');
            return;
        }
        var div = document.createElement('div');
        div.className = 'stack-row';
        div.style.cssText = 'display: flex; gap: 8px; align-items: center;';
        div.innerHTML = '<input type="text" name="stack[]" maxlength="30" placeholder="Nama teknologi..." class="form-control" oninput="updateCardPreview()">' +
                        '<button type="button" class="btn btn-danger btn-sm" onclick="removeDynamicRow(this); updateCardPreview();" style="padding: 6px 10px;">✕</button>';
        container.appendChild(div);
    }

    // Dynamic Feature Items
    function addFeatureItem() {
        var container = document.getElementById('features-container');
        var rows = container.querySelectorAll('.feature-row');
        if (rows.length >= 6) {
            alert('Maksimal 6 fitur utama.');
            return;
        }
        var nextNum = rows.length + 1;
        var div = document.createElement('div');
        div.className = 'feature-row';
        div.style.cssText = 'display: flex; gap: 8px; align-items: center;';
        div.innerHTML = '<span style="font-size: 12px; font-weight: bold; color: var(--gray-400); width: 16px;">' + nextNum + '.</span>' +
                        '<input type="text" name="features[]" maxlength="80" required placeholder="Deskripsi ringkas fitur..." class="form-control" oninput="updateCardPreview()">' +
                        '<button type="button" class="btn btn-danger btn-sm" onclick="removeDynamicRow(this); updateCardPreview();" style="padding: 6px 10px;">✕</button>';
        container.appendChild(div);
    }

    function removeDynamicRow(btn) {
        var row = btn.closest('.stack-row, .feature-row');
        if (row) {
            var container = row.parentNode;
            row.remove();
            // Re-index features numbering if applicable
            if (container && container.id === 'features-container') {
                container.querySelectorAll('.feature-row').forEach(function(r, idx) {
                    var span = r.querySelector('span');
                    if (span) span.textContent = (idx + 1) + '.';
                });
            }
        }
    }

    // Cover Image Preview
    function previewCoverImage(input) {
        var preview = document.getElementById('cover-preview-img');
        var placeholder = document.getElementById('cover-placeholder-text');
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                if (preview) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                if (placeholder) placeholder.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Multiple Gallery Previews
    function previewGalleryFiles(input) {
        var container = document.getElementById('gallery-live-preview');
        if (!container) return;
        container.innerHTML = '';
        if (input.files) {
            Array.from(input.files).slice(0, 25).forEach(function(file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var div = document.createElement('div');
                    div.style.cssText = 'width: 70px; height: 70px; border-radius: 6px; overflow: hidden; border: 1px solid var(--border-color);';
                    div.innerHTML = '<img src="' + e.target.result + '" style="width: 100%; height: 100%; object-fit: cover;">';
                    container.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }
    }

    // Swatch box visual selection border
    document.addEventListener('DOMContentLoaded', function() {
        var summary = document.getElementById('summary');
        if (summary) updateSummaryCount(summary);

        document.querySelectorAll('input[name="accent"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.accent-swatch-box').forEach(function(box) {
                    box.style.borderColor = 'var(--border-color)';
                });
                var activeBox = this.closest('label').querySelector('.accent-swatch-box');
                if (activeBox) activeBox.style.borderColor = 'var(--navy-800)';
            });
        });

        document.querySelectorAll('input[name="icon"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.icon-picker-box').forEach(function(box) {
                    box.style.borderColor = 'var(--border-color)';
                });
                var activeBox = this.closest('label').querySelector('.icon-picker-box');
                if (activeBox) activeBox.style.borderColor = 'var(--navy-800)';
            });
        });
    });

    function updateCardPreview() {
        // Reserved for future live card binding
    }
</script>
