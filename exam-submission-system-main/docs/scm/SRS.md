
# SOFTWARE REQUIREMENTS SPECIFICATION (SRS)

## Examination Submission Record System

### Document Information

| Item | Details |
|---|---|
| Project Name | Examination Submission Record System |
| Document ID | DOC-SRS-001 |
| Document Version | 1.0.0 |
| Baseline ID | v1.0.0-req |
| Prepared By | SCM Team |
| Course | DEQ3093 Software Configuration Management |
| Date | 10 December 2026 |
| Status | Draft - Pending Approval |

---

# 1. Introduction

## 1.1 Purpose

The purpose of this Software Requirements Specification
(SRS) is to define the functional and non-functional
requirements of the Examination Submission Record System.

This document serves as the official reference for system
development, testing and configuration management.

## 1.2 Project Scope

The Examination Submission Record System is a web-based
application designed to manage examination or assignment
submission records.

The system provides login functionality, submission record
management and administrative review capabilities.

## 1.3 Intended Users

The system has two main user categories:

1. Student / General User
2. Administrator

---

# 2. User Requirements

UR-001:
Users must be able to access the system through a login
interface.

UR-002:
Users must be able to view relevant submission records
according to their assigned access permissions.

UR-003:
Users must be able to manage submission records according
to their assigned permissions.

UR-004:
Administrators must be able to review submission records.

UR-005:
Administrators must be able to manage submission review
decisions.

---

# 3. Functional Requirements

FR-001: User Authentication

The system shall provide a login function to authenticate
registered users.

FR-002: User Logout

The system shall provide a logout function to allow users
to end their sessions.

FR-003: View Submission Records

The system shall display examination or assignment
submission records.

FR-004: Add Submission Records

The system shall allow authorized users to add new
submission records.

FR-005: Edit Submission Records

The system shall allow authorized users to update
existing submission records.

FR-006: Delete Submission Records

The system shall allow authorized users to delete
submission records.

FR-007: Administrative Review

The system shall allow administrators to review
submission records.

FR-008: Review Decision

The system shall allow administrators to accept or reject
submission records.

---

# 4. Non-Functional Requirements

NFR-001: Usability

The system should provide a simple and understandable
user interface.

NFR-002: Security

The system must restrict access to protected functions
based on user authentication and authorization.

NFR-003: Performance

The system should retrieve and display submission
records within a reasonable response time.

NFR-004: Reliability

The system should maintain consistent submission data
during normal operation.

NFR-005: Maintainability

The source code should be organized into manageable
files to support future maintenance.

NFR-006: Compatibility

The web application should be accessible using modern
web browsers.

---

# 5. System Constraints

1. The application uses PHP for server-side processing.
2. The application uses SQLite as its database.
3. The application uses HTML, CSS and JavaScript.
4. The system requires a PHP environment to operate.

---

# 6. Acceptance Criteria

AC-001:
Registered users can access the system using valid
login credentials.

AC-002:
Authorized users can view submission records.

AC-003:
Authorized users can add, edit and delete records.

AC-004:
Administrators can review submission records.

AC-005:
Administrators can accept or reject submissions.

AC-006:
The system operates without critical application errors
during normal usage.

---

# 7. Requirement Traceability

| Requirement ID | Description | Related Module |
|---|---|---|
| FR-001 | User Authentication | index.php |
| FR-002 | User Logout | logout.php |
| FR-003 | View Records | dashboard.php |
| FR-004 | Add Records | add.php |
| FR-005 | Edit Records | edit.php |
| FR-006 | Delete Records | delete.php |
| FR-007 | Administrative Review | review.php |
| FR-008 | Review Decision | review.php |

---

# 8. Approval

This SRS document must be reviewed and approved by
the Project Manager and relevant stakeholders before
being established as the official Requirement Baseline.

| Role | Name | Signature | Date |
|---|---|---|---|
| Project Manager | Pending | Pending | Pending |
| Configuration Manager | Pending | Pending | Pending |
| Stakeholder | Pending | Pending | Pending |

---

# 9. Conclusion

This SRS document establishes the functional and
non-functional requirements of the Examination
Submission Record System.

It provides a foundation for system design,
implementation, testing and configuration management.
