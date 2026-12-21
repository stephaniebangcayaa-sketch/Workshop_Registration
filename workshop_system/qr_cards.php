<?php
// Printable QR cards for one workshop (one card per active registration).
include 'db.php';
require_role('admin');
$ws = row("SELECT id, title, event_date, start_time, end_time FROM workshops WHERE id = ?", [(int) ($_GET['workshop'] ?? 0)]);
if (!$ws) { die('Workshop not found.'); }
backfill_qr_codes();
$cards = rows("SELECT u.id AS user_id, u.first_name, u.middle_name, u.last_name, q.token FROM registrations r JOIN users u ON u.id = r.user_id
               JOIN qr_codes q ON q.registration_id = r.id WHERE r.workshop_id = ? AND r.status IN " . ACTIVE_SQL . " ORDER BY u.last_name, u.first_name", [$ws['id']]);
?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>QR cards - <?= e($ws['title']) ?></title>
<style>
body{font-family:system-ui,Arial,sans-serif;margin:16px;color:#111}
h1{font-size:18px;margin:0 0 4px}.bar{margin-bottom:14px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:12px}
.card{border:1px dashed #888;border-radius:8px;padding:10px;text-align:center;break-inside:avoid}
.card canvas{width:150px;height:150px}.card b{display:block;font-size:14px}.card small{display:block;color:#444;font-size:11px}
@media print{.bar button{display:none}}
</style></head><body>
<div class="bar"><h1><?= e($ws['title']) ?> — QR attendance cards</h1>
<div><?= e(schedule_text($ws['event_date'], $ws['start_time'], $ws['end_time'])) ?> · <?= count($cards) ?> participants <button onclick="window.print()">Print</button></div></div>
<div class="grid">
<?php foreach ($cards as $c): ?>
<div class="card"><canvas data-qr="<?= e($c['token']) ?>" data-size="300"></canvas><b><?= e(person_name($c)) ?></b><small><?= pid($c['user_id']) ?> · <?= e($c['token']) ?></small></div>
<?php endforeach; ?>
</div>
<script src="assets/qrcode.js"></script><script src="app.js"></script>
</body></html>
