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

                'r_squared_disruption' => 0.72,
                'r_squared_cost'       => 0.68,


                'r_squared_strong'   => 0.70,
                'r_squared_moderate' => 0.50,

                'overall_weight_disruption' => 0.50,
                'overall_weight_cost'       => 0.50,

                'recommendation_threshold' => 41,
                'high_threshold'           => 61,
            ]
        );
    }
}
