-- mubende_database_schema.sql
-- Reconstructed schema for the MUBENDE project.
-- Note: This script builds the known schema from available SQL files and inferred PHP usage.

CREATE DATABASE IF NOT EXISTS `mubende` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `mubende`;

-- Core tables
CREATE TABLE IF NOT EXISTS tbl_classes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_terms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  status VARCHAR(50) DEFAULT '1'
);

CREATE TABLE IF NOT EXISTS tbl_subjects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS tbl_subject_combinations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class INT NOT NULL,
  subject INT NOT NULL,
  teacher INT,
  reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (class) REFERENCES tbl_classes(id) ON DELETE CASCADE,
  FOREIGN KEY (subject) REFERENCES tbl_subjects(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tbl_students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(100) UNIQUE,
  fname VARCHAR(255),
  mname VARCHAR(255),
  lname VARCHAR(255),
  gender VARCHAR(50),
  email VARCHAR(255) UNIQUE,
  class INT,
  password VARCHAR(255),
  display_image VARCHAR(255),
  parent_name VARCHAR(255),
  home_area VARCHAR(255),
  parent_phone VARCHAR(50),
  level INT DEFAULT 3,
  status VARCHAR(50) DEFAULT 'active',
  FOREIGN KEY (class) REFERENCES tbl_classes(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS tbl_staff (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fname VARCHAR(255) NOT NULL,
  lname VARCHAR(255) NOT NULL,
  gender VARCHAR(50),
  email VARCHAR(255) UNIQUE,
  password VARCHAR(255),
  level INT,
  status VARCHAR(50) DEFAULT 'active'
);

CREATE TABLE IF NOT EXISTS tbl_login_sessions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  session_key VARCHAR(255) NOT NULL,
  student INT,
  staff INT,
  ip_address VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_school (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  logo VARCHAR(255),
  res_sys VARCHAR(50),
  res_avi VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS tbl_smtp (
  id INT AUTO_INCREMENT PRIMARY KEY,
  server VARCHAR(255),
  username VARCHAR(255),
  password VARCHAR(255),
  port INT,
  encryption VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS tbl_announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  announcement TEXT,
  create_date DATETIME,
  level VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS tbl_grade_system (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  min INT NOT NULL,
  max INT NOT NULL,
  remark VARCHAR(255),
  category ENUM('senior','junior') DEFAULT 'senior'
);

CREATE TABLE IF NOT EXISTS tbl_division_system (
  id INT AUTO_INCREMENT PRIMARY KEY,
  division VARCHAR(100),
  min INT,
  max INT,
  min_point INT,
  max_point INT,
  points INT
);

CREATE TABLE IF NOT EXISTS tbl_exam_results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student INT NOT NULL,
  class INT NOT NULL,
  subject_combination INT NOT NULL,
  term INT NOT NULL,
  score INT,
  FOREIGN KEY (student) REFERENCES tbl_students(id) ON DELETE CASCADE,
  FOREIGN KEY (class) REFERENCES tbl_classes(id) ON DELETE CASCADE,
  FOREIGN KEY (subject_combination) REFERENCES tbl_subject_combinations(id) ON DELETE CASCADE,
  FOREIGN KEY (term) REFERENCES tbl_terms(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tbl_student_selected_subjects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT,
  subject_combination_id INT,
  FOREIGN KEY (student_id) REFERENCES tbl_students(id) ON DELETE CASCADE,
  FOREIGN KEY (subject_combination_id) REFERENCES tbl_subject_combinations(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tbl_student_fees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(50) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  payment_date DATE NOT NULL,
  payment_method VARCHAR(50),
  reference_number VARCHAR(100),
  term INT,
  description LONGTEXT,
  status VARCHAR(20) DEFAULT 'completed',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY (student_id),
  KEY (term),
  KEY (payment_date)
);

CREATE TABLE IF NOT EXISTS tbl_accountants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNIQUE,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE,
  phone VARCHAR(20),
  designation VARCHAR(100),
  department VARCHAR(100) DEFAULT 'Accounts',
  date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  status ENUM('active','inactive') DEFAULT 'active'
);

CREATE TABLE IF NOT EXISTS tbl_transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  transaction_type ENUM('income','expense') NOT NULL,
  category VARCHAR(100) NOT NULL,
  description TEXT,
  amount DECIMAL(10,2) NOT NULL,
  reference_number VARCHAR(100) UNIQUE,
  transaction_date DATE NOT NULL,
  payment_method VARCHAR(50),
  status ENUM('pending','completed','cancelled') DEFAULT 'completed',
  created_by INT,
  created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_by INT,
  updated_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_income_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(100) NOT NULL UNIQUE,
  description TEXT,
  status ENUM('active','inactive') DEFAULT 'active'
);

CREATE TABLE IF NOT EXISTS tbl_expense_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(100) NOT NULL UNIQUE,
  description TEXT,
  budget_limit DECIMAL(10,2),
  status ENUM('active','inactive') DEFAULT 'active'
);

CREATE TABLE IF NOT EXISTS tbl_budgets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  fiscal_year INT NOT NULL,
  budgeted_amount DECIMAL(10,2) NOT NULL,
  spent_amount DECIMAL(10,2) DEFAULT 0,
  status ENUM('active','inactive') DEFAULT 'active',
  created_by INT,
  created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_budget (category_id, fiscal_year)
);

CREATE TABLE IF NOT EXISTS tbl_financial_reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  report_name VARCHAR(100) NOT NULL,
  report_type ENUM('income_statement','expense_report','cash_flow','budget_analysis') NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  total_income DECIMAL(10,2),
  total_expenses DECIMAL(10,2),
  net_balance DECIMAL(10,2),
  generated_by INT,
  generated_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Data placeholders
INSERT INTO tbl_school (name, logo, res_sys, res_avi) VALUES ('Mubende School', 'school_logo1761817014.png', '1', '1');
INSERT INTO tbl_terms (name, status) VALUES ('Term 1', '1'), ('Term 2', '1'), ('Term 3', '1');
INSERT INTO tbl_grade_system (name, min, max, remark, category) VALUES
('A', 80, 100, 'Excellent', 'senior'),
('B', 70, 79, 'Very Good', 'senior'),
('C', 60, 69, 'Good', 'senior'),
('D', 50, 59, 'Credit', 'senior'),
('E', 40, 49, 'Pass', 'senior'),
('F', 0, 39, 'Fail', 'senior');

INSERT INTO tbl_income_categories (category_name, description) VALUES
('Tuition Fees', 'Student tuition payments'),
('Donations', 'Donations from donors')
ON DUPLICATE KEY UPDATE description = VALUES(description);

INSERT INTO tbl_expense_categories (category_name, description, budget_limit) VALUES
('Salaries','Staff salaries and wages', NULL),
('Utilities','Electricity, water, and other utilities', 50000)
ON DUPLICATE KEY UPDATE description = VALUES(description), budget_limit = VALUES(budget_limit);

-- Ensure `tbl_students` has `level` and `status` columns (for older existing installs)
ALTER TABLE tbl_students ADD COLUMN IF NOT EXISTS `level` INT DEFAULT 3;
ALTER TABLE tbl_students ADD COLUMN IF NOT EXISTS `status` VARCHAR(50) DEFAULT 'active';
ALTER TABLE tbl_students ADD COLUMN IF NOT EXISTS `parent_name` VARCHAR(255) NULL;
ALTER TABLE tbl_students ADD COLUMN IF NOT EXISTS `home_area` VARCHAR(255) NULL;
ALTER TABLE tbl_students ADD COLUMN IF NOT EXISTS `parent_phone` VARCHAR(50) NULL;

INSERT INTO tbl_classes (name)
SELECT 'Senior 1' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM tbl_classes WHERE name='Senior 1');
INSERT INTO tbl_classes (name)
SELECT 'Senior 2' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM tbl_classes WHERE name='Senior 2');
INSERT INTO tbl_classes (name)
SELECT 'Senior 3' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM tbl_classes WHERE name='Senior 3');
INSERT INTO tbl_classes (name)
SELECT 'Senior 4' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM tbl_classes WHERE name='Senior 4');

