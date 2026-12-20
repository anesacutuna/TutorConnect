# TutorConnect — database ERD (Milestone 2)

The MySQL implementation is in [`database/tutorconnect.sql`](../database/tutorconnect.sql). The SQL file creates the database, five tables, primary and foreign keys, indexes, constraints, and sample records.

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : makes
    SUBJECTS ||--o{ TUTOR_PROFILES : categorizes
    TUTOR_PROFILES ||--o{ BOOKINGS : receives
    BOOKINGS ||--o| REVIEWS : may_have

    USERS {
        int id PK
        string full_name
        string email UK
        string password_hash
        enum role
    }
    SUBJECTS {
        int id PK
        string name UK
        string description
    }
    TUTOR_PROFILES {
        int id PK
        int subject_id FK
        string full_name
        string bio
        decimal hourly_rate
    }
    BOOKINGS {
        int id PK
        int student_id FK
        int tutor_profile_id FK
        datetime starts_at
        int duration_minutes
        enum status
        string notes
    }
    REVIEWS {
        int id PK
        int booking_id FK,UK
        int rating
        string comment
    }
```

## Relationship and integrity rules
- One subject can have multiple tutor profiles; each profile refers to one subject.
- One student can create multiple bookings; each booking refers to one student and one tutor profile.
- A booking may have zero or one review. `reviews.booking_id` is unique.
- User emails and subject names are unique.
- Foreign keys use `ON DELETE RESTRICT` so referenced records cannot be removed and leave invalid data.
- Booking status and review score use database enums/check constraints; booking time is documented as UTC.
- The database schema does not enforce time overlap or all status-transition rules; those belong to the service layer in a later milestone.
