# Workshop Registration System

A PHP + MySQL web app for registering participants to workshops, with an admin panel.

## Features
- Participant sign-up / login, workshop registration with per-workshop slot limits (default **20 per workshop**) and waitlist
- 20 workshop categories / 20 workshops; the limit is per workshop, never per category or global (20 workshops = 400 places; add workshops and capacity grows)
- **Registrations** page: per-workshop registration lists, register / view / edit / remove participants, unique participant ID (P-00012) and a unique QR code for every registration, printable QR cards, CSV import of participants
- **Scan Attendance** page: QR scanner (camera or USB scanner), duplicate scans rejected, manual check-in by participant ID
- **Attendance finalization**: once a workshop is Completed, finalizing marks everyone without attendance as Absent (nobody is Absent before that). It happens automatically 24 hours after the workshop ends (`ATTENDANCE_AUTO_FINALIZE_HOURS` in `db.php`) or by the "Finalize attendance" button; "Reopen attendance" undoes it
- **Reports**: Total Registered / Attended / Absent / Attendance Rate, per-workshop summary, attendance table, filters (workshop, category, date, status) and **Import Attendance CSV**
- **Dashboard**: statistics, workshop overview, categories, upcoming workshops, recent registrations, attendance summary, capacity overview
- Statuses: Confirmed, Rescheduled, Cancelled (plus Waitlisted); participants can still cancel their own registration
- Reschedule with history, in-system and email notifications to participants
- Payments (GCash, bank transfer, cash) that stay **Pending until the admin verifies** them
- Printable certificate of completion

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
Tables: users, venues, workshop_categories, workshops, registrations, qr_codes, payments, attendance, status_history, workshop_schedule_history, notifications, notification_logs.

### New installation (recommended)
Import `regist_db.sql` (or `railway_import.sql` on Railway). It creates 1 admin, 3 venues, 20 categories, 20 workshops (capacity 20 each) and the 400 sample participants with their QR codes. Workshop 1 is scheduled for the import day (all day) so QR scanning can be tried straight away; workshops 2-20 follow on the next days. Edit dates under Admin > Workshops.

### Upgrading an existing database (keeps your data)
1. **Back up first** (phpMyAdmin > Export).
2. If it is older than the "Reports/attendance" version, import `upgrade.sql` once.
3. Import `upgrade_v2.sql` once (categories, QR codes, attendance method/time, finalization). Existing QR-less registrations get a QR code automatically.
4. Optional: Admin > Registrations > Import Participants CSV > "Import the bundled sample" loads the 20 workshops and 400 demo participants (missing categories/workshops are created). Importing again never duplicates.

Do **not** import `regist_db.sql` on a database you want to keep: it drops and rebuilds it.

### CSV files
- Participants: `sample_data/workshop-participant-sample.csv` (columns `workshop_number, workshop_category, workshop_title, participant_number, participant_name, attendance_status`).
- Attendance: `sample_data/attendance-import-template.csv` (`Participant ID, Participant Name, Workshop Title, Workshop Category, Attendance Status, Attendance Date, Attendance Time`). The date must be the workshop date.

### Demo participants
The 400 imported people are demo records (username `wsNN-pNN`, no usable password). Edit them, remove them (frees the slot), or register real people in the same workshops. `seed_sample_data.sql` is an older, separate demo set; do not load it together with the new data.

### QR codes
QR images are drawn in the browser with the bundled `assets/qrcode.js` (MIT) and read with `assets/jsqr.js` (Apache-2.0); no internet is needed. The browser camera works on HTTPS or `localhost` (Railway is HTTPS).

## Email notifications
Copy `config.example.php` to `config.php` and fill in the mail settings (or set environment variables with the same names in capitals, e.g. `MAIL_TRANSPORT`, `MAIL_FROM`, `BREVO_API_KEY`). Emails are sent when a notice is created (cancellation, reschedule, waitlist promotion). The admin Notifications page was removed, so there is no in-app test-email button any more.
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
