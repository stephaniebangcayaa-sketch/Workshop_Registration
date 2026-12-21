<?php
// QR codes, attendance (QR / manual / CSV), attendance finalization and the administrator's
// registration tools (register, assign, remove). All changes go through these functions.

function pid($user_id)
{
    return sprintf('P-%05d', $user_id);
}

// "P-00012", "p12", "12" or "P-00012 · Maria Santos" -> 12; anything else -> null.
function parse_pid($text)
{
    return preg_match('/^\s*P?-?0*(\d{1,9})(?:\s.*)?$/iu', (string) $text, $m) ? (int) $m[1] : null;
}

function person_name($r)
{
    return full_name($r['first_name'], $r['middle_name'] ?? '', $r['last_name']);
}

// ---------------------------------------------------------------- QR codes

function new_qr_token()
{
    return 'WS-' . strtoupper(bin2hex(random_bytes(10)));
}

// Every registration has exactly one QR code. Returns its token (created on first use).
function ensure_qr($reg_id)
{
    $t = row("SELECT token FROM qr_codes WHERE registration_id = ?", [$reg_id]);
    if ($t) {
        return $t['token'];
    }
    for ($i = 0; $i < 5; $i++) {
        $token = new_qr_token();
        try {
            q("INSERT INTO qr_codes (registration_id, token, created_at) VALUES (?, ?, ?)", [$reg_id, $token, now()]);
            return $token;
        } catch (mysqli_sql_exception $e) {
            $t = row("SELECT token FROM qr_codes WHERE registration_id = ?", [$reg_id]);
            if ($t) {
                return $t['token']; // another request created it first
            }
        }
    }
    throw new RuntimeException('Could not create a QR code.');
}

// Registrations created by older scripts (e.g. raw SQL) get their QR code here.
function backfill_qr_codes()
{
    foreach (rows("SELECT r.id FROM registrations r LEFT JOIN qr_codes q ON q.registration_id = r.id WHERE q.id IS NULL") as $r) {
        ensure_qr($r['id']);
    }
}

// ---------------------------------------------------------------- Attendance

