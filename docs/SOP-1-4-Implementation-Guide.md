# OptiBuild SOP 1–4 Guide

## 1. Survey basics

- **Sample:** 390 construction projects in Laguna Province.
- **Scale:** 1 = None, 2 = Minor, 3 = Moderate, 4 = Serious, 5 = Critical.
- **SOP 1 (Disruption):** 6 domains, 25 indicators.
- **SOP 2 (Cost overrun):** 6 domains, 30 indicators, same respondents.

| SOP 1 domain                   | Indicators | Mean | Top indicator (mean)                   | Category weight |
| ------------------------------ | ---------: | ---: | -------------------------------------- | --------------: |
| Project Management (PMP)       |          4 | 3.96 | Unrealistic schedules (4.04)           |            0.25 |
| Labor and Manpower (LMA)       |          4 | 3.89 | Skilled worker shortage (3.99)         |            0.20 |
| Material Supply (MSP)          |          3 | 4.03 | Poor storage/inventory tracking (4.07) |            0.20 |
| Financial Constraints (FC)     |          5 | 3.93 | Insufficient initial capital (4.08)    |            0.15 |
| Environmental and Social (ESF) |          5 | 3.90 | Extreme weather (4.01)                 |            0.10 |
| Political and External (PEF)   |          4 | 3.82 | Government regulations (3.85)          |            0.10 |

| SOP 2 domain                       | Indicators | Mean | Top indicator (mean)                  | Category weight |
| ---------------------------------- | ---------: | ---: | ------------------------------------- | --------------: |
| Material Price Fluctuations (MPF)  |          5 | 4.00 | Cement/concrete prices (4.08)         |            0.30 |
| Design Changes (DCV)               |          5 | 3.93 | Frequent design revisions (3.99)      |            0.20 |
| Labor Costs (LC)                   |          5 | 3.91 | Hiring additional workers (3.97)      |            0.15 |
| Equipment and Logistics (ELC)      |          5 | 3.90 | Equipment rental fees (3.95)          |            0.15 |
| Scope Adjustments (PSA)            |          5 | 3.99 | Client-requested changes (4.08)       |            0.10 |
| Political and External Cost (PECF) |          5 | 3.88 | Additional permit requirements (3.93) |            0.10 |

All indicators fall between about 3.78 and 4.08, so every one is labeled **High Influence**. Full item-level means, SDs, variances and ranks are in `config/risk.php` and `storage/logs/rii_weights.json`.

## 2. How the survey figures are computed

With `f_r` = respondents choosing rating `r`, and N = 390:

```text
Percentage = f_r / N × 100
Mean       = Σ(r × f_r) / N
Variance   = Σ f_r (r − mean)² / (N − 1);  SD = √Variance
RII        = Mean / 5
Indicator weight = Mean / Σ(means in that domain)   (weights sum to 1.00)
```

**Example (PMP1):** counts 3, 13, 83, 177, 114 give Mean = 1,556 / 390 = 3.99, Variance = 0.71, SD = 0.84.

## 3. Runtime scoring (SOP 1 and 2)

1. Normalize each rating: `((rating − 1) / 4) × 100` (1→0, 2→25, 3→50, 4→75, 5→100).
2. **Category score** = Σ(normalized score × indicator weight) ÷ Σ(active weights).
3. **Model score** = Σ(category score × category weight) ÷ Σ(active weights).
4. Blank indicators are skipped and the remaining weights are renormalized, so a missing input is not treated as zero risk.

**Results using survey means:**

- Project Management category: **74.03**.
- Overall weighted-mean disruption score: **73.36%**.
- Overall weighted-mean cost score: **73.62%**.

**Two weight types:**

- **Indicator weights** come from survey means (RII).
- **Category weights** are framework weights set in `config/risk.php` and editable on the Risk Weights admin page. They are not the raw survey RII shares, which are nearly equal at about 0.16–0.17 per domain.

## 4. SOP 3: Multiple linear regression

**Model:** the six disruption domain means predict cost overrun risk (R² = **0.7856**, so 78.56% of variance explained). All predictors are significant.

| Predictor                | Coefficient | Rank |
| ------------------------ | ----------: | ---: |
| Intercept                |      0.5757 |    — |
| Political and External   |      0.2195 |    1 |
| Labor and Manpower       |      0.1764 |    2 |
| Environmental and Social |      0.1407 |    3 |
| Project Management       |      0.1159 |    4 |
| Material Supply          |      0.1068 |    5 |
| Financial Constraints    |      0.1012 |    6 |

**Calculation:**

```text
Y = 0.5757 + Σ(coefficient × domain mean)      (domain mean = simple average of raw 1–5 ratings)
Cost overrun risk (%) = ((Y − 1) / 4) × 100, clamped to 0–100
```

**Example with survey means:** Y = 0.5757 + 3.3578 = 3.9335, so risk = **73.34%** (High).

