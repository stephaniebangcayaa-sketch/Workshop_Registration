<?php
// All admin POST actions. There is intentionally no delete action anywhere.
defined('APP') || exit;
$admin_id = $_SESSION['user_id'];
$back = 'admin.php?' . ($_SERVER['QUERY_STRING'] ?? '');

if (isset($_POST['add_participant'])) {
    $first    = trim($_POST['first_name']);
    $middle   = trim($_POST['middle_name']);
    $last     = trim($_POST['last_name']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'];

    if ($name_error = check_name_parts($first, $middle, $last)) {
        redirect($back, $name_error, "error");
    }
    if ($username === "" || $phone === "") {
        redirect($back, "Please fill in all participant fields.", "error");
    }
    if (!valid_email($email)) {
        redirect($back, "Please enter a real email address (Gmail, Yahoo or an institutional domain).", "error");
    }
    $phone = normalize_ph_phone($phone);
    if ($phone === null) {
        redirect($back, "Phone must be a Philippine mobile number starting with 09 or +63.", "error");
    }
    if (strlen($password) < 6) {
        redirect($back, "Password must be at least 6 characters.", "error");
    }
    if (row("SELECT id FROM users WHERE username = ? OR email = ?", [$username, $email])) {
        redirect($back, "Username or Email is already taken.", "error");
    }

    create_participant($username, $password, $first, $middle, $last, $email, $phone);
    redirect($back, "Participant \"" . full_name($first, $middle, $last) . "\" added successfully.");
}

if (isset($_POST['add_venue'])) {
    $venue_name = trim($_POST['venue_name']);
    $building   = trim($_POST['building']);
    $floor      = trim($_POST['floor']);
    $room       = trim($_POST['room']);

    if ($venue_name === "" || $building === "" || $floor === "" || $room === "") {
        redirect($back, "Please fill in the venue name, building, floor and room.", "error");
    }

    q("INSERT INTO venues (venue_name, building, floor, room, capacity) VALUES (?, ?, ?, ?, ?)",
      [$venue_name, $building, $floor, $room, max(1, (int) $_POST['capacity'])]);
    redirect($back, "Venue added successfully.");
}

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
    redirect($back, "Payment status updated.");
}

// Participant submitted a payment -> admin checks the reference/receipt, then verifies it.
if (isset($_POST['verify_pay'])) {
    $reg_id = (int) $_POST['verify_pay'];
    $done = q("UPDATE payments SET payment_status = 'Paid' WHERE registration_id = ? AND payment_status = 'Pending'", [$reg_id])->affected_rows;
    redirect($back, $done ? "Payment verified. It is now marked as Paid." : "This payment is not waiting for verification.", $done ? "success" : "error");
}

if (isset($_POST['reject_pay'])) {
    $reg_id = (int) $_POST['reject_pay'];
    $done = q("UPDATE payments SET payment_status = 'Unpaid', payment_method = 'Pending', reference_number = NULL, payment_date = NULL
               WHERE registration_id = ? AND payment_status = 'Pending'", [$reg_id])->affected_rows;
    redirect($back, $done ? "Payment rejected. The participant can submit a new payment." : "This payment is not waiting for verification.", $done ? "success" : "error");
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
        redirect($back, "Participant not found.", "error");
    }
    if ($name_error = check_name_parts($first, $middle, $last)) {
        redirect($back, $name_error, "error");
    }
    if ($username === "") {
        redirect($back, "Username cannot be empty.", "error");
    }
    if (!valid_email($email)) {
        redirect($back, "Please enter a real email address (Gmail, Yahoo or an institutional domain).", "error");
    }
    $phone = normalize_ph_phone($phone);
    if ($phone === null) {
        redirect($back, "Phone must be a Philippine mobile number starting with 09 or +63.", "error");
    }
    if ($password !== '' && strlen($password) < 6) {
        redirect($back, "New password must be at least 6 characters (or leave it blank to keep the current one).", "error");
    }
    if (row("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?", [$username, $email, $uid])) {
        redirect($back, "Username or Email is already used by another account.", "error");
    }

    q("UPDATE users SET first_name = ?, middle_name = ?, last_name = ?, username = ?, email = ?, phone = ? WHERE id = ?",
      [$first, $middle === '' ? null : $middle, $last, $username, $email, $phone, $uid]);
    if ($password !== '') {
        q("UPDATE users SET password = ? WHERE id = ?", [password_hash($password, PASSWORD_DEFAULT), $uid]);
    }
    redirect($back, "Participant \"" . full_name($first, $middle, $last) . "\" updated.");
}

