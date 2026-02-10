-- Migration: Add file-related columns to `users` table
-- Location: migrations/alter_users_add_file_columns.sql
-- NOTE: Replace `jobmatch` with your database name if different.

/*
Option A (MySQL 8.0.16+): uses IF NOT EXISTS with ADD COLUMN.
Run this directly in a MySQL 8+ client:
*/

ALTER TABLE users
  ADD COLUMN IF NOT EXISTS profile_photo VARCHAR(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS resume VARCHAR(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS logo VARCHAR(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS ssm_certificate VARCHAR(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS id_proof VARCHAR(255) DEFAULT NULL;


/*
Option B (works on older MySQL versions): safe conditional ALTER using a stored procedure.
Run the whole block in a MySQL client. It will add each column only if it does not already exist.
*/

DELIMITER $$
CREATE PROCEDURE add_user_file_columns()
BEGIN
  IF NOT EXISTS(
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = 'jobmatch'
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'profile_photo'
  ) THEN
    ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) DEFAULT NULL;
  END IF;

  IF NOT EXISTS(
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = 'jobmatch'
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'resume'
  ) THEN
    ALTER TABLE users ADD COLUMN resume VARCHAR(255) DEFAULT NULL;
  END IF;

  IF NOT EXISTS(
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = 'jobmatch'
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'logo'
  ) THEN
    ALTER TABLE users ADD COLUMN logo VARCHAR(255) DEFAULT NULL;
  END IF;

  IF NOT EXISTS(
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = 'jobmatch'
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'ssm_certificate'
  ) THEN
    ALTER TABLE users ADD COLUMN ssm_certificate VARCHAR(255) DEFAULT NULL;
  END IF;

  IF NOT EXISTS(
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = 'jobmatch'
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'id_proof'
  ) THEN
    ALTER TABLE users ADD COLUMN id_proof VARCHAR(255) DEFAULT NULL;
  END IF;
END$$
DELIMITER ;

CALL add_user_file_columns();
DROP PROCEDURE IF EXISTS add_user_file_columns;

/*
Instructions:
- If you're on MySQL 8.0.16 or newer, run Option A.
- If you're on an older MySQL (e.g., 5.7), run Option B.
- Run these in your database client (phpMyAdmin, MySQL CLI, or Adminer).
- Back up your database before running migration on production.
*/
