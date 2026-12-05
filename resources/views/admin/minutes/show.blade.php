@extends('layouts.admin')

@section('title', 'Detail Notulen Rapat')
@section('page_title', 'Detail Notulen Rapat')

@section('content')
<div class="card">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
        <h2 class="card-title">Detail Notulen Rapat</h2>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('admin.minutes.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            <a href="{{ route('admin.minutes.edit', $minute) }}" class="btn btn-secondary btn-sm">Edit</a>
            <a href="{{ route('admin.minutes.pdf', $minute) }}" class="btn btn-primary btn-sm" target="_blank">🖨️ Cetak PDF</a>
        </div>
    </div>
    <div class="card-body">

        @if (session('success'))
            <div style="margin-bottom:16px; padding:12px; border-radius:6px; background:#dcfce7; border:1px solid #86efac; color:#166534;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Info Rapat --}}
        @if ($minute->meeting)
        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px; margin-bottom:20px;">
            <p style="font-size:11px; text-transform:uppercase; letter-spacing:.05em; color:#64748b; font-weight:600; margin-bottom:10px;">Informasi Rapat</p>
            @php
                $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                          'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $mtg = $minute->meeting;
                $tgl = $mtg->meeting_date;
                $tanggalFmt = $tgl->day . ' ' . $bulan[$tgl->month] . ' ' . $tgl->year;
                $waktuFmt = '';
                if ($mtg->start_time && $mtg->end_time) {
                    $waktuFmt = \Carbon\Carbon::parse($mtg->start_time)->format('H:i')
                              . ' – '
                              . \Carbon\Carbon::parse($mtg->end_time)->format('H:i')
                              . ' WITA';
                } elseif ($mtg->start_time) {
                    $waktuFmt = \Carbon\Carbon::parse($mtg->start_time)->format('H:i') . ' WITA';
                }
            @endphp
            <div class="table-wrap" style="border:none; box-shadow:none; padding:0;">
                <table style="width:100%; border-collapse:collapse; min-width:auto;">
                    <tr>
                        <th style="width:140px; min-width:120px; text-align:left; padding:6px 8px; font-weight:500; color:#475569; vertical-align:top;">Topik</th>
                        <td style="padding:6px 8px; color:#1e293b; word-break:break-word;">{{ $mtg->title }}</td>
                    </tr>
                    <tr>
                        <th style="text-align:left; padding:6px 8px; font-weight:500; color:#475569;">Tanggal</th>
                        <td style="padding:6px 8px; color:#1e293b;">{{ $tanggalFmt }}</td>
                    </tr>
                    @if ($waktuFmt)
                    <tr>
                        <th style="text-align:left; padding:6px 8px; font-weight:500; color:#475569;">Waktu</th>
                        <td style="padding:6px 8px; color:#1e293b;">{{ $waktuFmt }}</td>
                    </tr>
                    @endif
                    @if ($mtg->location)
                    <tr>
                        <th style="text-align:left; padding:6px 8px; font-weight:500; color:#475569;">Lokasi</th>
                        <td style="padding:6px 8px; color:#1e293b;">{{ $mtg->location }}</td>
                    </tr>
                    @endif
                    @if ($mtg->attendance_count !== null)
                    <tr>
                        <th style="text-align:left; padding:6px 8px; font-weight:500; color:#475569;">Jumlah Peserta Hadir</th>
                        <td style="padding:6px 8px; color:#1e293b;">{{ $mtg->attendance_count }} orang</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
        @endif

        {{-- Info Notulen --}}
        <div class="table-wrap">
            <table class="table" style="width: 100%;">
                <tr>
                    <th style="width:160px; min-width:130px; padding:10px 8px; vertical-align:top;">Pemimpin</th>
                    <td style="padding:10px 8px;">{{ $minute->leader ?: '—' }}</td>
                </tr>
                <tr>
                    <th style="padding:10px 8px; vertical-align:top;">Notulis</th>
                    <td style="padding:10px 8px;">{{ $minute->notulist ?: '—' }}</td>
                </tr>
                <tr>
                    <th style="padding:10px 8px; vertical-align:top;">Agenda Rapat</th>
                    <td style="padding:10px 8px; white-space:pre-wrap; word-break:break-word;">{{ $minute->meeting->agenda ?? '—' }}</td>
                </tr>
                <tr>
                    <th style="padding:10px 8px; vertical-align:top;">Hasil Pembahasan</th>
                    <td style="padding:10px 8px; white-space:pre-wrap; word-break:break-word;">{{ $minute->discussion_results }}</td>
                </tr>
                <tr>
                    <th style="padding:10px 8px; vertical-align:top;">Keputusan</th>
                    <td style="padding:10px 8px; white-space:pre-wrap; word-break:break-word;">{{ $minute->decisions ?: '—' }}</td>
                </tr>
            </table>
        </div>

    </div>
</div>
@endsection