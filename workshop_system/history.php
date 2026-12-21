<?php
defined('APP') || exit;
$list = rows("SELECT h.*, w.title, v1.venue_name AS old_venue, v2.venue_name AS new_venue, CONCAT(u.first_name, ' ', u.last_name) AS actor
              FROM workshop_schedule_history h
              JOIN workshops w ON w.id = h.workshop_id
              JOIN venues v1 ON v1.id = h.old_venue_id
              JOIN venues v2 ON v2.id = h.new_venue_id
              JOIN users u ON u.id = h.changed_by
              ORDER BY h.id DESC");
?>
<div class="box">
    <div class="box-head"><h3>Workshop Schedule History</h3></div>
    <input type="text" data-filter="#schedTable" placeholder="Search workshops, venues, or reasons...">
    <div class="scroll-x"><table id="schedTable">
        <tr><th>Changed</th><th>Workshop</th><th>Previous Schedule</th><th>New Schedule</th><th>Reason</th><th>By</th></tr>
        <?php if (!$list): ?><tr><td colspan="6" class="center">No schedule changes yet.</td></tr><?php endif; ?>
        <?php foreach ($list as $h): ?>
        <tr>
            <td><?= e($h['changed_at']) ?></td>
            <td><a href="admin.php?page=workshops&view=<?= $h['workshop_id'] ?>"><?= e($h['title']) ?></a></td>
            <td><?= e(schedule_text($h['old_date'], $h['old_start'], $h['old_end'])) ?><br><small><?= e($h['old_venue']) ?></small></td>
            <td><?= e(schedule_text($h['new_date'], $h['new_start'], $h['new_end'])) ?><br><small><?= e($h['new_venue']) ?></small></td>
            <td><?= e($h['reason']) ?></td><td><?= e($h['actor']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
</div>
<div class="box"><h3>All Status Changes (latest 200)</h3><?php history_table('', []); ?></div>
