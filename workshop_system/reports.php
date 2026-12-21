<?php
defined('APP') || exit;
$f = filters();
$records = fetch_records($f);
$person = (int) ($_GET['participant'] ?? 0);   // set by the Participants page "Records" link
if ($person) {
    $records = array_values(array_filter($records, fn($r) => (int) $r['user_id'] === $person));
}
$t = tally($records);

// Workshops in scope: matched by the workshop/date filters, or by a search hit.
$where = [];
$p = [];
if ($f['workshop'] !== '') { $where[] = 'id = ?'; $p[] = $f['workshop']; }
if ($f['from'] !== '') { $where[] = 'event_date >= ?'; $p[] = $f['from']; }
if ($f['to'] !== '') { $where[] = 'event_date <= ?'; $p[] = $f['to']; }
$workshops = rows("SELECT * FROM workshops " . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . " ORDER BY event_date DESC, id DESC", $p);
$has_records = [];
foreach ($records as $r) {
    $has_records[$r['workshop_id']] = true;
}
if ($f['q'] !== '') {
    $workshops = array_values(array_filter($workshops, fn($w) => isset($has_records[$w['id']]) || stripos($w['title'], $f['q']) !== false));
}
if ($person) {
    $workshops = array_values(array_filter($workshops, fn($w) => isset($has_records[$w['id']])));
}
$summary = workshop_attendance($workshops, $records);

$selected = null;
foreach ($workshops as $w) {
    if ($f['workshop'] !== '' && (string) $w['id'] === $f['workshop']) { $selected = $w; }
}
$show_detail = $selected || $person || $f['q'] !== '';

$export = fn($type) => 'export.php?' . http_build_query(['type' => $type] + $f);
// Link to this page with the current search/date filters and a different workshop selected.
$view_link = fn($id) => 'admin.php?' . http_build_query(array_filter(['page' => 'reports', 'q' => $f['q'], 'from' => $f['from'], 'to' => $f['to'], 'workshop' => $id], fn($v) => $v !== ''));
$clear_link = 'admin.php?' . http_build_query(array_filter(['page' => 'reports', 'q' => $f['q'], 'from' => $f['from'], 'to' => $f['to']], fn($v) => $v !== ''));

$scope = [];
if ($selected) { $scope[] = $selected['title']; }
if ($f['from'] || $f['to']) { $scope[] = 'Dates: ' . ($f['from'] ?: 'any') . ' to ' . ($f['to'] ?: 'any'); }
if ($f['q'] !== '') { $scope[] = 'Search: ' . $f['q']; }
?>
<div class="page-head">
    <div>
        <h2>Reports</h2>
        <p>See how many participants attended and were absent in each workshop.
           <small>Generated <?= date('M d, Y g:i A') ?><?= $scope ? ' · ' . e(implode(' · ', $scope)) : '' ?></small></p>
    </div>
    <div class="page-actions no-print">
        <button type="button" class="btn-blue" onclick="window.print()"><?= icon('printer') ?>Print / Save as PDF</button>
        <a class="btn-grey" href="<?= e($export('workshops')) ?>"><?= icon('download') ?>Export Summary (Excel)</a>
        <a class="btn-grey" href="<?= e($export('records')) ?>"><?= icon('download') ?>Export Records (Excel)</a>
    </div>
</div>

<div class="box no-print">
    <?php filter_form('reports', $f, null, true, 'Search workshops, participants or emails...'); ?>
    <?php if ($person):
        $u = row("SELECT first_name, middle_name, last_name FROM users WHERE id = ?", [$person]); ?>
        <p style="margin:0">Showing records for <strong><?= e($u ? full_name($u['first_name'], $u['middle_name'], $u['last_name']) : 'Unknown participant') ?></strong>.
           <a href="admin.php?page=reports">Show everyone</a></p>
    <?php endif; ?>
</div>

<?php cards([$selected ? 'Registered Participants' : 'Eligible Registrations' => $t['active'], 'Attended' => $t['Attended'], 'Absent' => $t['Absent'],
             'Not Marked' => $t['unmarked'], 'Attendance Rate' => $t['rate']]); ?>
<p class="muted" style="margin:0 0 20px"><small>Attendance rate = attended ÷ eligible registered. Cancelled registrations, registrations in cancelled workshops and waitlisted participants are not counted.</small></p>

