# MUBENDE SCHOOL MANAGEMENT SYSTEM - PROJECT DOCUMENTATION

**Project Name:** MUBENDE School Results Management System (SRMS)  
**Version:** 1.0  
**Date:** January 23, 2026  
**Location:** c:\xampp\htdocs\MUBENDE

---

https://mtzionss-management-system26.ct.ws/MUBENDE/?i=1

## TABLE OF CONTENTS

1. [Project Overview](#project-overview)
2. [System Architecture](#system-architecture)
3. [Technology Stack](#technology-stack)
4. [Database Schema](#database-schema)
5. [User Roles & Access Control](#user-roles--access-control)
6. [Module Descriptions](#module-descriptions)
7. [Key Features](#key-features)
8. [Configuration & Setup](#configuration--setup)
9. [File Structure](#file-structure)
10. [Security Considerations](#security-considerations)

---

## PROJECT OVERVIEW

The MUBENDE School Results Management System (SRMS) is a comprehensive web-based application designed to manage all aspects of a school's operations, including:

- **Academic Management:** Classes, subjects, terms, student results, and academic records
- **Student Management:** Registration, enrollment, subject selection, and student profiles
- **Staff Management:** Teachers, administrators, and academic staff
- **Financial Management:** Income, expenses, budgets, and student fees tracking
- **Attendance Tracking:** Student attendance records and management
- **Reporting:** Comprehensive reports in PDF format for various stakeholders

**Target Users:**
- School Administrators
- Academic Coordinators
- Teachers
- Students
- Accountants/Finance Staff

---

## SYSTEM ARCHITECTURE

### Architecture Pattern: Multi-Tier MVC

The system follows a traditional three-tier architecture:

1. **Presentation Layer:** HTML/CSS/JavaScript (Bootstrap framework)
2. **Business Logic Layer:** PHP server-side scripts
3. **Data Layer:** MySQL database

### Request Flow:

```
User → Login (index.php) → Authentication (core/auth.php) → Role-Based Dashboard → Module Pages → Database (PDO)
```

### Authentication & Session Management:

- **Login Method:** Email or Registration Number + Password
- **Session Storage:** PHP sessions + Cookies
- **Session Keys:** 
  - `__SRMS__logged` - User role level
  - `__SRMS__key` - Session ID for tracking
  - `__SRMS__staff/student` - User account ID
- **IP Tracking:** All logins are tracked with IP addresses
- **Session Cleanup:** Old sessions are deleted before creating new ones

---

## TECHNOLOGY STACK

### Backend:
- **Language:** PHP 7.4+
- **Database:** MySQL 5.7+ / MariaDB
- **Database Interface:** PDO (PHP Data Objects)
- **Email Service:** PHPMailer (with SMTP support)
- **PDF Generation:** TCPDF

### Frontend:
- **HTML5** with responsive design
- **CSS3** with Bootstrap 5 framework
- **JavaScript:** jQuery 3.7.0, Summernote (WYSIWYG editor)
- **UI Components:** Bootstrap Icons, DataTables, SweetAlert2

### Additional Libraries:
- **Select2** - Advanced select boxes
- **Summernote** - Rich text editor
- **KaTeX** - Mathematical expression rendering
- **WaitMe** - Loading animations

### Server Requirements:
- **PHP Modules Required:**
  - PDO extension
  - PDO MySQL driver
  - SPL (Standard PHP Library)
- **MySQL:** Version 5.7 or higher
- **PHP.ini Extensions:** mail, SMTP

---

## DATABASE SCHEMA

### Database Name: `mubende.sql`

#### Core Tables:

**1. tbl_school**
- Stores school metadata (name, logo, result system, result availability)

**2. tbl_staff**
- Administrators, Academic Coordinators, Teachers
- Fields: id, fname, lname, email, password, level, status, registration_number

**3. tbl_students**
- Student records with enrollment and parent/guardian contact details
- Fields: id, student_id, fname, mname, lname, gender, email, class, password, display_image, parent_name, home_area, parent_phone, level, status

**4. tbl_login_sessions**
- Tracks all user login sessions
- Fields: session_key, staff/student ID, ip_address, created_date

**5. tbl_terms**
- Academic terms/periods
- Fields: id, name, status, created_date

**6. tbl_classes**
- Classes/grades in the school
- Fields: id, name, status

**7. tbl_subjects**
- Stores the subject catalogue, including level, category, O-Level compulsory status, and notes
- Fields: id, name, level, category, is_compulsory_o_level, notes
- Seed the catalogue with:

```sql
INSERT INTO tbl_subjects (name, level, category, is_compulsory_o_level, notes) VALUES
-- Core / Languages
('English Language', 'Both', 'Language', TRUE, 'Compulsory at O-Level'),
('Literature in English', 'Both', 'Language', FALSE, 'Elective at O-Level'),
('Kiswahili', 'Both', 'Language', TRUE, 'Compulsory in S1-S2'),
('Luganda', 'Both', 'Language', FALSE, 'Local language elective'),
('French', 'Both', 'Language', FALSE, 'Foreign language'),
('Arabic', 'Both', 'Language', FALSE, 'Foreign language'),
('German', 'Both', 'Language', FALSE, 'Foreign language'),
('Chinese', 'Both', 'Language', FALSE, 'Foreign language'),
('Latin', 'Both', 'Language', FALSE, 'Foreign language'),
('Uganda Sign Language', 'O-Level', 'Language', FALSE, 'Special needs / elective'),

-- Mathematics
('Mathematics', 'Both', 'Mathematics', TRUE, 'Compulsory at O-Level'),
('Subsidiary Mathematics', 'A-Level', 'Mathematics', FALSE, 'Subsidiary subject'),

-- Sciences
('Physics', 'Both', 'Science', TRUE, 'Compulsory at O-Level'),
('Chemistry', 'Both', 'Science', TRUE, 'Compulsory at O-Level'),
('Biology', 'Both', 'Science', TRUE, 'Compulsory at O-Level'),
('General Science', 'O-Level', 'Science', FALSE, 'For learners with special needs'),
('Agriculture', 'Both', 'Science / Vocational', FALSE, 'Pre-vocational elective'),

-- Humanities / Social Sciences
('History and Political Education', 'Both', 'Humanities', TRUE, 'Compulsory at O-Level (History + Political Education)'),
('Geography', 'Both', 'Humanities', TRUE, 'Compulsory at O-Level'),
('Economics', 'A-Level', 'Humanities', FALSE, 'Principal subject'),
('Christian Religious Education (CRE)', 'Both', 'Religious Education', TRUE, 'Compulsory option in S1-S2'),
('Islamic Religious Education (IRE)', 'Both', 'Religious Education', TRUE, 'Compulsory option in S1-S2'),

-- Business / Entrepreneurship
('Entrepreneurship', 'Both', 'Business', TRUE, 'Compulsory in S1-S2'),

-- Vocational / Practical / Creative
('ICT (Information and Communication Technology)', 'Both', 'Vocational', FALSE, 'Elective / Subsidiary available'),
('Art and Design', 'Both', 'Creative Arts', FALSE, 'Formerly Fine Art'),
('Performing Arts', 'O-Level', 'Creative Arts', FALSE, 'Includes Music, Dance & Drama'),
('Technology and Design', 'O-Level', 'Vocational', FALSE, 'Includes Technical Drawing elements'),
('Nutrition and Food Technology', 'Both', 'Vocational', FALSE, 'Also called Foods and Nutrition'),
('Clothing and Textiles', 'A-Level', 'Vocational', FALSE, NULL),
('Physical Education', 'O-Level', 'Physical Education', TRUE, 'Compulsory in S1-S2'),
('Technical Drawing', 'A-Level', 'Vocational', FALSE, NULL),
('Wood Work', 'A-Level', 'Vocational', FALSE, NULL),
('Metal Work', 'A-Level', 'Vocational', FALSE, NULL),
('Music', 'A-Level', 'Creative Arts', FALSE, NULL),

-- Compulsory at A-Level
('General Paper', 'A-Level', 'General', FALSE, 'Compulsory for all A-Level students'),
('Subsidiary ICT', 'A-Level', 'Vocational', FALSE, 'Subsidiary subject');
```

**8. tbl_subject_combinations**
- Subject groupings for classes
- Fields: id, class, subjects (serialized), teacher, status

**9. tbl_student_selected_subjects**
- Student's chosen subjects per term
- Fields: id, student_id, subject_combination_id

**10. tbl_results**
- Examination results
- Fields: id, student_id, subject_id, term_id, marks, grade, status

**11. tbl_grade_system**
- Grading scale (A, B, C, etc.)
- Fields: id, grade_name, min_score, max_score, remark

**12. tbl_lower_grade_system**
- Lower classes grading system
- Fields: id, grade_name, min_score, max_score, remark

**13. tbl_attendance**
- Attendance sessions
- Fields: id, class_id, subject_id, date, teacher_id

**14. tbl_attendance_records**
- Individual student attendance
- Fields: id, attendance_id, student_id, status (present/absent)

**15. tbl_accountants**
- Finance staff records
- Fields: id, user_id, first_name, last_name, email, phone, designation, department, status

**16. tbl_transactions**
- All financial transactions (income/expenses)
- Fields: id, transaction_type, category, description, amount, reference_number, transaction_date, payment_method, status

**17. tbl_income_categories**
- Income classification (Tuition Fees, Donations, Grants, etc.)

**18. tbl_expense_categories**
- Expense classification (Salaries, Utilities, Maintenance, etc.)

**19. tbl_budgets**
- Budget allocation per category per fiscal year
- Fields: id, category_id, fiscal_year, budgeted_amount, spent_amount

**20. tbl_student_fees**
- Student fee payment tracking
- Fields: id, student_id, term_id, amount, status, payment_date

**21. tbl_financial_reports**
- Generated financial reports
- Fields: id, report_name, report_type, date_range, totals, generated_by

---

## USER ROLES & ACCESS CONTROL

### Role-Based Access Control (RBAC)

**Level 0: Administrator**
- Can manage all school operations
- Dashboard: Overview of system statistics
- Functions:
  - Register/manage teachers
  - Register/manage academic staff
  - Register/manage accountants
  - Bulk student registration/import
  - Manage all students
  - Academic configuration
  - System settings and SMTP configuration
  - Generate reports

**Level 1: Academic Coordinator**
- Manages academic operations
- Functions:
  - Manage academic terms
  - Create and manage classes
  - Manage subjects and subject combinations
  - Manage examination results (bulk and individual)
  - Promote students to next level
  - Generate academic reports
  - View student profiles
  - Announcements management

**Level 2: Teacher**
- Manages classroom activities
- Functions:
  - View assigned classes and subjects
  - Manage student attendance
  - Enter examination results
  - View student lists
  - Import results from spreadsheets
  - Export student records
  - View grading and division systems
  - View profile

**Level 3: Student**
- Accesses personal academic information
- Functions:
  - View personal profile
  - Select/view subjects
  - View examination results
  - View grading system
  - View division system
  - Change password
  - View dashboard with stats

**Level 4: Accountant**
- Manages financial operations
- Functions:
  - Record income transactions
  - Record expense transactions
  - Manage student fee payments
  - Create and manage budgets
  - Generate financial reports
  - View transaction history
  - Track income and expenses

---

## MODULE DESCRIPTIONS

### 1. ADMIN MODULE (`admin/`)

**Purpose:** System administration and overall control

**Key Pages:**
- `index.php` - Admin dashboard with system statistics
- `academic.php` - Manage academic staff
- `teachers.php` - Teacher registration and management
- `accountants.php` - Accountant registration and management
- `register_students.php` - Manual student registration
- `import_students.php` - Bulk import from CSV
- `manage_students.php` - Student record management
- `manage_results.php` - View and manage results
- `report.php` - Generate system reports
- `system.php` - System configuration
- `smtp.php` - Email settings configuration
- `profile.php` - Admin profile management

**Core Functionality:**
- User account management
- Academic term management
- System configuration
- Report generation

---

### 2. ACADEMIC MODULE (`academic/`)

**Purpose:** Academic operations management

**Key Pages:**
- `index.php` - Academic dashboard
- `terms.php` - Academic term management
- `classes.php` - Class management
- `subjects.php` - Subject catalog
- `combinations.php` - Subject combinations
- `manage_results.php` - Results entry interface
- `bulk_results.php` - Bulk results upload
- `individual_results.php` - Single student results
- `promote_students.php` - Student promotion utility
- `report.php` - Academic reports
- `announcement.php` - Create announcements
- `grading-system.php` - Display grading criteria
- `division-system.php` - Display division criteria
- `profile.php` - Academic staff profile

**Core Functionality:**
- Academic period management
- Results processing and entry
- Student progression
- Academic reporting

---

### 3. TEACHER MODULE (`teacher/`)

**Purpose:** Classroom and instruction management

**Key Pages:**
- `index.php` - Teacher dashboard
- `results.php` - Results entry
- `attendance.php` - Attendance recording
- `attendance-view.php` - View attendance records
- `students.php` - Class student lists
- `terms.php` - Available terms
- `list_students.php` - Detailed student lists
- `import_results.php` - Import results from file
- `export_students.php` - Export student data
- `profile.php` - Teacher profile
- `grading-system.php` - View grading system
- `division-system.php` - View division system

**Core Functionality:**
- Class attendance management
- Result data entry
- Student list management
- Grade tracking

---

### 4. STUDENT MODULE (`student/`)

**Purpose:** Student self-service portal

**Key Pages:**
- `index.php` - Student dashboard
- `view.php` - Personal profile
- `subjects.php` - Enrolled subjects
- `select_subjects.php` - Subject selection
- `results.php` - View examination results
- `grading-system.php` - View grading scale
- `division-system.php` - View division criteria
- `settings.php` - Change password

**Core Functionality:**
- Result viewing
- Subject selection
- Profile management
- Academic information access

---

### 5. ACCOUNTS MODULE (`accounts/`)

**Purpose:** Financial operations management

**Key Pages:**
- `index.php` - Accounts dashboard with financial overview
- `transactions.php` - Transaction log
- `income.php` - Record income
- `expenses.php` - Record expenses
- `student_fees.php` - Fee payment tracking
- `budgets.php` - Budget management
- `reports.php` - Financial reports

**Core Functionality:**
- Income/expense tracking
- Budget allocation
- Financial reporting
- Student fee collection monitoring

---

### 6. CORE MODULE (`core/`)

**Purpose:** System core functions

**Files:**
- `auth.php` - Authentication and login logic
- `forgot_pw.php` - Password recovery system

**Features:**
- User authentication via email or registration number
- Password verification
- Session creation and management
- Role-based redirect
- Password reset via email

---

## KEY FEATURES

### 1. Multi-User Role System
- 5 distinct user roles with specific permissions
- Role-based dashboard and navigation
- Granular access control

### 2. Academic Management
- Multiple academic terms support
- Flexible class system
- Subject combinations per class
- Student subject selection
- Comprehensive result management (individual and bulk)
- Automatic grading system

### 3. Student Management
- Student registration (manual and bulk import via CSV)
- Profile management
- Subject enrollment
- Attendance tracking
- Result viewing

### 4. Financial Management
- Income and expense tracking
- Customizable transaction categories
- Budget allocation and monitoring
- Student fee payment tracking
- Financial reporting (income statement, expense report, cash flow)
- Budget vs. actual analysis

### 5. Attendance System
- Class and subject-based attendance
- Attendance recording interface
- Attendance reports

### 6. Reporting & Analytics
- Academic reports (by class, term, student)
- Financial reports (income, expenses, budget analysis)
- PDF export capability
- Customizable date ranges

### 7. Communication
- Email notifications (password reset, announcements)
- SMTP configuration for custom email settings
- PHPMailer integration

### 8. Data Import/Export
- CSV student import
- CSV result import (teacher module)
- CSV student export
- PDF report export

### 9. Security Features
- Password hashing (bcrypt with PASSWORD_DEFAULT)
- Session management with IP tracking
- Session key validation
- Prepared SQL statements (PDO)
- SQL injection prevention

### 10. User Interface
- Responsive Bootstrap 5 design
- Mobile-friendly navigation
- DataTables for data display
- Sweet Alert for user feedback
- Loading animations
- Sidebar navigation

---

## CONFIGURATION & SETUP

### Database Configuration

File: `db/config.php`

```php
DEFINE('DBHost','localhost');
DEFINE('DBUser', 'root');
DEFINE('DBPass','');
DEFINE('DBName','mubende.sql');
DEFINE('DBCharset','utf8mb4');
DEFINE('DBCollation', 'utf8_general_ci');
DEFINE('DBPrefix', '');
```

**Timezone:** Africa/Kampala

### Email Configuration

File: `const/mail.php`

Configure SMTP settings for email functionality:
- SMTP Host
- SMTP Port
- Username/Password
- From email address

### School Configuration

File: `const/school.php`

Loads school metadata from database:
- School name (`WBName`)
- School logo (`WBLogo`)
- Result system type (`WBResSys`)
- Result availability (`WBResAvi`)

### Installation Steps

1. **Create Database:**
   ```sql
   CREATE DATABASE mubende.sql;
   ```

2. **Create Tables:**
   - Execute `create_table.sql`
   - Execute `create_accounts_tables.sql`
   - Execute `create_attendance_tables.sql`
   - Execute `create_student_fees_table.sql`
   - Execute `create_lower_grading.sql`

3. **Configure Database:**
   - Update `db/config.php` with actual credentials

4. **Configure Email:**
   - Update SMTP settings in `const/mail.php`

5. **Access Application:**
   - Navigate to `http://localhost/MUBENDE/`
   - Default login: admin@school.com / mickymike

---

## FILE STRUCTURE

```
MUBENDE/
├── index.php                          # Login page
├── logout.php                         # Logout handler
│
├── db/
│   └── config.php                    # Database configuration
│
├── config/
│   └── database.php                  # Alternative DB config
│
├── core/
│   ├── auth.php                      # Authentication logic
│   └── forgot_pw.php                 # Password recovery
│
├── const/
│   ├── school.php                    # School configuration
│   ├── check_session.php             # Session validation
│   ├── academic_dashboard.php        # Academic stats
│   ├── teacher_dashboard.php         # Teacher stats
│   ├── calculations.php              # Grade calculations
│   ├── check-export.php              # Export validation
│   ├── check-reply.php               # Reply validation
│   ├── mail.php                      # Email configuration
│   └── rand.php                      # Random string generation
│
├── admin/                            # Administrator module
│   ├── index.php                     # Dashboard
│   ├── academic.php                  # Academic staff
│   ├── teachers.php                  # Teacher management
│   ├── accountants.php               # Accountant management
│   ├── register_students.php         # Manual registration
│   ├── import_students.php           # Bulk import
│   ├── manage_students.php           # Student management
│   ├── manage_results.php            # Results management
│   ├── report.php                    # Reports
│   ├── system.php                    # System settings
│   ├── smtp.php                      # Email settings
│   ├── profile.php                   # Profile
│   ├── core/                         # Admin core functions
│   └── ...
│
├── academic/                         # Academic module
│   ├── index.php                     # Dashboard
│   ├── terms.php                     # Term management
│   ├── classes.php                   # Class management
│   ├── subjects.php                  # Subject management
│   ├── combinations.php              # Subject combinations
│   ├── manage_results.php            # Results entry
│   ├── bulk_results.php              # Bulk upload
│   ├── report.php                    # Reports
│   ├── promote_students.php          # Student promotion
│   ├── announcement.php              # Announcements
│   ├── profile.php                   # Profile
│   ├── core/                         # Academic core functions
│   └── ...
│
├── teacher/                          # Teacher module
│   ├── index.php                     # Dashboard
│   ├── results.php                   # Result entry
│   ├── attendance.php                # Attendance
│   ├── students.php                  # Student lists
│   ├── terms.php                     # Terms
│   ├── import_results.php            # Import results
│   ├── export_students.php           # Export students
│   ├── profile.php                   # Profile
│   ├── core/                         # Teacher core functions
│   └── ...
│
├── student/                          # Student module
│   ├── index.php                     # Dashboard
│   ├── view.php                      # Profile
│   ├── subjects.php                  # My subjects
│   ├── results.php                   # My results
│   ├── select_subjects.php           # Subject selection
│   ├── settings.php                  # Settings
│   ├── core/                         # Student core functions
│   └── ...
│
├── accounts/                         # Finance module
│   ├── index.php                     # Dashboard
│   ├── transactions.php              # Transactions
│   ├── income.php                    # Income records
│   ├── expenses.php                  # Expense records
│   ├── student_fees.php              # Fee tracking
│   ├── budgets.php                   # Budget management
│   ├── reports.php                   # Financial reports
│   ├── core/                         # Accounts core functions
│   └── ...
│
├── css/
│   ├── main.css                      # Main stylesheet
│   ├── icons.css                     # Icon styles
│   ├── karla.css                     # Font styles
│   └── karla/                        # Font files
│
├── js/
│   ├── jquery-3.7.0.min.js          # jQuery library
│   ├── bootstrap.min.js              # Bootstrap JS
│   ├── main.js                       # Main functionality
│   ├── forms.js                      # Form handling
│   ├── sweetalert2@11.js             # Alert library
│   └── plugins/                      # JS plugins
│
├── images/
│   ├── logo/                         # School logos
│   └── students/                     # Student photos
│
├── includes/
│   ├── auth.php                      # Auth include
│   └── sidebar.php                   # Sidebar template
│
├── templates/                        # HTML templates
│
├── loader/
│   ├── waitMe.js                     # Loading animation
│   └── waitMe.css                    # Loading styles
│
├── select2/                          # Select2 library
├── summernote/                       # WYSIWYG editor
├── tcpdf/                            # PDF generation
├── mail/                             # PHPMailer library
│
├── import_sheets/                    # CSV imports
│   ├── Form One.csv
│   ├── Form Two 2025.csv
│   └── Form Three 2025.csv
│
├── cdn.datatables.net/               # DataTables library
├── cdn.jsdelivr.net/                 # CDN resources
│
└── Database SQL Files:
    ├── create_table.sql              # Main tables
    ├── create_accounts_tables.sql    # Finance tables
    ├── create_attendance_tables.sql  # Attendance tables
    ├── create_student_fees_table.sql # Fee tables
    ├── create_lower_grading.sql      # Grading system
    ├── alter_table.php               # Table modifications
    ├── alter_grading.sql             # Grading alterations
    └── alter_table.php               # PHP alterations
```

---

## SECURITY CONSIDERATIONS

### Implemented Security Measures:

1. **Authentication:**
   - Secure login with email/registration number
   - Password hashing using bcrypt (PASSWORD_DEFAULT)
   - Session-based authentication
   - Cookie-based session tracking

2. **Authorization:**
   - Role-based access control (RBAC)
   - Session validation on every request
   - IP address tracking for suspicious activity detection

3. **Database Security:**
   - PDO prepared statements prevent SQL injection
   - Parameterized queries throughout
   - Database user with limited privileges

4. **Session Management:**
   - Unique session keys per login
   - Session expiration (4320 minutes = 72 hours)
   - Automatic logout and session cleanup

5. **Data Protection:**
   - HTTPS recommended for production
   - Input validation on all forms
   - Output escaping in templates

### Recommended Security Enhancements:

1. Implement HTTPS/SSL certificates
2. Add CSRF token validation on all forms
3. Implement rate limiting on login attempts
4. Add two-factor authentication (2FA)
5. Regular security audits and updates
6. Database backups and disaster recovery
7. Access logging and monitoring
8. Input sanitization for all user inputs
9. Regular password policy enforcement
10. Database encryption for sensitive data

---

## MAINTENANCE & SUPPORT

### Database Maintenance:
- Regular backups (daily recommended)
- Optimize tables periodically
- Monitor database size
- Clean up old session records

### Application Maintenance:
- Monitor error logs
- Update libraries and dependencies
- Regular security patches
- Performance optimization
- User feedback and issue tracking

### Support Contact:
- For technical issues, check logs in `/admin/system.php`
- Verify SMTP settings for email issues
- Check database connectivity for data-related issues
- Ensure proper file permissions on the server

---

## CONCLUSION

The MUBENDE School Results Management System is a comprehensive, role-based web application designed to streamline school operations. With its modular architecture, robust security features, and user-friendly interface, it provides an effective solution for managing academic, administrative, and financial aspects of a school.

The system is built on proven technologies (PHP, MySQL, Bootstrap) and follows best practices for web application development, making it maintainable, scalable, and secure for educational institutions.

---

**Document Version:** 1.0  
**Last Updated:** January 23, 2026  
**Status:** Complete
