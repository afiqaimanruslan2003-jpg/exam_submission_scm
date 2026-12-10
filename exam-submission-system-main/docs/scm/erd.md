
erDiagram
    USERS ||--o{ SUBMISSIONS : creates

    USERS {
        INTEGER id PK
        TEXT username UK
        TEXT password_hash
        TEXT full_name
        TEXT role
    }

    SUBMISSIONS {
        INTEGER id PK
        INTEGER student_id FK
        TEXT subject_code
        TEXT assessment_title
        TEXT submission_date
        TEXT submission_ref UK
        TEXT status
        INTEGER reviewed_by
        TEXT reviewed_at
        TEXT created_at
    }

    AUDIT_LOG {
        INTEGER id PK
        INTEGER user_id
        TEXT action
        INTEGER submission_id
        TEXT detail
        TEXT created_at
    }
