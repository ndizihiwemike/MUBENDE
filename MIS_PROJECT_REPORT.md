# MUBENDE SCHOOL MANAGEMENT INFORMATION SYSTEM
## Management Information System Project Report

**Submitted by:** [Student name]  
**Registration number:** [Registration number]  
**Course/unit:** [Course or unit]  
**Instructor:** [Instructor name]  
**Institution:** [Institution name]  
**Submission date:** [Date]

---

## Declaration

I declare that this report is my own academic work, prepared for the course stated above. Sources used in preparing it are acknowledged in the references.

**Name:** __________________________  
**Signature:** _____________________  
**Date:** __________________________

## Acknowledgement

I thank my instructor, the staff and users whose perspectives inform the requirements in this report, and everyone who contributed to the development and documentation of the MUBENDE School Management Information System.

## Abstract

This report examines the Management Information System (MIS) used by MUBENDE School to manage academic and related administrative information. The project is based on the MUBENDE School Results Management System (SRMS), a PHP and MySQL web application with modules for student and staff accounts, classes, subjects, terms, examination results, attendance, announcements, fees, and financial transactions. The report identifies stakeholder information needs, classifies decisions by management level, proposes fact-finding activities, and specifies functional and non-functional requirements. It also presents context and Level-0 data-flow diagrams, UML-style use-case, activity, sequence, and deployment diagrams, and an entity relationship model grounded in the available database schema. The report concludes with a user guide and technical overview. School-specific enrollment, staffing, and existing offline procedures should be confirmed with authorized school representatives before this report is submitted as a factual institutional profile.

## Table of Contents

