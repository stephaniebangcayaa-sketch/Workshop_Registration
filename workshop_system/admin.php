<?php
include 'db.php';
require_role('admin');
csrf_check();
define('APP', true);

$pages = ['overview' => 'Dashboard Overview', 'workshops' => 'Workshops', 'participants' => 'Participants',
          'registrations' => 'Registrations', 'attendance' => 'Attendance', 'reports' => 'Reports & Analytics',
          'notifications' => 'Notifications', 'history' => 'Schedule History', 'mine' => 'My Registrations'];
$page = isset($pages[$_GET['page'] ?? '']) ? $_GET['page'] : 'overview';

include 'portal_logic.php';
include 'admin_actions.php';
include 'views/helpers.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pages[$page]) ?> - Admin - Workshop System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin">
<div class="container">
    <div class="topbar">
        <div>Admin Panel: <strong><?= e($_SESSION['fullname']) ?></strong></div>
        <a href="logout.php" class="btn-red">Logout</a>
    </div>

    <h1>Admin Dashboard</h1>
    <p class="subtitle">Manage workshops, participants, registrations, attendance, reports and notifications.</p>
    <div class="tabs">
        <?php foreach ($pages as $key => $label): ?>
            <a href="admin.php?page=<?= $key ?>" class="<?= $key === $page ? 'on' : '' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>

    <?= flash() ?>

    <?php
    if ($page === 'mine') {
        include 'portal_view.php';
    } else {
        include "views/$page.php";
        echo '<script src="app.js"></script>';
    }
    ?>
</div>
</body>
</html>
