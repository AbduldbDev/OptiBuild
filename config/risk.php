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
        // --- Disruption (SOP 1) - Survey-based factors only ---
        // Project Management Practices (PMP)
        'planning_accuracy'        => ['label' => 'Inadequate initial project planning',                            'scale' => 'severity',  'model' => 'disruption', 'category' => 'project_management'],  // PMP1
        'schedule_realism'         => ['label' => 'Unrealistic project schedules',                                   'scale' => 'severity',  'model' => 'disruption', 'category' => 'project_management'],  // PMP2
        'monitoring_quality'       => ['label' => 'Irregular site inspections',                                      'scale' => 'severity',  'model' => 'disruption', 'category' => 'project_management'],  // PMP3
        'coordination_level'       => ['label' => 'Delayed communication among engineers, contractors, and owners',  'scale' => 'severity',  'model' => 'disruption', 'category' => 'project_management'],  // PMP4

        // Labor and Manpower Availability (LMA)
        'workforce_shortage'       => ['label' => 'Insufficient availability of skilled workers',                    'scale' => 'severity',  'model' => 'disruption', 'category' => 'labor'],  // LMA1
        'recruitment_bottlenecks'  => ['label' => 'Recruitment bottlenecks for technical personnel',                 'scale' => 'severity',  'model' => 'disruption', 'category' => 'labor'],  // LMA2
        'labor_turnover'           => ['label' => 'Frequent turnover of site personnel',                             'scale' => 'severity',  'model' => 'disruption', 'category' => 'labor'],  // LMA3
        'productivity_rate'        => ['label' => 'Low labor productivity',                                           'scale' => 'severity',  'model' => 'disruption', 'category' => 'labor'],  // LMA4

        // Material Supply and Procurement (MSP)
        'supplier_delays'          => ['label' => 'Delays in supplier material shipments',                           'scale' => 'severity',  'model' => 'disruption', 'category' => 'material_supply'],  // MSP1
        'material_shortages'       => ['label' => 'Shortages of required materials',                                 'scale' => 'severity',  'model' => 'disruption', 'category' => 'material_supply'],  // MSP2
        'inventory_management'     => ['label' => 'Poor site material storage and inventory tracking',               'scale' => 'severity',  'model' => 'disruption', 'category' => 'material_supply'],  // MSP3

        // Financial Constraints (FC)
        'capital_allocation'       => ['label' => 'Insufficient initial capital allocation',                         'scale' => 'severity',  'model' => 'disruption', 'category' => 'financial'],  // FC1
        'payment_delays'           => ['label' => 'Delayed payments to contractors or suppliers',                    'scale' => 'severity',  'model' => 'disruption', 'category' => 'financial'],  // FC2
        'cash_flow'                => ['label' => 'Cash flow constraints',                                            'scale' => 'severity',  'model' => 'disruption', 'category' => 'financial'],  // FC3
        'cost_estimation'          => ['label' => 'Inaccurate cost estimation',                                       'scale' => 'severity',  'model' => 'disruption', 'category' => 'financial'],  // FC4
        'financial_constraints'    => ['label' => 'Unexpected financial constraints',                                 'scale' => 'severity',  'model' => 'disruption', 'category' => 'financial'],  // FC5

        // Environmental and Social Factors (ESF)
        'weather_delays'           => ['label' => 'Extreme weather events',                                           'scale' => 'severity',  'model' => 'disruption', 'category' => 'environmental'],  // ESF1
        'site_drainage'            => ['label' => 'Poor site drainage after rainfall',                               'scale' => 'severity',  'model' => 'disruption', 'category' => 'environmental'],  // ESF2
        'site_constraints'         => ['label' => 'Challenging terrain or soil conditions',                          'scale' => 'severity',  'model' => 'disruption', 'category' => 'environmental'],  // ESF3
        'community_issues'         => ['label' => 'Community-related concerns',                                       'scale' => 'severity',  'model' => 'disruption', 'category' => 'environmental'],  // ESF4
        'safety_risks'             => ['label' => 'Safety-related incidents',                                         'scale' => 'severity',  'model' => 'disruption', 'category' => 'environmental'],  // ESF5

        // Political and External Factors (PEF)
        'government_regulations'   => ['label' => 'Government regulations',                                           'scale' => 'severity',  'model' => 'disruption', 'category' => 'political'],  // PEF1
        'policy_changes'           => ['label' => 'Changes in government policies',                                   'scale' => 'severity',  'model' => 'disruption', 'category' => 'political'],  // PEF2
        'political_interference'   => ['label' => 'Political interference',                                           'scale' => 'severity',  'model' => 'disruption', 'category' => 'political'],  // PEF3
        'economic_conditions'      => ['label' => 'External economic conditions',                                     'scale' => 'severity',  'model' => 'disruption', 'category' => 'political'],  // PEF4

        // --- Cost Overrun (SOP 2) - Survey-based factors only ---
        // Material Price Fluctuations (MPF)
        'steel_price_fluctuation'  => ['label' => 'Structural steel price fluctuations',                             'scale' => 'severity',  'model' => 'cost', 'category' => 'material_price'],  // MPF1
        'cement_price_increase'    => ['label' => 'Cement and concrete price increases',                             'scale' => 'severity',  'model' => 'cost', 'category' => 'material_price'],  // MPF2
        'fuel_price_fluctuation'   => ['label' => 'Fluctuating fuel prices',                                         'scale' => 'severity',  'model' => 'cost', 'category' => 'material_price'],  // MPF3
        'inflation_impact'         => ['label' => 'Inflation increases material costs',                              'scale' => 'severity',  'model' => 'cost', 'category' => 'material_price'],  // MPF4
        'supplier_price_changes'   => ['label' => 'Short-term supplier price changes',                               'scale' => 'severity',  'model' => 'cost', 'category' => 'material_price'],  // MPF5

        // Design Changes and Variations (DCV)
        'design_revisions'         => ['label' => 'Frequent design revisions',                                        'scale' => 'severity',  'model' => 'cost', 'category' => 'design_changes'],  // DVC1
        'change_orders'            => ['label' => 'Change orders',                                                    'scale' => 'severity',  'model' => 'cost', 'category' => 'design_changes'],  // DCV2
        'incomplete_plans'         => ['label' => 'Incomplete plans require costly revisions',                       'scale' => 'severity',  'model' => 'cost', 'category' => 'design_changes'],  // DCV3
        'design_errors'            => ['label' => 'Design errors cause rework',                                       'scale' => 'severity',  'model' => 'cost', 'category' => 'design_changes'],  // DCV4
        'scope_changes'            => ['label' => 'Scope changes increase budget',                                    'scale' => 'severity',  'model' => 'cost', 'category' => 'design_changes'],  // DCV5

        // Labor Costs (LC)
        'wage_increases'           => ['label' => 'Wage increases',                                                   'scale' => 'severity',  'model' => 'cost', 'category' => 'labor_costs'],  // LC1
        'overtime'                 => ['label' => 'Overtime pay',                                                     'scale' => 'severity',  'model' => 'cost', 'category' => 'labor_costs'],  // LC2
        'additional_workers'       => ['label' => 'Hiring additional workers',                                        'scale' => 'severity',  'model' => 'cost', 'category' => 'labor_costs'],  // LC3
        'low_productivity_cost'    => ['label' => 'Low labor productivity increases costs',                           'scale' => 'severity',  'model' => 'cost', 'category' => 'labor_costs'],  // LC4
        'subcontracted_labor_cost' => ['label' => 'Subcontracting increases expenses',                               'scale' => 'severity',  'model' => 'cost', 'category' => 'labor_costs'],  // LC5

        // Equipment and Logistics Costs (ELC)
        'equipment_breakdowns'     => ['label' => 'Equipment breakdowns',                                             'scale' => 'severity',  'model' => 'cost', 'category' => 'equipment_logistics'],  // ELC1
        'rental_costs'             => ['label' => 'Equipment rental fees',                                            'scale' => 'severity',  'model' => 'cost', 'category' => 'equipment_logistics'],  // ELC2
        'transport_delays'         => ['label' => 'Transportation delays',                                            'scale' => 'severity',  'model' => 'cost', 'category' => 'equipment_logistics'],  // ELC3
        'fuel_costs'               => ['label' => 'Fuel costs affect equipment operation',                            'scale' => 'severity',  'model' => 'cost', 'category' => 'equipment_logistics'],  // ELC4
        'equipment_maintenance'    => ['label' => 'Poor equipment maintenance',                                       'scale' => 'severity',  'model' => 'cost', 'category' => 'equipment_logistics'],  // ELC5

        // Project Scope Adjustments (PSA)
        'client_changes'           => ['label' => 'Client-requested changes',                                         'scale' => 'severity',  'model' => 'cost', 'category' => 'scope_adjustments'],  // PSA1
        'additional_requirements'  => ['label' => 'Additional project requirements',                                  'scale' => 'severity',  'model' => 'cost', 'category' => 'scope_adjustments'],  // PSA2
        'project_expansion'        => ['label' => 'Project expansion',                                                'scale' => 'severity',  'model' => 'cost', 'category' => 'scope_adjustments'],  // PSA3
        'unplanned_work'           => ['label' => 'Unplanned work items',                                             'scale' => 'severity',  'model' => 'cost', 'category' => 'scope_adjustments'],  // PSA4
        'scope_modifications'      => ['label' => 'Scope modifications delay completion',                             'scale' => 'severity',  'model' => 'cost', 'category' => 'scope_adjustments'],  // PSA5

        // Political and External Cost Factors (PECF)
        'new_regulations_cost'     => ['label' => 'New government regulations increase costs',                        'scale' => 'severity',  'model' => 'cost', 'category' => 'political_cost'],  // PECF1
        'permit_requirements'      => ['label' => 'Additional permit requirements',                                   'scale' => 'severity',  'model' => 'cost', 'category' => 'political_cost'],  // PECF2
        'tax_changes'              => ['label' => 'Tax changes',                                                      'scale' => 'severity',  'model' => 'cost', 'category' => 'political_cost'],  // PECF3
        'inflation_cost'           => ['label' => 'Inflation causes cost overruns',                                   'scale' => 'severity',  'model' => 'cost', 'category' => 'political_cost'],  // PECF4
        'economic_instability'     => ['label' => 'Economic instability affects budgets',                             'scale' => 'severity',  'model' => 'cost', 'category' => 'political_cost'],  // PECF5
    ],

    /*.
    | Per category the weights sum to 1.0
    | Category risk  = sum(indicator score x weight) / sum(weights)
    | Model risk     = sum(category risk x weight)  / sum(weights)
    */
    'models' => [

        // SOP 1 - Project disruptions - Survey-based indicators only (N=390)
        'disruption' => [
            'label' => 'Project Disruption Risk',
            'categories' => [
                'project_management' => [
                    'label' => 'Project Management Practices',
                    'weight' => 0.25,  // Category mean: 3.96
                    'indicators' => [
                        'schedule_realism'   => 0.26,  // PMP2: Unrealistic schedules (Mean: 4.04, Rank: 1)
                        'planning_accuracy'  => 0.26,  // PMP1: Inadequate planning (Mean: 3.99, Rank: 2)
                        'monitoring_quality' => 0.25,  // PMP3: Irregular inspections (Mean: 3.96, Rank: 3)
                        'coordination_level' => 0.23,  // PMP4: Delayed communication (Mean: 3.84, Rank: 4)
                    ],
                ],
                'labor' => [
                    'label' => 'Labor and Manpower Availability',
                    'weight' => 0.20,  // Category mean: 3.89
                    'indicators' => [
                        'workforce_shortage'      => 0.26,  // LMA1: Insufficient skilled workers (Mean: 3.99, Rank: 1)
                        'labor_turnover'          => 0.25,  // LMA3: Frequent turnover (Mean: 3.89, Rank: 2)
                        'productivity_rate'       => 0.25,  // LMA4: Low productivity (Mean: 3.84, Rank: 3)
                        'recruitment_bottlenecks' => 0.24,  // LMA2: Recruitment bottlenecks (Mean: 3.82, Rank: 4)
                    ],
                ],
                'material_supply' => [
                    'label' => 'Material Supply, Procurement & Equipment',
                    'weight' => 0.20,  // Category mean: 4.03 (HIGHEST)
                    'indicators' => [
                        'inventory_management' => 0.34,  // MSP3: Poor storage/inventory (Mean: 4.07, Rank: 1)
                        'supplier_delays'      => 0.33,  // MSP1: Supplier delays (Mean: 4.05, Rank: 2)
                        'material_shortages'   => 0.33,  // MSP2: Material shortages (Mean: 3.97, Rank: 3)
                    ],
                ],
                'financial' => [
                    'label' => 'Financial Constraints',
                    'weight' => 0.15,  // Category mean: 3.93
                    'indicators' => [
                        'capital_allocation'    => 0.21,  // FC1: Insufficient capital (Mean: 4.08, Rank: 1)
                        'cost_estimation'       => 0.20,  // FC4: Inaccurate estimation (Mean: 3.94, Rank: 2)
                        'financial_constraints' => 0.20,  // FC5: Unexpected constraints (Mean: 3.89, Rank: 3)
                        'cash_flow'             => 0.20,  // FC3: Cash flow constraints (Mean: 3.88, Rank: 4)
                        'payment_delays'        => 0.19,  // FC2: Delayed payments (Mean: 3.84, Rank: 5)
                    ],
                ],
                'environmental' => [
                    'label' => 'Environmental and Social Factors',
                    'weight' => 0.10,  // Category mean: 3.90
                    'indicators' => [
                        'weather_delays'   => 0.21,  // ESF1: Extreme weather (Mean: 4.01, Rank: 1)
                        'site_drainage'    => 0.20,  // ESF2: Poor drainage (Mean: 3.89, Rank: 2)
                        'site_constraints' => 0.20,  // ESF3: Terrain/soil (Mean: 3.88, Rank: 3)
                        'community_issues' => 0.19,  // ESF4: Community concerns (Mean: 3.85, Rank: 4)
                        'safety_risks'     => 0.20,  // ESF5: Safety incidents (Mean: 3.85, Rank: 4)
                    ],
                ],
                'political' => [
                    'label' => 'Political Interference & External Factors',
                    'weight' => 0.10,  // Category mean: 3.82
                    'indicators' => [
                        'government_regulations' => 0.26,  // PEF1: Government regulations (Mean: 3.85, Rank: 1)
                        'policy_changes'         => 0.25,  // PEF2: Policy changes (Mean: 3.84, Rank: 2)
                        'political_interference' => 0.25,  // PEF3: Political interference (Mean: 3.80, Rank: 3)
                        'economic_conditions'    => 0.24,  // PEF4: Economic conditions (Mean: 3.78, Rank: 4)
                    ],
                ],
            ],
        ],

        // SOP 2 - Cost overruns - Survey-based indicators only (N=390)
        'cost' => [
            'label' => 'Cost Overrun Risk',
            'categories' => [
                'material_price' => [
                    'label' => 'Material Price Fluctuations',
                    'weight' => 0.30,  // Category mean: 4.00 (HIGHEST)
                    'indicators' => [
                        'cement_price_increase'   => 0.21,  // MPF2: Cement/concrete increases (Mean: 4.08, Rank: 1)
                        'fuel_price_fluctuation'  => 0.20,  // MPF3: Fuel prices (Mean: 4.06, Rank: 2)
                        'supplier_price_changes'  => 0.20,  // MPF5: Supplier price changes (Mean: 3.99, Rank: 3)
                        'steel_price_fluctuation' => 0.20,  // MPF1: Steel prices (Mean: 3.98, Rank: 4)
                        'inflation_impact'        => 0.19,  // MPF4: Inflation (Mean: 3.88, Rank: 5)
                    ],
                ],
                'design_changes' => [
                    'label' => 'Design Changes and Variations',
                    'weight' => 0.20,  // Category mean: 3.93
                    'indicators' => [
                        'design_revisions' => 0.21,  // DVC1: Frequent revisions (Mean: 3.99, Rank: 1)
                        'change_orders'    => 0.20,  // DCV2: Change orders (Mean: 3.98, Rank: 2)
                        'incomplete_plans' => 0.20,  // DCV3: Incomplete plans (Mean: 3.94, Rank: 3)
                        'design_errors'    => 0.20,  // DCV4: Design errors (Mean: 3.88, Rank: 4)
                        'scope_changes'    => 0.19,  // DCV5: Scope changes (Mean: 3.84, Rank: 5)
                    ],
                ],
                'labor_costs' => [
                    'label' => 'Labor Costs',
                    'weight' => 0.15,  // Category mean: 3.91
                    'indicators' => [
                        'additional_workers'      => 0.21,  // LC3: Hiring additional workers (Mean: 3.97, Rank: 1)
                        'overtime'                => 0.20,  // LC2: Overtime pay (Mean: 3.92, Rank: 2)
                        'wage_increases'          => 0.20,  // LC1: Wage increases (Mean: 3.89, Rank: 3)
                        'subcontracted_labor_cost'=> 0.20,  // LC5: Subcontracting (Mean: 3.89, Rank: 3)
                        'low_productivity_cost'   => 0.19,  // LC4: Low productivity (Mean: 3.88, Rank: 4)
                    ],
                ],
                'equipment_logistics' => [
                    'label' => 'Equipment and Logistics Costs',
                    'weight' => 0.15,  // Category mean: 3.90
                    'indicators' => [
                        'rental_costs'         => 0.21,  // ELC2: Rental fees (Mean: 3.95, Rank: 1)
                        'equipment_breakdowns' => 0.20,  // ELC1: Breakdowns (Mean: 3.89, Rank: 2)
                        'transport_delays'     => 0.20,  // ELC3: Transport delays (Mean: 3.89, Rank: 2)
                        'equipment_maintenance'=> 0.20,  // ELC5: Poor maintenance (Mean: 3.89, Rank: 2)
                        'fuel_costs'           => 0.19,  // ELC4: Fuel costs (Mean: 3.88, Rank: 3)
                    ],
                ],
                'scope_adjustments' => [
                    'label' => 'Project Scope Adjustments',
                    'weight' => 0.10,  // Category mean: 3.99
                    'indicators' => [
                        'client_changes'         => 0.21,  // PSA1: Client changes (Mean: 4.08, Rank: 1)
                        'scope_modifications'    => 0.20,  // PSA5: Scope modifications (Mean: 3.98, Rank: 3)
                        'additional_requirements'=> 0.20,  // PSA2: Additional requirements (Mean: 3.97, Rank: 2)
                        'project_expansion'      => 0.20,  // PSA3: Project expansion (Mean: 3.97, Rank: 2)
                        'unplanned_work'         => 0.19,  // PSA4: Unplanned work (Mean: 3.95, Rank: 4)
                    ],
                ],
                'political_cost' => [
                    'label' => 'Political & External Cost Factors',
                    'weight' => 0.10,  // Category mean: 3.88
                    'indicators' => [
                        'permit_requirements'  => 0.21,  // PECF2: Permit requirements (Mean: 3.93, Rank: 1)
                        'new_regulations_cost' => 0.20,  // PECF1: New regulations (Mean: 3.89, Rank: 2)
                        'tax_changes'          => 0.20,  // PECF3: Tax changes (Mean: 3.87, Rank: 3)
                        'economic_instability' => 0.20,  // PECF5: Economic instability (Mean: 3.85, Rank: 4)
                        'inflation_cost'       => 0.19,  // PECF4: Inflation (Mean: 3.84, Rank: 5)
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
