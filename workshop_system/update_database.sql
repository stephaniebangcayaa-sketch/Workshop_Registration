-- ONLY needed if you keep your OLD database. If you import the new database.sql, you do not need this file.
-- Run this in phpMyAdmin (SQL tab) with the `regist_db` database selected.
-- TIP: Export a backup of regist_db first (Export > Go).

-- 1) Remove all participants so the Participants table / count starts at 0.
--    (Their payments and registrations go first, then the accounts.)
--    The admin account is NOT touched.
DELETE p FROM payments p
    JOIN registrations r ON r.id = p.registration_id
    JOIN users u ON u.id = r.user_id
    WHERE u.role = 'participant';

DELETE r FROM registrations r
    JOIN users u ON u.id = r.user_id
    WHERE u.role = 'participant';

DELETE FROM users WHERE role = 'participant';

-- 2) Restart the ID counters (MySQL keeps them above the highest remaining ID automatically).
ALTER TABLE payments      AUTO_INCREMENT = 1;
ALTER TABLE registrations AUTO_INCREMENT = 1;
ALTER TABLE users         AUTO_INCREMENT = 1;
