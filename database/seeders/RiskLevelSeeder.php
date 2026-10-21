<?php

namespace Database\Seeders;

use App\Models\RiskLevel;
use Illuminate\Database\Seeder;

class RiskLevelSeeder extends Seeder
{
    public function run(): void
    {
        if (RiskLevel::query()->exists()) {
            $this->command?->info('RiskLevelSeeder: risk_levels already has data, nothing seeded.');

            return;
        }

        $levels = [
            [
                'max_score'      => 20,
                'label'          => 'Very Low',
                'color'          => 'emerald',
                'interpretation' => 'Negligible risk, no intervention required.',
                'summary'        => 'The project is in a healthy position. Continue regular monitoring.',
            ],
            [
                'max_score'      => 40,
                'label'          => 'Low',
                'color'          => 'lime',
                'interpretation' => 'Minor risk, monitoring required.',
                'summary'        => 'Minor risks were detected. Keep monitoring the indicators listed below.',
            ],
            [
                'max_score'      => 60,
                'label'          => 'Moderate',
                'color'          => 'amber',
                'interpretation' => 'Noticeable risk, mitigation recommended.',
                'summary'        => 'Noticeable risks were detected. Apply the mitigation actions below before they escalate.',
            ],
            [
                'max_score'      => 80,
                'label'          => 'High',
                'color'          => 'orange',
                'interpretation' => 'Serious risk, immediate action required.',
                'summary'        => 'Serious risks were detected. Immediate action is required on the priority items below.',
            ],
            [
                'max_score'      => 100,
                'label'          => 'Very High',
                'color'          => 'red',
                'interpretation' => 'Critical risk, urgent intervention needed.',
                'summary'        => 'Critical risk exposure. Urgent intervention and management review are needed.',
            ],
        ];

        foreach ($levels as $level) {
            RiskLevel::create($level);
        }

        $this->command?->info('RiskLevelSeeder: ' . count($levels) . ' levels added.');
    }
}
