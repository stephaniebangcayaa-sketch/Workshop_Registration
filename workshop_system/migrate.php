<?php
// One-time, idempotent schema upgrade (equivalent to upgrade.sql + upgrade_v2.sql).
// Open /migrate.php once in the browser, then delete this file. Safe to re-run: it only adds what is missing.
header('Content-Type: text/plain; charset=utf-8');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$cfg = file_exists(__DIR__ . '/config.php') ? require __DIR__ . '/config.php' : [];
$e = function ($names, $d) { foreach ($names as $n) { if (getenv($n) !== false && getenv($n) !== '') return getenv($n); } return $d; };
$db = new mysqli(
    $cfg['host'] ?? $e(['DB_HOST', 'MYSQLHOST'], 'localhost'),
    $cfg['user'] ?? $e(['DB_USER', 'MYSQLUSER'], 'root'),
    $cfg['pass'] ?? $e(['DB_PASS', 'MYSQLPASSWORD'], ''),
    $cfg['name'] ?? $e(['DB_NAME', 'MYSQLDATABASE'], 'regist_db'),
    (int) ($cfg['port'] ?? $e(['DB_PORT', 'MYSQLPORT'], 3306))
);
$db->set_charset('utf8mb4');
$schema = $db->query('SELECT DATABASE()')->fetch_row()[0];

function one($sql) { global $db; return $db->query($sql)->fetch_row()[0]; }
function has_table($t) { global $schema; return one("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA='$schema' AND TABLE_NAME='$t'") > 0; }
function has_col($t, $c) { global $schema; return one("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='$schema' AND TABLE_NAME='$t' AND COLUMN_NAME='$c'") > 0; }
function has_idx($t, $i) { global $schema; return one("SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA='$schema' AND TABLE_NAME='$t' AND INDEX_NAME='$i'") > 0; }
function has_con($t, $c) { global $schema; return one("SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA='$schema' AND TABLE_NAME='$t' AND CONSTRAINT_NAME='$c'") > 0; }
function run($label, $sql) {
    global $db;
    try { $db->query($sql); echo "ok    $label\n"; }
    catch (mysqli_sql_exception $x) { echo "FAIL  $label: " . $x->getMessage() . "\n"; }
}
function add_col($t, $c, $def) { if (!has_col($t, $c)) run("$t.$c", "ALTER TABLE $t ADD COLUMN $c $def"); else echo "skip  $t.$c\n"; }
function add_con($t, $n, $def) { if (!has_con($t, $n)) run("constraint $n", "ALTER TABLE $t ADD CONSTRAINT $n $def"); else echo "skip  constraint $n\n"; }
function create($t, $sql) { if (!has_table($t)) run("table $t", $sql); else echo "skip  table $t\n"; }

foreach (['users', 'venues', 'workshops', 'registrations', 'payments'] as $t) {
    if (!has_table($t)) { die("Base table '$t' is missing in database '$schema'. Import railway_import.sql into an empty database instead.\n"); }
}
echo "Database: $schema\n\n";

// ---- upgrade.sql ----
add_col('workshops', 'start_time', "TIME NOT NULL DEFAULT '08:00:00' AFTER event_date");
add_col('workshops', 'end_time', "TIME NOT NULL DEFAULT '17:00:00' AFTER start_time");
add_col('workshops', 'status', "VARCHAR(20) NOT NULL DEFAULT 'Upcoming'");
add_col('workshops', 'cancel_reason', 'VARCHAR(500) NULL');
add_col('workshops', 'cancelled_at', 'DATETIME NULL');
add_col('workshops', 'cancelled_by', 'INT NULL');
add_con('workshops', 'fk_ws_cancelled_by', 'FOREIGN KEY (cancelled_by) REFERENCES users(id)');
add_con('workshops', 'chk_ws_status', "CHECK (status IN ('Upcoming','Ongoing','Completed','Cancelled','Rescheduled'))");

run('registrations.status default', "ALTER TABLE registrations MODIFY status VARCHAR(20) NOT NULL DEFAULT 'Confirmed'");
add_col('registrations', 'cancel_reason', 'VARCHAR(500) NULL');
add_col('registrations', 'cancelled_at', 'DATETIME NULL');
run("Registered -> Confirmed", "UPDATE registrations SET status='Confirmed' WHERE status='Registered'");
add_col('registrations', 'active_key', 'TINYINT AS (IF(status <> \'Cancelled\', 1, NULL)) VIRTUAL');
if (!has_idx('registrations', 'uq_active_registration')) run('uq_active_registration', 'ALTER TABLE registrations ADD UNIQUE KEY uq_active_registration (user_id, workshop_id, active_key)'); else echo "skip  uq_active_registration\n";
add_con('registrations', 'chk_reg_status', "CHECK (status IN ('Confirmed','Rescheduled','Cancelled','Waitlisted'))");

$newAttendance = !has_table('attendance');
create('attendance', "CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY, registration_id INT NOT NULL UNIQUE, status VARCHAR(10) NOT NULL,
    marked_by INT NULL, marked_at DATETIME NOT NULL,
    FOREIGN KEY (registration_id) REFERENCES registrations(id), FOREIGN KEY (marked_by) REFERENCES users(id),
    CONSTRAINT chk_att_status CHECK (status IN ('Attended','Absent')))");
