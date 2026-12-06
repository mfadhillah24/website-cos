<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\UserSession;
use App\Services\ActivityLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityLogController extends Controller
{
    private const MONTH_NAMES_ID = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function index(Request $request): View
    {
        $this->authorize('view_activity_logs');

        // Log audit access once on initial page load (avoid logging every pagination click)
        if (!$request->has('page')) {
            ActivityLogger::log(
                'VIEW_AUDIT_LOG',
                'Audit Trail',
                Auth::user()->name . ' mengakses halaman Log Aktivitas Sistem.'
            );
        }

        $query = $this->buildFilteredQuery($request);
        $logs = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(20)->withQueryString();

        // Dynamic dashboard summary statistics
        $todayStart = now('Asia/Makassar')->startOfDay()->utc();
        $stats = [
            'total_activities'  => ActivityLog::count(),
            'today_activities'  => ActivityLog::where('created_at', '>=', now('Asia/Makassar')->startOfDay())->count(),
            'active_users'      => UserSession::where('status', 'active')
                ->where('last_activity_at', '>=', now()->subMinutes(5))
                ->distinct('user_id')
                ->count('user_id'),
            'total_changes'     => ActivityLog::whereIn('action', [
                'CREATE', 'UPDATE', 'DELETE', 'RESTORE', 'FORCE_DELETE', 'STATUS_CHANGE', 'PERMISSION_CHANGE', 'ROLE_CHANGE',
            ])->count(),
            'failed_activities' => ActivityLog::where('status', 'Failed')->count(),
        ];

        $modules = ActivityLog::query()->select('module')->distinct()->orderBy('module')->pluck('module');
        $actions = ActivityLog::query()->select('action')->distinct()->orderBy('action')->pluck('action');
        $roles   = Role::orderBy('name')->pluck('name');

        return view('admin.activity_logs.index', compact('logs', 'stats', 'modules', 'actions', 'roles'));
    }

    public function show(ActivityLog $activityLog): JsonResponse
    {
        $this->authorize('view_activity_logs');

        $oldValues = $activityLog->old_values ?? [];
        $newValues = $activityLog->new_values ?? [];
        $allKeys = array_unique(array_merge(array_keys($oldValues), array_keys($newValues)));

        $diffRows = [];
        foreach ($allKeys as $key) {
            $hasOld = array_key_exists($key, $oldValues);
            $hasNew = array_key_exists($key, $newValues);

            $changeType = 'unchanged';
            if (!$hasOld && $hasNew) {
                $changeType = 'added';
            } elseif ($hasOld && !$hasNew) {
                $changeType = 'removed';
            } elseif (($oldValues[$key] ?? null) !== ($newValues[$key] ?? null)) {
                $changeType = 'updated';
            }

            $diffRows[] = [
                'attribute'   => $key,
                'old'         => $hasOld ? $this->formatDisplayValue($oldValues[$key]) : '—',
                'new'         => $hasNew ? $this->formatDisplayValue($newValues[$key]) : '—',
                'change_type' => $changeType,
            ];
        }

        return response()->json([
            'id'              => $activityLog->id,
            'username'        => $activityLog->username ?? 'Sistem / Anonim',
            'user_role'       => $activityLog->user_role ?? '—',
            'created_at_wita' => $activityLog->created_at_wita,
            'action'          => $activityLog->action,
            'module'          => $activityLog->module,
            'description'     => $activityLog->description,
            'subject_type'    => $activityLog->subject_type ? class_basename($activityLog->subject_type) : '—',
            'subject_id'      => $activityLog->subject_id ?? '—',
            'ip_address'      => $activityLog->ip_address ?? '—',
            'browser'         => $activityLog->browser ?? '—',
            'os'              => $activityLog->os ?? '—',
            'user_agent'      => $activityLog->user_agent ?? '—',
            'request_method'  => $activityLog->request_method ?? '—',
            'request_url'     => $activityLog->request_url ?? '—',
            'status'          => $activityLog->status,
            'request_id'      => $activityLog->request_id ?? '—',
            'integrity_valid' => $activityLog->verifyIntegrity(),
            'diff_rows'       => $diffRows,
        ]);
    }

    public function timeline(Request $request): View
    {
        $this->authorize('view_activity_logs');

        $query = ActivityLog::query()->with('user');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', Carbon::parse($request->date_from, 'Asia/Makassar')->startOfDay());
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to, 'Asia/Makassar')->endOfDay());
        }

        $logs = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(50)->withQueryString();

        $groupedLogs = $logs->getCollection()->groupBy(function (ActivityLog $log) {
            if (!$log->created_at) {
                return 'Tanggal Tidak Diketahui';
            }
            $dt = $log->created_at->copy()->timezone('Asia/Makassar');
            return $dt->format('d') . ' ' . self::MONTH_NAMES_ID[(int) $dt->format('n')] . ' ' . $dt->format('Y');
        });

        $users = User::orderBy('name')->get(['id', 'name']);

        return view('admin.activity_logs.timeline', compact('logs', 'groupedLogs', 'users'));
    }

    public function sessions(Request $request): View
    {
        $this->authorize('manage_user_sessions');

        $sessionsQuery = UserSession::query()->with(['user', 'terminator']);

        if ($request->filled('user_id')) {
            $sessionsQuery->where('user_id', $request->integer('user_id'));
        }
        if ($request->filled('status')) {
            $sessionsQuery->where('status', $request->status);
        }

        $sessions = $sessionsQuery->orderByDesc('login_at')->paginate(20)->withQueryString();

        // Per-user session summary
        $usersSummary = User::with('roles')
            ->orderBy('name')
            ->get()
            ->map(function (User $user) {
                $userSessions = UserSession::where('user_id', $user->id);
                $lastLogin = (clone $userSessions)->orderByDesc('login_at')->first();
                $lastLogout = (clone $userSessions)->whereNotNull('logout_at')->orderByDesc('logout_at')->first();
                $activeSession = (clone $userSessions)
                    ->where('status', 'active')
                    ->where('last_activity_at', '>=', now()->subMinutes(5))
                    ->orderByDesc('last_activity_at')
                    ->first();

                return [
                    'user'          => $user,
                    'role'          => $user->getRoleNames()->implode(', ') ?: 'User',
                    'is_online'     => $activeSession !== null,
                    'last_login'    => $lastLogin?->login_at,
                    'last_logout'   => $lastLogout?->logout_at,
                    'last_duration' => $lastLogin?->formatted_duration ?? '-',
                    'total_logins'  => (clone $userSessions)->count(),
                    'failed_logins' => ActivityLog::where('action', 'LOGIN_FAILED')
                        ->where(function ($q) use ($user) {
                            $q->where('user_id', $user->id)->orWhere('username', $user->email);
                        })->count(),
                ];
            });

        $failedLogins = ActivityLog::where('action', 'LOGIN_FAILED')
            ->orderByDesc('created_at')
            ->limit(15)
            ->get();

        $users = User::orderBy('name')->get(['id', 'name']);

        return view('admin.activity_logs.sessions', compact('sessions', 'usersSummary', 'failedLogins', 'users'));
    }

    public function terminateSession(UserSession $userSession): RedirectResponse
    {
        $this->authorize('manage_user_sessions');

        $currentHash = ActivityLogger::hashSessionId(request()->session()->getId());
        if ($userSession->session_hash === $currentHash) {
            return back()->with('error', 'Anda tidak dapat menghentikan sesi Anda sendiri yang sedang aktif.');
        }

        if ($userSession->status !== 'active') {
            return back()->with('error', 'Sesi ini sudah tidak aktif.');
        }

        $now = now();
        $duration = $userSession->login_at
            ? max(0, (int) $userSession->login_at->diffInSeconds($now))
            : null;

        $userSession->update([
            'status'           => 'terminated',
            'logout_at'        => $now,
            'duration_seconds' => $duration,
            'terminated_by'    => Auth::id(),
        ]);

        ActivityLogger::logAuth(
            'SESSION_TERMINATED',
            Auth::user()->name . " menghentikan sesi aktif milik {$userSession->username}.",
            $userSession->user,
            'Success',
            [
                'session_id' => $userSession->session_hash,
                'new_values' => ['terminated_by' => Auth::user()->name],
            ]
        );

        return back()->with('success', "Sesi milik {$userSession->username} berhasil dihentikan.");
    }

    public function heartbeat(Request $request): JsonResponse
    {
        if (!Auth::check() || !$request->hasSession()) {
            return response()->json(['ok' => false], 401);
        }

        $sessionHash = ActivityLogger::hashSessionId($request->session()->getId());
        $userSession = UserSession::where('session_hash', $sessionHash)->latest('id')->first();

        if ($userSession && $userSession->status === 'terminated') {
            return response()->json(['ok' => false, 'terminated' => true], 401);
        }

        if ($userSession && $userSession->status === 'active') {
            $userSession->update(['last_activity_at' => now()]);
        }

        return response()->json(['ok' => true]);
    }

    public function export(Request $request)
    {
        $this->authorize('export_activity_logs');

        $format = strtolower((string) $request->query('format', 'csv'));
        if (!in_array($format, ['csv', 'excel', 'pdf'], true)) {
            $format = 'csv';
        }

        $logs = $this->buildFilteredQuery($request)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5000)
            ->get();

        $exportedAt = now('Asia/Makassar')->format('d M Y, H:i:s') . ' WITA';
        $exporter = Auth::user()->name;
        $periodLabel = $this->buildPeriodLabel($request);
        $filters = $request->only(['search', 'role', 'action', 'module', 'status', 'date_from', 'date_to', 'range']);

        ActivityLogger::logExport(
            'Audit Trail',
            strtoupper($format),
            "{$exporter} mengekspor {$logs->count()} data Log Aktivitas Sistem dalam format " . strtoupper($format) . '.',
            $filters
        );

        $filenameBase = 'activity-logs-' . now('Asia/Makassar')->format('Ymd-His');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.activity_logs.pdf', [
                'logs'        => $logs,
                'exportedAt'  => $exportedAt,
                'exporter'    => $exporter,
                'periodLabel' => $periodLabel,
                'totalCount'  => $logs->count(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download("{$filenameBase}.pdf");
        }

        if ($format === 'excel') {
            $html = view('admin.activity_logs.excel', [
                'logs'        => $logs,
                'exportedAt'  => $exportedAt,
                'exporter'    => $exporter,
                'periodLabel' => $periodLabel,
                'totalCount'  => $logs->count(),
            ])->render();

            return response($html, 200, [
                'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$filenameBase}.xls\"",
                'Cache-Control'       => 'max-age=0',
            ]);
        }

        // Default: CSV
        return new StreamedResponse(function () use ($logs, $exportedAt, $exporter, $periodLabel) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Laporan Log Aktivitas Sistem — COS Management System']);
            fputcsv($handle, ['Periode', $periodLabel, 'Diekspor Pada', $exportedAt, 'Oleh', $exporter, 'Total Aktivitas', $logs->count()]);
            fputcsv($handle, []);
            fputcsv($handle, ['ID', 'Waktu (WITA)', 'Pengguna', 'Role', 'Aktivitas', 'Modul', 'Deskripsi', 'Status', 'IP Address', 'Browser', 'OS', 'URL']);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->id,
                    $log->created_at_wita,
                    $log->username,
                    $log->user_role,
                    $log->action,
                    $log->module,
                    $log->description,
                    $log->status,
                    $log->ip_address,
                    $log->browser,
                    $log->os,
                    $log->request_url,
                ]);
            }

            fclose($handle);
        }, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filenameBase}.csv\"",
        ]);
    }

    protected function buildFilteredQuery(Request $request): Builder
    {
        $query = ActivityLog::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function (Builder $q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('user_role', 'like', '%' . $request->role . '%');
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('session_id')) {
            $query->where('session_id', $request->session_id);
        }

        if ($request->filled('range')) {
            $nowWita = now('Asia/Makassar');
            match ($request->range) {
                'today'      => $query->where('created_at', '>=', $nowWita->copy()->startOfDay()),
                '7days'      => $query->where('created_at', '>=', $nowWita->copy()->subDays(7)->startOfDay()),
                '30days'     => $query->where('created_at', '>=', $nowWita->copy()->subDays(30)->startOfDay()),
                'this_month' => $query->where('created_at', '>=', $nowWita->copy()->startOfMonth()),
                default      => null,
            };
        }

        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', Carbon::parse($request->date_from, 'Asia/Makassar')->startOfDay());
        }

        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to, 'Asia/Makassar')->endOfDay());
        }

        return $query;
    }

    protected function buildPeriodLabel(Request $request): string
    {
        if ($request->filled('date_from') || $request->filled('date_to')) {
            $from = $request->date_from ?: 'Awal';
            $to   = $request->date_to ?: 'Sekarang';
            return "{$from} s/d {$to}";
        }

        return match ($request->range) {
            'today'      => 'Hari Ini',
            '7days'      => '7 Hari Terakhir',
            '30days'     => '30 Hari Terakhir',
            'this_month' => 'Bulan Ini',
            default      => 'Semua Waktu',
        };
    }

    protected function formatDisplayValue(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }
        if (is_bool($value)) {
            return $value ? 'Ya' : 'Tidak';
        }
        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return (string) $value;
    }
}
