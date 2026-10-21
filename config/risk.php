<?php

/*
|--------------------------------------------------------------------------
| Predictive Risk Assessment System (PRAS) configuration
|--------------------------------------------------------------------------
| Everything the scoring engine needs lives here, so you can update the
| numbers after your RII / regression results without touching the code.
|
| IMPORTANT: the weights and R² values below are PLACEHOLDERS. Replace them
| with the RII values / regression beta coefficients / R² from your
| Chapter 4 results. Category weights and indicator weights do not need to
| sum to 1 -- the service normalizes them automatically.
*/

return [

    // // Regression R² per model (set from your regression output).
    // 'r_squared' => [
    //     'disruption' => 0.72,
    //     'cost'       => 0.68,
    // ],

    // // Minimum R² considered an acceptable fit (used for the reliability label).
    // 'r_squared_thresholds' => [
    //     'strong'   => 0.70,
    //     'moderate' => 0.50,
    // ],

    // // Weight of each model in the overall project risk index.
    // 'overall_weights' => [
    //     'disruption' => 0.50,
    //     'cost'       => 0.50,
    // ],

    // // A category produces a recommendation when its risk is at/above this.
    // 'recommendation_threshold' => 41,
    // 'high_threshold'           => 61,

    // Table 3 - Risk Interpretation Scale
    // 'levels' => [
    //     ['max' => 20,  'label' => 'Very Low',  'interpretation' => 'Negligible risk, no intervention required.'],
    //     ['max' => 40,  'label' => 'Low',       'interpretation' => 'Minor risk, monitoring required.'],
    //     ['max' => 60,  'label' => 'Moderate',  'interpretation' => 'Noticeable risk, mitigation recommended.'],
    //     ['max' => 80,  'label' => 'High',      'interpretation' => 'Serious risk, immediate action required.'],
    //     ['max' => 100, 'label' => 'Very High', 'interpretation' => 'Critical risk, urgent intervention needed.'],
    // ],

    // Caps used to normalize raw numbers to 0-100 (value >= cap => 100% risk).
    'caps' => [
        'schedule_slippage_points' => 30,   // planned% - actual%
        'timeline_lag_points'      => 30,   // elapsed time% - actual%
        'delays_count'             => 10,
        'budget_gap_points'        => 30,   // budget used% - actual%
        'weather_delay_days'       => 30,
        'cost_variance_percent'    => 20,   // material / labor / equipment variance
    ],

    // Dropdown options (value => label). Values 1-5 are ordinal severity.
    'options' => [
        'project_type' => [
            'housing'        => 'Housing',
            'road'           => 'Road',
            'bridge'         => 'Bridge',
            'drainage'       => 'Drainage / Flood Control',
            'public_building' => 'Public Building',
            'other'          => 'Other Infrastructure',
        ],
        'design_changes' => [
            1 => 'None',
            2 => 'Minor (1-2 changes)',
            3 => 'Moderate',
            4 => 'Frequent',
            5 => 'Extensive / Major redesign',
        ],
        'scope_adjustments' => [
            1 => 'None',
            2 => 'Minor additions',
            3 => 'Moderate expansion',
            4 => 'Significant client-driven changes',
            5 => 'Major scope expansion',
        ],
        'permit_issues' => [
            1 => 'None',
            2 => 'Minor clarifications',
            3 => 'Pending permits / clearances',
            4 => 'Significant delay in approvals',
            5 => 'Work stopped / permit denied',
        ],
        'material_delivery_status' => [
            1 => 'Early / On time',
            2 => 'Minor delays',
            3 => 'Frequent delays',
            4 => 'Major delays',
            5 => 'Critical shortage',
        ],
        'subcontractor_performance' => [
            1 => 'Excellent',
            2 => 'Good',
            3 => 'Fair',
            4 => 'Poor',
            5 => 'Very Poor',
        ],
        'cash_flow_status' => [
            1 => 'Healthy',
            2 => 'Stable',
            3 => 'Tight',
            4 => 'Delayed payments',
            5 => 'Critical',
        ],
    ],

    /*
    | Models -> categories -> indicators (weights are placeholders, see top).
    | Category risk  = sum(indicator score x weight) / sum(weights)
    | Model risk     = sum(category risk x weight)  / sum(weights)
    */
    'models' => [

        // SOP 1 - Project disruptions (Table 1)
        'disruption' => [
            'label' => 'Project Disruption Risk',
            'categories' => [
                'project_management' => [
                    'label' => 'Project Management Practices',
                    'weight' => 0.25,
                    'indicators' => [
                        'schedule_slippage'  => 0.35,
                        'delays_encountered' => 0.25,
                        'subcontractor'      => 0.25,
                        'timeline_lag'       => 0.15,
                    ],
                ],
                'labor' => [
                    'label' => 'Labor and Manpower Availability',
                    'weight' => 0.20,
                    'indicators' => [
                        'workforce_shortage' => 1.0,
                    ],
                ],
                'material_supply' => [
                    'label' => 'Material Supply, Procurement & Equipment',
                    'weight' => 0.20,
                    'indicators' => [
                        'delivery_status'       => 0.60,
                        'equipment_unavailable' => 0.40,
                    ],
                ],
                'financial' => [
                    'label' => 'Financial Constraints',
                    'weight' => 0.15,
                    'indicators' => [
                        'cash_flow'  => 0.55,
                        'budget_gap' => 0.45,
                    ],
                ],
                'environmental' => [
                    'label' => 'Environmental and Social Factors',
                    'weight' => 0.10,
                    'indicators' => [
                        'weather_delays' => 1.0,
                    ],
                ],
                'political' => [
                    'label' => 'Political Interference & External Factors',
                    'weight' => 0.10,
                    'indicators' => [
                        'permit_issues' => 1.0,
                    ],
                ],
            ],
        ],

        // SOP 2 - Cost overruns (Table 2)
        'cost' => [
            'label' => 'Cost Overrun Risk',
            'categories' => [
                'material_price' => [
                    'label' => 'Material Price Fluctuations',
                    'weight' => 0.30,
                    'indicators' => [
                        'material_variance' => 1.0,
                    ],
                ],
                'design_changes' => [
                    'label' => 'Design Changes and Variations',
                    'weight' => 0.20,
                    'indicators' => [
                        'design_changes' => 1.0,
                    ],
                ],
                'labor_costs' => [
                    'label' => 'Labor Costs',
                    'weight' => 0.15,
                    'indicators' => [
                        'labor_variance'     => 0.60,
                        'workforce_shortage' => 0.40,
                    ],
                ],
                'equipment_logistics' => [
                    'label' => 'Equipment and Logistics Costs',
                    'weight' => 0.15,
                    'indicators' => [
                        'equipment_variance'    => 0.50,
                        'delivery_status'       => 0.30,
                        'equipment_unavailable' => 0.20,
                    ],
                ],
                'scope_adjustments' => [
                    'label' => 'Project Scope Adjustments',
                    'weight' => 0.10,
                    'indicators' => [
                        'scope_adjustments' => 0.60,
                        'budget_gap'        => 0.40,
                    ],
                ],
                'political_cost' => [
                    'label' => 'Political & External Cost Factors',
                    'weight' => 0.10,
                    'indicators' => [
                        'permit_issues' => 1.0,
                    ],
                ],
            ],
        ],
    ],

    // Recommendation text per category. Shown when risk >= threshold.
    // 'recommendations' => [
    //     'project_management' => [
    //         'moderate' => 'Update the master schedule, re-sequence critical activities, and hold weekly progress and coordination meetings.',
    //         'high'     => 'Prepare a recovery schedule immediately, add site supervision, and escalate schedule slippage to the project owner.',
    //     ],
    //     'labor' => [
    //         'moderate' => 'Reallocate crews across work fronts and line up standby workers for critical activities.',
    //         'high'     => 'Mobilize additional skilled workers or subcontracted labor now and re-plan manpower per work package.',
    //     ],
    //     'material_supply' => [
    //         'moderate' => 'Confirm delivery schedules with suppliers, track inventory, and pre-order long-lead materials.',
    //         'high'     => 'Use alternative suppliers, secure buffer stock, and adjust the schedule around material availability.',
    //     ],
    //     'financial' => [
    //         'moderate' => 'Review the cash-flow forecast, follow up on pending billings, and tighten cost control.',
    //         'high'     => 'Arrange bridge financing or accelerated payment, and prioritize spending on critical-path activities.',
    //     ],
    //     'environmental' => [
    //         'moderate' => 'Add weather contingency days and protect exposed work areas and stockpiled materials.',
    //         'high'     => 'Re-sequence weather-sensitive work, add drainage and site protection, and revise the schedule float.',
    //     ],
    //     'political' => [
    //         'moderate' => 'Track permit status weekly and coordinate early with the LGU and relevant agencies.',
    //         'high'     => 'Escalate pending permits and clearances to the proper authorities and prepare a contingency plan for work stoppage.',
    //     ],
    //     'material_price' => [
    //         'moderate' => 'Lock in prices with suppliers for upcoming purchases and monitor steel, cement, and aggregate price movements.',
    //         'high'     => 'Bulk-purchase critical materials, negotiate price-escalation clauses, and evaluate value engineering options.',
    //     ],
    //     'design_changes' => [
    //         'moderate' => 'Freeze the design where possible and require formal approval for every change order.',
    //         'high'     => 'Convene a design coordination review, assess the cost and time impact of each variation, and obtain written owner approval.',
    //     ],
    //     'labor_costs' => [
    //         'moderate' => 'Control overtime, review wage rates, and compare subcontracted versus direct labor costs.',
    //         'high'     => 'Re-baseline the labor budget and rationalize crew size to avoid compounding overtime costs.',
    //     ],
    //     'equipment_logistics' => [
    //         'moderate' => 'Schedule preventive maintenance, compare rental options, and plan hauling and delivery routes.',
    //         'high'     => 'Secure replacement or additional equipment and consolidate deliveries to reduce transport costs.',
    //     ],
    //     'scope_adjustments' => [
    //         'moderate' => 'Document all scope changes with cost estimates before execution.',
    //         'high'     => 'Negotiate a revised budget and time extension for scope expansion, and re-baseline the project.',
    //     ],
    //     'political_cost' => [
    //         'moderate' => 'Set aside a contingency for permit fees, taxes, and regulatory charges.',
    //         'high'     => 'Re-estimate the regulatory and tax cost exposure and update the project budget accordingly.',
    //     ],
    // ],

    'ai' => [
        'enabled'  => env('RISK_AI_ENABLED', true),
        'provider' => env('RISK_AI_PROVIDER', 'gemini'),
        'timeout'  => 45,

        'providers' => [
            'gemini' => [
                'label'    => 'Gemini',
                'key'      => env('GEMINI_API_KEY'),
                'model'    => env('GEMINI_MODEL', 'gemini-3.1-flash-lite'),
                'endpoint' => 'https://generativelanguage.googleapis.com/v1beta/models',
                'thinking' => env('GEMINI_THINKING_LEVEL', ''),
            ],
        ],
    ],

    // Overall summary message per level.
    'summaries' => [
        'Very Low'  => 'The project is in a healthy position. Continue regular monitoring.',
        'Low'       => 'Minor risks were detected. Keep monitoring the indicators listed below.',
        'Moderate'  => 'Noticeable risks were detected. Apply the mitigation actions below before they escalate.',
        'High'      => 'Serious risks were detected. Immediate action is required on the priority items below.',
        'Very High' => 'Critical risk exposure. Urgent intervention and management review are needed.',
    ],
];
