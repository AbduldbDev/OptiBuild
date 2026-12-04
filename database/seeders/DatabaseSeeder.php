<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(RiskSettingSeeder::class);
        $this->call(RiskWeightSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(RiskRecommendationSeeder::class);
        $this->call(RiskCapSeeder::class);
        $this->call(RiskLevelSeeder::class);
    }
}
