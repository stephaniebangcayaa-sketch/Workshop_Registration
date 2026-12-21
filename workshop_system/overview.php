<?php
defined('APP') || exit;
$records = fetch_records(filters());
$t = tally($records);
$ws = workshop_counts();
$money = row("SELECT COALESCE(SUM(CASE WHEN p.payment_status = 'Paid' THEN p.amount END), 0) AS revenue,
                     COALESCE(SUM(p.payment_status = 'Paid'), 0) AS paid, COALESCE(SUM(p.payment_status = 'Pending'), 0) AS pending
              FROM payments p JOIN registrations r ON r.id = p.registration_id JOIN workshops w ON w.id = r.workshop_id
              WHERE r.status IN " . ACTIVE_SQL . " AND w.status <> 'Cancelled'");
cards([
    'Total Workshops' => array_sum($ws),
    'Total Participants' => row("SELECT COUNT(*) AS c FROM users WHERE role = 'participant'")['c'],
    'Total Registrations' => $t['total'],
    'Confirmed Registrations' => $t['Confirmed'],
    'Cancelled Registrations' => $t['Cancelled'],
    'Rescheduled Registrations' => $t['Rescheduled'],
    'Total Attendees' => $t['Attended'],
    'Total Absentees' => $t['Absent'],
]);
cards([
    'Held by Cancelled Workshops' => $t['ws_cancelled'],
    'Waitlisted' => $t['Waitlisted'],
    'Total Revenue' => '₱' . number_format($money['revenue'], 2),
    'Paid Registrations' => $money['paid'],
    'Payments to Verify' => $money['pending'],
], 'compact');

echo '<div class="two-col" style="margin-top:24px">';
status_list('Workshops by Status', [
    'Upcoming' => [$ws['Upcoming'], 'blue'], 'Ongoing' => [$ws['Ongoing'], 'green'], 'Completed' => [$ws['Completed'], 'purple'],
    'Cancelled' => [$ws['Cancelled'], 'red'], 'Rescheduled' => [$ws['Rescheduled'], 'orange'],
]);
status_list('Registrations', [
    'Confirmed' => [$t['Confirmed'], 'green'], 'Rescheduled' => [$t['Rescheduled'], 'orange'],
    'Cancelled (Individual)' => [$t['Cancelled'], 'red', 'One participant cancelled their own registration'],
    'Cancelled Workshop' => [$t['ws_cancelled'], 'darkred', 'Registrations held by a workshop that was cancelled'],
    'Waitlisted' => [$t['Waitlisted'], 'cyan'],
]);
echo '</div>';

// Attendance overview: the most recent workshops, each linking to its detail in Reports.
$recent = rows("SELECT id, title, event_date, status FROM workshops ORDER BY event_date DESC, id DESC LIMIT 8");
$summary = workshop_attendance($recent, $records);
?>
<div class="box">
    <div class="box-head">
        <h3>Workshop Attendance Summary</h3>
        <a class="btn-grey btn-sm" href="admin.php?page=reports">Open Reports</a>
    </div>
    <div class="scroll-x"><table>
        <tr><th>Workshop</th><th>Date</th><th class="num-col">Registered</th><th class="num-col">Attended</th><th class="num-col">Absent</th><th class="num-col">Attendance</th><th></th></tr>
        <?php if (!$summary): ?><tr><td colspan="7" class="center muted">No workshops yet.</td></tr><?php endif; ?>
        <?php foreach ($summary as $w): $x = $w['t']; ?>
        <tr>
            <td><strong><?= e($w['title']) ?></strong> <?= badge($w['status']) ?></td>
            <td><?= e(date('M d, Y', strtotime($w['event_date']))) ?></td>
            <td class="num-col"><?= $x['active'] ?></td><td class="num-col"><?= $x['Attended'] ?></td><td class="num-col"><?= $x['Absent'] ?></td>
            <td class="num-col"><?= e($w['rate_label']) ?></td>
            <td class="num-col"><a class="btn-grey btn-sm" href="admin.php?page=reports&amp;workshop=<?= (int) $w['id'] ?>#attendance-detail">View attendance</a></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
</div>
