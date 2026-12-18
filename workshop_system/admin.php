<?php
include 'db.php';
require_role('admin');
csrf_check();
include 'portal_logic.php';

if (isset($_POST['add_participant'])) {
    $first    = trim($_POST['first_name']);
    $middle   = trim($_POST['middle_name']);
    $last     = trim($_POST['last_name']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'];

    if ($name_error = check_name_parts($first, $middle, $last)) {
        redirect("admin.php", $name_error, "error");
    }
    if ($username === "" || $phone === "") {
        redirect("admin.php", "Please fill in all participant fields.", "error");
    }
    if (!valid_email($email)) {
        redirect("admin.php", "Please enter a real email address (Gmail, Yahoo or an institutional domain).", "error");
    }
    $phone = normalize_ph_phone($phone);
    if ($phone === null) {
        redirect("admin.php", "Phone must be a Philippine mobile number starting with 09 or +63.", "error");
    }
    if (strlen($password) < 6) {
        redirect("admin.php", "Password must be at least 6 characters.", "error");
    }
    if (row("SELECT id FROM users WHERE username = ? OR email = ?", [$username, $email])) {
        redirect("admin.php", "Username or Email is already taken.", "error");
    }

    create_participant($username, $password, $first, $middle, $last, $email, $phone);
    redirect("admin.php", "Participant \"" . full_name($first, $middle, $last) . "\" added successfully.");
}

if (isset($_POST['toggle_attend'])) {
    $reg_id = (int) $_POST['toggle_attend'];
    $reg = row("SELECT r.status, r.attended, w.event_date
                FROM registrations r JOIN workshops w ON w.id = r.workshop_id
                WHERE r.id = ?", [$reg_id]);

    if (!$reg || $reg['status'] !== 'Registered') {
        redirect("admin.php", "Only active registrations can be verified.", "error");
    }
    if ($reg['event_date'] > date('Y-m-d')) {
        redirect("admin.php", "Attendance can only be verified on or after the workshop date (" . $reg['event_date'] . ").", "error");
    }

    q("UPDATE registrations SET attended = ? WHERE id = ?", [$reg['attended'] ? 0 : 1, $reg_id]);
    redirect("admin.php", $reg['attended'] ? "Attendance verification removed." : "Attendance verified. Certificate is now available.");
}

if (isset($_POST['add_venue'])) {
    $venue_name = trim($_POST['venue_name']);
    $building   = trim($_POST['building']);
    $floor      = trim($_POST['floor']);
    $room       = trim($_POST['room']);

    if ($venue_name === "" || $building === "" || $floor === "" || $room === "") {
        redirect("admin.php", "Please fill in the venue name, building, floor and room.", "error");
    }

    q("INSERT INTO venues (venue_name, building, floor, room, capacity) VALUES (?, ?, ?, ?, ?)",
      [$venue_name, $building, $floor, $room, max(1, (int) $_POST['capacity'])]);
    redirect("admin.php", "Venue added successfully.");
}

if (isset($_POST['add_workshop'])) {
    q("INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, fee, max_slots)
       VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
      [(int) $_POST['venue_id'], trim($_POST['title']), trim($_POST['category']), trim($_POST['instructor']),
       trim($_POST['description']), $_POST['event_date'], max(0, (float) $_POST['fee']), max(1, (int) $_POST['max_slots'])]);
    redirect("admin.php", "Workshop added successfully.");
}

if (isset($_POST['del_workshop'])) {
    $id = (int) $_POST['del_workshop'];
    q("DELETE p FROM payments p JOIN registrations r ON r.id = p.registration_id WHERE r.workshop_id = ?", [$id]);
    q("DELETE FROM registrations WHERE workshop_id = ?", [$id]);
    q("DELETE FROM workshops WHERE id = ?", [$id]);
    redirect("admin.php", "Workshop deleted.");
}

// Admin recorded a payment directly (e.g. cash at the window) or reverts one back to Unpaid.
if (isset($_POST['toggle_pay'])) {
    $reg_id  = (int) $_POST['toggle_pay'];
    $payment = row("SELECT payment_status FROM payments WHERE registration_id = ?", [$reg_id]);

    if ($payment && $payment['payment_status'] === 'Unpaid') {
        q("UPDATE payments SET payment_status = 'Paid', payment_method = 'Cash', reference_number = ?, payment_date = NOW()
           WHERE registration_id = ?", ["OR-" . random_int(10000, 99999), $reg_id]);
    } elseif ($payment && $payment['payment_status'] === 'Paid') {
        q("UPDATE payments SET payment_status = 'Unpaid', payment_method = 'Pending', reference_number = NULL, payment_date = NULL
           WHERE registration_id = ?", [$reg_id]);
    }
    redirect("admin.php", "Payment status updated.");
}

// Participant submitted a payment -> admin checks the reference/receipt, then verifies it.
if (isset($_POST['verify_pay'])) {
    $reg_id = (int) $_POST['verify_pay'];
    $done = q("UPDATE payments SET payment_status = 'Paid' WHERE registration_id = ? AND payment_status = 'Pending'", [$reg_id])->affected_rows;
    redirect("admin.php", $done ? "Payment verified. It is now marked as Paid." : "This payment is not waiting for verification.", $done ? "success" : "error");
}

if (isset($_POST['reject_pay'])) {
    $reg_id = (int) $_POST['reject_pay'];
    $done = q("UPDATE payments SET payment_status = 'Unpaid', payment_method = 'Pending', reference_number = NULL, payment_date = NULL
               WHERE registration_id = ? AND payment_status = 'Pending'", [$reg_id])->affected_rows;
    redirect("admin.php", $done ? "Payment rejected. The participant can submit a new payment." : "This payment is not waiting for verification.", $done ? "success" : "error");
}

if (isset($_POST['edit_participant'])) {
    $uid      = (int) $_POST['user_id'];
    $first    = trim($_POST['first_name']);
    $middle   = trim($_POST['middle_name']);
    $last     = trim($_POST['last_name']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'] ?? '';

    if (!row("SELECT id FROM users WHERE id = ? AND role = 'participant'", [$uid])) {
        redirect("admin.php", "Participant not found.", "error");
    }
    if ($name_error = check_name_parts($first, $middle, $last)) {
        redirect("admin.php", $name_error, "error");
    }
    if ($username === "") {
        redirect("admin.php", "Username cannot be empty.", "error");
    }
    if (!valid_email($email)) {
        redirect("admin.php", "Please enter a real email address (Gmail, Yahoo or an institutional domain).", "error");
    }
    $phone = normalize_ph_phone($phone);
    if ($phone === null) {
        redirect("admin.php", "Phone must be a Philippine mobile number starting with 09 or +63.", "error");
    }
    if ($password !== '' && strlen($password) < 6) {
        redirect("admin.php", "New password must be at least 6 characters (or leave it blank to keep the current one).", "error");
    }
    if (row("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?", [$username, $email, $uid])) {
        redirect("admin.php", "Username or Email is already used by another account.", "error");
    }

    q("UPDATE users SET first_name = ?, middle_name = ?, last_name = ?, username = ?, email = ?, phone = ? WHERE id = ?",
      [$first, $middle === '' ? null : $middle, $last, $username, $email, $phone, $uid]);
    if ($password !== '') {
        q("UPDATE users SET password = ? WHERE id = ?", [password_hash($password, PASSWORD_DEFAULT), $uid]);
    }
    redirect("admin.php", "Participant \"" . full_name($first, $middle, $last) . "\" updated.");
}

if (isset($_POST['edit_workshop'])) {
    $id          = (int) $_POST['workshop_id'];
    $title       = trim($_POST['title']);
    $category    = trim($_POST['category']);
    $instructor  = trim($_POST['instructor']);
    $description = trim($_POST['description']);
    $date        = $_POST['event_date'];
    $venue_id    = (int) $_POST['venue_id'];
    $fee         = max(0, (float) $_POST['fee']);
    $slots       = max(1, (int) $_POST['max_slots']);

    if (!row("SELECT id FROM workshops WHERE id = ?", [$id])) {
        redirect("admin.php", "Workshop not found.", "error");
    }
    if ($title === "" || $category === "" || $instructor === "") {
        redirect("admin.php", "Please fill in the title, category and instructor.", "error");
    }
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1) {
        redirect("admin.php", "Please enter a valid event date.", "error");
    }
    if (!row("SELECT id FROM venues WHERE id = ?", [$venue_id])) {
        redirect("admin.php", "Please choose a valid venue.", "error");
    }
    $taken = (int) row("SELECT COUNT(*) AS total FROM registrations WHERE workshop_id = ? AND status = 'Registered'", [$id])['total'];
    if ($slots < $taken) {
        redirect("admin.php", "Max slots cannot be lower than the $taken participants already registered. Cancel some registrations first.", "error");
    }

    q("UPDATE workshops SET venue_id = ?, title = ?, category = ?, instructor = ?, description = ?, event_date = ?, fee = ?, max_slots = ?
       WHERE id = ?", [$venue_id, $title, $category, $instructor, $description, $date, $fee, $slots, $id]);

    // Fee change applies to payments that are still unpaid; paid / pending ones keep their amount.
    if ($fee == 0) {
        q("UPDATE payments p JOIN registrations r ON r.id = p.registration_id
           SET p.amount = 0, p.payment_status = 'Paid', p.payment_method = 'Free',
               p.reference_number = CONCAT('FREE-', p.registration_id), p.payment_date = NOW()
           WHERE r.workshop_id = ? AND p.payment_status = 'Unpaid'", [$id]);
    } else {
        q("UPDATE payments p JOIN registrations r ON r.id = p.registration_id
           SET p.amount = ? WHERE r.workshop_id = ? AND p.payment_status = 'Unpaid'", [$fee, $id]);
    }

    fill_open_slots($id); // raised max slots -> waitlisted people move up
    redirect("admin.php", "Workshop \"$title\" updated.");
}

if (isset($_POST['cancel_reg'])) {
    cancel_registration((int) $_POST['cancel_reg']);
    redirect("admin.php", "Registration cancelled.");
}

$revenue = row("SELECT SUM(p.amount) AS total FROM payments p
                JOIN registrations r ON r.id = p.registration_id
                WHERE p.payment_status = 'Paid' AND r.status = 'Registered'")['total'] ?? 0;
$reg_count = row("SELECT COUNT(*) AS total FROM registrations WHERE status = 'Registered'")['total'];
$paid_count = row("SELECT COUNT(*) AS total FROM payments p
                   JOIN registrations r ON r.id = p.registration_id
                   WHERE p.payment_status = 'Paid' AND r.status = 'Registered'")['total'];

$pending_count = row("SELECT COUNT(*) AS total FROM payments p
                      JOIN registrations r ON r.id = p.registration_id
                      WHERE p.payment_status = 'Pending' AND r.status = 'Registered'")['total'];

$participants = rows("
    SELECT u.id, u.first_name, u.middle_name, u.last_name, u.username, u.email, u.phone,
           (SELECT COUNT(*) FROM registrations r WHERE r.user_id = u.id AND r.status != 'Cancelled') AS reg_total
    FROM users u
    WHERE u.role = 'participant'
    ORDER BY u.last_name, u.first_name");

$venues = rows("SELECT id, venue_name, building, floor, room FROM venues ORDER BY venue_name");
$workshops = rows("SELECT w.*, v.venue_name, v.building, v.floor, v.room
                   FROM workshops w JOIN venues v ON v.id = w.venue_id
                   ORDER BY w.event_date DESC");

// Everyone registered or waitlisted, grouped per workshop (for the instructor's list).
$roster = [];
$roster_rows = rows("
    SELECT r.id AS reg_id, r.workshop_id, r.status, r.attended,
           u.first_name, u.middle_name, u.last_name, u.email, u.phone, p.payment_status
    FROM registrations r
    JOIN users u ON r.user_id = u.id
    LEFT JOIN payments p ON r.id = p.registration_id
    WHERE r.status != 'Cancelled'
    ORDER BY FIELD(r.status, 'Registered', 'Waitlisted'), u.last_name, u.first_name");
foreach ($roster_rows as $rr) {
    $roster[$rr['workshop_id']][] = $rr;
}
$records = rows("
    SELECT r.id AS reg_id, r.status, r.attended, u.first_name, u.middle_name, u.last_name, u.email, w.title, w.event_date, p.payment_status, p.payment_method, p.reference_number
    FROM registrations r
    JOIN users u ON r.user_id = u.id
    JOIN workshops w ON r.workshop_id = w.id
    LEFT JOIN payments p ON r.id = p.registration_id
    WHERE r.status != 'Cancelled'
    ORDER BY r.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Workshop System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="topbar">
        <div>Admin Panel: <strong><?= e($_SESSION['fullname']) ?></strong></div>
        <a href="logout.php" class="btn-red">Logout</a>
    </div>

    <h1>Admin Dashboard</h1>
    <p class="subtitle">Manage workshops, venues, participants and payments. The admin can also use every participant feature below.</p>

    <?= flash() ?>

    <div class="stats">
        <div class="stat-card">
            <span>Total Revenue</span>
            <h2>₱<?= number_format($revenue, 2) ?></h2>
        </div>
        <div class="stat-card">
            <span>Total Participants</span>
            <h2><?= count($participants) ?></h2>
        </div>
        <div class="stat-card">
            <span>Registered Participants</span>
            <h2><?= $reg_count ?></h2>
        </div>
        <div class="stat-card">
            <span>Paid Registrations</span>
            <h2><?= $paid_count ?></h2>
        </div>
        <div class="stat-card">
            <span>Payments to Verify</span>
            <h2><?= $pending_count ?></h2>
        </div>
    </div>

    <div class="box">
        <h3>Add New Participant</h3>
        <form method="POST">
            <?= csrf_field() ?>
            <div class="two-col">
                <div>
                    <label>First Name</label>
                    <input type="text" name="first_name" maxlength="50" required>

                    <label>Middle Name <small>(optional)</small></label>
                    <input type="text" name="middle_name" maxlength="50">

                    <label>Last Name</label>
                    <input type="text" name="last_name" maxlength="50" required>

                    <label>Username</label>
                    <input type="text" name="username" required>

                    <label>Password (min. 6 characters)</label>
                    <input type="password" name="password" minlength="6" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" required>

                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="09171234567 or +639171234567"
                           pattern="(09|\+639)[0-9]{9}" title="Philippine mobile number starting with 09 or +63" required>

                    <button type="submit" name="add_participant" class="btn-green" style="margin-top:19px;">Save Participant</button>
                </div>
            </div>
        </form>
    </div>

    <div class="box">
        <h3>Participants (<?= count($participants) ?>)</h3>
        <input type="text" id="searchParticipant" placeholder="Search first, middle or last name, username, email or phone..." onkeyup="filterParticipants()">
        <div class="scroll">
            <table id="participantTable">
                <tr>
                    <th>First Name</th>
                    <th>Middle Name</th>
                    <th>Last Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Registrations</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($participants as $p): ?>
                <tr>
                    <td><strong><?= e($p['first_name']) ?></strong></td>
                    <td><?= e($p['middle_name']) ?></td>
                    <td><strong><?= e($p['last_name']) ?></strong></td>
                    <td><?= e($p['username']) ?></td>
                    <td><?= e($p['email']) ?></td>
                    <td><?= e($p['phone']) ?></td>
                    <td><?= $p['reg_total'] ?></td>
                    <td><button type="button" class="btn-blue btn-sm" data-info="<?= e(json_encode($p)) ?>" onclick="openEditParticipant(this)">Edit</button></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

    <div class="box">
        <h3>Participant Registrations</h3>
        <table>
            <tr>
                <th>Participant</th>
                <th>Workshop</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Attendance</th>
                <th>Certificate</th>
                <th>Action</th>
            </tr>
            <?php if (!$records): ?>
                <tr><td colspan="7" class="center">No registrations yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($records as $row): ?>
            <tr>
                <td>
                    <strong><?= e(full_name($row['first_name'], $row['middle_name'], $row['last_name'])) ?></strong><br>
                    <small><?= e($row['email']) ?></small>
                </td>
                <td>
                    <?= e($row['title']) ?><br>
                    <small><?= e($row['event_date']) ?></small>
                </td>
                <td><span class="badge"><?= e($row['status']) ?></span></td>
                <td>
                    <?php if ($row['payment_status'] === 'Pending'): ?>
                        <span class="badge badge-pending">Pending verification</span><br>
                        <small><?= e($row['payment_method']) ?> - <?= e($row['reference_number']) ?></small><br>
                        <form method="POST" class="inline" onsubmit="return confirm('Verify this payment? It will be marked as Paid.');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="verify_pay" value="<?= $row['reg_id'] ?>">
                            <button type="submit" class="btn-green btn-sm">Verify</button>
                        </form>
                        <form method="POST" class="inline" onsubmit="return confirm('Reject this payment? The participant will have to submit it again.');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="reject_pay" value="<?= $row['reg_id'] ?>">
                            <button type="submit" class="btn-red btn-sm">Reject</button>
                        </form>
                    <?php else: ?>
                        <form method="POST" class="inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="toggle_pay" value="<?= $row['reg_id'] ?>">
                            <button type="submit" class="badge <?= $row['payment_status'] === 'Paid' ? 'badge-paid' : 'badge-unpaid' ?>">
                                <?= e($row['payment_status']) ?> (Click to change)
                            </button>
                        </form>
                        <?php if ($row['reference_number']): ?>
                            <br><small><?= e($row['payment_method']) ?> - <?= e($row['reference_number']) ?></small>
                        <?php endif; ?>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($row['status'] !== 'Registered'): ?>
                        —
                    <?php elseif ($row['event_date'] > date('Y-m-d')): ?>
                        <small>Not yet held<br>(<?= e($row['event_date']) ?>)</small>
                    <?php else: ?>
                        <form method="POST" class="inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="toggle_attend" value="<?= $row['reg_id'] ?>">
                            <button type="submit" class="badge <?= $row['attended'] ? 'badge-paid' : 'badge-unpaid' ?>">
                                <?= $row['attended'] ? 'Attended' : 'Not verified' ?> (Click to change)
                            </button>
                        </form>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (certificate_ready($row['status'], $row['payment_status'], $row['event_date'], $row['attended'])): ?>
                        <a href="certificate.php?id=<?= $row['reg_id'] ?>" target="_blank" class="btn-blue">Print</a>
                    <?php else: ?>
                        <small>Locked</small>
                    <?php endif; ?>
                </td>
                <td>
                    <form method="POST" class="inline" onsubmit="return confirm('Cancel this registration?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="cancel_reg" value="<?= $row['reg_id'] ?>">
                        <button type="submit" class="btn-red">Cancel</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="box" id="rosterBox">
        <div class="roster-head">
            <h3 style="margin:0;">Participants per Workshop</h3>
            <div class="no-print" style="display:flex; gap:8px; align-items:center;">
                <select id="rosterSelect" onchange="filterRoster()">
                    <option value="all">All workshops</option>
                    <?php foreach ($workshops as $ws): ?>
                        <option value="<?= $ws['id'] ?>"><?= e($ws['title']) ?> (<?= e($ws['event_date']) ?>)</option>
                    <?php endforeach; ?>
                </select>
                <button type="button" class="btn-blue" onclick="printRoster()">Print List</button>
            </div>
        </div>

        <?php if (!$workshops): ?>
            <p class="center">No workshops yet.</p>
        <?php endif; ?>
        <?php foreach ($workshops as $ws):
            $list = $roster[$ws['id']] ?? [];
            $reg_n  = count(array_filter($list, fn($x) => $x['status'] === 'Registered'));
            $wait_n = count($list) - $reg_n;
            $n = 0;
        ?>
        <div class="roster-item" data-ws="<?= $ws['id'] ?>">
            <h4><?= e($ws['title']) ?></h4>
            <div class="roster-meta">
                <?= e(date("F d, Y", strtotime($ws['event_date']))) ?> &middot;
                Instructor: <?= e($ws['instructor']) ?> &middot;
                <?= e($ws['venue_name']) ?> (<?= e($ws['building']) ?>, <?= e($ws['floor']) ?>, <?= e($ws['room']) ?>) &middot;
                Registered: <strong><?= $reg_n ?> / <?= (int) $ws['max_slots'] ?></strong>
                <?php if ($wait_n): ?> &middot; Waitlisted: <strong><?= $wait_n ?></strong><?php endif; ?>
            </div>
            <table>
                <tr>
                    <th>#</th>
                    <th>Participant</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Attendance</th>
                </tr>
                <?php if (!$list): ?>
                    <tr><td colspan="7" class="center">No participants registered yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($list as $x): $n++; ?>
                <tr>
                    <td><?= $n ?></td>
                    <td><strong><?= e(full_name($x['first_name'], $x['middle_name'], $x['last_name'])) ?></strong></td>
                    <td><?= e($x['email']) ?></td>
                    <td><?= e($x['phone']) ?></td>
                    <td><span class="badge"><?= e($x['status']) ?></span></td>
                    <td>
                        <span class="badge <?= $x['payment_status'] === 'Paid' ? 'badge-paid' : ($x['payment_status'] === 'Pending' ? 'badge-pending' : 'badge-unpaid') ?>">
                            <?= e($x['payment_status']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($x['status'] !== 'Registered'): ?>
                            —
                        <?php elseif ($ws['event_date'] > date('Y-m-d')): ?>
                            <small>Not yet held</small>
                        <?php else: ?>
                            <?= $x['attended'] ? 'Attended' : 'Not verified' ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="two-col">
        <div class="box">
            <h3>Add New Workshop</h3>
            <form method="POST">
                <?= csrf_field() ?>
                <label>Workshop Title</label>
                <input type="text" name="title" required>

                <label>Category</label>
                <input type="text" name="category" placeholder="e.g. Culinary Arts" required>

                <label>Instructor</label>
                <input type="text" name="instructor" required>

                <label>Venue</label>
                <select name="venue_id" required>
                    <?php foreach ($venues as $v): ?>
                        <option value="<?= $v['id'] ?>"><?= e($v['venue_name']) ?> (<?= e($v['building']) ?>, <?= e($v['floor']) ?>, <?= e($v['room']) ?>)</option>
                    <?php endforeach; ?>
                </select>

                <label>Event Date</label>
                <input type="date" name="event_date" required>

                <label>Fee (0 for Free)</label>
                <input type="number" step="0.01" min="0" name="fee" value="0" required>

                <label>Max Slots</label>
                <input type="number" min="1" name="max_slots" value="30" required>

                <label>Description</label>
                <textarea name="description" rows="2"></textarea>

                <button type="submit" name="add_workshop" class="btn-green">Save Workshop</button>
            </form>
        </div>

        <div>
            <div class="box">
                <h3>Add New Venue</h3>
                <form method="POST">
                    <?= csrf_field() ?>
                    <label>Venue Name</label>
                    <input type="text" name="venue_name" required>

                    <label>Building</label>
                    <input type="text" name="building" placeholder="e.g. Building A" required>

                    <label>Floor</label>
                    <input type="text" name="floor" placeholder="e.g. 2nd Floor" required>

                    <label>Room</label>
                    <input type="text" name="room" placeholder="e.g. Room 204" required>

                    <label>Capacity</label>
                    <input type="number" min="1" name="capacity" value="50" required>

                    <button type="submit" name="add_venue" class="btn-blue btn-full">Save Venue</button>
                </form>
            </div>

            <div class="box">
                <h3>Workshop List</h3>
                <table>
                    <tr>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($workshops as $ws): ?>
                    <tr>
                        <td><?= e($ws['title']) ?></td>
                        <td><?= e($ws['event_date']) ?></td>
                        <td>
                            <button type="button" class="btn-blue btn-sm" data-info="<?= e(json_encode($ws)) ?>" onclick="openEditWorkshop(this)">Edit</button>
                            <form method="POST" class="inline" onsubmit="return confirm('Delete workshop and its registrations?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="del_workshop" value="<?= $ws['id'] ?>">
                                <button type="submit" class="btn-red">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>

    <h2 class="section-title">Participant Features</h2>
    <?php include 'portal_view.php'; ?>
</div>
<div id="editParticipantBox" class="modal">
    <div class="modal-content modal-wide">
        <h3>Edit Participant</h3>
        <form method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="user_id" id="epId">

            <label>First Name</label>
            <input type="text" name="first_name" id="epFirst" maxlength="50" required>

            <label>Middle Name <small>(optional)</small></label>
            <input type="text" name="middle_name" id="epMiddle" maxlength="50">

            <label>Last Name</label>
            <input type="text" name="last_name" id="epLast" maxlength="50" required>

            <label>Username</label>
            <input type="text" name="username" id="epUsername" required>

            <label>Email</label>
            <input type="email" name="email" id="epEmail" required>

            <label>Phone Number</label>
            <input type="text" name="phone" id="epPhone" pattern="(09|\+639)[0-9]{9}" title="Philippine mobile number starting with 09 or +63" required>

            <label>New Password <small>(leave blank to keep the current password)</small></label>
            <input type="password" name="password" id="epPassword" minlength="6" autocomplete="new-password">

            <button type="submit" name="edit_participant" class="btn-green">Save Changes</button>
            <button type="button" class="btn-red btn-full" onclick="closeBox('editParticipantBox')">Close</button>
        </form>
    </div>
</div>

<div id="editWorkshopBox" class="modal">
    <div class="modal-content modal-wide">
        <h3>Edit Workshop</h3>
        <form method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="workshop_id" id="ewId">

            <label>Workshop Title</label>
            <input type="text" name="title" id="ewTitle" required>

            <label>Category</label>
            <input type="text" name="category" id="ewCategory" required>

            <label>Instructor</label>
            <input type="text" name="instructor" id="ewInstructor" required>

            <label>Venue</label>
            <select name="venue_id" id="ewVenue" required>
                <?php foreach ($venues as $v): ?>
                    <option value="<?= $v['id'] ?>"><?= e($v['venue_name']) ?> (<?= e($v['building']) ?>, <?= e($v['floor']) ?>, <?= e($v['room']) ?>)</option>
                <?php endforeach; ?>
            </select>

            <label>Event Date</label>
            <input type="date" name="event_date" id="ewDate" required>

            <label>Fee (0 for Free) <small>(applies to unpaid registrations only)</small></label>
            <input type="number" step="0.01" min="0" name="fee" id="ewFee" required>

            <label>Max Slots</label>
            <input type="number" min="1" name="max_slots" id="ewSlots" required>

            <label>Description</label>
            <textarea name="description" id="ewDescription" rows="3"></textarea>

            <button type="submit" name="edit_workshop" class="btn-green">Save Changes</button>
            <button type="button" class="btn-red btn-full" onclick="closeBox('editWorkshopBox')">Close</button>
        </form>
    </div>
</div>

<script>
function closeBox(id) {
    document.getElementById(id).style.display = 'none';
}

function openEditParticipant(btn) {
    var d = JSON.parse(btn.dataset.info);
    document.getElementById('epId').value = d.id;
    document.getElementById('epFirst').value = d.first_name || '';
    document.getElementById('epMiddle').value = d.middle_name || '';
    document.getElementById('epLast').value = d.last_name || '';
    document.getElementById('epUsername').value = d.username || '';
    document.getElementById('epEmail').value = d.email || '';
    document.getElementById('epPhone').value = d.phone || '';
    document.getElementById('epPassword').value = '';
    document.getElementById('editParticipantBox').style.display = 'flex';
}

function openEditWorkshop(btn) {
    var d = JSON.parse(btn.dataset.info);
    document.getElementById('ewId').value = d.id;
    document.getElementById('ewTitle').value = d.title || '';
    document.getElementById('ewCategory').value = d.category || '';
    document.getElementById('ewInstructor').value = d.instructor || '';
    document.getElementById('ewVenue').value = d.venue_id;
    document.getElementById('ewDate').value = (d.event_date || '').substring(0, 10);
    document.getElementById('ewFee').value = d.fee;
    document.getElementById('ewSlots').value = d.max_slots;
    document.getElementById('ewDescription').value = d.description || '';
    document.getElementById('editWorkshopBox').style.display = 'flex';
}

function filterRoster() {
    var v = document.getElementById('rosterSelect').value;
    document.querySelectorAll('.roster-item').forEach(function (el) {
        el.style.display = (v === 'all' || el.dataset.ws === v) ? '' : 'none';
    });
}

function printRoster() {
    document.body.classList.add('print-roster');
    window.print();
    document.body.classList.remove('print-roster');
}
</script>
<script>
function filterParticipants() {
    var term = document.getElementById('searchParticipant').value.toLowerCase();
    var rows = document.querySelectorAll('#participantTable tr');
    for (var i = 1; i < rows.length; i++) {
        rows[i].style.display = rows[i].innerText.toLowerCase().indexOf(term) > -1 ? '' : 'none';
    }
}
</script>
</body>
</html>