if ($newAttendance) run('copy old attendance', "INSERT INTO attendance (registration_id, status, marked_at) SELECT id, 'Attended', NOW() FROM registrations WHERE attended = 1");

create('status_history', "CREATE TABLE status_history (
    id INT AUTO_INCREMENT PRIMARY KEY, entity VARCHAR(20) NOT NULL, workshop_id INT NOT NULL, registration_id INT NULL,
    old_status VARCHAR(20) NULL, new_status VARCHAR(20) NOT NULL, reason VARCHAR(500) NULL, changed_by INT NULL, changed_at DATETIME NOT NULL,
    FOREIGN KEY (workshop_id) REFERENCES workshops(id), FOREIGN KEY (registration_id) REFERENCES registrations(id), FOREIGN KEY (changed_by) REFERENCES users(id))");
create('workshop_schedule_history', "CREATE TABLE workshop_schedule_history (
    id INT AUTO_INCREMENT PRIMARY KEY, workshop_id INT NOT NULL,
    old_date DATE NOT NULL, old_start TIME NOT NULL, old_end TIME NOT NULL, old_venue_id INT NOT NULL,
    new_date DATE NOT NULL, new_start TIME NOT NULL, new_end TIME NOT NULL, new_venue_id INT NOT NULL,
    reason VARCHAR(500) NULL, changed_by INT NOT NULL, changed_at DATETIME NOT NULL,
    FOREIGN KEY (workshop_id) REFERENCES workshops(id), FOREIGN KEY (old_venue_id) REFERENCES venues(id),
    FOREIGN KEY (new_venue_id) REFERENCES venues(id), FOREIGN KEY (changed_by) REFERENCES users(id))");
create('notifications', "CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY, event_key VARCHAR(80) NOT NULL, user_id INT NOT NULL, workshop_id INT NOT NULL,
    registration_id INT NULL, type VARCHAR(30) NOT NULL, title VARCHAR(200) NOT NULL, message TEXT NOT NULL,
    created_at DATETIME NOT NULL, read_at DATETIME NULL, UNIQUE KEY uq_event_user (event_key, user_id),
    FOREIGN KEY (user_id) REFERENCES users(id), FOREIGN KEY (workshop_id) REFERENCES workshops(id),
    FOREIGN KEY (registration_id) REFERENCES registrations(id))");
create('notification_logs', "CREATE TABLE notification_logs (
    id INT AUTO_INCREMENT PRIMARY KEY, notification_id INT NOT NULL UNIQUE, recipient VARCHAR(100) NOT NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'Pending', attempts INT NOT NULL DEFAULT 0, error VARCHAR(500) NULL,
    created_at DATETIME NOT NULL, last_attempt_at DATETIME NULL, sent_at DATETIME NULL,
    FOREIGN KEY (notification_id) REFERENCES notifications(id))");

// ---- upgrade_v2.sql ----
create('workshop_categories', "CREATE TABLE workshop_categories (
    id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL UNIQUE, area VARCHAR(40) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP)");
run('categories from workshops', 'INSERT IGNORE INTO workshop_categories (name) SELECT DISTINCT category FROM workshops');
add_col('workshops', 'category_id', 'INT NULL AFTER category');
add_col('workshops', 'attendance_finalized_at', 'DATETIME NULL');
add_col('workshops', 'attendance_finalized_by', 'INT NULL');
add_con('workshops', 'fk_ws_category', 'FOREIGN KEY (category_id) REFERENCES workshop_categories(id)');
add_con('workshops', 'fk_ws_finalized_by', 'FOREIGN KEY (attendance_finalized_by) REFERENCES users(id)');
run('link workshops to categories', 'UPDATE workshops w JOIN workshop_categories c ON c.name = w.category SET w.category_id = c.id');

add_col('users', 'source', "VARCHAR(10) NOT NULL DEFAULT 'signup'");
add_col('users', 'import_key', 'VARCHAR(40) NULL');
if (!has_idx('users', 'uq_user_import_key')) run('uq_user_import_key', 'ALTER TABLE users ADD UNIQUE KEY uq_user_import_key (import_key)'); else echo "skip  uq_user_import_key\n";

create('qr_codes', "CREATE TABLE qr_codes (
    id INT AUTO_INCREMENT PRIMARY KEY, registration_id INT NOT NULL UNIQUE, token VARCHAR(40) NOT NULL UNIQUE,
    created_at DATETIME NOT NULL, FOREIGN KEY (registration_id) REFERENCES registrations(id) ON DELETE CASCADE)");
run('QR codes for registrations without one', "INSERT INTO qr_codes (registration_id, token, created_at)
    SELECT r.id, CONCAT('WS-', UPPER(SUBSTRING(SHA2(CONCAT(UUID(), RAND(), r.id), 256), 1, 20))), NOW()
    FROM registrations r LEFT JOIN qr_codes q ON q.registration_id = r.id WHERE q.id IS NULL");

add_col('attendance', 'method', "VARCHAR(10) NOT NULL DEFAULT 'Manual'");
add_col('attendance', 'attended_at', 'DATETIME NULL');
add_con('attendance', 'chk_att_method', "CHECK (method IN ('QR','CSV','Manual','Auto'))");
run('attended_at backfill', "UPDATE attendance SET attended_at = marked_at WHERE status='Attended' AND attended_at IS NULL");

echo "\nDone. If nothing says FAIL, reload the site and delete migrate.php.\n";
