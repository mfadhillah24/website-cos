<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Log Aktivitas Sistem</title>
</head>
<body>
    <table>
        <tr>
            <th colspan="9" style="font-size:14px; font-weight:bold; text-align:left;">
                Laporan Log Aktivitas Sistem (Audit Trail) — COS Management System
            </th>
        </tr>
        <tr>
            <td colspan="9">
                Periode: {{ $periodLabel }} | Diekspor Pada: {{ $exportedAt }} | Oleh: {{ $exporter }} | Total Aktivitas: {{ $totalCount }}
            </td>
        </tr>
        <tr><td colspan="9"></td></tr>
        <tr style="background:#071A52; color:#FFFFFF; font-weight:bold;">
            <th>ID</th>
            <th>Waktu (WITA)</th>
            <th>Pengguna</th>
            <th>Role</th>
            <th>Aktivitas</th>
            <th>Modul</th>
            <th>Deskripsi</th>
            <th>Status</th>
            <th>IP Address</th>
        </tr>
        @foreach($logs as $log)
            <tr>
                <td>{{ $log->id }}</td>
                <td>{{ $log->created_at_wita }}</td>
                <td>{{ $log->username ?? 'Sistem' }}</td>
                <td>{{ $log->user_role ?? '-' }}</td>
                <td>{{ $log->action }}</td>
                <td>{{ $log->module }}</td>
                <td>{{ $log->description }}</td>
                <td>{{ $log->status }}</td>
                <td>{{ $log->ip_address ?? '-' }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
