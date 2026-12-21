<?php
session_start();
define('ACTIVE_STATUSES', ['Confirmed', 'Rescheduled']); // these occupy a slot
define('ACTIVE_SQL', "('Confirmed','Rescheduled')");
date_default_timezone_set('Asia/Manila');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Database settings: config.php (not committed) > environment variables > local XAMPP defaults.
    // Railway's MYSQLHOST / MYSQLPORT / MYSQLUSER / MYSQLPASSWORD / MYSQLDATABASE are read automatically.
    $cfg  = file_exists(__DIR__ . '/config.php') ? require __DIR__ . '/config.php' : [];
    $env  = function (array $names, $default) {
        foreach ($names as $n) {
            if (getenv($n) !== false && getenv($n) !== '') {
                return getenv($n);
            }
        }
        return $default;
    };
    $conn = new mysqli(
        $cfg['host'] ?? $env(['DB_HOST', 'MYSQLHOST'], 'localhost'),
        $cfg['user'] ?? $env(['DB_USER', 'MYSQLUSER'], 'root'),
        $cfg['pass'] ?? $env(['DB_PASS', 'MYSQLPASSWORD'], ''),
        $cfg['name'] ?? $env(['DB_NAME', 'MYSQLDATABASE'], 'regist_db'),
        (int) ($cfg['port'] ?? $env(['DB_PORT', 'MYSQLPORT'], 3306))
    );
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Database connection failed.");
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function q($sql, $params = [])
{
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($params) {
        $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    }
    $stmt->execute();
    return $stmt;
}

function rows($sql, $params = [])
{
    return q($sql, $params)->get_result()->fetch_all(MYSQLI_ASSOC);
}

function row($sql, $params = [])
{
    return rows($sql, $params)[0] ?? null;
}

function redirect($url, $msg = "", $type = "success")
{
    if ($msg !== "") {
        $_SESSION['flash'] = [$type, $msg];
    }
    header("Location: $url");
    exit;
}

function flash()
{
    if (empty($_SESSION['flash'])) {
        return "";
    }
    [$type, $msg] = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return '<div class="msg-' . e($type) . '">' . e($msg) . '</div>';
}

function require_role($role)
{
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== $role) {
        redirect("login.php");
    }
}

function badge($status)
{
    $map = ['Confirmed' => 'paid', 'Attended' => 'paid', 'Completed' => 'paid', 'Sent' => 'paid', 'Paid' => 'paid',
            'Cancelled' => 'unpaid', 'Absent' => 'unpaid', 'Failed' => 'unpaid', 'Unpaid' => 'unpaid',
            'Rescheduled' => 'pending', 'Pending' => 'pending', 'Waitlisted' => 'pending', 'Sending' => 'pending',
            'Upcoming' => 'info', 'Ongoing' => 'info'];
    return '<span class="badge badge-' . ($map[$status] ?? 'none') . '">' . e($status) . '</span>';
}

function schedule_text($date, $start, $end)
{
    return date('M d, Y', strtotime($date)) . ', ' . date('g:i A', strtotime($start)) . ' - ' . date('g:i A', strtotime($end));
}

function csrf_field()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function csrf_check()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        die("Invalid request.");
    }
}

// A name part (first / middle / last) may contain letters (incl. ñ, é...), spaces,
// hyphens, apostrophes and periods, and must start with a letter. Max 50 chars.
function valid_name_part($value)
{
    return $value !== '' && mb_strlen($value) <= 50
        && preg_match('/^\p{L}[\p{L}\s.\'\-]*$/u', $value) === 1;
}

// "Juan", "Santos", "Dela Cruz" -> "Juan Santos Dela Cruz"; skips an empty middle name.
function full_name($first, $middle, $last)
{
    return trim(preg_replace('/\s+/', ' ', $first . ' ' . $middle . ' ' . $last));
}

