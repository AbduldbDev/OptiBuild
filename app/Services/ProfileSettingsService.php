<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class ProfileSettingsService
{
    public function changepass(array $data)
    {

        $user = User::findOrFail(Auth::id());

        $user->password = Hash::make($data['password']);
        $user->save();

        return true;
    }
}
