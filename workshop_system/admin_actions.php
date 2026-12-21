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

    create_participant($username, $password, $first, $middle, $last, $email, $phone, 'admin');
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
    $middle   = trim($_POST['middle_name'] ?? '');
    $last     = trim($_POST['last_name']);
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    $u = row("SELECT * FROM users WHERE id = ? AND role = 'participant'", [$uid]);
    if (!$u) {
        redirect($back, "Participant not found.", "error");
    }
    // Username is only on the Participants page form; the Registrations page edits name and contact details.
    $username = isset($_POST['username']) ? trim($_POST['username']) : $u['username'];
    // People added by staff or by CSV import may have no email / phone yet; self-registered accounts need both.
    $managed = $u['source'] !== 'signup';

    if ($name_error = check_name_parts($first, $middle, $last)) {
        redirect($back, $name_error, "error");
    }
    if ($username === "") {
        redirect($back, "Username cannot be empty.", "error");
    }
    if ($email === '' && $managed) {
        $email = $u['email'];                                  // keep the placeholder address
    } elseif ($email !== $u['email'] && !valid_email($email)) { // unchanged addresses are not re-checked
        redirect($back, "Please enter a real email address (Gmail, Yahoo or an institutional domain).", "error");
    }
    if ($phone === '' && $managed) {
        $phone = '';
    } else {
        $phone = normalize_ph_phone($phone);
        if ($phone === null) {
            redirect($back, "Phone must be a Philippine mobile number starting with 09 or +63.", "error");
        }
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

// Walk-in / assignment: create a participant (or pick an existing one) and register them for a workshop.
// The workshop's own limit is enforced and the same participant cannot be registered twice for it.
if (isset($_POST['register_participant'])) {
    $wid = (int) $_POST['workshop_id'];
    $created = null;
    if (($_POST['mode'] ?? 'new') === 'existing') {
        $uid = parse_pid($_POST['existing'] ?? '');
        if (!$uid || !row("SELECT id FROM users WHERE id = ? AND role = 'participant'", [$uid])) {
            redirect($back, "Choose an existing participant from the list (for example P-00012).", "error");
        }
    } else {
        $first  = trim($_POST['first_name'] ?? '');
        $middle = trim($_POST['middle_name'] ?? '');
        $last   = trim($_POST['last_name'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $phone  = trim($_POST['phone'] ?? '');
        if ($name_error = check_name_parts($first, $middle, $last)) {
            redirect($back, $name_error, "error");
        }
        if ($email !== '' && !valid_email($email)) {
            redirect($back, "Please enter a real email address or leave it blank.", "error");
        }
        if ($email !== '' && row("SELECT id FROM users WHERE email = ?", [$email])) {
            redirect($back, "That email is already used. Pick the person with 'Existing participant' instead.", "error");
        }
        if ($phone !== '' && ($phone = normalize_ph_phone($phone)) === null) {
            redirect($back, "Phone must be a Philippine mobile number starting with 09 or +63 (or leave it blank).", "error");
        }
        $same = row("SELECT u.id FROM users u JOIN registrations r ON r.user_id = u.id AND r.workshop_id = ? AND r.status <> 'Cancelled'
                     WHERE u.role = 'participant' AND LOWER(CONCAT_WS(' ', u.first_name, u.middle_name, u.last_name)) = LOWER(?) LIMIT 1",
                    [$wid, full_name($first, $middle, $last)]);
        if ($same) {
            redirect($back, full_name($first, $middle, $last) . " is already registered for this workshop (" . pid($same['id']) . ").", "error");
        }
        $uid = $created = create_managed_participant($first, $middle, $last, $email, $phone);
    }
    [$error, $reg_id] = admin_register($uid, $wid, $admin_id);
    if ($error) {
        if ($created) {
            delete_participant($created);   // do not leave a participant behind when the registration was refused
        }
        redirect($back, $error, "error");
    }
    $p = row("SELECT first_name, middle_name, last_name FROM users WHERE id = ?", [$uid]);
    redirect($back, person_name($p) . " (" . pid($uid) . ") registered. A unique QR code was generated.");
}

// Permanently removes one registration (the workshop and everyone else are untouched).
if (isset($_POST['remove_registration'])) {
    [$error, $msg, $logs] = remove_registration((int) $_POST['remove_registration'], $admin_id);
    if ($error) {
        redirect($back, $error, "error");
    }
    deliver($logs); // emails a waitlisted person who got the freed slot
    redirect($back, $msg);
}

if (isset($_POST['delete_participant'])) {
    $error = delete_participant((int) $_POST['delete_participant']);
    redirect($back, $error ?: "Participant deleted.", $error ? "error" : "success");
}

// Validated CSV upload (or the bundled sample file); returns the file path or redirects with an error.
function csv_upload($field, $back)
{
    $f = $_FILES[$field] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
        redirect($back, "Choose a .csv file first.", "error");
    }
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
        redirect($back, "The file could not be uploaded (error {$f['error']}). Files up to 2 MB are accepted.", "error");
    }
    if (strtolower(pathinfo($f['name'], PATHINFO_EXTENSION)) !== 'csv') {
        redirect($back, "Only .csv files are accepted.", "error");
    }
    return $f['tmp_name'];
}

if (isset($_POST['import_participants'])) {
    $path = !empty($_POST['use_bundled']) ? __DIR__ . '/sample_data/workshop-participant-sample.csv' : csv_upload('csv', $back);
    $rep = import_participants_csv($path, $admin_id);
    $_SESSION['import_report']['participants'] = $rep;
    redirect($back, $rep['title'] . '.', $rep['ok'] ? 'success' : 'warn');
}

if (isset($_POST['import_attendance'])) {
    $rep = import_attendance_csv(csv_upload('csv', $back), $admin_id);
    $_SESSION['import_report']['attendance'] = $rep;
    redirect($back, $rep['title'] . '.', $rep['ok'] ? 'success' : 'warn');
}

if (isset($_POST['finalize_attendance'])) {
    [$error, $absent] = finalize_attendance((int) $_POST['workshop_id'], $admin_id);
    redirect($back, $error ?: "Attendance finalized. $absent registered participant(s) without attendance were marked Absent.", $error ? "error" : "success");
}

if (isset($_POST['reopen_attendance'])) {
    $error = reopen_attendance((int) $_POST['workshop_id'], $admin_id);
    redirect($back, $error ?: "Attendance reopened. The automatic Absent records were removed.", $error ? "error" : "success");
}

if (isset($_POST['add_category'])) {
    $name = trim($_POST['category_name']);
    $area = trim($_POST['category_area'] ?? '');
    if ($name === '' || mb_strlen($name) > 80) {
        redirect($back, "Enter a category name (up to 80 characters).", "error");
    }
    [, $is_new] = ensure_category($name, $area !== '' ? $area : null);
    redirect($back, $is_new ? "Category \"$name\" added." : "That category already exists.", $is_new ? "success" : "error");
}

// Validates the editable (non-schedule) workshop fields.
// Returns [title, category name, instructor, description, fee, capacity, category id].
function workshop_input($back)
{
    $cat = row("SELECT id, name FROM workshop_categories WHERE id = ?", [(int) ($_POST['category_id'] ?? 0)]);
    $d = [trim($_POST['title']), $cat['name'] ?? '', trim($_POST['instructor']), trim($_POST['description']),
          max(0, (float) $_POST['fee']), max(1, (int) $_POST['max_slots']), $cat['id'] ?? null];
    if ($d[0] === '' || $d[2] === '' || $d[3] === '') {
        redirect($back, "Please fill in the title, description and facilitator.", "error");
    }
    if (!$cat) {
        redirect($back, "Choose a category (add one first if it is missing).", "error");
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
        q("INSERT INTO workshops (title, category, instructor, description, fee, max_slots, category_id, venue_id, event_date, start_time, end_time)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
          [$d[0], $d[1], $d[2], $d[3], $d[4], $d[5], $d[6], (int) $_POST['venue_id'], $_POST['event_date'], $_POST['start_time'], $_POST['end_time']]);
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
        q("UPDATE workshops SET title = ?, category = ?, instructor = ?, description = ?, fee = ?, max_slots = ?, category_id = ? WHERE id = ?", array_merge($d, [$id]));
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
        if ($ws['attendance_finalized_at'] !== null && $new !== 'Completed') {
            return 'Attendance is finalized for this workshop. Reopen attendance before changing its status.';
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
