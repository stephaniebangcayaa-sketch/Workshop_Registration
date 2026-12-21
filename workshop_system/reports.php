<?php
defined('APP') || exit;
$f = filters();
$records = fetch_records($f);
$t = tally($records);

// Workshops in scope: matched by the workshop/date filters, or by a search hit.
$where = [];
$p = [];
if ($f['workshop'] !== '') { $where[] = 'id = ?'; $p[] = $f['workshop']; }
if ($f['from'] !== '') { $where[] = 'event_date >= ?'; $p[] = $f['from']; }
if ($f['to'] !== '') { $where[] = 'event_date <= ?'; $p[] = $f['to']; }
$workshops = rows("SELECT * FROM workshops " . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . " ORDER BY event_date DESC", $p);
$by_ws = [];
foreach ($records as $r) {
    $by_ws[$r['workshop_id']][] = $r;
}
if ($f['q'] !== '') {
    $workshops = array_values(array_filter($workshops, fn($w) => isset($by_ws[$w['id']]) || stripos($w['title'], $f['q']) !== false));
}
$counts = array_fill_keys(array_keys(workshop_counts()), 0);
foreach ($workshops as $w) {
    $counts[$w['status']]++;
}
$export = fn($type) => 'export.php?' . http_build_query(['type' => $type] + $f);
?>
<div class="box no-print">
    <?php filter_form('reports', $f); ?>
    <div class="actions">
        <button type="button" class="btn-blue" onclick="window.print()">Print / Save as PDF</button>
        <a class="btn-grey" href="<?= e($export('workshops')) ?>">Export Summary (Excel CSV)</a>
        <a class="btn-grey" href="<?= e($export('records')) ?>">Export Records (Excel CSV)</a>
    </div>
</div>
<p><small>Generated <?= date('M d, Y g:i A') ?><?= $f['workshop'] !== '' && $workshops ? ' · Workshop: ' . e($workshops[0]['title']) : '' ?><?= $f['from'] || $f['to'] ? ' · Dates: ' . e(($f['from'] ?: 'any') . ' to ' . ($f['to'] ?: 'any')) : '' ?><?= $f['q'] !== '' ? ' · Search: ' . e($f['q']) : '' ?></small></p>

<h3>Workshop Report</h3>
<?php cards(['Total Workshops' => count($workshops)] + $counts); ?>
<h3>Registration Report</h3>
<?php cards(['Registered Participants' => $t['people'], 'Confirmed' => $t['Confirmed'], 'Rescheduled' => $t['Rescheduled'],
             'Cancelled Registrations (individual)' => $t['Cancelled'], 'In Cancelled Workshops' => $t['ws_cancelled'], 'Waitlisted' => $t['Waitlisted']]); ?>
<h3>Attendance Report</h3>
<?php cards(['Attendees' => $t['Attended'], 'Absentees' => $t['Absent'], 'Not Marked' => $t['unmarked'], 'Attendance %' => $t['rate']]); ?>
<div class="two-col">
<?php
bar_chart('Workshops by Status', $counts);
bar_chart('Registrations and Attendance', ['Confirmed' => $t['Confirmed'], 'Rescheduled' => $t['Rescheduled'], 'Cancelled' => $t['Cancelled'], 'Attended' => $t['Attended'], 'Absent' => $t['Absent']]);
?>
</div>

<div class="box">
    <h3>Records per Workshop</h3>
    <div class="scroll-x"><table>
        <tr><th>Workshop</th><th>Date</th><th>Status</th><th>Active</th><th>Cancelled Reg.</th><th>In Cancelled Workshop</th><th>Attended</th><th>Absent</th><th>Attendance %</th></tr>
        <?php foreach ($workshops as $w): $x = tally($by_ws[$w['id']] ?? []); ?>
        <tr>
            <td><a href="admin.php?page=reports&workshop=<?= $w['id'] ?>"><?= e($w['title']) ?></a></td><td><?= e($w['event_date']) ?></td><td><?= badge($w['status']) ?></td>
            <td><?= $x['active'] ?></td><td><?= $x['Cancelled'] ?></td><td><?= $x['ws_cancelled'] ?></td><td><?= $x['Attended'] ?></td><td><?= $x['Absent'] ?></td><td><?= $x['rate'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
</div>

<?php if ($f['workshop'] !== '' || $f['q'] !== ''): ?>
<div class="box">
    <h3>Participant Records (<?= count($records) ?>)</h3>
    <div class="scroll-x"><table>
        <tr><th>Participant</th><th>Email</th><th>Workshop</th><th>Registration</th><th>Attendance</th></tr>
        <?php foreach ($records as $r): ?>
        <tr><td><?= e(full_name($r['first_name'], $r['middle_name'], $r['last_name'])) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['title']) ?></td>
            <td><?= badge($r['status']) ?></td><td><?= is_active_record($r) ? e($r['attendance'] ?: 'Not marked') : '—' ?></td></tr>
        <?php endforeach; ?>
    </table></div>
</div>
<?php endif; ?>
