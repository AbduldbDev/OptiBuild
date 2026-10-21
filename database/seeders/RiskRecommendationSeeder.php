<?php

namespace Database\Seeders;

use App\Models\RiskRecommendation;
use Illuminate\Database\Seeder;

/**
 * Default recommendations per risk category and severity.
 *
 * Safe to run more than once: a recommendation is only inserted if the same
 * category + severity + text does not already exist, so edits and additions made
 * in the Recommendations module are never overwritten or duplicated.
 *
 *   php artisan db:seed --class=RiskRecommendationSeeder
 */
class RiskRecommendationSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'project_management' => [
                'moderate' => 'Update the master schedule, re-sequence critical activities, and hold weekly progress and coordination meetings.',
                'high'     => 'Prepare a recovery schedule immediately, add site supervision, and escalate schedule slippage to the project owner.',
            ],
            'labor' => [
                'moderate' => 'Reallocate crews across work fronts and line up standby workers for critical activities.',
                'high'     => 'Mobilize additional skilled workers or subcontracted labor now and re-plan manpower per work package.',
            ],
            'material_supply' => [
                'moderate' => 'Confirm delivery schedules with suppliers, track inventory, and pre-order long-lead materials.',
                'high'     => 'Use alternative suppliers, secure buffer stock, and adjust the schedule around material availability.',
            ],
            'financial' => [
                'moderate' => 'Review the cash-flow forecast, follow up on pending billings, and tighten cost control.',
                'high'     => 'Arrange bridge financing or accelerated payment, and prioritize spending on critical-path activities.',
            ],
            'environmental' => [
                'moderate' => 'Add weather contingency days and protect exposed work areas and stockpiled materials.',
                'high'     => 'Re-sequence weather-sensitive work, add drainage and site protection, and revise the schedule float.',
            ],
            'political' => [
                'moderate' => 'Track permit status weekly and coordinate early with the LGU and relevant agencies.',
                'high'     => 'Escalate pending permits and clearances to the proper authorities and prepare a contingency plan for work stoppage.',
            ],
            'material_price' => [
                'moderate' => 'Lock in prices with suppliers for upcoming purchases and monitor steel, cement, and aggregate price movements.',
                'high'     => 'Bulk-purchase critical materials, negotiate price-escalation clauses, and evaluate value engineering options.',
            ],
            'design_changes' => [
                'moderate' => 'Freeze the design where possible and require formal approval for every change order.',
                'high'     => 'Convene a design coordination review, assess the cost and time impact of each variation, and obtain written owner approval.',
            ],
            'labor_costs' => [
                'moderate' => 'Control overtime, review wage rates, and compare subcontracted versus direct labor costs.',
                'high'     => 'Re-baseline the labor budget and rationalize crew size to avoid compounding overtime costs.',
            ],
            'equipment_logistics' => [
                'moderate' => 'Schedule preventive maintenance, compare rental options, and plan hauling and delivery routes.',
                'high'     => 'Secure replacement or additional equipment and consolidate deliveries to reduce transport costs.',
            ],
            'scope_adjustments' => [
                'moderate' => 'Document all scope changes with cost estimates before execution.',
                'high'     => 'Negotiate a revised budget and time extension for scope expansion, and re-baseline the project.',
            ],
            'political_cost' => [
                'moderate' => 'Set aside a contingency for permit fees, taxes, and regulatory charges.',
                'high'     => 'Re-estimate the regulatory and tax cost exposure and update the project budget accordingly.',
            ],
        ];

        $created = 0;

        foreach ($defaults as $category => $levels) {
            foreach ($levels as $severity => $action) {
                $recommendation = RiskRecommendation::firstOrCreate(
                    ['category_key' => $category, 'severity' => $severity, 'action' => $action],
                    ['is_active' => true, 'sort_order' => 0],
                );

                $created += (int) $recommendation->wasRecentlyCreated;
            }
        }

        $this->command?->info("RiskRecommendationSeeder: {$created} added, " . (24 - $created) . ' already present.');
    }
}
