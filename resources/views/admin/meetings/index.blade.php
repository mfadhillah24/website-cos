@extends('layouts.admin')

@section('title', 'Rapat Organisasi')
@section('page_title', 'Rapat Organisasi')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Rapat Organisasi</h2>
        <a href="{{ route('admin.meetings.create') }}" class="btn btn-primary">Tambah Baru</a>
    </div>

    <div class="desktop-table-view table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Topik</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Peserta Hadir</th>
                    <th>Notulen</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($meetings as $meeting)
                    @php
                        $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                                  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        $tgl = $meeting->meeting_date;
                        $tanggalFmt = $tgl->day . ' ' . $bulan[$tgl->month] . ' ' . $tgl->year;
                        $waktuFmt = '';
                        if ($meeting->start_time && $meeting->end_time) {
                            $waktuFmt = \Carbon\Carbon::parse($meeting->start_time)->format('H:i')
                                      . ' – '
                                      . \Carbon\Carbon::parse($meeting->end_time)->format('H:i')
                                      . ' WITA';
                        } elseif ($meeting->start_time) {
                            $waktuFmt = \Carbon\Carbon::parse($meeting->start_time)->format('H:i') . ' WITA';
                        }
                    @endphp
                    <tr>
                        <td style="font-weight:600;">{{ $meeting->title }}</td>
                        <td>{{ $tanggalFmt }}</td>
                        <td>{{ $waktuFmt ?: '—' }}</td>
                        <td>
                            @if ($meeting->attendance_count !== null)
                                {{ $meeting->attendance_count }} orang
                            @else
                                <span style="color:#94a3b8;">—</span>
                            @endif
                        </td>
                        <td>
                            @if ($meeting->minute)
                                <span style="color:#16a34a; font-weight:500;">✓ Ada</span>
                            @else
                                <span style="color:#94a3b8;">Belum</span>
                            @endif
                        </td>
                        <td style="text-align:right">
                            <a href="{{ route('admin.meetings.show', $meeting) }}" class="btn btn-secondary btn-sm">Lihat</a>
                            <a href="{{ route('admin.meetings.edit', $meeting) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.meetings.destroy', $meeting) }}" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus rapat ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:20px;">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Card Layout --}}
    <div class="mobile-card-list">
        @forelse ($meetings as $meeting)
            @php
                $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                          'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $tgl = $meeting->meeting_date;
                $tanggalFmt = $tgl->day . ' ' . $bulan[$tgl->month] . ' ' . $tgl->year;
                $waktuFmt = '';
                if ($meeting->start_time && $meeting->end_time) {
                    $waktuFmt = \Carbon\Carbon::parse($meeting->start_time)->format('H:i')
                              . ' – '
                              . \Carbon\Carbon::parse($meeting->end_time)->format('H:i')
                              . ' WITA';
                } elseif ($meeting->start_time) {
                    $waktuFmt = \Carbon\Carbon::parse($meeting->start_time)->format('H:i') . ' WITA';
                }
            @endphp
            <div class="mobile-data-card">
                <div class="mobile-card-header">
                    <div>
                        <div class="mobile-card-title">{{ $meeting->title }}</div>
                        <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">{{ $tanggalFmt }}</div>
                    </div>
                    <div>
                        @if ($meeting->minute)
                            <span class="badge badge-green">✓ Ada Notulen</span>
                        @else
                            <span class="badge badge-gray">Belum Notulen</span>
                        @endif
                    </div>
                </div>
                <div class="mobile-card-body">
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Waktu</span>
                        <span class="mobile-card-value">{{ $waktuFmt ?: '—' }}</span>
                    </div>
                    <div class="mobile-card-row">
                        <span class="mobile-card-label">Peserta Hadir</span>
                        <span class="mobile-card-value">
                            @if ($meeting->attendance_count !== null)
                                {{ $meeting->attendance_count }} orang
                            @else
                                <span style="color:var(--text-secondary);">—</span>
                            @endif
                        </span>
                    </div>
                </div>
                <div class="mobile-card-actions">
                    <a href="{{ route('admin.meetings.show', $meeting) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;">Lihat</a>
                    <a href="{{ route('admin.meetings.edit', $meeting) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;">Edit</a>
                    <form method="POST" action="{{ route('admin.meetings.destroy', $meeting) }}" style="display:inline-flex;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus rapat ini?')">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="mobile-card-empty">
                Belum ada data rapat.
            </div>
        @endforelse
    </div>

    @if ($meetings->hasPages())
        <div style="padding:16px;">
            {{ $meetings->links() }}
        </div>
    @endif
</div>
@endsection