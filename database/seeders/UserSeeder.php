<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@optibuild.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'google_id' => null,
                'user_type' => 'admin',
                'avatar' => null,
                'functional_role' => 'Project Manager',
                'category' => 'Government',
                'email_verified_at' => now(),
                'otp' => null,
                'otp_expires_at' => null,
                'is_verified' => true,
                'is_profile_complete' => true,
            ]

        );

        User::updateOrCreate(
            ['email' => 'user@optibuild.com'],
            [
                'name' => 'User Account',
                'password' => Hash::make('password'),
                'google_id' => null,
                'user_type' => 'user',
                'avatar' => null,
                'functional_role' => 'Project Manager',
                'category' => 'Government',
                'email_verified_at' => now(),
                'otp' => null,
                'otp_expires_at' => null,
                'is_verified' => true,
                'is_profile_complete' => true,
            ]
        );
    }
}
