    <?php foreach ($my_notifications as $n):
        if ($n['read_at'] !== null || !in_array($n['type'], ['workshop_cancelled', 'workshop_rescheduled'], true)) continue; ?>
        <div class="announce <?= $n['type'] === 'workshop_cancelled' ? 'msg-error' : 'msg-warn' ?>">
            <strong><?= e($n['title']) ?></strong><br><?= nl2br(e($n['message'])) ?>
        </div>
    <?php endforeach; ?>

    <div class="box">
        <h3>Register for a Workshop</h3>
        <form method="POST">
            <?= csrf_field() ?>
            <label>Choose Workshop</label>
            <select name="workshop_id" required>
                <option value="">-- Select a Workshop --</option>
                <?php foreach ($catalog as $w):
                    if (!is_open($w)) continue;
                    $open  = $w['max_slots'] - $w['taken'];
                    $price = $w['fee'] > 0 ? "₱" . number_format($w['fee'], 2) : "FREE";
                    $slots = $open > 0 ? "$open slots left" : "Full - waitlist";
                ?>
                    <option value="<?= $w['id'] ?>"><?= e($w['title']) ?> - <?= e($w['event_date']) ?> (<?= $price ?> - <?= $slots ?>)</option>
                <?php endforeach; ?>
            </select>
            <button type="submit" name="register_workshop" class="btn-green">Confirm Registration</button>
        </form>
    </div>

    <div class="box">
        <h3>My Registrations</h3>
        <div class="scroll-x">
        <table>
            <tr><th>Workshop</th><th>Schedule &amp; Venue</th><th>My Status</th><th>Attendance</th><th>Payment</th><th>Certificate</th><th>Action</th></tr>
            <?php if (!$my_regs): ?>
                <tr><td colspan="7" class="center">No registrations yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($my_regs as $r):
                $active = in_array($r['status'], ACTIVE_STATUSES, true) && $r['ws_status'] !== 'Cancelled'; ?>
            <tr>
                <td><strong><?= e($r['title']) ?></strong><br><small>Fee: ₱<?= number_format($r['fee'], 2) ?></small><br>Workshop: <?= badge($r['ws_status']) ?></td>
                <td>
                    <?= e(schedule_text($r['event_date'], $r['start_time'], $r['end_time'])) ?><br>
                    <small><?= e(venue_text($r)) ?></small>
                    <?php if ($r['old_date']): ?><br><small class="muted">Previously: <s><?= e(schedule_text($r['old_date'], $r['old_start'], $r['old_end'])) ?></s></small><?php endif; ?>
                </td>
                <td>
                    <?= badge($r['status']) ?>
                    <?php if ($r['status'] === 'Cancelled' && $r['reg_reason']): ?><br><small><?= e($r['reg_reason']) ?></small><?php endif; ?>
                    <?php if ($r['ws_status'] === 'Cancelled'): ?><br><small class="danger">The whole workshop was cancelled: <?= e($r['ws_reason']) ?></small><?php endif; ?>
                </td>
                <td><?= $active ? badge(att_label($r['attendance'])) : '—' ?>
                    <?php if ($active && $r['token']): ?><br><button type="button" class="btn-grey btn-sm" data-token="<?= e($r['token']) ?>" data-name="<?= e($_SESSION['fullname']) ?>" data-pid="<?= pid($user_id) ?>" data-workshop="<?= e($r['title']) ?>" onclick="showQR(this)">My QR code</button><?php endif; ?></td>
                <td>
                    <?php if ($r['payment_status'] === 'Paid'): ?>
                        <?= badge('Paid') ?><br><small><?= e($r['payment_method']) ?> (<?= e($r['reference_number']) ?>)</small>
                        <?php if (!$active): ?><br><small>Contact the secretariat about your payment.</small><?php endif; ?>
                    <?php elseif (!$active): ?>
                        <?= $r['status'] === 'Waitlisted' && $r['ws_status'] !== 'Cancelled' ? '<small>Opens once a slot is available</small>' : '—' ?>
                    <?php elseif ($r['payment_status'] === 'Pending'): ?>
                        <?= badge('Pending') ?><br><small><?= e($r['payment_method']) ?> (<?= e($r['reference_number']) ?>)<br>Waiting for the admin to verify your payment</small>
                    <?php else: ?>
                        <?= badge('Unpaid') ?><br>
                        <button type="button" class="btn-blue btn-sm" data-id="<?= $r['reg_id'] ?>" data-title="<?= e($r['title']) ?>" data-amount="<?= number_format($r['fee'], 2) ?>" onclick="openPayBox(this)">Pay Now</button>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (certificate_ready($r['status'], $r['payment_status'], $r['event_date'], $r['attendance'], $r['ws_status'])): ?>
                        <a href="certificate.php?id=<?= $r['reg_id'] ?>" target="_blank" class="btn-blue btn-sm">View Certificate</a>
                    <?php elseif ($active && $r['payment_status'] === 'Paid'): ?>
                        <small>Available once attendance is verified</small>
                    <?php else: ?>
                        <small>Not available</small>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($r['status'] !== 'Cancelled' && !in_array($r['ws_status'], ['Cancelled', 'Completed'], true)): ?>
                        <form method="POST" class="inline" onsubmit="return confirm('Cancel your registration? Only your own registration is affected.');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="cancel_id" value="<?= $r['reg_id'] ?>">
                            <button type="submit" class="btn-red btn-sm">Cancel Registration</button>
                        </form>
                    <?php else: ?>—<?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        </div>
    </div>

    <div class="box" id="notifications">
        <div class="roster-head">
            <h3 style="margin:0;">🔔 Notifications (<?= $unread ?> unread)</h3>
            <?php if ($unread): ?>
                <form method="POST" class="inline"><?= csrf_field() ?><button type="submit" name="read_all" class="btn-blue btn-sm">Mark all as read</button></form>
            <?php endif; ?>
        </div>
        <?php if (!$my_notifications): ?><p class="center">No notifications yet.</p><?php endif; ?>
        <div class="scroll">
        <?php foreach ($my_notifications as $n): ?>
            <div class="note <?= $n['read_at'] === null ? 'unread' : '' ?>">
                <details>
                    <summary><strong><?= e($n['title']) ?></strong> <small class="muted"><?= e(date('M d, Y g:i A', strtotime($n['created_at']))) ?></small></summary>
                    <p><?= nl2br(e($n['message'])) ?></p>
                </details>
                <?php if ($n['read_at'] === null): ?>
                    <form method="POST" class="inline"><?= csrf_field() ?>
                        <button type="submit" name="read_notification" value="<?= $n['id'] ?>" class="btn-blue btn-sm">Mark as read</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        </div>
    </div>

    <div class="box">
        <h3>Available Workshops</h3>
        <input type="text" data-filter="#catalogTable" placeholder="Search title, category, facilitator, status...">
        <div class="scroll scroll-x">
        <table id="catalogTable">
            <tr><th>Title</th><th>Facilitator</th><th>Venue</th><th>Schedule</th><th>Status</th><th>Fee</th><th>Slots left</th></tr>
            <?php foreach ($catalog as $w): ?>
            <tr>
                <td><details><summary><strong><?= e($w['title']) ?></strong></summary><small><?= e($w['category']) ?> - <?= e($w['description']) ?></small></details></td>
                <td><?= e($w['instructor']) ?></td>
                <td><?= e($w['venue_name']) ?><br><small><?= e($w['building']) ?>, <?= e($w['floor']) ?>, <?= e($w['room']) ?></small></td>
                <td><?= e(schedule_text($w['event_date'], $w['start_time'], $w['end_time'])) ?></td>
                <td><?= badge($w['status']) ?></td>
                <td><?= $w['fee'] > 0 ? "₱" . number_format($w['fee'], 2) : "FREE" ?></td>
                <td><?= is_open($w) ? max(0, $w['max_slots'] - $w['taken']) . ' / ' . (int) $w['max_slots'] : 'Closed' ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        </div>
    </div>

    <div class="box">
        <h3>My Information</h3>
        <form method="POST">
            <?= csrf_field() ?>
            <div class="two-col">
                <div>
                    <label>First Name</label><input type="text" name="first_name" maxlength="50" value="<?= e($me['first_name']) ?>" required>
                    <label>Middle Name <small>(optional)</small></label><input type="text" name="middle_name" maxlength="50" value="<?= e($me['middle_name']) ?>">
                    <label>Last Name</label><input type="text" name="last_name" maxlength="50" value="<?= e($me['last_name']) ?>" required>
                </div>
                <div>
                    <label>Email</label><input type="email" name="email" value="<?= e($me['email']) ?>" required>
                    <label>Phone Number</label><input type="text" name="phone" value="<?= e($me['phone']) ?>" required>
                    <button type="submit" name="update_profile" class="btn-green" style="margin-top:19px;">Update My Information</button>
                </div>
            </div>
        </form>
    </div>