// Validates the editable (non-schedule) workshop fields.
function workshop_input($back)
{
    $d = [trim($_POST['title']), trim($_POST['category']), trim($_POST['instructor']), trim($_POST['description']),
          max(0, (float) $_POST['fee']), max(1, (int) $_POST['max_slots'])];
    if ($d[0] === '' || $d[1] === '' || $d[2] === '' || $d[3] === '') {
        redirect($back, "Please fill in the title, description, category and facilitator.", "error");
    }
    return $d;
}

if (isset($_POST['add_workshop'])) {
    $d = workshop_input($back);
    $date = DateTime::createFromFormat('!Y-m-d', $_POST['event_date']);
    if (!$date || !row("SELECT id FROM venues WHERE id = ?", [(int) $_POST['venue_id']]) || $_POST['end_time'] <= $_POST['start_time']
        || $_POST['event_date'] < date('Y-m-d')) {
        redirect($back, "Enter a valid venue, a date that is not in the past, and an end time after the start time.", "error");
    }
    tx(function () use ($d, $admin_id) {
        global $conn;
        q("INSERT INTO workshops (title, category, instructor, description, fee, max_slots, venue_id, event_date, start_time, end_time)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
          array_merge($d, [(int) $_POST['venue_id'], $_POST['event_date'], $_POST['start_time'], $_POST['end_time']]));
        log_status('workshop', $conn->insert_id, null, null, 'Upcoming', 'Created', $admin_id);
    });
    redirect($back, "Workshop added successfully.");
}

