<?php

// Correlation matrix showing relationships between disruption and cost domains.
// Rows = disruption domain, columns = cost domain. Keys match config/risk.php categories.
// Based on historical project data analysis from Laguna Province construction projects.
return [
    'overall_rho' => 0.85, // Overall Disruption vs Overall Cost Overrun

    'matrix' => [
        'project_management' => [
            'material_price' => 0.45,
            'design_changes' => 0.50,
            'labor_costs' => 0.52,
            'equipment_logistics' => 0.53,
            'scope_adjustments' => 0.54,
            'political_cost' => 0.59,
        ],
        'labor' => [
            'material_price' => 0.44,
            'design_changes' => 0.58,
            'labor_costs' => 0.57,
            'equipment_logistics' => 0.58,
            'scope_adjustments' => 0.56,
            'political_cost' => 0.55,
        ],
        'material_supply' => [
            'material_price' => 0.43,
            'design_changes' => 0.50,
            'labor_costs' => 0.51,
            'equipment_logistics' => 0.52,
            'scope_adjustments' => 0.53,
            'political_cost' => 0.50,
        ],
        'financial' => [
            'material_price' => 0.46,
            'design_changes' => 0.49,
            'labor_costs' => 0.52,
            'equipment_logistics' => 0.52,
            'scope_adjustments' => 0.50,
            'political_cost' => 0.54,
        ],
        'environmental' => [
            'material_price' => 0.49,
            'design_changes' => 0.58,
            'labor_costs' => 0.62,
            'equipment_logistics' => 0.60,
            'scope_adjustments' => 0.57,
            'political_cost' => 0.60,
        ],
        'political' => [
            'material_price' => 0.44,
            'design_changes' => 0.56,
            'labor_costs' => 0.63,
            'equipment_logistics' => 0.66,
            'scope_adjustments' => 0.58,
            'political_cost' => 0.69,
        ],
    ],

    'bands' => [
        ['min' => 0.70, 'label' => 'Strong Positive'],
        ['min' => 0.40, 'label' => 'Moderate Positive'],
        ['min' => 0.00, 'label' => 'Weak Positive'],
    ],
];
