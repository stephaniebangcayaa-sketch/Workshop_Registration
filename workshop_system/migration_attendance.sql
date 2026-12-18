-- Run this once on an existing regist_db (skip if you re-import database.sql from scratch).
USE regist_db;

ALTER TABLE registrations
    ADD COLUMN IF NOT EXISTS attended TINYINT(1) NOT NULL DEFAULT 0 AFTER status;
