<?php

namespace App\Services;

use App\Models\SocialAccount;
use App\Models\User;
use InvalidArgumentException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as SocialiteUser;

class SocialAuthService
{
    public function resolveGoogleUser(SocialiteUser $socialUser): User
    {
        return DB::transaction(function () use ($socialUser): User {
            $account = SocialAccount::query()
                ->with('user')
                ->where('provider_name', 'google')
                ->where('provider_id', $socialUser->getId())
                ->first();

            if ($account?->user) {
                $this->syncSocialAccount($account, $socialUser);

                return $account->user;
            }

            $email = $socialUser->getEmail();

            throw_if(blank($email), InvalidArgumentException::class, 'Google account email is required.');

            $user = User::query()->firstOrCreate(
                ['email' => $email],
                [
                    'name' => $socialUser->getName() ?: $socialUser->getNickname() ?: 'Google User',
                    'email_verified_at' => now(),
                    'password' => Hash::make(Str::random(32)),
                    'is_active' => true,
                ]
            );

            SocialAccount::query()->updateOrCreate(
                [
                    'provider_name' => 'google',
                    'provider_id' => $socialUser->getId(),
                ],
                [
                    'user_id' => $user->id,
                    'provider_email' => $email,
                    'provider_avatar' => $socialUser->getAvatar(),
                ]
            );

            if ($user->roles()->doesntExist()) {
                $defaultRole = config('larabasekit.social_default_role');

                if ($defaultRole) {
                    $user->assignRole($defaultRole);
                }
            }

            return $user;
        });
    }

    protected function syncSocialAccount(SocialAccount $account, SocialiteUser $socialUser): void
    {
        $account->update([
            'provider_email' => $socialUser->getEmail(),
            'provider_avatar' => $socialUser->getAvatar(),
        ]);
    }
}
