<?php
defined('APP') || exit;
$venues = rows("SELECT * FROM venues ORDER BY venue_name");
$venue_options = function ($selected) use ($venues) {
    foreach ($venues as $v) {
        echo option($v['id'], venue_text($v), $selected);
    }
};
// Fields shared by the add and edit forms.
$detail_fields = function ($w) { ?>
    <label>Workshop Title</label><input type="text" name="title" value="<?= e($w['title'] ?? '') ?>" required>
    <label>Category</label><select name="category_id" required><option value="">-- Select a category --</option><?php foreach (category_list() as $c) echo option($c['id'], $c['name'], $w['category_id'] ?? ''); ?></select>
    <label>Facilitator / Speaker</label><input type="text" name="instructor" value="<?= e($w['instructor'] ?? '') ?>" required>
    <label>Description</label><textarea name="description" rows="3" required><?= e($w['description'] ?? '') ?></textarea>
    <label>Fee (0 for Free)</label><input type="number" step="0.01" min="0" name="fee" value="<?= e($w['fee'] ?? 0) ?>" required>
    <label>Maximum Participant Capacity <small>(per workshop, default <?= DEFAULT_CAPACITY ?>)</small></label><input type="number" min="1" name="max_slots" value="<?= e($w['max_slots'] ?? DEFAULT_CAPACITY) ?>" required>
<?php };

