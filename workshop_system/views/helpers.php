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
                        w.title, w.event_date, w.status AS ws_status, a.status AS attendance, a.attended_at, a.method,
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
        'qr'        => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h3M20 17v4"/>',
        'upload'    => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/>',
        'plus'      => '<path d="M12 5v14M5 12h14"/>',
        'tag'       => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><path d="M7 7h.01"/>',
        'seat'      => '<path d="M5 21v-6a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v6M7 12V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v7"/>',
        'camera'    => '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>',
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
        'Total Categories' => ['purple', 'tag'], 'Total Registered Participants' => ['cyan', 'clipboard'],
        'Total Attended Participants' => ['green', 'user-check'], 'Total Absent Participants' => ['red', 'user-x'],
        'Available Participant Slots' => ['orange', 'seat'],
        'Total Registered' => ['cyan', 'clipboard'], 'Total Attended' => ['green', 'user-check'], 'Total Absent' => ['red', 'user-x'],
        'Total Notifications' => ['blue', 'bell'], 'Emails To Be Sent' => ['orange', 'mail'], 'Pending' => ['orange', 'clock'],
        'Sent' => ['green', 'check'], 'Failed' => ['red', 'alert'], 'Unread by Participants' => ['purple', 'bell'],
    ];
    // Up to five cards share one row; longer sets wrap into rows of four.
    $cols = count($items) > 6 ? 4 : max(1, count($items));
    $variant = trim($variant);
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

// Label/count rows without a surrounding panel.
function status_rows($rows)
{
    echo '<ul class="status-list">';
    foreach ($rows as $label => $r) {
        echo '<li><span class="label"><i class="dot dot-' . e($r[1]) . '"></i>' . e($label) . '</span><span class="num">' . (int) $r[0] . '</span></li>';
    }
    echo '</ul>';
}

