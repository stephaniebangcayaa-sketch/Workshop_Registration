<?php
session_start();
date_default_timezone_set('Asia/Manila');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Uses Railway's MYSQL* variables when deployed; falls back to local XAMPP settings.
function env_or($key, $default)
{
    $v = getenv($key);
    if ($v === false || $v === '') {
        $v = $_SERVER[$key] ?? $_ENV[$key] ?? '';
    }
    return $v !== '' ? $v : $default;
}

try {
    $conn = new mysqli(
        env_or('MYSQLHOST', 'localhost'),
        env_or('MYSQLUSER', 'root'),
        env_or('MYSQLPASSWORD', ''),
        env_or('MYSQLDATABASE', 'regist_db'),
        (int) env_or('MYSQLPORT', 3306)
    );
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Database connection failed.");
}

// First run on an empty database (e.g. a fresh Railway MySQL): create the schema and seed data.
try {
    $has_users = $conn->query("SHOW TABLES LIKE 'users'")->num_rows > 0;
    if (!$has_users && is_readable(__DIR__ . '/railway_import.sql')) {
        $conn->multi_query(file_get_contents(__DIR__ . '/railway_import.sql'));
        do {
            if ($res = $conn->store_result()) {
                $res->free();
            }
        } while ($conn->more_results() && $conn->next_result());
    }
} catch (mysqli_sql_exception $e) {
    die("Database setup failed: " . e($e->getMessage()));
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

// A certificate is only released when the registration is active, paid,
// the workshop date has arrived, and the admin verified the person attended.
function certificate_ready($status, $payment_status, $event_date, $attended)
{
    return $status === 'Registered'
        && $payment_status === 'Paid'
        && $event_date <= date('Y-m-d')
        && (int) $attended === 1;
}

function cancel_registration($id)
{
    $reg = row("SELECT workshop_id, status FROM registrations WHERE id = ?", [$id]);
    if (!$reg || $reg['status'] === 'Cancelled') {
        return;
    }

    q("UPDATE registrations SET status = 'Cancelled' WHERE id = ?", [$id]);

    if ($reg['status'] === 'Registered') {
        $next = row("SELECT id FROM registrations WHERE workshop_id = ? AND status = 'Waitlisted' ORDER BY id LIMIT 1", [$reg['workshop_id']]);
        if ($next) {
            q("UPDATE registrations SET status = 'Registered' WHERE id = ?", [$next['id']]);
        }
    }
}

// After a workshop's max slots is raised, move waitlisted people (oldest first) into the open slots.
function fill_open_slots($workshop_id)
{
    $ws = row("SELECT max_slots FROM workshops WHERE id = ?", [$workshop_id]);
    if (!$ws) {
        return;
    }
    $taken = (int) row("SELECT COUNT(*) AS total FROM registrations WHERE workshop_id = ? AND status = 'Registered'", [$workshop_id])['total'];
    $open  = (int) $ws['max_slots'] - $taken;
    if ($open <= 0) {
        return;
    }
    $waiting = rows("SELECT id FROM registrations WHERE workshop_id = ? AND status = 'Waitlisted' ORDER BY id LIMIT " . $open, [$workshop_id]);
    foreach ($waiting as $w) {
        q("UPDATE registrations SET status = 'Registered' WHERE id = ?", [$w['id']]);
    }
}
