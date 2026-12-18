-- Upgrade an EXISTING regist_db to the new ERD (run once, after migration_attendance.sql).
-- Skip this file if you re-import database.sql from scratch.
--   users.fullname   ->  first_name, middle_name, last_name
--   venues.location  ->  building, floor, room
USE regist_db;

-- ---------- users: split fullname ----------
ALTER TABLE users
    ADD COLUMN first_name  VARCHAR(50) NULL AFTER role,
    ADD COLUMN middle_name VARCHAR(50) NULL AFTER first_name,
    ADD COLUMN last_name   VARCHAR(50) NULL AFTER middle_name;

-- Best-effort split: first word = first name, the rest = last name.
UPDATE users
SET first_name = SUBSTRING_INDEX(TRIM(fullname), ' ', 1),
    last_name  = NULLIF(TRIM(SUBSTRING(TRIM(fullname), LENGTH(SUBSTRING_INDEX(TRIM(fullname), ' ', 1)) + 1)), '');
UPDATE users SET last_name = first_name WHERE last_name IS NULL;

-- Fix the sample accounts that have a multi-word surname / middle name.
UPDATE users SET first_name = 'Juan',  middle_name = NULL,    last_name = 'Dela Cruz' WHERE username = 'juandelacruz';
UPDATE users SET first_name = 'Maria', middle_name = 'Clara', last_name = 'Santos'    WHERE username = 'mariaclara';

ALTER TABLE users
    MODIFY first_name VARCHAR(50) NOT NULL,
    MODIFY last_name  VARCHAR(50) NOT NULL,
    DROP COLUMN fullname;

-- ---------- venues: split location ----------
ALTER TABLE venues
    ADD COLUMN building VARCHAR(100) NULL AFTER venue_name,
    ADD COLUMN floor    VARCHAR(20)  NULL AFTER building,
    ADD COLUMN room     VARCHAR(50)  NULL AFTER floor;

-- Generic fallback: keep the old text as the building, fill the rest with a placeholder.
UPDATE venues SET building = location, floor = 'N/A', room = 'N/A';

-- The three sample venues get proper values.
UPDATE venues SET building = 'Building A',        floor = '2nd Floor',    room = 'Auditorium'    WHERE venue_name = 'Main Audio-Visual Auditorium';
UPDATE venues SET building = 'Hospitality Wing',  floor = '1st Floor',    room = 'Room 104'      WHERE venue_name = 'Culinary & Baking Studio';
UPDATE venues SET building = 'Social Center',     floor = 'Ground Floor', room = 'Function Hall' WHERE venue_name = 'Community Function Hall';

ALTER TABLE venues
    MODIFY building VARCHAR(100) NOT NULL,
    MODIFY floor    VARCHAR(20)  NOT NULL,
    MODIFY room     VARCHAR(50)  NOT NULL,
    DROP COLUMN location;
