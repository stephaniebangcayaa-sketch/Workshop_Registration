<?php
// CSV importers: (1) participants + workshop registrations, (2) attendance records.
// Both are repeatable: importing the same file twice never creates duplicate records.

const IMPORT_MAX_BYTES = 2097152; // 2 MB
const IMPORT_MAX_ROWS  = 5000;

// Reads an uploaded/bundled CSV into [header => lowercase names, rows => [line number, [col => value]]].
// Returns [error, data].
function read_csv_file($path, array $aliases, array $required)
{
    if (!is_readable($path) || filesize($path) === 0) {
        return ['The file is empty or could not be read.', null];
    }
    if (filesize($path) > IMPORT_MAX_BYTES) {
        return ['The file is larger than 2 MB.', null];
    }
    $fh = fopen($path, 'r');
    $head = fgetcsv($fh, 0, ',', '"', '');
    if (!$head || (count($head) === 1 && trim((string) $head[0]) === '')) {
        fclose($fh);
        return ['The first row must contain the column names.', null];
    }
    $head[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $head[0]);
    $map = []; // canonical column => index
    foreach ($head as $i => $h) {
        $norm = trim(preg_replace('/[\s_\-]+/', ' ', strtolower(trim((string) $h))));
        foreach ($aliases as $canon => $names) {
            if ($norm === $canon || in_array($norm, $names, true)) {
                $map[$canon] ??= $i;
            }
        }
    }
    foreach ($required as $group) {            // each entry: one column, or [a, b] = at least one of them
        $group = (array) $group;
        if (!array_intersect($group, array_keys($map))) {
            fclose($fh);
            return ['Missing required column: ' . implode(' or ', array_map(fn($c) => ucwords($c), $group)) . '.', null];
        }
    }
    $rows = [];
    $line = 1;
    while (($cells = fgetcsv($fh, 0, ',', '"', '')) !== false) {
        $line++;
        if ($cells === [null] || trim(implode('', $cells)) === '') {
            continue; // blank line
        }
        if (count($rows) >= IMPORT_MAX_ROWS) {
            fclose($fh);
            return ['The file has more than ' . IMPORT_MAX_ROWS . ' rows.', null];
        }
        $row = [];
        foreach ($map as $canon => $i) {
            $row[$canon] = trim((string) ($cells[$i] ?? ''));
        }
        $rows[] = [$line, $row];
    }
    fclose($fh);
    if (!$rows) {
        return ['The file has no data rows.', null];
    }
    return [null, $rows];
}

// ---------------------------------------------------------------- Participants CSV

