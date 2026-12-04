# OptiBuild

**Predictive Risk Assessment System for Construction Projects**

<p>
<a href="https://laravel.com/"><img src="https://img.shields.io/badge/Laravel-12.70.0-FF2D20?logo=laravel&logoColor=white" alt="Laravel 12.70.0"></a>
<a href="https://www.php.net/"><img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.2+"></a>
<a href="https://www.mysql.com/"><img src="https://img.shields.io/badge/MySQL-8.0%2B-4479A1?logo=mysql&logoColor=white" alt="MySQL 8.0+"></a>
<a href="https://tailwindcss.com/"><img src="https://img.shields.io/badge/Tailwind_CSS-4.3.3-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4.3.3"></a>
<a href="https://vite.dev/"><img src="https://img.shields.io/badge/Vite-7.3.7-646CFF?logo=vite&logoColor=white" alt="Vite 7.3.7"></a>
<a href="https://apexcharts.com/"><img src="https://img.shields.io/badge/ApexCharts-3.54.1-008FFB" alt="ApexCharts 3.54.1"></a>
</p>

OptiBuild is a Laravel web application that evaluates housing and infrastructure projects for **project disruption** and **cost overrun** risk. It converts project status inputs — schedule, budget, workforce, materials, cash flow, environmental and political conditions — into weighted **0–100% risk scores**, places every score on a configurable risk scale, and lists the mitigation actions for the categories that need attention.

The risk model is calibrated using historical construction project data from **Laguna Province, Philippines**, and is managed through the system's administration modules rather than being hard-coded in the views.

- [Installation guide](docs/Installation.md)
- [User manual](docs/Users%20Manual.md)

---

## Table of contents

