@extends('layouts.admin')

@section('title', 'Pencapaian Divisi')
@section('page_title', 'Pencapaian Divisi')
@section('breadcrumb', 'Divisi Saya / Pencapaian')

@section('content')
<div class="card">
    <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <h2 class="card-title">Kelola Pencapaian Divisi</h2>
        <a href="{{ route('admin.achievements.create') }}" class="btn btn-primary btn-sm">Tambah Pencapaian</a>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="desktop-table-view table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th style="width:100px;">Tahun</th>
                        <th>Judul Pencapaian</th>
                        <th>Event / Kompetisi</th>
                        <th style="width:150px;text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($achievements as $achievement)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge badge-gray">{{ $achievement->year }}</span></td>
                            <td class="font-semibold">{{ $achievement->title }}</td>
                            <td>{{ $achievement->event_name ?? '-' }}</td>
                            <td style="text-align:right;">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.achievements.edit', $achievement) }}" class="btn btn-sm btn-secondary">Edit</a>
                                    <form action="{{ route('admin.achievements.destroy', $achievement) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus pencapaian ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:40px;" class="text-muted">Belum ada data pencapaian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Card Layout --}}
        <div class="mobile-card-list">
            @forelse($achievements as $achievement)
                <div class="mobile-data-card">
                    <div class="mobile-card-header">
                        <div class="mobile-card-title">{{ $achievement->title }}</div>
                        <div>
                            <span class="badge badge-gray">{{ $achievement->year }}</span>
                        </div>
                    </div>
                    <div class="mobile-card-body">
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Event / Kompetisi</span>
                            <span class="mobile-card-value">{{ $achievement->event_name ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="mobile-card-actions">
                        <a href="{{ route('admin.achievements.edit', $achievement) }}" class="btn btn-sm btn-secondary" style="flex:1;justify-content:center;">Edit</a>
                        <form action="{{ route('admin.achievements.destroy', $achievement) }}" method="POST" style="display:inline-flex;" onsubmit="return confirm('Yakin ingin menghapus pencapaian ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="mobile-card-empty">
                    Belum ada data pencapaian.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
