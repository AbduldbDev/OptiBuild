<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProfileSettingsService;
use App\Http\Requests\User\ChangePassword;


class ProfileSettingsController extends Controller
{

    protected ProfileSettingsService $service;

    public function __construct(ProfileSettingsService $service)
    {
        $this->service = $service;
    }

    public function profile()
    {
        return view('Pages.Settings.profile');
    }

    public function UpdatePassword(ChangePassword $request)
    {
        try {
            $this->service->changepass($request->validated());

            return back()->with('success', 'Password updated successfully.');
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput($request->safe()->except([
                    'password',
                    'password_confirmation',
                ]))
                ->with('error', $e->getMessage());
        }
    }
}
