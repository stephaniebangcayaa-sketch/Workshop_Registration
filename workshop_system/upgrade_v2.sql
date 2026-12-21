-- Upgrades an EXISTING Workshop Registration database to Version 2. Run ONCE, after taking a backup.
-- Requirement: the database already has the tables created by regist_db.sql / upgrade.sql.
-- Keeps every existing row: workshops, participants, registrations, payments, attendance, history.
-- After running it, sign in as admin and use Registrations > Import Participants CSV to load the
-- 20 workshops and 400 sample participants (the import creates any missing categories/workshops).

-- =====================================================================
-- Version 2: workshop categories, QR codes, QR/CSV attendance, capacity
-- =====================================================================

-- Workshop categories (a workshop belongs to one category).
CREATE TABLE workshop_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    area VARCHAR(40) NULL,                      -- Lifestyle, Cooking, Business, Family, Health
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
-- Existing workshops keep their free-text category; it becomes a real category row.
INSERT IGNORE INTO workshop_categories (name) SELECT DISTINCT category FROM workshops;

ALTER TABLE workshops
    ADD COLUMN category_id INT NULL AFTER category,
    ADD COLUMN attendance_finalized_at DATETIME NULL,
    ADD COLUMN attendance_finalized_by INT NULL,
    ADD CONSTRAINT fk_ws_category FOREIGN KEY (category_id) REFERENCES workshop_categories(id),
    ADD CONSTRAINT fk_ws_finalized_by FOREIGN KEY (attendance_finalized_by) REFERENCES users(id);
UPDATE workshops w JOIN workshop_categories c ON c.name = w.category SET w.category_id = c.id;

-- Where a participant record came from: 'signup' (self-registered), 'admin' (added by staff), 'import' (CSV).
-- import_key makes the participant CSV import repeatable without creating duplicates.
ALTER TABLE users
    ADD COLUMN source VARCHAR(10) NOT NULL DEFAULT 'signup',
    ADD COLUMN import_key VARCHAR(40) NULL,
    ADD UNIQUE KEY uq_user_import_key (import_key);

-- One unique QR code (token) per workshop registration.
CREATE TABLE qr_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_id INT NOT NULL UNIQUE,
    token VARCHAR(40) NOT NULL UNIQUE,
    created_at DATETIME NOT NULL,
    FOREIGN KEY (registration_id) REFERENCES registrations(id) ON DELETE CASCADE
);
INSERT INTO qr_codes (registration_id, token, created_at)
    SELECT id, CONCAT('WS-', UPPER(SUBSTRING(SHA2(CONCAT(UUID(), RAND(), id), 256), 1, 20))), NOW() FROM registrations;

-- How and when attendance was recorded. attended_at = when the person actually attended.
ALTER TABLE attendance
    ADD COLUMN method VARCHAR(10) NOT NULL DEFAULT 'Manual',
    ADD COLUMN attended_at DATETIME NULL,
    ADD CONSTRAINT chk_att_method CHECK (method IN ('QR','CSV','Manual','Auto'));
UPDATE attendance SET attended_at = marked_at WHERE status = 'Attended';