<div class="box">
    <div class="box-head"><h3>Workshop Attendance Summary (<?= count($summary) ?>)</h3></div>
    <div class="scroll-x"><table>
        <tr><th>Workshop</th><th>Date</th><th>Status</th><th class="num-col">Registered</th><th class="num-col">Attended</th><th class="num-col">Absent</th><th class="num-col">Not marked</th><th class="num-col">Attendance</th><th class="no-print"></th></tr>
        <?php if (!$summary): ?><tr><td colspan="9" class="center muted">No workshops match these filters. <a href="admin.php?page=reports">Reset</a></td></tr><?php endif; ?>
        <?php foreach ($summary as $w): $x = $w['t']; ?>
        <tr<?= $selected && $selected['id'] == $w['id'] ? ' class="row-selected"' : '' ?>>
            <td><a href="<?= e($view_link($w['id'])) ?>#attendance-detail"><?= e($w['title']) ?></a></td>
            <td><?= e(date('M d, Y', strtotime($w['event_date']))) ?></td>
            <td><?= badge($w['status']) ?></td>
            <td class="num-col"><?= $x['active'] ?></td><td class="num-col"><?= $x['Attended'] ?></td><td class="num-col"><?= $x['Absent'] ?></td>
            <td class="num-col"><?= $x['unmarked'] ?></td><td class="num-col"><strong><?= e($w['rate_label']) ?></strong></td>
            <td class="num-col no-print"><a class="btn-grey btn-sm" href="<?= e($view_link($w['id'])) ?>#attendance-detail">View attendance</a></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
</div>

<?php if ($show_detail): ?>
<div class="box" id="attendance-detail">
    <div class="box-head">
        <h3><?= $selected ? e($selected['title']) . ' ' . badge($selected['status']) : 'Participant Attendance Records' ?>
            <?php if ($selected): ?><small class="muted"> · <?= e(date('M d, Y', strtotime($selected['event_date']))) ?></small><?php endif; ?></h3>
        <?php if ($selected): ?><a class="btn-grey btn-sm no-print" href="<?= e($clear_link) ?>">Close details</a><?php endif; ?>
    </div>

    <?php if ($selected): ?>
    <table class="summary-table">
        <tr><th>Attendance Information</th><th>Total</th></tr>
        <tr><td>Registered Participants</td><td><?= $t['active'] ?></td></tr>
        <tr><td>Attended</td><td><?= $t['Attended'] ?></td></tr>
        <tr><td>Absent</td><td><?= $t['Absent'] ?></td></tr>
        <tr><td>Not marked yet</td><td><?= $t['unmarked'] ?></td></tr>
        <tr><td>Attendance Rate</td><td><?= e($t['rate']) ?></td></tr>
    </table>
    <?php endif; ?>

    <div class="no-print"><input type="text" data-filter="#attendanceTable" placeholder="Search these records..."></div>
    <div class="scroll-x"><table id="attendanceTable">
        <tr><th>Participant ID</th><th>Full Name</th><th>Email</th><?= $selected ? '' : '<th>Workshop</th>' ?><th>Registration</th><th>Attendance</th><th class="no-print">Mark Attendance</th></tr>
        <?php if (!$records): ?><tr><td colspan="7" class="center muted">No records found.</td></tr><?php endif; ?>
        <?php foreach ($records as $r): ?>
        <tr>
            <td><?= sprintf('P-%05d', $r['user_id']) ?></td>
            <td><a href="admin.php?page=reports&amp;participant=<?= (int) $r['user_id'] ?>"><?= e(full_name($r['first_name'], $r['middle_name'], $r['last_name'])) ?></a></td>
            <td><?= e($r['email']) ?></td>
            <?php if (!$selected): ?><td><?= e($r['title']) ?><br><small><?= e($r['event_date']) ?></small></td><?php endif; ?>
            <td><?= badge($r['status']) ?></td>
            <td><?= is_active_record($r) ? badge($r['attendance'] ?: 'Not marked') : '—' ?></td>
            <td class="actions no-print"><?= attendance_buttons($r) ?></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
</div>
<?php endif; ?>

<details class="box no-print">
    <summary>Attendance audit history</summary>
    <?php
    $person ? history_table("WHERE h.entity = 'attendance' AND r.user_id = ?", [$person])
            : history_table("WHERE h.entity = 'attendance'" . ($f['workshop'] !== '' ? ' AND h.workshop_id = ?' : ''), $f['workshop'] !== '' ? [$f['workshop']] : []);
    ?>
</details>