1. [Introduction](#1-introduction)
2. [Organization Profile](#2-organization-profile)
3. [Stakeholders and Information Needs](#3-stakeholders-and-information-needs)
4. [Management Activities and Decisions](#4-management-activities-and-decisions)
5. [Requirements Fact-Finding](#5-requirements-fact-finding)
6. [Problem Statement and MIS Objectives](#6-problem-statement-and-mis-objectives)
7. [System Requirements](#7-system-requirements)
8. [System Models and Diagrams](#8-system-models-and-diagrams)
9. [Selected Software Documentation](#9-selected-software-documentation)
10. [Conclusion and Recommendations](#10-conclusion-and-recommendations)
11. [References](#11-references)

---

## 1. Introduction

A Management Information System collects, processes, stores, and distributes information to support an organization's operations and decisions. Schools need reliable information about students, classes, subjects, attendance, assessments, and finances. If such information is fragmented or handled inconsistently, staff may spend unnecessary time compiling records and managers may not receive timely summaries.

This case study concerns the MUBENDE School Management Information System, with particular focus on the Student Results Management System (SRMS). The project repository documents a browser-based application with role-specific areas for administrators, academic staff, teachers, students, and accounts staff. The diagrams and requirements below describe the system as it is represented in the project documentation and database files; proposed requirements are identified as targets rather than claims of already verified behavior.

## 2. Organization Profile

### 2.1 Purpose

MUBENDE School's purpose is to provide education and manage the academic and administrative activities that support teaching and learning. The SRMS supports the capture, organization, processing, and reporting of school information, especially student and examination records.

### 2.2 Structure

The organizational roles relevant to the system are:

- **Top management:** School head/principal and governing body.
- **Middle management:** Academic coordinator, heads of department, and accounts supervisor.
- **Operational staff:** Teachers, admissions/records personnel, examination staff, and accounts staff.
- **Learners:** Students who view their own academic information.
- **External stakeholders:** Parents/guardians and education authorities, where the school provides them with information or official reports.

These are role categories for the case study. The exact titles and reporting lines should be checked against the school's approved organization chart.

### 2.3 Size

The source code and schema do not provide a verified total for enrolled students, teachers, departments, or campuses. Insert the latest authorized figures before submission:

| Measure | School-confirmed figure |
|---|---|
| Enrolled students | [Insert verified number] |
| Teaching staff | [Insert verified number] |
| Administrative/accounts staff | [Insert verified number] |
| Classes/forms | [Insert verified number] |
| Campuses | [Insert verified number] |

### 2.4 Services

The application and its documented modules support or describe:

- Student registration, profiles, and class assignment.
- Class, subject, term, and subject-combination management.
- Examination-result entry, import, editing, and reporting.
- Configurable grading/division systems and result availability.
- Student and staff accounts, authentication, and password changes/reset.
- Attendance recording and attendance viewing.
- School announcements.
- Student-fee tracking, income/expense transactions, budgets, and financial reports.
- Report generation, including PDF output in documented reporting modules.

### 2.5 Current handling of information

The project is a web-based system implemented with PHP and MySQL. Its documentation describes role-based access, browser-based forms, database-backed records, and reporting. The available project files do not establish which records are still maintained on paper, whether the live deployment is in routine use, or how often information is backed up. Those points must be verified with school staff rather than assumed.

The system's documented request flow is: user login, authentication, role-specific dashboard, module operation, and database access. Some information is imported from spreadsheets, and reports can be prepared for viewing or printing. The school should confirm any parallel paper/spreadsheet workflow, approval procedures, retention rules, and backup arrangements.

## 3. Stakeholders and Information Needs

| Stakeholder | Management/role level | Information needed |
|---|---|---|
| Principal/school head | Top management | Enrollment and progression summaries, school-wide academic trends, attendance patterns, financial summaries, and exceptions requiring action. |
| Governing body | Top management | Periodic performance and finance summaries, policy-compliance information, risks, and resource needs. |
| Academic coordinator | Middle management | Results by class, subject, and term; grading configuration; subject/class coverage; performance trends; and unresolved result-entry issues. |
| Heads of department | Middle management | Subject-level results, assessment completion, class comparisons, and students needing academic support. |
| Accounts supervisor/bursar | Middle management | Fee-payment status, income and expenses, budget-versus-spend, transaction history, and financial reports. |
| Teachers | Operational staff | Assigned classes and subjects, student lists, assessment/result-entry screens, attendance records, and confirmation that submitted data was saved. |
| Admissions/records staff | Operational staff | Student identity and registration details, class assignments, active status, and student-record changes. |
| Accounts staff | Operational staff | Student fee records, receipts/payment references, income and expense entries, and transaction categories. |
| Students | Internal users | Their own profile, selected subjects where enabled, attendance where available, and released results/reports. |
| Parents/guardians | External users | Their learner's authorized results, attendance, and relevant school communications. A parent-facing account is a proposed stakeholder need; the repository documents student accounts but does not confirm a parent portal. |
| Education authorities/regulators | External users | Official student, attendance, and academic summaries required by applicable reporting rules, shared only through authorized channels. |

Access to identifiable student and financial information should be limited to users with a legitimate role and purpose.

## 4. Management Activities and Decisions

### 4.1 Operational level

Activities are routine, structured, and close to daily service delivery.

1. A teacher records examination scores for an assigned class and subject.
2. A teacher records attendance for a class session.

Operational decisions:

- Whether an incomplete or invalid score should be corrected or returned to the teacher for review.
- Whether a learner should be marked present, absent, or late for the recorded session.

### 4.2 Tactical level

Activities coordinate departments and terms, typically over weeks or a school term.

1. The academic coordinator reviews class and subject performance reports.
2. The accounts supervisor monitors fee collection and expenditure against budget.

Tactical decisions:

- Which subjects or classes need targeted academic support based on results.
- Whether spending or fee-follow-up actions need adjustment within the approved term budget.

### 4.3 Strategic level

Activities set longer-term priorities and resource direction.

1. School leadership evaluates multi-term academic and attendance trends.
2. The governing body considers investment in systems, staff development, and learning resources.

Strategic decisions:

- Which school-wide academic improvement priorities and targets should be adopted.
- Which long-term technology or staffing investments should be funded.

## 5. Requirements Fact-Finding

The following techniques are proposed for gathering and validating requirements. They should be conducted with consent and documented; they are not represented here as interviews or surveys already completed.

| Technique | Application | One advantage | One limitation |
|---|---|---|---|
| Semi-structured interviews | Interview teachers, academic leaders, records staff, accounts staff, and school leadership about current workflows and reporting needs. | Allows follow-up questions and clarification of exceptions. | Takes time to schedule and analyze; responses can reflect individual rather than shared practice. |
| Questionnaires | Ask staff and, where appropriate, students or guardians about access, report usefulness, and common pain points. | Can gather comparable feedback from many participants efficiently. | Low response rates or unclear answers can reduce reliability. |
| Observation | Observe a normal result-entry, attendance, or report-preparation workflow with permission. | Reveals the actual sequence of work and handoffs. | Observation may affect behavior and may not capture infrequent exceptions. |
| Document review | Review approved report formats, grading rules, attendance records, registration forms, and financial summaries. | Provides concrete examples of data fields and required outputs. | Documents may be outdated, incomplete, or inconsistent with current practice. |

### Proposed fact-finding questions

- Who may create, edit, approve, release, and view each record type?
- How are scores validated, grading rules applied, and results approved for release?
- What should happen when a student changes class or a result is corrected?
- Which reports are needed, by whom, and at what frequency?
- What internet access, device, language, and accessibility constraints apply?
- What are the school's approved data-retention, backup, and privacy procedures?

## 6. Problem Statement and MIS Objectives

### 6.1 Problem statement

School staff need to maintain and use accurate student, academic, attendance, and financial information across multiple workflows. Without consistent, authorized, and timely information management, registering data, entering results, checking records, and preparing reports can become delayed or error-prone. The MUBENDE SRMS addresses this need by providing a shared web application and database for defined school-management activities. The extent of any current delays, errors, or paper-based duplication must be measured with school stakeholders before it is stated as a confirmed institutional problem.

### 6.2 Overall objective

To support MUBENDE School's management and delivery of academic and administrative services through accurate, timely, accessible, and appropriately protected information.

### 6.3 Specific objectives

1. Maintain centralized student, staff, class, subject, and term records.
2. Support controlled recording, updating, and review of examination results.
3. Apply configured grading rules consistently and produce useful academic summaries.
4. Record attendance and make authorized attendance information retrievable.
5. Support student-fee and school-finance recording and reporting.
6. Provide role-appropriate access to records and reports.
7. Reduce repeated manual data entry and make routine information retrieval more efficient.
8. Establish measurable practices for data quality, access control, backup, and recovery.

## 7. System Requirements

### 7.1 Functional requirements

The system shall:

1. Authenticate authorized users using their permitted username and password credentials.
2. Provide access to system functions according to the user's assigned role.
3. Create and update student records, including registration identifier and class association.
4. Maintain staff, class, subject, subject-combination, and term records.
5. Assign subjects and subject combinations to classes and, where configured, teachers.
6. Allow authorized users to enter, import, update, and review examination results.
7. Apply configured grade/division rules to academic results and support result reporting.
8. Record attendance sessions and individual student attendance statuses.
9. Allow authorized users to view student records and academic reports.
10. Generate printable or PDF academic reports where the reporting module is enabled.
11. Publish and display school announcements to the applicable user group.
12. Record and retrieve student-fee payments, income, expenses, and financial transactions for authorized accounts users.
13. Generate financial summaries/reports from recorded transactions.
14. Allow users to update their profile or password and provide an account-recovery workflow where configured.

### 7.2 Non-functional requirements

These are recommended acceptance targets and should be tested in the intended deployment.

1. **Security:** All protected pages and actions must require authentication and role authorization; passwords must not be stored in plaintext.
2. **Confidentiality:** A user must only be able to access records permitted by their assigned role and relationship to the student.
3. **Performance:** For the agreed normal workload, 95% of common page and report requests should complete within 3 seconds, excluding external network delays.
4. **Availability:** The service should meet a school-approved availability target during teaching and reporting periods; the target and maintenance window must be agreed before deployment.
5. **Usability:** Common tasks such as entering a result or recording attendance should be usable on supported desktop and mobile browsers with clear validation and confirmation.
6. **Data integrity:** Student, class, subject, term, result, and attendance relationships should be validated to prevent orphaned records and unintended duplicates.
7. **Recoverability:** Backups should be scheduled, protected, and periodically restored in a test environment according to a school-approved recovery plan.
8. **Maintainability:** Configuration, schema, and operational procedures should be documented; changes should be tested before release.

## 8. System Models and Diagrams

The diagrams use Mermaid syntax and may be rendered in a Markdown viewer that supports Mermaid.

### 8.1 Context diagram

```mermaid
flowchart LR
    Admin[Administrator / Records Staff]
    Teacher[Teacher]
    Academic[Academic Coordinator]
    Accounts[Accounts Staff]
    Student[Student]
    Parent[Parent / Guardian]
    Regulator[Education Authority]
    MIS((MUBENDE School MIS / SRMS))

    Admin -->|Student, staff, class and configuration data| MIS
    MIS -->|Record status and administrative reports| Admin
    Teacher -->|Results and attendance entries| MIS
    MIS -->|Class lists, assigned subjects and saved-record status| Teacher
    Academic -->|Review criteria and result-release decisions| MIS
    MIS -->|Academic summaries and result reports| Academic
    Accounts -->|Fee payments and financial transactions| MIS
    MIS -->|Fee status and financial reports| Accounts
    MIS -->|Authorized personal results and notices| Student
    Student -->|Login and permitted requests| MIS
    MIS -->|Authorized learner information| Parent
    Parent -->|Permitted information requests| MIS
    MIS -->|Approved aggregate/official reports| Regulator
    Regulator -->|Reporting rules and requests| MIS
```

### 8.2 Level-0 data-flow diagram

```mermaid
flowchart LR
    Admin[Administrator / Records Staff]
    Teacher[Teacher]
    Academic[Academic Coordinator]
    Accounts[Accounts Staff]
    Student[Student]
    Parent[Parent / Guardian]

    P1((1.0 Manage users and student records))
    P2((2.0 Manage classes, subjects and terms))
    P3((3.0 Record results and attendance))
    P4((4.0 Produce academic reports))
    P5((5.0 Manage fees and finance))

    D1[(D1 User and student records)]
    D2[(D2 Classes, subjects and terms)]
    D3[(D3 Results and attendance)]
    D4[(D4 Fee and transaction records)]

    Admin -->|Student/user details| P1
    P1 -->|Validated records| D1
    D1 -->|Student lists and user data| P1
    Admin -->|Class/subject/term setup| P2
    P2 -->|Academic structure| D2
    D2 -->|Assignments and term data| P3
    D1 -->|Student/class details| P3
    Teacher -->|Scores and attendance| P3
    P3 -->|Saved results and attendance| D3
    Academic -->|Report request and release decision| P4
    D1 -->|Student/class data| P4
    D2 -->|Subject/term data| P4
    D3 -->|Results and attendance| P4
    P4 -->|Authorized academic reports| Academic
    P4 -->|Released personal results| Student
    P4 -->|Authorized learner report| Parent
    Accounts -->|Fee payment and transactions| P5
    P5 -->|Financial records| D4
    D4 -->|Payment/transaction data| P5
    P5 -->|Finance and fee reports| Accounts
```

### 8.3 Use-case diagram

```mermaid
flowchart LR
    Admin[Administrator]
    Teacher[Teacher]
    Academic[Academic Coordinator]
    Accounts[Accounts Staff]
    Student[Student]
    Parent[Parent / Guardian]

    subgraph SRMS["MUBENDE School MIS / SRMS"]
        UC1([Authenticate])
        UC2([Manage student records])
        UC3([Manage classes, subjects and terms])
        UC4([Enter/import results])
        UC5([Record attendance])
        UC6([Review and release results])
        UC7([View authorized results])
        UC8([Manage fees and transactions])
        UC9([Generate reports])
        UC10([Manage announcements and grading rules])
    end

    Admin --- UC1
    Admin --- UC2
    Admin --- UC3
    Admin --- UC10
    Teacher --- UC1
    Teacher --- UC4
    Teacher --- UC5
    Academic --- UC1
    Academic --- UC6
    Academic --- UC9
    Accounts --- UC1
    Accounts --- UC8
    Accounts --- UC9
    Student --- UC1
    Student --- UC7
    Parent --- UC7
```

### 8.4 Activity diagram: recording and releasing results

```mermaid
flowchart TD
    A([Start]) --> B[Teacher signs in]
    B --> C{Credentials valid?}
    C -- No --> D[Show error and allow retry]
    D --> B
    C -- Yes --> E[Select class, subject and term]
    E --> F[Enter or import scores]
    F --> G{Required data valid?}
    G -- No --> H[Show validation errors]
    H --> F
    G -- Yes --> I[Save results]
    I --> J[Academic staff review results]
    J --> K{Approved for release?}
    K -- No --> L[Return for correction]
    L --> F
    K -- Yes --> M[Release authorized results]
    M --> N[Student views available result/report]
    N --> O([End])
```

### 8.5 Sequence diagram: teacher submits results

```mermaid
sequenceDiagram
    actor Teacher
    participant UI as SRMS Web Interface
    participant App as PHP Application
    participant DB as MySQL Database
    participant Academic as Academic Coordinator

    Teacher->>UI: Sign in and open result entry
    UI->>App: Submit credentials
    App->>DB: Verify account and role
    DB-->>App: Account/role result
    App-->>UI: Show authorized result-entry page
    Teacher->>UI: Select class, subject and term; enter scores
    UI->>App: Submit result data
    App->>App: Validate required fields and score ranges
    App->>DB: Store valid results
    DB-->>App: Save outcome
    App-->>UI: Show success or actionable error
    Academic->>UI: Review results and request release
    UI->>App: Submit review/release action
    App->>DB: Retrieve and update authorized result status
    DB-->>App: Update outcome
    App-->>UI: Confirm release or report error
    Teacher-->>UI: View saved result/report
```

### 8.6 Deployment diagram

```mermaid
flowchart TB
    subgraph Clients["Client devices"]
        Browser1[Administrator browser]
        Browser2[Teacher browser]
        Browser3[Student browser]
        Browser4[Accounts browser]
    end

    subgraph Server["Web/application server"]
        Web[Apache HTTP Server]
        PHP[PHP application<br/>authentication, academic, attendance, accounts and reports]
    end

    subgraph Data["Database server"]
        MySQL[(MySQL database)]
    end

    Clients -->|HTTPS recommended| Web
    Web --> PHP
    PHP -->|PDO/database connection| MySQL
```

The repository is a PHP/MySQL application intended to run behind a web server. HTTPS is a deployment recommendation; the source files alone do not verify that production transport security, backups, or server configuration are enabled.

### 8.7 Entity relationship diagram

This ERD follows the table names and relationships in the checked-in database schema. It omits finance and attendance entities to keep the academic core legible. The teacher association is represented as a logical relationship because the reconstructed schema's `teacher` field does not declare a foreign-key constraint.

```mermaid
erDiagram
    TBL_CLASSES {
        int id PK
        varchar name
    }
    TBL_STUDENTS {
        int id PK
        varchar student_id UK
        varchar fname
        varchar lname
        int class FK
        varchar status
    }
    TBL_STAFF {
        int id PK
        varchar email UK
        varchar fname
        varchar lname
        int level
    }
    TBL_SUBJECTS {
        int id PK
        varchar name
    }
    TBL_SUBJECT_COMBINATIONS {
        int id PK
        int class FK
        int subject FK
        int teacher
    }
    TBL_TERMS {
        int id PK
        varchar name
        varchar status
    }
    TBL_EXAM_RESULTS {
        int id PK
        int student FK
        int class FK
        int subject_combination FK
        int term FK
        int score
    }
    TBL_STUDENT_SELECTED_SUBJECTS {
        int id PK
        int student_id FK
        int subject_combination_id FK
    }

    TBL_CLASSES ||--o{ TBL_STUDENTS : contains
    TBL_CLASSES ||--o{ TBL_SUBJECT_COMBINATIONS : offers
    TBL_SUBJECTS ||--o{ TBL_SUBJECT_COMBINATIONS : grouped_in
    TBL_STAFF o|--o{ TBL_SUBJECT_COMBINATIONS : assigned_logically
    TBL_STUDENTS ||--o{ TBL_EXAM_RESULTS : receives
    TBL_CLASSES ||--o{ TBL_EXAM_RESULTS : class_context
    TBL_SUBJECT_COMBINATIONS ||--o{ TBL_EXAM_RESULTS : assessed_for
    TBL_TERMS ||--o{ TBL_EXAM_RESULTS : recorded_in
    TBL_STUDENTS ||--o{ TBL_STUDENT_SELECTED_SUBJECTS : selects
    TBL_SUBJECT_COMBINATIONS ||--o{ TBL_STUDENT_SELECTED_SUBJECTS : selected_from
```

Primary keys are shown as `PK`, foreign keys as `FK`, and the unique student registration field as `UK`. The schema uses `tbl_students.class`, `tbl_exam_results.student`, `class`, `subject_combination`, and `term` as foreign keys; `tbl_student_selected_subjects` also has foreign keys to students and subject combinations.

## 9. Selected Software Documentation

### 9.1 User guide

**Purpose:** Give system users a consistent starting point for common tasks. The exact screens and role permissions should be checked against the deployed version.

#### Sign in and sign out

1. Open the school-provided SRMS address in a supported browser.
2. Enter the username and password assigned to you.
3. Select **Sign In**. If access is denied, check the credentials and contact the authorized system administrator; do not share passwords.
4. Use only the modules available for your role.
5. Select the sign-out option when finished, especially on a shared device.

#### Teacher: record results

1. Sign in with a teacher account.
2. Open the results module and select the assigned class, subject, and term.
3. Confirm the selected student list and assessment context.
4. Enter or import scores according to the school's approved grading rules.
5. Review the entries for omissions and incorrect student/score associations.
6. Submit/save the entries and check the system's confirmation.
7. Follow the school's review and release process. Do not tell students that results are final until authorized for release.

#### Teacher: record attendance

1. Open attendance and choose the correct class, subject/session, and date.
2. Mark each listed student using the available status.
3. Review the list before saving.
4. Confirm that the saved record is displayed. Follow school procedures to correct an error.

#### Student: view results

1. Sign in using the student account.
2. Open the results/report section.
3. Select an available term or report, if prompted.
4. View or print only your own authorized information.
5. Contact the school office if information is missing or appears incorrect.

#### Accounts staff: record a transaction

1. Sign in with an authorized accounts account.
2. Open the relevant fee, income, or expense module.
3. Enter the correct student/reference, amount, date, and transaction details.
4. Check the amount and reference before saving.
5. Confirm the transaction and use the report module to reconcile records.

#### Basic privacy and support

- Never share credentials or leave a signed-in session unattended.
- Do not export, print, or disclose student or financial data unless authorized.
- Report incorrect, missing, or unexpectedly visible information to the designated system administrator.
- The administrator should follow approved school procedures for account changes, data corrections, backup, and recovery.

### 9.2 Technical overview

**Purpose:** Provide developers and system administrators with a concise guide to the architecture and maintenance boundaries.

#### Architecture and stack

- **Presentation:** HTML, CSS, JavaScript, and Bootstrap-based user interface.
- **Application:** PHP server-side scripts organized into role and functional areas.
- **Persistence:** MySQL accessed using PHP Data Objects (PDO).
- **Authentication:** PHP sessions and role checks, as described in the project documentation.
- **Reporting and integrations:** TCPDF for PDF generation and PHPMailer for configured mail delivery.

#### Main functional areas

- `admin/`: administrative and school configuration functions.
- `academic/`: classes, subjects, terms, results, grading, and academic reporting.
- `teacher/`: teacher-facing student, attendance, and result workflows.
- `student/`: student-facing academic information and related functions.
- `accounts/`: fees, transactions, budgets, and financial reports.
- `core/`, `includes/`, `const/`, and `db/`: shared authentication, configuration, and application support.

#### Core data entities

The database schema includes `tbl_students`, `tbl_staff`, `tbl_classes`, `tbl_subjects`, `tbl_subject_combinations`, `tbl_terms`, `tbl_exam_results`, and `tbl_student_selected_subjects`. Additional schema files define attendance and finance tables. Review the actual deployed database before applying schema changes; the checked-in reconstructed schema may not exactly match every production installation.

#### Operational and maintenance checklist

1. Keep database credentials outside publicly accessible files and restrict access to configuration.
2. Use HTTPS in deployment and keep the web server, PHP runtime, database, and bundled dependencies patched.
3. Back up the database and uploaded files on a documented schedule; protect backup access and test restoration.
4. Grant each staff account only the access required for its duties; disable accounts when no longer needed.
5. Test upgrades and schema changes on a separate environment before applying them to production.
6. Monitor error logs and report failures explicitly; avoid displaying sensitive diagnostic details to end users.
7. Maintain a change log for grading rules, role permissions, and result-release configuration.

#### Known implementation caveats

- The repository documents capabilities but does not prove which modules are active in the live school deployment.
- The schema file `mubende_database_schema.sql` describes itself as reconstructed; confirm columns and constraints against the live database before integration work.
- Parent access is a stakeholder need in this report, but a parent login role is not confirmed by the available source documentation.
- Availability, performance, backup, and recovery targets require operational verification.

## 10. Conclusion and Recommendations

The MUBENDE SRMS provides a foundation for managing student and staff information, academic structures, examination results, attendance, announcements, and financial records. Its role-oriented browser interface and database-backed workflows can support operational processing and management reporting. The system's usefulness depends on reliable data, appropriate permissions, approved processes, and recoverable operations.

Recommended next steps are to validate stakeholder needs through interviews and document review; confirm the school's actual size, workflow, and reporting obligations; test role permissions and result calculations; agree on performance and recovery targets; and maintain an approved backup and data-protection procedure.

## 11. References

1. MUBENDE SRMS project, `PROJECT_DOCUMENTATION.md`, project documentation supplied with the application.
2. MUBENDE SRMS project, `mubende_database_schema.sql`, reconstructed database schema supplied with the application.
3. MUBENDE SRMS project, `index.php`, login and password-reset interface.
4. Object Management Group (OMG). *OMG Unified Modeling Language (OMG UML), Version 2.5.1*. December 2017. https://www.omg.org/spec/UML/2.5.1
5. Laudon, K. C., & Laudon, J. P. *Management Information Systems: Managing the Digital Firm*. 16th ed. Pearson, 2020.

---

**Submission reminder:** Replace all bracketed student details and obtain school-confirmed organizational figures and procedures before presenting those details as verified facts.
