<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {
    }

    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        $this->activityLogService->log(
            'login',
            "Login berhasil: {$user->name} ({$user->email})",
            [
                'module' => 'auth',
                'email' => $user->email,
                'ip_address' => $request->ip(),
            ],
            $user,
            $user
        );

        return redirect()
            ->intended(RouteServiceProvider::HOME)
            ->with('flash.type', 'success')
            ->with('flash.message', 'Login berhasil.');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            $this->activityLogService->log(
                'logout',
                "Logout: {$user->name} ({$user->email})",
                [
                    'module' => 'auth',
                    'email' => $user->email,
                ],
                $user,
                $user
            );
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('flash.type', 'success')
            ->with('flash.message', 'Logout berhasil.');
    }
}
