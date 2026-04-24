# ERD Aplikasi Peminjaman Buku

```mermaid
erDiagram
    USERS ||--o{ BORROWINGS : melakukan
    BOOKS ||--o{ BORROWINGS : dipinjam

    USERS {
        bigint id PK
        string name
        string username UK
        string email
        string student_number
        string class_name
        string phone
        text address
        enum role
        boolean is_active
        string password
    }

    BOOKS {
        bigint id PK
        string title
        string author
        string publisher
        int publish_year
        string category
        string shelf_code
        int stock
        text description
    }

    BORROWINGS {
        bigint id PK
        string code UK
        bigint user_id FK
        bigint book_id FK
        date borrowed_at
        date due_date
        date returned_at
        enum status
        text notes
        text return_notes
    }
```
