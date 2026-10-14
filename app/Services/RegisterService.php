<?php

namespace App\Services;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Mail\RegistrationOtpMail;

class RegisterService
{
    public function register(array $data): User
    {
        $otp = (string) random_int(100000, 999999);

        $data['otp'] = $otp;
        $data['otp_expires_at'] = now()->addMinutes(3);

        $user = User::create($data);
        Mail::to($user->email)->send(new RegistrationOtpMail($otp));

        return $user;
    }

    public function verifyOtp(string $email, string $otp): User
    {
        $user = User::where('email', $email)->first();

        if (!$user || $user->is_verified) {
            throw ValidationException::withMessages([
                'otp' => 'This verification request is invalid or the account is already verified.',
            ]);
        }

        if (!$user->otp || !$user->otp_expires_at || $user->otp_expires_at->isPast()) {
            throw ValidationException::withMessages([
                'otp' => 'Your OTP has expired. Please request a new code.',
            ]);
        }

        if ($otp !== $user->otp) {
            throw ValidationException::withMessages([
                'otp' => 'The OTP you entered is incorrect.',
            ]);
        }

        $user
            ->forceFill([
                'is_verified' => true,
                'email_verified_at' => now(),
                'otp' => null,
                'otp_expires_at' => null,
            ])
            ->save();

         Auth::login($user);

        request()->session()->regenerate();

        return $user;
    }

    public function resendOtp(string $email): void
    {
        $user = User::where('email', $email)->first();

        if (!$user || $user->is_verified) {
            return;
        }

        $otp = (string) random_int(100000, 999999);

        $user
            ->forceFill([
                'otp' => $otp,
                'otp_expires_at' => now()->addMinutes(3),
            ])
            ->save();

        Mail::to($user->email)->send(new RegistrationOtpMail($otp));
    }
}
