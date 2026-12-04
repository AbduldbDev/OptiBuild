<?php

namespace Database\Seeders;

use App\Models\RiskSetting;
use Illuminate\Database\Seeder;

class RiskSettingSeeder extends Seeder
{
    /**
     * Writes the default PRAS settings into the risk_settings table.
     * Re-running this seeder resets the row back to these defaults.
     */
    public function run(): void
    {
        RiskSetting::updateOrCreate(
            ['id' => 1],
            [
                'overall_weight_disruption' => 0.50,
                'overall_weight_cost'       => 0.50,

                'recommendation_threshold' => 41,
                'high_threshold'           => 61,
                
                'regression_low_threshold'  => 33.33,
                'regression_high_threshold' => 66.67,
            ]
        );
    }
}
