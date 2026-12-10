# Configuration Item (CI) Register

## Project Information

| Item             | Description                               |
| ---------------- | ----------------------------------------- |
| Project Name     | Examination Submission Record System      |
| Course           | DEQ3093 Software Configuration Management |
| Document         | Configuration Item Register               |
| Document Version | 0.1.0                                     |
| Prepared By      | SCM Team                                  |
| Date             | 10 December 2026                          |

## 1. Purpose

This document identifies and records all important
Configuration Items (CIs) in the Examination Submission
Record System.

Each CI is assigned a unique identification number to
ensure proper tracking, version control and configuration
management throughout the software development lifecycle.

## 2. Configuration Item Register

| CI ID  | CI Name          | Category      | Description                                     | Version    | Status   |
| ------ | ---------------- | ------------- | ----------------------------------------------- | ---------- | -------- |
| CI-001 | README.md        | Documentation | Project overview and setup instructions         | Unassigned | Existing |
| CI-002 | index.php        | Source Code   | User login functionality                        | Unassigned | Existing |
| CI-003 | dashboard.php    | Source Code   | Displays examination submission records         | Unassigned | Existing |
| CI-004 | add.php          | Source Code   | Adds new submission records                     | Unassigned | Existing |
| CI-005 | edit.php         | Source Code   | Updates existing submission records             | Unassigned | Existing |
| CI-006 | delete.php       | Source Code   | Deletes submission records                      | Unassigned | Existing |
| CI-007 | review.php       | Source Code   | Admin reviews submission records                | Unassigned | Existing |
| CI-008 | config.php       | Configuration | Database connection and authentication settings | Unassigned | Existing |
| CI-009 | app.js           | Source Code   | Frontend JavaScript functionality               | Unassigned | Existing |
| CI-010 | style.css        | Source Code   | Application interface styling                   | Unassigned | Existing |
| CI-011 | data/exam.sqlite | Database      | Stores user and submission records              | Unassigned | Existing |
| CI-012 | SRS.md           | Requirements  | Software Requirements Specification             | Unassigned | Planned  |
| CI-013 | system-design.md | Design        | System architecture and design documentation    | Unassigned | Planned  |
| CI-014 | test-cases.md    | Testing       | Software testing procedures and test cases      | Unassigned | Planned  |

## 3. Naming Convention

The project uses a standardized naming convention
to identify Configuration Items.

Format:

CI-XXX

Examples:

- CI-001
- CI-002
- CI-003

Each CI must have a unique identification number.
The number must not be reused for another item.

## 4. Versioning Convention

The project adopts Semantic Versioning:

MAJOR.MINOR.PATCH

- MAJOR: Major changes that affect compatibility.
- MINOR: New features or functionality.
- PATCH: Bug fixes and minor corrections.

Example:

1.0.0 - Initial approved baseline.
1.1.0 - New features added.
1.1.1 - Bug fixes.

## 5. Configuration Management Rules

1. All Configuration Items must be recorded in this register.
2. Every CI must have a unique CI ID.
3. Changes to CIs must be tracked using Git.
4. Changes must follow the Change Request process.
5. Approved versions must be recorded and maintained.
6. Official baselines must be protected against unauthorized changes.

## 6. Conclusion

The Configuration Item Register establishes a structured
approach to identifying and controlling important software
components.

It improves traceability, accountability and version
management throughout the project lifecycle.
