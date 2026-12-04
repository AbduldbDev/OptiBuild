# Installation Guide

This guide walks you through installing OptiBuild on a local development machine and preparing it for a server deployment. Follow the steps in order — the application depends on the database, application key, built assets and mail configuration being in place before it can be used.

- [1. Requirements](#1-requirements)
- [2. Install the PHP dependencies](#2-install-the-php-dependencies)
- [3. Create the environment file](#3-create-the-environment-file)
- [4. Create the database](#4-create-the-database)
- [5. Configure the database connection](#5-configure-the-database-connection)
- [6. Migrate and seed](#6-migrate-and-seed)
- [7. Link storage](#7-link-storage)
- [8. Build the front-end assets](#8-build-the-front-end-assets)
- [9. Configure mail](#9-configure-mail)
- [10. Configure AI feedback (optional)](#10-configure-ai-feedback-optional)
- [11. Run the application](#11-run-the-application)
- [12. Verify the installation](#12-verify-the-installation)
- [Default accounts](#default-accounts)
- [Daily development commands](#daily-development-commands)
- [Troubleshooting](#troubleshooting)
- [Production deployment](#production-deployment)

---

## 1. Requirements

| Software    | Version                 | Notes                                                                                           |
| ----------- | ----------------------- | ----------------------------------------------------------------------------------------------- |
| PHP         | 8.2 or newer            | Extensions: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo` |
| Composer    | 2.x                     | <https://getcomposer.org/download/>                                                             |
| Node.js     | 20.19+ or 22.12+        | Required by Vite 7; npm is bundled                                                              |
| MySQL       | 8.0+ (or MariaDB 10.4+) | A database named `optibuild` is used by default                                                 |
| Web browser | Any modern browser      | Chrome, Edge, Firefox or Safari                                                                 |

Optional:

- **Git** to clone the repository.
- **XAMPP / Laragon / WAMP** if you prefer a bundled Apache + MySQL + PHP stack.
- A **Gemini API key** if you want the optional AI feedback section.

> **Windows users:** commands in this guide are shown in a shell-neutral form. In PowerShell use `Copy-Item` instead of `cp`, and if npm scripts are blocked by the execution policy run them through `cmd /c "npm run build"`.

---

## 2. Install the PHP dependencies

From the project root:

```bash
composer install
```

If you are setting the project up from scratch and want the automated path, `composer run setup` installs dependencies, creates the environment file, generates the application key, runs migrations, and installs/builds the front-end assets. It does **not** seed data or create the storage link, so still complete steps 6 and 7 below. The manual steps are recommended so you can review each setting.

---

## 3. Create the environment file

```bash
cp .env.example .env        # PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

`key:generate` writes `APP_KEY` into `.env`. The application will not start correctly without it.

Useful defaults in `.env`:

```dotenv
APP_NAME="OptiBuild"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=optibuild
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Keep `SESSION_DRIVER`, `CACHE_STORE` and `QUEUE_CONNECTION` as `database` unless you switch to another driver — the required tables are created by the default migrations.

---

## 4. Create the database

Using the MySQL command line:

```sql
CREATE DATABASE optibuild
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

Using phpMyAdmin (XAMPP): open <http://localhost/phpmyadmin> → **New** → database name `optibuild` → collation `utf8mb4_unicode_ci`.

If you use a different database name, update `DB_DATABASE` in `.env` to match.

---

## 5. Configure the database connection

Adjust these values in `.env` to match your MySQL server:

```dotenv
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=optibuild
DB_USERNAME=root
DB_PASSWORD=
```

Then clear the cached configuration:

```bash
php artisan config:clear
```

> **XAMPP tip:** start MySQL from the XAMPP Control Panel before running migrations. If you start it manually, use the XAMPP `mysqld` binary together with its `my.ini` file.

---

## 6. Migrate and seed

```bash
php artisan migrate --seed
```

This creates all tables and runs the seeders in this order:

| Seeder                     | What it creates                                                        |
| -------------------------- | ---------------------------------------------------------------------- |
| `RiskSettingSeeder`        | Version 1 of the risk model settings (R², overall weights, thresholds) |
| `UserSeeder`               | The default administrator account (`admin@optibuild.com`)              |
| `RiskRecommendationSeeder` | Default mitigation actions per category and severity                   |
| `RiskCapSeeder`            | Default input caps used for normalization                              |
| `RiskLevelSeeder`          | The five default risk levels (Very Low → Very High)                    |

Notes:

- Seeding is intended for **fresh installs**. Re-running `RiskSettingSeeder` resets the settings row; `UserSeeder` resets the default administrator's password. Do not run `--seed` against a system that already has production data.
- To start over completely: `php artisan migrate:fresh --seed` — **this deletes all data**.
- `RiskLevelSeeder` does nothing if levels already exist.

If you only need the schema on an existing database:

```bash
php artisan migrate
```

---

## 7. Link storage

User avatars and other uploaded files are stored on the `public` disk and served through a symbolic link:

```bash
php artisan storage:link
```

On Windows the command may require an elevated terminal if symlink creation is restricted.

---

## 8. Build the front-end assets

Install the Node dependencies and build the Tailwind/Vite assets:

```bash
npm install
npm run build
```

The build writes hashed files into `public/build/`. Blade views and page scripts in `public/js/` are **not** part of the bundle — they are served directly.

### Development mode (hot reload)

To work on styles or views with instant updates:

```bash
npm run dev
```

Keep this running next to `php artisan serve`. While the dev server is running, `public/hot` exists and tells Blade to load assets from Vite.

> **Important:** `public/hot` is machine-specific. If you copy the project to another machine, stop using it from a phone/LAN address, or simply want the built assets, **delete `public/hot`** and run `npm run build`. A stale `hot` file makes the whole site render unstyled because the browser cannot reach the dev server.

---

## 9. Configure mail

Mail is required for:

- the 6-digit **registration OTP** (expires after 3 minutes),
- **password reset** links,
- the temporary password sent when an administrator creates a user.

Gmail SMTP example:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_ENCRYPTION=tls
MAIL_USERNAME=your.address@gmail.com
MAIL_PASSWORD=your-16-character-app-password
MAIL_FROM_ADDRESS=your.address@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

Gmail requires **two-factor authentication** and an **app password** — a normal account password will not work.

For local development without a mail server, write emails to the log instead:

```dotenv
MAIL_MAILER=log
```

Verification codes and reset links then appear in `storage/logs/laravel.log`.

After changing mail settings:

```bash
php artisan config:clear
```

---

## 10. Configure AI feedback (optional)

The assessment result page has an optional AI section powered by Google Gemini. It supplements the rule-based recommendations and **never changes scores**.

```dotenv
RISK_AI_ENABLED=true
RISK_AI_PROVIDER=gemini
GEMINI_API_KEY=your-api-key
GEMINI_MODEL=gemini-3.1-flash-lite
```

- Leave `GEMINI_API_KEY` blank or set `RISK_AI_ENABLED=false` to skip AI generation. Assessments still work; the result page states that AI feedback is unavailable.
- If the provider times out or returns an error, the assessment keeps its rule-based recommendations and the AI status is recorded as failed.
- The AI request contains only de-identified project data (no names of people, firms, or the exact location).

---

## 11. Run the application

```bash
php artisan serve
```

Open <http://127.0.0.1:8000>.

To serve on your local network (for testing on a phone), bind to all interfaces:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Then open `http://<your-pc-ip>:8000` on the device. Two caveats:

- The database, storage links and built assets must all be available to that host.
- **Geolocation (weather page) requires HTTPS** except on `localhost`. Many mobile browsers will refuse location access over a plain LAN IP.

With XAMPP/Apache, point a virtual host's document root at the project's `public/` directory — never at the project root.

---

## 12. Verify the installation

Work through this checklist:

| Check                                         | Expected result                                                                                                                   |
| --------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------- |
| Open `/login`                                 | Login page loads fully styled (no unstyled HTML)                                                                                  |
| Sign in as `admin@optibuild.com` / `password` | Redirected to the dashboard with a welcome message                                                                                |
| Sign in as `user@optibuild.com` / `password`  | Regular user can access dashboard and create projects                                                                             |
| Sidebar                                       | Dashboard, Projects, Analytics, Contractors, Weather, Configurations, User Management                                             |
| Create a project                              | Project appears under **Projects → Active**                                                                                       |
| Run a risk assessment                         | Loader appears, then the result page shows overall/disruption/cost scores, levels, recommendations and AI status                  |
| Analytics                                     | Stat cards and 11 charts render after the skeletons                                                                               |
| Weather                                       | Browser asks for location permission; current, hourly and 7-day data load                                                         |
| Register a third account                      | OTP email arrives (or is written to the log with `MAIL_MAILER=log`); after verification the account can sign in as a regular user |
| `php artisan about`                           | No configuration or database errors                                                                                               |

---

## Default accounts

The seeder creates two accounts for testing:

| Account       | Email                 | Password   | Role  | Purpose                                   |
| ------------- | --------------------- | ---------- | ----- | ----------------------------------------- |
| Administrator | `admin@optibuild.com` | `password` | admin | Full system access and user management    |
| User Account  | `user@optibuild.com`  | `password` | user  | Regular user for testing user permissions |

**Both accounts:**

- Have `is_verified` set to `true` (no OTP verification needed)
- Have complete profiles (`is_profile_complete = true`)
- Use functional role: **Project Manager**
- Use category: **Government**

Public registration creates regular **user** accounts only. Additional administrators are created from **Settings → User Management** (the new account receives a random password by email).

**Change the default passwords immediately in any shared or deployed environment.**

---

## Daily development commands

| Task                               | Command                            |
| ---------------------------------- | ---------------------------------- |
| Start the PHP server               | `php artisan serve`                |
| Start Vite with hot reload         | `npm run dev`                      |
| Run both (plus the queue listener) | `composer run dev`                 |
| Rebuild production assets          | `npm run build`                    |
| Apply new migrations               | `php artisan migrate`              |
| Reset the database and reseed      | `php artisan migrate:fresh --seed` |
| Clear cached config/routes/views   | `php artisan optimize:clear`       |
| Run the test suite                 | `php artisan test`                 |
| Interactive shell                  | `php artisan tinker`               |

When Tailwind classes are added to Blade files, they are only compiled by a new `npm run build` (or by the running `npm run dev` process).

---

## Troubleshooting

### `SQLSTATE[HY000] [2002] Connection refused`

MySQL is not running, or the host/port in `.env` is wrong. Start MySQL (XAMPP Control Panel or the `mysqld` service) and confirm `DB_HOST` / `DB_PORT`.

### `SQLSTATE[HY000] [1049] Unknown database 'optibuild'`

Create the database first (step 4), or change `DB_DATABASE` to an existing one.

### `npm` commands fail with "running scripts is disabled on this system"

PowerShell's execution policy blocks npm's `.ps1` shim. Either run:

```powershell
cmd /c "npm run build"
```

or allow local scripts:

```powershell
Set-ExecutionPolicy -Scope CurrentUser RemoteSigned
```

### The site renders unstyled, or charts and icons are missing

1. Check whether `public/hot` exists.
2. If the Vite dev server is not running, delete `public/hot` and run `npm run build`.
3. If you are testing from another device, the dev server address in `public/hot` (`http://[::1]:5173`) is unreachable from that device — use the built assets instead.

### No OTP or password-reset email arrives

- Verify the `MAIL_*` values and that `MAIL_PASSWORD` is a Gmail **app password**.
- Check spam/junk.
- Look in `storage/logs/laravel.log` for mail errors.
- For local work, switch to `MAIL_MAILER=log` and read the code from the log.

### Registration says "Registration could not be completed"

The registration flow sends the OTP email during the request. Fix the mail configuration first; the full exception is in `storage/logs/laravel.log`.

### 419 Page Expired

The session or CSRF token is stale. Confirm `APP_KEY` is set, that the `sessions` table exists (`php artisan migrate`), and that cookies are enabled. Then run `php artisan optimize:clear` and reload.

### Weather will not load or the browser never asks for location

- The page needs `navigator.geolocation`, which browsers only expose on **HTTPS** or `localhost`.
- Allow location permission for the site, then press the refresh-location button.
- If Open-Meteo is unreachable, the app falls back to MET Norway automatically; both require outbound internet access.

### AI feedback says "not available" or "could not be generated"

- **Not available:** `GEMINI_API_KEY` is blank or `RISK_AI_ENABLED=false`.
- **Failed:** the request timed out (45 s limit) or the API rejected the key/model. Check the log and the Gemini model name.

### Charts are empty or show "Chart could not be loaded"

- Open the browser console and check for JavaScript errors.
- Confirm `public/vendor/apexcharts.min.js` and `public/js/analytics/main.js` exist.
- If serving over a LAN, make sure the assets are loaded from the same host (see the `public/hot` note above).

### 500 error after deploying

- `APP_KEY` missing or copied from another environment.
- `storage/` and `bootstrap/cache/` not writable by the web server.
- Run `php artisan optimize:clear`, then `php artisan about` to surface the real error.

---

## Production deployment

1. **Environment**

    ```dotenv
    APP_ENV=production
    APP_DEBUG=false
    APP_URL=https://your-domain.example
    ```

    Set real database and SMTP credentials. Never enable `APP_DEBUG` on a public server.

2. **Dependencies and build**

    ```bash
    composer install --no-dev --optimize-autoloader
    npm ci
    npm run build
    ```

3. **Database**

    ```bash
    php artisan migrate --force
    ```

    Seed only on a fresh database (`php artisan db:seed --force`), and change the default administrator password immediately afterwards.

4. **Storage and caches**

    ```bash
    php artisan storage:link
    php artisan optimize        # config + route + view cache
    ```

5. **Remove `public/hot`** if it was copied from a development machine.

6. **Serve from `public/`** — configure Apache/Nginx so the document root is the project's `public` directory. Required directories (`storage`, `bootstrap/cache`) must be writable by the web server user.

7. **HTTPS is required** for the weather page's geolocation on real devices.

8. **No background worker or cron job is required.** Emails are sent synchronously, and sessions, cache and queue tables are managed by the database driver. If you later move mail or AI work onto the queue (`QUEUE_CONNECTION=database`), run `php artisan queue:work`.

9. **Back up** the database before changing the risk model configuration — each save creates a new settings version, but there is no automatic rollback UI.
