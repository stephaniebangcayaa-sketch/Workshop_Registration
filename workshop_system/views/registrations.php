<?php
defined('APP') || exit;

$f = ['workshop' => (string) (int) ($_GET['workshop'] ?? 0), 'q' => trim((string) ($_GET['q'] ?? '')), 'status' => (string) ($_GET['status'] ?? '')];
if ($f['workshop'] === '0') { $f['workshop'] = ''; }
$per = 50;
$page_no = max(1, (int) ($_GET['p'] ?? 1));

$stats = workshop_stats();
$selected = null;
foreach ($stats as $w) {
    if ((string) $w['id'] === $f['workshop']) { $selected = $w; }
}
$totals = stats_total($stats);

// Registrations list (hides cancelled ones unless asked for).
$where = [];
$p = [];
if ($selected) { $where[] = 'r.workshop_id = ?'; $p[] = $selected['id']; }
if ($f['status'] === '') { $where[] = "r.status <> 'Cancelled'"; }
elseif ($f['status'] !== 'all') { $where[] = 'r.status = ?'; $p[] = $f['status']; }
if ($f['q'] !== '') {
    $where[] = "CONCAT_WS(' ', u.first_name, u.middle_name, u.last_name, CONCAT('P-', LPAD(u.id, 5, '0')), u.email, u.phone) LIKE ?";
    $p[] = '%' . $f['q'] . '%';
}
$from = "FROM registrations r JOIN users u ON u.id = r.user_id JOIN workshops w ON w.id = r.workshop_id
         LEFT JOIN attendance a ON a.registration_id = r.id LEFT JOIN qr_codes qc ON qc.registration_id = r.id
         LEFT JOIN payments pay ON pay.registration_id = r.id" . ($where ? ' WHERE ' . implode(' AND ', $where) : '');
