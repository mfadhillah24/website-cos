@extends('layouts.admin')

@section('title', 'Review Laporan')
@section('page_title', 'Review Laporan Divisi')
@section('breadcrumb', 'Laporan Organisasi / Review Laporan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Laporan Masuk untuk Review</h2>
    </div>
    <div class="desktop-table-view table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul Laporan</th>
                    <th>Divisi</th>
                    <th>Pembuat</th>
                    <th>Status</th>
                    <th>Diajukan Pada</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $report)
                    <tr>
                        <td class="font-semibold">{{ Str::limit($report->title, 50) }}</td>
                        <td>{{ $report->division->name }}</td>
                        <td class="text-sm">{{ $report->author->name }}</td>
                        <td><span class="badge {{ $report->statusBadge() }}">{{ $report->statusLabel() }}</span></td>
                        <td class="text-sm text-muted">{{ $report->submitted_at ? $report->submitted_at->format('d M Y') : '-' }}</td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.report-reviews.show', $report) }}" class="btn btn-primary btn-sm">
                                    {{ in_array($report->status, ['submitted', 'reviewing']) ? 'Review' : 'Lihat' }}
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:40px;" class="text-muted">
                            Belum ada laporan yang diajukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Card Layout --}}
    <div class="mobile-card-list">
        @forelse ($reports as $report)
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
                        <span class="mobile-card-label">Pembuat</span>
                        <span class="mobile-card-value">{{ $report->author->name }}</span>
                    </div>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Diajukan Pada</span>
                        <span class="mobile-card-value">{{ $report->submitted_at ? $report->submitted_at->format('d M Y') : '-' }}</span>
                    </div>
                </div>
                <div class="mobile-card-actions">
                    <a href="{{ route('admin.report-reviews.show', $report) }}" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;">
                        {{ in_array($report->status, ['submitted', 'reviewing']) ? 'Review' : 'Lihat' }}
                    </a>
                </div>
            </div>
        @empty
            <div class="mobile-card-empty">
                Belum ada laporan yang diajukan.
            </div>
        @endforelse
    </div>
</div>
@endsection
