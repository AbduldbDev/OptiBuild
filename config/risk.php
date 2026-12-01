<?php

return [
    'scope_years' => ['from' => 2021, 'to' => 2026],

    'options' => [
        'project_type' => [
            'housing'         => 'Housing',
            'road'            => 'Road',
            'bridge'          => 'Bridge',
            'drainage'        => 'Drainage / Flood Control',
            'public_building' => 'Public Building',
            'other'           => 'Other Infrastructure',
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

    'laguna_municipalities' => [
        'Alaminos',
        'Bay',
        'Biñan City',
        'Cabuyao City',
        'Calamba City',
        'Calauan',
        'Cavinti',
        'Famy',
        'Kalayaan',
        'Liliw',
        'Los Baños',
        'Luisiana',
        'Lumban',
        'Mabitac',
        'Magdalena',
        'Majayjay',
        'Nagcarlan',
        'Paete',
        'Pagsanjan',
        'Pakil',
        'Pangil',
        'Pila',
        'Rizal',
        'San Pablo City',
        'San Pedro City',
        'Santa Cruz',
        'Santa Maria',
        'Santa Rosa City',
        'Siniloan',
        'Victoria',
    ],

    'scales' => [
        'quality' => [
            1 => 'Excellent',
            2 => 'Good',
            3 => 'Fair',
            4 => 'Poor',
            5 => 'Very poor',
        ],
        'severity' => [
            1 => 'None',
            2 => 'Minor',
            3 => 'Moderate',
            4 => 'Serious',
            5 => 'Critical',
        ],
        'frequency' => [
            1 => 'Never',
            2 => 'Rarely',
            3 => 'Occasionally',
            4 => 'Frequently',
            5 => 'Constantly',
        ],
        'price_change' => [
            1 => 'Decreased / no change',
            2 => 'Up to 5%',
            3 => '5-10%',
            4 => '10-20%',
            5 => 'More than 20%',
        ],
        'dependency' => [
            1 => 'None (all local)',
            2 => 'Low',
            3 => 'Moderate',
            4 => 'High',
            5 => 'Almost fully imported',
        ],
    ],

    'factors' => [
        // --- Disruption  ---
        'planning_accuracy'        => ['label' => 'Planning accuracy',                 'scale' => 'quality',   'model' => 'disruption', 'category' => 'project_management'],
        'coordination_level'       => ['label' => 'Coordination level',                'scale' => 'quality',   'model' => 'disruption', 'category' => 'project_management'],
        'monitoring_quality'       => ['label' => 'Monitoring quality',                'scale' => 'quality',   'model' => 'disruption', 'category' => 'project_management'],

        'skill_level'              => ['label' => 'Workforce skill level',             'scale' => 'quality',   'model' => 'disruption', 'category' => 'labor'],
        'productivity_rate'        => ['label' => 'Labor productivity rate',           'scale' => 'quality',   'model' => 'disruption', 'category' => 'labor'],
        'labor_turnover'           => ['label' => 'Labor turnover',                    'scale' => 'severity',  'model' => 'disruption', 'category' => 'labor'],

        'supplier_reliability'     => ['label' => 'Supplier reliability',              'scale' => 'quality',   'model' => 'disruption', 'category' => 'material_supply'],
        'material_availability'    => ['label' => 'Material availability',             'scale' => 'quality',   'model' => 'disruption', 'category' => 'material_supply'],
        'procurement_efficiency'   => ['label' => 'Procurement efficiency',            'scale' => 'quality',   'model' => 'disruption', 'category' => 'material_supply'],

        'payment_delays'           => ['label' => 'Payment delays',                    'scale' => 'frequency', 'model' => 'disruption', 'category' => 'financial'],
        'cost_control'             => ['label' => 'Cost control',                      'scale' => 'quality',   'model' => 'disruption', 'category' => 'financial'],

        'site_constraints'         => ['label' => 'Site constraints',                  'scale' => 'severity',  'model' => 'disruption', 'category' => 'environmental'],
        'community_issues'         => ['label' => 'Community issues',                  'scale' => 'severity',  'model' => 'disruption', 'category' => 'environmental'],
        'safety_risks'             => ['label' => 'Safety risks / incidents',          'scale' => 'severity',  'model' => 'disruption', 'category' => 'environmental'],

        'lgu_interference'         => ['label' => 'LGU interference',                  'scale' => 'severity',  'model' => 'disruption', 'category' => 'political'],
        'policy_changes'           => ['label' => 'Policy / regulatory changes',       'scale' => 'severity',  'model' => 'disruption', 'category' => 'political'],

        // --- Cost overrun ---
        'steel_cement_price_change' => ['label' => 'Steel / cement price change',      'scale' => 'price_change', 'model' => 'cost', 'category' => 'material_price'],
        'import_dependency'        => ['label' => 'Import dependency of materials',    'scale' => 'dependency', 'model' => 'cost',       'category' => 'material_price'],
        'inflation_impact'         => ['label' => 'Inflation impact',                  'scale' => 'severity',  'model' => 'cost',       'category' => 'material_price'],

        'change_orders'            => ['label' => 'Frequency of change orders',        'scale' => 'frequency', 'model' => 'cost',       'category' => 'design_changes'],
        'design_inconsistencies'   => ['label' => 'Design inconsistencies',            'scale' => 'frequency', 'model' => 'cost',       'category' => 'design_changes'],

        'wage_increases'           => ['label' => 'Wage increases',                    'scale' => 'severity',  'model' => 'cost',       'category' => 'labor_costs'],
        'overtime'                 => ['label' => 'Overtime',                          'scale' => 'frequency', 'model' => 'cost',       'category' => 'labor_costs'],
        'subcontracted_labor_cost' => ['label' => 'Subcontracted labor costs',         'scale' => 'severity',  'model' => 'cost',       'category' => 'labor_costs'],

        'equipment_breakdowns'     => ['label' => 'Equipment breakdowns',              'scale' => 'frequency', 'model' => 'cost',       'category' => 'equipment_logistics'],
        'rental_costs'             => ['label' => 'Equipment rental costs',            'scale' => 'severity',  'model' => 'cost',       'category' => 'equipment_logistics'],
        'transport_delays'         => ['label' => 'Transport / hauling delays',        'scale' => 'frequency', 'model' => 'cost',       'category' => 'equipment_logistics'],

        'client_driven_changes'    => ['label' => 'Client-driven changes',             'scale' => 'frequency', 'model' => 'cost',       'category' => 'scope_adjustments'],

        'tax_fee_changes'          => ['label' => 'Tax changes',                       'scale' => 'severity',  'model' => 'cost',       'category' => 'political_cost'],
        'regulatory_fees'          => ['label' => 'Regulatory fees',                   'scale' => 'severity',  'model' => 'cost',       'category' => 'political_cost'],
        'permit_expenses'          => ['label' => 'Permit-related expenses',           'scale' => 'severity',  'model' => 'cost',       'category' => 'political_cost'],
    ],

    /*.
    | Per category the weights sum to 1.0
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
                        'schedule_slippage'  => 0.20,
                        'delays_encountered' => 0.15,
                        'subcontractor'      => 0.15,
                        'timeline_lag'       => 0.10,
                        'planning_accuracy'  => 0.15,
                        'coordination_level' => 0.10,
                        'monitoring_quality' => 0.15,
                    ],
                ],
                'labor' => [
                    'label' => 'Labor and Manpower Availability',
                    'weight' => 0.20,
                    'indicators' => [
                        'workforce_shortage' => 0.40,
                        'skill_level'        => 0.20,
                        'productivity_rate'  => 0.25,
                        'labor_turnover'     => 0.15,
                    ],
                ],
                'material_supply' => [
                    'label' => 'Material Supply, Procurement & Equipment',
                    'weight' => 0.20,
                    'indicators' => [
                        'delivery_status'        => 0.25,
                        'equipment_unavailable'  => 0.15,
                        'supplier_reliability'   => 0.20,
                        'material_availability'  => 0.20,
                        'procurement_efficiency' => 0.20,
                    ],
                ],
                'financial' => [
                    'label' => 'Financial Constraints',
                    'weight' => 0.15,
                    'indicators' => [
                        'cash_flow'      => 0.30,
                        'budget_gap'     => 0.25,
                        'payment_delays' => 0.25,
                        'cost_control'   => 0.20,
                    ],
                ],
                'environmental' => [
                    'label' => 'Environmental and Social Factors',
                    'weight' => 0.10,
                    'indicators' => [
                        'weather_delays'   => 0.35,
                        'site_constraints' => 0.20,
                        'community_issues' => 0.25,
                        'safety_risks'     => 0.20,
                    ],
                ],
                'political' => [
                    'label' => 'Political Interference & External Factors',
                    'weight' => 0.10,
                    'indicators' => [
                        'permit_issues'    => 0.40,
                        'lgu_interference' => 0.35,
                        'policy_changes'   => 0.25,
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
                        'material_variance'         => 0.40,
                        'steel_cement_price_change' => 0.30,
                        'import_dependency'         => 0.15,
                        'inflation_impact'          => 0.15,
                    ],
                ],
                'design_changes' => [
                    'label' => 'Design Changes and Variations',
                    'weight' => 0.20,
                    'indicators' => [
                        'design_changes'         => 0.40,
                        'change_orders'          => 0.35,
                        'design_inconsistencies' => 0.25,
                    ],
                ],
                'labor_costs' => [
                    'label' => 'Labor Costs',
                    'weight' => 0.15,
                    'indicators' => [
                        'labor_variance'           => 0.35,
                        'workforce_shortage'       => 0.20,
                        'wage_increases'           => 0.20,
                        'overtime'                 => 0.15,
                        'subcontracted_labor_cost' => 0.10,
                    ],
                ],
                'equipment_logistics' => [
                    'label' => 'Equipment and Logistics Costs',
                    'weight' => 0.15,
                    'indicators' => [
                        'equipment_variance'    => 0.30,
                        'delivery_status'       => 0.15,
                        'equipment_unavailable' => 0.10,
                        'equipment_breakdowns'  => 0.20,
                        'rental_costs'          => 0.10,
                        'transport_delays'      => 0.15,
                    ],
                ],
                'scope_adjustments' => [
                    'label' => 'Project Scope Adjustments',
                    'weight' => 0.10,
                    'indicators' => [
                        'scope_adjustments'     => 0.40,
                        'client_driven_changes' => 0.35,
                        'budget_gap'            => 0.25,
                    ],
                ],
                'political_cost' => [
                    'label' => 'Political & External Cost Factors',
                    'weight' => 0.10,
                    'indicators' => [
                        'tax_fee_changes'  => 0.35,
                        'regulatory_fees'  => 0.30,
                        'permit_expenses'  => 0.35,
                    ],
                ],
            ],
        ],
    ],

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

    // Fallbacks used only when the database tables are unavailable (e.g. before
    // the first migration). The seeded rows are the source of truth at runtime.
    'r_squared' => ['disruption' => 0.72, 'cost' => 0.68],
    'r_squared_thresholds' => ['strong' => 0.70, 'moderate' => 0.50],
    'overall_weights' => ['disruption' => 0.50, 'cost' => 0.50],
    'recommendation_threshold' => 41,
    'high_threshold' => 61,

    'levels' => [
        ['max' => 20, 'label' => 'Very Low', 'interpretation' => 'Negligible risk, no intervention required.'],
        ['max' => 40, 'label' => 'Low', 'interpretation' => 'Minor risk, monitoring required.'],
        ['max' => 60, 'label' => 'Moderate', 'interpretation' => 'Noticeable risk, mitigation recommended.'],
        ['max' => 80, 'label' => 'High', 'interpretation' => 'Serious risk, immediate action required.'],
        ['max' => 100, 'label' => 'Very High', 'interpretation' => 'Critical risk, urgent intervention needed.'],
    ],

    'summaries' => [
        'Very Low'  => 'The project is in a healthy position. Continue regular monitoring.',
        'Low'       => 'Minor risks were detected. Keep monitoring the indicators listed below.',
        'Moderate'  => 'Noticeable risks were detected. Apply the mitigation actions below before they escalate.',
        'High'      => 'Serious risks were detected. Immediate action is required on the priority items below.',
        'Very High' => 'Critical risk exposure. Urgent intervention and management review are needed.',
    ],
];
