# OptiBuild — User Manual

This manual explains how to use OptiBuild: registering an account, managing projects, running risk assessments, reading the results, using analytics and weather, and administering the system.

- [1. Roles and access](#1-roles-and-access)
- [2. Accounts and sign-in](#2-accounts-and-sign-in)
- [3. Navigation](#3-navigation)
- [4. Dashboard](#4-dashboard)
- [5. Projects](#5-projects)
- [6. Risk assessments](#6-risk-assessments)
- [7. Understanding the results](#7-understanding-the-results)
- [8. Contractors](#8-contractors)
- [9. Weather](#9-weather)
- [10. Analytics](#10-analytics)
- [11. Profile and password](#11-profile-and-password)
- [12. Administration](#12-administration)
- [13. Frequently asked questions](#13-frequently-asked-questions)
- [14. Data and privacy](#14-data-and-privacy)

---

## 1. Roles and access

OptiBuild has two roles:

| Feature                                             | User | Administrator |
| --------------------------------------------------- | :--: | :-----------: |
| Register, sign in, change own password              |  ✅  |      ✅       |
| Create and manage own projects                      |  ✅  |      ✅       |
| Run risk assessments                                |  ✅  |      ✅       |
| View own analytics                                  |  ✅  |      ✅       |
| View system-wide analytics                          |  —   |      ✅       |
| Browse contractors                                  |  ✅  |      ✅       |
| Add / edit / delete contractors                     |  —   |      ✅       |
| Manage user accounts                                |  —   |      ✅       |
| Configure risk model, levels, caps, recommendations |  —   |      ✅       |

Administrators see two additional sidebar entries: **Configurations** and **User Management**. All data access is checked on the server — changing the address bar cannot reveal another user's records through the normal screens.

---

## 2. Accounts and sign-in

### 2.1 Register

1. Open the application and choose **Register**.
2. Fill in:
    - **Full name**
    - **Email address** (must be unique)
    - **Functional role** — Project Stakeholder, Technical Evaluator / Auditor, or Municipal Engineering Office (LGU)
    - **Designation** — Civil Engineer, Licensed Contractor / PCAB, Project Manager, Site / QA Engineer, or Municipal Planning Officer
    - **Password** — at least 8 characters, entered twice
3. Read and tick the **data privacy consent** checkbox.
4. Submit. A **6-digit verification code** is sent to your email.

### 2.2 Verify your email

1. Enter the 6-digit code on the verification page.
2. The code **expires after 3 minutes**.
3. If it expired or did not arrive, use **Resend** to request a new one.
4. A verified account is signed in automatically and taken to the dashboard.

> If you try to sign in before verifying, the system sends you to the verification page instead.

### 2.3 Sign in

1. Choose **Login**.
2. Enter your email and password.
3. Optionally tick **Remember me**.
4. You are redirected to the dashboard.

### 2.4 Forgot password

1. On the login page choose **Forgot password**.
2. Enter your email address and submit.
3. Open the reset link in the email and set a new password.

### 2.5 Sign out

Use the **profile menu** at the top-right of the screen (avatar) and choose **Sign out**, or the **Sign out** button at the bottom of the sidebar.

---

## 3. Navigation

The sidebar is organised into groups:

**Main**

- **Dashboard** — welcome summary and your recent assessments.
- **Projects** — Active, Archived and Deleted project lists.
- **Analytics** — charts and statistics for assessments.
- **Contractors** — contractor directory.
- **Weather** — live conditions and forecast for your location.

**Settings** _(administrators only)_

- **Configurations** — risk model, recommendations, risk levels and risk caps.
- **User Management** — create, edit and remove user accounts.

On phones and tablets the sidebar opens from the menu button and closes automatically after navigating.

---

## 4. Dashboard

The dashboard greets you by name and shows the **five most recent risk assessments** you created, with:

- project name and location,
- disruption, cost overrun and overall risk percentages,
- the risk level badge and colour,
- the assessment date.

Use **View** on any row to open its full result. When you have no assessments yet, the dashboard shows a short getting-started message.

---

## 5. Projects

Projects hold the basic information that assessments are based on. Each project you create belongs to your account and appears under **Projects**.

### 5.1 Project lists

| Tab          | Shows                                            |
| ------------ | ------------------------------------------------ |
| **Active**   | Projects that are not archived and not deleted   |
| **Archived** | Archived projects (kept for reference)           |
| **Deleted**  | Soft-deleted projects that can still be restored |

Lists are paginated and can be searched.

### 5.2 Create a project

On **Projects → Active**, choose **Add New Project** and complete:

| Field             | Notes                                                                                  |
| ----------------- | -------------------------------------------------------------------------------------- |
| Project name      | Required, up to 255 characters                                                         |
| Project type      | Housing, Road, Bridge, Drainage / Flood Control, Public Building, Other Infrastructure |
| Location          | One of the Laguna municipalities/cities in the list                                    |
| Contractor        | Required text                                                                          |
| Project manager   | Required text                                                                          |
| Start date        | Must fall between **2021-01-01 and 2026-12-31**                                        |
| Target completion | Must be **after** the start date                                                       |
| Total budget      | Greater than zero (PHP)                                                                |
| Status            | Active, On hold or Completed                                                           |
| Description       | Optional, up to 2000 characters                                                        |

Submit to open the new project's details page.

### 5.3 Project details page

The details page contains:

- **Project information** — type, location, contractor, manager, dates, budget, status and description.
- **Risk assessments** — every assessment for the project with scores, levels and dates, plus **New Assessment**, edit/delete controls and a **Deleted assessments** section that allows restoring removed assessments.
- **Project history** — an audit log of every change (who changed what, when and from where).

Actions available on the page:

| Action           | Effect                                                                     |
| ---------------- | -------------------------------------------------------------------------- |
| **Edit project** | Updates the project record and logs the changed fields                     |
| **Archive**      | Moves the project to the Archived tab (an optional reason can be recorded) |
| **Unarchive**    | Returns an archived project to Active                                      |
| **Delete**       | Soft-deletes the project; it moves to the Deleted tab                      |
| **Restore**      | Brings a deleted project back                                              |

### 5.4 Rules to remember

- An **archived** or **deleted** project **cannot be edited** and cannot receive new assessments. Unarchive or restore it first.
- Deleting a project does **not** delete its assessments — they remain attached and are visible again if the project is restored.
- The project history records changes to the name, type, location, contractor, manager, dates, budget, status and description.

---

## 6. Risk assessments

An assessment is a snapshot of a project's condition on a given date, scored by the risk model. To start one:

1. Open the project's details page.
2. Choose **New Assessment**. (Your last assessment for the project is shown as a reference if one exists.)
3. Complete the form described below.
4. Submit with **Run Risk Assessment**.

Assessments also have their own result page, reachable from the project page, the dashboard and the analytics table.

### 6.1 Assessment date

- Defaults to today.
- Cannot be before the project's start date or after today.
- The date represents the point in time the progress figures describe.

### 6.2 Progress & budget status

| Field                   | What to enter                                       |
| ----------------------- | --------------------------------------------------- |
| Planned completion      | Planned progress as of the assessment date, 0–100%  |
| Actual completion       | Actual progress, 0–100%                             |
| Budget utilized         | Percentage of the total budget spent so far, 0–100% |
| Delays encountered      | Number of delays so far                             |
| Design changes          | 1 = None … 5 = Extensive / major redesign           |
| Scope adjustments       | 1 = None … 5 = Major scope expansion                |
| Permit issues           | 1 = None … 5 = Work stopped / permit denied         |
| Material cost variance  | Current material cost variance, % (may be negative) |
| Labor cost variance     | Optional, %                                         |
| Equipment cost variance | Optional, %                                         |
| Weather delay days      | Days lost to weather so far                         |

The two optional variance fields can be left blank — a blank field means **“not provided”** and is excluded from scoring, not treated as zero risk.

### 6.3 Resource availability

| Field                     | What to enter                               |
| ------------------------- | ------------------------------------------- |
| Required workforce        | Workers needed                              |
| Available workforce       | Workers actually available                  |
| Equipment availability    | 0–100%                                      |
| Material delivery status  | 1 = Early / on time … 5 = Critical shortage |
| Subcontractor performance | 1 = Excellent … 5 = Very poor               |
| Cash flow status          | 1 = Healthy … 5 = Critical                  |

### 6.4 Risk factors

Two sections list the model's risk factors:

- **Disruption Risk Factors** — project management, labor, material supply, financial, environmental and political conditions.
- **Cost Overrun Risk Factors** — material prices, design changes, labor costs, equipment/logistics, scope adjustments and external costs.

Each factor is rated **1 (best) to 5 (worst)** using a scale that matches the factor, for example:

| Scale        | Meaning                                      |
| ------------ | -------------------------------------------- |
| Quality      | 1 Excellent → 5 Very poor                    |
| Severity     | 1 None → 5 Critical                          |
| Frequency    | 1 Never → 5 Constantly                       |
| Price change | 1 Decreased / no change → 5 More than 20%    |
| Dependency   | 1 None (all local) → 5 Almost fully imported |

Factors can be left blank if unknown; they are then skipped and the remaining weights are rebalanced.

### 6.5 Notes and consent

- **Remarks** — optional free text.
- **Data privacy consent** — required every time. The assessment cannot be saved without it.

### 6.6 What happens when you submit

1. A full-screen progress indicator appears while the model runs.
2. The system computes the disruption, cost overrun and overall scores, classifies each one, and selects recommendations.
3. The assessment is saved (scores and levels are stored permanently).
4. If AI feedback is configured, it is requested and attached when it completes.
5. You are taken to the result page.

---

## 7. Understanding the results

### 7.1 Score cards

The top of the result page shows three scores, each with its level and colour:

- **Overall Project Risk**
- **Project Disruption Risk**
- **Cost Overrun Risk**

The default risk scale:

| Score  | Level     | Meaning                                   |
| ------ | --------- | ----------------------------------------- |
| ≤ 20%  | Very Low  | Negligible risk, no intervention required |
| ≤ 40%  | Low       | Minor risk, monitoring required           |
| ≤ 60%  | Moderate  | Noticeable risk, mitigation recommended   |
| ≤ 80%  | High      | Serious risk, immediate action required   |
| ≤ 100% | Very High | Critical risk, urgent intervention needed |

The labels, ranges and colours are configurable by an administrator.

### 7.2 How the score is produced (plain language)

1. Every answer is converted to a **0–100 risk value**. For example, 30 points of schedule slippage is treated as 100% risk for that indicator, and a rating of 5 becomes 100% while 1 becomes 0%.
2. Within each risk category, answered indicators are combined using weights.
3. Category scores are combined into the disruption and cost overrun model scores.
4. The overall score is the weighted average of the two model scores (50/50 by default).

Because weights, caps, levels and thresholds are configurable, the exact contribution of each factor may change if an administrator updates the configuration. **Saved assessments keep the scores, levels and recommendations they were created with.**

### 7.3 Breakdowns

Below the score cards, the **Project Disruption Breakdown** and **Cost Overrun Breakdown** show every category with:

- its score and level,
- the weight used,
- each indicator's score and weight.

Categories with no answered indicators are marked as having no data and are excluded from the model score.

### 7.4 Recommendations

Recommendations are listed **only for categories at or above the recommendation threshold** (41% by default), highest score first, split into **Moderate** and **High** severity (61% and above by default). Each item shows the category, its level and one or more mitigation actions.

If no category reaches the threshold, the page states that regular monitoring is sufficient.

### 7.5 AI feedback (optional)

When AI is configured, a supplementary section shows:

- a plain-language summary of what is driving the risk,
- key drivers,
- additional suggested actions beyond the rule-based recommendations,
- items to watch.

AI feedback **never changes the scores or the system recommendations**. If it is disabled, unavailable or fails, the section explains why and the rest of the result is unaffected.

### 7.6 Project progress and conditions

The result page also summarises the project's schedule, budget and assessed conditions (design changes, permits, delivery, subcontractor, cash flow) so the scores can be read in context.

### 7.7 Project outcome

Once the real outcome is known, record it in the **Project Outcome** section:

- **Actual delay days**
- **Actual cost overrun percent** (may be negative for savings)

Choose **Save Outcome**. The values are stored with the assessment and displayed on the page; the form is replaced by the recorded values. This is the reference used to judge the model's accuracy.

### 7.8 Deleting and restoring assessments

- Delete an assessment from the project's assessments list. The record is **soft-deleted** and disappears from the active list.
- The project page keeps a **Deleted assessments** section where it can be **restored**.
- Deleting an assessment does not affect the project itself.

Assessments are point-in-time records and are not editable. To reflect new conditions, run a new assessment.

---

## 8. Contractors

**Contractors** is a directory of construction firms. Each record can hold:

- business name, description and logo,
- contractor classification and services offered,
- PCAB licence number, status (active / expired / suspended) and validity dates,
- contact person, position, number, email and website,
- social links and full address,
- remarks.

All signed-in users can browse the directory and open contractor details. **Administrators** can add new contractors and manage existing records from the list.

---

## 9. Weather

The **Weather** page shows live conditions and forecasts for your current location:

- **Current conditions** — temperature, apparent temperature, condition, humidity, wind and other details.
- **Hourly forecast** — the next hours, scrollable.
- **7-day forecast** — daily highs, lows and conditions.

The page asks the browser for **location permission** on first use. Use the refresh buttons to reload the weather or re-detect your location.

Data comes from free, keyless services (Open-Meteo with a MET Norway fallback) and reverse geocoding for the place name. If providers are unreachable, the page falls back gracefully.

> On phones, browsers only allow location access over **HTTPS** (or on `localhost`). Over a plain network address the page may not be able to detect your position.

---

## 10. Analytics

Open **Analytics** from the sidebar. What you see depends on your role:

- **User** — statistics and charts for **your own** assessments.
- **Administrator** — statistics and charts for **all** assessments in the system.

### 10.1 Filters

| Filter           | Options                                                                                           |
| ---------------- | ------------------------------------------------------------------------------------------------- |
| **Period**       | All time, Today, Last 7 days, Last 30 days, Last 3 months, Last 6 months, This year, Custom range |
| **From / To**    | Shown for a custom range; both are required and the start cannot be after the end                 |
| **Project type** | All types or one type                                                                             |
| **Risk level**   | All levels or one level                                                                           |
| **Location**     | All municipalities or one                                                                         |

Choose **Apply** to update the page. **Reset** clears everything. Your selections remain visible after applying, and invalid custom dates show a validation message instead of loading results.

### 10.2 Overview stat cards

**Administrator (8 cards):** Registered Users · Projects Assessed · Risk Assessments (all time) · Assessments in Period · Projects w/ Disruption Risks · Projects w/ Cost Overrun Risks · High & Critical Assessments · Average Overall Risk.

**User (6 cards):** Projects Assessed · Risk Assessments (with last assessment date) · Avg Disruption Risk · Avg Cost Overrun Risk · Avg Overall Risk · High & Critical Assessments.

“High & Critical” counts assessments in the two highest configured levels (High and Very High by default) for the selected period.

### 10.3 Charts

| Section                         | Charts                                                                                                                |
| ------------------------------- | --------------------------------------------------------------------------------------------------------------------- |
| **Risk Distribution**           | Overall Risk · Disruption Risk · Cost Overrun Risk (donut charts, coloured by level)                                  |
| **Assessment Trends**           | Monthly Assessment Activity · Average Risk Scores Over Time                                                           |
| **Risk Factor Insights**        | Disruption Factors · Cost Overrun Factors (highest average contribution)                                              |
| **Projects, Locations & Users** | Projects by Overall Risk · Assessments by Project Type · Assessments by Location · Assessments by User _(admin only)_ |

All charts are interactive: hover or tap a segment, bar or point for exact values. Charts adapt to the screen size, and the trend charts switch from monthly to **quarterly** grouping on phones so labels stay readable.

### 10.4 Recent assessments

The table at the bottom lists the latest assessments in the selected period with project, type, disruption/cost/overall levels and scores, assessment date and a **View Results** action. Administrators also see **Assessed By**. The table supports sorting and searching and scrolls horizontally on narrow screens.

### 10.5 Loading and empty states

- Charts begin as **skeleton placeholders** and are revealed after they finish rendering (with a short minimum display so the page does not flicker).
- If no assessments match the filters, a clear **empty state** appears with a **Clear filters** shortcut.
- If a single chart cannot be drawn, that card shows an error message while the rest of the page continues to work.

All analytics values are aggregates of **stored assessment results** — nothing is estimated or invented, and projects that were deleted or archived are handled consistently with the rest of the system.

---

## 11. Profile and password

Open the **profile menu** at the top-right and choose **Settings** (or go to `/settings/profile`).

- Your name, email, role and designation are shown.
- Use the password form to set a new password. Enter the current password, the new password and its confirmation.

Administrators change other account details through **User Management**.

---

## 12. Administration

Administrator-only features live under the **Settings** group in the sidebar.

### 12.1 User Management

**Settings → User Management** lists all accounts.

- **Add New User** — enter name, email, role (Administrator or User), functional role, designation and an optional avatar. The system generates a password and emails it to the new user.
- **Edit** — update the account details, role or avatar.
- **Delete** — remove the account. The user can no longer sign in; historical assessments remain in the database for audit purposes.

Assign **Administrator** only to people who need system-wide analytics and configuration access.

### 12.2 Configurations

**Settings → Configurations** is the hub for four modules. A banner reminds you that **changes apply to assessments created afterwards** — saved assessments keep their original scores, levels and recommendations.

#### Risk Model

Two editors:

1. **Model settings** — Overall weights for combining the disruption and cost models, and the recommendation and high-severity thresholds.
2. **Weights** — category weights and indicator weights for both models, grouped by category.

Every save creates a **new version**. The latest version is used for new assessments; previous versions remain in the table for reference.

#### Risk Recommendations

Manage the mitigation actions shown on result pages.

- Each recommendation belongs to a **category** and a **severity** (Moderate = 41–60%, High = above 60% by default).
- A category/severity pair can have several active recommendations, displayed in sort order.
- Deactivate or delete a recommendation to stop showing it on new assessments.
- If no active recommendation exists for a category and severity, the result page says so instead of showing an action.

#### Risk Levels

Manage the risk scale:

- **label** (e.g. Moderate), **maximum score**, **colour**, **interpretation** and **summary**.
- Levels must remain ordered from lowest to highest maximum score.
- Colours drive badges and charts throughout the app.
- If a saved level is renamed or removed, the assessment's stored score is placed on the current scale when viewed.

#### Risk Caps

Caps set the point at which an input counts as 100% risk during normalization:

| Cap               | Default   | Meaning                                    |
| ----------------- | --------- | ------------------------------------------ |
| Schedule slippage | 30 points | Planned % − actual % completion            |
| Timeline lag      | 30 points | Elapsed time % − actual % completion       |
| Delays            | 10 delays | Number of delays encountered               |
| Budget gap        | 30 points | Budget used % − actual % completion        |
| Weather delays    | 30 days   | Days lost to weather                       |
| Cost variance     | 20%       | Material / labor / equipment cost variance |

Changing a cap changes how sensitive new assessments are to that input. Existing assessments are not recalculated.

---

## 13. Frequently asked questions

**Why can't I add an assessment to a project?**
The project is archived or deleted. Unarchive or restore it from the project page first.

**Why is a factor left blank in the breakdown?**
Blank inputs are treated as “not provided”. They stay visible in the breakdown but are excluded from the weighted score.

**Why did my recommendations section say no action is needed?**
No category reached the recommendation threshold (41% by default). That is the expected behaviour for low-risk results.

**Why is AI feedback missing?**
AI is optional. It is reported as _not available_ when no API key is configured, and _could not be generated_ when the provider fails or times out. Scores and recommendations are unaffected.

**Can I edit a saved assessment?**
No. Assessments are point-in-time records. Run a new assessment to capture changed conditions.

**Why do my charts show no data after applying filters?**
The filters excluded every assessment in your scope. Use **Clear filters** or widen the period. A user with no assessments yet always sees this empty state.

**Why do the trend charts show quarters on my phone?**
Below 640px the charts group months into quarters so labels remain readable. Rotate the device or use a wider screen to see monthly detail.

**Why did my score not change after an administrator edited the model?**
Configuration changes apply to **new** assessments only. Saved results keep their original scores.

**The weather page cannot detect my location.**
Allow location permission for the site. On a real phone the page must be served over HTTPS for geolocation to work.

**I deleted a project/assessment by mistake.**
Open **Projects → Deleted** or the project's **Deleted assessments** section and restore it.

---

## 14. Data and privacy

- A privacy consent checkbox is required before any assessment is saved, and the consent time is stored with the record.
- Projects, assessments and personal details are visible only to their owner, except for administrators performing system-wide analysis.
- When AI feedback is enabled, the request contains **de-identified** risk data: scores, levels, category results, factor ratings and project conditions. Names of people, contractor/firm names and the exact location are **not** sent.
- Uploaded avatars and logos are stored on the server's public storage disk.
- Soft-deleted records remain in the database until an administrator restores or permanently removes them.

---

_For setup and deployment instructions, see the [Installation guide](Installation.md)._
