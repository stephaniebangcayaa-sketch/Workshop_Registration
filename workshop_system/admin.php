<?php
include 'db.php';
require_role('admin');
csrf_check();
define('APP', true);

// Attendance now lives inside Reports; old bookmarks and links keep working.
if (($_GET['page'] ?? '') === 'attendance' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    header('Location: admin.php?' . http_build_query(['page' => 'reports'] + $_GET));
    exit;
}

// page key => [menu label, icon]. 'mine' is the admin's own registrations, reached from the header.
$nav = ['overview' => ['Dashboard Overview', 'layout'], 'workshops' => ['Workshops', 'book'], 'participants' => ['Participants', 'users'],
        'registrations' => ['Registrations', 'clipboard'], 'scan' => ['Scan Attendance', 'qr'], 'reports' => ['Reports', 'bar-chart']];
$pages = array_map(fn($n) => $n[0], $nav) + ['mine' => 'My Registrations'];
$page = isset($pages[$_GET['page'] ?? '']) ? $_GET['page'] : 'overview';

include 'portal_logic.php';
include 'admin_actions.php';
include 'views/helpers.php';

backfill_qr_codes(); // any registration without a QR code (e.g. created by an older script) gets one
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pages[$page]) ?> - Admin - Workshop System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin">
<div class="container">
    <header class="topbar">
        <div class="topbar-left">
            <span class="avatar"><?= icon('user', 18) ?></span>
            <span class="brand">Admin Panel</span>
            <span class="sep"></span>
            <span class="who"><strong><?= e($_SESSION['fullname']) ?></strong><?php if (stripos($_SESSION['fullname'], 'administrator') === false): ?><small>System Administrator</small><?php endif; ?></span>
        </div>
        <div class="topbar-right">
            <a href="admin.php?page=mine" class="btn-grey btn-sm">My Registrations</a>
            <a href="logout.php" class="btn-navy"><?= icon('log-out') ?>Logout</a>
        </div>
    </header>

    <div class="page-head">
        <div>
            <h1>Admin Dashboard</h1>
            <p class="subtitle" style="margin:0">Manage workshops, participants, registrations, QR attendance and reports.</p>
        </div>
    </div>
    <nav class="tabs" aria-label="Admin sections">
        <?php foreach ($nav as $key => [$label, $ico]): ?>
            <a href="admin.php?page=<?= $key ?>"<?= $key === $page ? ' class="on" aria-current="page"' : '' ?>>
                <?= icon($ico) ?><?= e($label) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="flash-area"><?= flash() ?></div>

    <?php
    if ($page === 'mine') {
        include 'portal_view.php';
        echo '<script src="assets/qrcode.js"></script>';
    } else {
        include "views/$page.php";
        echo '<script src="assets/qrcode.js"></script><script src="app.js"></script>';
    }
    ?>
</div>
</body>
</html>
