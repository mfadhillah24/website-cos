@extends('layouts.admin')

@section('title', 'Laporan Kegiatan Bidang')
@section('page_title', 'Laporan Kegiatan Bidang')
@section('breadcrumb', 'Laporan Kegiatan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Laporan Kegiatan</h2>
        @canany(['manage_reports', 'submit_reports'])
        <a href="{{ route('admin.division-reports.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Buat Laporan
        </a>
        @endcanany
    </div>

    <div class="desktop-table-view table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kegiatan</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Bidang</th>
                    <th>Dibuat Oleh</th>
                    <th>Status</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $report)
                    <tr>
                        <td>
                            <div class="font-semibold">{{ $report->title }}</div>
                            <div class="text-xs text-muted">{{ Str::limit($report->content, 60) }}</div>
                        </td>
                        <td>
                            @php
                                $typeColors = [
                                    'pembelajaran'  => 'badge-blue',
                                    'program_kerja' => 'badge-green',
                                    'rapat'         => 'badge-yellow',
                                    'lainnya'       => 'badge-gray',
                                ];
                            @endphp
                            <span class="badge {{ $typeColors[$report->activity_type] ?? 'badge-gray' }}">
                                {{ $report->activityTypeLabel() }}
                            </span>
                        </td>
                        <td class="text-muted text-sm">
                            {{ $report->activity_date ? $report->activity_date->format('d M Y') : '-' }}
                        </td>
                        <td class="text-sm">{{ $report->division->name }}</td>
                        <td class="text-sm text-muted">{{ $report->author->name }}</td>
                        <td>
                            <span class="badge {{ $report->statusBadge() }}">{{ $report->statusLabel() }}</span>
                        </td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.division-reports.show', $report) }}" class="btn btn-secondary btn-sm">Lihat</a>
                                <form action="{{ route('admin.division-reports.destroy', $report) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini?');" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:40px;" class="text-muted">
                            Belum ada laporan kegiatan yang dibuat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Card Layout --}}
    <div class="mobile-card-list">
        @forelse ($reports as $report)
            @php
                $typeColors = [
                    'pembelajaran'  => 'badge-blue',
                    'program_kerja' => 'badge-green',
                    'rapat'         => 'badge-yellow',
                    'lainnya'       => 'badge-gray',
                ];
            @endphp
            <div class="mobile-data-card">
                <div class="mobile-card-header">
                    <div>
                        <div class="mobile-card-title">{{ $report->title }}</div>
                        <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">{{ $report->division->name }}</div>
                    </div>
                    <div>
                        <span class="badge {{ $report->statusBadge() }}">{{ $report->statusLabel() }}</span>
                    </div>
                </div>
                <div class="mobile-card-body">
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Jenis Kegiatan</span>
                        <span class="mobile-card-value">
                            <span class="badge {{ $typeColors[$report->activity_type] ?? 'badge-gray' }}">
                                {{ $report->activityTypeLabel() }}
                            </span>
                        </span>
                    </div>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Tanggal</span>
                        <span class="mobile-card-value">{{ $report->activity_date ? $report->activity_date->format('d M Y') : '-' }}</span>
                    </div>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Dibuat Oleh</span>
                        <span class="mobile-card-value">{{ $report->author->name }}</span>
                    </div>
                </div>
                <div class="mobile-card-actions">
                    <a href="{{ route('admin.division-reports.show', $report) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;">Lihat</a>
                    <form action="{{ route('admin.division-reports.destroy', $report) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini?');" style="display:inline-flex;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="mobile-card-empty">
                Belum ada laporan kegiatan yang dibuat.
            </div>
        @endforelse
    </div>
</div>
@endsection
