@extends('layouts.admin')

@section('title', 'Riwayat Sesi Pengguna')
@section('page_title', 'Riwayat Sesi Pengguna')
@section('breadcrumb', 'Sistem / Log Aktivitas / Riwayat Sesi')

@section('content')
@include('admin.activity_logs.partials.nav-tabs')

{{-- Ringkasan Sesi Per Pengguna --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Ringkasan Aktivitas Sesi Pengguna</h2>
            <p style="font-size:12.5px; color:var(--text-secondary); margin-top:2px;">
                Status <strong>Online</strong> dihitung berdasarkan aktivitas/heartbeat aktif dalam 5 menit terakhir, bukan dari waktu login terakhir.
            </p>
        </div>
    </div>

    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Role</th>
                    <th>Status Online</th>
                    <th>Login Terakhir (WITA)</th>
                    <th>Logout Terakhir (WITA)</th>
                    <th>Durasi Sesi Terakhir</th>
                    <th>Total Login</th>
                    <th>Login Gagal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usersSummary as $row)
                    <tr>
                        <td class="font-semibold">{{ $row['user']->name }}</td>
                        <td><span class="badge badge-blue">{{ $row['role'] }}</span></td>
                        <td>
                            @if($row['is_online'])
                                <span class="badge badge-green">Online</span>
                            @else
                                <span class="badge badge-gray">Offline</span>
                            @endif
                        </td>
                        <td style="font-size:12.5px;">
                            {{ $row['last_login'] ? $row['last_login']->copy()->timezone('Asia/Makassar')->format('d M Y, H:i:s') : 'Belum pernah' }}
                        </td>
                        <td style="font-size:12.5px;">
                            {{ $row['last_logout'] ? $row['last_logout']->copy()->timezone('Asia/Makassar')->format('d M Y, H:i:s') : '—' }}
                        </td>
                        <td>{{ $row['last_duration'] }}</td>
                        <td><strong>{{ $row['total_logins'] }}x</strong></td>
                        <td>
                            @if($row['failed_logins'] > 0)
                                <span class="badge badge-red">{{ $row['failed_logins'] }}x</span>
                            @else
                                <span class="text-muted">0</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Detail Riwayat Sesi --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header" style="flex-wrap:wrap; gap:12px;">
        <h2 class="card-title">Daftar Riwayat Sesi</h2>
        <form method="GET" action="{{ route('admin.activity-logs.sessions') }}" style="display:flex; gap:8px; flex-wrap:wrap;">
            <select name="user_id" class="form-control" style="min-width:160px;">
                <option value="">Semua Pengguna</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
            <select name="status" class="form-control" style="min-width:140px;">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="logged_out" {{ request('status') === 'logged_out' ? 'selected' : '' }}>Logout</option>
                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Kedaluwarsa</option>
                <option value="terminated" {{ request('status') === 'terminated' ? 'selected' : '' }}>Dihentikan Admin</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
    </div>

    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>IP & Perangkat</th>
                    <th>Waktu Login</th>
                    <th>Waktu Logout / Berakhir</th>
                    <th>Durasi</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sessions as $session)
                    @php
                        $statusBadge = match($session->status) {
                            'active' => $session->isOnline() ? ['badge-green', 'Online / Aktif'] : ['badge-blue', 'Aktif (Idle)'],
                            'logged_out' => ['badge-gray', 'Logout'],
                            'expired' => ['badge-yellow', 'Kedaluwarsa'],
                            'terminated' => ['badge-red', 'Dihentikan Admin'],
                            default => ['badge-gray', $session->status],
                        };
                        $endTime = $session->logout_at ?? $session->expired_at;
                    @endphp
                    <tr>
                        <td>
                            <div class="font-semibold">{{ $session->username }}</div>
                            <div style="font-size:11.5px; color:var(--text-secondary);">{{ $session->user_role ?? 'User' }}</div>
                        </td>
                        <td style="font-size:12px;">
                            <div><code>{{ $session->ip_address ?? '-' }}</code></div>
                            <div style="color:var(--text-secondary);">{{ $session->browser }} / {{ $session->os }}</div>
                        </td>
                        <td style="font-size:12.5px;">
                            {{ $session->login_at ? $session->login_at->copy()->timezone('Asia/Makassar')->format('d M Y, H:i:s') : '-' }}
                        </td>
                        <td style="font-size:12.5px;">
                            {{ $endTime ? $endTime->copy()->timezone('Asia/Makassar')->format('d M Y, H:i:s') : '—' }}
                        </td>
                        <td>{{ $session->formatted_duration }}</td>
                        <td><span class="badge {{ $statusBadge[0] }}">{{ $statusBadge[1] }}</span></td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('admin.activity-logs.index', ['session_id' => $session->session_hash]) }}"
                               class="btn btn-secondary" style="padding:5px 10px; font-size:12px;">
                                Aktivitas
                            </a>

                            @if($session->status === 'active')
                                <form method="POST" action="{{ route('admin.activity-logs.sessions.terminate', $session) }}" style="display:inline;"
                                      onsubmit="return confirm('Hentikan paksa sesi milik {{ $session->username }}?')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger" style="padding:5px 10px; font-size:12px;">
                                        Hentikan
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:32px; color:var(--text-secondary);">
                            Belum ada riwayat sesi yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($sessions->hasPages())
        <div class="card-footer">
            {{ $sessions->links() }}
        </div>
    @endif
</div>

{{-- Riwayat Login Gagal --}}
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Riwayat Login Gagal Terbaru</h2>
    </div>
    <div class="desktop-table-view table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu (WITA)</th>
                    <th>Identitas / Email</th>
                    <th>Keterangan</th>
                    <th>IP Address</th>
                    <th>Perangkat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($failedLogins as $fail)
                    <tr>
                        <td style="font-size:12.5px;">{{ $fail->created_at_wita }}</td>
                        <td class="font-semibold">{{ $fail->username }}</td>
                        <td>{{ $fail->description }}</td>
                        <td><code>{{ $fail->ip_address ?? '-' }}</code></td>
                        <td style="font-size:12px;">{{ $fail->browser }} / {{ $fail->os }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:24px; color:var(--text-secondary);">
                            Tidak ada riwayat login gagal.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