// Validates the three name parts. Returns an error message, or null if all good.
// $middle is optional (may be empty).
function check_name_parts($first, $middle, $last)
{
    if (!valid_name_part($first)) {
        return "Enter a valid first name (letters only, max 50 characters).";
    }
    if ($middle !== '' && !valid_name_part($middle)) {
        return "Enter a valid middle name (letters only, max 50 characters) or leave it blank.";
    }
    if (!valid_name_part($last)) {
        return "Enter a valid last name (letters only, max 50 characters).";
    }
    return null;
}

// Creates a participant account (shared by the sign-up page and the admin panel).
function create_participant($username, $password, $first, $middle, $last, $email, $phone)
{
    q("INSERT INTO users (username, password, role, first_name, middle_name, last_name, email, phone)
       VALUES (?, ?, 'participant', ?, ?, ?, ?, ?)",
      [$username, password_hash($password, PASSWORD_DEFAULT), $first, $middle === '' ? null : $middle, $last, $email, $phone]);
}

// Email must be well-formed AND its domain must really exist
// (well-known providers like Gmail/Yahoo pass directly; any other domain,
// e.g. an institutional one, must have a DNS mail record).
function valid_email($email)
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $domain = strtolower(substr(strrchr($email, '@'), 1));
    $known  = ['gmail.com', 'yahoo.com', 'yahoo.com.ph', 'outlook.com', 'hotmail.com', 'live.com', 'icloud.com'];
    if (in_array($domain, $known, true)) {
        return true;
    }
    return function_exists('checkdnsrr')
        && (checkdnsrr($domain . '.', 'MX') || checkdnsrr($domain . '.', 'A'));
}

// Philippine mobile numbers only: 09XXXXXXXXX or +639XXXXXXXXX.
// Returns the number in 09XXXXXXXXX form, or null if invalid.
function normalize_ph_phone($phone)
{
    $p = preg_replace('/[\s\-()]/', '', $phone);
    if (preg_match('/^\+639\d{9}$/', $p)) {
        return '0' . substr($p, 3);
    }
    if (preg_match('/^09\d{9}$/', $p)) {
        return $p;
    }
    return null;
}

// A certificate is only released when the registration is active, paid, the workshop
// was not cancelled, its date has arrived, and the admin marked the person Attended.
function certificate_ready($status, $payment_status, $event_date, $attendance, $ws_status)
{
    return in_array($status, ACTIVE_STATUSES, true)
        && $ws_status !== 'Cancelled'
        && $payment_status === 'Paid'
        && $event_date <= date('Y-m-d')
        && $attendance === 'Attended';
}

require __DIR__ . '/mailer.php';
require __DIR__ . '/services.php';

// An existing database from before the upgrade (workshops has no `status` column) is upgraded
// once, automatically, using upgrade.sql. A lock stops two requests from running it together.
function auto_upgrade_schema()
{
    global $conn;
    $has = function ($table, $col = null) use ($conn) {
        $sql = "SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ?"
             . ($col ? " AND column_name = ?" : "");
        $st = $conn->prepare($sql);
        $col ? $st->bind_param('ss', $table, $col) : $st->bind_param('s', $table);
        $st->execute();
        $st->bind_result($n);
        $st->fetch();
        $st->close();
        return $n > 0;
    };
    if (!$has('workshops') || $has('workshops', 'status')) {
        return;
    }
    $conn->query("SELECT GET_LOCK('workshop_schema_upgrade', 60)")->free();
    try {
        if ($has('workshops', 'status')) { // another request finished it while we waited
            return;
        }
        $conn->multi_query(file_get_contents(__DIR__ . '/upgrade.sql'));
        do {
            if ($r = $conn->store_result()) {
                $r->free();
            }
        } while ($conn->more_results() && $conn->next_result());
        error_log("Workshop database upgraded with upgrade.sql");
    } finally {
        $conn->query("SELECT RELEASE_LOCK('workshop_schema_upgrade')")->free();
    }
}

try {
    auto_upgrade_schema();
    sync_workshop_statuses();
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    die("The database has not been upgraded yet. Run upgrade.sql (see README.md).");
}
