<?php
$self = basename($_SERVER['PHP_SELF']) === 'admin.php' ? 'admin.php?page=mine' : 'index.php';
$user_id = $_SESSION['user_id'];

if (isset($_POST['register_workshop'])) {
    [$error, $msg] = register_for_workshop($user_id, (int) $_POST['workshop_id']);
    redirect($self, $error ?: $msg, $error ? "error" : "success");
}

if (isset($_POST['submit_payment'])) {
    $reg_id = (int) $_POST['reg_id'];
    $method = $_POST['payment_method'];
    $ref    = trim($_POST['reference_number']);

    $payable = row("SELECT p.id FROM payments p
                    JOIN registrations r ON r.id = p.registration_id
                    JOIN workshops w ON w.id = r.workshop_id
                    WHERE r.id = ? AND r.user_id = ? AND r.status IN " . ACTIVE_SQL . " AND w.status <> 'Cancelled' AND p.payment_status = 'Unpaid'",
                   [$reg_id, $user_id]);

    if (!$payable || $ref === "" || !in_array($method, ['GCash', 'Bank Transfer', 'Cash'], true)) {
        redirect($self, "Unable to process payment.", "error");
    }

    // Not "Paid" yet: the admin must verify the payment first.
    q("UPDATE payments SET payment_status = 'Pending', payment_method = ?, reference_number = ?, payment_date = NOW()
       WHERE registration_id = ? AND payment_status = 'Unpaid'", [$method, $ref, $reg_id]);
    redirect($self, "Payment submitted! Reference: $ref. Please wait for the admin to verify your payment.");
}

if (isset($_POST['cancel_id'])) {
    $cancel_id = (int) $_POST['cancel_id'];
    $done = null;
    if (row("SELECT r.id FROM registrations r JOIN workshops w ON w.id = r.workshop_id
             WHERE r.id = ? AND r.user_id = ? AND w.status NOT IN ('Cancelled', 'Completed')", [$cancel_id, $user_id])) {
        $done = cancel_registration($cancel_id, 'Cancelled by participant', $user_id, false);
    }
    if ($done === null) {
        redirect($self, "Nothing to cancel.", "error");
    }
    deliver($done); // emails anyone promoted from the waitlist
    redirect($self, "Registration cancelled.");
}

if (isset($_POST['read_notification'])) {
    q("UPDATE notifications SET read_at = ? WHERE id = ? AND user_id = ? AND read_at IS NULL", [now(), (int) $_POST['read_notification'], $user_id]);
    redirect($self . "#notifications");
}

if (isset($_POST['read_all'])) {
    q("UPDATE notifications SET read_at = ? WHERE user_id = ? AND read_at IS NULL", [now(), $user_id]);
    redirect($self . "#notifications", "All notifications marked as read.");
}

if (isset($_POST['update_profile'])) {
    $first  = trim($_POST['first_name']);
    $middle = trim($_POST['middle_name']);
    $last   = trim($_POST['last_name']);
    $email  = trim($_POST['email']);
    $phone  = normalize_ph_phone(trim($_POST['phone']));
    if ($name_error = check_name_parts($first, $middle, $last)) {
        redirect($self, $name_error, "error");
    }
    if (!valid_email($email) || $phone === null) {
        redirect($self, "Enter a real email address and a Philippine mobile number (09 or +63).", "error");
    }
    if (row("SELECT id FROM users WHERE email = ? AND id <> ?", [$email, $user_id])) {
        redirect($self, "That email is already used by another account.", "error");
    }
    q("UPDATE users SET first_name = ?, middle_name = ?, last_name = ?, email = ?, phone = ? WHERE id = ?",
      [$first, $middle === '' ? null : $middle, $last, $email, $phone, $user_id]);
    $_SESSION['fullname'] = full_name($first, $middle, $last);
    redirect($self, "Your information was updated.");
}

$catalog = rows("
    SELECT w.*, v.venue_name, v.building, v.floor, v.room,
           (SELECT COUNT(*) FROM registrations r WHERE r.workshop_id = w.id AND r.status IN " . ACTIVE_SQL . ") AS taken
    FROM workshops w
    JOIN venues v ON w.venue_id = v.id
    ORDER BY FIELD(w.status, 'Ongoing', 'Upcoming', 'Rescheduled', 'Cancelled', 'Completed'), w.event_date");

$my_regs = rows("
    SELECT r.id AS reg_id, r.status, r.cancel_reason AS reg_reason, w.title, w.event_date, w.start_time, w.end_time, w.fee,
           w.status AS ws_status, w.cancel_reason AS ws_reason, v.venue_name, v.building, v.floor, v.room,
           a.status AS attendance, qc.token, p.payment_status, p.payment_method, p.reference_number,
           h.old_date, h.old_start, h.old_end
    FROM registrations r
    JOIN workshops w ON r.workshop_id = w.id
    JOIN venues v ON w.venue_id = v.id
    LEFT JOIN payments p ON r.id = p.registration_id
    LEFT JOIN attendance a ON a.registration_id = r.id
    LEFT JOIN qr_codes qc ON qc.registration_id = r.id
    LEFT JOIN workshop_schedule_history h ON h.id = (SELECT MAX(id) FROM workshop_schedule_history WHERE workshop_id = w.id)
    WHERE r.user_id = ?
    ORDER BY w.event_date DESC, r.id DESC", [$user_id]);

$my_notifications = rows("SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC", [$user_id]);
$unread = count(array_filter($my_notifications, fn($n) => $n['read_at'] === null));
$me = row("SELECT first_name, middle_name, last_name, email, phone FROM users WHERE id = ?", [$user_id]);
