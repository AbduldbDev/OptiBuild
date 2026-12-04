<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthService
{
    public function handleCallback()
    {
        $googleUser = Socialite::driver('google')->user();

        $user = User::where('google_id', $googleUser->getId())->first();

        if ($user) {
            return $this->loginExistingUser($user);
        }

        $existingUser = User::where('email', $googleUser->getEmail())->first();

        if ($existingUser) {
            return $this->linkGoogleAccount($existingUser, $googleUser);
        }

        return $this->createNewUser($googleUser);
    }

    protected function loginExistingUser(User $user): array
    {
        if (!$user->is_verified) {
            $user->update(['is_verified' => true]);
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        return [
            'success' => true,
            'message' => 'Welcome back!',
            'redirect' => '/dashboard'
        ];
    }

    protected function linkGoogleAccount(User $user, $googleUser): array
    {
        $user->update([
            'google_id' => $googleUser->getId(),
            'avatar' => $googleUser->getAvatar(),
            'is_verified' => true,
        ]);

        Auth::login($user, true);
        request()->session()->regenerate();

        return [
            'success' => true,
            'message' => 'Google account linked successfully!',
            'redirect' => '/dashboard'
        ];
    }

    protected function createNewUser($googleUser): array
    {
        $user = User::create([
            'name' => $googleUser->getName(),
            'email' => $googleUser->getEmail(),
            'google_id' => $googleUser->getId(),
            'avatar' => $googleUser->getAvatar(),
            'password' => Hash::make(Str::random(24)),
            'is_verified' => true,
            'user_type' => 'user',
            'functional_role' => 'Engineer',
            'category' => 'Private',
            'is_profile_complete' => false,
        ]);

        Auth::login($user, true);
        request()->session()->regenerate();

        return [
            'success' => true,
            'message' => 'Account created successfully! Please complete your profile.',
            'redirect' => '/dashboard'
        ];
    }
}
