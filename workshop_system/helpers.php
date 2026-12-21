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
    // Attendance % = Attended / eligible registered (active registrations in workshops that are not cancelled).
    $t['rate'] = $t['active'] ? round($t['Attended'] * 100 / $t['active'], 1) . '%' : 'N/A';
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

// Small inline icons (24px grid, stroke style).
function icon($name, $size = 16)
{
    $paths = [
        'layout'    => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
        'book'      => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
        'users'     => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'clipboard' => '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/>',
        'bar-chart' => '<path d="M18 20V10M12 20V4M6 20v-6"/>',
        'bell'      => '<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
        'clock'     => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'calendar'  => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'check'     => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/>',
        'x'         => '<circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6M9 9l6 6"/>',
        'refresh'   => '<path d="M23 4v6h-6M1 20v-6h6"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>',
        'user-check'=> '<path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M17 11l2 2 4-4"/>',
        'user-x'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M18 8l5 5M23 8l-5 5"/>',
        'user'      => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'mail'      => '<path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><path d="M22 6l-10 7L2 6"/>',
        'alert'     => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>',
        'percent'   => '<path d="M19 5L5 19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
        'log-out'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'printer'   => '<path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
        'download'  => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>',
    ];
    return '<svg class="ico" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

// Statistic cards. Each label may carry a colour accent and icon; unknown labels get a plain card.
// $variant 'compact' = smaller cards without icons.
function cards($items, $variant = '')
{
    $style = [
        'Total Workshops' => ['blue', 'calendar'], 'Total Participants' => ['purple', 'users'],
        'Total Registrations' => ['cyan', 'clipboard'], 'Confirmed Registrations' => ['green', 'check'],
        'Cancelled Registrations' => ['red', 'x'], 'Rescheduled Registrations' => ['orange', 'refresh'],
        'Total Attendees' => ['blue', 'user-check'], 'Total Absentees' => ['gray', 'user-x'],
        'Registered Participants' => ['cyan', 'clipboard'], 'Eligible Registrations' => ['cyan', 'clipboard'],
        'Attended' => ['blue', 'user-check'], 'Absent' => ['gray', 'user-x'], 'Not Marked' => ['orange', 'clock'],
        'Attendance Rate' => ['green', 'percent'],
        'Total Notifications' => ['blue', 'bell'], 'Emails To Be Sent' => ['orange', 'mail'], 'Pending' => ['orange', 'clock'],
        'Sent' => ['green', 'check'], 'Failed' => ['red', 'alert'], 'Unread by Participants' => ['purple', 'bell'],
    ];
    // Up to five cards share one row; longer sets wrap into rows of four.
    $cols = count($items) > 5 ? 4 : max(1, count($items));
    echo '<div class="stats' . ($variant ? ' ' . e($variant) : '') . '" style="--cols:' . $cols . '">';
    foreach ($items as $label => $value) {
        [$tone, $ico] = $style[$label] ?? ['gray', null];
        echo '<div class="stat-card tone-' . $tone . '"><div class="stat-top"><span>' . e($label) . '</span>'
           . ($ico && $variant !== 'compact' ? '<i class="stat-icon">' . icon($ico) . '</i>' : '')
           . '</div><h2>' . e($value) . '</h2></div>';
    }
    echo '</div>';
}

// Label on the left, count on the right, one row per status. $rows: label => [count, dot colour, tooltip].
function status_list($title, $rows)
{
    echo '<div class="box"><h3>' . e($title) . '</h3><ul class="status-list">';
    foreach ($rows as $label => $r) {
        echo '<li' . (!empty($r[2]) ? ' title="' . e($r[2]) . '"' : '') . '><span class="label"><i class="dot dot-' . e($r[1]) . '"></i>' . e($label)
           . '</span><span class="num">' . (int) $r[0] . '</span></li>';
    }
    echo '</ul></div>';
}

// Attended / absent / rate for each workshop in $workshops, using already-fetched $records.
function workshop_attendance($workshops, $records)
{
    $by = [];
    foreach ($records as $r) {
        $by[$r['workshop_id']][] = $r;
    }
    $out = [];
    foreach ($workshops as $w) {
        $t = tally($by[$w['id']] ?? []);
        // A workshop that has not happened yet has no attendance to report.
        $not_yet = $w['event_date'] > date('Y-m-d') && !$t['Attended'] && !$t['Absent'];
        $out[] = $w + ['t' => $t, 'rate_label' => $not_yet ? '—' : $t['rate']];
    }
    return $out;
}

function option($value, $label, $selected)
{
    return '<option value="' . e($value) . '"' . ((string) $value === (string) $selected ? ' selected' : '') . '>' . e($label) . '</option>';
}

function filter_form($page, $f, $statuses = null, $dates = true, $placeholder = 'Search participants, workshops, or registrations...')
{
    echo '<form class="filters" method="GET"><input type="hidden" name="page" value="' . e($page) . '">';
    echo '<input type="text" name="q" value="' . e($f['q']) . '" placeholder="' . e($placeholder) . '">';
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
    foreach (['Attended' => 'btn-blue', 'Absent' => 'btn-grey'] as $s => $class) {
        $h .= '<button name="mark_attendance" value="' . $s . '" class="' . $class . ' btn-sm"' . ($r['attendance'] === $s ? ' disabled aria-pressed="true"' : '') . ">$s</button>";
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
    if (!$list) { echo '<tr><td colspan="7" class="center muted">No changes recorded yet.</td></tr>'; }
    foreach ($list as $h) {
        echo '<tr><td>' . e($h['changed_at']) . '</td><td>' . e(ucfirst($h['entity'])) . '</td><td>' . e($h['title']) . '</td><td>' . e($h['participant'] ?: '—')
           . '</td><td>' . e(($h['old_status'] ?: 'New') . ' → ' . $h['new_status']) . '</td><td>' . e($h['reason']) . '</td><td>' . e($h['actor'] ?: 'System') . '</td></tr>';
    }
    echo '</table></div>';
}
