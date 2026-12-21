<?php
defined('APP') || exit;
$f = filters();
$records = fetch_records($f);
?>
<div class="box">
    <div class="box-head"><h3>Participant Registrations (<?= count($records) ?>)</h3></div>
    <?php filter_form('registrations', $f, ['Confirmed', 'Rescheduled', 'Cancelled', 'Waitlisted']); ?>
    <div class="scroll-x"><table>
        <tr><th>Participant</th><th>Workshop</th><th>Registration</th><th>Payment</th><th>Certificate</th><th>Manage Registration</th></tr>
        <?php if (!$records): ?><tr><td colspan="6" class="center muted">No registrations found.</td></tr><?php endif; ?>
        <?php foreach ($records as $r): $id = (int) $r['reg_id']; ?>
        <tr>
            <td><strong><?= e(full_name($r['first_name'], $r['middle_name'], $r['last_name'])) ?></strong><br><small><?= sprintf('P-%05d', $r['user_id']) ?> · <?= e($r['email']) ?><br><?= e($r['phone']) ?></small></td>
            <td><?= e($r['title']) ?><br><small><?= e($r['event_date']) ?> · Registered <?= e(substr($r['registered_at'], 0, 10)) ?></small>
                <?php if ($r['ws_status'] === 'Cancelled'): ?><br><small class="danger">Workshop cancelled</small><?php endif; ?></td>
            <td><?= badge($r['status']) ?><?php if ($r['cancel_reason']): ?><br><small><?= e($r['cancel_reason']) ?><br><?= e($r['cancelled_at']) ?></small><?php endif; ?>
                <br><small>Attendance: <?= e(is_active_record($r) ? ($r['attendance'] ?: 'Not marked') : '—') ?></small></td>
            <td>
                <?= badge($r['payment_status']) ?>
                <?php if ($r['reference_number']): ?><br><small><?= e($r['payment_method']) ?> - <?= e($r['reference_number']) ?></small><?php endif; ?>
                <form method="POST" class="actions" data-confirm="Change this payment?">
                    <?= csrf_field() ?>
                    <?php if ($r['payment_status'] === 'Pending'): ?>
                        <button name="verify_pay" value="<?= $id ?>" class="btn-green btn-sm">Verify</button>
                        <button name="reject_pay" value="<?= $id ?>" class="btn-red btn-sm">Reject</button>
                    <?php elseif ($r['payment_status']): ?>
                        <button name="toggle_pay" value="<?= $id ?>" class="btn-grey btn-sm">Mark <?= $r['payment_status'] === 'Paid' ? 'Unpaid' : 'Paid' ?></button>
                    <?php endif; ?>
                </form>
            </td>
            <td><?php if (certificate_ready($r['status'], $r['payment_status'], $r['event_date'], $r['attendance'], $r['ws_status'])): ?>
                <a href="certificate.php?id=<?= $id ?>" target="_blank" class="btn-grey btn-sm">Print</a>
                <?php else: ?><small class="muted">Locked</small><?php endif; ?></td>
            <td class="manage">
                <?php $can_edit = $r['ws_status'] !== 'Cancelled'; $can_cancel = $r['status'] !== 'Cancelled'; ?>
                <?php if ($can_edit): ?>
                <form method="POST" class="actions" data-confirm="Update this participant's registration status?">
                    <?= csrf_field() ?><input type="hidden" name="reg_id" value="<?= $id ?>">
                    <select name="reg_status"><?php foreach (ACTIVE_STATUSES as $s) echo option($s, $s, $r['status']); ?></select>
                    <input type="text" name="reason" placeholder="Note (optional)" maxlength="500">
                    <button class="btn-blue btn-sm">Save</button>
                </form>
                <?php endif; ?>
                <?php if ($can_cancel): ?>
                <form method="POST" class="actions" data-confirm="Cancel ONLY this participant's registration? The workshop stays as it is.">
                    <?= csrf_field() ?><input type="hidden" name="cancel_reg" value="<?= $id ?>">
                    <input type="text" name="reason" placeholder="Reason (required)" maxlength="500" required>
                    <button class="btn-red btn-sm">Cancel Registration</button>
                </form>
                <?php endif; ?>
                <?php if (!$can_edit && !$can_cancel): ?>—<?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table></div>
</div>
