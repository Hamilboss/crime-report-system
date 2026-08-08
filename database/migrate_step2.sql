-- Run this once only if you already imported the Step 1 schema before upgrading.
-- It preserves the old name columns while adding the fields used by Step 2.
ALTER TABLE users
  ADD COLUMN full_name VARCHAR(200) NULL AFTER role_id,
  ADD COLUMN state VARCHAR(100) NULL AFTER password_hash,
  ADD COLUMN lga VARCHAR(100) NULL AFTER state,
  ADD COLUMN last_login DATETIME NULL AFTER status,
  ADD COLUMN session_version INT UNSIGNED NOT NULL DEFAULT 1 AFTER last_login,
  ADD INDEX idx_users_status (status);

UPDATE users SET full_name = TRIM(CONCAT(first_name, ' ', last_name)) WHERE full_name IS NULL;
UPDATE users SET phone = 'Not set' WHERE phone IS NULL OR phone = '';
UPDATE users SET state = 'Not set' WHERE state IS NULL OR state = '';
UPDATE users SET lga = 'Not set' WHERE lga IS NULL OR lga = '';
ALTER TABLE users
  MODIFY first_name VARCHAR(100) NULL,
  MODIFY last_name VARCHAR(100) NULL,
  MODIFY full_name VARCHAR(200) NOT NULL,
  MODIFY phone VARCHAR(30) NOT NULL,
  MODIFY state VARCHAR(100) NOT NULL,
  MODIFY lga VARCHAR(100) NOT NULL;
