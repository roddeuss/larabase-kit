<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Services\ActivityLogService;
use App\Services\SocialAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function __construct(
        protected SocialAuthService $socialAuthService,
        protected ActivityLogService $activityLogService
    ) {
    }

    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        try {
            $socialUser = Socialite::driver('google')->user();
            $user = $this->socialAuthService->resolveGoogleUser($socialUser);

            if (! $user->is_active) {
                return redirect()
                    ->route('login')
                    ->with('flash.type', 'error')
                    ->with('flash.message', 'Akun Anda sedang nonaktif. Hubungi administrator.');
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            $user->forceFill([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
                'email_verified_at' => $user->email_verified_at ?: now(),
            ])->save();

            $this->activityLogService->log(
                'login',
                "Login Google berhasil: {$user->name} ({$user->email})",
                [
                    'module' => 'auth',
                    'provider' => 'google',
                    'email' => $user->email,
                    'ip_address' => $request->ip(),
                ],
                $user,
                $user
            );

            return redirect()
                ->intended(RouteServiceProvider::HOME)
                ->with('flash.type', 'success')
                ->with('flash.message', 'Login dengan Google berhasil.');
        } catch (Throwable) {
            return redirect()
                ->route('login')
                ->with('flash.type', 'error')
                ->with('flash.message', 'Autentikasi Google gagal. Silakan coba lagi.');
        }
    }
}
