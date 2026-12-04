<?php

namespace App\Http\Controllers;

use App\Services\GoogleAuthService;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    protected GoogleAuthService $service;

    public function __construct(GoogleAuthService $service)
    {
        $this->service = $service;
    }

    /**
     * Redirect to Google OAuth page
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback()
    {
        try {
            $result = $this->service->handleCallback();
            
            return redirect($result['redirect'])->with('success', $result['message']);
            
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Google authentication failed. Please try again.');
        }
    }
}
