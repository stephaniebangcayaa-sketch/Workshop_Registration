# Workshop Registration System

A PHP + MySQL web app for registering participants to workshops, with an admin panel.

## Features
- Participant sign-up / login, workshop registration with slot limits and waitlist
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
See `regist_db.sql`. Tables: users, venues, workshops, registrations, payments.

## Deploying on Railway
1. New Project > Deploy from GitHub repo (Railway builds the included `Dockerfile`).
2. In the same project: + New > Database > MySQL.
3. On the web service, add variables that reference the MySQL service: `MYSQLHOST`, `MYSQLPORT`, `MYSQLUSER`, `MYSQLPASSWORD`, `MYSQLDATABASE` (the app reads these automatically).
4. Import `railway_import.sql` into the Railway MySQL database (Railway's mysql shell, or a MySQL client using the database's connection details).
5. Service > Settings > Networking > Generate Domain, then open `/login.php`.

GitHub Pages cannot run PHP/MySQL; use a PHP host such as Railway.