<div id="payBox" class="modal">
    <div class="modal-content">
        <h3>Pay Workshop Fee</h3>
        <p>Workshop: <strong id="payTitle"></strong></p>
        <p>Amount to Pay: <strong>₱<span id="payAmount"></span></strong></p>

        <form method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="reg_id" id="payRegId">

            <label>Payment Method</label>
            <select name="payment_method" id="payMethod" onchange="showPaymentInfo()" required>
                <option value="GCash">GCash</option>
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="Cash">Cash (On-Site)</option>
            </select>

            <div id="payDetails" class="msg-success pay-details"></div>

            <label>Reference / Receipt Number</label>
            <input type="text" name="reference_number" placeholder="Enter reference or OR number" required>

            <button type="submit" name="submit_payment" class="btn-green">Submit Payment</button>
            <button type="button" class="btn-red btn-full" onclick="closePayBox()">Close</button>
        </form>
    </div>
</div>

<script>
var paymentInfo = {
    'GCash': "<strong>Send GCash Payment to:</strong><br>Account Name: Workshop Secretariat<br>GCash Number: <strong>0917-555-0199</strong>",
    'Bank Transfer': "<strong>Deposit / Transfer to:</strong><br>Bank: BDO Unibank<br>Account Name: Workshop Secretariat<br>Account Number: <strong>0045-8821-9012</strong>",
    'Cash': "<strong>Pay in Person at:</strong><br>Cashier / Registrar Window<br>Admin Building, Ground Floor (Mon–Fri, 8:00 AM – 5:00 PM)"
};

function openPayBox(btn) {
    document.getElementById('payRegId').value = btn.dataset.id;
    document.getElementById('payTitle').innerText = btn.dataset.title;
    document.getElementById('payAmount').innerText = btn.dataset.amount;
    document.getElementById('payMethod').value = 'GCash';
    showPaymentInfo();
    document.getElementById('payBox').style.display = 'flex';
}

function closePayBox() {
    document.getElementById('payBox').style.display = 'none';
}

function showPaymentInfo() {
    document.getElementById('payDetails').innerHTML = paymentInfo[document.getElementById('payMethod').value];
}
</script>
<div id="qrModal" class="modal"><div class="modal-content qr-modal"><h3 id="qrName"></h3><p class="muted" id="qrMeta"></p>
    <canvas id="qrCanvas" width="320" height="320" aria-label="QR code"></canvas><code id="qrToken"></code>
    <a id="qrDownload" class="btn-blue btn-full" download="qr.png">Download PNG</a><button type="button" class="btn-grey btn-full" onclick="closeModal('qrModal')">Close</button></div></div>
<script src="assets/qrcode.js"></script>
<script src="app.js"></script>
