<?php
include 'db.php';
require_role('participant');
csrf_check();
include 'portal_logic.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Participant Portal - Workshop System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="topbar">
        <div>Welcome, <strong><?= e($_SESSION['fullname']) ?></strong></div>
        <div>
            <a href="#notifications" class="bell" title="Notifications">🔔<?php if ($unread): ?><span><?= $unread ?></span><?php endif; ?></a>
            <a href="logout.php" class="btn-red">Logout</a>
        </div>
    </div>

    <h1>Workshop Registration Portal</h1>
    <p class="subtitle">Register for workshops, submit payment, and print your certificate.</p>

    <?= flash() ?>

    <?php include 'portal_view.php'; ?>
</div>
</body>
</html>
