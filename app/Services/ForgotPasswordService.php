<?php

namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;

class ForgotPasswordService
{
    public function sendResetLink(array $data)
    {
        $status = Password::sendResetLink([
            'email' => $data['email'],
        ]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'If an account exists for that email, a password reset link will be sent.');
        }

        return back()
            ->withInput(['email' => $data['email']])
            ->withErrors([
                'email' => __($status),
            ]);
    }
}
