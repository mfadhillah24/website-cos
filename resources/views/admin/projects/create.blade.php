@extends('layouts.admin')

@section('title', 'Tambah Proyek Showcase')
@section('page_title', 'Tambah Proyek Baru')
@section('breadcrumb', 'Publikasi / Proyek / Tambah')

@section('content')
<div style="max-width: 960px; margin: 0 auto;">
    <form method="POST" action="{{ route('admin.proyek.store') }}" enctype="multipart/form-data">
        @csrf

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h2 style="font-size: 18px; font-weight: 800; color: var(--navy-900);">Form Tambah Proyek</h2>
                <p class="text-xs text-muted">Isi informasi proyek, tech stack, dan unggah gambar pendukung.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.proyek.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Proyek
                </button>
            </div>
        </div>

        @include('admin.projects._form')

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px; margin-bottom: 40px;">
            <a href="{{ route('admin.proyek.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Proyek</button>
        </div>
    </form>
</div>
@endsection
