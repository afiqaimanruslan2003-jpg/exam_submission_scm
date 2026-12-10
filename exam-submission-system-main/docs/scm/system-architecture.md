
# SYSTEM ARCHITECTURE DIAGRAM

## 1. Introduction

This document describes the system architecture of the
Examination Submission Record System.

The application uses PHP, SQLite, HTML, CSS and JavaScript.

## 2. System Architecture

The system follows a client-server architecture.

```mermaid
flowchart TD
    A[Student / User] --> B[Web Browser]
    C[Administrator] --> B

    B --> D[Presentation Layer]
    D --> E[PHP Application Layer]

    E --> F[Authentication Module]
    E --> G[Submission Management Module]
    E --> H[Review Management Module]

    F --> I[(SQLite Database)]
    G --> I
    H --> I

    I --> J[Users]
    I --> K[Submissions]
    I --> L[Audit Log]
```

## 3. Architecture Components

### 3.1 Presentation Layer

Responsible for displaying the application interface.

Technologies:
- HTML
- CSS
- JavaScript

### 3.2 Application Layer

Responsible for processing user requests and system
operations.

Technology:
- PHP

Main modules:
- Authentication
- Submission Management
- Review Management

### 3.3 Database Layer

Responsible for storing and retrieving system data.

Technology:
- SQLite

Database tables identified:
- Users
- Submissions
- Audit Log

## 4. System Workflow

1. User accesses the application through a web browser.
2. PHP processes the user's request.
3. Authentication verifies the user's access.
4. The application communicates with SQLite.
5. Database results are returned to the application.
6. The browser displays the requested information.

## 5. Conclusion

The system architecture separates the presentation,
application processing and database storage components.

This structure supports maintainability, configuration
management and future system enhancements.
