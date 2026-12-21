-- Upgrades an EXISTING Workshop Registration database. Run ONCE, after taking a backup.
-- Keeps every existing row. 'Registered' becomes 'Confirmed'.

ALTER TABLE workshops
    ADD COLUMN start_time TIME NOT NULL DEFAULT '08:00:00' AFTER event_date,
    ADD COLUMN end_time TIME NOT NULL DEFAULT '17:00:00' AFTER start_time,
    ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'Upcoming',
    ADD COLUMN cancel_reason VARCHAR(500) NULL,
    ADD COLUMN cancelled_at DATETIME NULL,
    ADD COLUMN cancelled_by INT NULL,
    ADD CONSTRAINT fk_ws_cancelled_by FOREIGN KEY (cancelled_by) REFERENCES users(id),
    ADD CONSTRAINT chk_ws_status CHECK (status IN ('Upcoming','Ongoing','Completed','Cancelled','Rescheduled'));

ALTER TABLE registrations
    MODIFY status VARCHAR(20) NOT NULL DEFAULT 'Confirmed',
    ADD COLUMN cancel_reason VARCHAR(500) NULL,
    ADD COLUMN cancelled_at DATETIME NULL;
UPDATE registrations SET status = 'Confirmed' WHERE status = 'Registered';

-- One active registration per participant per workshop (cancelled rows are not "active").
ALTER TABLE registrations
    ADD COLUMN active_key TINYINT AS (IF(status <> 'Cancelled', 1, NULL)) VIRTUAL,
    ADD UNIQUE KEY uq_active_registration (user_id, workshop_id, active_key),
    ADD CONSTRAINT chk_reg_status CHECK (status IN ('Confirmed','Rescheduled','Cancelled','Waitlisted'));

-- Attendance now lives in its own table (registrations.attended is kept but no longer used).
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_id INT NOT NULL UNIQUE,
    status VARCHAR(10) NOT NULL,
    marked_by INT NULL,
    marked_at DATETIME NOT NULL,
    FOREIGN KEY (registration_id) REFERENCES registrations(id),
    FOREIGN KEY (marked_by) REFERENCES users(id),
    CONSTRAINT chk_att_status CHECK (status IN ('Attended','Absent'))
);
INSERT INTO attendance (registration_id, status, marked_at)
    SELECT id, 'Attended', NOW() FROM registrations WHERE attended = 1;

-- Audit trail for workshop, registration and attendance changes. changed_by NULL = automatic.
CREATE TABLE status_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entity VARCHAR(20) NOT NULL,
    workshop_id INT NOT NULL,
    registration_id INT NULL,
    old_status VARCHAR(20) NULL,
    new_status VARCHAR(20) NOT NULL,
    reason VARCHAR(500) NULL,
    changed_by INT NULL,
    changed_at DATETIME NOT NULL,
    FOREIGN KEY (workshop_id) REFERENCES workshops(id),
    FOREIGN KEY (registration_id) REFERENCES registrations(id),
    FOREIGN KEY (changed_by) REFERENCES users(id)
);

CREATE TABLE workshop_schedule_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    workshop_id INT NOT NULL,
    old_date DATE NOT NULL, old_start TIME NOT NULL, old_end TIME NOT NULL, old_venue_id INT NOT NULL,
    new_date DATE NOT NULL, new_start TIME NOT NULL, new_end TIME NOT NULL, new_venue_id INT NOT NULL,
    reason VARCHAR(500) NULL,
    changed_by INT NOT NULL,
    changed_at DATETIME NOT NULL,
    FOREIGN KEY (workshop_id) REFERENCES workshops(id),
    FOREIGN KEY (old_venue_id) REFERENCES venues(id),
    FOREIGN KEY (new_venue_id) REFERENCES venues(id),
    FOREIGN KEY (changed_by) REFERENCES users(id)
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_key VARCHAR(80) NOT NULL,
    user_id INT NOT NULL,
    workshop_id INT NOT NULL,
    registration_id INT NULL,
    type VARCHAR(30) NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME NOT NULL,
    read_at DATETIME NULL,
    UNIQUE KEY uq_event_user (event_key, user_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (workshop_id) REFERENCES workshops(id),
    FOREIGN KEY (registration_id) REFERENCES registrations(id)
);

-- One email delivery record per notification.
CREATE TABLE notification_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    notification_id INT NOT NULL UNIQUE,
    recipient VARCHAR(100) NOT NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'Pending',  -- Pending, Sending, Sent, Failed
    attempts INT NOT NULL DEFAULT 0,
    error VARCHAR(500) NULL,
    created_at DATETIME NOT NULL,
    last_attempt_at DATETIME NULL,
    sent_at DATETIME NULL,
    FOREIGN KEY (notification_id) REFERENCES notifications(id)
);