// Details only: date, time and venue are changed through "Reschedule" so participants are notified.
if (isset($_POST['edit_workshop'])) {
    $id = (int) $_POST['workshop_id'];
    $d = workshop_input($back);
    [$error, $logs] = tx(function () use ($id, $d) {
        if (!lock_workshop($id)) {
            return ['Workshop not found.', []];
        }
        $taken = slots_taken($id);
        if ($d[5] < $taken) {
            return ["Capacity cannot be lower than the $taken participants already registered.", []];
        }
        q("UPDATE workshops SET title = ?, category = ?, instructor = ?, description = ?, fee = ?, max_slots = ? WHERE id = ?", array_merge($d, [$id]));
        // Fee change applies to payments that are still unpaid; paid / pending ones keep their amount.
        q("UPDATE payments p JOIN registrations r ON r.id = p.registration_id SET p.amount = ?
           WHERE r.workshop_id = ? AND p.payment_status = 'Unpaid'", [$d[4], $id]);
        if ($d[4] == 0) {
            q("UPDATE payments p JOIN registrations r ON r.id = p.registration_id
               SET p.payment_status = 'Paid', p.payment_method = 'Free', p.reference_number = CONCAT('FREE-', p.registration_id), p.payment_date = ?
               WHERE r.workshop_id = ? AND p.payment_status = 'Unpaid'", [now(), $id]);
        }
        return [null, fill_open_slots($id)];
    });
    deliver($logs);
    redirect($back, $error ?: "Workshop updated.", $error ? "error" : "success");
}

if (isset($_POST['reschedule_workshop'])) {
    [$error, $logs] = reschedule_workshop((int) $_POST['workshop_id'], $_POST['event_date'], substr($_POST['start_time'], 0, 5),
        substr($_POST['end_time'], 0, 5), (int) $_POST['venue_id'], trim($_POST['reason']), $admin_id);
    if ($error) {
        redirect($back, $error, "error");
    }
    $r = deliver($logs);
    redirect($back, "Workshop rescheduled. " . delivery_text($r), $r['Failed'] || $r['Pending'] ? "warn" : "success");
}

if (isset($_POST['cancel_workshop'])) {
    $reason = trim($_POST['reason']);
    if ($reason === '') {
        redirect($back, "A cancellation reason is required.", "error");
    }
    [$error, $logs] = cancel_workshop((int) $_POST['workshop_id'], $reason, $admin_id);
    if ($error) {
        redirect($back, $error, "error");
    }
    $r = deliver($logs);
    redirect($back, "Workshop cancelled. " . delivery_text($r), $r['Failed'] || $r['Pending'] ? "warn" : "success");
}

if (isset($_POST['ws_status'])) {
    $id = (int) $_POST['workshop_id'];
    $new = $_POST['ws_status'];
    $error = tx(function () use ($id, $new, $admin_id) {
        $ws = lock_workshop($id);
        if (!$ws || !in_array($new, ['Upcoming', 'Ongoing', 'Completed'], true) || in_array($ws['status'], ['Cancelled', $new], true)) {
            return 'That status change is not allowed.';
        }
        $future = $ws['event_date'] . ' ' . $ws['start_time'] > now();
        if ($new === 'Upcoming' ? !$future : $ws['event_date'] > date('Y-m-d')) {
            return "The workshop schedule does not allow the status $new.";
        }
        q("UPDATE workshops SET status = ? WHERE id = ?", [$new, $id]);
        log_status('workshop', $id, null, $ws['status'], $new, 'Set by administrator', $admin_id);
        return null;
    });
    redirect($back, $error ?: "Workshop status changed to $new.", $error ? "error" : "success");
}

if (isset($_POST['cancel_reg'])) {
    $reason = trim($_POST['reason'] ?? '');
    if ($reason === '') {
        redirect($back, "A cancellation reason is required.", "error");
    }
    $logs = cancel_registration((int) $_POST['cancel_reg'], $reason, $admin_id);
    if ($logs === null) {
        redirect($back, "That registration is already cancelled.", "error");
    }
    $r = deliver($logs);
    redirect($back, "One registration cancelled (the workshop is unchanged). " . delivery_text($r), $r['Failed'] || $r['Pending'] ? "warn" : "success");
}

if (isset($_POST['reg_status'])) {
    [$error, $logs] = set_registration_status((int) $_POST['reg_id'], $_POST['reg_status'], trim($_POST['reason'] ?? ''), $admin_id);
    if ($error) {
        redirect($back, $error, "error");
    }
    $r = deliver($logs);
    redirect($back, "Registration status updated. " . delivery_text($r), $r['Failed'] || $r['Pending'] ? "warn" : "success");
}

if (isset($_POST['mark_attendance'])) {
    $error = mark_attendance((int) $_POST['reg_id'], $_POST['mark_attendance'], $admin_id);
    redirect($back . '#attendance-detail', $error ?: "Attendance saved.", $error ? "error" : "success");
}

if (isset($_POST['send_pending'])) {
    $ids = array_column(rows("SELECT id FROM notification_logs WHERE status <> 'Sent' ORDER BY id"), 'id');
    if (!mail_configured()) {
        redirect($back, "Email is not configured, so nothing was sent. See README.md.", "error");
    }
    $r = deliver($ids);
    redirect($back, "Email: {$r['Sent']} sent, {$r['Failed']} failed.", $r['Failed'] ? "warn" : "success");
}

if (isset($_POST['test_email'])) {
    $to = trim($_POST['to']);
    $error = mail_configured() ? send_mail($to, 'Test email - Workshop System', 'Email delivery is working.') : 'Email is not configured.';
    redirect($back, $error ?: "The mail server accepted the test email for $to.", $error ? "error" : "success");
}