function attendance_counts($workshop_id)
{
    $r = row("SELECT COUNT(r.id) AS registered, COALESCE(SUM(a.status = 'Attended'), 0) AS present
              FROM registrations r LEFT JOIN attendance a ON a.registration_id = r.id
              WHERE r.workshop_id = ? AND r.status IN " . ACTIVE_SQL, [$workshop_id]);
    return ['registered' => (int) $r['registered'], 'present' => (int) $r['present']];
}

function att_result($result, $message, $extra = [])
{
    return ['result' => $result, 'message' => $message] + $extra;
}

// Records "Present" for one registration. $method: QR, Manual or CSV. $when: attendance datetime (default now).
// Returns ['result' => recorded|updated|duplicate|error, 'message' => ..., participant details].
// Rules: only active registrations of a workshop that is not cancelled and whose date has arrived;
// QR/manual check-in stops once attendance is finalized; a second scan is rejected as a duplicate.
function record_attendance($reg_id, $by, $method, $when = null)
{
    try {
        return tx(function () use ($reg_id, $by, $method, $when) {
            $r = row("SELECT r.id, r.status, r.user_id, r.workshop_id, w.title, w.status AS ws_status, w.event_date, w.attendance_finalized_at,
                             u.first_name, u.middle_name, u.last_name
                      FROM registrations r JOIN workshops w ON w.id = r.workshop_id JOIN users u ON u.id = r.user_id
                      WHERE r.id = ? FOR UPDATE", [$reg_id]);
            if (!$r) {
                return att_result('error', 'Registration not found.');
            }
            $info = ['participant' => person_name($r), 'pid' => pid($r['user_id']), 'workshop' => $r['title'], 'workshop_id' => (int) $r['workshop_id']];
            if ($r['ws_status'] === 'Cancelled') {
                return att_result('error', 'This workshop was cancelled.', $info);
            }
            if (!in_array($r['status'], ACTIVE_STATUSES, true)) {
                return att_result('error', "This registration is not active (status: {$r['status']}).", $info);
            }
            if ($r['event_date'] > date('Y-m-d')) {
                return att_result('error', 'Attendance opens on ' . date('M d, Y', strtotime($r['event_date'])) . '.', $info);
            }
            if ($r['attendance_finalized_at'] !== null && $method !== 'CSV') {
                return att_result('error', 'Attendance for this workshop is already finalized.', $info);
            }
            $at = $when ?: now();
            $old = row("SELECT status, attended_at, marked_at FROM attendance WHERE registration_id = ?", [$reg_id]);
            if ($old && $old['status'] === 'Attended') {
                $first = $old['attended_at'] ?: $old['marked_at'];
                return att_result('duplicate', 'Already recorded as Present on ' . date('M d, Y g:i A', strtotime($first)) . '.', $info + ['at' => $first]);
            }
            q("INSERT INTO attendance (registration_id, status, marked_by, marked_at, method, attended_at) VALUES (?, 'Attended', ?, ?, ?, ?)
               ON DUPLICATE KEY UPDATE status = 'Attended', marked_by = VALUES(marked_by), marked_at = VALUES(marked_at),
                                       method = VALUES(method), attended_at = VALUES(attended_at)",
              [$reg_id, $by, now(), $method, $at]);
            log_status('attendance', $r['workshop_id'], $reg_id, $old['status'] ?? null, 'Attended', "Recorded by $method", $by);
            return att_result($old ? 'updated' : 'recorded', $old ? 'Changed from Absent to Present.' : 'Attendance recorded.', $info + ['at' => $at]);
        });
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        return att_result('error', 'Could not save the attendance. Please try again.');
    }
}

// QR scan. $workshop_id (optional) restricts scans to the workshop being held in this room.
function scan_attendance($code, $workshop_id, $by)
{
    $code = strtoupper(trim((string) $code));
    if ($code === '') {
        return att_result('error', 'No QR code was read.');
    }
    $r = row("SELECT q.registration_id, r.workshop_id, w.title FROM qr_codes q
              JOIN registrations r ON r.id = q.registration_id JOIN workshops w ON w.id = r.workshop_id WHERE q.token = ?", [$code]);
    if (!$r) {
        return att_result('error', 'Invalid QR code. It does not belong to any registration in this system.');
    }
    if ($workshop_id && (int) $r['workshop_id'] !== (int) $workshop_id) {
        return att_result('error', "This QR code is for \"{$r['title']}\", not the selected workshop.", ['workshop' => $r['title'], 'workshop_id' => (int) $r['workshop_id']]);
    }
    $res = record_attendance($r['registration_id'], $by, 'QR');
    if (isset($res['workshop_id'])) {
        $res['counts'] = attendance_counts($res['workshop_id']);
    }
    return $res;
}

// Fallback for a participant who has no QR code at hand: Participant ID + selected workshop.
function manual_checkin($pid_text, $workshop_id, $by)
{
    $uid = parse_pid($pid_text);
    if (!$uid || !$workshop_id) {
        return att_result('error', 'Select a workshop and enter a participant ID such as P-00012.');
    }
    $r = row("SELECT id FROM registrations WHERE user_id = ? AND workshop_id = ? AND status IN " . ACTIVE_SQL, [$uid, $workshop_id]);
    if (!$r) {
        return att_result('error', pid($uid) . ' has no active registration in the selected workshop.');
    }
    $res = record_attendance($r['id'], $by, 'Manual');
    if (isset($res['workshop_id'])) {
        $res['counts'] = attendance_counts($res['workshop_id']);
    }
    return $res;
}

// Finalizes attendance of a COMPLETED workshop: every active registration without an attendance record
// becomes Absent. Nobody is marked Absent before this point. Returns [error, number marked absent].
function finalize_attendance($workshop_id, $by)
{
    return tx(function () use ($workshop_id, $by) {
        $ws = lock_workshop($workshop_id);
        if (!$ws) {
            return ['Workshop not found.', 0];
        }
        if ($ws['status'] === 'Cancelled') {
            return ['A cancelled workshop has no attendance to finalize.', 0];
        }
        if ($ws['status'] !== 'Completed') {
            return ['Attendance can only be finalized after the workshop is Completed.', 0];
        }
        if ($ws['attendance_finalized_at'] !== null) {
            return ['Attendance for this workshop is already finalized.', 0];
        }
        $missing = rows("SELECT r.id FROM registrations r LEFT JOIN attendance a ON a.registration_id = r.id
                         WHERE r.workshop_id = ? AND r.status IN " . ACTIVE_SQL . " AND a.id IS NULL", [$workshop_id]);
        foreach ($missing as $m) {
            q("INSERT INTO attendance (registration_id, status, marked_by, marked_at, method, attended_at) VALUES (?, 'Absent', ?, ?, 'Auto', NULL)",
              [$m['id'], $by, now()]);
            log_status('attendance', $workshop_id, $m['id'], null, 'Absent', 'Automatic: no attendance recorded when finalized', $by);
        }
        q("UPDATE workshops SET attendance_finalized_at = ?, attendance_finalized_by = ? WHERE id = ?", [now(), $by, $workshop_id]);
        log_status('workshop', $workshop_id, null, 'Attendance open', 'Attendance finalized', count($missing) . ' marked Absent', $by);
        return [null, count($missing)];
    });
}

// Undo a finalization (e.g. it was done too early): automatic Absent records are removed again.
function reopen_attendance($workshop_id, $by)
{
    return tx(function () use ($workshop_id, $by) {
        $ws = lock_workshop($workshop_id);
        if (!$ws || $ws['attendance_finalized_at'] === null) {
            return 'Attendance is not finalized.';
        }
        q("DELETE a FROM attendance a JOIN registrations r ON r.id = a.registration_id
           WHERE r.workshop_id = ? AND a.method = 'Auto' AND a.status = 'Absent'", [$workshop_id]);
        q("UPDATE workshops SET attendance_finalized_at = NULL, attendance_finalized_by = NULL WHERE id = ?", [$workshop_id]);
        log_status('workshop', $workshop_id, null, 'Attendance finalized', 'Attendance open', 'Reopened by administrator', $by);
        return null;
    });
}

// Attendance state of a workshop row: 'Finalized' or 'Open'.
function attendance_state($ws)
{
    return !empty($ws['attendance_finalized_at']) ? 'Finalized' : 'Open';
}

// ---------------------------------------------------------------- Administrator registration tools

// A participant record created by staff (walk-in or CSV). It has no usable login; email/phone are optional.
function create_managed_participant($first, $middle, $last, $email, $phone, $source = 'admin', $import_key = null, $pw_hash = null)
{
    global $conn;
    for ($i = 0; $i < 5; $i++) {
        $username = $import_key ? strtolower($import_key) : 'adm' . bin2hex(random_bytes(5));
        try {
            q("INSERT INTO users (username, password, role, first_name, middle_name, last_name, email, phone, source, import_key)
               VALUES (?, ?, 'participant', ?, ?, ?, ?, ?, ?, ?)",
              [$username, $pw_hash ?: password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT), $first, $middle === '' ? null : $middle, $last,
               $email !== '' ? $email : $username . '@participants.workshop.local', $phone, $source, $import_key]);
            return (int) $conn->insert_id;
        } catch (mysqli_sql_exception $e) {
            if ($import_key) {
                throw $e;
            }
        }
    }
    throw new RuntimeException('Could not create the participant.');
}

// Administrator assigns an existing participant to a workshop. The workshop's own limit is enforced
// (no waitlisting here). Returns [error, registration id].
function admin_register($user_id, $workshop_id, $by, $reason = 'Registered by administrator')
{
    return tx(function () use ($user_id, $workshop_id, $by, $reason) {
        global $conn;
        $ws = lock_workshop($workshop_id);
        if (!$ws) {
            return ['Workshop not found.', null];
        }
        if (!in_array($ws['status'], ['Upcoming', 'Ongoing', 'Rescheduled'], true)) {
            return ["Registration is closed: the workshop is {$ws['status']}.", null];
        }
        if (!row("SELECT id FROM users WHERE id = ? AND role = 'participant'", [$user_id])) {
            return ['Participant not found.', null];
        }
        if (row("SELECT id FROM registrations WHERE user_id = ? AND workshop_id = ? AND status <> 'Cancelled' FOR UPDATE", [$user_id, $workshop_id])) {
            return [pid($user_id) . ' is already registered for this workshop.', null];
        }
        $taken = slots_taken($workshop_id);
        if ($taken >= $ws['max_slots']) {
            return ["This workshop is full ($taken / {$ws['max_slots']}). Remove a participant or raise its capacity first.", null];
        }
        $old = row("SELECT id FROM registrations WHERE user_id = ? AND workshop_id = ? ORDER BY id DESC LIMIT 1", [$user_id, $workshop_id]);
        if ($old) {
            $reg_id = $old['id'];
            q("UPDATE registrations SET status = 'Confirmed', cancel_reason = NULL, cancelled_at = NULL, registered_at = ? WHERE id = ?", [now(), $reg_id]);
        } else {
            q("INSERT INTO registrations (user_id, workshop_id, status, registered_at) VALUES (?, ?, 'Confirmed', ?)", [$user_id, $workshop_id, now()]);
            $reg_id = $conn->insert_id;
        }
        log_status('registration', $workshop_id, $reg_id, $old ? 'Cancelled' : null, 'Confirmed', $reason, $by);
        ensure_payment($reg_id, $ws['fee']);
        ensure_qr($reg_id);
        return [null, $reg_id];
    });
}

// Permanently removes a registration (and its QR code, payment and notices). The change stays in the
// status history. A participant record created by staff/CSV that has no other registration is removed too.
// A waitlisted participant is promoted into the freed slot. Returns [error, message, email log ids].
function remove_registration($reg_id, $by)
{
    $out = tx(function () use ($reg_id, $by) {
        $r = row("SELECT workshop_id FROM registrations WHERE id = ?", [$reg_id]);
        if (!$r) {
            return ['That registration no longer exists.', null, null];
        }
        $ws = lock_workshop($r['workshop_id']);
        $reg = row("SELECT r.*, u.first_name, u.middle_name, u.last_name, u.source FROM registrations r JOIN users u ON u.id = r.user_id
                    WHERE r.id = ? FOR UPDATE", [$reg_id]);
        if (!$reg) {
            return ['That registration no longer exists.', null, null];
        }
        if (in_array($ws['status'], ['Completed', 'Cancelled'], true)) {
            return ["Registrations of a {$ws['status']} workshop are kept for the records and cannot be removed.", null, null];
        }
        if (row("SELECT id FROM attendance WHERE registration_id = ? AND status = 'Attended'", [$reg_id])) {
            return ['Attendance was already recorded for this participant, so the registration cannot be removed.', null, null];
        }
        $name = person_name($reg) . ' (' . pid($reg['user_id']) . ')';
        q("DELETE l FROM notification_logs l JOIN notifications n ON n.id = l.notification_id WHERE n.registration_id = ?", [$reg_id]);
        q("DELETE FROM notifications WHERE registration_id = ?", [$reg_id]);
        q("UPDATE status_history SET registration_id = NULL WHERE registration_id = ?", [$reg_id]);
        q("DELETE FROM attendance WHERE registration_id = ?", [$reg_id]);
        q("DELETE FROM payments WHERE registration_id = ?", [$reg_id]);
        q("DELETE FROM qr_codes WHERE registration_id = ?", [$reg_id]);
        q("DELETE FROM registrations WHERE id = ?", [$reg_id]);
        log_status('registration', $ws['id'], null, $reg['status'], 'Removed', "Removed by administrator: $name", $by);
        $account = '';
        if (in_array($reg['source'], ['admin', 'import'], true)
            && !row("SELECT id FROM registrations WHERE user_id = ? LIMIT 1", [$reg['user_id']])) {
            q("DELETE l FROM notification_logs l JOIN notifications n ON n.id = l.notification_id WHERE n.user_id = ?", [$reg['user_id']]);
            q("DELETE FROM notifications WHERE user_id = ?", [$reg['user_id']]);
            q("DELETE FROM users WHERE id = ? AND role = 'participant'", [$reg['user_id']]);
            $account = ' The participant record was deleted as well.';
        }
        return [null, "$name was removed from \"{$ws['title']}\".$account", $ws['id']];
    });
    [$error, $message, $ws_id] = $out;
    if ($error) {
        return [$error, null, []];
    }
    $logs = tx(fn() => fill_open_slots($ws_id)); // promotes the oldest waitlisted person, if any
    return [null, $message, $logs];
}

// Deletes a staff-created participant that has no registration at all. Returns an error message or null.
function delete_participant($user_id)
{
    $u = row("SELECT id, source FROM users WHERE id = ? AND role = 'participant'", [$user_id]);
    if (!$u) {
        return 'Participant not found.';
    }
    if ($u['source'] === 'signup') {
        return 'This person created their own account, so it is kept.';
    }
    if (row("SELECT id FROM registrations WHERE user_id = ? LIMIT 1", [$user_id])) {
        return 'This participant still has registrations. Remove them from their workshops first.';
    }
    q("DELETE FROM users WHERE id = ?", [$user_id]);
    return null;
}

// ---------------------------------------------------------------- Categories

function ensure_category($name, $area = null)
{
    global $conn;
    $c = row("SELECT id FROM workshop_categories WHERE name = ?", [$name]);
    if ($c) {
        return [(int) $c['id'], false];
    }
    q("INSERT INTO workshop_categories (name, area) VALUES (?, ?)", [$name, $area]);
    return [(int) $conn->insert_id, true];
}