// Columns: workshop_number, workshop_category, workshop_title, participant_number, participant_name, attendance_status.
// Creates missing categories/workshops, then one participant + registration (+ payment + QR code) per row.
// Returns a report: ['title', 'lines' => summary lines, 'errors' => row messages, 'ok' => bool].
function import_participants_csv($path, $by)
{
    $aliases = [
        'workshop number'    => ['workshop no', 'workshop'],
        'workshop category'  => ['category'],
        'workshop title'     => ['title', 'workshop name'],
        'participant number' => ['participant no', 'number'],
        'participant name'   => ['name', 'full name'],
        'attendance status'  => ['attendance', 'status'],
    ];
    [$error, $rows] = read_csv_file($path, $aliases, ['workshop number', 'workshop title', 'participant number', 'participant name']);
    if ($error) {
        return ['title' => 'Participant import failed', 'ok' => false, 'lines' => [$error], 'errors' => []];
    }
    $venue = row("SELECT id FROM venues ORDER BY id LIMIT 1");
    if (!$venue) {
        return ['title' => 'Participant import failed', 'ok' => false, 'lines' => ['Add a venue first (Workshops page).'], 'errors' => []];
    }
    $errors = [];
    $n = ['rows' => count($rows), 'created' => 0, 'skipped' => 0, 'full' => 0, 'invalid' => 0, 'workshops' => 0, 'categories' => 0, 'ignored_status' => 0];
    $hash = password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT); // one unusable password for all imported people (fast)
    $ws_cache = [];

    try {
        tx(function () use ($rows, $by, $venue, $hash, &$errors, &$n, &$ws_cache) {
            global $conn;
            foreach ($rows as [$line, $r]) {
                $wn = $r['workshop number'];
                $pn = $r['participant number'];
                $title = $r['workshop title'];
                $name = preg_replace('/\s+/', ' ', $r['participant name']);
                if (!ctype_digit($wn) || !ctype_digit($pn) || $title === '' || $name === '') {
                    $errors[] = "Line $line: workshop number, workshop title, participant number and name are required (numbers must be whole numbers).";
                    $n['invalid']++;
                    continue;
                }
                $parts = explode(' ', $name, 2);
                if (count($parts) < 2 || check_name_parts($parts[0], '', $parts[1])) {
                    $errors[] = "Line $line: \"$name\" is not a valid first and last name.";
                    $n['invalid']++;
                    continue;
                }
                if (!in_array(strtolower($r['attendance status'] ?? ''), ['', 'not yet recorded'], true)) {
                    $n['ignored_status']++; // attendance always starts as Not Yet Recorded
                }
                // Workshop (and its category) -- created on first use.
                $ckey = strtolower($title);
                if (!isset($ws_cache[$ckey])) {
                    $ws = row("SELECT id, fee FROM workshops WHERE LOWER(title) = ? ORDER BY id LIMIT 1", [$ckey]);
                    if (!$ws) {
                        $cat_name = $r['workshop category'] !== '' ? $r['workshop category'] : $title;
                        [$cat_id, $new_cat] = ensure_category($cat_name);
                        $n['categories'] += $new_cat ? 1 : 0;
                        $day = date('Y-m-d', strtotime('+' . max(0, (int) $wn - 1) . ' days'));
                        q("INSERT INTO workshops (venue_id, title, category, category_id, instructor, description, event_date, start_time, end_time, fee, max_slots)
                           VALUES (?, ?, ?, ?, 'To be assigned', ?, ?, '09:00:00', '16:00:00', 0, ?)",
                          [$venue['id'], $title, $cat_name, $cat_id, "$title workshop.", $day, DEFAULT_CAPACITY]);
                        $ws = ['id' => $conn->insert_id, 'fee' => 0];
                        log_status('workshop', $ws['id'], null, null, 'Upcoming', 'Created by participant import', $by);
                        $n['workshops']++;
                    }
                    $ws_cache[$ckey] = $ws;
                }
                $ws = $ws_cache[$ckey];
                $key = sprintf('WS%02d-P%02d', (int) $wn, (int) $pn);

                $user = row("SELECT id FROM users WHERE import_key = ?", [$key]);
                if ($user) {
                    if (row("SELECT id FROM registrations WHERE user_id = ? AND workshop_id = ? AND status <> 'Cancelled'", [$user['id'], $ws['id']])) {
                        $n['skipped']++;   // imported earlier: never duplicated
                        continue;
                    }
                    $uid = (int) $user['id'];
                } else {
                    $uid = null;
                }
                $locked = lock_workshop($ws['id']);
                if (slots_taken($ws['id']) >= $locked['max_slots']) {
                    $errors[] = "Line $line: \"$title\" is full ({$locked['max_slots']} participants); $name was not added.";
                    $n['full']++;
                    continue;
                }
                if ($uid === null) {
                    $uid = create_managed_participant($parts[0], '', $parts[1], '', '', 'import', $key, $hash);
                }
                $old = row("SELECT id FROM registrations WHERE user_id = ? AND workshop_id = ? ORDER BY id DESC LIMIT 1", [$uid, $ws['id']]);
                if ($old) {
                    q("UPDATE registrations SET status = 'Confirmed', cancel_reason = NULL, cancelled_at = NULL, registered_at = ? WHERE id = ?", [now(), $old['id']]);
                    $reg_id = $old['id'];
                } else {
                    q("INSERT INTO registrations (user_id, workshop_id, status, registered_at) VALUES (?, ?, 'Confirmed', ?)", [$uid, $ws['id'], now()]);
                    $reg_id = $conn->insert_id;
                }
                log_status('registration', $ws['id'], $reg_id, null, 'Confirmed', 'Imported from CSV', $by);
                ensure_payment($reg_id, $locked['fee']);
                ensure_qr($reg_id);
                $n['created']++;
            }
        });
    } catch (Throwable $e) {
        error_log($e->getMessage());
        return ['title' => 'Participant import failed', 'ok' => false, 'lines' => ['A database error stopped the import and nothing was saved: ' . $e->getMessage()], 'errors' => []];
    }

    $lines = ["{$n['rows']} rows read.", "{$n['created']} participants registered (each with a unique ID and QR code).",
              "{$n['skipped']} already existed and were skipped (no duplicates created)."];
    if ($n['workshops'] || $n['categories']) {
        $lines[] = "{$n['workshops']} workshops and {$n['categories']} categories were created because they did not exist.";
    }
    if ($n['full']) { $lines[] = "{$n['full']} rows were not added because the workshop is full."; }
    if ($n['invalid']) { $lines[] = "{$n['invalid']} rows were invalid and skipped."; }
    if ($n['ignored_status']) { $lines[] = "{$n['ignored_status']} rows had an attendance status; it was ignored (attendance starts as Not Yet Recorded)."; }
    return ['title' => 'Participant import finished', 'ok' => !$n['invalid'] && !$n['full'], 'lines' => $lines, 'errors' => $errors];
}

