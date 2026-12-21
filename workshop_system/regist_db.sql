-- Fresh database for the Workshop Registration System (code-based schema).
-- Import in phpMyAdmin (Import tab). Safe to re-run: it rebuilds regist_db from scratch.
-- Result: 0 participants, 1 admin account, 3 venues, 4 workshops.

DROP DATABASE IF EXISTS regist_db;
CREATE DATABASE regist_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE regist_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'participant',      -- 'admin' or 'participant'
    first_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50) NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL
);

CREATE TABLE venues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venue_name VARCHAR(100) NOT NULL,
    building VARCHAR(100) NOT NULL,
    floor VARCHAR(20) NOT NULL,
    room VARCHAR(50) NOT NULL,
    capacity INT NOT NULL
);

CREATE TABLE workshops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venue_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(80) NOT NULL,
    instructor VARCHAR(100) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    fee DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    max_slots INT NOT NULL,
    FOREIGN KEY (venue_id) REFERENCES venues(id)
);

CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    workshop_id INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Registered',     -- Registered, Waitlisted, Cancelled
    attended TINYINT(1) NOT NULL DEFAULT 0,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_reg_workshop (workshop_id, status),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (workshop_id) REFERENCES workshops(id)
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_id INT NOT NULL UNIQUE,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(30) NOT NULL DEFAULT 'Pending',
    payment_status VARCHAR(20) NOT NULL DEFAULT 'Unpaid', -- Unpaid, Pending (waiting for admin verification), Paid
    reference_number VARCHAR(50) NULL,
    payment_date DATETIME NULL,
    FOREIGN KEY (registration_id) REFERENCES registrations(id)
);

-- Admin account (same login as your current database).
INSERT INTO users (username, password, role, first_name, middle_name, last_name, email, phone) VALUES
('admin', '$2y$10$PKidkJqIvdHC/bTk614XUuLCRMeuAcou4f0cYCL0lhWzGbWC4LV4S', 'admin', 'System', NULL, 'Administrator', 'admin@school.edu.ph', '09170000001');

INSERT INTO venues (venue_name, building, floor, room, capacity) VALUES
('Main Audio-Visual Auditorium', 'Building A', '2nd Floor', 'Auditorium', 80),
('Culinary & Baking Studio', 'Hospitality Wing', '1st Floor', 'Room 104', 25),
('Community Function Hall', 'Social Center', 'Ground Floor', 'Function Hall', 60);

INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, fee, max_slots) VALUES
(1, 'Teenage Pregnancy Awareness Workshop', 'Health & Youth Advocacy', 'Dr. Elena Mendoza, MD', 'Interactive seminar on reproductive health and youth support.', '2026-12-18', 0.00, 50),
(2, 'Pastries & Baking Workshop', 'Culinary Arts', 'Chef Marco Villanueva', 'Hands-on baking session for croissants, tarts, and artisan bread.', '2026-12-20', 950.00, 20),
(3, 'Basic First Aid & Emergency Response', 'Health & Safety', 'Nurse Patricia Gomez, RN', 'Practical training in CPR, wound care, and emergency response.', '2026-12-23', 300.00, 35),
(3, 'Personal Financial Literacy & Budgeting', 'Life Skills', 'Prof. Ramon Castillo, CPA', 'Learn practical saving habits and starter budgeting.', '2026-12-28', 250.00, 40);

-- ===== Enhancements (same as upgrade.sql) =====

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
