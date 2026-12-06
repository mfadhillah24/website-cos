<?php

namespace App\Listeners;

use App\Models\User;
use App\Models\UserSession;
use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Events\Dispatcher;

class AuthAuditSubscriber
{
    public function handleLogin(Login $event): void
    {
        /** @var User $user */
        $user = $event->user;
        $request = request();

        // If user is inactive, LoginController immediately logs them out; we handle that in LoginController
        if (isset($user->is_active) && !$user->is_active) {
            return;
        }

        $sessionId = $request && $request->hasSession() ? $request->session()->getId() : null;
        $sessionHash = ActivityLogger::hashSessionId($sessionId);
        $ua = $request?->userAgent();
        $parsedUa = ActivityLogger::parseUserAgent($ua);
        $roleNames = method_exists($user, 'getRoleNames') ? ($user->getRoleNames()->implode(', ') ?: 'User') : 'User';

        if ($sessionHash) {
            UserSession::create([
                'user_id'          => $user->id,
                'session_hash'     => $sessionHash,
                'username'         => $user->name,
                'user_role'        => $roleNames,
                'ip_address'       => $request?->ip(),
                'user_agent'       => $ua,
                'browser'          => $parsedUa['browser'],
                'os'               => $parsedUa['os'],
                'login_at'         => now(),
                'last_activity_at' => now(),
                'status'           => 'active',
            ]);
        }

        ActivityLogger::logAuth(
            'LOGIN',
            "{$user->name} berhasil login ke sistem.",
            $user,
            'Success',
            ['session_id' => $sessionHash]
        );
    }

    public function handleFailed(Failed $event): void
    {
        $email = $event->credentials['email'] ?? 'tidak diketahui';
        /** @var User|null $user */
        $user = $event->user instanceof User ? $event->user : null;

        ActivityLogger::logAuth(
            'LOGIN_FAILED',
            "Percobaan login gagal untuk email: {$email}.",
            $user,
            'Failed',
            [
                'username'   => $user?->name ?? $email,
                'new_values' => ['email' => $email],
            ]
        );
    }

    public function handleLogout(Logout $event): void
    {
        /** @var User|null $user */
        $user = $event->user instanceof User ? $event->user : null;
        if (!$user) {
            return;
        }

        $request = request();
        $sessionId = $request && $request->hasSession() ? $request->session()->getId() : null;
        $sessionHash = ActivityLogger::hashSessionId($sessionId);

        $userSession = null;
        if ($sessionHash) {
            $userSession = UserSession::where('session_hash', $sessionHash)
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->latest('id')
                ->first();
        }

        if (!$userSession) {
            $userSession = UserSession::where('user_id', $user->id)
                ->where('status', 'active')
                ->latest('id')
                ->first();
        }

        if ($userSession) {
                $logoutAt = now();
                $duration = $userSession->login_at
                    ? max(0, (int) $userSession->login_at->diffInSeconds($logoutAt))
                    : null;

                $userSession->update([
                    'status'           => 'logged_out',
                    'logout_at'        => $logoutAt,
                    'last_activity_at' => $logoutAt,
                    'duration_seconds' => $duration,
                ]);
        }

        ActivityLogger::logAuth(
            'LOGOUT',
            "{$user->name} melakukan logout dari sistem.",
            $user,
            'Success',
            ['session_id' => $sessionHash]
        );
    }

    public function handlePasswordReset(PasswordReset $event): void
    {
        /** @var User|null $user */
        $user = $event->user instanceof User ? $event->user : null;
        if (!$user) {
            return;
        }

        ActivityLogger::logAuth(
            'PASSWORD_RESET',
            "{$user->name} berhasil melakukan reset password.",
            $user,
            'Success'
        );
    }

    public function subscribe(Dispatcher $events): array
    {
        return [
            Login::class         => 'handleLogin',
            Failed::class        => 'handleFailed',
            Logout::class        => 'handleLogout',
            PasswordReset::class => 'handlePasswordReset',
        ];
    }
}
