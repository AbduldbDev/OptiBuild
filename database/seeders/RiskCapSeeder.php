<?php

namespace Database\Seeders;

use App\Models\RiskCap;
use Illuminate\Database\Seeder;

class RiskCapSeeder extends Seeder
{

    public function run(): void
    {
        $defaults = [
            'schedule_slippage_points' => [
                'label'       => 'Schedule Slippage',
                'description' => 'Planned % minus actual % completion. A gap at or above this value counts as 100% risk.',
                'unit'        => 'points',
                'value'       => 30,
            ],
            'timeline_lag_points' => [
                'label'       => 'Timeline Lag',
                'description' => 'Elapsed time % minus actual % completion. A gap at or above this value counts as 100% risk.',
                'unit'        => 'points',
                'value'       => 30,
            ],
            'delays_count' => [
                'label'       => 'Number of Delays',
                'description' => 'Number of delays encountered. This many delays or more counts as 100% risk.',
                'unit'        => 'delays',
                'value'       => 10,
            ],
            'budget_gap_points' => [
                'label'       => 'Budget Gap',
                'description' => 'Budget used % minus actual % completion. A gap at or above this value counts as 100% risk.',
                'unit'        => 'points',
                'value'       => 30,
            ],
            'weather_delay_days' => [
                'label'       => 'Weather Delay Days',
                'description' => 'Days lost to weather. This many days or more counts as 100% risk.',
                'unit'        => 'days',
                'value'       => 30,
            ],
            'cost_variance_percent' => [
                'label'       => 'Cost Variance (Material / Labor / Equipment)',
                'description' => 'Cost variance %. A variance at or above this value counts as 100% risk.',
                'unit'        => '%',
                'value'       => 20,
            ],
        ];

        foreach ($defaults as $key => $cap) {
            RiskCap::firstOrCreate(['key' => $key], $cap);
        }
    }
}
