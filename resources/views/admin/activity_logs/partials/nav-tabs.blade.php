<div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:20px; border-bottom:1px solid var(--border-color); padding-bottom:12px;">
    <a href="{{ route('admin.activity-logs.index') }}"
       class="btn {{ request()->routeIs('admin.activity-logs.index') ? 'btn-primary' : 'btn-secondary' }}"
       style="display:inline-flex; align-items:center; gap:6px;">
        <x-lucide-list class="w-4 h-4" />
        Log Aktivitas
    </a>

    <a href="{{ route('admin.activity-logs.timeline') }}"
       class="btn {{ request()->routeIs('admin.activity-logs.timeline') ? 'btn-primary' : 'btn-secondary' }}"
       style="display:inline-flex; align-items:center; gap:6px;">
        <x-lucide-clock class="w-4 h-4" />
        Timeline Aktivitas
    </a>

    @can('manage_user_sessions')
    <a href="{{ route('admin.activity-logs.sessions') }}"
       class="btn {{ request()->routeIs('admin.activity-logs.sessions') ? 'btn-primary' : 'btn-secondary' }}"
       style="display:inline-flex; align-items:center; gap:6px;">
        <x-lucide-monitor-smartphone class="w-4 h-4" />
        Riwayat Sesi Pengguna
    </a>
    @endcan
</div>