function option($value, $label, $selected)
{
    return '<option value="' . e($value) . '"' . ((string) $value === (string) $selected ? ' selected' : '') . '>' . e($label) . '</option>';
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

// ---------------------------------------------------------------- Registration & attendance figures
// Every number on the Dashboard, Registrations and Reports pages comes from these queries.

function category_list()
{
    return rows("SELECT id, name, area FROM workshop_categories ORDER BY id");
}

function workshop_list()
{
    return rows("SELECT id, title, status, max_slots, event_date FROM workshops ORDER BY title");
}

// One row per workshop: registered (active registrations), attended, absent, capacity, available slots.
// Absent only exists once the workshop's attendance has been finalized: Absent = Registered - Attended.
// $f may filter by 'workshop' (id), 'category' (id) and 'date' (workshop date).
function workshop_stats(array $f = [])
{
    $where = [];
    $p = [];
    if (!empty($f['workshop'])) { $where[] = 'w.id = ?'; $p[] = $f['workshop']; }
    if (!empty($f['category'])) { $where[] = 'w.category_id = ?'; $p[] = $f['category']; }
    if (!empty($f['date'])) { $where[] = 'w.event_date = ?'; $p[] = $f['date']; }
    $list = rows("SELECT w.id, w.title, w.category, w.category_id, w.event_date, w.start_time, w.end_time, w.status, w.max_slots, w.attendance_finalized_at,
                         COUNT(r.id) AS registered,
                         COALESCE(SUM(a.status = 'Attended'), 0) AS attended,
                         COALESCE(SUM(a.status = 'Absent'), 0) AS absent_marked
                  FROM workshops w
                  LEFT JOIN registrations r ON r.workshop_id = w.id AND r.status IN " . ACTIVE_SQL . " AND w.status <> 'Cancelled'
                  LEFT JOIN attendance a ON a.registration_id = r.id"
                 . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " GROUP BY w.id ORDER BY w.event_date, w.id", $p);
    foreach ($list as &$w) {
        $w['registered'] = (int) $w['registered'];
        $w['attended']   = (int) $w['attended'];
        $w['capacity']   = (int) $w['max_slots'];
        $w['absent']     = $w['attendance_finalized_at'] !== null ? max(0, $w['registered'] - $w['attended']) : (int) $w['absent_marked'];
        $w['available']  = $w['status'] === 'Cancelled' ? 0 : max(0, $w['capacity'] - $w['registered']);
        $w['rate']       = $w['registered'] ? round($w['attended'] * 100 / $w['registered'], 1) : null;
    }
    return $list;
}

function stats_total(array $list)
{
    $t = ['workshops' => count($list), 'registered' => 0, 'attended' => 0, 'absent' => 0, 'capacity' => 0, 'available' => 0];
    foreach ($list as $w) {
        foreach (['registered', 'attended', 'absent', 'available'] as $k) { $t[$k] += $w[$k]; }
        $t['capacity'] += $w['status'] === 'Cancelled' ? 0 : $w['capacity'];
    }
    $t['rate'] = $t['registered'] ? round($t['attended'] * 100 / $t['registered'], 1) : null;
    return $t;
}

function pct($v)
{
    return $v === null ? '—' : rtrim(rtrim(number_format($v, 1), '0'), '.') . '%';
}

// Horizontal bar: $value out of $max.
function bar($value, $max, $tone = 'blue')
{
    $w = $max > 0 ? min(100, round($value * 100 / $max)) : 0;
    $tone = $max > 0 && $value >= $max ? 'full' : $tone;
    return '<span class="bar" role="img" aria-label="' . (int) $value . ' of ' . (int) $max . '"><i class="bar-' . e($tone) . '" style="width:' . $w . '%"></i></span>';
}

// Simple "Previous / Page x of y / Next" links that keep the current filters.
function pager($total, $per, $page, array $params)
{
    $pages = max(1, (int) ceil($total / $per));
    if ($pages < 2) {
        return '';
    }
    $link = fn($p, $label, $on) => $on ? '<a class="btn-grey btn-sm" href="admin.php?' . e(http_build_query(array_filter($params + ['p' => $p], fn($v) => $v !== '' && $v !== null))) . '">' . $label . '</a>'
                                      : '<span class="btn-grey btn-sm disabled">' . $label . '</span>';
    return '<div class="pager no-print">' . $link($page - 1, '← Previous', $page > 1) . '<span>Page ' . $page . ' of ' . $pages . ' · ' . number_format($total) . ' records</span>'
         . $link($page + 1, 'Next →', $page < $pages) . '</div>';
}

// Result of the last CSV import (stored in the session, shown once).
function import_report_panel($key)
{
    $rep = $_SESSION['import_report'][$key] ?? null;
    unset($_SESSION['import_report'][$key]);
    if (!$rep) {
        return;
    }
    echo '<div class="box import-report ' . ($rep['ok'] ? 'ok' : 'warn') . '"><h3>' . e($rep['title']) . '</h3><ul>';
    foreach ($rep['lines'] as $l) { echo '<li>' . e($l) . '</li>'; }
    echo '</ul>';
    if ($rep['errors']) {
        echo '<details><summary>' . count($rep['errors']) . ' problem' . (count($rep['errors']) > 1 ? 's' : '') . ' (nothing was saved for these rows)</summary><ul class="errors">';
        foreach (array_slice($rep['errors'], 0, 100) as $m) { echo '<li>' . e($m) . '</li>'; }
        if (count($rep['errors']) > 100) { echo '<li>…and ' . (count($rep['errors']) - 100) . ' more.</li>'; }
        echo '</ul></details>';
    }
    echo '</div>';
}

// Attendance finalization button for one workshop (Completed workshops only).
function finalize_controls($w, $return = '')
{
    if ($w['status'] === 'Cancelled') {
        return '';
    }
    if ($w['attendance_finalized_at'] !== null) {
        return '<form method="POST" class="inline" data-confirm="Reopen attendance? The automatic Absent records of this workshop will be removed.">' . csrf_field()
             . '<input type="hidden" name="workshop_id" value="' . (int) $w['id'] . '"><button name="reopen_attendance" class="btn-grey btn-sm">Reopen attendance</button></form>';
    }
    if ($w['status'] !== 'Completed') {
        return '<small class="muted">Can be finalized once the workshop is Completed.</small>';
    }
    return '<form method="POST" class="inline" data-confirm="Finalize attendance? Everyone registered without a recorded attendance will be marked ABSENT.">' . csrf_field()
         . '<input type="hidden" name="workshop_id" value="' . (int) $w['id'] . '"><button name="finalize_attendance" class="btn-blue btn-sm">Finalize attendance</button></form>';
}
