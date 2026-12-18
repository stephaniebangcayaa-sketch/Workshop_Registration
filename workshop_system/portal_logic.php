<?php
$self = basename($_SERVER['PHP_SELF']);
$user_id = $_SESSION['user_id'];

if (isset($_POST['register_workshop'])) {
    $workshop_id = (int) $_POST['workshop_id'];
    $ws = row("SELECT fee, max_slots FROM workshops WHERE id = ?", [$workshop_id]);

    if (!$ws) {
        redirect($self, "Workshop not found.", "error");
    }
    if (row("SELECT id FROM registrations WHERE user_id = ? AND workshop_id = ? AND status != 'Cancelled'", [$user_id, $workshop_id])) {
        redirect($self, "You are already registered for this workshop.", "error");
    }

    $taken  = row("SELECT COUNT(*) AS total FROM registrations WHERE workshop_id = ? AND status = 'Registered'", [$workshop_id])['total'];
    $status = ($taken < $ws['max_slots']) ? 'Registered' : 'Waitlisted';

    q("INSERT INTO registrations (user_id, workshop_id, status) VALUES (?, ?, ?)", [$user_id, $workshop_id, $status]);
    $reg_id = $conn->insert_id;

    if ($ws['fee'] == 0) {
        q("INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date)
           VALUES (?, 0, 'Free', 'Paid', ?, NOW())", [$reg_id, "FREE-$reg_id"]);
        $msg = "Registration successful! Free workshop automatically marked as Paid.";
    } else {
        q("INSERT INTO payments (registration_id, amount, payment_status) VALUES (?, ?, 'Unpaid')", [$reg_id, $ws['fee']]);
        $msg = "Registration successful! Please click Pay Now to pay the workshop fee.";
    }

    if ($status === 'Waitlisted') {
        $msg = "The workshop is full. You have been added to the waitlist.";
    }
    redirect($self, $msg);
}

if (isset($_POST['submit_payment'])) {
    $reg_id = (int) $_POST['reg_id'];
    $method = $_POST['payment_method'];
    $ref    = trim($_POST['reference_number']);

    $payable = row("SELECT p.id FROM payments p
                    JOIN registrations r ON r.id = p.registration_id
                    WHERE r.id = ? AND r.user_id = ? AND r.status = 'Registered' AND p.payment_status = 'Unpaid'",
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
    if (row("SELECT id FROM registrations WHERE id = ? AND user_id = ?", [$cancel_id, $user_id])) {
        cancel_registration($cancel_id);
    }
    redirect($self, "Registration cancelled.");
}

$catalog = rows("
    SELECT w.*, v.venue_name, v.building, v.floor, v.room,
           (SELECT COUNT(*) FROM registrations r WHERE r.workshop_id = w.id AND r.status = 'Registered') AS taken
    FROM workshops w
    JOIN venues v ON w.venue_id = v.id
    ORDER BY w.event_date ASC");

$my_regs = rows("
    SELECT r.id AS reg_id, r.status, r.attended, w.title, w.event_date, w.fee, v.venue_name, v.building, v.floor, v.room,
           p.payment_status, p.payment_method, p.reference_number
    FROM registrations r
    JOIN workshops w ON r.workshop_id = w.id
    JOIN venues v ON w.venue_id = v.id
    LEFT JOIN payments p ON r.id = p.registration_id
    WHERE r.user_id = ?
    ORDER BY r.id DESC", [$user_id]);