$view = (int) ($_GET['view'] ?? 0);
$w = $view ? row("SELECT w.*, v.venue_name, v.building, v.floor, v.room, CONCAT(u.first_name, ' ', u.last_name) AS canceller
                  FROM workshops w JOIN venues v ON v.id = w.venue_id LEFT JOIN users u ON u.id = w.cancelled_by WHERE w.id = ?", [$view]) : null;

if ($w):
    $records = fetch_records(['workshop' => (string) $view] + array_fill_keys(['q', 'from', 'to', 'status'], ''));
    $affected = count(affected_registrations($view));
    $taken = slots_taken($view);
    $changeable = !in_array($w['status'], ['Cancelled', 'Completed'], true);
?>
<div class="box">
    <p class="no-print"><a href="admin.php?page=workshops">← All workshops</a></p>
    <h3>#<?= $w['id'] ?> <?= e($w['title']) ?> <?= badge($w['status']) ?></h3>
    <p><?= e($w['description']) ?></p>
    <p><strong>Category:</strong> <?= e($w['category']) ?><br>
       <strong>Schedule:</strong> <?= e(schedule_text($w['event_date'], $w['start_time'], $w['end_time'])) ?><br>
       <strong>Venue:</strong> <?= e(venue_text($w)) ?><br>
       <strong>Facilitator:</strong> <?= e($w['instructor']) ?><br>
       <strong>Slots taken:</strong> <?= $taken ?> / <?= (int) $w['max_slots'] ?> (<?= max(0, (int) $w['max_slots'] - $taken) ?> available)<br>
       <strong>Attendance:</strong> <?= badge(attendance_state($w)) ?></p>
    <?php if ($w['status'] === 'Cancelled'): ?>
        <div class="msg-error">Workshop cancelled on <?= e($w['cancelled_at']) ?> by <?= e($w['canceller']) ?>. Reason: <?= e($w['cancel_reason']) ?></div>
    <?php endif; ?>
    <div class="actions no-print">
        <?php if ($w['status'] !== 'Cancelled'): ?>
        <form method="POST" data-confirm="Change the workshop status?">
            <?= csrf_field() ?><input type="hidden" name="workshop_id" value="<?= $view ?>">
            <select name="ws_status"><?php foreach (['Upcoming', 'Ongoing', 'Completed'] as $s) echo option($s, $s, $w['status']); ?></select>
            <button class="btn-blue">Change Status</button>
        </form>
        <?php endif; ?>
        <?= finalize_controls($w) ?>
        <button type="button" class="btn-grey" onclick="window.print()">Print</button>
        <a class="btn-grey" href="admin.php?page=reports&workshop=<?= $view ?>">Workshop Report</a>
    </div>
</div>

<div class="two-col no-print">
    <div class="box">
        <h3>Edit Information</h3>
        <form method="POST">
            <?= csrf_field() ?><input type="hidden" name="workshop_id" value="<?= $view ?>">
            <?php $detail_fields($w); ?>
            <button type="submit" name="edit_workshop" class="btn-green">Save Changes</button>
        </form>
    </div>
    <div>
    <?php if ($changeable): ?>
        <div class="box">
            <h3>Reschedule Workshop</h3>
            <form method="POST" data-confirm="Reschedule this workshop? <?= $affected ?> registered participant(s) will be notified.">
                <?= csrf_field() ?><input type="hidden" name="workshop_id" value="<?= $view ?>">
                <label>New Date</label><input type="date" name="event_date" value="<?= e($w['event_date']) ?>" required>
                <label>Start Time</label><input type="time" name="start_time" value="<?= e(substr($w['start_time'], 0, 5)) ?>" required>
                <label>End Time</label><input type="time" name="end_time" value="<?= e(substr($w['end_time'], 0, 5)) ?>" required>
                <label>Venue</label><select name="venue_id"><?php $venue_options($w['venue_id']); ?></select>
                <label>Reason <small>(optional, included in the notice)</small></label><input type="text" name="reason" maxlength="500">
                <button type="submit" name="reschedule_workshop" class="btn-orange btn-full">Confirm Reschedule</button>
            </form>
        </div>
        <div class="box">
            <h3 class="danger">Cancel Entire Workshop</h3>
            <p><small><?= $affected ?> registered participant(s) will be notified. Their records are kept. This cannot be undone.</small></p>
            <form method="POST" data-confirm="CANCEL THE ENTIRE WORKSHOP and notify <?= $affected ?> participant(s)? This cannot be undone.">
                <?= csrf_field() ?><input type="hidden" name="workshop_id" value="<?= $view ?>">
                <label>Cancellation Reason (required)</label><input type="text" name="reason" maxlength="500" required>
                <button type="submit" name="cancel_workshop" class="btn-red btn-full">Cancel Entire Workshop</button>
            </form>
        </div>
    <?php endif; ?>
    </div>
</div>

<div class="box">
    <div class="box-head"><h3>Registered Participants (<?= count($records) ?> records)</h3></div>
    <input type="text" class="no-print" data-filter="#wsPeople" placeholder="Search participants in this workshop...">
    <div class="scroll-x"><table id="wsPeople">
        <tr><th>ID</th><th>Participant</th><th>Email</th><th>Phone</th><th>Registration</th><th>Attendance</th><th>Payment</th></tr>
        <?php if (!$records): ?><tr><td colspan="7" class="center">No participants registered yet.</td></tr><?php endif; ?>
        <?php foreach ($records as $r): ?>
        <tr>
            <td><?= sprintf('P-%05d', $r['user_id']) ?></td>
            <td><?= e(full_name($r['first_name'], $r['middle_name'], $r['last_name'])) ?></td>
            <td><?= e($r['email']) ?></td><td><?= e($r['phone']) ?></td>
            <td><?= badge($r['status']) ?></td>
            <td><?= is_active_record($r) ? badge(att_label($r['attendance'])) : '—' ?></td>
            <td><?= badge($r['payment_status']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
</div>
<div class="box"><h3>Status Change History</h3><?php history_table('WHERE h.workshop_id = ?', [$view]); ?></div>

<?php else:
    $f = filters();
    $where = [];
    $p = [];
    if ($f['q'] !== '') { $where[] = "CONCAT_WS(' ', w.title, w.category, w.instructor, w.description, v.venue_name) LIKE ?"; $p[] = '%' . $f['q'] . '%'; }
    if ($f['status'] !== '') { $where[] = 'w.status = ?'; $p[] = $f['status']; }
    if ($f['category'] !== '') { $where[] = 'w.category_id = ?'; $p[] = $f['category']; }
    if ($f['from'] !== '') { $where[] = 'w.event_date >= ?'; $p[] = $f['from']; }
    if ($f['to'] !== '') { $where[] = 'w.event_date <= ?'; $p[] = $f['to']; }
    $list = rows("SELECT w.*, v.venue_name, (SELECT COUNT(*) FROM registrations r WHERE r.workshop_id = w.id AND r.status IN " . ACTIVE_SQL . ") AS taken
                  FROM workshops w JOIN venues v ON v.id = w.venue_id " . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . " ORDER BY w.event_date DESC", $p);
?>
<div class="box">
    <div class="box-head"><h3>Workshops (<?= count($list) ?>)</h3></div>
    <form class="filters" method="GET">
        <input type="hidden" name="page" value="workshops">
        <input type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Search workshops by title, facilitator or venue...">
        <select name="status"><?php echo option('', 'All statuses', $f['status']); foreach (array_keys(workshop_counts()) as $s) echo option($s, $s, $f['status']); ?></select>
        <select name="category"><?php echo option('', 'All categories', $f['category']); foreach (category_list() as $c) echo option($c['id'], $c['name'], $f['category']); ?></select>
        <input type="date" name="from" value="<?= e($f['from']) ?>"><input type="date" name="to" value="<?= e($f['to']) ?>">
        <button class="btn-blue">Filter</button><a class="btn-grey" href="admin.php?page=workshops">Reset</a>
    </form>
    <div class="scroll-x"><table>
        <tr><th>ID</th><th>Title</th><th>Category</th><th>Schedule</th><th>Venue</th><th>Facilitator</th><th>Registered</th><th>Status</th><th>Action</th></tr>
        <?php if (!$list): ?><tr><td colspan="9" class="center">No workshops found.</td></tr><?php endif; ?>
        <?php foreach ($list as $x): ?>
        <tr>
            <td><?= $x['id'] ?></td><td><strong><?= e($x['title']) ?></strong></td><td><?= e($x['category']) ?></td>
            <td><?= e(schedule_text($x['event_date'], $x['start_time'], $x['end_time'])) ?></td>
            <td><?= e($x['venue_name']) ?></td><td><?= e($x['instructor']) ?></td>
            <td><?= (int) $x['taken'] ?> / <?= (int) $x['max_slots'] ?></td><td><?= badge($x['status']) ?></td>
            <td><a class="btn-grey btn-sm" href="admin.php?page=workshops&view=<?= $x['id'] ?>">View / Manage</a></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
</div>

<div class="two-col">
    <div class="box">
        <h3>Add New Workshop</h3>
        <form method="POST">
            <?= csrf_field() ?>
            <?php $detail_fields([]); ?>
            <label>Venue</label><select name="venue_id" required><?php $venue_options(''); ?></select>
            <label>Date</label><input type="date" name="event_date" min="<?= date('Y-m-d') ?>" required>
            <label>Start Time</label><input type="time" name="start_time" value="09:00" required>
            <label>End Time</label><input type="time" name="end_time" value="17:00" required>
            <button type="submit" name="add_workshop" class="btn-green">Save Workshop</button>
        </form>
    </div>
    <div class="box">
        <h3>Add New Category</h3>
        <form method="POST">
            <?= csrf_field() ?>
            <label>Category Name</label><input type="text" name="category_name" maxlength="80" required>
            <label>Area <small>(optional)</small></label>
            <select name="category_area"><option value="">—</option><?php foreach (['Lifestyle', 'Cooking', 'Business', 'Family', 'Health'] as $a) echo '<option>' . $a . '</option>'; ?></select>
            <button type="submit" name="add_category" class="btn-blue btn-full">Save Category</button>
        </form>
    </div>
    <div class="box">
        <h3>Add New Venue</h3>
        <form method="POST">
            <?= csrf_field() ?>
            <label>Venue Name</label><input type="text" name="venue_name" required>
            <label>Building</label><input type="text" name="building" required>
            <label>Floor</label><input type="text" name="floor" required>
            <label>Room</label><input type="text" name="room" required>
            <label>Capacity</label><input type="number" min="1" name="capacity" value="50" required>
            <button type="submit" name="add_venue" class="btn-blue btn-full">Save Venue</button>
        </form>
    </div>
</div>
<?php endif; ?>
