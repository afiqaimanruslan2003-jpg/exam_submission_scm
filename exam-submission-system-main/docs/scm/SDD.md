# SOFTWARE DESIGN DESCRIPTION (SDD)

## Document Information

| Item        | Details                              |
| ----------- | ------------------------------------ |
| Project     | Examination Submission Record System |
| Document ID | DOC-SDD-001                          |
| Version     | 1.0.0                                |
| Baseline    | v1.0.0-des                           |
| Status      | Draft - Pending Approval             |

## 1. Introduction

This document describes the software design of the
Examination Submission Record System.

It provides an overview of the system architecture,
modules, database design and user interactions.

## 2. System Architecture

The application uses a client-server architecture.

The main technologies are:

- PHP: Backend processing
- SQLite: Database management
- HTML: Page structure
- CSS: User interface styling
- JavaScript: Frontend interaction

Refer to system-architecture.md and its diagram.

## 3. Module Design

### 3.1 Authentication Module

Main file:

- index.php
- logout.php
- config.php

Responsibilities:

- User login
- Authentication
- Session management
- User logout

### 3.2 Submission Management Module

Main files:

- dashboard.php
- add.php
- edit.php
- delete.php

Responsibilities:

- View submission records
- Add new records
- Edit existing records
- Delete records

### 3.3 Administrative Review Module

Main file:

- review.php

Responsibilities:

- Review student submissions
- Accept submissions
- Reject submissions
- Record review decisions

## 4. Database Design

The system uses SQLite.

Database file:
data/exam.sqlite

Main tables:

1. users
2. submissions
3. audit_log

Refer to erd.md for the Entity Relationship Diagram.

## 5. User Interface Design

The system provides a web-based interface.

Main interfaces:

- Login Page
- Dashboard
- Submission Form
- Administrative Review Interface

## 6. Security Design

The system uses authentication and role-based access
control to restrict access to protected functions.

Password information is stored using password hashing.

Database access is managed through PHP PDO.

## 7. Design Traceability

| Requirement | Design Component      |
| ----------- | --------------------- |
| FR-001      | Authentication Module |
| FR-002      | Logout Module         |
| FR-003      | Dashboard Module      |
| FR-004      | Submission Management |
| FR-005      | Submission Management |
| FR-006      | Submission Management |
| FR-007      | Administrative Review |
| FR-008      | Review Decision       |

## 8. Approval

| Role                  | Name    | Signature | Date    |
| --------------------- | ------- | --------- | ------- |
| Project Manager       | Pending | Pending   | Pending |
| Configuration Manager | Pending | Pending   | Pending |
| System Architect      | Pending | Pending   | Pending |

## 9. Conclusion

This SDD provides the technical design reference for
the Examination Submission Record System.

It supports implementation, testing and configuration
management activities.
