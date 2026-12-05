@extends('layouts.admin')

@section('title', 'Manajemen Proyek Showcase')
@section('page_title', 'Proyek Showcase')
@section('breadcrumb', 'Publikasi / Proyek')

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
        <div>
            <h2 class="card-title">Daftar Proyek Showcase COS</h2>
            <p class="text-xs text-muted" style="margin-top: 4px;">Kelola portofolio dan karya inovatif anggota yang ditampilkan ke publik.</p>
        </div>
        <a href="{{ route('admin.proyek.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Proyek
        </a>
    </div>

    {{-- Filters & Search --}}
    <div style="padding: 16px 20px; border-bottom: 1px solid var(--border-color); background: rgba(248, 250, 252, 0.5);">
        <form method="GET" action="{{ route('admin.proyek.index') }}" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <div style="flex: 1; min-width: 240px; position: relative;">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari judul atau ringkasan proyek..."
                       class="form-control"
                       style="padding-left: 36px;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); opacity: 0.5;">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
            </div>

            <div style="width: 180px;">
                <select name="status" class="form-control" onchange="this.form.submit()">
                    <option value="">-- Semua Status --</option>
                    @foreach($statuses as $key => $st)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $st['label'] }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-secondary btn-sm" style="height: 38px;">Filter</button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.proyek.index') }}" class="btn btn-secondary btn-sm" style="height: 38px;">Reset</a>
            @endif
        </form>
    </div>

    {{-- Desktop Table View --}}
    <div class="table-wrap hidden md:block">
        <table>
            <thead>
                <tr>
                    <th style="width: 70px;">Urutan</th>
                    <th style="min-width: 280px;">Proyek</th>
                    <th>Status</th>
                    <th>Aksen & Icon</th>
                    <th>Publikasi</th>
                    <th>Unggulan</th>
                    <th>Galeri</th>
                    <th style="text-align: right; width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($projects as $project)
                    @php
                        $accent = $project->accent_config;
                        $statusCfg = $project->status_config;
                    @endphp
                    <tr>
                        <td style="font-weight: 600; color: var(--navy-800);">
                            #{{ $project->sort_order }}
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                @if($project->cover_url)
                                    <img src="{{ $project->cover_url }}" alt="{{ $project->title }}" style="width: 46px; height: 46px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color); flex-shrink: 0;">
                                @else
                                    <div style="width: 46px; height: 46px; border-radius: 8px; background: {{ $accent['bg'] }}; color: {{ $accent['text'] }}; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">
                                        {{ substr($project->title, 0, 2) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="font-semibold text-gray-900" style="line-height: 1.3;">
                                        <a href="{{ route('public.proyek.show', $project->slug) }}" target="_blank" style="text-decoration: none; color: inherit;" title="Lihat di situs">
                                            {{ $project->title }}
                                            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" style="display: inline; vertical-align: middle; opacity: 0.5;"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                        </a>
                                    </div>
                                    <div class="text-xs text-muted" style="margin-top: 3px; max-width: 340px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $project->summary }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $statusCfg['badge'] ?? 'badge-gray' }}" style="display: inline-flex; align-items: center; gap: 5px;">
                                <span style="width: 6px; height: 6px; border-radius: 50%;" class="{{ $statusCfg['dot'] ?? 'bg-gray-400' }}"></span>
                                {{ $project->status }}
                            </span>
                        </td>
                        <td>
                            <div style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 8px; border-radius: 6px; background: {{ $accent['bg'] }}; color: {{ $accent['text'] }}; font-size: 11px; font-weight: 600;">
                                <span>{{ $accent['name'] }}</span>
                                <span style="opacity: 0.5;">•</span>
                                <code>{{ $project->icon }}</code>
                            </div>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.proyek.toggle', $project) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="field" value="is_published">
                                <button type="submit" class="badge {{ $project->is_published ? 'badge-green' : 'badge-gray' }}" style="cursor: pointer; border: none;" title="Klik untuk mengubah status publikasi">
                                    {{ $project->is_published ? 'Published' : 'Draft' }}
                                </button>
                            </form>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.proyek.toggle', $project) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="field" value="is_featured">
                                <button type="submit" class="badge {{ $project->is_featured ? 'badge-blue' : 'badge-gray' }}" style="cursor: pointer; border: none;" title="Klik untuk toggle status unggulan di homepage">
                                    {{ $project->is_featured ? '★ Featured' : 'Standar' }}
                                </button>
                            </form>
                        </td>
                        <td>
                            <span class="text-xs text-muted">
                                📷 {{ $project->images_count }} foto
                            </span>
                        </td>
                        <td>
                            <div class="flex justify-end gap-1.5">
                                <a href="{{ route('admin.proyek.edit', $project) }}" class="btn btn-secondary btn-sm" title="Edit proyek">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.proyek.destroy', $project) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus proyek ini beserta seluruh fotonya?');" style="display: inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus proyek">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px 20px; color: var(--gray-500);">
                            <div style="font-size: 32px; margin-bottom: 8px;">🚀</div>
                            <div style="font-weight: 600; font-size: 15px; color: var(--gray-800);">Belum ada proyek showcase</div>
                            <p class="text-sm text-muted" style="margin-top: 4px;">Tambahkan proyek perdana untuk ditampilkan pada portofolio COS.</p>
                            <a href="{{ route('admin.proyek.create') }}" class="btn btn-primary btn-sm" style="margin-top: 14px; display: inline-flex;">
                                Tambah Proyek Sekarang
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Card View (< 768px) --}}
    <div class="md:hidden" style="padding: 12px; display: flex; flex-direction: column; gap: 12px;">
        @forelse ($projects as $project)
            <div style="border: 1px solid var(--border-color); border-radius: 12px; padding: 14px; background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                <div style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 12px;">
                    @if($project->cover_url)
                        <img src="{{ $project->cover_url }}" alt="{{ $project->title }}" style="width: 50px; height: 50px; border-radius: 8px; object-fit: cover;">
                    @else
                        <div style="width: 50px; height: 50px; border-radius: 8px; background: {{ $project->accent_config['bg'] }}; color: {{ $project->accent_config['text'] }}; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                            {{ substr($project->title, 0, 2) }}
                        </div>
                    @endif
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span class="text-xs font-bold text-muted">#{{ $project->sort_order }}</span>
                            <span class="badge {{ $project->status_config['badge'] ?? 'badge-gray' }}">{{ $project->status }}</span>
                        </div>
                        <h3 class="font-bold text-gray-900" style="font-size: 14px; margin-top: 2px;">{{ $project->title }}</h3>
                        <p class="text-xs text-muted" style="margin-top: 2px;">{{ Str::limit($project->summary, 80) }}</p>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 10px; border-top: 1px dashed var(--border-color); font-size: 12px;">
                    <div style="display: flex; gap: 6px;">
                        <span class="badge {{ $project->is_published ? 'badge-green' : 'badge-gray' }}">
                            {{ $project->is_published ? 'Published' : 'Draft' }}
                        </span>
                        @if($project->is_featured)
                            <span class="badge badge-blue">Featured</span>
                        @endif
                    </div>
                    <div style="display: flex; gap: 6px;">
                        <a href="{{ route('admin.proyek.edit', $project) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.proyek.destroy', $project) }}" onsubmit="return confirm('Hapus proyek ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 30px 15px; color: var(--gray-500);">
                Belum ada proyek yang terdaftar.
            </div>
        @endforelse
    </div>

    @if($projects->hasPages())
        <div style="padding: 16px 20px; border-top: 1px solid var(--border-color);">
            {{ $projects->links() }}
        </div>
    @endif
</div>
@endsection
