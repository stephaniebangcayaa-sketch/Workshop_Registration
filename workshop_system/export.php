<?php
include 'db.php';
require_role('admin');
define('APP', true);
include 'views/helpers.php';

$f = filters();
$type = ($_GET['type'] ?? '') === 'workshops' ? 'workshops' : 'records';
$records = fetch_records($f);

header('Content-Type: text/csv; charset=utf-8');
header("Content-Disposition: attachment; filename=\"$type-report-" . date('Ymd') . '.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // lets Excel read UTF-8
$put = function ($row) use ($out) {
    // Stop spreadsheet formula injection from user-entered text.
    fputcsv($out, array_map(fn($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : $v, $row), ',', '"', '\\');
};

if ($type === 'workshops') {
    $put(['Workshop ID', 'Title', 'Date', 'Workshop Status', 'Active Registrations', 'Cancelled Registrations', 'In Cancelled Workshop', 'Attended', 'Absent', 'Attendance %']);
    $by = [];
    foreach ($records as $r) {
        $by[$r['workshop_id']][] = $r;
    }
    foreach (rows("SELECT id, title, event_date, status FROM workshops ORDER BY event_date DESC") as $w) {
        $in_scope = ($f['workshop'] === '' || $f['workshop'] == $w['id'])
            && ($f['from'] === '' || $w['event_date'] >= $f['from']) && ($f['to'] === '' || $w['event_date'] <= $f['to'])
            && ($f['q'] === '' || isset($by[$w['id']]) || stripos($w['title'], $f['q']) !== false);
        if (!$in_scope) {
            continue;
        }
        $t = tally($by[$w['id']] ?? []);
        $put([$w['id'], $w['title'], $w['event_date'], $w['status'], $t['active'], $t['Cancelled'], $t['ws_cancelled'], $t['Attended'], $t['Absent'], $t['rate']]);
    }
} else {
    $put(['Participant ID', 'Full Name', 'Email', 'Contact Number', 'Workshop ID', 'Workshop', 'Workshop Date', 'Workshop Status', 'Registration Date', 'Registration Status', 'Attendance']);
    foreach ($records as $r) {
        $put([sprintf('P-%05d', $r['user_id']), full_name($r['first_name'], $r['middle_name'], $r['last_name']), $r['email'], $r['phone'],
              $r['workshop_id'], $r['title'], $r['event_date'], $r['ws_status'], $r['registered_at'], $r['status'],
              is_active_record($r) ? ($r['attendance'] ?: 'Not marked') : '']);
    }
}
