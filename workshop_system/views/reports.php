<?php
defined('APP') || exit;

$f = ['workshop' => (string) (int) ($_GET['workshop'] ?? 0), 'category' => (string) (int) ($_GET['category'] ?? 0),
      'date' => trim((string) ($_GET['date'] ?? '')), 'status' => (string) ($_GET['status'] ?? '')];
if ($f['workshop'] === '0') { $f['workshop'] = ''; }
if ($f['category'] === '0') { $f['category'] = ''; }
if ($f['date'] !== '' && !DateTime::createFromFormat('!Y-m-d', $f['date'])) { $f['date'] = ''; }
if (!in_array($f['status'], ['Present', 'Absent', 'Not Yet Recorded'], true)) { $f['status'] = ''; }

$summary = workshop_stats($f);
$t = stats_total($summary);
$selected = $f['workshop'] !== '' ? ($summary[0] ?? null) : null;

// Attendance table rows (one per active registration in scope).
$where = ["r.status IN " . ACTIVE_SQL, "w.status <> 'Cancelled'"];
$p = [];
if ($f['workshop'] !== '') { $where[] = 'w.id = ?'; $p[] = $f['workshop']; }
if ($f['category'] !== '') { $where[] = 'w.category_id = ?'; $p[] = $f['category']; }
if ($f['date'] !== '') { $where[] = 'w.event_date = ?'; $p[] = $f['date']; }
if ($f['status'] === 'Present') { $where[] = "a.status = 'Attended'"; }
elseif ($f['status'] === 'Absent') { $where[] = "a.status = 'Absent'"; }
elseif ($f['status'] === 'Not Yet Recorded') { $where[] = 'a.id IS NULL'; }
$from = "FROM registrations r JOIN users u ON u.id = r.user_id JOIN workshops w ON w.id = r.workshop_id
         LEFT JOIN attendance a ON a.registration_id = r.id WHERE " . implode(' AND ', $where);
