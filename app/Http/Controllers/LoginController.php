<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LoginService;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    protected LoginService $service;
    
    public function __construct(LoginService $service)
    {
        $this->service = $service;
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {

        try {
            $this->service->login($request->validated());

            return redirect()->route('dashboard');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()
                ->withInput($request->except('password'))
                ->withErrors($e->errors());
        }
    }

     public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
