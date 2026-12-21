<?php
defined('APP') || exit;
$f = filters();
$c = ['Pending' => 0, 'Sending' => 0, 'Sent' => 0, 'Failed' => 0];
foreach (rows("SELECT status, COUNT(*) AS c FROM notification_logs GROUP BY status") as $r) {
    $c[$r['status']] = (int) $r['c'];
}
$to_send = $c['Pending'] + $c['Failed'] + $c['Sending'];
cards(['Total Notifications' => row("SELECT COUNT(*) AS c FROM notifications")['c'], 'Emails To Be Sent' => $to_send,
       'Pending' => $c['Pending'] + $c['Sending'], 'Sent' => $c['Sent'], 'Failed' => $c['Failed']]);

$where = [];
$p = [];
if ($f['status'] !== '') { $where[] = 'l.status = ?'; $p[] = $f['status']; }
if ($f['q'] !== '') { $where[] = "CONCAT_WS(' ', u.first_name, u.last_name, l.recipient, n.title, w.title) LIKE ?"; $p[] = '%' . $f['q'] . '%'; }
$list = rows("SELECT n.created_at, n.title, n.read_at, w.title AS workshop, CONCAT(u.first_name, ' ', u.last_name) AS name,
                     l.recipient, l.status, l.attempts, l.error, l.sent_at
              FROM notifications n
              JOIN users u ON u.id = n.user_id
              JOIN workshops w ON w.id = n.workshop_id
              LEFT JOIN notification_logs l ON l.notification_id = n.id "
             . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . " ORDER BY n.id DESC LIMIT 500", $p);
?>
<div class="box">
    <h3>Email Delivery</h3>
    <?php if (!mail_configured()): ?>
        <div class="msg-warn announce">Email is <strong>not configured</strong>. Notifications still appear in participant dashboards; emails stay Pending. See README.md.</div>
    <?php endif; ?>
    <div class="actions">
        <form method="POST" data-confirm="Send <?= $to_send ?> pending/failed email(s) now?">
            <?= csrf_field() ?><button name="send_pending" class="btn-blue">Send Pending / Retry Failed (<?= $to_send ?>)</button>
        </form>
        <form method="POST">
            <?= csrf_field() ?><input type="email" name="to" placeholder="you@gmail.com" required><button name="test_email" class="btn-blue">Send Test Email</button>
        </form>
    </div>
    <p><small>"Sent" means the mail server accepted the message; it does not prove it reached the inbox.</small></p>
</div>
<div class="box">
    <h3>Notification History</h3>
    <form class="filters" method="GET">
        <input type="hidden" name="page" value="notifications">
        <input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Search participant, email, workshop">
        <select name="status"><?php echo option('', 'All delivery statuses', $f['status']); foreach (array_keys($c) as $s) echo option($s, $s, $f['status']); ?></select>
        <button class="btn-blue">Filter</button>
    </form>
    <div class="scroll-x"><table>
        <tr><th>Created</th><th>Participant</th><th>Notice</th><th>Workshop</th><th>In-system</th><th>Email</th><th>Details</th></tr>
        <?php if (!$list): ?><tr><td colspan="7" class="center">No notifications yet.</td></tr><?php endif; ?>
        <?php foreach ($list as $n): ?>
        <tr>
            <td><?= e($n['created_at']) ?></td><td><?= e($n['name']) ?><br><small><?= e($n['recipient']) ?></small></td>
            <td><?= e($n['title']) ?></td><td><?= e($n['workshop']) ?></td>
            <td><?= $n['read_at'] ? 'Read' : 'Unread' ?></td><td><?= badge($n['status']) ?></td>
            <td><small>Attempts: <?= (int) $n['attempts'] ?><?= $n['sent_at'] ? '<br>Sent ' . e($n['sent_at']) : '' ?><?= $n['error'] ? '<br>' . e($n['error']) : '' ?></small></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
</div>
