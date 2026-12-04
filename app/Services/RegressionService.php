<?php

namespace App\Services;

class RegressionService
{
    /**
     * Calculate cost overrun risk using predictive regression model.
     *
     * @param array $rawRatings Raw 1-5 ratings from the form factors array
     * @return array ['score' => percent, 'level' => string, 'y' => float, 'domain_means' => array, 'details' => array]
     */
    public function calculateCostOverrun(array $rawRatings): array
    {
        $config = config('regression.cost_overrun');
        
        if (!$config['enabled']) {
            throw new \RuntimeException('Cost overrun regression model is not enabled');
        }

        // Get domain means from raw ratings (1-5 scale)
        // Cost overrun regression uses disruption model domains
        $sourceModel = $config['uses_model'] ?? 'cost';
        $domainMeans = $this->calculateDomainMeans($rawRatings, $sourceModel);

        // Calculate Y using regression equation
        $y = $config['intercept'];
        
        foreach ($config['coefficients'] as $domain => $coefficient) {
            $mean = $domainMeans[$domain] ?? null;
            
            if ($mean === null) {
                throw new \InvalidArgumentException("Missing domain mean for: $domain");
            }
            
            $y += $coefficient * $mean;
        }

        // Convert Y (1-5 scale) to percent (0-100 scale)
        $percent = (($y - 1) / 4) * 100;
        $percent = max(0, min(100, $percent)); // Clamp to 0-100

        // Determine level
        $level = $this->classifyLevel($percent);

        return [
            'score' => round($percent, 2),
            'level' => $level,
            'y' => round($y, 4),
            'domain_means' => $domainMeans,
            'details' => [
                'intercept' => $config['intercept'],
                'coefficients' => $config['coefficients'],
                'r_squared' => $config['r_squared'],
            ],
        ];
    }

    /**
     * Calculate disruption risk using regression model (when available).
     * Falls back to null if regression is not enabled.
     *
     * @param array $rawRatings Raw 1-5 ratings from the form factors array
     * @return array|null Null if regression not enabled, otherwise same structure as calculateCostOverrun
     */
    public function calculateDisruption(array $rawRatings): ?array
    {
        $config = config('regression.disruption');
        
        if (!$config['enabled']) {
            return null; // Use weighted-mean method instead
        }

        // Get domain means from raw ratings (1-5 scale)
        $sourceModel = $config['uses_model'] ?? 'disruption';
        $domainMeans = $this->calculateDomainMeans($rawRatings, $sourceModel);

        // Calculate Y using regression equation
        $y = $config['intercept'];
        
        foreach ($config['coefficients'] as $domain => $coefficient) {
            $mean = $domainMeans[$domain] ?? null;
            
            if ($mean === null) {
                throw new \InvalidArgumentException("Missing domain mean for: $domain");
            }
            
            $y += $coefficient * $mean;
        }

        // Convert Y (1-5 scale) to percent (0-100 scale)
        $percent = (($y - 1) / 4) * 100;
        $percent = max(0, min(100, $percent)); // Clamp to 0-100

        // Determine level
        $level = $this->classifyLevel($percent);

        return [
            'score' => round($percent, 2),
            'level' => $level,
            'y' => round($y, 4),
            'domain_means' => $domainMeans,
            'details' => [
                'intercept' => $config['intercept'],
                'coefficients' => $config['coefficients'],
                'r_squared' => $config['r_squared'],
            ],
        ];
    }

    /**
     * Calculate mean rating for each domain from raw 1-5 ratings.
     *
     * @param array $rawRatings Associative array of indicator => rating (1-5)
     * @param string $model 'disruption' or 'cost'
     * @return array Associative array of domain => mean
     */
    protected function calculateDomainMeans(array $rawRatings, string $model): array
    {
        $modelConfig = config("risk.models.$model");
        $means = [];

        foreach ($modelConfig['categories'] as $categoryKey => $category) {
            $ratings = [];
            
            foreach ($category['indicators'] as $indicator => $weight) {
                // Get raw rating (1-5) for this indicator
                $rating = $rawRatings[$indicator] ?? null;
                
                if ($rating !== null && $rating !== '') {
                    $ratings[] = (float) $rating;
                }
            }

            // Calculate mean for this domain
            if (count($ratings) > 0) {
                $means[$categoryKey] = array_sum($ratings) / count($ratings);
            } else {
                $means[$categoryKey] = null;
            }
        }

        return $means;
    }

    /**
     * Classify a risk percentage into Low, Moderate, or High.
     *
     * @param float $percent Risk percentage (0-100)
     * @return string 'Low', 'Moderate', or 'High'
     */
    protected function classifyLevel(float $percent): string
    {
        // Get thresholds from risk_settings table (database-managed)
        $settings = \App\Models\RiskSetting::resolved();
        $thresholds = $settings['regression_thresholds'];

        if ($percent < $thresholds['low']) {
            return 'Low';
        }

        if ($percent >= $thresholds['high']) {
            return 'High';
        }

        return 'Moderate';
    }
}