- [Key features](#key-features)
- [Roles](#roles)
- [How risk is calculated](#how-risk-is-calculated)
- [Tech stack](#tech-stack)
- [Project structure](#project-structure)
- [Getting started](#getting-started)
- [Default account](#default-account)
- [Configuration](#configuration)
- [Documentation](#documentation)

---

## Key features

| Area                         | What it does                                                                                                                                         |
| ---------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Accounts**                 | Email/password registration with 6-digit email OTP verification, password reset, role-based access.                                                  |
| **Projects**                 | Full project lifecycle: active, archived and deleted tabs, soft delete + restore, edit history log, archive reasons.                                 |
| **Risk assessment**          | Guided form covering progress/budget, resources and 30+ rated risk factors; computes disruption, cost overrun and overall risk with recommendations. |
| **AI feedback** _(optional)_ | Supplementary Gemini analysis of the computed result. It explains the scores and adds suggestions; it never changes them.                            |
| **Analytics**                | Role-scoped dashboard with up to 11 interactive ApexCharts, period/type/level/location filters, stat cards and a recent-assessments table.           |
| **Contractors**              | Contractor directory with PCAB license status, classification, services and contact details.                                                         |
| **Weather**                  | Live conditions, hourly and 7-day forecasts based on the device's location.                                                                          |
| **Administration**           | User management plus system configuration for risk weights, recommendations, levels and caps.                                                        |

### Analytics at a glance

- **Risk distribution** — donut charts for overall, disruption and cost overrun levels.
- **Assessment trends** — monthly activity and average score trends (switch to quarterly buckets on phones).
- **Risk factor insights** — the highest-contributing disruption and cost indicators.
- **Projects, locations & users** — riskiest projects, assessment counts by project type and municipality, and the most active assessors (admin).
- **Filters** — today / 7 days / 30 days / 3 months / 6 months / this year / custom range, plus project type, risk level and location. Invalid custom ranges are rejected server-side.

Administrators see system-wide analytics; regular users only see their own assessments. Scoping is enforced on the server, never in the browser.

---

## Roles

| Capability                                                 | User | Administrator |
| ---------------------------------------------------------- | :--: | :-----------: |
| Register, sign in, manage own password                     |  ✅  |      ✅       |
| Create and manage own projects                             |  ✅  |      ✅       |
| Run and view risk assessments                              |  ✅  |      ✅       |
| View own analytics                                         |  ✅  |      ✅       |
| View system-wide analytics                                 |  —   |      ✅       |
| View contractors                                           |  ✅  |      ✅       |
| Add / edit / delete contractors                            |  —   |      ✅       |
| Manage user accounts                                       |  —   |      ✅       |
| Configure the risk model, levels, caps and recommendations |  —   |      ✅       |

Roles are stored in `users.user_type` (`user` or `admin`) and enforced by the `UserType` middleware on every protected route. Navigation items are also filtered per role.

---

## How risk is calculated

The engine combines two independent predictive models defined in [`config/risk.php`](config/risk.php):

1. **Project Disruption Risk** — evaluates project management, labor, material supply, financial, environmental and political categories.
2. **Cost Overrun Risk** — evaluates material prices, design changes, labor costs, equipment/logistics, scope adjustments and political/external costs.

Scoring methodology:

1. **Normalize each indicator to 0–100.** Ratings (1–5) map linearly to 0–100, percentage-based inputs are divided by configured caps (e.g. 30 points of schedule slippage = 100%), workforce shortage and equipment availability become ratios.
2. **Category score** = weighted mean of the answered indicators in that category.
3. **Model score** = weighted mean of its category scores.
4. **Overall score** = weighted mean of the disruption and cost scores (50/50 by default).
5. **Classification** — each score is matched against the configured risk levels.

Blank inputs are treated as _unknown_: they are excluded and the remaining weights are renormalized, so a missing optional field never lowers the score as if it were zero risk.

Everything is configurable without code changes:

| Setting                                                   | Stored in                              | Admin page                            |
| --------------------------------------------------------- | -------------------------------------- | ------------------------------------- |
| Category / indicator weights, overall weights, thresholds | `risk_settings` (append-only versions) | Configurations → Risk Model           |
| Risk level names, ranges, colours, interpretations        | `risk_levels`                          | Configurations → Risk Levels          |
| Input caps used during normalization                      | `risk_caps`                            | Configurations → Risk Caps            |
| Mitigation actions per category + severity                | `risk_recommendations`                 | Configurations → Risk Recommendations |

Defaults seeded on a fresh install:

| Score       | Level    | Colour |
| ----------- | -------- | ------ |
| < 33.33     | Low      | Green  |
| 33.33-66.67 | Moderate | Yellow |
| ≥ 66.67     | High     | Red    |

**Predictive Models:** Disruption and cost overrun risks are calculated separately using multiple linear regression:

- Disruption: Y = intercept + Σ(coefficient × disruption domain mean); R² = 0.72
- Cost overrun: Y = intercept + Σ(coefficient × disruption domain mean); R² = 0.7856
- percent = ((Y - 1) / 4) × 100, capped to 0-100
- Both models use the six disruption domain means as predictors

**Correlation Analysis:** The assessment result page displays a correlation matrix showing the relationship between disruption and cost domains (overall correlation = 0.85, based on historical project data).

Recommendations are listed for categories at Moderate or High levels. Changes apply to assessments created afterwards — saved assessments keep their original scores, levels and recommendations.

---

## Tech stack

| Layer         | Technology                                                              |
| ------------- | ----------------------------------------------------------------------- |
| Backend       | PHP 8.2+, Laravel 12                                                    |
| Database      | MySQL / MariaDB                                                         |
| Views         | Blade components                                                        |
| Styling       | Tailwind CSS 4, custom design tokens (`resources/css/app.css`)          |
| Build tool    | Vite 7                                                                  |
| Charts        | ApexCharts 3.54 (vendored locally in `public/vendor/apexcharts.min.js`) |
| Icons / fonts | Font Awesome 6, Google Fonts (Poppins)                                  |
| Page scripts  | Vanilla JS modules in `public/js/` (not bundled by Vite)                |
| Mail          | SMTP (Gmail by default) for OTP, password reset and new-account emails  |
| AI (optional) | Google Gemini via HTTPS                                                 |

The app is responsive from small phones to wide desktops. Trend charts aggregate to quarters below 640px, chart cards shrink safely inside their grid tracks, and the recent-assessments table scrolls horizontally on narrow screens instead of widening the page.

---

## Project structure

```
app/
├── Http/
│   ├── Controllers/        Thin controllers per module
│   ├── Middleware/         UserType.php — role gate
│   └── Requests/           Form Request validation per module
├── Models/                 Project, RiskAssessment, RiskSetting, RiskLevel,
│                           RiskCap, RiskRecommendation, Contractor,
│                           ProjectHistory, User
├── Services/               Business logic (RiskAssessmentService,
│                           AnalyticsService, AiRecommendationService, …)
└── Mail/                   OTP, password reset, new account emails

config/risk.php             Model definition, options, scales, level fallbacks, AI config
database/
├── migrations/             Schema
└── seeders/                Default admin, risk settings, levels, caps, recommendations

public/
├── js/                     analytics/, table/, weather/, ui helpers
└── vendor/apexcharts.min.js

resources/
├── css/app.css             Tailwind theme and design tokens
└── views/
    ├── Pages/              Feature screens (Analytics, Project, RiskAssesment, …)
    ├── Layout/             App shell, sidebar, navbar
    └── components/         Reusable Blade components

routes/web.php              All web routes (auth + role groups)
```

---

## Database schema

![Database Schema](docs/db_diagram.png)

View the complete entity-relationship diagram showing all tables, columns, and foreign key relationships.

---

## Getting started

Quick start on a fresh machine (full details, prerequisites and troubleshooting in the [installation guide](docs/Installation.md)):

```bash
composer install
cp .env.example .env            # PowerShell: Copy-Item .env.example .env
php artisan key:generate

# Create a MySQL database named `optibuild`, then:
php artisan migrate --seed
php artisan storage:link

npm install
npm run build

php artisan serve
```

Open <http://127.0.0.1:8000>, sign in with the seeded administrator account below, and create your first project.

> During development run `npm run dev` alongside `php artisan serve` for hot reloading. If you see an unstyled page, check for a stale `public/hot` file — it points the browser at the Vite dev server.

### Requirements

- PHP **8.2+** with `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`
- Composer **2**
- Node.js **20.19+ / 22.12+** and npm (required by Vite 7)
- MySQL **8** or MariaDB **10.4+**

---

## Default accounts

The `UserSeeder` creates two test accounts on a fresh install:

| Role          | Email                 | Password   | Access Level                   |
| ------------- | --------------------- | ---------- | ------------------------------ |
| Administrator | `admin@optibuild.com` | `password` | Full system access + user mgmt |
| User Account  | `user@optibuild.com`  | `password` | Standard user permissions      |

**Both accounts are pre-verified and have complete profiles for immediate testing.**

**Change these passwords before deploying anywhere beyond a local development machine.**

Public registration always creates a **user** account. Administrators can create additional accounts (including admins) from **Settings → User Management**; new accounts receive a randomly generated password by email.

---

## Configuration

The most relevant `.env` values:

| Variable                                                                           | Purpose                                                                                               |
| ---------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- |
| `APP_NAME`, `APP_URL`                                                              | Application name and base URL                                                                         |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | MySQL connection (default database name: `optibuild`)                                                 |
| `MAIL_*`                                                                           | SMTP credentials — required for OTP verification, password reset and new-account emails               |
| `RISK_AI_ENABLED`                                                                  | Set `true` to enable AI feedback (the example file ships with it disabled); requires `GEMINI_API_KEY` |
| `RISK_AI_PROVIDER`                                                                 | `gemini` (default)                                                                                    |
| `GEMINI_API_KEY`                                                                   | Gemini API key — AI is reported as unavailable when blank                                             |
| `GEMINI_MODEL`                                                                     | Gemini model name (default `gemini-3.1-flash-lite`)                                                   |

For local development without a mail server, set `MAIL_MAILER=log` and read OTP codes from `storage/logs/laravel.log`.

The weather page needs no key: it uses the browser's geolocation with Open-Meteo (primary) and MET Norway (fallback). Browsers only expose geolocation on `localhost` or over HTTPS.

---

## Documentation

| Document                                                  | Contents                                                                                                                                                                                                                              |
| --------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| [Installation guide](docs/Installation.md)                | Prerequisites, setup, seeding, mail, AI, deployment and troubleshooting                                                                                                                                                               |
| [User manual](docs/Users%20Manual.md)                     | Registration, projects, risk assessments, analytics, weather, contractors and administration                                                                                                                                          |
| [Risk Computation Explained](docs/Computation%20Guide.md) | **Complete guide** explaining how risk is calculated from user input to final recommendations. Covers calibration weights, indicator weights, category weights, risk caps normalization, and the full computation flow with examples. |
| [SOP 1–4 Implementation Guide](docs/SOP-1-4-Implementation-Guide.md) | Explains how SOP 1–4 are implemented and computed, including the actual 390-project survey figures, regression coefficients, three-tier classification, and Spearman correlation results. |
| [How the System Works](docs/how-the-system-works.md)      | **Non-technical guide** explaining the MVC architecture, request flow, and how the system processes data. Perfect for clients and stakeholders with zero coding knowledge.                                                            |

## License

This project is proprietary software for professional construction risk assessment. For licensing inquiries, please contact the development team.
