@extends('layouts.admin')

@section('title', 'Timeline Aktivitas')
@section('page_title', 'Timeline Aktivitas Sistem')
@section('breadcrumb', 'Sistem / Log Aktivitas / Timeline')

@section('content')
@include('admin.activity_logs.partials.nav-tabs')

<div class="card">
    <div class="card-header" style="flex-direction:column; align-items:stretch; gap:12px;">
        <div>
            <h2 class="card-title">Timeline Aktivitas Kronologis</h2>
            <p style="font-size:12.5px; color:var(--text-secondary); margin-top:2px;">
                Riwayat aktivitas pengguna yang dikelompokkan berdasarkan tanggal (WITA).
            </p>
        </div>

        <form method="GET" action="{{ route('admin.activity-logs.timeline') }}"
              style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:10px; align-items:end; background:#F8FAFC; padding:12px; border-radius:10px; border:1px solid var(--border-color);">
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; color:var(--text-secondary); margin-bottom:4px;">Pengguna</label>
                <select name="user_id" class="form-control">
                    <option value="">Semua Pengguna</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; color:var(--text-secondary); margin-bottom:4px;">Tanggal Mulai</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
            </div>
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; color:var(--text-secondary); margin-bottom:4px;">Tanggal Akhir</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
            </div>
            <div style="display:flex; gap:6px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Tampilkan</button>
                @if(request()->hasAny(['user_id', 'date_from', 'date_to']))
                    <a href="{{ route('admin.activity-logs.timeline') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body">
        @forelse($groupedLogs as $dateLabel => $items)
            <div style="margin-bottom:26px;">
                <div style="display:inline-block; background:var(--navy-900); color:#fff; font-size:12.5px; font-weight:600; padding:5px 12px; border-radius:999px; margin-bottom:14px;">
                    {{ $dateLabel }}
                </div>

                <div style="border-left:2px solid #CBD5E1; margin-left:12px; padding-left:20px; display:flex; flex-direction:column; gap:14px;">
                    @foreach($items as $log)
                        @php
                            $dotColor = $log->status === 'Failed' ? '#DC2626' : match($log->action) {
                                'LOGIN' => '#059669',
                                'LOGOUT' => '#64748B',
                                'CREATE' => '#16A34A',
                                'DELETE', 'FORCE_DELETE' => '#DC2626',
                                default => '#1E88E5',
                            };
                            $timeStr = $log->created_at ? $log->created_at->copy()->timezone('Asia/Makassar')->format('H:i:s') : '--:--:--';
                        @endphp
                        <div style="position:relative; background:#F8FAFC; border:1px solid var(--border-color); border-radius:10px; padding:12px 14px;">
                            <span style="position:absolute; left:-27px; top:16px; width:12px; height:12px; border-radius:999px; background:{{ $dotColor }}; border:2px solid #fff; box-shadow:0 0 0 2px #CBD5E1;"></span>
                            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:4px;">
                                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                                    <code style="font-size:12px; font-weight:700; color:var(--navy-900);">{{ $timeStr }} WITA</code>
                                    <span class="badge badge-gray" style="font-size:11px;">{{ $log->module }}</span>
                                    <span class="badge {{ $log->status === 'Success' ? 'badge-blue' : 'badge-red' }}" style="font-size:11px;">{{ $log->action }}</span>
                                </div>
                                <span style="font-size:12px; color:var(--text-secondary);">
                                    Oleh: <strong>{{ $log->username ?? 'Sistem' }}</strong>
                                </span>
                            </div>
                            <div style="font-size:13.5px; color:var(--text-primary); line-height:1.45;">
                                {{ $log->description }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div style="text-align:center; padding:40px; color:var(--text-secondary);">
                Belum ada aktivitas untuk ditampilkan pada timeline.
            </div>
        @endforelse
    </div>

    @if($logs->hasPages())
        <div class="card-footer">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
