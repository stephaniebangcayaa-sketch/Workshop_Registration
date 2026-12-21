<?php
defined('APP') || exit;
$f = filters();
$records = fetch_records($f);
$person = (int) ($_GET['participant'] ?? 0);
if ($person) {
    $records = array_values(array_filter($records, fn($r) => (int) $r['user_id'] === $person));
}
$t = tally($records);
cards(['Total Registered' => $t['active'], 'Attended' => $t['Attended'], 'Absent' => $t['Absent'], 'Not Marked' => $t['unmarked'], 'Attendance %' => $t['rate']]);
?>
<div class="box">
    <h3><?php if ($person):
        $u = row("SELECT first_name, middle_name, last_name FROM users WHERE id = ?", [$person]); ?>
        Attendance record: <?= e($u ? full_name($u['first_name'], $u['middle_name'], $u['last_name']) : 'Unknown') ?> <small><a href="admin.php?page=attendance">(show everyone)</a></small>
    <?php else: ?>Attendance Monitoring<?php endif; ?></h3>
    <p><small>Attendance % = Attended ÷ (Attended + Absent). Cancelled registrations and cancelled workshops are not counted.</small></p>
    <?php if (!$person) filter_form('attendance', $f); ?>
    <div class="scroll-x"><table>
        <tr><th>Participant</th><th>Workshop</th><th>Registration</th><th>Attendance</th><th>Mark</th></tr>
        <?php if (!$records): ?><tr><td colspan="5" class="center">No records found.</td></tr><?php endif; ?>
        <?php foreach ($records as $r): ?>
        <tr>
            <td><a href="admin.php?page=attendance&participant=<?= (int) $r['user_id'] ?>"><?= e(full_name($r['first_name'], $r['middle_name'], $r['last_name'])) ?></a></td>
            <td><?= e($r['title']) ?><br><small><?= e($r['event_date']) ?></small></td>
            <td><?= badge($r['status']) ?></td>
            <td><?= is_active_record($r) ? badge($r['attendance'] ?: 'Not marked') : '—' ?></td>
            <td class="actions"><?= attendance_buttons($r) ?></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
</div>
<div class="box"><h3>Attendance Audit History</h3>
<?php
$person ? history_table("WHERE h.entity = 'attendance' AND r.user_id = ?", [$person])
        : history_table("WHERE h.entity = 'attendance'" . ($f['workshop'] !== '' ? ' AND h.workshop_id = ?' : ''), $f['workshop'] !== '' ? [$f['workshop']] : []);
?>
</div>
