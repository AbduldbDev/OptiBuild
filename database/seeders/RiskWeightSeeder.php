<?php

namespace Database\Seeders;

use App\Models\RiskWeight;
use Illuminate\Database\Seeder;

class RiskWeightSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing version 1 if it exists
        RiskWeight::where('version', 1)->delete();

        // Get default weights from config
        $defaults = RiskWeight::getDefaults();
        
        RiskWeight::createVersion(
            weights: $defaults,
            userId: null,
            remarks: 'Initial default weights from config'
        );

        $this->command->info('✓ Risk weights seeded successfully (version 1)');
    }
}
