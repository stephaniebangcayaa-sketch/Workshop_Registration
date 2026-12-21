<?php
defined('APP') || exit;

function filters()
{
    $f = [];
    foreach (['q', 'workshop', 'from', 'to', 'status', 'category'] as $k) {
        $f[$k] = is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';
    }
    return $f;
}

// Registrations joined with participant, workshop, attendance and payment, using the shared filters.
function fetch_records($f)
{
    $where = [];
    $p = [];
    if ($f['workshop'] !== '') { $where[] = 'w.id = ?'; $p[] = $f['workshop']; }
    if ($f['from'] !== '') { $where[] = 'w.event_date >= ?'; $p[] = $f['from']; }
    if ($f['to'] !== '') { $where[] = 'w.event_date <= ?'; $p[] = $f['to']; }
    if ($f['status'] !== '') { $where[] = 'r.status = ?'; $p[] = $f['status']; }
    if ($f['q'] !== '') {
        $where[] = "CONCAT_WS(' ', u.first_name, u.middle_name, u.last_name, u.first_name, u.last_name, u.email, u.phone, w.title) LIKE ?";
        $p[] = '%' . $f['q'] . '%';
    }
    return rows("SELECT r.id AS reg_id, r.user_id, r.workshop_id, r.status, r.registered_at, r.cancel_reason, r.cancelled_at,
                        u.first_name, u.middle_name, u.last_name, u.email, u.phone,
                        w.title, w.event_date, w.status AS ws_status, a.status AS attendance,
                        p.payment_status, p.payment_method, p.reference_number
                 FROM registrations r
                 JOIN users u ON u.id = r.user_id
                 JOIN workshops w ON w.id = r.workshop_id
                 LEFT JOIN attendance a ON a.registration_id = r.id
                 LEFT JOIN payments p ON p.registration_id = r.id"
                . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
                . " ORDER BY w.event_date DESC, w.id, u.last_name, u.first_name", $p);
}

function is_active_record($r)
{
    return in_array($r['status'], ACTIVE_STATUSES, true) && $r['ws_status'] !== 'Cancelled';
}

// Individual cancellations are kept apart from registrations held by a cancelled workshop.
function tally($records)
{
    $t = ['total' => 0, 'active' => 0, 'Confirmed' => 0, 'Rescheduled' => 0, 'Cancelled' => 0, 'Waitlisted' => 0,
          'ws_cancelled' => 0, 'Attended' => 0, 'Absent' => 0, 'unmarked' => 0, 'people' => []];
    foreach ($records as $r) {
        $t['total']++;
        if ($r['status'] === 'Cancelled') { $t['Cancelled']++; continue; }
        if ($r['ws_status'] === 'Cancelled') { $t['ws_cancelled']++; continue; }
        $t[$r['status']]++;
        if (!is_active_record($r)) { continue; }
        $t['active']++;
        $t['people'][$r['user_id']] = true;
        $t[$r['attendance'] ?: 'unmarked']++;
    }
    $marked = $t['Attended'] + $t['Absent'];
    $t['rate'] = $marked ? round($t['Attended'] * 100 / $marked, 1) . '%' : 'N/A';
    $t['people'] = count($t['people']);
    return $t;
}

function workshop_counts()
{
    $c = array_fill_keys(['Upcoming', 'Ongoing', 'Completed', 'Cancelled', 'Rescheduled'], 0);
    foreach (rows("SELECT status, COUNT(*) AS c FROM workshops GROUP BY status") as $r) {
        $c[$r['status']] = (int) $r['c'];
    }
    return $c;
}

function cards($items)
{
    echo '<div class="stats">';
    foreach ($items as $label => $value) {
        echo '<div class="stat-card"><span>' . e($label) . '</span><h2>' . e($value) . '</h2></div>';
    }
    echo '</div>';
}

