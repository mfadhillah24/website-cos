<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Tampilkan form login.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            // Cek apakah akun aktif
            if (!$user->is_active) {
                \App\Services\ActivityLogger::logAuth(
                    'LOGIN_FAILED',
                    "Percobaan login ditolak karena akun {$user->name} ({$user->email}) berstatus nonaktif.",
                    $user,
                    'Failed',
                    ['new_values' => ['email' => $user->email, 'is_active' => false]]
                );

                \App\Services\ActivityLogger::withoutLogging(function () use ($request) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                });

                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Akun Anda telah dinonaktifkan. Hubungi administrator.']);
            }

            $oldSessionHash = \App\Services\ActivityLogger::hashSessionId($request->session()->getId());
            $request->session()->regenerate();
            $newSessionHash = \App\Services\ActivityLogger::hashSessionId($request->session()->getId());

            if ($oldSessionHash && $newSessionHash && $oldSessionHash !== $newSessionHash) {
                \App\Models\UserSession::where('session_hash', $oldSessionHash)
                    ->where('user_id', $user->id)
                    ->update(['session_hash' => $newSessionHash]);
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password tidak valid.']);
    }

    /**
     * Proses logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
