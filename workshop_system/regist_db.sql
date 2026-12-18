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
