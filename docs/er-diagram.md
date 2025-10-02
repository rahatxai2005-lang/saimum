# ER Diagram (Mermaid)

```mermaid
erDiagram
  users ||--o{ departments : heads
  departments ||--o{ users : members
  users ||--o{ applications : reviews
  departments ||--o{ applications : preferred
  departments ||--o{ workshops : offers
  workshops ||--o{ workshop_batches : has
  workshops ||--o{ workshop_enrollments : enrolls
  users ||--o{ workshop_enrollments : attends
  applications ||--o{ workshop_enrollments : originates
  forms ||--o{ form_fields : has
  forms ||--o{ form_submissions : receives
  users ||--o{ forms : creates
  users ||--o{ form_submissions : submits
  users ||--o{ edit_requests : requests
  users ||--o{ edit_requests : approves
  applications ||--o{ payments : paysFor
  users ||--o{ payments : pays
  workshop_enrollments ||--o{ payments : paysFor
  subjects ||--o{ application_subjects : linked
  applications ||--o{ application_subjects : has
  application_subjects ||--o{ payments : paidBy

  users {
    bigint id PK
    string name
    string email
    string phone
    string role
    string application_number
    string status
    bigint department_id FK
  }
  departments {
    bigint id PK
    string name
    string slug
    bigint head_id FK
  }
  applications {
    bigint id PK
    string application_number
    string phone
    string email
    date date_of_birth
    string status
    bigint preferred_department_id FK
    decimal registration_fee_total
    timestamp registration_fee_due_at
  }
  subjects {
    bigint id PK
    string name
    string slug
  }
  application_subjects {
    bigint id PK
    bigint application_id FK
    bigint subject_id FK
    decimal fee_amount
    enum status
    timestamp paid_at
  }
  payments {
    bigint id PK
    bigint user_id FK
    bigint application_id FK
    bigint application_subject_id FK
    bigint workshop_enrollment_id FK
    string type
    decimal amount
    string status
  }
  workshops {
    bigint id PK
    bigint department_id FK
    date start_date
    date end_date
    decimal fee_amount
  }
  workshop_batches {
    bigint id PK
    bigint workshop_id FK
  }
  workshop_enrollments {
    bigint id PK
    bigint workshop_id FK
    bigint batch_id FK
    bigint user_id FK
    bigint application_id FK
  }
  forms {
    bigint id PK
    string status
    string target
    bigint created_by FK
  }
  form_fields {
    bigint id PK
    bigint form_id FK
    bigint parent_id FK
  }
  form_submissions {
    bigint id PK
    bigint form_id FK
    bigint user_id FK
  }
  edit_requests {
    bigint id PK
    bigint requested_by FK
    bigint approved_by FK
  }
```