function bar_chart($title, $data)
{
    $max = max(1, ...array_values($data ?: [0]));
    echo '<div class="box"><h3>' . e($title) . '</h3>';
    foreach ($data as $label => $value) {
        echo '<div class="bar-row"><span>' . e($label) . '</span><div class="bar"><i style="width:' . round($value * 100 / $max) . '%"></i></div><strong>' . (int) $value . '</strong></div>';
    }
    echo '</div>';
}

function option($value, $label, $selected)
{
    return '<option value="' . e($value) . '"' . ((string) $value === (string) $selected ? ' selected' : '') . '>' . e($label) . '</option>';
}

function filter_form($page, $f, $statuses = null, $dates = true)
{
    echo '<form class="filters" method="GET"><input type="hidden" name="page" value="' . e($page) . '">';
    echo '<input type="text" name="q" value="' . e($f['q']) . '" placeholder="Search name, email or workshop">';
    echo '<select name="workshop">' . option('', 'All workshops', $f['workshop']);
    foreach (rows("SELECT id, title, event_date FROM workshops ORDER BY title") as $w) {
        echo option($w['id'], "{$w['title']} ({$w['event_date']})", $f['workshop']);
    }
    echo '</select>';
    if ($statuses) {
        echo '<select name="status">' . option('', 'All statuses', $f['status']);
        foreach ($statuses as $s) { echo option($s, $s, $f['status']); }
        echo '</select>';
    }
    if ($dates) {
        echo '<input type="date" name="from" title="Workshop date from" value="' . e($f['from']) . '">';
        echo '<input type="date" name="to" title="Workshop date to" value="' . e($f['to']) . '">';
    }
    echo '<button class="btn-blue">Filter</button><a class="btn-grey" href="admin.php?page=' . e($page) . '">Reset</a></form>';
}

// Attendance buttons for one record (used on the attendance page).
function attendance_buttons($r)
{
    if (!is_active_record($r)) {
        return '<small class="muted">Not counted (' . ($r['status'] === 'Cancelled' ? 'registration cancelled' : ($r['ws_status'] === 'Cancelled' ? 'workshop cancelled' : 'waitlisted')) . ')</small>';
    }
    if ($r['event_date'] > date('Y-m-d')) {
        return '<small class="muted">Opens on ' . e($r['event_date']) . '</small>';
    }
    $h = '<form method="POST">' . csrf_field() . '<input type="hidden" name="reg_id" value="' . (int) $r['reg_id'] . '">';
    foreach (['Attended' => 'btn-blue', 'Absent' => 'btn-red'] as $s => $class) {
        $h .= '<button name="mark_attendance" value="' . $s . '" class="' . $class . ' btn-sm"' . ($r['attendance'] === $s ? ' disabled style="opacity:.45"' : '') . ">$s</button>";
    }
    return $h . '</form>';
}

function history_table($where, $params)
{
    $list = rows("SELECT h.*, w.title, CONCAT(a.first_name, ' ', a.last_name) AS actor, CONCAT(u.first_name, ' ', u.last_name) AS participant
                  FROM status_history h
                  JOIN workshops w ON w.id = h.workshop_id
                  LEFT JOIN users a ON a.id = h.changed_by
                  LEFT JOIN registrations r ON r.id = h.registration_id
                  LEFT JOIN users u ON u.id = r.user_id
                  $where ORDER BY h.id DESC LIMIT 200", $params);
    echo '<div class="scroll scroll-x"><table><tr><th>When</th><th>Type</th><th>Workshop</th><th>Participant</th><th>Change</th><th>Reason</th><th>By</th></tr>';
    if (!$list) { echo '<tr><td colspan="7" class="center">No changes recorded yet.</td></tr>'; }
    foreach ($list as $h) {
        echo '<tr><td>' . e($h['changed_at']) . '</td><td>' . e(ucfirst($h['entity'])) . '</td><td>' . e($h['title']) . '</td><td>' . e($h['participant'] ?: '—')
           . '</td><td>' . e(($h['old_status'] ?: 'New') . ' → ' . $h['new_status']) . '</td><td>' . e($h['reason']) . '</td><td>' . e($h['actor'] ?: 'System') . '</td></tr>';
    }
    echo '</table></div>';
}
