<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Log Aktivitas Sistem — COS Management System</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1E293B; }
        .header { border-bottom: 2px solid #071A52; padding-bottom: 10px; margin-bottom: 14px; }
        .title { font-size: 16px; font-weight: bold; color: #071A52; margin: 0 0 4px 0; }
        .meta { font-size: 9.5px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #071A52; color: #FFFFFF; text-align: left; padding: 6px; font-size: 9px; }
        td { border-bottom: 1px solid #CBD5E1; padding: 5px 6px; vertical-align: top; word-wrap: break-word; }
        tr:nth-child(even) td { background: #F8FAFC; }
        .status-ok { color: #047857; font-weight: bold; }
        .status-fail { color: #B91C1C; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">LAPORAN LOG AKTIVITAS SISTEM (AUDIT TRAIL) — COS MANAGEMENT SYSTEM</h1>
        <div class="meta">
            <strong>Periode:</strong> {{ $periodLabel }} |
            <strong>Diekspor Pada:</strong> {{ $exportedAt }} |
            <strong>Diekspor Oleh:</strong> {{ $exporter }} |
            <strong>Jumlah Aktivitas:</strong> {{ number_format($totalCount) }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:14%;">Waktu (WITA)</th>
                <th style="width:12%;">Pengguna</th>
                <th style="width:11%;">Role</th>
                <th style="width:11%;">Aktivitas</th>
                <th style="width:11%;">Modul</th>
                <th style="width:27%;">Deskripsi</th>
                <th style="width:6%;">Status</th>
                <th style="width:8%;">IP</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->created_at ? $log->created_at->copy()->timezone('Asia/Makassar')->format('d/m/Y H:i:s') : '-' }}</td>
                    <td>{{ $log->username ?? 'Sistem' }}</td>
                    <td>{{ $log->user_role ?? '-' }}</td>
                    <td>{{ $log->action }}</td>
                    <td>{{ $log->module }}</td>
                    <td>{{ $log->description }}</td>
                    <td class="{{ $log->status === 'Success' ? 'status-ok' : 'status-fail' }}">
                        {{ $log->status === 'Success' ? 'Berhasil' : 'Gagal' }}
                    </td>
                    <td>{{ $log->ip_address ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:16px;">Tidak ada data log aktivitas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
