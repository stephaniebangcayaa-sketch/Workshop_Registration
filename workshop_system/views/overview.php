<?php
defined('APP') || exit;
$stats  = workshop_stats();
$t      = stats_total($stats);
$cats   = category_list();
$wsc    = workshop_counts();
$regs   = array_fill_keys(['Confirmed', 'Rescheduled', 'Waitlisted', 'Cancelled'], 0);
foreach (rows("SELECT status, COUNT(*) AS c FROM registrations GROUP BY status") as $r) { $regs[$r['status']] = (int) $r['c']; }
$to_verify = (int) row("SELECT COUNT(*) AS c FROM payments p JOIN registrations r ON r.id = p.registration_id WHERE p.payment_status = 'Pending' AND r.status IN " . ACTIVE_SQL)['c'];

$by_cat = [];
foreach ($stats as $w) {
    $k = (int) $w['category_id'];
    $by_cat[$k]['workshops'] = ($by_cat[$k]['workshops'] ?? 0) + 1;
    $by_cat[$k]['registered'] = ($by_cat[$k]['registered'] ?? 0) + $w['registered'];
}
$upcoming = array_slice(array_values(array_filter($stats, fn($w) => in_array($w['status'], ['Upcoming', 'Rescheduled'], true))), 0, 6);
$recent = rows("SELECT r.id, r.registered_at, u.first_name, u.middle_name, u.last_name, u.id AS user_id, w.title, r.status
                FROM registrations r JOIN users u ON u.id = r.user_id JOIN workshops w ON w.id = r.workshop_id
                WHERE r.status <> 'Cancelled' ORDER BY r.registered_at DESC, r.id DESC LIMIT 8");

cards(['Total Categories' => count($cats), 'Total Workshops' => count($stats), 'Total Registered Participants' => $t['registered'],
       'Total Attended Participants' => $t['attended'], 'Total Absent Participants' => $t['absent'], 'Available Participant Slots' => $t['available']], 'six');
if ($to_verify): ?>
<div class="msg-warn"><?= $to_verify ?> payment<?= $to_verify > 1 ? 's are' : ' is' ?> waiting for verification. <a href="admin.php?page=registrations">Open Registrations</a></div>
<?php endif; ?>

<div class="box">
    <div class="box-head"><h3>Workshop Overview</h3><a class="btn-grey btn-sm" href="admin.php?page=workshops">Manage workshops</a></div>
    <div class="two-col" style="margin:0">
        <?php
        echo '<div><h4 class="sub">Workshops by status</h4>'; status_rows([
            'Upcoming' => [$wsc['Upcoming'], 'blue'], 'Ongoing' => [$wsc['Ongoing'], 'green'], 'Completed' => [$wsc['Completed'], 'purple'],
            'Cancelled' => [$wsc['Cancelled'], 'red'], 'Rescheduled' => [$wsc['Rescheduled'], 'orange']]); echo '</div>';
        echo '<div><h4 class="sub">Registrations</h4>'; status_rows([
            'Confirmed' => [$regs['Confirmed'], 'green'], 'Rescheduled' => [$regs['Rescheduled'], 'orange'],
            'Waitlisted' => [$regs['Waitlisted'], 'cyan'], 'Cancelled' => [$regs['Cancelled'], 'red']]); echo '</div>';
        ?>
    </div>
</div>

<div class="box">
    <div class="box-head"><h3>Workshop Categories</h3><small class="muted"><?= count($cats) ?> categories</small></div>
    <div class="scroll-x"><table>
        <tr><th>Category</th><th>Area</th><th class="num-col">Workshops</th><th class="num-col">Registered</th></tr>
        <?php if (!$cats): ?><tr><td colspan="4" class="center muted">No categories yet.</td></tr><?php endif; ?>
        <?php foreach ($cats as $c): ?>
        <tr><td><?= e($c['name']) ?></td><td><?= $c['area'] ? '<span class="badge">' . e($c['area']) . '</span>' : '—' ?></td>
            <td class="num-col"><?= $by_cat[$c['id']]['workshops'] ?? 0 ?></td><td class="num-col"><?= $by_cat[$c['id']]['registered'] ?? 0 ?></td></tr>
        <?php endforeach; ?>
    </table></div>
</div>

<div class="two-col">
    <div class="box">
        <div class="box-head"><h3>Upcoming Workshops</h3></div>
        <div class="scroll-x"><table>
            <tr><th>Workshop</th><th>Date</th><th class="num-col">Slots left</th></tr>
            <?php if (!$upcoming): ?><tr><td colspan="3" class="center muted">No upcoming workshops.</td></tr><?php endif; ?>
            <?php foreach ($upcoming as $w): ?>
            <tr><td><?= e($w['title']) ?></td><td><?= e(date('M d, Y', strtotime($w['event_date']))) ?></td><td class="num-col"><?= $w['available'] ?> / <?= $w['capacity'] ?></td></tr>
            <?php endforeach; ?>
        </table></div>
    </div>
    <div class="box">
        <div class="box-head"><h3>Recent Registrations</h3><a class="btn-grey btn-sm" href="admin.php?page=registrations">View all</a></div>
        <div class="scroll-x"><table>
            <tr><th>Participant</th><th>Workshop</th><th>Registered</th></tr>
            <?php if (!$recent): ?><tr><td colspan="3" class="center muted">No registrations yet.</td></tr><?php endif; ?>
            <?php foreach ($recent as $r): ?>
            <tr><td><?= e(person_name($r)) ?><br><small><?= pid($r['user_id']) ?></small></td><td><?= e($r['title']) ?></td><td><?= e(date('M d, g:i A', strtotime($r['registered_at']))) ?></td></tr>
            <?php endforeach; ?>
        </table></div>
    </div>
</div>

<div class="box">
    <div class="box-head"><h3>Workshop Attendance Summary</h3><a class="btn-grey btn-sm" href="admin.php?page=reports">Open Reports</a></div>
    <div class="scroll-x scroll"><table>
        <tr><th>Workshop</th><th class="num-col">Registered</th><th class="num-col">Attended</th><th class="num-col">Absent</th><th class="num-col">Attendance Rate</th></tr>
        <?php if (!$stats): ?><tr><td colspan="5" class="center muted">No workshops yet.</td></tr><?php endif; ?>
        <?php foreach ($stats as $w): ?>
        <tr><td><?= e($w['title']) ?> <?= badge($w['status']) ?></td><td class="num-col"><?= $w['registered'] ?></td><td class="num-col"><?= $w['attended'] ?></td>
            <td class="num-col"><?= $w['absent'] ?></td><td class="num-col"><?= pct($w['rate']) ?></td></tr>
        <?php endforeach; ?>
    </table></div>
</div>

<div class="box">
    <div class="box-head"><h3>Registration Capacity Overview</h3>
        <small class="muted"><?= $t['registered'] ?> of <?= $t['capacity'] ?> places filled · <?= $t['available'] ?> available</small></div>
    <?= bar($t['registered'], $t['capacity']) ?>
    <div class="cap-grid">
        <?php foreach ($stats as $w): if ($w['status'] === 'Cancelled') continue; ?>
        <div class="cap-item"><span><?= e($w['title']) ?></span><span class="muted"><?= $w['registered'] ?> / <?= $w['capacity'] ?></span><?= bar($w['registered'], $w['capacity']) ?></div>
        <?php endforeach; ?>
    </div>
</div>
