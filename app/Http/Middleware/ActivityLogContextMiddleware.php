<?php

namespace App\Http\Middleware;

use App\Models\UserSession;
use App\Services\ActivityLogger;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ActivityLogContextMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Assign unique Request ID for correlation across all logs in this HTTP request
        app()->instance('audit.request_id', (string) Str::uuid());

        // 2. Sweep expired sessions at most once every 60 seconds
        if (Cache::add('audit_session_sweep_lock', true, 60)) {
            $this->expireStaleSessions();
        }

        // 3. Track authenticated session state & check admin termination
        if (Auth::check() && $request->hasSession()) {
            $sessionHash = ActivityLogger::hashSessionId($request->session()->getId());
            $userSession = UserSession::where('session_hash', $sessionHash)
                ->latest('id')
                ->first();

            if ($userSession) {
                if ($userSession->status === 'terminated') {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    if ($request->expectsJson()) {
                        return response()->json(['message' => 'Sesi Anda telah dihentikan oleh administrator.'], 401);
                    }

                    return redirect()->route('login')
                        ->withErrors(['email' => 'Sesi Anda telah dihentikan oleh administrator.']);
                }

                // Update last_activity_at at most once per 60 seconds to keep DB writes minimal
                if ($userSession->status === 'active' && (!$userSession->last_activity_at || $userSession->last_activity_at->lt(now()->subSeconds(60)))) {
                    $userSession->update(['last_activity_at' => now()]);
                }
            }
        }

        $response = $next($request);

        // 4. Log 403 Forbidden (unauthorized page/API access attempts)
        if ($response->getStatusCode() === 403 && Auth::check()) {
            ActivityLogger::logAccessDenied(
                Auth::user()->name . ' mencoba mengakses halaman atau fitur tanpa izin: ' . $request->path(),
                'Keamanan'
            );
        }

        return $response;
    }

    protected function expireStaleSessions(): void
    {
        try {
            $lifetimeMinutes = (int) config('session.lifetime', 120);
            $cutoff = now()->subMinutes($lifetimeMinutes);

            $staleSessions = UserSession::where('status', 'active')
                ->where('last_activity_at', '<', $cutoff)
                ->limit(50)
                ->get();

            foreach ($staleSessions as $session) {
                $expiredAt = $session->last_activity_at
                    ? $session->last_activity_at->copy()->addMinutes($lifetimeMinutes)
                    : now();

                $duration = $session->login_at
                    ? max(0, (int) $session->login_at->diffInSeconds($expiredAt))
                    : null;

                $session->update([
                    'status'           => 'expired',
                    'expired_at'       => $expiredAt,
                    'duration_seconds' => $duration,
                ]);

                ActivityLogger::logAuth(
                    'SESSION_EXPIRED',
                    "Sesi pengguna {$session->username} kedaluwarsa karena tidak ada aktivitas selama {$lifetimeMinutes} menit.",
                    $session->user,
                    'Success',
                    [
                        'username'   => $session->username,
                        'user_role'  => $session->user_role,
                        'ip_address' => $session->ip_address,
                        'user_agent' => $session->user_agent,
                        'session_id' => $session->session_hash,
                    ]
                );
            }
        } catch (\Throwable) {
            // Ignore when database/tables are not yet initialized
        }
    }
}
