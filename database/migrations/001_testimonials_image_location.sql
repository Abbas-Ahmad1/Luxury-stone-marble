-- Migration 001 — testimonials: add customer image + location (Project Update Phase 7).
-- Fresh installs already get these columns from database.sql.
-- For an EXISTING database, run this once in phpMyAdmin (stone_marble_db).
-- It adds each column only if it is missing, and never deletes any record.
-- MySQL 8: no ADD COLUMN IF NOT EXISTS, so the check uses information_schema.
SET @db := DATABASE();
SET @has_image := (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'testimonials' AND COLUMN_NAME = 'image');
SET @has_location := (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'testimonials' AND COLUMN_NAME = 'location');
SET @sql_image := IF(@has_image = 0,
    'ALTER TABLE testimonials ADD COLUMN image VARCHAR(255) NULL AFTER customer_name', 'SELECT 1');
SET @sql_location := IF(@has_location = 0,
    'ALTER TABLE testimonials ADD COLUMN location VARCHAR(150) NULL AFTER image', 'SELECT 1');
PREPARE stmt1 FROM @sql_image; EXECUTE stmt1; DEALLOCATE PREPARE stmt1;
PREPARE stmt2 FROM @sql_location; EXECUTE stmt2; DEALLOCATE PREPARE stmt2;