$per = 50;
$page_no = max(1, (int) ($_GET['p'] ?? 1));
$total = (int) row("SELECT COUNT(*) AS c $from", $p)['c'];
$records = rows("SELECT u.id AS user_id, u.first_name, u.middle_name, u.last_name, w.title, w.event_date, a.status, a.attended_at
                 $from ORDER BY w.event_date, w.id, u.last_name, u.first_name LIMIT $per OFFSET " . (($page_no - 1) * $per), $p);
$keep = ['page' => 'reports'] + $f;
?>
<div class="page-head">
    <div>
        <h2>Reports</h2>
        <p>Registration and attendance for <?= $selected ? '<strong>' . e($selected['title']) . '</strong>' : 'all workshops' ?>.
           Attendance is recorded by QR scan; a CSV import is available for records collected another way.</p>
    </div>
</div>

<?php import_report_panel('attendance'); ?>

<div class="box no-print">
    <form class="filters" method="GET">
        <input type="hidden" name="page" value="reports">
        <select name="workshop" aria-label="Workshop"><?= option('', 'All workshops', $f['workshop']) ?><?php foreach (workshop_list() as $w) echo option($w['id'], $w['title'], $f['workshop']); ?></select>
        <select name="category" aria-label="Category"><?= option('', 'All categories', $f['category']) ?><?php foreach (category_list() as $c) echo option($c['id'], $c['name'], $f['category']); ?></select>
        <input type="date" name="date" value="<?= e($f['date']) ?>" title="Workshop date" aria-label="Workshop date">
        <select name="status" aria-label="Attendance status"><?= option('', 'All attendance statuses', $f['status']) ?><?php foreach (['Present', 'Absent', 'Not Yet Recorded'] as $s) echo option($s, $s, $f['status']); ?></select>
        <button class="btn-blue">Filter</button><a class="btn-grey" href="admin.php?page=reports">Reset</a>
    </form>
</div>

<?php cards(['Total Registered' => $t['registered'], 'Total Attended' => $t['attended'], 'Total Absent' => $t['absent'], 'Attendance Rate' => pct($t['rate'])]); ?>
<p class="muted" style="margin:-4px 0 20px"><small>Absent = Registered − Attended, counted only once a workshop's attendance is finalized. Attendance Rate = Attended ÷ Registered × 100.</small></p>

<?php if ($selected): ?>
<div class="box no-print" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;justify-content:space-between">
    <span>Attendance of this workshop: <?= badge(attendance_state($selected)) ?>
        <?php if ($selected['attendance_finalized_at']): ?><small class="muted">finalized <?= e(date('M d, Y g:i A', strtotime($selected['attendance_finalized_at']))) ?></small><?php endif; ?></span>
    <?= finalize_controls($selected) ?>
</div>
<?php endif; ?>

<div class="box">
    <div class="box-head"><h3>Workshop Attendance Summary</h3></div>
    <div class="scroll-x"><table>
        <tr><th>Workshop</th><th class="num-col">Registered</th><th class="num-col">Attended</th><th class="num-col">Absent</th><th class="num-col">Available Slots</th></tr>
        <?php if (!$summary): ?><tr><td colspan="5" class="center muted">No workshops match these filters.</td></tr><?php endif; ?>
        <?php foreach ($summary as $w): ?>
        <tr<?= $selected && $selected['id'] == $w['id'] ? ' class="row-selected"' : '' ?>>
            <td><a href="admin.php?<?= e(http_build_query(['page' => 'reports', 'workshop' => $w['id']])) ?>"><?= e($w['title']) ?></a>
                <?php if ($w['status'] === 'Cancelled'): ?> <?= badge('Cancelled') ?><?php endif; ?></td>
            <td class="num-col"><?= $w['registered'] ?></td><td class="num-col"><?= $w['attended'] ?></td>
            <td class="num-col"><?= $w['absent'] ?></td><td class="num-col"><?= $w['available'] ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (count($summary) > 1): ?>
        <tr class="total-row"><td>Total</td><td class="num-col"><?= $t['registered'] ?></td><td class="num-col"><?= $t['attended'] ?></td><td class="num-col"><?= $t['absent'] ?></td><td class="num-col"><?= $t['available'] ?></td></tr>
        <?php endif; ?>
    </table></div>
</div>

<div class="box">
    <div class="box-head"><h3>Attendance Records (<?= number_format($total) ?>)</h3></div>
    <div class="scroll-x"><table>
        <tr><th>Participant Name</th><th>Workshop</th><th>Attendance Status</th><th>Date</th><th>Time</th></tr>
        <?php if (!$records): ?><tr><td colspan="5" class="center muted">No records match these filters.</td></tr><?php endif; ?>
        <?php foreach ($records as $r): ?>
        <tr>
            <td><strong><?= e(person_name($r)) ?></strong><br><small><?= pid($r['user_id']) ?></small></td>
            <td><?= e($r['title']) ?></td>
            <td><?= badge(att_label($r['status'])) ?></td>
            <td><?= e(date('M d, Y', strtotime($r['attended_at'] ?: $r['event_date']))) ?></td>
            <td><?= $r['attended_at'] ? e(date('g:i A', strtotime($r['attended_at']))) : '—' ?></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
    <?= pager($total, $per, $page_no, $keep) ?>
</div>

<div class="box no-print">
    <div class="box-head"><h3>Import Attendance CSV (.csv)</h3></div>
    <p class="muted" style="margin-top:0"><small>Columns: <code>Participant ID, Participant Name, Workshop Title, Workshop Category, Attendance Status, Attendance Date, Attendance Time</code>.
        Rows are matched to existing registrations (ID or exact name, plus workshop title). Status is Present, or Absent once a workshop is finalized.
        Date must be the workshop date. A person already recorded is never duplicated.
        <a href="sample_data/attendance-import-template.csv" download>Download template</a></small></p>
    <form method="POST" enctype="multipart/form-data" class="filters">
        <?= csrf_field() ?>
        <input type="file" name="csv" accept=".csv,text/csv" aria-label="Attendance CSV file">
        <button type="submit" name="import_attendance" class="btn-blue"><?= icon('upload') ?>Import Attendance CSV</button>
    </form>
</div>
