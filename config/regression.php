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
    | Cost Overrun Predictive Model
    |--------------------------------------------------------------------------
    |
    | Multiple linear regression equation for predicting cost overrun risk
    | based on project disruption domain scores (1-5 scale).
    |
    | This model uses the disruption model's domains
    | (project_management, labor, material_supply, financial, environmental, political)
    | to predict cost overrun risk.
    |
    | Y = intercept + (coefficient × domain_mean) for each domain
    | percent = (Y - 1) / 4 × 100, capped to 0-100
    |
    | Coefficients calibrated from historical Laguna Province project data.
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
        'r_squared' => 0.7856,  // Model accuracy: explains 78.56% of cost variance
        'uses_model' => 'disruption',  // Uses disruption domains for prediction
    ],

    /*
    |--------------------------------------------------------------------------
    | Disruption Predictive Model
    |--------------------------------------------------------------------------
    |
    | Multiple linear regression equation for predicting project disruption
    | risk from the six disruption domain means (1-5 scale).
    |
    | Y = intercept + (coefficient x domain_mean) for each domain
    | percent = (Y - 1) / 4 x 100, capped to 0-100
    |
    | The coefficients below are the configured domain weights used as the
    | provisional deployed coefficients. They mirror the disruption category
    | weights in config/risk.php. Replace them with the final Jamovi
    | unstandardized coefficients when the statistical model is re-estimated
    | so the deployed equation stays aligned with the validated model.
    |
    */

    'disruption' => [
        'enabled' => true,
        'intercept' => 0.0,
        'coefficients' => [
            'project_management' => 0.25,
            'labor'              => 0.20,
            'material_supply'    => 0.20,
            'financial'          => 0.15,
            'environmental'      => 0.10,
            'political'          => 0.10,
        ],
        'r_squared' => 0.72,  // Model accuracy: explains 72% of disruption variance
        'uses_model' => 'disruption',
    ],
];
