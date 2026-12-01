<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationOtpMail;

class LoginService
{

    public function login(array $data)
    {
        $user = User::where('email', $data['email'])->first();

        if (!$user || !$user->password || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials are incorrect.',
            ]);
        }
        if (!$user->is_verified) {
            session(['otp_email' => $user->email]);

            if (!$user->otp || !$user->otp_expires_at || $user->otp_expires_at->isPast()) {
                $otp = (string) random_int(100000, 999999);

                $user->otp = $otp;
                $user->otp_expires_at = now()->addMinutes(3);
                $user->save();

                Mail::to($user->email)->send(new RegistrationOtpMail($otp));
            }

            return redirect()->route('showOtpVerifyForm', ['email' => $user->email]);
        }

        Auth::login($user, $data['remember'] ?? false);

        request()->session()->regenerate();

        return redirect()->intended(route('dashboard'))->with('success', "Welcome to OptiBuild!");
    }
}
