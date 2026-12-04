<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RegisterService;
use App\Http\Requests\Auth\RegisterRequest;

class RegisterController extends Controller
{
    protected RegisterService $service;

    public function __construct(RegisterService $service)
    {
        $this->service = $service;
    }

    public function showRegisterForm()
    {
        return view('auAuthth.register');
    }

    public function register(RegisterRequest $request)
    {
        try {
            $user = $this->service->register($request->validated());

            return redirect()
                ->route('showOtpVerifyForm', ['email' => $user->email])
                ->with('status', 'OTP sent to your email.');
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                    'email' => 'Registration could not be completed. Please try again.',
                ]);
        }
    }

    public function showOtpVerifyForm(Request $request)
    {
        $email = $request->query('email');

        return view('Auth.otp', compact('email'));
    }

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);

        try {
            $this->service->verifyOtp($validated['email'], $validated['otp']);

            return redirect()->route('dashboard');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'otp' => 'Unable to verify your code. Please request a new OTP if it has expired.',
                ]);
        }
    }

    public function resend(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        try {
            $this->service->resendOtp($validated['email']);

            return back()->with('status', 'A new verification code has been sent if your account is awaiting verification.');
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'email' => 'Unable to send the verification code. Please try again later.',
            ]);
        }
    }
}
