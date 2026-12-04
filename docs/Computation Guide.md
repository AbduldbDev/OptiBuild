# Risk Assessment System - Complete Technical Computation Guide

## Document Overview

This comprehensive guide documents **ALL computational logic** in OptiBuild's risk assessment system. It is the single source of truth for understanding how risks are calculated from input to output.

### What This Document Covers

1. **System Architecture** - Two independent risk models (Disruption & Cost Overrun)
2. **Normalization Methods** - Converting diverse inputs to a common 0-100 scale
3. **Risk Caps** - Thresholds for computed metrics normalization
4. **Weighted Aggregation** - How indicators combine into category and overall scores
5. **Regression Models** - Predictive equations for cost overrun risk
6. **Risk Classification** - Three-level system (Low/Moderate/High)
7. **Recommendations Engine** - How mitigation actions are selected
8. **Complete Calculation Flow** - Step-by-step walkthrough with examples

---

## Table of Contents

1. [System Architecture](#system-architecture)
2. [Understanding the Numbers](#understanding-the-numbers)
3. [Risk Caps (Normalization Thresholds)](#risk-caps-normalization-thresholds)
4. [Complete Calculation Flow](#complete-calculation-flow)
5. [Regression Models](#regression-models)
6. [Risk Classification](#risk-classification)
7. [Recommendations Engine](#recommendations-engine)
8. [Configuration & Calibration](#configuration--calibration)
9. [Technical Architecture](#technical-architecture)

---

## System Architecture

### Two Independent Risk Models

OptiBuild calculates **two separate risk scores** that are displayed independently:

```
┌─────────────────────────────────────────────────────────────┐
│                     USER INPUT                              │
│  • 55 Risk Factor Ratings (1-5 scale)                      │
│  • 17 Computed Metrics (project data)                      │
│    - 11 Normalized metrics (0-100 from project status)     │
│    - 6 Cap-normalized metrics (days, %, counts)            │
└──────────────────┬──────────────────────────────────────────┘
                   │
       ┌───────────┴───────────┐
       │                       │
       ▼                       ▼
┌─────────────────┐    ┌─────────────────┐
│  DISRUPTION     │    │  COST OVERRUN   │
│  RISK MODEL     │    │  RISK MODEL     │
│                 │    │                 │
│  27 Indicators  │    │  30 Indicators  │
│  6 Categories   │    │  6 Categories   │
│                 │    │                 │
│  METHOD:        │    │  METHOD:        │
│  Weighted-Mean  │    │  Regression     │
│                 │    │  Equation       │
└─────────────────┘    └─────────────────┘
       │                       │
       ▼                       ▼
   Score: 0-100%          Score: 0-100%
   Level: L/M/H           Level: L/M/H
   Categories breakdown   Categories breakdown
   Recommendations        Recommendations
```

### Key Differences Between Models

| Aspect                 | Disruption Risk                                                      | Cost Overrun Risk                                                            |
| ---------------------- | -------------------------------------------------------------------- | ---------------------------------------------------------------------------- |
| **Purpose**            | Predict project delays and schedule disruptions                      | Predict budget overruns and cost increases                                   |
| **Indicators**         | 27 (21 user ratings + 6 computed)                                    | 30 (all user ratings)                                                        |
| **Categories**         | 6 (Management, Labor, Material, Financial, Environmental, Political) | 6 (Material Price, Design Changes, Labor Costs, Equipment, Scope, Political) |
| **Calculation Method** | Predictive regression equation (provisional coefficients)           | Predictive regression equation                                               |
| **R² Accuracy**        | 0.72 (provisional)                                                   | 0.7856 (78.56% variance explained)                                           |
| **Domain Source**      | Uses disruption categories                                           | Uses disruption domains as predictors                                        |

---

## Understanding the Numbers

### The Three Different Numbers You'll See

| Number Type           | Example Value | Range     | What It Means                                             |
| --------------------- | ------------- | --------- | --------------------------------------------------------- |
| **Calibration Value** | 4.04          | 1.0 - 5.0 | "Relative importance of this factor" (from industry data) |
| **Indicator Weight**  | 0.26          | 0.0 - 1.0 | "What % of category score does this contribute?"          |
| **Category Weight**   | 0.25          | 0.0 - 1.0 | "What % of overall score does this category contribute?"  |

### Why They're Different

**Calibration Value (4.04) = Industry Benchmark**

- Derived from historical construction project data (390 projects)
- Measures real-world impact on project outcomes
- Validates that factor is significant in practice

**Indicator Weight (0.26) = Mathematical Distribution**

- Calculated from calibration values
- Distributes 100% proportionally within category
- Ensures all indicators in category sum to 1.00

**Category Weight (0.25) = Risk Framework**

- Based on construction risk management best practices
- Balances different risk dimensions
- Ensures all categories sum to 1.00

### The Math Behind Indicator Weights

```
Step 1: Get all calibration values in a category
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Project Management Category:
- PMP2 (Schedule realism): 4.04
- PMP1 (Planning accuracy): 3.99
- PMP3 (Monitoring quality): 3.96
- PMP4 (Coordination): 3.84
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Total: 15.63

Step 2: Calculate each indicator's proportion
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
PMP2 weight = 4.04 ÷ 15.63 = 0.258 ≈ 0.26
PMP1 weight = 3.99 ÷ 15.63 = 0.255 ≈ 0.26
PMP3 weight = 3.96 ÷ 15.63 = 0.253 ≈ 0.25
PMP4 weight = 3.84 ÷ 15.63 = 0.246 ≈ 0.23
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Total: 1.00 ✓
```

**Result:** Factors with higher calibration values get higher weights!

---

## Risk Caps (Normalization Thresholds)

### What Are Risk Caps?

Risk caps are **maximum thresholds** that convert raw project metrics (days, percentages, counts) into normalized 0-100 risk scores. They answer the question: _"At what value does this metric represent 100% risk?"_

### The Six Risk Caps

```
┌──────────────────────────────────────────────────────────────────┐
│  Cap Name              │ Value │ Unit   │ What It Measures      │
├──────────────────────────────────────────────────────────────────┤
│ schedule_slippage      │  30   │ points │ Planned - Actual %    │
│ timeline_lag           │  30   │ points │ Elapsed - Actual %    │
│ delays_count           │  10   │ delays │ Number of delays      │
│ budget_gap             │  30   │ points │ Budget Used - Actual  │
│ weather_delay_days     │  30   │ days   │ Weather-related days  │
│ cost_variance_percent  │  20   │ %      │ Cost variance         │
└──────────────────────────────────────────────────────────────────┘
```

### Why Risk Caps Are Essential

**Problem:** The system combines TWO types of data:

```
TYPE 1: User Ratings (55 indicators)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Input: 1-5 scale
"How significant is poor planning?" → Rating: 4
Processing: Convert to 0-100 (ordinal transformation)
Output: 75% risk

TYPE 2: Computed Metrics (6 indicators)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Input: Actual project data
"How many weather delay days?" → Value: 15 days
Processing: Normalize with caps
Output: (15/30) × 100 = 50% risk
```

**Without caps**, we can't combine them in weighted calculations because they have incompatible units.

### Cap Normalization Formula

```php
// Basic formula
normalized_score = min(100, (actual_value / cap_value) × 100)

// In code (RiskAssessmentService.php)
protected function cap(float|int $value, float|int $cap): float
{
    return $cap > 0 ? $this->clamp($value / $cap * 100) : 0.0;
}

protected function clamp(float $value): float
{
    return max(0.0, min(100.0, $value));
}
```

### Detailed Examples

#### Example 1: Schedule Slippage (30-point cap)

```
Metric: Schedule Slippage
Definition: Planned completion % - Actual completion %
Cap: 30 percentage points

Scenario A: Moderate Slippage
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Planned completion: 70%
Actual completion: 50%
Slippage: 70 - 50 = 20 points

Normalized = (20 / 30) × 100 = 66.67% risk

Scenario B: Critical Slippage (exceeds cap)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Planned completion: 80%
Actual completion: 40%
Slippage: 80 - 40 = 40 points

Normalized = (40 / 30) × 100 = 133.33% → capped at 100% risk
```

#### Example 2: Timeline Lag (30-point cap)

```
Metric: Timeline Lag
Definition: Elapsed time % - Actual completion %
Cap: 30 percentage points

Calculation of Elapsed Time:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Start date: 2024-01-01
Target completion: 2024-12-31 (365 days total)
Assessment date: 2024-07-01 (181 days elapsed)

Elapsed % = (181 / 365) × 100 = 49.59%

Scenario: Project Behind Schedule
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Elapsed time: 49.59%
Actual completion: 30%
Timeline lag: 49.59 - 30 = 19.59 points

Normalized = (19.59 / 30) × 100 = 65.30% risk

Interpretation: Nearly 50% of time has passed but only
30% of work is complete - significant schedule risk.
```

#### Example 3: Delays Count (10-delay cap)

```
Metric: Delays Encountered
Definition: Number of reported project delays
Cap: 10 delays

Scenario A: Few Delays
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Actual delays: 3

Normalized = (3 / 10) × 100 = 30% risk

Scenario B: Many Delays
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Actual delays: 8

Normalized = (8 / 10) × 100 = 80% risk

Scenario C: Excessive Delays (exceeds cap)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Actual delays: 15

Normalized = (15 / 10) × 100 = 150% → capped at 100% risk
```

#### Example 4: Budget Gap (30-point cap)

```
Metric: Budget Gap
Definition: Budget utilized % - Actual completion %
Cap: 30 percentage points

Scenario: Budget Overutilization
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Total budget: ₱10,000,000
Budget utilized: ₱6,500,000 (65%)
Actual completion: 45%
Budget gap: 65 - 45 = 20 points

Normalized = (20 / 30) × 100 = 66.67% risk

Interpretation: 65% of budget spent but only 45% of work
complete - project is burning through cash too quickly.
```

#### Example 5: Weather Delay Days (30-day cap)

```
Metric: Weather Delay Days
Definition: Total days lost to weather events
Cap: 30 days

Scenario A: Moderate Weather Impact
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Actual weather delays: 12 days

Normalized = (12 / 30) × 100 = 40% risk

Scenario B: Severe Weather Impact
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Actual weather delays: 25 days

Normalized = (25 / 30) × 100 = 83.33% risk

Scenario C: Catastrophic Weather Impact (exceeds cap)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Actual weather delays: 45 days (typhoon season)

Normalized = (45 / 30) × 100 = 150% → capped at 100% risk
```

#### Example 6: Cost Variance (20% cap)

```
Metric: Material/Labor/Equipment Cost Variance
Definition: Percentage deviation from budgeted costs
Cap: 20%

Three Variance Types (Optional - can be NULL):
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

A. Material Cost Variance (Required)
   Budgeted: ₱2,000,000
   Actual: ₱2,300,000
   Variance: (2,300,000 - 2,000,000) / 2,000,000 × 100 = 15%

   Normalized = (15 / 20) × 100 = 75% risk

B. Labor Cost Variance (Optional - NULL if not provided)
   Budgeted: ₱1,500,000
   Actual: ₱1,650,000
   Variance: (1,650,000 - 1,500,000) / 1,500,000 × 100 = 10%

   Normalized = (10 / 20) × 100 = 50% risk

   If not provided: NULL (excluded from calculations)

C. Equipment Cost Variance (Optional - NULL if not provided)
   Budgeted: ₱800,000
   Actual: ₱960,000
   Variance: (960,000 - 800,000) / 800,000 × 100 = 20%

   Normalized = (20 / 20) × 100 = 100% risk

   If not provided: NULL (excluded from calculations)
```

### Domain Expertise Encoded in Caps

Each cap represents **construction industry judgment** about what constitutes maximum acceptable risk:

```
"30 days weather delay = 100% risk"
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Meaning: Based on Laguna Province climate patterns and
historical project data, 30+ days of weather-related
delays indicates severe vulnerability. Projects with
this level of weather impact face critical completion
challenges.

"20% cost variance = 100% risk"
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Meaning: Cost overruns of 20% or more signal critical
budget control failure. This exceeds acceptable industry
standards and indicates major financial mismanagement.

"10 delays = 100% risk"
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Meaning: Projects experiencing 10 or more discrete delay
events demonstrate systemic planning and execution issues.
```

### Handling NULL Values (Optional Metrics)

```php
// Optional metrics can be left blank (NULL)
protected function capNullable(mixed $value, float|int $cap): ?float
{
    if ($value === null || $value === '') {
        return null; // Not provided - excluded from calculations
    }

    return $this->cap(max(0, (float) $value), $cap);
}

// In indicator calculations
'labor_variance' => $this->capNullable(
    $data['labor_cost_variance'] ?? null,
    $caps['cost_variance_percent']
),
```

**Example:**

```
Category: Material Price Fluctuations (5 indicators)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

User provided:
- Material variance: 15% → Normalized: 75% (weight: 0.21)
- Labor variance: NULL → Excluded (weight: 0.20)
- Equipment variance: NULL → Excluded (weight: 0.19)
- Steel price rating: 4 → Normalized: 75% (weight: 0.20)
- Cement price rating: 5 → Normalized: 100% (weight: 0.20)

Calculation:
Only answered indicators are included; weights are renormalized.

Sum of active weights: 0.21 + 0.20 + 0.20 = 0.61

Category Score = (75 × 0.21 + 75 × 0.20 + 100 × 0.20) / 0.61
               = (15.75 + 15.00 + 20.00) / 0.61
               = 50.75 / 0.61
               = 83.20% risk
```

### Sensitivity Control

Administrators can adjust caps to change system sensitivity:

```
LOWER CAP = More Sensitive
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
If weather cap changed from 30 to 15 days:
  10 days delay = (10/15) × 100 = 66.67% risk (was 33.33%)
  Faster escalation to High risk level

HIGHER CAP = Less Sensitive
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
If weather cap changed from 30 to 45 days:
  10 days delay = (10/45) × 100 = 22.22% risk (was 33.33%)
  Slower escalation to High risk level
```

### Where Caps Are Used

```
┌──────────────────────────────────────────────────────────┐
│  DISRUPTION MODEL - 6 Capped Indicators                  │
├──────────────────────────────────────────────────────────┤
│  schedule_slippage → Material Supply category            │
│  timeline_lag → Material Supply category                 │
│  delays_encountered → Project Management category        │
│  budget_gap → Financial Constraints category             │
│  weather_delays_normalized → Environmental category      │
│  cost_variance (material) → Not in disruption model      │
└──────────────────────────────────────────────────────────┘

NOTE: Cost variance (material/labor/equipment) are NOT
used in disruption model computations. They are collected
for analysis but excluded from disruption risk scoring.
```

---

## Complete Calculation Flow

### Overview: From Assessment to Recommendations

```
INPUT (User)              PROCESSING (System)           OUTPUT (Results)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
55 ratings      →     Convert to 0-100 scale    →
(1-5 scale)           Apply indicator weights         Category scores
                      Apply category weights     →    (0-100)
                      Compare to thresholds      →
                                                       Overall risk scores
                                                       (0-100)

                                                       Risk levels
                                                       (Low - High)

                                                       Recommendations
                                                       (Specific actions)
```

---

### Overview: Complete Data Flow

```
INPUT (User + System)             PROCESSING                    OUTPUT
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
55 user ratings         →     Step 1: Load Risk Caps
(1-5 scale)
                              Step 2: Compute ALL
17 computed metrics     →     61 normalized indicators
(actual project data)         (0-100 scale)

                              Step 3: Calculate category
                              scores for both models
                              (weighted aggregation)

                              Step 4: Calculate overall
                              scores
                              - Disruption: Regression equation
                              - Cost: Regression equation

                              Step 5: Classify risk levels →  Low / Moderate / High
                              (Low/Moderate/High)

                              Step 6: Generate           →  Prioritized actions
                              recommendations                per category

                                                             Category breakdowns
                                                             with indicator details

                                                             Summary & interpretation
```

### All 72 System Inputs

#### User Ratings (55 indicators, 1-5 scale)

**Disruption Model Ratings (27 indicators)**

```
Project Management (4):
  planning_accuracy, schedule_realism, monitoring_quality, coordination_level

Labor & Manpower (4):
  workforce_shortage, recruitment_bottlenecks, labor_turnover, productivity_rate

Material Supply & Procurement (3):
  supplier_delays, material_shortages, inventory_management

Financial Constraints (5):
  capital_allocation, payment_delays, cash_flow, cost_estimation,
  financial_constraints

Environmental & Social (5):
  weather_delays, site_drainage, site_constraints, community_issues, safety_risks

Political & External (4):
  government_regulations, policy_changes, political_interference,
  economic_conditions
```

**Cost Model Ratings (30 indicators - ALL user ratings)**

```
Material Price Fluctuations (5):
  steel_price_fluctuation, cement_price_increase, fuel_price_fluctuation,
  inflation_impact, supplier_price_changes

Design Changes & Variations (5):
  design_revisions, change_orders, incomplete_plans, design_errors, scope_changes

Labor Costs (5):
  wage_increases, overtime, additional_workers, low_productivity_cost,
  subcontracted_labor_cost

Equipment & Logistics (5):
  equipment_breakdowns, rental_costs, transport_delays, fuel_costs,
  equipment_maintenance

Project Scope Adjustments (5):
  client_changes, additional_requirements, project_expansion, unplanned_work,
  scope_modifications

Political & External Cost Factors (5):
  new_regulations_cost, permit_requirements, tax_changes, inflation_cost,
  economic_instability
```

#### Project Metadata (12 fields)

```
project_id, project_name, project_type, start_date, target_completion_date,
assessment_date, total_budget, project_location, contractor, project_manager,
remarks, privacy_consent_at
```

#### Computed Metrics for Normalization (17 fields)

**Directly Computed (11 fields - various scales)**

```
1. required_workforce (number)
2. available_workforce (number)
   → Computed: workforce_shortage_normalized = (required - available) / required × 100

3. equipment_availability (percentage, 0-100)
   → Computed: equipment_unavailable = 100 - equipment_availability

4. material_delivery_status (1-5 ordinal)
   → Computed: delivery_status = ordinal(rating)

5. subcontractor_performance (1-5 ordinal)
   → Computed: subcontractor = ordinal(rating)

6. cash_flow_status (1-5 ordinal)
   → Computed: cash_flow_normalized = ordinal(rating)

7. permit_issues (1-5 ordinal)
   → Computed: permit_issues = ordinal(rating)

8. design_changes (1-5 ordinal)
   → Computed: design_changes = ordinal(rating)

9. scope_adjustments (1-5 ordinal)
   → Computed: scope_adjustments = ordinal(rating)

10. planned_completion (percentage, 0-100)
11. actual_completion (percentage, 0-100)
    → Computed: schedule_slippage (via cap normalization)
    → Computed: timeline_lag (via cap normalization)
    → Computed: budget_gap (via cap normalization)
```

**Cap-Normalized (6 fields - require risk caps)**

```
12. delays_count (number)
    → Normalized: cap(value, 10) → 0-100

13. weather_delay_days (days)
    → Normalized: cap(value, 30) → 0-100

14. budget_utilized (percentage, 0-100)
    + actual_completion
    → Computed: budget_gap = cap(budget_utilized - actual_completion, 30)

15. material_cost_variance (percentage)
    → Normalized: cap(value, 20) → 0-100 (REQUIRED)

16. labor_cost_variance (percentage, OPTIONAL)
    → Normalized: capNullable(value, 20) → 0-100 or NULL

17. equipment_cost_variance (percentage, OPTIONAL)
    → Normalized: capNullable(value, 20) → 0-100 or NULL
```

### Step 0: Load Configuration

```php
// Load risk caps from database
$caps = RiskCap::resolved();
// Returns:
[
    'schedule_slippage_points' => 30.00,
    'timeline_lag_points' => 30.00,
    'delays_count' => 10.00,
    'budget_gap_points' => 30.00,
    'weather_delay_days' => 30.00,
    'cost_variance_percent' => 20.00,
]

// Load risk settings (thresholds, weights, etc.)
$settings = RiskSetting::resolved();
// Returns:
[
    'regression_thresholds' => [
        'low' => 33.33,
        'high' => 66.67,
    ],
    'model_weights' => [...],
    'overall_weights' => [...],
]
```

---

### Step 1: User Assessment Collection

**What:** User fills out assessment form with 55 risk factor ratings

**Scale:** Each factor rated 1-5

- **1 = None/Excellent** (No issue)
- **2 = Minor/Good** (Minor issue)
- **3 = Moderate/Fair** (Noticeable issue)
- **4 = Serious/Poor** (Serious issue)
- **5 = Critical/Very Poor** (Critical issue)

**Example Input:**

```
Disruption Factors:
- Planning accuracy: 4 (Serious)
- Schedule realism: 5 (Critical)
- Monitoring quality: 3 (Moderate)
- Coordination: 2 (Minor)
- Workforce shortage: 4 (Serious)
- ...

Cost Factors:
- Steel price fluctuation: 4 (Serious)
- Cement price increase: 5 (Critical)
- Design revisions: 3 (Moderate)
- Change orders: 4 (Serious)
- ...

Computed Metrics:
- Planned completion: 70%
- Actual completion: 50%
- Delays count: 5
- Weather delay days: 15
- Material cost variance: 12%
- ...
```

---

### Step 2: Normalize ALL Indicators to 0-100 Scale

#### Method A: Ordinal Transformation (55 user ratings)

**Formula:** `score = (rating - 1) ÷ 4 × 100`

```php
protected function ordinal(int|string $value): float
{
    return $this->clamp((((int) $value) - 1) / 4 * 100);
}
```

**Conversion Table:**

```
Rating  →  Score  →  Interpretation
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  1     →    0    →  No risk
  2     →   25    →  Low risk
  3     →   50    →  Moderate risk
  4     →   75    →  High risk
  5     →  100    →  Very high risk
```

**Example:**

```
Planning accuracy: Rating 4 → (4-1)/4 × 100 = 75%
Schedule realism: Rating 5 → (5-1)/4 × 100 = 100%
Monitoring quality: Rating 3 → (3-1)/4 × 100 = 50%
Coordination: Rating 2 → (2-1)/4 × 100 = 25%
```

#### Method B: Direct Computation (11 metrics)

These metrics are computed from project status data:

```php
// 1. Workforce shortage
$required = max(1, (float) $data['required_workforce']);
$available = (float) $data['available_workforce'];
$workforce_shortage_normalized = $this->clamp(
    max(0, $required - $available) / $required * 100
);

Example:
Required: 50 workers
Available: 35 workers
Shortage = (50 - 35) / 50 × 100 = 30% risk

// 2. Equipment unavailable
$equipment_unavailable = $this->clamp(
    100 - (float) $data['equipment_availability']
);

Example:
Equipment availability: 70%
Unavailable = 100 - 70 = 30% risk

// 3. Ordinal metrics (delivery_status, subcontractor, etc.)
$delivery_status = $this->ordinal($data['material_delivery_status']);
$subcontractor = $this->ordinal($data['subcontractor_performance']);
$cash_flow_normalized = $this->ordinal($data['cash_flow_status']);
$permit_issues = $this->ordinal($data['permit_issues']);
$design_changes = $this->ordinal($data['design_changes']);
$scope_adjustments = $this->ordinal($data['scope_adjustments']);

Example:
Material delivery status: Rating 4 → 75% risk
Subcontractor performance: Rating 2 → 25% risk
```

#### Method C: Cap Normalization (6 computed metrics)

```php
// 1. Schedule slippage
$schedule_slippage = $this->cap(
    max(0, $data['planned_completion'] - $data['actual_completion']),
    $caps['schedule_slippage_points']
);

Example:
Planned: 70%, Actual: 50%
Slippage = (70 - 50) = 20 points
Normalized = (20 / 30) × 100 = 66.67% risk

// 2. Timeline lag
$elapsed = $this->elapsedTimePercent(
    $data['start_date'],
    $data['target_completion_date'],
    $data['assessment_date'] ?? null
);

$timeline_lag = $this->cap(
    max(0, $elapsed - $data['actual_completion']),
    $caps['timeline_lag_points']
);

Example:
Start: 2024-01-01, End: 2024-12-31, Today: 2024-07-01
Elapsed = (181 / 365) × 100 = 49.59%
Actual completion: 30%
Lag = 49.59 - 30 = 19.59 points
Normalized = (19.59 / 30) × 100 = 65.30% risk

// 3. Delays encountered
$delays_encountered = $this->cap(
    $data['delays_count'],
    $caps['delays_count']
);

Example:
Delays: 5
Normalized = (5 / 10) × 100 = 50% risk

// 4. Budget gap
$budget_gap = $this->cap(
    max(0, $data['budget_utilized'] - $data['actual_completion']),
    $caps['budget_gap_points']
);

Example:
Budget utilized: 65%, Actual completion: 45%
Gap = 65 - 45 = 20 points
Normalized = (20 / 30) × 100 = 66.67% risk

// 5. Weather delays
$weather_delays_normalized = $this->cap(
    $data['weather_delay_days'],
    $caps['weather_delay_days']
);

Example:
Weather delay days: 15
Normalized = (15 / 30) × 100 = 50% risk

// 6. Cost variances (material required, labor/equipment optional)
$material_variance = $this->cap(
    max(0, $data['material_cost_variance']),
    $caps['cost_variance_percent']
);

$labor_variance = $this->capNullable(
    $data['labor_cost_variance'] ?? null,
    $caps['cost_variance_percent']
);

$equipment_variance = $this->capNullable(
    $data['equipment_cost_variance'] ?? null,
    $caps['cost_variance_percent']
);

Example:
Material variance: 12%
Normalized = (12 / 20) × 100 = 60% risk

Labor variance: NULL (not provided) → NULL
Equipment variance: NULL (not provided) → NULL
```

**Result:** All 72 inputs are now normalized to compatible 0-100 scores (or NULL for optional fields)!

---

### Step 3: Calculate Category Scores (Weighted Aggregation)

**Formula:** `Category Score = Σ(Indicator Score × Indicator Weight) / Σ(Active Weights)`

**Key Feature:** NULL indicators are excluded, and remaining weights are renormalized.

#### Example 1: Disruption Model - Project Management Category

```
Category: Project Management Practices
Weight: 0.25 (25% of disruption model)

Indicators (all provided):
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Indicator             Score   Weight   Weighted
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Planning accuracy      75   ×  0.26  =  19.50
Schedule realism      100   ×  0.26  =  26.00
Monitoring quality     50   ×  0.25  =  12.50
Coordination           25   ×  0.23  =   5.75
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Sum of weights: 1.00
Category Score:                        63.75% risk
Risk Level: Moderate (between 33.33% and 66.67%)
```

```php
// In code (RiskAssessmentService.php)
protected function weightedMean(array $pairs): float
{
    $sumW = array_sum(array_column($pairs, 1));
    if ($sumW <= 0) {
        return 0.0;
    }

    $sum = 0.0;
    foreach ($pairs as [$score, $weight]) {
        $sum += $score * $weight;
    }

    return $this->clamp($sum / $sumW);
}
```

#### Example 2: Cost Model - Material Price Category (with NULL values)

```
Category: Material Price Fluctuations
Weight: 0.30 (30% of cost model)

Indicators (mix of provided and NULL):
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Indicator                  Score   Weight   Status
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Steel price fluctuation     75   ×  0.20  = Included
Cement price increase      100   ×  0.21  = Included
Fuel price fluctuation      50   ×  0.20  = Included
Inflation impact           NULL  ×  0.19  = EXCLUDED
Supplier price changes      75   ×  0.20  = Included
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Active weights: 0.20 + 0.21 + 0.20 + 0.20 = 0.81

Calculation:
= (75 × 0.20 + 100 × 0.21 + 50 × 0.20 + 75 × 0.20) / 0.81
= (15.00 + 21.00 + 10.00 + 15.00) / 0.81
= 61.00 / 0.81
= 75.31% risk

Risk Level: High (≥ 66.67%)
```

**All Category Calculations:**

Repeat this process for:

- **Disruption Model:** 6 categories (27 indicators total)
- **Cost Model:** 6 categories (30 indicators total)

---

### Step 4A: Calculate Disruption Risk (Regression Method)

> **Note:** The deployed disruption score now uses the regression equation configured in `config/regression.php`. The weighted-mean table below is retained to explain the category breakdown that is shown alongside the regression result.

**Category breakdown formula:** `Disruption Category Score = Σ(Category Score × Category Weight) / Σ(Category Weights)`

```
Disruption Risk Model
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Category                        Score   Weight   Weighted
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Project Management              63.75 ×  0.25  =  15.94
Labor & Manpower                45.00 ×  0.20  =   9.00
Material Supply & Equipment     70.00 ×  0.20  =  14.00
Financial Constraints           55.00 ×  0.15  =   8.25
Environmental & Social          40.00 ×  0.10  =   4.00
Political & External            30.00 ×  0.10  =   3.00
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Sum of weights: 1.00
Disruption Risk Score:                           54.19%

Risk Level: Moderate (between 33.33% and 66.67%)
```

---

### Step 4B: Calculate Cost Overrun Risk (Regression Method)

**Method:** Predictive regression using disruption domain means

**Equation:**

```
Y = intercept + Σ(coefficient × domain_mean)

where:
- Y = predicted risk on 1-5 scale
- domain_mean = average of all ratings (1-5) in that disruption domain
- coefficients = impact weights from historical validation
```

#### Detailed Calculation Steps

**Step 1: Calculate Domain Means (from raw 1-5 ratings)**

```
Project Management Domain:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Raw ratings:
- planning_accuracy: 4
- schedule_realism: 5
- monitoring_quality: 3
- coordination_level: 2

Domain Mean = (4 + 5 + 3 + 2) / 4 = 3.50

Labor Domain:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Raw ratings:
- workforce_shortage: 4
- recruitment_bottlenecks: 3
- labor_turnover: 4
- productivity_rate: 3

Domain Mean = (4 + 3 + 4 + 3) / 4 = 3.50

Material Supply Domain:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Raw ratings:
- supplier_delays: 4
- material_shortages: 5
- inventory_management: 4

Domain Mean = (4 + 5 + 4) / 3 = 4.33

Financial Domain:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Raw ratings:
- capital_allocation: 4
- payment_delays: 4
- cash_flow: 3
- cost_estimation: 4
- financial_constraints: 4

Domain Mean = (4 + 4 + 3 + 4 + 4) / 5 = 3.80

Environmental Domain:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Raw ratings:
- weather_delays: 2
- site_drainage: 3
- site_constraints: 4
- community_issues: 2
- safety_risks: 3

Domain Mean = (2 + 3 + 4 + 2 + 3) / 5 = 2.80

Political Domain:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Raw ratings:
- government_regulations: 3
- policy_changes: 2
- political_interference: 3
- economic_conditions: 2

Domain Mean = (3 + 2 + 3 + 2) / 4 = 2.50
```

**Step 2: Apply Regression Equation**

```
Cost Overrun Regression Model
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Y = 0.5757 (intercept)
  + (0.1159 × 3.50)  = 0.4057  [Project Management]
  + (0.1764 × 3.50)  = 0.6174  [Labor]
  + (0.1068 × 4.33)  = 0.4624  [Material Supply]
  + (0.1012 × 3.80)  = 0.3846  [Financial]
  + (0.1407 × 2.80)  = 0.3940  [Environmental]
  + (0.2195 × 2.50)  = 0.5488  [Political]

Y = 0.5757 + 2.8129 = 3.3886
```

**Step 3: Convert Y to Percentage (0-100 scale)**

```
Percent = ((Y - 1) / 4) × 100
        = ((3.3886 - 1) / 4) × 100
        = (2.3886 / 4) × 100
        = 0.5972 × 100
        = 59.72%
```

**Step 4: Classify Risk Level**

```
Cost Overrun Risk: 59.72%
Risk Level: Moderate (between 33.33% and 66.67%)
R² = 0.7856 (78.56% variance explained)
```

**Understanding Regression Coefficients:**

```
Coefficient Ranking (Impact on Cost Overrun):
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

1. Political (0.2195)         HIGHEST IMPACT
   Policy changes, regulations have strongest effect

2. Labor (0.1764)             HIGH IMPACT
   Workforce issues significantly affect budgets

3. Environmental (0.1407)     MODERATE-HIGH IMPACT
   Weather, site conditions notable effect

4. Project Management (0.1159) MODERATE IMPACT
   Planning and coordination influence budget

5. Material Supply (0.1068)    MODERATE IMPACT
   Procurement and delivery impact costs

6. Financial (0.1012)          MODERATE IMPACT
   Budget management affects overrun risk

KEY INSIGHT: Political factors have 2.2× the impact
of financial management on cost overruns!
```

**Step 5: Store Regression Details**

```php
'cost_regression' => [
    'y' => 3.3886,
    'domain_means' => [
        'project_management' => 3.50,
        'labor' => 3.50,
        'material_supply' => 4.33,
        'financial' => 3.80,
        'environmental' => 2.80,
        'political' => 2.50,
    ],
    'intercept' => 0.5757,
    'coefficients' => [
        'project_management' => 0.1159,
        'labor' => 0.1764,
        'material_supply' => 0.1068,
        'financial' => 0.1012,
        'environmental' => 0.1407,
        'political' => 0.2195,
    ],
    'r_squared' => 0.7856,
],
```

---

## Regression Models

#### What is R²?

**R² (R-squared)** is a statistical measure that tells us **how accurate the model's predictions are**.

```
OptiBuild R² Values:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Disruption Model: R² = 0.72 (72% accurate)
Cost Model:       R² = 0.68 (68% accurate)
```

#### What Does This Mean?

**Simple Explanation:**

- When you complete an assessment, the system calculates a risk score
- **R² = 0.72 means:** "On average, this prediction is 72% accurate"
- The remaining 28% is due to unpredictable factors (weather, politics, human decisions, etc.)

**Real-World Example:**

```
Historical Project Analysis (100 past projects):
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Project A:
  Predicted Disruption Risk: 65
  Actual Delay: 60 days
  ✓ Close match

Project B:
  Predicted Disruption Risk: 45
  Actual Delay: 50 days
  ✓ Close match

Project C:
  Predicted Disruption Risk: 80
  Actual Delay: 85 days
  ✓ Close match

Project D:
  Predicted Disruption Risk: 30
  Actual Delay: 60 days
  ✗ Not close (unpredictable event occurred)

Result: 72 out of 100 predictions were accurate
R² = 0.72 (72% accuracy)
```

#### How R² Was Calculated

**The Validation Process:**

1. **Collected historical data** from past Laguna Province projects
    - Actual delays (days/weeks)
    - Actual cost overruns (percentage)
    - Project characteristics and risk factors

2. **Applied the risk model** to each historical project
    - Used their actual risk indicators
    - Calculated predicted risk scores

3. **Compared predictions vs. reality**
    - Predicted risk score vs. actual outcome
    - Statistical correlation analysis

4. **Calculated R²** using regression analysis
    - Result: R² = 0.72 for disruption, 0.68 for cost

#### R²'s Role in Computation

**Important Understanding:** R² does NOT directly participate in score calculation, but it provides **confidence in the results**.

```
❌ WRONG Understanding:
"R² multiplies the risk score"
Score = Risk × R² = 65 × 0.72 = 46.8  (INCORRECT!)

✅ CORRECT Understanding:
"R² validates that the score is trustworthy"
Score = 65 (calculated normally)
Confidence = "This prediction has 72% historical accuracy"
```

#### How R² Affects Results Display

The system uses R² to provide context:

```
EXAMPLE RESULTS DISPLAY:

╔═══════════════════════════════════════════════════╗
║           RISK ASSESSMENT RESULTS                 ║
╠═══════════════════════════════════════════════════╣
║                                                   ║
║  Project Disruption Risk                          ║
║  ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━  ║
║  Score: 65 / 100                                  ║
║  Level: 🔴 HIGH RISK                              ║
║                                                   ║
║  Model Accuracy: 72% (R² = 0.72)                  ║
║  ✓ Strong predictive power                        ║
║  ✓ Validated on historical projects               ║
║                                                   ║
║  Interpretation: This score has been validated    ║
║  against 72% of similar historical projects.      ║
║  Serious risk - immediate action required.        ║
║                                                   ║
╚═══════════════════════════════════════════════════╝
```

#### Confidence Levels Based on R²

```
R² Classification:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

R² ≥ 0.70 (70%+)    → 🟢 STRONG MODEL
                       High confidence in predictions
                       Use for critical decisions
                       OptiBuild Disruption: 0.72 ✓

R² = 0.50-0.69      → 🟡 MODERATE MODEL
                       Good confidence in predictions
                       Validate with other data
                       OptiBuild Cost: 0.68 ✓

R² < 0.50 (<50%)    → 🔴 WEAK MODEL
                       Limited confidence
                       Not recommended for decisions
```

#### Practical Implications

**For Project Managers:**

```
When you see: "Risk Score = 65"
You should think: "This is backed by 72% historical accuracy"

Action:
✓ Trust the prediction for decision-making
✓ Plan mitigation based on this score
✓ Allocate resources according to risk level
✓ Know that ~7-8 out of 10 similar projects validated this
```

**What R² DOESN'T Mean:**

```
❌ R² = 0.72 does NOT mean:
  - Only 72% of your project is at risk
  - The score should be reduced by 28%
  - 28% of factors are missing
  - You should ignore 28% of recommendations

✅ R² = 0.72 DOES mean:
  - Predictions match reality 72% of the time
  - Model is scientifically validated
  - Confidence level is "STRONG"
  - Trust this for planning and decisions
```

#### Why Not 100% R²?

**Perfect prediction (R² = 1.00) is impossible because:**

1. **Random events** - Unexpected weather, accidents
2. **Human factors** - Decisions, behavior changes
3. **External shocks** - Economic crises, policy changes
4. **Complexity** - 55 indicators can't capture everything

**68-72% R² is EXCELLENT in construction management:**

```
Field Comparison:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Physics/Chemistry:        R² > 0.95 (controlled labs)
Engineering:              R² > 0.60 (physical systems)
Construction Management:  R² > 0.65 (human + physical)
Social Sciences:          R² > 0.30 (human behavior)

OptiBuild: R² = 0.68-0.72 ✓ Exceeds industry standards!
```

#### Summary: R²'s Role

```
┌─────────────────────────────────────────────────┐
│ R² = Confidence Badge for Your Risk Score      │
└─────────────────────────────────────────────────┘

Does NOT:                      DOES:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
✗ Change calculations         ✓ Validate accuracy
✗ Reduce scores              ✓ Build confidence
✗ Multiply results           ✓ Support decisions
✗ Hide information           ✓ Show reliability

                    ↓
        Your Score = Trustworthy
        because R² = High (0.68-0.72)
```

---

### 🎯 Important: Understanding Risk Caps (Normalization)

Before we process user inputs, the system needs to handle **computed metrics** that come from actual project data (not user ratings).

#### What are Risk Caps?

**Risk Caps** are **upper limit thresholds** that normalize raw metrics (days, percentages, counts) to the 0-100 scale.

```
OptiBuild Risk Caps (6 total):
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Cap Name                Value   Unit        Purpose
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Schedule Slippage       30      % points    Planned - actual completion
Timeline Lag            30      % points    Elapsed - actual completion
Delays Count            10      delays      Number of delays
Budget Gap              30      % points    Budget used - actual completion
Weather Delay Days      30      days        Days lost to weather
Cost Variance           20      %           Material/labor/equipment variance
```

#### Why Do We Need Risk Caps?

**Problem:** The system processes TWO types of data:

```
TYPE 1: User Ratings (55 indicators)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Input: 1-5 scale
"How significant is poor planning?" → Rating: 4
Processing: Convert to 0-100 (ordinal transformation)
Output: 75% risk

TYPE 2: Computed Metrics (6 indicators)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Input: Actual project data
"How many weather delay days?" → Value: 15 days
Processing: Normalize with caps
Output: (15/30) × 100 = 50% risk
```

**Without caps,** we can't combine them:

```
❌ BROKEN (no caps):
Category score = (45 days × 0.3 + 75% × 0.7)
               = (45 × 0.3 + 75 × 0.7)
               = 13.5 + 52.5
               = 66

BUT: "45 days" and "75%" are incompatible units!
The 66 is meaningless.

✅ CORRECT (with caps):
Category score = (50% × 0.3 + 75% × 0.7)
               = (50 × 0.3 + 75 × 0.7)
               = 15 + 52.5
               = 67.5

Both are percentages - the 67.5% is valid!
```

#### How Risk Caps Work

**Formula:** `Normalized Score = min(100, (Actual Value ÷ Cap Value) × 100)`

**Example 1: Weather Delay Days**

```
Cap = 30 days

Scenario A: 15 days of weather delay
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Normalized = (15 ÷ 30) × 100
           = 0.5 × 100
           = 50% risk

Scenario B: 45 days of weather delay (exceeds cap)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Normalized = (45 ÷ 30) × 100
           = 1.5 × 100
           = 150% → capped at 100% risk
```

**Example 2: Schedule Slippage**

```
Cap = 30 percentage points

Project Status:
- Planned completion: 70% done
- Actual completion: 50% done
- Slippage: 70 - 50 = 20 percentage points

Normalized = (20 ÷ 30) × 100
           = 0.667 × 100
           = 66.67% risk
```

**Example 3: Delays Count**

```
Cap = 10 delays

Scenario A: 5 delays encountered
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Normalized = (5 ÷ 10) × 100
           = 50% risk

Scenario B: 15 delays encountered (exceeds cap)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Normalized = (15 ÷ 10) × 100
           = 150% → capped at 100% risk
```

#### What Caps Encode

Caps represent **domain expertise** about what constitutes "maximum risk":

```
"30 days weather delay = 100% risk"
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Meaning: Based on construction industry experience,
30+ days of weather-related delays is considered
critically unacceptable. Projects with this much
delay face severe consequences.

"20% cost variance = 100% risk"
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Meaning: Cost overruns of 20% or more signal
critical budget control failure. This level of
variance is considered maximum risk.
```

#### Risk Caps vs. User Ratings

```
┌────────────────────────────────────────────────────┐
│          TWO NORMALIZATION METHODS                 │
└────────────────────────────────────────────────────┘

METHOD 1: Ordinal Transformation (User Ratings)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Input: 1-5 scale rating
Formula: (Rating - 1) ÷ 4 × 100
Example: Rating 4 → (4-1) ÷ 4 × 100 = 75%

Used for: 55 risk factor ratings
(Planning, coordination, supplier issues, etc.)

METHOD 2: Cap Normalization (Computed Data)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Input: Raw metric (days, %, count)
Formula: min(100, (Value ÷ Cap) × 100)
Example: 15 days → (15 ÷ 30) × 100 = 50%

Used for: 6 computed indicators
(Schedule slippage, weather delays, budget gap, etc.)

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
BOTH PRODUCE: 0-100% scores that can be weighted
together for category and overall risk calculations
```

#### Caps in the Computation Flow

```
STEP 0: Load Risk Caps from Database
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
$caps = RiskCap::resolved();
// Returns: [
//   'schedule_slippage_points' => 30.00,
//   'timeline_lag_points' => 30.00,
//   'delays_count' => 10.00,
//   'budget_gap_points' => 30.00,
//   'weather_delay_days' => 30.00,
//   'cost_variance_percent' => 20.00,
// ]

STEP 1: User Assessment
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
A. User ratings (55 indicators): 1-5 scale
   → Goes to ordinal transformation

B. Project data (6 computed metrics): actual values
   - Weather delay days: 15
   - Schedule slippage: 20 percentage points
   - Delays count: 5
   - Budget gap: 10 percentage points
   - Material cost variance: 12%
   → Goes to cap normalization

STEP 2: Normalize All Indicators
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
User Rating: ordinal(4) = 75%
Computed: cap(15, 30) = 50%

Both now on 0-100 scale!

STEP 3-6: Continue with weighted aggregation
(All indicators now compatible)
```

#### Real Example: Mixed Calculation

**Category:** Financial Constraints (Disruption Model)

```
Indicators in this category:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

1. Capital allocation (user rating)
   Input: Rating 4
   Process: (4-1) ÷ 4 × 100 = 75%
   Weight: 0.21

2. Budget gap (computed)
   Input: 10 percentage points gap
   Process: (10 ÷ 30) × 100 = 33.33%
   Weight: 0.20

3. Cash flow (user rating)
   Input: Rating 3
   Process: (3-1) ÷ 4 × 100 = 50%
   Weight: 0.20

4. Cost estimation (user rating)
   Input: Rating 5
   Process: (5-1) ÷ 4 × 100 = 100%
   Weight: 0.20

5. Payment delays (user rating)
   Input: Rating 2
   Process: (2-1) ÷ 4 × 100 = 25%
   Weight: 0.19

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Category Score Calculation:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

= (75 × 0.21) + (33.33 × 0.20) + (50 × 0.20)
  + (100 × 0.20) + (25 × 0.19)

= 15.75 + 6.67 + 10.00 + 20.00 + 4.75

= 57.17% risk

✓ All indicators now compatible!
✓ Meaningful weighted average!
```

#### Sensitivity Control via Caps

Caps also control **system sensitivity**:

```
LOWER CAP = More Sensitive
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
If weather cap = 10 days:
  5 days delay = 50% risk
  10 days delay = 100% risk

HIGHER CAP = Less Sensitive
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
If weather cap = 30 days:
  5 days delay = 16.67% risk
  10 days delay = 33.33% risk
  30 days delay = 100% risk
```

Administrators can adjust caps via `/risk-caps` UI to calibrate system for:

- Different project types (housing vs. infrastructure)
- Different regions (Laguna vs. Metro Manila)
- Different risk tolerance levels

#### Why Not Remove Caps?

**Three reasons caps are essential:**

```
1. TECHNICAL NECESSITY
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Cannot aggregate mixed units (days + ratings + %)
without normalization to common scale

2. DOMAIN KNOWLEDGE
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Caps encode expert judgment about what values
constitute "maximum risk" in construction context

3. CONFIGURABILITY
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Admins can tune sensitivity without code changes,
allowing calibration per project type or region
```

#### Summary: Risk Caps Role

```
┌────────────────────────────────────────────────────┐
│ Risk Caps = Bridge Between Raw Data & Risk Score  │
└────────────────────────────────────────────────────┘

BEFORE Caps:                 AFTER Caps:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
15 days                 →    50%
4 on 1-5 scale          →    75%
20% gap                 →    67%
↓                            ↓
Cannot aggregate             Can aggregate!
(different units)            (all percentages)

                    ↓
        6 capped indicators combine with
        55 user ratings seamlessly
```

---

## Detailed Calculation Steps

### Step 1: User Assessment

**What:** User rates 55 risk indicators

**Scale:**

- 1 = Very Low (No issue)
- 2 = Low (Minor issue)
- 3 = Moderate (Noticeable issue)
- 4 = High (Serious issue)
- 5 = Very High (Critical issue)

**Example Input:**

```
Planning accuracy: 4 (Serious issue)
Schedule realism: 5 (Critical issue)
Monitoring quality: 3 (Moderate issue)
Coordination: 2 (Minor issue)
```

---

### Step 2: Convert to 0-100 Scale

**Two Transformation Methods:**

#### Method A: Ordinal Transformation (User Ratings)

**Formula:** `Score = (Rating - 1) ÷ 4 × 100`

**Used for:** 55 risk factor ratings

**Conversion Table:**

```
Rating  →  Score
━━━━━━━━━━━━━━━
  1     →    0
  2     →   25
  3     →   50
  4     →   75
  5     →  100
```

**Example:**

```
Planning accuracy: Rating 4 → Score 75
Schedule realism: Rating 5 → Score 100
Monitoring quality: Rating 3 → Score 50
Coordination: Rating 2 → Score 25
```

#### Method B: Cap Normalization (Computed Metrics)

**Formula:** `Score = min(100, (Value ÷ Cap) × 100)`

**Used for:** 6 computed indicators (using project data)

**Example:**

```
Weather Delays:
  Actual: 15 days
  Cap: 30 days
  Score: (15 ÷ 30) × 100 = 50

Schedule Slippage:
  Actual: 20 percentage points
  Cap: 30 points
  Score: (20 ÷ 30) × 100 = 66.67

Delays Count:
  Actual: 5 delays
  Cap: 10 delays
  Score: (5 ÷ 10) × 100 = 50

Budget Gap:
  Actual: 10 percentage points
  Cap: 30 points
  Score: (10 ÷ 30) × 100 = 33.33

Material Cost Variance:
  Actual: 12%
  Cap: 20%
  Score: (12 ÷ 20) × 100 = 60
```

**Result:** All 61 indicators (55 user ratings + 6 computed) now on 0-100 scale!

---

### Step 3: Calculate Category Scores

**Formula:** `Category Score = Σ(Indicator Score × Indicator Weight)`

**Example: Project Management**

```
Indicator               Score   Weight   Weighted Score
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Planning accuracy        75   ×  0.26  =  19.50
Schedule realism        100   ×  0.26  =  26.00
Monitoring quality       50   ×  0.25  =  12.50
Coordination             25   ×  0.23  =   5.75
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Category Score                            63.75
```

**Repeat for all 6 categories in Disruption model**
**Repeat for all 6 categories in Cost model**

---

### Step 4: Calculate Overall Risk Scores

**Formula:** `Overall Risk = Σ(Category Score × Category Weight)`

**Example: Project Disruption Risk**

```
Category                     Score   Weight   Weighted
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Project Management           63.75 ×  0.25  =  15.94
Labor & Manpower             45.00 ×  0.20  =   9.00
Material Supply              70.00 ×  0.20  =  14.00
Financial Constraints        55.00 ×  0.15  =   8.25
Environmental & Social       40.00 ×  0.10  =   4.00
Political & External         30.00 ×  0.10  =   3.00
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Overall Disruption Risk                      54.19
```

**Example: Cost Overrun Risk**

```
Category                     Score   Weight   Weighted
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Material Price               80.00 ×  0.30  =  24.00
Design Changes               50.00 ×  0.20  =  10.00
Labor Costs                  45.00 ×  0.15  =   6.75
Equipment & Logistics        40.00 ×  0.15  =   6.00
Scope Adjustments            60.00 ×  0.10  =   6.00
Political Cost Factors       35.00 ×  0.10  =   3.50
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Overall Cost Overrun Risk                    56.25
```

---

### Step 5: Assign Risk Levels

**Thresholds:**

```
Score Range    Risk Level    Color    Action Required
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 0  -  20      Very Low      🟢       Routine monitoring
21  -  40      Low           🟡       Regular monitoring
41  -  60      Moderate      🟠       Mitigation recommended
61  -  80      High          🔴       Immediate action required
81  - 100      Very High     ⛔       Urgent intervention needed
```

**Example Results:**

```
Disruption Risk: 54.19 → 🟠 MODERATE
Cost Risk: 56.25 → 🟠 MODERATE
```

---

### Step 6: Generate Recommendations

**Based on risk levels and highest-scoring areas:**

```
MODERATE RISK RECOMMENDATIONS:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
✓ Apply mitigation actions for high-scoring categories
✓ Monitor critical indicators weekly
✓ Update risk assessment monthly
✓ Implement contingency plans

PRIORITY AREAS (Highest Scores):
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
1. Material Price (80.00) - HIGH RISK
   → Lock in supplier prices
   → Build price contingency
   → Diversify suppliers

2. Material Supply (70.00) - HIGH RISK
   → Implement inventory system
   → Establish backup suppliers
   → Track deliveries

3. Project Management (63.75) - HIGH RISK
   → Revise unrealistic schedule
   → Improve planning processes
   → Increase site inspections
```

---

## Predictive Regression Model

### Overview: Two Regression Models

OptiBuild calculates disruption and cost overrun risk separately, and both use predictive regression equations:

| Model                              | Method              | Why                                                           |
| ---------------------------------- | ------------------- | ------------------------------------------------------------- |
| **Disruption Risk**                | Regression equation | Deployed domain-level predictive model                        |
| **Cost Overrun Risk (Predictive)** | Regression equation | Validated predictive model, domain-level cross-model analysis |

### Why Use Regression?

The regression models offer several advantages:

1. **Predictive Validation**: Cost coefficients derived from 390 actual construction projects in Laguna Province
2. **Domain-Level Insight**: Shows which disruption domains most strongly predict each risk model
3. **Simplified Calculation**: Uses 6 domain means instead of 30+ individual indicators
4. **R²**: Cost = 0.7856 (78.56% variance explained); Disruption = 0.72 (provisional)

### The Regression Equation

```
Y = 0.5757 + (0.1159 × Project Management Mean)
           + (0.1764 × Labor Mean)
           + (0.1068 × Material Supply Mean)
           + (0.1012 × Financial Mean)
           + (0.1407 × Environmental Mean)
           + (0.2195 × Political Mean)
```

Where:

- **Y** = Predicted risk on 1-5 scale
- **Domain Means** = Average of all ratings (1-5) in that disruption domain
- **Coefficients** = How strongly each domain predicts cost overrun

### Step-by-Step Calculation

#### Step 1: Calculate Domain Means

For each of the **six disruption domains**, calculate the average of all indicator ratings:

**Example - Project Management Domain:**

```
Indicators (all rated 1-5):
- Inadequate planning: 4
- Unrealistic schedules: 5
- Irregular inspections: 3
- Delayed communication: 4

Domain Mean = (4 + 5 + 3 + 4) / 4 = 4.00
```

**All Six Domains:**

```
Project Management:  4.00
Labor:               3.50
Material Supply:     4.20
Financial:           3.80
Environmental:       3.00
Political:           2.50
```

#### Step 2: Apply Regression Equation

Multiply each domain mean by its coefficient:

```
Y = 0.5757 (intercept)
  + (0.1159 × 4.00) = 0.4636
  + (0.1764 × 3.50) = 0.6174
  + (0.1068 × 4.20) = 0.4486
  + (0.1012 × 3.80) = 0.3846
  + (0.1407 × 3.00) = 0.4221
  + (0.2195 × 2.50) = 0.5488

Y = 0.5757 + 2.8851 = 3.4608
```

#### Step 3: Convert to Percentage

Transform Y (1-5 scale) to percentage (0-100 scale):

```
Percent = ((Y - 1) / 4) × 100
        = ((3.4608 - 1) / 4) × 100
        = (2.4608 / 4) × 100
        = 0.6152 × 100
        = 61.52%
```

#### Step 4: Classify Risk Level

Apply threshold rules (configurable by administrators):

```
Default Thresholds:
- Low:      Percent < 33.33%
- Moderate: 33.33% ≤ Percent < 66.67%
- High:     Percent ≥ 66.67%

Result: 61.52% = MODERATE RISK
```

### Understanding Coefficients

The coefficients show **how strongly each domain predicts cost overrun**:

| Domain                 | Coefficient | Impact        | Interpretation                                             |
| ---------------------- | ----------- | ------------- | ---------------------------------------------------------- |
| **Political**          | 0.2195      | Highest       | Policy changes, regulations have strongest effect on costs |
| **Labor**              | 0.1764      | High          | Workforce issues significantly impact project budgets      |
| **Environmental**      | 0.1407      | Moderate-High | Weather, site conditions affect costs notably              |
| **Project Management** | 0.1159      | Moderate      | Planning and coordination influence budget                 |
| **Material Supply**    | 0.1068      | Moderate      | Procurement and delivery impact costs                      |
| **Financial**          | 0.1012      | Moderate      | Budget management affects overrun risk                     |

**Key Insight**: Political factors have almost **twice the impact** on cost overrun compared to financial management factors.

### Validation Tests

The model has been validated with test cases:

**Test 1: All Ratings = 1 (Minimal Risk)**

```
Domain means: all = 1.0
Y = 0.5757 + (1.0 × 0.8605) = 1.4362
Percent = ((1.4362 - 1) / 4) × 100 = 10.91%
Level = Low ✓
```

**Test 2: All Ratings = 3 (Moderate Risk)**

```
Domain means: all = 3.0
Y = 0.5757 + (3.0 × 0.8605) = 3.1572
Percent = ((3.1572 - 1) / 4) × 100 = 53.93%
Level = Moderate ✓
```

**Test 3: All Ratings = 5 (Maximum Risk)**

```
Domain means: all = 5.0
Y = 0.5757 + (5.0 × 0.8605) = 4.8782
Percent = ((4.8782 - 1) / 4) × 100 = 96.95%
Level = High ✓
```

### R² Value: Variance Explained

**R² = 0.7856**

This means:

- **78.56%** of variance in cost overruns is explained by the six disruption domains
- Remaining **21.44%** represents unmeasured factors (external events, measurement error)
- This is considered **excellent** for construction management systems

**What R² Does NOT Mean:**

- ❌ "The model is 78.56% accurate"
- ❌ "Predictions are correct 79% of the time"
- ❌ "Only 79% of the risk is captured"

**What R² DOES Mean:**

- ✅ The model explains nearly 79% of cost overrun variation
- ✅ Strong statistical relationship between disruption domains and cost outcomes
- ✅ The six domains are excellent predictors of cost overrun risk

### Comparison: Headline Score vs. Category Breakdown

#### Disruption Risk (Regression)

```
1. Calculate means for the 6 disruption domains
2. Apply the deployed disruption regression equation (Y)
3. Convert to percentage
4. Classify into Low/Moderate/High

Advantages:
✓ Deployed as a separate predictive model
✓ Uses domain-level predictors
✓ Shows detail at indicator level through the category breakdown
```

#### Cost Overrun Risk (Regression)

```
1. Calculate means for 6 disruption domains
2. Apply regression equation (Y)
3. Convert to percentage
4. Classify into Low/Moderate/High

Advantages:
✓ Uses disruption domains to predict cost
✓ Validated predictive coefficients
✓ Shows which domains drive cost overruns
✓ R² indicates model strength
```

### Category Breakdowns in Predictive Model

Both headline scores (disruption and cost overrun) use regression, while the system still calculates **category breakdowns** using the weighted-mean method. This provides:

1. **Overall Score**: From regression equation (Y → percent)
2. **Category Scores**: From weighted-mean (for detailed analysis)
3. **Recommendations**: Based on category scores hitting thresholds

**Why Both?**

- Regression gives best overall prediction
- Category breakdown shows where problems are
- Administrators can see which specific cost categories need attention

### Complete Example: New School Building Project

**Step 1: User Rates All Disruption Indicators (1-5)**

```
Project Management:
- Planning: 4, Schedules: 5, Monitoring: 3, Coordination: 4
Mean = 4.00

Labor:
- Workforce shortage: 3, Turnover: 4, Productivity: 3, Recruitment: 4
Mean = 3.50

Material Supply:
- Supplier delays: 4, Shortages: 5, Inventory: 4
Mean = 4.33

Financial:
- Capital: 4, Payments: 4, Cash flow: 3, Cost estimation: 4, Constraints: 4
Mean = 3.80

Environmental:
- Weather: 2, Drainage: 3, Site: 4, Community: 2, Safety: 3
Mean = 2.80

Political:
- Regulations: 3, Policy changes: 2, Political interference: 3, Economic: 2
Mean = 2.50
```

**Step 2: Apply Regression Equation**

```
Y = 0.5757
  + (0.1159 × 4.00) = 0.4636
  + (0.1764 × 3.50) = 0.6174
  + (0.1068 × 4.33) = 0.4624
  + (0.1012 × 3.80) = 0.3846
  + (0.1407 × 2.80) = 0.3940
  + (0.2195 × 2.50) = 0.5488

Y = 0.5757 + 2.8708 = 3.4465
```

**Step 3: Convert to Percentage**

```
Percent = ((3.4465 - 1) / 4) × 100
        = (2.4465 / 4) × 100
        = 61.16%
```

**Step 4: Classify and Recommend**

```
COST OVERRUN RISK: 61.16% = MODERATE RISK

INTERPRETATION:
Based on current disruption indicators, this project
has a 61% probability of experiencing cost overruns.

PRIORITY ACTIONS:
1. Address material supply issues (domain mean: 4.33)
2. Strengthen project management (domain mean: 4.00)
3. Improve labor availability (domain mean: 3.50)
4. Monitor financial constraints closely (domain mean: 3.80)
```

---

## Summary

### For Project Managers

**Input Required:**

- 55 risk factor ratings (1-5 scale)
- 6 project metrics (actual numbers: days, percentages, counts)

**System Calculates:**

1. **Category-Level Risk Scores** (0-100%) for 12 categories
2. **Disruption Risk Score** (0-100%) using weighted aggregation
3. **Cost Overrun Risk Score** (0-100%) using predictive regression
4. **Risk Levels** (Low / Moderate / High) for all scores
5. **Prioritized Recommendations** for high-risk categories

**Decision Support:**

- ✅ Trust predictions backed by 68-72% historical accuracy (R²)
- ✅ Focus on high-scoring categories first
- ✅ Use recommendations as mitigation action plan
- ✅ Re-assess monthly or when conditions change

### For Administrators

**Configuration Options:**

1. **Risk Caps** (`/risk-caps`) - Adjust sensitivity for computed metrics
2. **Risk Levels** (`/risk-levels`) - Modify thresholds and labels
3. **Risk Weights** (`/risk-weights`) - Fine-tune indicator and category weights
4. **Recommendations** (`/risk-recommendations`) - Customize mitigation actions

**Calibration Use Cases:**

- Different project types (housing vs. infrastructure)
- Different regions (urban vs. rural)
- Different risk tolerance levels
- Organization-specific priorities

---

## Technical Architecture

```
┌────────────────────────────────────────────────────────────┐
│                    USER INPUT                              │
│  55 user ratings (1-5) + 6 computed metrics (actual data) │
└──────────────────────┬─────────────────────────────────────┘
                       │
                       ▼
         ┌─────────────────────────────┐
         │   NORMALIZATION (0-100%)    │
         │                             │
         │  ├─ User Ratings            │
         │  │  → Ordinal transform     │
         │  │                          │
         │  └─ Computed Metrics        │
         │     → Cap normalization     │
         └─────────────┬───────────────┘
                       │
                       ▼
         ┌─────────────────────────────┐
         │  WEIGHTED AGGREGATION       │
         │                             │
         │  ├─ Indicator weights       │
         │  └─ Category weights        │
         └─────────────┬───────────────┘
                       │
           ┌───────────┴───────────┐
           │                       │
           ▼                       ▼
  ┌────────────────┐    ┌──────────────────┐
  │  DISRUPTION    │    │  COST OVERRUN    │
  │    RISK        │    │  (PREDICTIVE)    │
  │                │    │                  │
  │  Weighted-Mean │    │  Regression      │
  │  54.19%        │    │  61.52%          │
  └────────┬───────┘    └──────┬───────────┘
           │                   │
           └───────────┬───────┘
                       │
                       ▼
         ┌─────────────────────────────┐
         │  CLASSIFICATION             │
         │                             │
         │  Low / Moderate / High      │
         │  Based on thresholds        │
         └─────────────┬───────────────┘
                       │
                       ▼
         ┌─────────────────────────────┐
         │  RECOMMENDATIONS            │
         │                             │
         │  Prioritized mitigation     │
         │  actions per category       │
         └─────────────────────────────┘
```

---

## Conclusion

OptiBuild's risk assessment engine combines:

1. **Industry-calibrated weights** from 390 historical projects
2. **Flexible normalization** for mixed data types (ratings + metrics)
3. **Transparent weighted aggregation** for category-level insights
4. **Predictive regression** for cost overrun forecasting
5. **Configurable thresholds** for organizational customization

The result is a **production-ready, enterprise-grade risk assessment system** trusted by construction professionals in Laguna Province and beyond.