// ---------------------------------------------------------------- Attendance CSV

function parse_import_date($s)
{
    foreach (['Y-m-d', 'm/d/Y', 'n/j/Y', 'd-m-Y', 'M j, Y', 'F j, Y'] as $fmt) {
        $d = DateTime::createFromFormat('!' . $fmt, $s);
        $err = DateTime::getLastErrors();
        if ($d && (!$err || ($err['warning_count'] === 0 && $err['error_count'] === 0))) {
            return $d->format('Y-m-d');
        }
    }
    return null;
}

function parse_import_time($s)
{
    foreach (['H:i', 'H:i:s', 'g:i A', 'g:i a', 'g:iA', 'h:i A', 'h:i:s A'] as $fmt) {
        $d = DateTime::createFromFormat('!' . $fmt, $s);
        $err = DateTime::getLastErrors();
        if ($d && (!$err || ($err['warning_count'] === 0 && $err['error_count'] === 0))) {
            return $d->format('H:i:s');
        }
    }
    return null;
}

function norm_name($s)
{
    return mb_strtolower(trim(preg_replace('/\s+/', ' ', (string) $s)));
}

// Columns: Participant ID, Participant Name, Workshop Title, Workshop Category, Attendance Status,
// Attendance Date, Attendance Time. Each row is matched to an existing active registration.
function import_attendance_csv($path, $by)
{
    $aliases = [
        'participant id'    => ['id', 'participant no', 'pid'],
        'participant name'  => ['name', 'full name'],
        'workshop title'    => ['workshop', 'title', 'workshop name'],
        'workshop category' => ['category'],
        'attendance status' => ['status', 'attendance'],
        'attendance date'   => ['date'],
        'attendance time'   => ['time'],
    ];
    [$error, $rows] = read_csv_file($path, $aliases, [['participant id', 'participant name'], 'workshop title', 'attendance status']);
    if ($error) {
        return ['title' => 'Attendance import failed', 'ok' => false, 'lines' => [$error], 'errors' => []];
    }
    $errors = [];
    $n = ['rows' => count($rows), 'recorded' => 0, 'updated' => 0, 'duplicate' => 0, 'invalid' => 0, 'notyet' => 0];
    $fail = function ($line, $msg) use (&$errors, &$n) {
        $errors[] = "Line $line: $msg";
        $n['invalid']++;
    };

    foreach ($rows as [$line, $r]) {
        $status = strtolower($r['attendance status'] ?? '');
        if (in_array($status, ['present', 'attended', 'p'], true)) {
            $status = 'Attended';
        } elseif (in_array($status, ['absent', 'a'], true)) {
            $status = 'Absent';
        } elseif (in_array($status, ['', 'not yet recorded'], true)) {
            $n['notyet']++;
            continue;
        } else {
            $fail($line, "Attendance Status \"{$r['attendance status']}\" must be Present, Absent or Not Yet Recorded.");
            continue;
        }

        $title = $r['workshop title'] ?? '';
        $wss = rows("SELECT id, title, category, event_date, start_time, status, attendance_finalized_at FROM workshops WHERE LOWER(title) = ?", [mb_strtolower($title)]);
        if (!$wss) {
            $fail($line, "Workshop \"$title\" was not found.");
            continue;
        }
        $ws = $wss[0];
        if (($r['workshop category'] ?? '') !== '' && norm_name($r['workshop category']) !== norm_name($ws['category'])) {
            $fail($line, "Workshop Category \"{$r['workshop category']}\" does not match the category of \"{$ws['title']}\" ({$ws['category']}).");
            continue;
        }

        // Match the participant: by ID, and/or by exact name, among ACTIVE registrations of that workshop.
        $uid = ($r['participant id'] ?? '') !== '' ? parse_pid($r['participant id']) : null;
        if (($r['participant id'] ?? '') !== '' && !$uid) {
            $fail($line, "Participant ID \"{$r['participant id']}\" is not valid (expected a value like P-00012).");
            continue;
        }
        $cands = rows("SELECT r.id, u.id AS user_id, u.first_name, u.middle_name, u.last_name FROM registrations r JOIN users u ON u.id = r.user_id
                       WHERE r.workshop_id = ? AND r.status IN " . ACTIVE_SQL . ($uid ? ' AND u.id = ?' : ''), $uid ? [$ws['id'], $uid] : [$ws['id']]);
        if (($r['participant name'] ?? '') !== '') {
            $cands = array_values(array_filter($cands, fn($c) => norm_name(person_name($c)) === norm_name($r['participant name'])));
        }
        if (!$cands) {
            $who = $uid ? pid($uid) : '"' . ($r['participant name'] ?? '') . '"';
            $fail($line, "$who is not registered (or the ID and name do not match) in \"{$ws['title']}\".");
            continue;
        }
        if (count($cands) > 1) {
            $fail($line, "\"{$r['participant name']}\" matches " . count($cands) . " participants in \"{$ws['title']}\"; add the Participant ID.");
            continue;
        }
        $reg_id = $cands[0]['id'];

        if ($status === 'Absent') {
            // Absent is only assigned once attendance is finalized (never before).
            if ($ws['attendance_finalized_at'] === null) {
                $fail($line, "Absent cannot be imported for \"{$ws['title']}\" until its attendance is finalized; absentees are marked automatically then.");
                continue;
            }
            $cur = row("SELECT status FROM attendance WHERE registration_id = ?", [$reg_id]);
            if ($cur && $cur['status'] === 'Absent') {
                $n['duplicate']++;
            } else {
                $fail($line, person_name($cands[0]) . ' is recorded as Present; an imported Absent will not overwrite it.');
            }
            continue;
        }

        // Present: validate date/time. Attendance can only be on the workshop date and not in the future.
        $date = ($r['attendance date'] ?? '') !== '' ? parse_import_date($r['attendance date']) : $ws['event_date'];
        if ($date === null) {
            $fail($line, "Attendance Date \"{$r['attendance date']}\" is not a valid date (use YYYY-MM-DD).");
            continue;
        }
        $time = ($r['attendance time'] ?? '') !== '' ? parse_import_time($r['attendance time']) : $ws['start_time'];
        if ($time === null) {
            $fail($line, "Attendance Time \"{$r['attendance time']}\" is not a valid time (use HH:MM).");
            continue;
        }
        if ($date !== $ws['event_date']) {
            $fail($line, "Attendance Date $date does not match the workshop date {$ws['event_date']}.");
            continue;
        }
        $when = "$date $time";
        if ($when > now()) {
            $fail($line, "Attendance $when is in the future.");
            continue;
        }
        $res = record_attendance($reg_id, $by, 'CSV', $when);
        if ($res['result'] === 'recorded') {
            $n['recorded']++;
        } elseif ($res['result'] === 'updated') {
            $n['updated']++;
        } elseif ($res['result'] === 'duplicate') {
            $n['duplicate']++;
        } else {
            $fail($line, $res['message']);
        }
    }

    $lines = ["{$n['rows']} rows read.", "{$n['recorded']} attendance records added."];
    if ($n['updated']) { $lines[] = "{$n['updated']} changed from Absent to Present."; }
    $lines[] = "{$n['duplicate']} duplicates ignored (already recorded).";
    if ($n['notyet']) { $lines[] = "{$n['notyet']} rows marked Not Yet Recorded were skipped."; }
    if ($n['invalid']) { $lines[] = "{$n['invalid']} rows were rejected (see below)."; }
    return ['title' => 'Attendance import finished', 'ok' => !$n['invalid'], 'lines' => $lines, 'errors' => $errors];
}
