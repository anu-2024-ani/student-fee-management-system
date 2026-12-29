# Entity Relationship Diagram

```mermaid
erDiagram
    ADMINS ||--o{ PAYMENTS : records
    STUDENTS ||--o{ PAYMENTS : makes
    ADMINS {
        int id PK
        varchar name
        varchar email
        varchar password
    }
    STUDENTS {
        int id PK
        varchar roll_no UK
        varchar name
        varchar course
        decimal total_fee
        decimal balance
        enum status
    }
    PAYMENTS {
        int id PK
        int student_id FK
        int received_by FK
        varchar receipt_no UK
        decimal amount
        date payment_date
        enum payment_mode
    }
    FEE_TYPES {
        int id PK
        varchar fee_name
        decimal default_amount
    }
```

`fee_types` is a standalone reference list in this starter version; it is not yet linked to individual student invoices.
