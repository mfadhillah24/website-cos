@extends('layouts.admin')

@section('title', 'Edit Proyek: ' . $project->title)
@section('page_title', 'Edit Proyek')
@section('breadcrumb', 'Publikasi / Proyek / Edit')

@section('content')
<div style="max-width: 960px; margin: 0 auto;">
    <form method="POST" action="{{ route('admin.proyek.update', $project) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h2 style="font-size: 18px; font-weight: 800; color: var(--navy-900);">Edit Proyek: {{ $project->title }}</h2>
                <p class="text-xs text-muted">Perbarui data proyek, fitur, dan aset visual.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.proyek.index') }}" class="btn btn-secondary">Kembali</a>
                <a href="{{ route('public.proyek.show', $project->slug) }}" target="_blank" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    Lihat di Web
                </a>
                <button type="submit" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </div>

        @include('admin.projects._form')

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
            <a href="{{ route('admin.proyek.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>

    {{-- KELOLA GALERI EKSISTING --}}
    @if($project->images->isNotEmpty())
        <div class="card" style="margin-top: 32px; padding: 20px;">
            <h3 style="font-size: 15px; font-weight: 700; color: var(--navy-800); margin-bottom: 6px;">
                Galeri Gambar Terunggah ({{ $project->images->count() }})
            </h3>
            <p class="text-xs text-muted" style="margin-bottom: 16px;">Klik tombol hapus pada foto yang ingin dihilangkan dari galeri.</p>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 16px;">
                @foreach($project->images as $img)
                    <div style="border: 1px solid var(--border-color); border-radius: 10px; overflow: hidden; background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.05); position: relative;">
                        <img src="{{ $img->url }}" alt="Galeri" style="width: 100%; height: 120px; object-fit: cover;">
                        <div style="padding: 10px; display: flex; justify-content: space-between; align-items: center;">
                            <span class="text-xs text-muted">#{{ $img->sort_order }}</span>
                            <form method="POST" action="{{ route('admin.proyek.images.destroy', $img->id) }}" onsubmit="return confirm('Hapus gambar ini dari galeri?');" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px; font-size: 11px;">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