-- Default staff users (idempotent)
INSERT INTO tbl_staff (fname, lname, gender, email, password, level, status) VALUES
('Admin', 'User', 'Male', 'admin@school.com', '$2y$10$zxp5UX196RdBMnoSZmUwSOR3lGTb9y/JZbsq6WHJ2rUNNChlQ5xc2', 0, 'active'),
('Academic', 'Admin', 'Male', 'academic@school.com', '$2y$10$zxp5UX196RdBMnoSZmUwSOR3lGTb9y/JZbsq6WHJ2rUNNChlQ5xc2', 1, 'active'),
('Teacher', 'One', 'Male', 'teacher1@school.com', '$2y$10$qmMWIXz8pUKuAK5gru2wI.hEP.m.zwVlW.sBlLHdr13mvoLxAmGru', 2, 'active'),
('Accountant', 'One', 'Male', 'accountant@school.com', '$2y$10$S.GMRrbgaVQcgbcQgxbOvekqWbMr6EhZc3sgbh2zpov6gpHFfVXfC', 4, 'active')
ON DUPLICATE KEY UPDATE password = VALUES(password), level = VALUES(level), status = VALUES(status);

-- Default student (idempotent)
INSERT INTO tbl_students (student_id, fname, mname, lname, gender, email, class, password, display_image, level, status) VALUES
('S1001', 'John', '', 'Doe', 'Male', 'student1@school.com', (SELECT id FROM tbl_classes WHERE name='Senior 4' LIMIT 1), '$2y$10$ERSNixXAmmzGl7HiUjfDtOFmAgKswN0VFn54fsfDtCvoYScisV5ES', 'no_image.png', 3, 'active')
ON DUPLICATE KEY UPDATE password = VALUES(password), class = VALUES(class), email = VALUES(email), level = VALUES(level), status = VALUES(status);
