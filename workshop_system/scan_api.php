<?php
// JSON endpoint for the Scan Attendance page (QR scan or manual check-in). Administrators only.
include 'db.php';
header('Content-Type: application/json; charset=utf-8');
if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(401);
    exit(json_encode(['result' => 'error', 'message' => 'Please sign in again.']));
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    http_response_code(400);
    exit(json_encode(['result' => 'error', 'message' => 'Invalid request.']));
}
$wid = (int) ($_POST['workshop_id'] ?? 0);
$res = ($_POST['mode'] ?? 'qr') === 'manual'
    ? manual_checkin($_POST['code'] ?? '', $wid, $_SESSION['user_id'])
    : scan_attendance($_POST['code'] ?? '', $wid, $_SESSION['user_id']);
if (!empty($res['at'])) {
    $res['time'] = date('g:i:s A', strtotime($res['at']));
}
echo json_encode($res);
