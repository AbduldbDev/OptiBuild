<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewAccountPassword;
use Illuminate\Support\Facades\Storage;

class UserService
{
    public function showAllUsers()
    {
        return User::all();
    }

    public function getUserDetails($id)
    {
        return User::findOrFail($id);
    }

    public function store(array $data)
    {
        if (isset($data['avatar']) && $data['avatar']->isValid()) {
            $avatarPath = $data['avatar']->store('avatars', 'public');
            $data['avatar'] = '/storage/' . $avatarPath;
        }

        $password = Str::password(9);
        $data['password'] = $password;

        $user = User::create($data);

        Mail::to($user->email)->send(
            new NewAccountPassword($password, $user)
        );

        return $user;
    }



    public function update(array $data, int $id)
    {
        $user = User::findOrFail($id);

        if (isset($data['avatar']) && $data['avatar']->isValid()) {

            if ($user->avatar) {
                $oldAvatarPath = str_replace('/storage/', '', $user->avatar);
                Storage::disk('public')->delete($oldAvatarPath);
            }

            $avatarPath = $data['avatar']->store('avatars', 'public');
            $data['avatar'] = '/storage/' . $avatarPath;
        }

        $user->update($data);

        return $user;
    }
}
