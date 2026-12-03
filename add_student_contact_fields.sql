-- Run once on existing databases to store student parent and home-area details.
ALTER TABLE tbl_students
  ADD COLUMN IF NOT EXISTS parent_name VARCHAR(255) NULL,
  ADD COLUMN IF NOT EXISTS home_area VARCHAR(255) NULL,
  ADD COLUMN IF NOT EXISTS parent_phone VARCHAR(50) NULL;
