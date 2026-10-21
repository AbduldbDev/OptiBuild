<?php

return [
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

    'summaries' => [
        'Very Low'  => 'The project is in a healthy position. Continue regular monitoring.',
        'Low'       => 'Minor risks were detected. Keep monitoring the indicators listed below.',
        'Moderate'  => 'Noticeable risks were detected. Apply the mitigation actions below before they escalate.',
        'High'      => 'Serious risks were detected. Immediate action is required on the priority items below.',
        'Very High' => 'Critical risk exposure. Urgent intervention and management review are needed.',
    ],
];
