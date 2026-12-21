<?php
// Business rules: statuses, history, notifications. All changes go through these functions.

function now()
{
    return date('Y-m-d H:i:s');
}

function tx(callable $fn)
{
    global $conn;
    $conn->begin_transaction();
    try {
        $result = $fn();
        $conn->commit();
        return $result;
    } catch (Throwable $e) {
        $conn->rollback();
        throw $e;
    }
}

function log_status($entity, $workshop_id, $registration_id, $old, $new, $reason = null, $by = null)
{
    q("INSERT INTO status_history (entity, workshop_id, registration_id, old_status, new_status, reason, changed_by, changed_at)
       VALUES (?, ?, ?, ?, ?, ?, ?, ?)", [$entity, $workshop_id, $registration_id, $old, $new, $reason, $by, now()]);
}

// Moves workshops forward to Ongoing / Completed according to their schedule.
function sync_workshop_statuses()
{
    $now = now();
    $due = rows("SELECT id, status, IF(CONCAT(event_date, ' ', end_time) <= ?, 'Completed', 'Ongoing') AS next
                 FROM workshops
                 WHERE (status IN ('Upcoming','Rescheduled') AND CONCAT(event_date, ' ', start_time) <= ?)
                    OR (status = 'Ongoing' AND CONCAT(event_date, ' ', end_time) <= ?)", [$now, $now, $now]);
    foreach ($due as $w) {
        if (q("UPDATE workshops SET status = ? WHERE id = ? AND status = ?", [$w['next'], $w['id'], $w['status']])->affected_rows) {
            log_status('workshop', $w['id'], null, $w['status'], $w['next'], 'Automatic (schedule)');
        }
    }
}

// Locks the workshop row so two requests cannot take the last slot or process an action twice.
function lock_workshop($id)
{
    return row("SELECT w.*, v.venue_name, v.building, v.floor, v.room FROM workshops w
                JOIN venues v ON v.id = w.venue_id WHERE w.id = ? FOR UPDATE", [$id]);
}

function slots_taken($workshop_id)
{
    return (int) row("SELECT COUNT(*) AS c FROM registrations WHERE workshop_id = ? AND status IN " . ACTIVE_SQL, [$workshop_id])['c'];
}

function is_open($ws)
{
    return in_array($ws['status'], ['Upcoming', 'Rescheduled'], true);
}

function venue_text($v)
{
    return "{$v['venue_name']} ({$v['building']}, {$v['floor']}, {$v['room']})";
}

// Creates the in-system notification plus a pending email record. The unique (event_key, user_id)
// key guarantees the same update is never notified twice. Returns the new log id, or null.
function notify($event_key, $user_id, $workshop_id, $reg_id, $type, $title, $message)
{
    global $conn;
    $new = q("INSERT IGNORE INTO notifications (event_key, user_id, workshop_id, registration_id, type, title, message, created_at)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)", [$event_key, $user_id, $workshop_id, $reg_id, $type, $title, $message, now()])->affected_rows;
    if (!$new) {
        return null;
    }
    q("INSERT INTO notification_logs (notification_id, recipient, created_at)
       SELECT ?, email, ? FROM users WHERE id = ?", [$conn->insert_id, now(), $user_id]);
    return $conn->insert_id;
}

// Sends the given email records (call AFTER the change is committed). Returns counts.
function deliver(array $log_ids)
{
    $result = ['total' => count($log_ids), 'Sent' => 0, 'Failed' => 0, 'Pending' => 0];
    if (!mail_configured()) {
        foreach ($log_ids as $id) {
            q("UPDATE notification_logs SET error = 'Email service is not configured.' WHERE id = ? AND status = 'Pending'", [$id]);
            $result['Pending']++;
        }
        return $result;
    }
    set_time_limit(0);
    ignore_user_abort(true);
    foreach ($log_ids as $id) {
        // Claim the row first so a double click cannot send the same email twice.
        $claimed = q("UPDATE notification_logs SET status = 'Sending', attempts = attempts + 1, last_attempt_at = ?
                      WHERE id = ? AND (status IN ('Pending','Failed') OR (status = 'Sending' AND last_attempt_at < ?))",
                     [now(), $id, date('Y-m-d H:i:s', time() - 600)])->affected_rows;
        if (!$claimed) {
            continue;
        }
        $m = row("SELECT l.recipient, n.title, n.message FROM notification_logs l
                  JOIN notifications n ON n.id = l.notification_id WHERE l.id = ?", [$id]);
        $error = send_mail($m['recipient'], $m['title'], $m['message']);
        $status = $error === null ? 'Sent' : 'Failed';
        q("UPDATE notification_logs SET status = ?, error = ?, sent_at = ? WHERE id = ?",
          [$status, $error, $error === null ? now() : null, $id]);
        $result[$status]++;
    }
    return $result;
}

function delivery_text($r)
{
    if (!$r['total']) {
        return "No participants needed to be notified.";
    }
    return "{$r['total']} notified in the system. Email: {$r['Sent']} sent, {$r['Failed']} failed, {$r['Pending']} pending"
         . ($r['Pending'] ? " (email is not configured)" : "") . ".";
}

// Waitlisted people (oldest first) move into open slots. Must run inside tx(). Returns log ids.
function fill_open_slots($workshop_id)
{
    $ws = lock_workshop($workshop_id);
    if (!$ws || !is_open($ws)) {
        return [];
    }
    $open = (int) $ws['max_slots'] - slots_taken($workshop_id);
    if ($open <= 0) {
        return [];
    }
    $logs = [];
    foreach (rows("SELECT id, user_id FROM registrations WHERE workshop_id = ? AND status = 'Waitlisted' ORDER BY id LIMIT " . $open, [$workshop_id]) as $r) {
        q("UPDATE registrations SET status = 'Confirmed' WHERE id = ?", [$r['id']]);
        log_status('registration', $workshop_id, $r['id'], 'Waitlisted', 'Confirmed', 'A slot became available');
        $logs[] = notify("promoted:{$r['id']}", $r['user_id'], $workshop_id, $r['id'], 'confirmed', 'Your Registration is Confirmed',
            "A slot opened and you are now Confirmed for \"{$ws['title']}\" on " . schedule_text($ws['event_date'], $ws['start_time'], $ws['end_time']) . ".");
    }
    return array_filter($logs);
}

// Cancel ONE registration. The workshop and other participants are not cancelled.
// Returns the email log ids, or null if there was nothing to cancel.
function cancel_registration($id, $reason, $by, $notify = true)
{
    return tx(function () use ($id, $reason, $by, $notify) {
        $r = row("SELECT workshop_id FROM registrations WHERE id = ?", [$id]);
        if (!$r) {
            return null;
        }
        $ws = lock_workshop($r['workshop_id']);
        $reg = row("SELECT * FROM registrations WHERE id = ? FOR UPDATE", [$id]);
        if ($reg['status'] === 'Cancelled') {
            return null;
        }
        q("UPDATE registrations SET status = 'Cancelled', cancel_reason = ?, cancelled_at = ? WHERE id = ?", [$reason, now(), $id]);
        log_status('registration', $ws['id'], $id, $reg['status'], 'Cancelled', $reason, $by);
        $logs = [];
        if ($notify) {
            $hid = row("SELECT MAX(id) AS id FROM status_history WHERE registration_id = ?", [$id])['id'];
            $logs[] = notify("rcancel:$hid", $reg['user_id'], $ws['id'], $id, 'registration_cancelled', 'Registration Cancellation Notice',
                "Your registration for \"{$ws['title']}\" (" . schedule_text($ws['event_date'], $ws['start_time'], $ws['end_time'])
                . ") has been cancelled. The workshop itself is not affected.\nReason: $reason");
        }
        return array_merge(array_filter($logs), fill_open_slots($ws['id']));
    });
}

// Admin sets a registration to Confirmed or Rescheduled. Returns [error, log ids].
function set_registration_status($id, $new, $reason, $by)
{
    return tx(function () use ($id, $new, $reason, $by) {
        $r = row("SELECT workshop_id FROM registrations WHERE id = ?", [$id]);
        if (!$r || !in_array($new, ACTIVE_STATUSES, true)) {
            return ['Invalid request.', []];
        }
        $ws = lock_workshop($r['workshop_id']);
        $reg = row("SELECT * FROM registrations WHERE id = ? FOR UPDATE", [$id]);
        if ($reg['status'] === $new) {
            return ["The registration is already $new.", []];
        }
        if ($ws['status'] === 'Cancelled') {
            return ['This workshop is cancelled.', []];
        }
        if (!in_array($reg['status'], ACTIVE_STATUSES, true)) {
            if (slots_taken($ws['id']) >= $ws['max_slots']) {
                return ['The workshop is full.', []];
            }
            if (row("SELECT id FROM registrations WHERE user_id = ? AND workshop_id = ? AND id <> ? AND status <> 'Cancelled'", [$reg['user_id'], $ws['id'], $id])) {
                return ['This participant already has another registration for this workshop.', []];
            }
        }
        q("UPDATE registrations SET status = ?, cancel_reason = NULL, cancelled_at = NULL WHERE id = ?", [$new, $id]);
        log_status('registration', $ws['id'], $id, $reg['status'], $new, $reason, $by);
        $hid = row("SELECT MAX(id) AS id FROM status_history WHERE registration_id = ?", [$id])['id'];
        $log = notify("rstatus:$hid", $reg['user_id'], $ws['id'], $id, 'registration_status', "Registration Status: $new",
            "Your registration for \"{$ws['title']}\" is now $new. Schedule: " . schedule_text($ws['event_date'], $ws['start_time'], $ws['end_time'])
            . " at " . venue_text($ws) . "." . ($reason !== '' ? "\nNote: $reason" : ''));
        return [null, array_filter([$log])];
    });
}

function affected_registrations($workshop_id)
{
    return rows("SELECT id, user_id, status FROM registrations WHERE workshop_id = ? AND status <> 'Cancelled'", [$workshop_id]);
}

// Cancel the ENTIRE workshop. Registrations keep their own status. Returns [error, log ids].
function cancel_workshop($id, $reason, $by)
{
    return tx(function () use ($id, $reason, $by) {
        $ws = lock_workshop($id);
        if (!$ws || in_array($ws['status'], ['Cancelled', 'Completed'], true)) {
            return ['Only a workshop that is not already cancelled or completed can be cancelled.', []];
        }
        q("UPDATE workshops SET status = 'Cancelled', cancel_reason = ?, cancelled_at = ?, cancelled_by = ? WHERE id = ?", [$reason, now(), $by, $id]);
        log_status('workshop', $id, null, $ws['status'], 'Cancelled', $reason, $by);
        $logs = [];
        foreach (affected_registrations($id) as $r) {
            $logs[] = notify("wcancel:$id", $r['user_id'], $id, $r['id'], 'workshop_cancelled', 'Workshop Cancellation Notice',
                "The workshop \"{$ws['title']}\" has been CANCELLED.\nOriginal schedule: "
                . schedule_text($ws['event_date'], $ws['start_time'], $ws['end_time']) . " at " . venue_text($ws) . "\nReason: $reason");
        }
        return [null, array_filter($logs)];
    });
}

// Change date / time / venue of a workshop. Returns [error, log ids].
function reschedule_workshop($id, $date, $start, $end, $venue_id, $reason, $by)
{
    return tx(function () use ($id, $date, $start, $end, $venue_id, $reason, $by) {
        global $conn;
        $ws = lock_workshop($id);
        $venue = row("SELECT * FROM venues WHERE id = ?", [$venue_id]);
        if (!$ws || in_array($ws['status'], ['Cancelled', 'Completed'], true)) {
            return ['A cancelled or completed workshop cannot be rescheduled.', []];
        }
        $d = DateTime::createFromFormat('!Y-m-d', $date);
        if (!$venue || !$d || $d->format('Y-m-d') !== $date
            || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $start) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $end) || $end <= $start) {
            return ['Enter a valid date, time range (end after start) and venue.', []];
        }
        if ($date === $ws['event_date'] && "$start:00" === $ws['start_time'] && "$end:00" === $ws['end_time'] && (int) $venue_id === (int) $ws['venue_id']) {
            return ['The schedule and venue are unchanged.', []];
        }
        if ("$date $start:00" <= now()) {
            return ['The new schedule must be in the future.', []];
        }
        if (row("SELECT a.id FROM attendance a JOIN registrations r ON r.id = a.registration_id WHERE r.workshop_id = ? LIMIT 1", [$id])) {
            return ['Attendance has already been recorded, so this workshop cannot be rescheduled.', []];
        }
        q("INSERT INTO workshop_schedule_history (workshop_id, old_date, old_start, old_end, old_venue_id, new_date, new_start, new_end, new_venue_id, reason, changed_by, changed_at)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
          [$id, $ws['event_date'], $ws['start_time'], $ws['end_time'], $ws['venue_id'], $date, $start, $end, $venue_id, $reason, $by, now()]);
        $history_id = $conn->insert_id;
        q("UPDATE workshops SET event_date = ?, start_time = ?, end_time = ?, venue_id = ?, status = 'Rescheduled' WHERE id = ?",
          [$date, $start, $end, $venue_id, $id]);
        log_status('workshop', $id, null, $ws['status'], 'Rescheduled', $reason, $by);
        $logs = [];
        foreach (affected_registrations($id) as $r) {
            if ($r['status'] === 'Confirmed') {
                q("UPDATE registrations SET status = 'Rescheduled' WHERE id = ?", [$r['id']]);
                log_status('registration', $id, $r['id'], 'Confirmed', 'Rescheduled', 'Workshop rescheduled', $by);
            }
            $logs[] = notify("resched:$history_id", $r['user_id'], $id, $r['id'], 'workshop_rescheduled', 'Important: Workshop Schedule Update',
                "The workshop \"{$ws['title']}\" has been RESCHEDULED.\n\nPrevious schedule: " . schedule_text($ws['event_date'], $ws['start_time'], $ws['end_time'])
                . " at " . venue_text($ws) . "\nNew schedule: " . schedule_text($date, $start, $end) . " at " . venue_text($venue)
                . ($reason !== '' ? "\nReason: $reason" : ''));
        }
        return [null, array_filter($logs)];
    });
}

// Attended / Absent with audit history. Returns an error message or null.
function mark_attendance($reg_id, $status, $by)
{
    return tx(function () use ($reg_id, $status, $by) {
        $r = row("SELECT r.status, r.workshop_id, w.status AS ws_status, w.event_date
                  FROM registrations r JOIN workshops w ON w.id = r.workshop_id WHERE r.id = ? FOR UPDATE", [$reg_id]);
        if (!$r || !in_array($status, ['Attended', 'Absent'], true)) {
            return 'Invalid request.';
        }
        if (!in_array($r['status'], ACTIVE_STATUSES, true) || $r['ws_status'] === 'Cancelled') {
            return 'Attendance is only recorded for active registrations in workshops that are not cancelled.';
        }
        if ($r['event_date'] > date('Y-m-d')) {
            return 'Attendance can only be marked on or after the workshop date (' . $r['event_date'] . ').';
        }
        $old = row("SELECT status FROM attendance WHERE registration_id = ?", [$reg_id])['status'] ?? null;
        if ($old !== $status) {
            q("INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (?, ?, ?, ?)
               ON DUPLICATE KEY UPDATE status = VALUES(status), marked_by = VALUES(marked_by), marked_at = VALUES(marked_at)",
              [$reg_id, $status, $by, now()]);
            log_status('attendance', $r['workshop_id'], $reg_id, $old, $status, null, $by);
        }
        return null;
    });
}

// Participant (or admin, for themself) signs up. Returns [error, message].
function register_for_workshop($user_id, $workshop_id)
{
    return tx(function () use ($user_id, $workshop_id) {
        global $conn;
        $ws = lock_workshop($workshop_id);
        if (!$ws || !is_open($ws)) {
            return ['Registration is closed for this workshop.', null];
        }
        if (row("SELECT id FROM registrations WHERE user_id = ? AND workshop_id = ? AND status <> 'Cancelled' FOR UPDATE", [$user_id, $workshop_id])) {
            return ['You are already registered for this workshop.', null];
        }
        $status = slots_taken($workshop_id) < $ws['max_slots'] ? 'Confirmed' : 'Waitlisted';
        $old = row("SELECT id FROM registrations WHERE user_id = ? AND workshop_id = ? ORDER BY id DESC LIMIT 1", [$user_id, $workshop_id]);
        if ($old) { // signing up again reuses the cancelled record; the history keeps the cancellation
            $reg_id = $old['id'];
            q("UPDATE registrations SET status = ?, cancel_reason = NULL, cancelled_at = NULL, registered_at = ? WHERE id = ?", [$status, now(), $reg_id]);
        } else {
            q("INSERT INTO registrations (user_id, workshop_id, status, registered_at) VALUES (?, ?, ?, ?)", [$user_id, $workshop_id, $status, now()]);
            $reg_id = $conn->insert_id;
        }
        log_status('registration', $workshop_id, $reg_id, $old ? 'Cancelled' : null, $status, 'Self-registration', $user_id);
        if (!row("SELECT id FROM payments WHERE registration_id = ?", [$reg_id])) {
            q("INSERT INTO payments (registration_id, amount, payment_status) VALUES (?, ?, 'Unpaid')", [$reg_id, $ws['fee']]);
        }
        if ($ws['fee'] == 0) {
            q("UPDATE payments SET payment_status = 'Paid', payment_method = 'Free', reference_number = ?, payment_date = ?
               WHERE registration_id = ? AND payment_status <> 'Paid'", ["FREE-$reg_id", now(), $reg_id]);
        } else {
            q("UPDATE payments SET amount = ? WHERE registration_id = ? AND payment_status = 'Unpaid'", [$ws['fee'], $reg_id]);
        }
        if ($status === 'Waitlisted') {
            return [null, 'The workshop is full. You have been added to the waitlist.'];
        }
        return [null, $ws['fee'] == 0 ? 'Registration successful! Free workshop automatically marked as Paid.'
                                      : 'Registration successful! Please click Pay Now to pay the workshop fee.'];
    });
}
