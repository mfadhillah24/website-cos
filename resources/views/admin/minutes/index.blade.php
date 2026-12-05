@extends('layouts.admin')

@section('title', 'Notulen Rapat')
@section('page_title', 'Notulen Rapat')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Notulen Rapat</h2>
        <a href="{{ route('admin.minutes.create') }}" class="btn btn-primary">Tambah Baru</a>
    </div>

    <div class="desktop-table-view table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Rapat</th>
                    <th>Pemimpin</th>
                    <th>Notulis</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($minutes as $minute)
                    <tr>
                        <td style="font-weight:600;">{{ $minute->meeting->title ?? '-' }}</td>
                        <td>{{ $minute->leader }}</td>
                        <td>{{ $minute->notulist }}</td>
                        
                        <td style="text-align:right">
                            <a href="{{ route('admin.minutes.show', $minute) }}" class="btn btn-secondary btn-sm">Lihat</a>
                            <a href="{{ route('admin.minutes.edit', $minute) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.minutes.destroy', $minute) }}" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align:center; padding:20px;">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Card Layout --}}
    <div class="mobile-card-list">
        @forelse ($minutes as $minute)
            <div class="mobile-data-card">
                <div class="mobile-card-header">
                    <div class="mobile-card-title">{{ $minute->meeting->title ?? '-' }}</div>
                </div>
                <div class="mobile-card-body">
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Pemimpin Rapat</span>
                        <span class="mobile-card-value">{{ $minute->leader }}</span>
                    </div>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Notulis</span>
                        <span class="mobile-card-value">{{ $minute->notulist }}</span>
                    </div>
                </div>
                <div class="mobile-card-actions">
                    <a href="{{ route('admin.minutes.show', $minute) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;">Lihat</a>
                    <a href="{{ route('admin.minutes.edit', $minute) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;">Edit</a>
                    <form method="POST" action="{{ route('admin.minutes.destroy', $minute) }}" style="display:inline-flex;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="mobile-card-empty">
                Belum ada data notulen.
            </div>
        @endforelse
    </div>
</div>
@endsection