$total = (int) row("SELECT COUNT(*) AS c $from", $p)['c'];
$list = rows("SELECT r.id AS reg_id, r.user_id, r.workshop_id, r.status, r.registered_at, u.first_name, u.middle_name, u.last_name, u.email, u.phone, u.source,
                     w.title, w.category, w.event_date, w.start_time, w.end_time, w.status AS ws_status,
                     a.status AS attendance, a.attended_at, a.method, qc.token, pay.payment_status, pay.payment_method, pay.reference_number, pay.amount
              $from ORDER BY w.event_date, w.id, u.last_name, u.first_name, r.id LIMIT $per OFFSET " . (($page_no - 1) * $per), $p);

$keep = ['page' => 'registrations', 'workshop' => $f['workshop'], 'q' => $f['q'], 'status' => $f['status']];
$open_workshops = array_filter($stats, fn($w) => in_array($w['status'], ['Upcoming', 'Ongoing', 'Rescheduled'], true));
?>
<div class="page-head">
    <div>
        <h2>Registrations</h2>
        <p>Every workshop has its own registration list and its own limit of <?= DEFAULT_CAPACITY ?> participants. Each registration has a unique participant ID and QR code.</p>
    </div>
    <div class="page-actions no-print">
        <button type="button" class="btn-blue" onclick="openModal('registerBox')"><?= icon('plus') ?>Register Participant</button>
        <button type="button" class="btn-grey" onclick="openModal('importBox')"><?= icon('upload') ?>Import Participants CSV</button>
    </div>
</div>

<?php import_report_panel('participants'); ?>

<div class="box">
    <div class="box-head">
        <h3>Workshop Capacity &amp; Registration Lists</h3>
        <small class="muted"><?= $totals['registered'] ?> registered · <?= $totals['available'] ?> slots available · <?= $totals['capacity'] ?> total capacity</small>
    </div>
    <div class="scroll-x"><table>
        <tr><th>Workshop</th><th>Status</th><th class="num-col">Registered</th><th class="num-col">Capacity</th><th class="num-col">Available</th><th>Filled</th><th></th></tr>
        <?php if (!$stats): ?><tr><td colspan="7" class="center muted">No workshops yet. Add one on the Workshops page.</td></tr><?php endif; ?>
        <?php foreach ($stats as $w): ?>
        <tr<?= $selected && $selected['id'] == $w['id'] ? ' class="row-selected"' : '' ?>>
            <td><strong><?= e($w['title']) ?></strong><br><small><?= e($w['category']) ?> · <?= e(date('M d, Y', strtotime($w['event_date']))) ?></small></td>
            <td><?= badge($w['status']) ?></td>
            <td class="num-col"><?= $w['registered'] ?></td><td class="num-col"><?= $w['capacity'] ?></td>
            <td class="num-col"><strong><?= $w['available'] ?></strong></td>
            <td><?= bar($w['registered'], $w['capacity']) ?></td>
            <td class="num-col"><a class="btn-grey btn-sm" href="admin.php?<?= e(http_build_query(['page' => 'registrations', 'workshop' => $w['id']])) ?>#list">View list</a></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
</div>

<div class="box" id="list">
    <div class="box-head">
        <h3><?= $selected ? e($selected['title']) . ' <small class="muted">· ' . $selected['registered'] . ' / ' . $selected['capacity'] . ' registered · ' . $selected['available'] . ' slots available</small>'
                          : 'All Registered Participants (' . number_format($total) . ')' ?></h3>
        <?php if ($selected): ?>
        <div class="actions no-print">
            <a class="btn-grey btn-sm" target="_blank" href="qr_cards.php?workshop=<?= (int) $selected['id'] ?>"><?= icon('qr') ?>Print QR cards</a>
            <a class="btn-grey btn-sm" href="admin.php?page=registrations#list">Show all workshops</a>
        </div>
        <?php endif; ?>
    </div>
    <form class="filters" method="GET">
        <input type="hidden" name="page" value="registrations">
        <input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Search by name, participant ID (P-00012), email or phone...">
        <select name="workshop"><?= option('', 'All workshops', $f['workshop']) ?><?php foreach (workshop_list() as $w) echo option($w['id'], $w['title'], $f['workshop']); ?></select>
        <select name="status"><?= option('', 'Active registrations', $f['status']) ?><?php foreach (['Confirmed', 'Rescheduled', 'Waitlisted', 'Cancelled'] as $s) echo option($s, $s, $f['status']); ?><?= option('all', 'All, including cancelled', $f['status']) ?></select>
        <button class="btn-blue">Filter</button><a class="btn-grey" href="admin.php?page=registrations#list">Reset</a>
    </form>

    <div class="scroll-x"><table class="reg-table">
        <tr><th>Participant ID</th><th>Participant</th><th>Workshop</th><th>Status</th><th>Attendance</th><th>QR</th><th>Payment</th><th>Actions</th></tr>
        <?php if (!$list): ?><tr><td colspan="8" class="center muted">No registrations found.</td></tr><?php endif; ?>
        <?php foreach ($list as $r):
            $id = (int) $r['reg_id'];
            $name = person_name($r);
            $real_email = substr($r['email'], -27) !== '@participants.workshop.local';
            $active = is_active_record($r);
            $can_remove = in_array($r['ws_status'], ['Upcoming', 'Ongoing', 'Rescheduled'], true) && $r['attendance'] !== 'Attended';
            $info = ['reg_id' => $id, 'user_id' => (int) $r['user_id'], 'pid' => pid($r['user_id']), 'name' => $name, 'first_name' => $r['first_name'],
                     'middle_name' => $r['middle_name'], 'last_name' => $r['last_name'], 'email' => $real_email ? $r['email'] : '', 'phone' => $r['phone'],
                     'workshop' => $r['title'], 'category' => $r['category'], 'schedule' => schedule_text($r['event_date'], $r['start_time'], $r['end_time']),
                     'status' => $r['status'], 'registered_at' => date('M d, Y g:i A', strtotime($r['registered_at'])),
                     'attendance' => $active ? att_label($r['attendance']) : '—',
                     'attendance_at' => $r['attended_at'] ? date('M d, Y g:i A', strtotime($r['attended_at'])) . ' (' . $r['method'] . ')' : '',
                     'payment' => $r['payment_status'] ? $r['payment_status'] . ($r['payment_method'] && $r['payment_method'] !== 'Pending' ? ' · ' . $r['payment_method'] : '') . ' · ₱' . number_format($r['amount'], 2) : '—',
                     'token' => $r['token'],
                     'certificate' => certificate_ready($r['status'], $r['payment_status'], $r['event_date'], $r['attendance'], $r['ws_status']) ? "certificate.php?id=$id" : ''];
        ?>
        <tr>
            <td><?= pid($r['user_id']) ?></td>
            <td><strong><?= e($name) ?></strong><?php if ($real_email || $r['phone']): ?><br><small><?= e(trim(($real_email ? $r['email'] : '') . ($real_email && $r['phone'] ? ' · ' : '') . $r['phone'])) ?></small><?php endif; ?></td>
            <td><?= e($r['title']) ?><br><small><?= e(date('M d, Y', strtotime($r['event_date']))) ?></small>
                <?php if ($r['ws_status'] === 'Cancelled'): ?><br><small class="danger">Workshop cancelled</small><?php endif; ?></td>
            <td><?= badge($r['status']) ?></td>
            <td><?= $active ? badge(att_label($r['attendance'])) : '—' ?></td>
            <td><?php if ($r['token']): ?><button type="button" class="btn-grey btn-sm" data-token="<?= e($r['token']) ?>" data-name="<?= e($name) ?>" data-pid="<?= pid($r['user_id']) ?>" data-workshop="<?= e($r['title']) ?>" onclick="showQR(this)"><?= icon('qr', 14) ?>QR</button><?php endif; ?></td>
            <td>
                <?= badge($r['payment_status'] ?? 'Unpaid') ?>
                <?php if ($r['payment_status'] === 'Pending'): ?>
                <form method="POST" class="actions" data-confirm="Change this payment?"><?= csrf_field() ?>
                    <button name="verify_pay" value="<?= $id ?>" class="btn-green btn-sm">Verify</button>
                    <button name="reject_pay" value="<?= $id ?>" class="btn-red btn-sm">Reject</button>
                </form>
                <?php elseif ($r['payment_status'] && $r['amount'] > 0): ?>
                <form method="POST" class="actions" data-confirm="Change this payment?"><?= csrf_field() ?>
                    <button name="toggle_pay" value="<?= $id ?>" class="btn-grey btn-sm">Mark <?= $r['payment_status'] === 'Paid' ? 'Unpaid' : 'Paid' ?></button>
                </form>
                <?php endif; ?>
            </td>
            <td class="row-actions">
                <button type="button" class="btn-grey btn-sm" data-info="<?= e(json_encode($info)) ?>" onclick="openView(this)">View</button>
                <button type="button" class="btn-blue btn-sm" data-info="<?= e(json_encode($info)) ?>" onclick="openEdit(this)">Edit</button>
                <?php if ($can_remove): ?>
                <form method="POST" class="inline" data-confirm="Remove <?= e($name) ?> from &quot;<?= e($r['title']) ?>&quot;? This frees the slot and deletes the QR code. It cannot be undone.">
                    <?= csrf_field() ?><button name="remove_registration" value="<?= $id ?>" class="btn-red btn-sm">Remove</button>
                </form>
                <?php else: ?>
                <button type="button" class="btn-red btn-sm" disabled title="<?= $r['attendance'] === 'Attended' ? 'Attendance was already recorded' : 'Registrations of ' . e($r['ws_status']) . ' workshops are kept for the records' ?>">Remove</button>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table></div>
    <?= pager($total, $per, $page_no, $keep) ?>
</div>

<!-- Register a participant -->
<div id="registerBox" class="modal">
    <div class="modal-content modal-wide">
        <h3>Register Participant</h3>
        <form method="POST">
            <?= csrf_field() ?>
            <label>Workshop</label>
            <select name="workshop_id" required>
                <option value="">-- Select a workshop --</option>
                <?php foreach ($open_workshops as $w): $full = $w['available'] <= 0; ?>
                    <option value="<?= $w['id'] ?>"<?= $full ? ' disabled' : '' ?><?= $selected && $selected['id'] == $w['id'] ? ' selected' : '' ?>><?= e($w['title']) ?> — <?= $full ? 'FULL' : $w['available'] . ' of ' . $w['capacity'] . ' slots available' ?></option>
                <?php endforeach; ?>
            </select>
            <div class="seg">
                <label><input type="radio" name="mode" value="new" checked onchange="regMode()"> New participant</label>
                <label><input type="radio" name="mode" value="existing" onchange="regMode()"> Existing participant</label>
            </div>
            <div id="regNew">
                <label>First Name</label><input type="text" name="first_name" maxlength="50">
                <label>Middle Name <small>(optional)</small></label><input type="text" name="middle_name" maxlength="50">
                <label>Last Name</label><input type="text" name="last_name" maxlength="50">
                <label>Email <small>(optional)</small></label><input type="email" name="email">
                <label>Phone <small>(optional)</small></label><input type="text" name="phone" placeholder="09171234567 or +639171234567" pattern="((09|\+639)[0-9]{9})?" title="Philippine mobile number starting with 09 or +63">
            </div>
            <div id="regExisting" style="display:none">
                <label>Participant <small>(type a name or ID, then pick from the list)</small></label>
                <input type="text" name="existing" list="allParticipants" placeholder="P-00012 or name" autocomplete="off">
                <datalist id="allParticipants">
                    <?php foreach (rows("SELECT id, first_name, middle_name, last_name FROM users WHERE role = 'participant' ORDER BY last_name, first_name") as $u): ?>
                        <option value="<?= pid($u['id']) ?> · <?= e(person_name($u)) ?>"></option>
                    <?php endforeach; ?>
                </datalist>
            </div>
            <p class="muted"><small>The workshop's limit is enforced and the same participant cannot be registered twice for the same workshop. A participant may join different workshops.</small></p>
            <button type="submit" name="register_participant" class="btn-green">Register &amp; Generate QR</button>
            <button type="button" class="btn-grey btn-full" onclick="closeModal('registerBox')">Close</button>
        </form>
    </div>
</div>

<!-- Import participants CSV -->
<div id="importBox" class="modal">
    <div class="modal-content modal-wide">
        <h3>Import Participants CSV</h3>
        <p class="muted"><small>Columns: <code>workshop_number, workshop_category, workshop_title, participant_number, participant_name, attendance_status</code>.
            Each row becomes a participant with a unique ID, a registration in the matching workshop (limit <?= DEFAULT_CAPACITY ?>) and a unique QR code; attendance starts as Not Yet Recorded.
            Missing workshops and categories are created. Importing the same file again never creates duplicates.</small></p>
        <form method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <label>CSV file (.csv, max 2 MB)</label>
            <input type="file" name="csv" accept=".csv,text/csv">
            <button type="submit" name="import_participants" class="btn-blue btn-full">Import uploaded file</button>
        </form>
        <?php if (is_readable(__DIR__ . '/../sample_data/workshop-participant-sample.csv')): ?>
        <form method="POST" data-confirm="Import the bundled sample file (400 demo participants)? Records that already exist are skipped.">
            <?= csrf_field() ?><input type="hidden" name="use_bundled" value="1">
            <button type="submit" name="import_participants" class="btn-grey btn-full">Import the bundled sample (400 demo participants)</button>
        </form>
        <?php endif; ?>
        <button type="button" class="btn-grey btn-full" onclick="closeModal('importBox')">Close</button>
    </div>
</div>

<!-- View details -->
<div id="viewBox" class="modal">
    <div class="modal-content modal-wide">
        <h3>Registration Details</h3>
        <div class="view-grid">
            <canvas id="viewQr" width="160" height="160" aria-label="QR code"></canvas>
            <dl id="viewList"></dl>
        </div>
        <p class="actions no-print"><a id="viewCert" class="btn-grey btn-sm" target="_blank" style="display:none">Print certificate</a>
            <button type="button" class="btn-grey btn-sm" id="viewQrBtn">Enlarge / download QR</button></p>
        <button type="button" class="btn-grey btn-full" onclick="closeModal('viewBox')">Close</button>
    </div>
</div>

<!-- Edit participant -->
<div id="editBox" class="modal">
    <div class="modal-content modal-wide">
        <h3>Edit Participant <small id="editPid" class="muted"></small></h3>
        <form method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="user_id" id="edId">
            <label>First Name</label><input type="text" name="first_name" id="edFirst" maxlength="50" required>
            <label>Middle Name <small>(optional)</small></label><input type="text" name="middle_name" id="edMiddle" maxlength="50">
            <label>Last Name</label><input type="text" name="last_name" id="edLast" maxlength="50" required>
            <label>Email <small>(optional)</small></label><input type="email" name="email" id="edEmail">
            <label>Phone <small>(optional)</small></label><input type="text" name="phone" id="edPhone" pattern="((09|\+639)[0-9]{9})?" title="Philippine mobile number starting with 09 or +63">
            <p class="muted"><small>These details belong to the participant, so they change in every workshop this person joined.</small></p>
            <button type="submit" name="edit_participant" class="btn-green">Save Changes</button>
            <button type="button" class="btn-grey btn-full" onclick="closeModal('editBox')">Close</button>
        </form>
    </div>
</div>

<!-- Shared QR modal -->
<div id="qrModal" class="modal">
    <div class="modal-content qr-modal">
        <h3 id="qrName"></h3>
        <p class="muted" id="qrMeta"></p>
        <canvas id="qrCanvas" width="320" height="320" aria-label="QR code"></canvas>
        <code id="qrToken"></code>
        <a id="qrDownload" class="btn-blue btn-full" download="qr.png">Download PNG</a>
        <button type="button" class="btn-grey btn-full" onclick="closeModal('qrModal')">Close</button>
    </div>
</div>

<script>
function regMode() {
    var existing = document.querySelector('#registerBox input[name=mode]:checked').value === 'existing';
    document.getElementById('regNew').style.display = existing ? 'none' : '';
    document.getElementById('regExisting').style.display = existing ? '' : 'none';
    document.querySelectorAll('#regNew input[name=first_name], #regNew input[name=last_name]').forEach(function (i) { i.required = !existing; });
    document.querySelector('#regExisting input').required = existing;
}
regMode();

function openView(btn) {
    var d = JSON.parse(btn.dataset.info);
    var rows = [['Participant ID', d.pid], ['Name', d.name], ['Email', d.email || '—'], ['Phone', d.phone || '—'], ['Workshop', d.workshop],
                ['Category', d.category], ['Schedule', d.schedule], ['Registration', d.status], ['Registered on', d.registered_at],
                ['Attendance', d.attendance + (d.attendance_at ? ' — ' + d.attendance_at : '')], ['Payment', d.payment], ['QR code', d.token || '—']];
    var dl = document.getElementById('viewList');
    dl.innerHTML = '';
    rows.forEach(function (r) {
        var dt = document.createElement('dt'), dd = document.createElement('dd');
        dt.textContent = r[0]; dd.textContent = r[1];
        dl.appendChild(dt); dl.appendChild(dd);
    });
    var c = document.getElementById('viewQr');
    if (d.token) { drawQR(c, d.token, 160); }
    c.style.display = d.token ? '' : 'none';
    var cert = document.getElementById('viewCert');
    cert.style.display = d.certificate ? '' : 'none';
    cert.href = d.certificate || '#';
    var qb = document.getElementById('viewQrBtn');
    qb.style.display = d.token ? '' : 'none';
    qb.onclick = function () {
        showQR({dataset: {token: d.token, name: d.name, pid: d.pid, workshop: d.workshop}});
    };
    openModal('viewBox');
}

function openEdit(btn) {
    var d = JSON.parse(btn.dataset.info);
    document.getElementById('edId').value = d.user_id;
    document.getElementById('editPid').textContent = d.pid;
    document.getElementById('edFirst').value = d.first_name || '';
    document.getElementById('edMiddle').value = d.middle_name || '';
    document.getElementById('edLast').value = d.last_name || '';
    document.getElementById('edEmail').value = d.email || '';
    document.getElementById('edPhone').value = d.phone || '';
    openModal('editBox');
}
</script>
