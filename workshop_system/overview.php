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
]);
echo '<div class="two-col">';
bar_chart('Workshops by Status', $ws);
bar_chart('Registrations', ['Confirmed' => $t['Confirmed'], 'Rescheduled' => $t['Rescheduled'], 'Cancelled (individual)' => $t['Cancelled'],
                            'Cancelled workshop' => $t['ws_cancelled'], 'Waitlisted' => $t['Waitlisted']]);
echo '</div>';
