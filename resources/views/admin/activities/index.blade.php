@extends('layouts.admin')

@section('title', 'Kegiatan')
@section('page_title', 'Kegiatan')
@section('breadcrumb', 'Divisi / Kegiatan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Kegiatan</h2>
        @can('manage_activities')
        <a href="{{ route('admin.activities.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Kegiatan
        </a>
        @endcan
    </div>

    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kegiatan</th>
                    <th>Waktu & Tempat</th>
                    <th>Divisi & Program</th>
                    <th>Status</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($activities as $activity)
                    <tr>
                        <td>
                            <div class="font-semibold">{{ $activity->title }}</div>
                            <div class="text-xs text-muted">{{ Str::limit($activity->description, 60, '...') }}</div>
                        </td>
                        <td>
                            <div class="text-sm">
                                @if($activity->start_date)
                                    {{ $activity->start_date->format('d M Y') }}
                                    @if($activity->end_date && $activity->end_date != $activity->start_date)
                                        - {{ $activity->end_date->format('d M Y') }}
                                    @endif
                                @else
                                    <span class="text-muted">Waktu TBD</span>
                                @endif
                            </div>
                            <div class="text-xs text-muted">{{ $activity->location ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="text-sm">{{ $activity->division->name ?? 'Lintas Divisi' }}</div>
                            @if($activity->program)
                                <div class="text-xs text-muted">{{ $activity->program->title }}</div>
                            @endif
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'draft' => 'badge-gray',
                                    'published' => 'badge-blue',
                                    'completed' => 'badge-green',
                                ];
                                $statusLabels = [
                                    'draft' => 'Draft',
                                    'published' => 'Dipublikasi',
                                    'completed' => 'Selesai',
                                ];
                            @endphp
                            <span class="badge {{ $statusColors[$activity->status] ?? 'badge-gray' }}">
                                {{ $statusLabels[$activity->status] ?? $activity->status }}
                            </span>
                        </td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.activities.show', $activity) }}" class="btn btn-secondary btn-sm">Detail</a>
                                @can('manage_activities')
                                <a href="{{ route('admin.activities.edit', $activity) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Hapus kegiatan ini beserta foto-fotonya?')">Hapus</button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:40px;" class="text-muted">
                            Belum ada kegiatan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Card List --}}
    <div class="mobile-card-list">
        @forelse ($activities as $activity)
            @php
                $statusColors = [
                    'draft' => 'badge-gray',
                    'published' => 'badge-blue',
                    'completed' => 'badge-green',
                ];
                $statusLabels = [
                    'draft' => 'Draft',
                    'published' => 'Dipublikasi',
                    'completed' => 'Selesai',
                ];
            @endphp
            <div class="mobile-data-card">
                <div class="mobile-card-header">
                    <div>
                        <div class="mobile-card-title">{{ $activity->title }}</div>
                        @if($activity->description)
                            <div style="font-size:12px; color:var(--text-secondary); margin-top:2px;">
                                {{ Str::limit($activity->description, 80) }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <span class="badge {{ $statusColors[$activity->status] ?? 'badge-gray' }}">
                            {{ $statusLabels[$activity->status] ?? $activity->status }}
                        </span>
                    </div>
                </div>
                <div class="mobile-card-body">
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Waktu</span>
                        <span class="mobile-card-value">
                            @if($activity->start_date)
                                {{ $activity->start_date->format('d M Y') }}
                                @if($activity->end_date && $activity->end_date != $activity->start_date)
                                    - {{ $activity->end_date->format('d M Y') }}
                                @endif
                            @else
                                Waktu TBD
                            @endif
                        </span>
                    </div>
                    @if($activity->location)
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Lokasi</span>
                        <span class="mobile-card-value">{{ $activity->location }}</span>
                    </div>
                    @endif
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Divisi / Program</span>
                        <span class="mobile-card-value">
                            {{ $activity->division->name ?? 'Lintas Divisi' }}
                            @if($activity->program) ({{ $activity->program->title }}) @endif
                        </span>
                    </div>
                </div>
                <div class="mobile-card-actions">
                    <a href="{{ route('admin.activities.show', $activity) }}" class="btn btn-secondary btn-sm">Detail</a>
                    @can('manage_activities')
                    <a href="{{ route('admin.activities.edit', $activity) }}" class="btn btn-secondary btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kegiatan ini beserta foto-fotonya?')">Hapus</button>
                    </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="mobile-card-empty">Belum ada kegiatan.</div>
        @endforelse
    </div>
</div>
@endsection
