# Workshop Registration System

A PHP + MySQL web app for registering participants to workshops, with an admin panel.

## Features
- Participant sign-up / login, workshop registration with slot limits and waitlist
- Statuses: Confirmed, Rescheduled, Cancelled (plus Waitlisted); nothing can be permanently deleted
- Separate "Cancel Registration" (one person) and "Cancel Entire Workshop" actions
- Reschedule with history, in-system and email notifications, delivery tracking
- Reports module: per-workshop attendance summary (registered, attended, absent, attendance %), participant attendance marking with audit history, print/PDF and CSV (Excel) export
- Payments (GCash, bank transfer, cash) that stay **Pending until the admin verifies** them
- Admin panel: participants-per-workshop list (printable), add/edit participants and workshops, venues, attendance verification
- Printable certificate of completion (released after the workshop once payment is verified and attendance is confirmed)

## Requirements
PHP 7.4+ with mysqli, and MySQL/MariaDB.

## Run locally (XAMPP)
1. Copy this folder into `htdocs` and start Apache and MySQL.
2. In phpMyAdmin, import `regist_db.sql` (creates the `regist_db` database).
3. Open `http://localhost/<folder-name>/login.php`.

Default local DB settings are `root` with no password. To use different settings, copy `config.example.php` to `config.php` and edit it.

## Admin account
The database script creates one admin account (username `admin`) and no participants. Change the admin password after deploying.

## Database
Tables: users, venues, workshops, registrations, payments, attendance, status_history, workshop_schedule_history, notifications, notification_logs.

### Upgrading an existing database (keeps your data)
1. **Back up first** (phpMyAdmin > Export).
2. Import `upgrade.sql` once.

Do **not** import `regist_db.sql` on a database you want to keep: it drops and rebuilds it.
If the upgrade stops on `uq_active_registration`, one person has two active registrations for the same workshop; set the extra one to `Cancelled` with SQL and run the remaining statements.

### Sample data
Import `seed_sample_data.sql` once, after the upgrade or a fresh install: 20 IT workshops, 100 participants (`sample001` to `sample100`, password `Sample123!`), 400 registrations. Use it for demos only, not on a public production site.

## Email notifications
Copy `config.example.php` to `config.php` and fill in the mail settings (or set environment variables with the same names in capitals, e.g. `MAIL_TRANSPORT`, `MAIL_FROM`, `BREVO_API_KEY`). Then use Admin > Notifications > Send Test Email.
- **XAMPP / own server:** `mail_transport = smtp`. For Gmail, turn on 2-Step Verification and create an App Password.
- **Railway Free/Trial/Hobby:** SMTP is blocked there; use `mail_transport = brevo` with a Brevo API key and a verified sender address.

Sample accounts use `@example.com`, so their emails are recorded as Failed by design. To demonstrate delivery, change a sample participant's email to one you own.

## Deploying on Railway
1. New Project > Deploy from GitHub repo (Railway builds the included `Dockerfile`).
2. In the same project: + New > Database > MySQL.
3. On the web service, add variables that reference the MySQL service: `MYSQLHOST`, `MYSQLPORT`, `MYSQLUSER`, `MYSQLPASSWORD`, `MYSQLDATABASE` (the app reads these automatically).
4. New database: import `railway_import.sql`. Existing database: import `upgrade.sql` instead. Import into the Railway MySQL database (Railway's mysql shell, or a MySQL client using the database's connection details).
5. Service > Settings > Networking > Generate Domain, then open `/login.php`.

GitHub Pages cannot run PHP/MySQL; use a PHP host such as Railway.

`health.php` is a temporary diagnostic page that reveals configuration details; remove it from the repository once deployment works.
