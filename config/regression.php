<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Risk Level Thresholds
    |--------------------------------------------------------------------------
    |
    | FALLBACK VALUES - Actual thresholds are managed in risk_settings table.
    | These are only used when database is unavailable (e.g., before migrations).
    |
    | Thresholds for classifying risk percentages into Low, Moderate, and High.
    | Used for both disruption and cost overrun risk.
    |
    | Administrators can update these values through the Risk Settings page.
    |
    */

    'thresholds' => [
        'low' => 33.33,       // percent < 33.33 = Low
        'high' => 66.67,      // percent >= 66.67 = High
                              // between = Moderate
    ],

    /*
    |--------------------------------------------------------------------------
    | Recommendation Thresholds
    |--------------------------------------------------------------------------
    |
    | Moderate and High levels get recommendations, Low does not.
    |
    */

    'recommendation_levels' => ['Moderate', 'High'],

    /*
    |--------------------------------------------------------------------------
    | Cost Overrun Regression Model (SOP 3)
    |--------------------------------------------------------------------------
    |
    | Multiple linear regression equation for predicting cost overrun risk
    | based on DISRUPTION domain means (1-5 scale).
    |
    | Note: This regression uses the disruption model's domains
    | (project_management, labor, material_supply, financial, environmental, political)
    | to predict cost overrun risk.
    |
    | Y = intercept + (coefficient × domain_mean) for each domain
    | percent = (Y - 1) / 4 × 100, capped to 0-100
    |
    */

    'cost_overrun' => [
        'enabled' => true,
        'intercept' => 0.5757,
        'coefficients' => [
            'project_management' => 0.1159,
            'labor'              => 0.1764,
            'material_supply'    => 0.1068,
            'financial'          => 0.1012,
            'environmental'      => 0.1407,
            'political'          => 0.2195,
        ],
        'r_squared' => 0.7856,  // Variance explained (adjusted R² = 0.7823, N = 390)
        'uses_model' => 'disruption',  // Uses disruption domains for prediction
    ],

    /*
    |--------------------------------------------------------------------------
    | Disruption Risk Model
    |--------------------------------------------------------------------------
    |
    | Currently uses weighted-mean method. Can be extended to use regression
    | when Jamovi equation is available.
    |
    */

    'disruption' => [
        'enabled' => false,   // Set to true when regression equation is available
        'intercept' => null,
        'coefficients' => [],
        'r_squared' => null,
    ],
];
