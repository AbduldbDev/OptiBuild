<?php

namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class LoginService
{
    public function login(array $data)
    {
        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials are incorrect.',
            ]);
        }

        if (!$user->is_verified) {
            session(['otp_email' => $user->email]);

            return redirect()->route('showOtpVerifyForm');
        }

        Auth::login($user, $data['remember'] ?? false);

        request()->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}