**Disruption regression (provisional):** it uses the disruption category weights (0.25, 0.20, 0.20, 0.15, 0.10, 0.10) as coefficients, with R² = 0.72, until the real disruption regression output is supplied. The same survey means give **73.32%** (High).

**Classification** (thresholds editable in Risk Settings):

| Score            | Level    |
| ---------------- | -------- |
| < 33.33          | Low      |
| 33.33 to < 66.67 | Moderate |
| ≥ 66.67          | High     |

**Survey risk tiers (390 projects):**

| Tier                          | Count |     % |
| ----------------------------- | ----: | ----: |
| 1: Controlled / Moderate Risk |    40 | 10.26 |
| 2: Elevated Operational Risk  |    99 | 25.38 |
| 3: Critical Compound Risk     |   251 | 64.10 |

These describe how the survey projects were distributed. They are not the app's 33.33/66.67 cutoffs, so align the boundaries before claiming exact parity.

## 5. SOP 4: Spearman correlation

All results are positive and significant (p < 0.001).

**Overall:** Disruption vs. Cost Overruns ρ = **0.85** (Strong Positive).

**Disruption domain vs. overall cost overruns:**

- Political and External: 0.73 (Strong).
- Environmental and Social: 0.70 (Strong).
- Labor and Manpower: 0.65 (Moderate).
- Project Management: 0.63 (Moderate).
- Financial Constraints: 0.62 (Moderate).
- Material Supply: 0.60 (Moderate).

**Overall disruption vs. cost category:**

- Equipment/Logistics: 0.73 and Political/External Cost: 0.73 (Strong).
- Labor Costs: 0.72 (Strong).
- Design Changes: 0.69 (Moderate).
- Scope Adjustments: 0.69 (Moderate).
- Material Price: 0.57 (Moderate).

**Domain-by-category matrix (range 0.43–0.69):**

| Disruption \ Cost | Material | Design | Labor | Equip. | Scope | Political |
| ----------------- | -------: | -----: | ----: | -----: | ----: | --------: |
| Project Mgmt      |     0.45 |   0.50 |  0.52 |   0.53 |  0.54 |      0.59 |
| Labor             |     0.44 |   0.58 |  0.57 |   0.58 |  0.56 |      0.55 |
| Material Supply   |     0.43 |   0.50 |  0.51 |   0.52 |  0.53 |      0.50 |
| Financial         |     0.46 |   0.49 |  0.52 |   0.52 |  0.50 |      0.54 |
| Environmental     |     0.49 |   0.58 |  0.62 |   0.60 |  0.57 |      0.60 |
| Political         |     0.44 |   0.56 |  0.63 |   0.66 |  0.58 |      0.69 |

**Formula:** `ρ = 1 − 6Σd² / (n(n² − 1))`, where d is the rank difference per pair. With ties, use average ranks and compute Pearson on the ranks.

**Bands** (`config/correlation.php`): ≥ 0.70 Strong, 0.40–0.69 Moderate, 0.00–0.39 Weak.

## 6. End-to-end flow

1. The user rates the indicators (1–5).
2. **Weighted-mean path:** normalize → category scores → model score. This gives the **category breakdown**.
3. **Regression path:** raw domain means → coefficients → ((Y − 1) / 4) × 100. This gives the **headline score**. Regression is enabled for disruption and cost, so the headline and the category breakdown are related but not identical.
4. Classify as Low, Moderate or High.
5. Show recommendations, plus the survey Spearman matrix, on the result page.

## 7. Known limitations

- **Weights:** category weights are not proportional to survey RII. Change them in `config/risk.php` if the methodology requires strict proportionality.
- **Disruption regression:** coefficients are provisional.
- **SOP 4:** the matrix is displayed, not recomputed.
- **Legacy levels:** the five-level labels (Very Low to Very High) remain in the `risk_levels` table and in `config/risk.php` for UI colors. Use the three-tier labels when presenting the methodology.
- **Unused metrics:** project-metric indicators (schedule slippage, budget gap, etc.) are computed but not used in category scores. The current model uses 25 disruption and 30 cost survey items.
- **Mean bands:** 1.00–1.80 Very Low, 1.81–2.60 Low, 2.61–3.40 Moderate, 3.41–4.20 High, 4.21–5.00 Very High. Update these if the study's official guide differs.

## 8. Key files

| Concern                          | File                                            |
| -------------------------------- | ----------------------------------------------- |
| Indicators, domains, weights     | `config/risk.php`                               |
| Regression equations, thresholds | `config/regression.php`                         |
| Correlation matrix, bands        | `config/correlation.php`                        |
| Scoring                          | `RiskAssessmentService.php`                     |
| Regression and classification    | `RegressionService.php`                         |
| Survey RII data                  | `storage/logs/rii_weights.json`, `rii_raw.json` |
| Result page                      | `Pages/RiskAssesment/show.blade.php`            |
